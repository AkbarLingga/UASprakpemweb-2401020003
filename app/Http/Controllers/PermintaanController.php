<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Models\Ruang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    public function index(): View
    {
        // TODO starter: semua akun melihat semua permintaan.
        $permintaans = Permintaan::with(['user', 'ruang'])->orderBy('id')->get();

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

    public function putuskan(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $permintaan->update($request->only('status', 'catatan_admin'));

        return redirect()->route('permintaan.show', $permintaan);
    }
}
