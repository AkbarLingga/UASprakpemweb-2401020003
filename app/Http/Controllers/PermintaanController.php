<?php

namespace App\Http\Controllers;

use App\Http\Requests\PutuskanPermintaanRequest;
use App\Http\Requests\StorePermintaanRequest;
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

    /**
     * user_id diambil dari akun yang login dan status awal ditetapkan server,
     * sehingga nilai user_id/status yang dikirim lewat form diabaikan.
     */
    public function store(StorePermintaanRequest $request): RedirectResponse
    {
        $permintaan = $request->user()->permintaans()->create([
            ...$request->validated(),
            'kode' => Permintaan::buatKodeBaru(),
            'status' => Permintaan::STATUS_MENUNGGU,
        ]);

        return redirect()->route('permintaan.index')
            ->with('pesan', "Permintaan {$permintaan->kode} tersimpan dengan status menunggu.");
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

    /**
     * Admin menyetujui atau menolak permintaan yang masih menunggu (dibatasi PermintaanPolicy::putuskan).
     */
    public function putuskan(PutuskanPermintaanRequest $request, Permintaan $permintaan): RedirectResponse
    {
        $permintaan->update($request->validated());

        return redirect()->route('permintaan.show', $permintaan)
            ->with('pesan', "Permintaan {$permintaan->kode} {$permintaan->status}.");
    }
}
