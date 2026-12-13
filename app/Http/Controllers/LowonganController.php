<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowonganController extends Controller
{
    /** Halaman Keberlanjutan & Karier + daftar lowongan. */
    public function index(): View
    {
        return view('keberlanjutan', [
            'lowongan' => Lowongan::urut()->get(),
        ]);
    }

    /** Detail lowongan + form lamaran. */
    public function show(Lowongan $lowongan): View
    {
        $this->pastikanBuka($lowongan);

        return view('lamar', ['lowongan' => $lowongan]);
    }

    /** Simpan lamaran. */
    public function store(Request $request, Lowongan $lowongan): RedirectResponse
    {
        $this->pastikanBuka($lowongan);

        $data = $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:100'],
            'link_cv' => ['nullable', 'url', 'max:255'],
        ]);

        $lowongan->lamaran()->create($data);

        return redirect()
            ->route('lamar.show', $lowongan)
            ->with('sukses', 'Lamaran terkirim!');
    }

    private function pastikanBuka(Lowongan $lowongan): void
    {
        abort_unless($lowongan->isBuka(), 404, 'Lowongan ini sudah penuh atau tidak ditemukan.');
    }
}
