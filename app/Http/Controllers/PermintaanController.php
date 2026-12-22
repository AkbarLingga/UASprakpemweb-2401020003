<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Models\Ruang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    /**
     * Admin melihat semua permintaan; pemohon hanya miliknya sendiri.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $permintaans = ($user->isAdmin() ? Permintaan::query() : $user->permintaans())
            ->with(['user', 'ruang'])
            ->orderBy('id')
            ->get();

        return view('permintaan.index', compact('permintaans'));
    }

    public function create(): View
    {
        $ruangs = Ruang::orderBy('kode')->get();

        return view('permintaan.create', compact('ruangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        // TODO starter: belum ada validasi; data diambil langsung dari form.
        Permintaan::create($request->all() + ['kode' => Permintaan::buatKodeBaru()]);

        return redirect()->route('permintaan.index');
    }

    public function show(Permintaan $permintaan): View
    {
        $permintaan->load(['user', 'ruang']);

        return view('permintaan.show', compact('permintaan'));
    }

    /**
     * Pemohon membatalkan permintaannya yang masih menunggu (dibatasi PermintaanPolicy::batal).
     */
    public function destroy(Permintaan $permintaan): RedirectResponse
    {
        $kode = $permintaan->kode;
        $permintaan->delete();

        return redirect()->route('permintaan.index')->with('pesan', "Permintaan {$kode} dibatalkan.");
    }

    public function putuskan(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $permintaan->update($request->only('status', 'catatan_admin'));

        return redirect()->route('permintaan.show', $permintaan);
    }
}
