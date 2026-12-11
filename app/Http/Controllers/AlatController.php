<?php

namespace App\Http\Controllers;

use App\Imports\EquipmentImport;
use App\Imports\TechnologyImport;
use App\Models\Alat;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $activeDivisi = $request->query('divisi', session('active_divisi', 'all'));
        $query = Alat::with([
            'maintenances' => fn ($q) => $q->orderBy('tanggal_maintenance', 'desc'),
            'aiResult',
        ]);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_alat', 'like', '%' . $s . '%')
                    ->orWhere('kode_alat', 'like', '%' . $s . '%')
                    ->orWhere('lokasi', 'like', '%' . $s . '%')
                    ->orWhere('merek', 'like', '%' . $s . '%');
            });
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->lokasi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($activeDivisi !== 'all' && in_array($activeDivisi, ['Technology', 'Equipment'], true)) {
            $query->where(function ($q) use ($activeDivisi) {
                $q->where('divisi', $activeDivisi)->orWhere('kategori', $activeDivisi);
            });
        }

        $allowedSorts = ['nama_alat', 'kode_alat', 'lokasi', 'status', 'created_at'];
        $sort = in_array($request->get('sort'), $allowedSorts, true) ? $request->get('sort') : 'created_at';
        $dir = $request->get('dir') === 'asc' ? 'asc' : 'desc';

        $perPage = (int) $request->get('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $alats = $query->orderBy($sort, $dir)->paginate($perPage)->withQueryString();
        $lokasis = Alat::select('lokasi')->whereNotNull('lokasi')->distinct()->orderBy('lokasi')->pluck('lokasi');

        $hasDistinctKategori = $alats->getCollection()->contains(function ($item) {
            $div = trim((string) ($item->divisi ?? ''));
            $kat = trim((string) ($item->kategori ?? ''));
            return $kat !== '' && strcasecmp($div, $kat) !== 0;
        });

        return view('alat.index', compact('alats', 'lokasis', 'activeDivisi', 'hasDistinctKategori', 'perPage', 'sort', 'dir'));
    }

    public function show(Alat $alat)
    {
        $alat->load([
            'maintenances' => fn ($q) => $q->orderBy('tanggal_maintenance', 'desc'),
            'kerusakans' => fn ($q) => $q->orderBy('tanggal_kerusakan', 'desc'),
            'aiResult',
        ]);

        return view('alat.show', compact('alat'));
    }

    public function create()
    {
        return view('alat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_alat' => 'required|unique:alats,kode_alat',
            'nama_alat' => 'required',
            'divisi' => 'required',
            'kategori' => 'required',
            'lokasi' => 'required',
            'merek' => 'nullable|string',
            'tipe' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'tahun_pembuatan' => 'nullable|integer',
            'jumlah_unit' => 'nullable|integer|min:1',
            'interval_maintenance' => 'nullable|integer|min:1',
        ]);

        Alat::create([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'divisi' => $request->divisi,
            'kategori' => $request->kategori,
            'lokasi' => $request->lokasi,
            'merek' => $request->merek,
            'tipe' => $request->tipe,
            'serial_number' => $request->serial_number,
            'tahun_pembuatan' => $request->tahun_pembuatan,
            'jumlah_unit' => $request->jumlah_unit ?? 1,
            'interval_maintenance' => $request->interval_maintenance ?? 30,
        ]);

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }

    public function edit(Alat $alat)
    {
        return view('alat.edit', compact('alat'));
    }

    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'kode_alat' => 'required|unique:alats,kode_alat,' . $alat->id,
            'nama_alat' => 'required',
            'divisi' => 'required',
            'kategori' => 'required',
            'lokasi' => 'required',
            'merek' => 'nullable|string',
            'tipe' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'tahun_pembuatan' => 'nullable|integer',
            'jumlah_unit' => 'nullable|integer|min:1',
            'interval_maintenance' => 'nullable|integer|min:1',
        ]);

        $alat->update([
            'kode_alat' => $request->kode_alat,
            'nama_alat' => $request->nama_alat,
            'divisi' => $request->divisi,
            'kategori' => $request->kategori,
            'lokasi' => $request->lokasi,
            'merek' => $request->merek,
            'tipe' => $request->tipe,
            'serial_number' => $request->serial_number,
            'tahun_pembuatan' => $request->tahun_pembuatan,
            'jumlah_unit' => $request->jumlah_unit ?? 1,
            'interval_maintenance' => $request->interval_maintenance ?? 30,
        ]);

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil diperbarui');
    }

    public function destroy(Alat $alat)
    {
        $alat->delete();
        return back()->with('success', 'Alat berhasil dihapus');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
            'divisi' => 'required',
        ]);

        if ($request->divisi == 'Technology') {
            Excel::import(new TechnologyImport, $request->file('file'));
        } else {
            Excel::import(new EquipmentImport, $request->file('file'));
        }

        return redirect()->route('alat.index')
            ->with('success', 'Data alat berhasil diimport');
    }
}
