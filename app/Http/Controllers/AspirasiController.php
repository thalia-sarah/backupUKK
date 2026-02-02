<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Responses;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ResponseController;

class AspirasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Daftar Pengaduan';
        $query = Aspirasi::with(['user', 'kategoris']);
        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }
        $aspirasi = $query->orderByRaw("FIELD(status, 'diajukan', 'diproses', 'selesai') ASC")
                    ->get();
        return view('aspirasi.index', compact('title', 'aspirasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = \App\Models\Kategori::all();
        $title = 'Buat Pengaduan';
        return view('aspirasi.create', compact('kategori', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategoris_id' => 'required',
            'title' => 'required|max:255',
            'description' => 'required|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('aspirasi', 'public');
        }
        Aspirasi::create([
            'kategoris_id' => $request->kategoris_id,
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photoPath,
        ]);
        return redirect()->route('aspirasi.index')->with('success', 'Pengaduan Berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Aspirasi $aspirasi)
    {
        $title = 'Detail Pengaduan';
        if (Auth::user()->role == 'user' && $aspirasi->user_id !==Auth::id()){
            abort(403);
        }
        return view('aspirasi.show', compact('title', 'aspirasi'));
    }
    public function updateStatus(Request $request, Aspirasi $aspirasi){
        if (Auth::user()->role !== 'admin'){
            abort(403);
        }
        $aspirasi->update(['status' => $request->status]);
        return redirect()->route('aspirasi.index')->with('success', 'Status Pengaduan Diperbarui.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    
}
