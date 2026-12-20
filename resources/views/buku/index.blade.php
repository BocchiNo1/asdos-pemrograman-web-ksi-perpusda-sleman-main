<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
            <header class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Ini adalah buku</h1>
                    <p class="mt-3 text-base leading-7 text-slate-600">Jelajahi koleksi buku pilihan kami di Perpusda Sleman</p>
                    <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-sky-600 to-sky-300"></div>
                </div>

                <div class="flex shrink-0 justify-start sm:justify-end">
                    <a href="{{ route('buku.create') }}"
                        class="inline-flex min-h-11 items-center rounded-2xl bg-red-500 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-red-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                        Tambah buku
                    </a>
                </div>
            </header>

            <section aria-labelledby="filter-katalog-heading"
                class="relative mb-8 overflow-hidden rounded-2xl border border-sky-100 bg-white p-5 shadow-sm shadow-slate-900/5 sm:p-6">
                <div aria-hidden="true"
                    class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent">
                </div>

                <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <h2 id="filter-katalog-heading" class="text-base font-semibold text-slate-900">
                        Cari & Filter Katalog
                    </h2>
                    @if ($hasFilters)
                        <span class="inline-flex w-fit items-center rounded-full border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-xs font-medium text-sky-700">
                            Filter aktif
                        </span>
                    @endif
                </div>

                <form action="{{ route('buku') }}" method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-12">
                        <div class="space-y-1.5 lg:col-span-4">
                            <label for="q" class="block text-sm font-medium text-slate-700">
                                Kata Kunci
                            </label>
                            <input type="search" id="q" name="q" value="{{ old('q', $filters['q']) }}"
                                maxlength="100" placeholder="Cari judul atau deskripsi..."
                                aria-describedby="q-help @error('q') q-error @enderror"
                                @error('q') aria-invalid="true" @enderror
                                class="min-h-11 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('q') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            <p id="q-help" class="sr-only">Maksimal 100 karakter.</p>
                            @error('q')
                                <p id="q-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5 lg:col-span-3">
                            <label for="genre_id" class="block text-sm font-medium text-slate-700">
                                Genre
                            </label>
                            <select id="genre_id" name="genre_id"
                                aria-describedby="@error('genre_id') genre_id-error @enderror"
                                @error('genre_id') aria-invalid="true" @enderror
                                class="min-h-11 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('genre_id') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                                <option value="" @selected((string) old('genre_id', $filters['genre_id']) === '')>Semua Genre</option>
                                @foreach ($genreList as $genre)
                                    <option value="{{ $genre->id }}" @selected((string) old('genre_id', $filters['genre_id']) === (string) $genre->id)>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('genre_id')
                                <p id="genre_id-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5 lg:col-span-2">
                            <label for="harga_min" class="block text-sm font-medium text-slate-700">
                                Harga Min (Rp)
                            </label>
                            <input type="number" id="harga_min" name="harga_min" value="{{ old('harga_min', $filters['harga_min']) }}"
                                min="0" step="1" inputmode="numeric" placeholder="0"
                                aria-describedby="@error('harga_min') harga_min-error @enderror"
                                @error('harga_min') aria-invalid="true" @enderror
                                class="min-h-11 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('harga_min') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @error('harga_min')
                                <p id="harga_min-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5 lg:col-span-3">
                            <label for="harga_max" class="block text-sm font-medium text-slate-700">
                                Harga Max (Rp)
                            </label>
                            <input type="number" id="harga_max" name="harga_max" value="{{ old('harga_max', $filters['harga_max']) }}"
                                min="0" step="1" inputmode="numeric" placeholder="Tanpa batas"
                                aria-describedby="@error('harga_max') harga_max-error @enderror"
                                @error('harga_max') aria-invalid="true" @enderror
                                class="min-h-11 w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 {{ $errors->has('harga_max') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @error('harga_max')
                                <p id="harga_max-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-2.5 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-slate-500">
                            Pencarian mencocokkan judul atau deskripsi buku dan dapat digabung dengan filter genre serta rentang harga.
                        </p>
                        <div class="flex shrink-0 items-center gap-2.5">
                            <a href="{{ route('buku') }}"
                                class="inline-flex min-h-11 flex-1 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 sm:flex-none">
                                Reset
                            </a>
                            <button type="submit"
                                class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-sky-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 active:bg-sky-800 sm:flex-none">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z" />
                                </svg>
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </form>
            </section>

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                @if ($errors->any())
                    <p class="text-sm font-medium text-red-600">
                        Periksa kembali input pencarian atau filter yang tidak valid.
                    </p>
                @elseif ($bukuList->total() > 0 && $bukuList->firstItem() !== null)
                    <p class="text-sm text-slate-600">
                        Menampilkan <span class="font-semibold text-slate-900">{{ $bukuList->firstItem() }}–{{ $bukuList->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-900">{{ $bukuList->total() }}</span> buku
                    </p>
                @elseif ($bukuList->total() > 0)
                    <p class="text-sm text-slate-600">
                        Halaman ini tidak memiliki buku. Total <span class="font-semibold text-slate-900">{{ $bukuList->total() }}</span> buku ditemukan.
                    </p>
                @else
                    <p class="text-sm text-slate-600">
                        Menampilkan <span class="font-semibold text-slate-900">0</span> buku
                    </p>
                @endif
            </div>

            @if ($bukuList->isNotEmpty())
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($bukuList as $buku)
                        <x-card :buku="$buku" />
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-sky-200 bg-white px-6 py-14 text-center shadow-sm shadow-slate-900/5">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>

                    @if ($errors->any())
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Filter tidak dapat diterapkan</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                            Beberapa input pencarian atau filter belum sesuai. Perbaiki kolom yang ditandai atau reset filter untuk melihat seluruh koleksi buku.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('buku') }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Reset Filter
                            </a>
                        </div>
                    @elseif ($bukuList->total() > 0)
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Halaman tidak ditemukan</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                            Nomor halaman yang diminta melebihi jumlah halaman yang tersedia untuk hasil saat ini.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                            <a href="{{ $bukuList->url(1) }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Kembali ke Halaman 1
                            </a>
                            @if ($hasFilters)
                                <a href="{{ route('buku') }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                                    Reset Filter
                                </a>
                            @endif
                        </div>
                    @elseif ($hasFilters)
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Buku tidak ditemukan</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                            Tidak ada buku yang cocok dengan kata kunci atau filter yang dipilih. Coba ubah kriteria pencarian atau hapus filter untuk menampilkan seluruh koleksi.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('buku') }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Hapus Semua Filter
                            </a>
                        </div>
                    @else
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Belum ada buku di katalog</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                            Koleksi buku Perpusda Sleman masih kosong. Silakan tambahkan buku baru untuk mulai mengisi katalog.
                        </p>
                    @endif
                </div>
            @endif

            @if ($bukuList->hasPages())
                <nav aria-label="Navigasi halaman katalog" class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-6 sm:flex-row">
                    <p class="text-sm text-slate-600">
                        Halaman <span class="font-semibold text-slate-900">{{ $bukuList->currentPage() }}</span>
                        dari <span class="font-semibold text-slate-900">{{ $bukuList->lastPage() }}</span>
                    </p>

                    <div class="flex flex-wrap items-center justify-center gap-1.5">
                        @if ($bukuList->onFirstPage())
                            <span aria-disabled="true"
                                class="inline-flex min-h-10 cursor-not-allowed items-center gap-1 rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm font-medium text-slate-400">
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $bukuList->previousPageUrl() }}" rel="prev"
                                class="inline-flex min-h-10 items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Sebelumnya
                            </a>
                        @endif

                        @foreach ($bukuList->onEachSide(1)->linkCollection()->slice(1, -1) as $link)
                            @if ($link['url'] === null)
                                <span aria-disabled="true"
                                    class="inline-flex min-h-10 min-w-10 items-center justify-center px-2 py-2 text-sm font-medium text-slate-400">
                                    {!! $link['label'] !!}
                                </span>
                            @elseif ($link['active'])
                                <span aria-current="page"
                                    class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg border border-sky-600 bg-sky-600 px-3 py-2 text-sm font-semibold text-white shadow-sm">
                                    {!! $link['label'] !!}
                                </span>
                            @else
                                <a href="{{ $link['url'] }}" aria-label="Halaman {{ $link['label'] }}"
                                    class="inline-flex min-h-10 min-w-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                    {!! $link['label'] !!}
                                </a>
                            @endif
                        @endforeach

                        @if ($bukuList->hasMorePages())
                            <a href="{{ $bukuList->nextPageUrl() }}" rel="next"
                                class="inline-flex min-h-10 items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Berikutnya
                            </a>
                        @else
                            <span aria-disabled="true"
                                class="inline-flex min-h-10 cursor-not-allowed items-center gap-1 rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm font-medium text-slate-400">
                                Berikutnya
                            </span>
                        @endif
                    </div>
                </nav>
            @endif
        </div>
    </main>
</x-layout>
