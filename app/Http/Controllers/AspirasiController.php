<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller {
    public function index(Request $request) {
    $title = 'Daftar Aspirasi';
    $query = Aspirasi::query();

    if (Auth::user()->role != 'admin') {
        $query->where('user_id', Auth::id());
    }
    if ($request->kategori) {
        $query->where('kategori_id', $request->kategori);
    }
    if ($request->status) {
        $query->where('status', $request->status);
    }
    
    $query->orderByRaw('FIELD(status, "menunggu", "diproses", "selesai")ASC');

    $aspirasi = $query->latest()->get();
    $kategori = Kategori::all();

    return view('aspirasi.index', compact('title', 'aspirasi'));
}

    
    public function create() {
        $title = "Buat Aspirasi";
        $kategori = Kategori::all();
        return view('aspirasi.create', compact('title', 'kategori'));
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'description' => 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('aspirasi', 'public');
        }
        Aspirasi::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'kategori_id' => $request->kategori_id,
            'description' => $request->description,
            'photo' => $photoPath,
        ]);

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil diajukan.');
    }

    public function show(Aspirasi $aspirasi) {
        $title = 'Detail Aspirasi';
        if (Auth::user()->role == 'user' && $aspirasi->user_id !== Auth::id()) {
            abort(403);
        }

        return view('aspirasi.show', compact('title', 'aspirasi'));
    }

    public function updateStatus(Request $request, Aspirasi $aspirasi) {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $aspirasi->update(['status' => $request->status]);

        return redirect()->route('aspirasi.index')->with('success', 'Status aspirasi diperbarui. ');
    }
}
