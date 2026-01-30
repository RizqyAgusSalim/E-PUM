<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Proyek;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of mahasiswa with their proyek status.
     */
    public function index()
    {
        $mahasiswas = User::where('role', 'mahasiswa')
            ->withCount('proyeks')
            ->with(['proyeks' => function($query) {
                $query->latest();
            }])
            ->latest()
            ->paginate(15);

        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }
}