<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;
class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelas = auth()->user()->kelas->first();

        $siswa = Siswa::with('kelas', 'nilai')
                    ->where('kelas_id', $kelas->id)
                    ->get();

        return view('pelatih.nilai.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = auth()->user()->kelas->first();

        $siswa = Siswa::where('kelas_id', $kelas->id)->get();

        return view('pelatih.nilai.create', compact('siswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'wiraga' => 'required|integer|min:0|max:100',
            'wirama' => 'required|integer|min:0|max:100',
            'wirasa' => 'required|integer|min:0|max:100',
        ]);

               $nilaiAkhir = round(
            (
                $request->wiraga +
                $request->wirama +
                $request->wirasa
            ) / 3,
            2
        );

        Nilai::create([
            'siswa_id' => $request->siswa_id,
            'wiraga' => $request->wiraga,
            'wirama' => $request->wirama,
            'wirasa' => $request->wirasa,
            'nilai_akhir' => $nilaiAkhir,
        ]);

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil disimpan.');
            }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nilai $nilai)
    {
        return view('pelatih.nilai.edit', compact('nilai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'wiraga' => 'required|integer|min:0|max:100',
            'wirama' => 'required|integer|min:0|max:100',
            'wirasa' => 'required|integer|min:0|max:100',
        ]);

        $nilaiAkhir = round(
            (
                $request->wiraga +
                $request->wirama +
                $request->wirasa
            ) / 3,
            2
        );

        $nilai->update([
            'wiraga' => $request->wiraga,
            'wirama' => $request->wirama,
            'wirasa' => $request->wirasa,
            'nilai_akhir' => $nilaiAkhir,
        ]);

return redirect()->route('nilai.index')
    ->with('success', 'Nilai berhasil diperbarui.');

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function adminIndex()
    {
        $siswa = Siswa::with('kelas', 'nilai')->get();

        return view('admin.nilai.index', compact('siswa'));
    }
}
