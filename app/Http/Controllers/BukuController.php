<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BukuController extends Controller
{
    public function index(): View
    {
        return view('buku.index', [
            'bukuList' => Buku::with('genre')->latest()->get(),
        ]);
    }

    public function buku(): View
    {
        return $this->index();
    }

    public function create(): View
    {
        return view('buku.create', [
            'genreList' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'integer', 'exists:genres,id'],
            'gambar_cover' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $coverPath = $request->file('gambar_cover')->store('buku/cover', 'public');

        if (! is_string($coverPath)) {
            return back()->withErrors(['gambar_cover' => 'Cover buku gagal disimpan.'])->withInput();
        }

        $data['gambar_cover'] = $coverPath;

        try {
            Buku::create($data);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($coverPath);

            throw $exception;
        }

        return redirect()->route('buku');
    }

    public function show(string $id)
    {
        return view('buku.show');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.edit', [
            'buku' => $buku,
            'genreList' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'integer', 'exists:genres,id'],
            'gambar_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $storage = Storage::disk('public');
        $oldCoverPath = $buku->gambar_cover;
        $newCoverPath = null;

        if ($request->hasFile('gambar_cover')) {
            $newCoverPath = $request->file('gambar_cover')->store('buku/cover', 'public');

            if (! is_string($newCoverPath)) {
                return back()->withErrors(['gambar_cover' => 'Cover buku gagal disimpan.'])->withInput();
            }

            $data['gambar_cover'] = $newCoverPath;
        } else {
            unset($data['gambar_cover']);
        }

        try {
            $buku->update($data);
        } catch (Throwable $exception) {
            if ($newCoverPath !== null) {
                $storage->delete($newCoverPath);
            }

            throw $exception;
        }

        if ($newCoverPath !== null && filled($oldCoverPath) && $oldCoverPath !== $newCoverPath) {
            $storage->delete($oldCoverPath);
        }

        return redirect()->route('buku');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        $coverPath = $buku->gambar_cover;
        $buku->delete();

        if (filled($coverPath)) {
            Storage::disk('public')->delete($coverPath);
        }

        return redirect()->route('buku');
    }

    public function downloadCover(Buku $buku): StreamedResponse
    {
        $storage = Storage::disk('public');

        abort_unless(filled($buku->gambar_cover) && $storage->exists($buku->gambar_cover), 404);

        $filename = Str::slug($buku->judul) ?: 'buku-'.$buku->id;
        $extension = pathinfo($buku->gambar_cover, PATHINFO_EXTENSION);
        $downloadName = $extension === '' ? $filename : $filename.'.'.$extension;

        return $storage->download($buku->gambar_cover, $downloadName);
    }
}
