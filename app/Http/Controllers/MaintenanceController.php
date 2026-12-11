<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Maintenance;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $activeDivisi = $request->query('divisi', session('active_divisi', 'all'));
        $query = Maintenance::with('alat')->orderBy('tanggal_maintenance', 'desc')->latest('id');

        if ($activeDivisi !== 'all' && in_array($activeDivisi, ['Technology', 'Equipment'], true)) {
            $query->whereHas('alat', function ($q) use ($activeDivisi) {
                $q->where('divisi', $activeDivisi)->orWhere('kategori', $activeDivisi);
            });
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('alat', fn ($a) => $a->where('nama_alat', 'like', "%{$s}%")->orWhere('kode_alat', 'like', "%{$s}%"))
                    ->orWhere('teknisi', 'like', "%{$s}%");
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_maintenance', $request->jenis);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi_setelah', $request->kondisi);
        }

        if ($request->filled('teknisi')) {
            $query->where('teknisi', $request->teknisi);
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_maintenance', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_maintenance', '<=', $request->sampai);
        }

        $maintenances = $query->paginate(12)->withQueryString();
        $teknisiList = Maintenance::select('teknisi')->whereNotNull('teknisi')->where('teknisi', '!=', '')->distinct()->orderBy('teknisi')->pluck('teknisi');

        return view('maintenance.index', compact('maintenances', 'teknisiList', 'activeDivisi'));
    }

    public function create(Request $request)
    {
        $alats = Alat::orderBy('nama_alat')->get(['id', 'kode_alat', 'nama_alat', 'divisi', 'kategori', 'lokasi', 'status']);
        $users = User::orderBy('name')->get(['id', 'name']);
        $selectedAlatId = $request->query('alat_id');
        $selectedJenis = $request->query('jenis');

        return view('maintenance.create', compact('alats', 'users', 'selectedAlatId', 'selectedJenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'tanggal_maintenance' => 'required|date',
            'jenis_maintenance' => 'required',
            'teknisi' => 'required',
            'kondisi_setelah' => 'required',
            'durasi' => 'nullable|integer',
            'biaya' => 'nullable|numeric',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/maintenance'), $filename);
            $data['foto'] = $filename;
        }

        Maintenance::create($data);

        return redirect()->route('maintenance.index')
            ->with('success', 'Data maintenance berhasil ditambahkan');
    }

    public function edit(Maintenance $maintenance)
    {
        $alats = Alat::orderBy('nama_alat')->get(['id', 'kode_alat', 'nama_alat', 'divisi', 'kategori', 'lokasi', 'status']);
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('maintenance.edit', compact('maintenance', 'alats', 'users'));
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'tanggal_maintenance' => 'required|date',
            'jenis_maintenance' => 'required',
            'teknisi' => 'required',
            'kondisi_setelah' => 'required',
            'durasi' => 'nullable|integer',
            'biaya' => 'nullable|numeric',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/maintenance'), $filename);
            $data['foto'] = $filename;
        }

        $maintenance->update($data);

        return redirect()->route('maintenance.index')
            ->with('success', 'Data maintenance berhasil diperbarui');
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();

        return back()->with('success', 'Data maintenance dihapus');
    }

    public function exportPdf(Request $request)
    {
        $query = Maintenance::with('alat')
            ->orderBy('tanggal_maintenance', 'desc');

        if ($request->kondisi) {
            $query->where('kondisi_setelah', $request->kondisi);
        }

        if ($request->jenis) {
            $query->where('jenis_maintenance', $request->jenis);
        }

        if ($request->search) {
            $query->whereHas('alat', function ($q) use ($request) {
                $q->where('nama_alat', 'like', '%' . $request->search . '%');
            });
        }

        $maintenances = $query->get();

        $pdf = Pdf::loadView('maintenance.export-pdf', [
            'maintenances' => $maintenances,
            'exportedAt' => now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
            'filters' => $request->only(['kondisi', 'jenis', 'search']),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-maintenance-' . now()->format('Ymd-His') . '.pdf');
    }
}
