<?php

namespace App\Http\Controllers;

use App\Models\Suggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class SuggestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = [
            'Pelayanan',
            'Fasilitas',
            'Kebersihan',
            'Keamanan',
            'Administrasi',
            'Farmasi',
            'Lainnya'
        ];

        $unit = [
            'IGD',
            'Poliklinik',
            'Rawat Inap',
            'Farmasi',
            'Laboratorium',
            'Kasir',
            'Area Parkir',
            'Ruang Tunggu',
            'Lainnya'
        ];

        return view('user.saran-form', compact('kategori', 'unit'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string',
            'unit_bagian' => 'required|string',
            'kepentingan' => 'required|string',
            'isi_saran' => 'required|min:10'
        ]);

        $saran = Suggestion::create([
            'kode_saran' => Suggestion::generateKode(),
            'kategori' => $request->kategori,
            'unit_bagian' => $request->unit_bagian,
            'kepentingan' => $request->kepentingan,
            'isi_saran' => $request->isi_saran,
        ]);

        return redirect()
            ->route('saran.show', ['id' => Crypt::encrypt($saran->id)])
            ->with('success', 'Saran Anda sudah terkirim. Terima kasih 🙏');
    }

    public function show($id)
    {
        $dec = Crypt::decrypt($id);
        $saran = Suggestion::findOrFail($dec);
        return view('user.saran-show', compact('saran'));
    }

    public function track($kode)
    {
        $saran = Suggestion::where('kode_saran', strtoupper($kode))->first();

        if (!$saran) {
            return back()->withErrors(['kode_laporan' => 'Kode tidak ditemukan.']);
        }

        return view('user.saran-show', compact('saran'));
    }

    /**
     * Display the specified resource.
     */

}
