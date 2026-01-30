<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proyek;
use App\Models\User;

class ProyekController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proyeks = Proyek::with('user')->latest()->paginate(15);
        
        return view('admin.proyek.index', compact('proyeks'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Proyek $proyek)
    {
        $proyek->load('user');
        
        return view('admin.proyek.show', compact('proyek'));
    }

    /**
     * Filter proyek by status.
     */
    public function filter($status)
    {
        $proyeks = Proyek::with('user')
            ->where('status', $status)
            ->latest()
            ->paginate(15);
        
        return view('admin.proyek.index', compact('proyeks', 'status'));
    }

    /**
     * Approve the specified proyek.
     */
    public function approve(Request $request, Proyek $proyek)
    {
        $request->validate([
            'feedback' => 'nullable|string|max:500',
        ]);

        $proyek->update([
            'status' => 'approved',
            'feedback' => $request->feedback,
        ]);

        return redirect()
            ->route('admin.proyek.show', $proyek)
            ->with('success', '✅ Proyek berhasil disetujui!');
    }

    /**
     * Reject the specified proyek.
     */
    public function reject(Request $request, Proyek $proyek)
    {
        $request->validate([
            'feedback' => 'required|string|max:500',
        ]);

        $proyek->update([
            'status' => 'rejected',
            'feedback' => $request->feedback,
        ]);

        return redirect()
            ->route('admin.proyek.index')
            ->with('success', '❌ Proyek berhasil ditolak! Feedback telah dikirim ke mahasiswa.');
    }

    /**
     * Reset proyek to draft status.
     */
    public function reset(Proyek $proyek)
    {
        $proyek->update([
            'status' => 'draft',
            'feedback' => null,
        ]);

        return redirect()
            ->route('admin.proyek.index')
            ->with('success', '🔙 Proyek berhasil direset ke draft! Mahasiswa dapat melakukan perbaikan.');
    }
}