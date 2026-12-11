<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kerusakan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KerusakanController extends Controller
{
    public function index(Request $request)
    {
        $activeDivisi = $request->query('divisi', session('active_divisi', 'all'));
        $query = Kerusakan::with('alat')->orderBy('tanggal_kerusakan', 'desc')->latest('id');

        if ($activeDivisi !== 'all' && in_array($activeDivisi, ['Technology', 'Equipment'], true)) {
            $query->whereHas('alat', function ($q) use ($activeDivisi) {
                $q->where('divisi', $activeDivisi)->orWhere('kategori', $activeDivisi);
            });
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('alat', fn ($a) => $a->where('nama_alat', 'like', "%{$s}%")->orWhere('kode_alat', 'like', "%{$s}%"))
                    ->orWhere('pelapor', 'like', "%{$s}%")
                    ->orWhere('gejala', 'like', "%{$s}%");
            });
        }

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kerusakans = $query->paginate(12)->withQueryString();

        return view('kerusakan.index', compact('kerusakans', 'activeDivisi'));
    }

    public function create(Request $request)
    {
        $alats = Alat::orderBy('nama_alat')->get(['id', 'kode_alat', 'nama_alat', 'divisi', 'kategori', 'lokasi', 'status']);
        $selectedAlatId = $request->query('alat_id');

        return view('kerusakan.create', compact('alats', 'selectedAlatId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'tanggal_kerusakan' => 'required|date',
            'pelapor' => 'required|string|max:100',
            'gejala' => 'required|string',
            'tingkat' => 'required|in:ringan,sedang,berat,kritis',
            'status' => 'required|in:belum ditangani,diproses,selesai',
            'downtime_jam' => 'nullable|integer',
            'estimasi_biaya' => 'nullable|numeric',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'catatan' => 'nullable|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/kerusakan'), $filename);
            $data['foto'] = $filename;
        }

        Kerusakan::create($data);

        return redirect()->route('kerusakan.index')
            ->with('success', 'Kerusakan berhasil dicatat');
    }

    public function edit(Kerusakan $kerusakan)
    {
        $alats = Alat::orderBy('nama_alat')->get(['id', 'kode_alat', 'nama_alat', 'divisi', 'kategori', 'lokasi', 'status']);

        return view('kerusakan.edit', compact('kerusakan', 'alats'));
    }

    public function update(Request $request, Kerusakan $kerusakan)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'tanggal_kerusakan' => 'required|date',
            'pelapor' => 'required|string|max:100',
            'gejala' => 'required|string',
            'tingkat' => 'required|in:ringan,sedang,berat,kritis',
            'status' => 'required|in:belum ditangani,diproses,selesai',
            'downtime_jam' => 'nullable|integer',
            'estimasi_biaya' => 'nullable|numeric',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'catatan' => 'nullable|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/kerusakan'), $filename);
            $data['foto'] = $filename;
        }

        $kerusakan->update($data);

        return redirect()->route('kerusakan.index')
            ->with('success', 'Data kerusakan diperbarui');
    }

    public function destroy(Kerusakan $kerusakan)
    {
        $kerusakan->delete();

        return back()->with('success', 'Data kerusakan dihapus');
    }

    public function exportPdf(Request $request)
    {
        $query = Kerusakan::with('alat')
            ->orderBy('tanggal_kerusakan', 'desc');

        if ($request->tingkat) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->whereHas('alat', function ($q) use ($request) {
                $q->where('nama_alat', 'like', '%' . $request->search . '%');
            })->orWhere('pelapor', 'like', '%' . $request->search . '%');
        }

        $kerusakans = $query->get();

        $pdf = Pdf::loadView('kerusakan.export-pdf', [
            'kerusakans' => $kerusakans,
            'exportedAt' => now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
            'filters' => $request->only(['tingkat', 'status', 'search']),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-kerusakan-' . now()->format('Ymd-His') . '.pdf');
    }
}
