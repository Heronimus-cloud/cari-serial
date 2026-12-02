@extends('layouts.app')

@section('title', 'Temukan Serial Favorit')

@section('content')
    <section class="hero-card mb-4">
        <div class="hero-content">
            <div class="eyebrow">🎅 Christmas Wonderland · TV Series</div>
            <h1 class="hero-title">Welcome to MerryScreen!</h1>
            <p class="hero-copy">
                Temukan serial favorit untuk menemani musim liburanmu.
                Cari cerita baru, jelajahi dunia hiburan, dan nikmati suasana Natal di setiap pencarian.
            </p>
        </div>
        <div class="hero-ornaments" aria-hidden="true"><span>🎄</span><span>🎁</span><span>⭐</span></div>
    </section>

    <section class="section-heading">
        <div>
            <div class="section-kicker">A little holiday magic</div>
            <h2 class="section-title">Cari Serial Impianmu</h2>
            <p class="section-subtitle">Masukkan judul serial TV yang ingin kamu temukan.</p>
        </div>
        <span class="header-pill">❄️ Let it snow!</span>
    </section>

    <section class="search-panel mb-4">
        <form method="GET" action="{{ route('serial.index') }}">
            <label for="q" class="form-label">Judul serial</label>
            <div class="row g-2">
                <div class="col-12 col-md">
                    <input id="q" name="q" type="text" class="form-control"
                        value="{{ old('q', $query) }}"
                        placeholder="Contoh: The Office, Friends, Stranger Things..."
                        maxlength="60" autocomplete="off">
                </div>
                <div class="col-12 col-md-auto">
                    <button class="btn btn-christmas w-100" type="submit">🔎 Cari Serial</button>
                </div>
            </div>
            @error('q')
                <p class="text-danger mt-2 mb-0">{{ $message }}</p>
            @enderror
        </form>
    </section>

    @if ($error)
        <div class="notice-card notice-error mb-4" role="alert">
            <strong>Ups, ada kendala!</strong>
            <div>{{ $error }}</div>
        </div>
    @elseif ($query === '')
        <div class="notice-card mb-4">
            <strong>🎁 Hadiah kecil untukmu!</strong>
            <div>Mulai pencarian dengan mengetik judul serial di atas. Data serial diambil langsung dari TVmaze.</div>
        </div>
    @else
        <section>
            <div class="section-heading mt-4">
                <div>
                    <div class="section-kicker">Your search results</div>
                    <h2 class="section-title">Hasil untuk “{{ $query }}”</h2>
                    <p class="section-subtitle">Berikut serial yang cocok dengan pencarianmu.</p>
                </div>
                <span class="meta-chip">{{ count($results) }} hasil ditemukan</span>
            </div>

            <div class="row g-4">
                @forelse ($results as $item)
                    @php
                        $show = $item['show'] ?? [];
                        $image = $show['image']['medium'] ?? null;
                        $genres = $show['genres'] ?? [];
                    @endphp
                    <div class="col-12 col-sm-6 col-lg-4">
                        <article class="serial-card">
                            <div class="poster-wrap">
                                <span class="poster-ribbon">Holiday pick ✨</span>
                                @if ($image)
                                    <img src="{{ $image }}" alt="Poster {{ $show['name'] ?? 'serial' }}"
                                        class="poster" loading="lazy">
                                @else
                                    <div class="poster-empty">
                                        <div class="text-center"><div>📺</div><small class="d-block fs-6">Poster belum tersedia</small></div>
                                    </div>
                                @endif
                            </div>

                            <div class="card-body d-flex flex-column">
                                <h3 class="serial-title">{{ $show['name'] ?? 'Tanpa judul' }}</h3>
                                <div class="result-meta">
                                    @if (!empty($show['language']))
                                        <span class="meta-chip">🌐 {{ $show['language'] }}</span>
                                    @endif
                                    @if (!empty($show['rating']['average']))
                                        <span class="meta-chip">⭐ {{ $show['rating']['average'] }}/10</span>
                                    @endif
                                    @if (!empty($show['status']))
                                        <span class="meta-chip">{{ $show['status'] }}</span>
                                    @endif
                                </div>
                                <p class="small text-secondary mb-3"><strong>Genre:</strong> {{ implode(', ', $genres) ?: '-' }}</p>
                                @if (!empty($show['summary']))
                                    <p class="serial-summary mb-3">{{ \Illuminate\Support\Str::limit(strip_tags($show['summary']), 145) }}</p>
                                @endif
                                @if (!empty($show['id']))
                                    <a class="btn btn-christmas mt-auto" href="{{ route('serial.show', $show['id']) }}">
                                        Lihat Detail <span aria-hidden="true">→</span>
                                    </a>
                                @endif
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="notice-card text-center py-4">
                            <div class="fs-1 mb-2">🦌</div>
                            <h3 class="h5 fw-bold">Belum ada serial yang ditemukan</h3>
                            <p class="mb-0">Coba kata kunci lain, ya. Semoga serial favoritmu segera ketemu!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    @endif

    <div class="text-center mt-5 text-secondary small">Made with 🎄 and a little Christmas magic.</div>
@endsection
