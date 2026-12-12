<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Illuminate\Contracts\View\View;

class BukuController extends Controller
{
    public function index(): View
    {
        return view('buku.index', [
            'bukuList' => Buku::with('Genre')->latest()->get(),
        ]);
    }

    public function buku(): View
    {
        return $this->index();
    }
    
    public function create(): View
    {
        return view('buku.create');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', [
            'buku' => $buku,
        ]);
    }

    public function show(string $id)
    {
        return view('buku.show');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'numeric'],
            'deskripsi' => ['required', 'max:255'],
        ]);
        
        Buku::create($data);

        return redirect()->route('buku');
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'numeric'],
            'deskripsi' => ['required', 'max:255'],
        ]);

        $buku->update($data);

        return redirect()->route('buku');
    }

        public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku');
    }
}
