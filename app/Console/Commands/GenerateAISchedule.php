<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Alat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class GenerateAISchedule extends Command
{
    protected $signature   = 'ai:generate-schedule';
    protected $description = 'Generate jadwal predictive maintenance otomatis berbasis AI';

    public function handle()
    {
        $this->info('[' . now() . '] Mulai generate jadwal AI...');

        $alatList = Alat::with(['maintenances'])->get();
        $aiCount  = 0;
        $generated = 0;

        foreach ($alatList as $alat) {

            $interval = (int) ($alat->interval_maintenance ?? 30);

            // Ambil maintenance terakhir
            $lastMaintenance = $alat->maintenances
                ->sortByDesc('tanggal_maintenance')
                ->first();

            // Fallback ke created_at jika belum pernah maintenance
            $acuan = $lastMaintenance
                ? Carbon::parse($lastMaintenance->tanggal_maintenance)
                : Carbon::parse($alat->created_at);

            $hariSejak   = (int) $acuan->diffInDays(now());
            $hariTersisa = max(0, $interval - $hariSejak);
            $persenJalan = $interval > 0 ? min(100, round(($hariSejak / $interval) * 100)) : 100;

            $payload = [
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

            // Hitung prioritas & status
            $persen    = $interval > 0 ? ($hariSejak / $interval) * 100 : 100;
            $prioritas = $persen >= 100 ? 'high' : ($persen >= 75 ? 'medium' : 'low');
            $status    = match ($prioritas) {
                'high'   => 'critical',
                'medium' => 'warning',
                default  => 'aman',
            };

            // Tanggal prediksi maintenance berikutnya
            $tanggal = now()->addDays(
                $prioritas === 'high'
                    ? rand(1, 3)
                    : ($prioritas === 'medium' ? rand(4, 7) : rand(8, 14))
            );

            // Panggil AI hanya untuk critical/warning, max 5 per run
            $rekomendasi = 'Maintenance rutin sesuai jadwal';
            if (in_array($status, ['critical', 'warning']) && $aiCount < 5) {
                $rekomendasi = $this->callAI($payload);
                $aiCount++;
            }

            DB::table('ai_results')->updateOrInsert(
                ['alat_id' => $alat->id],
                [
                    'status'           => $status,
                    'prioritas'        => $prioritas,
                    'tanggal_prediksi' => $tanggal,
                    'rekomendasi'      => $rekomendasi,
                    'updated_at'       => now(),
                ]
            );

            $generated++;
            $this->line("  ✓ {$alat->nama_alat} → {$status} ({$prioritas})");
        }

        // Catat log generate
        DB::table('ai_generate_logs')->insert([
            'total_alat'  => $generated,
            'ai_calls'    => $aiCount,
            'generated_at' => now(),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        $this->info('[' . now() . '] Selesai. Total: ' . $generated . ' alat, AI calls: ' . $aiCount);

        return Command::SUCCESS;
    }

    private function callAI(array $payload): string
    {
        try {
            $response = Http::timeout(60)->withHeaders([
                'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                "model"    => "openai/gpt-oss-120b:free",
                "messages" => [
                    [
                        "role"    => "system",
                        "content" => "Kamu AI predictive maintenance. Jawab HANYA dengan JSON valid, tanpa penjelasan tambahan, tanpa markdown."
                    ],
                    [
                        "role"    => "user",
                        "content" => "Data alat:\n" . json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\nBerikan JSON:\n{\"penyebab\":\"...\",\"rekomendasi\":\"...\"}"
                    ],
                ],
            ]);

            $text = $response->json()['choices'][0]['message']['content'] ?? null;
            if (!$text) return 'Maintenance rutin sesuai jadwal';

            $text    = trim(preg_replace('/```json|```/i', '', $text));
            $decoded = json_decode($text, true);

            return $decoded['rekomendasi'] ?? 'Maintenance rutin sesuai jadwal';
        } catch (\Exception $e) {
            $this->warn('AI error: ' . $e->getMessage());
            return 'Maintenance rutin sesuai jadwal';
        }
    }
}
