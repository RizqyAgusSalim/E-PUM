<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;

class ProyekController extends Controller
{
    /**
     * Constructor - Middleware cek role mahasiswa
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->isMahasiswa()) {
                return $next($request);
            }

            abort(403, 'Unauthorized action.');
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proyeks = Auth::user()
            ->proyeks()
            ->latest()
            ->get();

        return view('mahasiswa.proyek.index', compact('proyeks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('mahasiswa.proyek.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'required|string',
            'kategori'         => 'required|exists:kategoris,nama',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'required|date|after:tanggal_mulai',
            'file'             => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('proyek_files', 'public');
        }

        Proyek::create([
            'user_id'         => Auth::id(),
            'judul'           => $validated['judul'],
            'deskripsi'       => $validated['deskripsi'],
            'kategori'        => $validated['kategori'],
            'tanggal_mulai'   => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'status'          => 'draft',
            'file_path'       => $filePath,
        ]);

        return redirect()
            ->route('mahasiswa.proyek.index')
            ->with('success', 'Proyek berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403);
        }

        return view('mahasiswa.proyek.show', compact('proyek'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403);
        }

        if ($proyek->status !== 'draft') {
            return redirect()
                ->route('mahasiswa.proyek.show', $proyek)
                ->with('error', 'Proyek yang sudah disubmit tidak bisa diedit!');
        }

        $kategoris = Kategori::all();
        return view('mahasiswa.proyek.edit', compact('proyek', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403);
        }

        if ($proyek->status !== 'draft') {
            return redirect()
                ->route('mahasiswa.proyek.index')
                ->with('error', 'Proyek yang sudah disubmit tidak bisa diedit!');
        }

        $validated = $request->validate([
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'required|string',
            'kategori'         => 'required|exists:kategoris,nama',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'required|date|after:tanggal_mulai',
            'file'             => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $filePath = $proyek->file_path;

        if ($request->hasFile('file')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }

            $filePath = $request->file('file')->store('proyek_files', 'public');
        }

        $proyek->update([
            'judul'           => $validated['judul'],
            'deskripsi'       => $validated['deskripsi'],
            'kategori'        => $validated['kategori'],
            'tanggal_mulai'   => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'file_path'       => $filePath,
        ]);

        return redirect()
            ->route('mahasiswa.proyek.index')
            ->with('success', 'Proyek berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403);
        }

        if ($proyek->status !== 'draft') {
            return redirect()
                ->route('mahasiswa.proyek.index')
                ->with('error', 'Proyek yang sudah disubmit tidak bisa dihapus!');
        }

        if ($proyek->file_path) {
            Storage::disk('public')->delete($proyek->file_path);
        }

        $proyek->delete();

        return redirect()
            ->route('mahasiswa.proyek.index')
            ->with('success', 'Proyek berhasil dihapus!');
    }

    /**
     * Submit proyek untuk direview admin
     */
    public function submit(Proyek $proyek)
    {
        if ($proyek->user_id !== Auth::id()) {
            abort(403);
        }

        if ($proyek->status !== 'draft') {
            return redirect()
                ->route('mahasiswa.proyek.index')
                ->with('error', 'Proyek sudah disubmit sebelumnya!');
        }

        $proyek->update([
            'status' => 'submitted'
        ]);

        return redirect()
            ->route('mahasiswa.proyek.index')
            ->with('success', 'Proyek berhasil disubmit untuk direview!');
    }
}