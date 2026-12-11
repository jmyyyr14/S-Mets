<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;

class AIDatasetController extends Controller
{
    // =====================
    // INDEX (AUTO ANALYSIS)
    // =====================
    public function index()
    {
        $data = DB::table('ai_results')
            ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
            ->select(
                'alats.id as alat_id',
                'alats.nama_alat',
                'ai_results.status',
                'ai_results.prioritas',
                'ai_results.tanggal_prediksi',
                'ai_results.rekomendasi',
                'ai_results.penyebab',
            )
            ->get()
            ->map(function ($item) {
                return [
                    'alat_id'          => $item->alat_id,
                    'nama_alat'        => $item->nama_alat,
                    'status'           => $item->status,
                    'prioritas'        => $item->prioritas,
                    'tanggal_prediksi' => $item->tanggal_prediksi,
                    'ai_analysis'      => [
                        'penyebab'    => $item->penyebab,
                        'rekomendasi' => $item->rekomendasi,
                    ],
                ];
            });

        return response()->json($data);
    }

    // =====================
    // CHAT AI
    // =====================
    public function chat(Request $request)
    {
        try {
            $message = $request->message;
            $history = $request->history ?? [];

            if (!$message) {
                return response()->json(['error' => 'Message kosong']);
            }

            $logs = DB::table('ai_results')
                ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
                ->select(
                    'alats.nama_alat',
                    'alats.divisi',
                    'alats.lokasi',
                    'alats.interval_maintenance',
                    'ai_results.status',
                    'ai_results.prioritas',
                    'ai_results.rekomendasi',
                    'ai_results.tanggal_prediksi'
                )
                ->orderBy('ai_results.tanggal_prediksi', 'asc')
                ->limit(10)
                ->get();

            if ($logs->isEmpty()) {
                $this->generateSchedule();

                $logs = DB::table('ai_results')
                    ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
                    ->select(
                        'alats.nama_alat',
                        'alats.divisi',
                        'alats.lokasi',
                        'alats.interval_maintenance',
                        'ai_results.status',
                        'ai_results.prioritas',
                        'ai_results.rekomendasi',
                        'ai_results.tanggal_prediksi'
                    )
                    ->orderBy('ai_results.tanggal_prediksi', 'asc')
                    ->limit(10)
                    ->get();
            }

            if ($logs->isEmpty()) {
                return response()->json([
                    'reply' => 'Data predictive maintenance masih kosong.'
                ]);
            }

            // Build context
            $context = [];
            foreach ($logs as $log) {
                $context[] = "- {$log->nama_alat} | Divisi: {$log->divisi} | Lokasi: {$log->lokasi} | Interval Maintenance: {$log->interval_maintenance} hari | Status: {$log->status} | Prioritas: {$log->prioritas} | Jadwal Berikutnya: {$log->tanggal_prediksi} | Rekomendasi: {$log->rekomendasi}";
            }

            $contextString = implode("\n", $context);

            $messages = [
                [
                    "role"    => "system",
                    "content" => "Kamu adalah AI khusus predictive maintenance di Airport Facility Control.\n\nBerikut data kondisi alat terkini:\n{$contextString}\n\nAturan jawaban:\n- Gunakan Bahasa Indonesia\n- Jawab jelas, padat, dan fokus ke maintenance\n- Jadwal maintenance dihitung berdasarkan maintenance terakhir + interval maintenance\n- Jika ditanya soal alat spesifik, rujuk data di atas\n- Jangan jawab pertanyaan di luar topik maintenance"
                ]
            ];

            // Masukkan history percakapan (max 10 pesan terakhir)
            if (!empty($history)) {
                $recentHistory = array_slice($history, -10);
                foreach ($recentHistory as $h) {
                    $role    = in_array($h['role'] ?? '', ['user', 'assistant']) ? $h['role'] : 'user';
                    $content = strip_tags($h['content'] ?? '');
                    $content = trim($content);
                    if (!empty($content)) {
                        $messages[] = ["role" => $role, "content" => $content];
                    }
                }
            }

            // Pesan user saat ini
            $messages[] = ["role" => "user", "content" => $message];

            $response = Http::timeout(60)->withHeaders([
                'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                "model"    => "openai/gpt-oss-20b:free",
                "messages" => $messages,
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'reply' => 'AI error: ' . $response->status(),
                    'debug' => $response->body()
                ]);
            }

            $result = $response->json();
            $reply  = $result['choices'][0]['message']['content'] ?? null;

            if (!$reply || trim($reply) === '') {
                return response()->json([
                    'reply' => 'AI tidak merespon 🤖',
                    'debug' => $result
                ]);
            }

            return response()->json(['reply' => trim($reply)]);
        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Error server: ' . $e->getMessage(),
                'debug' => $e->getLine()
            ]);
        }
    }

    // =====================
    // GENERATE SCHEDULE
    // =====================
    // =====================
    // GENERATE SCHEDULE
    // =====================
    public function generateSchedule()
    {
        $alatList = Alat::with(['maintenances'])->get();
        $aiCount  = 0;

        foreach ($alatList as $alat) {

            $payload   = $this->buildPayload($alat);
            $prioritas = $this->hitungPrioritas(
                $payload['hari_sejak_maintenance'],
                $alat->interval_maintenance ?? 30
            );
            $status = $this->hitungStatus($prioritas);

            $tanggal = now()->addDays(
                $prioritas === 'high'
                    ? rand(1, 3)
                    : ($prioritas === 'medium' ? rand(4, 7) : rand(8, 14))
            );

            // Panggil AI untuk SEMUA alat, max 10 per run
            $rekomendasi = 'Belum ada rekomendasi.';
            $penyebab    = 'Belum ada analisa.';

            if ($aiCount < 10) {
                $hasilAI     = $this->callAIAnalysis($payload);
                $rekomendasi = $hasilAI['rekomendasi'];
                $penyebab    = $hasilAI['penyebab'];
                $aiCount++;
            }

            DB::table('ai_results')->updateOrInsert(
                ['alat_id' => $alat->id],
                [
                    'status'           => $status,
                    'prioritas'        => $prioritas,
                    'tanggal_prediksi' => $tanggal,
                    'rekomendasi'      => $rekomendasi,
                    'penyebab'         => $penyebab,
                    'updated_at'       => now()
                ]
            );
        }

        return response()->json([
            'message'   => 'Generate selesai',
            'ai_calls'  => $aiCount,
            'total_alat' => $alatList->count()
        ]);
    }

    // =====================
    // GET SCHEDULE
    // =====================
    public function getSchedule(Request $request)
    {
        $divisi = $request->query('divisi', session('active_divisi', 'all'));

        $buildQuery = function ($targetDivisi, $onlyPriority = true) {
            $q = DB::table('ai_results')
                ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
                ->select(
                    'alats.id as alat_id',
                    'alats.kode_alat',
                    'alats.lokasi',
                    'alats.nama_alat',
                    'alats.divisi',
                    'ai_results.prioritas',
                    'ai_results.tanggal_prediksi',
                    'ai_results.rekomendasi',
                    'ai_results.status'
                )
                ->where(function ($sub) use ($targetDivisi) {
                    $sub->where('alats.divisi', $targetDivisi)
                        ->orWhere('alats.kategori', $targetDivisi);
                });

            if ($onlyPriority) {
                $q->where('ai_results.prioritas', '!=', 'low');
            }

            return $q->orderBy('ai_results.tanggal_prediksi', 'asc')->limit(10)->get();
        };

        if ($divisi === 'Technology' || $divisi === 'Equipment') {
            $result = $buildQuery($divisi, true);
            if ($result->isEmpty()) {
                $result = $buildQuery($divisi, false);
            }
            return response()->json($result->values());
        }

        $technology = $buildQuery('Technology', true);
        $equipment = $buildQuery('Equipment', true);
        $result = $technology->concat($equipment)->values();

        if ($result->isEmpty()) {
            $technology = $buildQuery('Technology', false);
            $equipment = $buildQuery('Equipment', false);
            $result = $technology->concat($equipment)->values();
        }

        return response()->json($result);
    }

    // =====================
    // UPLOAD EXCEL
    // =====================
    public function upload(Request $request)
    {
        try {
            if (!$request->hasFile('file')) {
                return response()->json(['error' => 'File tidak ada']);
            }

            $file = $request->file('file');
            $path = $file->store('logbooks');

            $logbookId = DB::table('logbooks')->insertGetId([
                'nama_file'  => $file->getClientOriginalName(),
                'path'       => $path,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $rows = Excel::toArray([], $file);
            $data = $rows[0] ?? [];

            if (empty($data)) {
                return response()->json(['error' => 'Excel kosong']);
            }

            $inserted = 0;
            foreach ($data as $i => $row) {
                if ($i == 0 || !is_array($row)) continue;

                $waktu = $row[3] ?? null;
                $start = null;
                $stop  = null;

                if ($waktu && str_contains($waktu, '-')) {
                    $parts = explode('-', $waktu);
                    $start = isset($parts[0]) ? trim($parts[0]) : null;
                    $stop  = isset($parts[1]) ? trim($parts[1]) : null;
                }

                DB::table('logbook_details')->insert([
                    'logbook_id'  => $logbookId,
                    'fasilitas'   => $row[1] ?? null,
                    'lokasi'      => $row[2] ?? null,
                    'waktu_start' => $start,
                    'waktu_stop'  => $stop,
                    'kendala'     => $row[4] ?? null,
                    'keterangan'  => $row[6] ?? null,
                    'created_at'  => now(),
                    'updated_at'  => now()
                ]);

                $inserted++;
            }

            return response()->json([
                'message'    => 'Upload berhasil',
                'logbook_id' => $logbookId,
                'total_data' => $inserted
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Upload error',
                'message' => $e->getMessage(),
                'line'    => $e->getLine()
            ]);
        }
    }

    // =====================
    // SAVE CHAT SESSION
    // =====================
    public function saveSession(Request $request)
    {
        try {
            $sessionId = $request->session_id;
            $messages  = $request->messages ?? [];
            $title     = $request->title ?? 'Chat Baru';

            if (!$sessionId || empty($messages)) {
                return response()->json(['error' => 'Data tidak valid']);
            }

            DB::table('chat_sessions')->updateOrInsert(
                ['session_id' => $sessionId],
                [
                    'title'           => $title,
                    'last_message_at' => now(),
                    'updated_at'      => now(),
                    'created_at'      => now(),
                ]
            );

            DB::table('chat_messages')->where('session_id', $sessionId)->delete();

            $rows = [];
            foreach ($messages as $msg) {
                $role   = in_array($msg['role'] ?? '', ['user', 'assistant']) ? $msg['role'] : 'user';
                $rows[] = [
                    'session_id' => $sessionId,
                    'role'       => $role,
                    'content'    => $msg['content'] ?? '',
                    'time'       => $msg['time'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($rows)) {
                DB::table('chat_messages')->insert($rows);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // =====================
    // GET ALL SESSIONS
    // =====================
    public function getSessions()
    {
        try {
            $sessions = DB::table('chat_sessions')
                ->orderBy('last_message_at', 'desc')
                ->limit(50)
                ->get();

            return response()->json($sessions);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // =====================
    // GET MESSAGES BY SESSION
    // =====================
    public function getSessionMessages($sessionId)
    {
        try {
            $messages = DB::table('chat_messages')
                ->where('session_id', $sessionId)
                ->orderBy('id', 'asc')
                ->get();

            return response()->json($messages);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // =====================
    // DELETE SESSION
    // =====================
    public function deleteSession($sessionId)
    {
        try {
            DB::table('chat_messages')->where('session_id', $sessionId)->delete();
            DB::table('chat_sessions')->where('session_id', $sessionId)->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // =====================
    // HELPERS
    // =====================
    private function buildPayload($alat): array
    {
        $interval = (int) ($alat->interval_maintenance ?? 30);

        // Ambil maintenance terakhir
        $lastMaintenance = $alat->maintenances
            ->sortByDesc('tanggal_maintenance')
            ->first();

        // Jika belum pernah maintenance, pakai created_at alat sebagai acuan
        $acuan = $lastMaintenance
            ? Carbon::parse($lastMaintenance->tanggal_maintenance)
            : Carbon::parse($alat->created_at);

        $hariSejak   = (int) $acuan->diffInDays(now());
        $hariTersisa = max(0, $interval - $hariSejak);
        $persenJalan = min(100, round(($hariSejak / $interval) * 100));

        return [
            'nama_alat'                    => $alat->nama_alat,
            'divisi'                       => $alat->divisi,
            'lokasi'                       => $alat->lokasi,
            'interval_maintenance'         => $interval,
            'tanggal_maintenance_terakhir' => $acuan->toDateString(),
            'hari_sejak_maintenance'       => $hariSejak,
            'hari_tersisa'                 => $hariTersisa,
            'persen_jalan'                 => $persenJalan,
            'pernah_maintenance'           => $lastMaintenance ? true : false,
        ];
    }

    private function hitungPrioritas(int $hariSejak, int $interval): string
    {
        $persen = $interval > 0 ? ($hariSejak / $interval) * 100 : 100;

        if ($persen >= 100) return 'high';   // sudah lewat jadwal
        if ($persen >= 75)  return 'medium'; // sudah 75% dari interval
        return 'low';
    }

    private function hitungStatus(string $prioritas): string
    {
        return match ($prioritas) {
            'high'   => 'critical',
            'medium' => 'warning',
            default  => 'aman',
        };
    }

    // =====================
    // AI CALL
    // =====================
    private function callAIAnalysis(array $payload): array
    {
        $riwayat = DB::table('maintenance_schedules')
            ->where('alat_id', $payload['alat_id'] ?? 0)
            ->orderBy('terakhir_dilakukan', 'desc')
            ->get()
            ->map(function ($r) {
                $hariMenujuJadwal = now()->diffInDays($r->jadwal_berikutnya, false);
                return [
                    'jenis'              => $r->jenis_kegiatan,
                    'interval_hari'      => $r->interval_hari,
                    'terakhir_dilakukan' => $r->terakhir_dilakukan,
                    'jadwal_berikutnya'  => $r->jadwal_berikutnya,
                    'hari_menuju_jadwal' => $hariMenujuJadwal, // negatif = sudah lewat
                    'status'             => $hariMenujuJadwal < 0 ? 'TERLEWAT' : ($hariMenujuJadwal <= 7 ? 'SEGERA' : 'OK'),
                    'catatan_terakhir'   => $r->catatan,
                ];
            });

        $riwayatText = $riwayat->isNotEmpty()
            ? json_encode($riwayat, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            : 'Belum ada riwayat kegiatan tercatat.';
        $komponenMap = [
            // X-Ray
            'x-ray'           => 'belt conveyor, generator High Voltage (HV), detektor X-ray, monitor display operator, keyboard & mouse, cooling fan, power supply unit, lampu indikator status, roller conveyor, sistem interlock pintu',

            // WTMD & HHMD
            'wtmd'            => 'coil transmitter, coil receiver, panel kontrol, sensor sensitivitas, power supply, housing unit, indikator alarm LED/buzzer',
            'hhmd'            => 'baterai internal, coil sensor, indikator alarm, tombol on/off, housing body, strap/tali genggam',

            // CCTV
            'cctv'            => 'lensa kamera, image sensor, housing/casing outdoor, PoE switch, kabel UTP Cat6, NVR/DVR storage, hard disk, bracket mounting, IR illuminator (infrared), power adapter',

            // FIDS
            'fids'            => 'monitor LED/LCD display, mini PC (Lenovo/Zotac/Fujitsu), kabel HDMI/VGA, power supply, bracket mounting, koneksi jaringan LAN, software FIDS server',

            // IGCS (Radio Motorola)
            'igcs'            => 'baterai Li-ion, antena, modul PTT, speaker/mikrofon, charger dock, housing unit, repeater/base station (untuk desktop), konektor RF',

            // PAS (Public Address System)
            'pas'             => 'amplifier TOA, speaker ceiling/horn, kabel audio, system manager VX-2000, surveillance frame, power switch panel, CD/FM tuner, microphone RM-200X',
            'amplifier'       => 'modul amplifier, kapasitor filter, transistor output, kipas pendingin, konektor input/output XLR, power supply internal',

            // PIONA / Monitor Check-in
            'monitor'         => 'panel display Sharp/Samsung, mini PC Intel NUC, kabel HDMI, power adapter, bracket meja, koneksi LAN',

            // Fire Alarm
            'fire alarm'      => 'smoke detector, heat detector, panel kontrol Nohmi, modul addressable, baterai backup, alarm bell/sirene, kabel fire-rated, sprinkler head',

            // PABX
            'pabx'            => 'card trunk analog/IP, card extension, power supply unit, baterai backup, kabel telepon, handset KX-T7705X, konektor RJ11/RJ45',

            // Access Control
            'access control'  => 'face recognition module, card reader RFID, electromagnetic lock, power supply 12V, kabel data RS485, controller board, housing unit, tombol exit',

            // WiFi
            'wifi'            => 'access point unit, antena omni/directional, kabel UTP PoE, PoE injector/switch, mounting bracket, konfigurasi SSID/VLAN',

            // Master Clock
            'master clock'    => 'master controller Mobatime, display clock slave, kabel sinkronisasi, power supply, antena GPS/NTP receiver, baterai backup',

            // Digital Banner / E-Banner
            'digban'          => 'panel display LED/LCD, media player, kabel HDMI, power supply, bracket mounting, konten management system (CMS)',
            'e-banner'        => 'panel display Sony/Sharp, media player, kabel HDMI, power supply, bracket mounting, konten management system (CMS)',

            // Intercom Lift
            'intercomm'       => 'unit intercom Dahua, speaker/mikrofon, kabel audio, power supply, konektor ke panel lift',
            'intercom'        => 'unit intercom Dahua, speaker/mikrofon, kabel audio, power supply, konektor ke panel lift',

            // Crash Bell
            'crash bell'      => 'bell/sirene elektrik, kabel kontrol, tombol aktivasi, power supply, housing outdoor',

            // Customer Touchpoint Feedback
            'customer touchpoint' => 'touchscreen panel, housing unit, power adapter, koneksi WiFi/LAN, software feedback, baterai backup',
            'touchpoint'          => 'touchscreen panel, housing unit, power adapter, koneksi WiFi/LAN, software feedback, baterai backup',

            // TV Hiburan
            'tv hiburan'      => 'panel LCD/LED Samsung, tuner IPTV/antena, kabel HDMI/coaxial, power supply, remote control, bracket mounting',

            // MATV/IPTV
            'matv'            => 'headend unit, splitter/combiner, kabel coaxial RG6, amplifier distribusi, set-top box, antena MATV',
            'iptv'            => 'set-top box, kabel LAN, switch jaringan, server IPTV, panel display',

            // Car Call / Sound Bank / Boarding Sound
            'car call'        => 'unit pemanggil, speaker, kabel audio, power supply, tombol aktivasi',
            'sound bank'      => 'modul audio, storage media, amplifier, kabel audio, power supply',
            'boarding sound'  => 'modul audio, speaker, kabel audio, power supply, sistem trigger otomatis',

            // Running Text
            'running text'    => 'panel LED matrix, controller board, kabel data, power supply, housing frame',
        ];

        $namaLower = strtolower($payload['nama_alat'] ?? '');
        $komponen  = 'komponen utama alat';

        foreach ($komponenMap as $keyword => $comp) {
            if (str_contains($namaLower, $keyword)) {
                $komponen = $comp;
                break;
            }
        }

        $prompt = "
Kamu adalah teknisi senior predictive maintenance di Bandar Udara Depati Amir.

Data alat:
" . json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "

Komponen alat: {$komponen}

Riwayat & jadwal kegiatan maintenance:
{$riwayatText}

Berikan analisa dalam format JSON (langsung JSON, tanpa teks lain):
{
  \"penyebab\": \"kondisi alat saat ini berdasarkan riwayat dan interval\",
  \"rekomendasi\": \"tindakan spesifik yang harus dilakukan, sebutkan kegiatan mana yang SEGERA atau TERLEWAT, komponen apa yang dicek\"
}
";

        try {
            $response = Http::timeout(60)->withHeaders([
                'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                "model"    => "openai/gpt-oss-20b:free",
                "messages" => [
                    [
                        "role"    => "system",
                        "content" => "Kamu teknisi senior maintenance bandara Depati Amir. Jawab HANYA dengan JSON valid. Rekomendasi harus SPESIFIK menyebut nama komponen dari daftar yang diberikan. Jangan jawaban generik seperti 'maintenance rutin'. Gunakan Bahasa Indonesia teknis."
                    ],
                    [
                        "role"    => "user",
                        "content" => $prompt
                    ],
                ],
            ]);

            $result = $response->json();
            $text   = $result['choices'][0]['message']['content'] ?? null;

            if (!$text || trim($text) === '') {
                return ['penyebab' => 'AI tidak merespon', 'rekomendasi' => '-'];
            }

            $text    = preg_replace('/```json|```/i', '', $text);
            $text    = trim($text);
            $decoded = json_decode($text, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return [
                    'penyebab'    => $decoded['penyebab']    ?? '-',
                    'rekomendasi' => $decoded['rekomendasi'] ?? '-',
                ];
            }

            return ['penyebab' => $text, 'rekomendasi' => '-'];
        } catch (\Exception $e) {
            return [
                'penyebab'    => 'Error: ' . $e->getMessage(),
                'rekomendasi' => '-',
            ];
        }
    }

    public function catatMaintenance(Request $request)
    {
        DB::table('maintenance_schedules')->updateOrInsert(
            [
                'alat_id'        => $request->alat_id,
                'jenis_kegiatan' => $request->jenis_kegiatan,
            ],
            [
                'terakhir_dilakukan' => $request->tanggal ?? now()->toDateString(),
                'dilakukan_oleh'     => $request->dilakukan_oleh,
                'catatan'            => $request->catatan,
                'updated_at'         => now(),
            ]
        );

        return response()->json(['message' => 'Riwayat berhasil dicatat']);
    }
}
