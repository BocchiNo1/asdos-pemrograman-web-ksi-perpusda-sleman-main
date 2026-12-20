<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        $hargaMinInput = $request->query('harga_min');
        $hasValidHargaMin = is_numeric($hargaMinInput)
            && filter_var($hargaMinInput, FILTER_VALIDATE_INT) !== false
            && (int) $hargaMinInput >= 0;

        $hargaMaxRules = ['nullable', 'integer', 'min:0'];

        if ($hasValidHargaMin) {
            $hargaMaxRules[] = 'gte:harga_min';
        }

        $filters = $request->validate(
            [
                'q' => ['nullable', 'string', 'max:100'],
                'genre_id' => ['nullable', 'integer', 'exists:genres,id'],
                'harga_min' => ['nullable', 'integer', 'min:0'],
                'harga_max' => $hargaMaxRules,
            ],
            [
                'q.string' => 'Kata kunci pencarian harus berupa teks.',
                'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
                'genre_id.integer' => 'Genre yang dipilih tidak valid.',
                'genre_id.exists' => 'Genre yang dipilih tidak ditemukan.',
                'harga_min.integer' => 'Harga minimum harus berupa bilangan bulat.',
                'harga_min.min' => 'Harga minimum tidak boleh kurang dari 0.',
                'harga_max.integer' => 'Harga maksimum harus berupa bilangan bulat.',
                'harga_max.min' => 'Harga maksimum tidak boleh kurang dari 0.',
                'harga_max.gte' => 'Harga maksimum tidak boleh lebih kecil dari harga minimum.',
            ],
        );

        $search = trim($filters['q'] ?? '');
        $genreId = $filters['genre_id'] ?? null;
        $hargaMin = $filters['harga_min'] ?? null;
        $hargaMax = $filters['harga_max'] ?? null;

        $bukuQuery = Buku::query()
            ->with('genre')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('judul', 'like', '%'.$search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$search.'%');
                });
            })
            ->when($genreId !== null, function (Builder $query) use ($genreId): void {
                $query->where('genre_id', $genreId);
            })
            ->when($hargaMin !== null, function (Builder $query) use ($hargaMin): void {
                $query->where('harga', '>=', $hargaMin);
            })
            ->when($hargaMax !== null, function (Builder $query) use ($hargaMax): void {
                $query->where('harga', '<=', $hargaMax);
            });

        return view('buku.index', [
            'bukuList' => $bukuQuery->latest()->orderByDesc('id')->paginate(9)->withQueryString(),
            'genreList' => Genre::query()->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'genre_id' => $genreId,
                'harga_min' => $hargaMin,
                'harga_max' => $hargaMax,
            ],
            'hasFilters' => $search !== '' || $genreId !== null || $hargaMin !== null || $hargaMax !== null,
        ]);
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
