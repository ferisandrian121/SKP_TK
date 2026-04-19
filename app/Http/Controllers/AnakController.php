<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use Illuminate\Http\Request;

class AnakController extends Controller
{
    // 🔹 Bobot AHP (sementara hardcode)
    private function bobotAHP()
    {
        return [
            'kognitif' => 0.4,
            'motorik' => 0.3,
            'sosial' => 0.2,
            'membaca' => 0.1
        ];
    }

    // 🔹 Hitung nilai akhir
    private function hitungNilai($anak)
    {
        $bobot = $this->bobotAHP();

        return 
            ($anak->kognitif * $bobot['kognitif']) +
            ($anak->motorik * $bobot['motorik']) +
            ($anak->sosial * $bobot['sosial']) +
            ($anak->membaca * $bobot['membaca']);
    }

    // 🔹 Status kesiapan
    private function getStatus($nilai)
    {
        if ($nilai >= 80) return 'Siap';
        if ($nilai >= 60) return 'Bimbingan';
        return 'Belum';
    }

    // 🔹 Tampilkan data + AHP + ranking
    public function index()
    {
        $data = Anak::all();

        // Hitung nilai AHP
        foreach ($data as $d) {
            $d->nilai_akhir = $this->hitungNilai($d);
            $d->status = $this->getStatus($d->nilai_akhir);
        }

        // Ranking (urut dari tertinggi)
        $data = $data->sortByDesc('nilai_akhir')->values();

        // Tambahkan ranking
        foreach ($data as $i => $d) {
            $d->ranking = $i + 1;
        }

        return view('anak.index', compact('data'));
    }

    // 🔹 Form input
    public function create()
    {
        return view('anak.create');
    }

    // 🔹 Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|numeric',
            'asal_tk' => 'required',
            'kognitif' => 'required|numeric',
            'motorik' => 'required|numeric',
            'sosial' => 'required|numeric',
            'membaca' => 'required|numeric',
        ]);

        Anak::create($request->all());

        return redirect()->route('anak.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // 🔹 Edit
    public function edit($id)
    {
        $anak = Anak::findOrFail($id);
        return view('anak.edit', compact('anak'));
    }

    // 🔹 Update
    public function update(Request $request, $id)
    {
        $anak = Anak::findOrFail($id);

        $anak->update($request->all());

        return redirect()->route('anak.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // 🔹 Hapus
    public function destroy($id)
    {
        $anak = Anak::findOrFail($id);
        $anak->delete();

        return redirect()->route('anak.index')
            ->with('success', 'Data berhasil dihapus');
    }
}