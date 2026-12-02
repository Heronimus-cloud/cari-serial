@extends('layouts.app')

@section('title', 'Jelajahi Serial')

@section('content')
    <section class="christmas-hero">
        <div class="hero-content">
            <span class="hero-kicker">✦ Welcome to the holiday season ✦</span>
            <h1>Temukan Serial Favorit di <span>Christmas Wonderland.</span></h1>
            <p>
                Siapkan camilan, cari serial yang ingin kamu tonton, dan nikmati
                suasana Natal dalam setiap cerita. Petualangan tontonanmu dimulai di sini!
            </p>
            <div class="hero-chips">
                <span class="hero-chip">❄️ Snowy atmosphere</span>
                <span class="hero-chip">🎬 TV series collection</span>
                <span class="hero-chip">🎁 Holiday watchlist</span>
            </div>
        </div>
        <div class="hero-decorations" aria-hidden="true">
            <span class="hero-tree">🎄</span><span class="hero-gift">🎁</span>
        </div>
    </section>

    <section class="search-panel">
        <span class="section-kicker">🔎 Find your next favorite</span>
        <h2>Jelajahi Dunia Serial</h2>
        <form method="GET" action="{{ route('serial.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-6">
                    <label for="q" class="form-label">Judul serial</label>
                    <input id="q" name="q" type="text" class="form-control"
                        value="{{ old('q', $query) }}"
                        placeholder="Contoh: The Office, Friends..." maxlength="60">
                    @error('q')
                        <p class="text-danger small mt-2 mb-0">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="genre" class="form-label">Filter genre</label>
                    <select id="genre" name="genre" class="form-select">
                        <option value="">Semua genre</option>
                        @foreach ($availableGenres as $availableGenre)
                            <option value="{{ $availableGenre }}" @selected($genre === $availableGenre)>
                                {{ $availableGenre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <button class="btn btn-merry w-100" type="submit">✨ Temukan Serial</button>
                </div>
            </div>
        </form>
        @error('genre')
            <p class="text-danger small mt-2 mb-0">{{ $message }}</p>
        @enderror
    </section>

    @if ($error)
        <div class="alert alert-warning mt-4" role="alert">
            <strong>🎄 Ups, ada kendala!</strong>
            <div>{{ $error }}</div>
        </div>
    @elseif ($query === '')
        <div class="welcome-note">
            <span class="welcome-icon" aria-hidden="true">🎅🏻</span>
            <h2>Selamat datang di MerryScreen!</h2>
            <p>Masukkan minimal 2 karakter judul serial, lalu tekan tombol
                <strong>Temukan Serial</strong> untuk memulai pencarian.</p>
        </div>
    @else
        <div class="results-heading">
            <div>
                <span class="section-kicker">🎬 Your search results</span>
                <h2>Hasil Pencarian</h2>
                <p class="text-secondary mb-0 mt-1">
                    Kata kunci: <strong>{{ $query }}</strong>
                    @if ($genre !== '') · Genre: <strong>{{ $genre }}</strong> @endif
                </p>
            </div>
            <span class="results-count">{{ count($results) }} serial ditemukan</span>
        </div>

        <div class="row g-4">
            @forelse ($results as $item)
                @php
                    $show = $item['show'];
                    $showGenres = $show['genres'] ?? [];
                @endphp
                <div class="col-12 col-sm-6 col-xl-4">
                    <article class="show-card">
                        <div class="show-poster-wrap">
                            @if (!empty($show['image']['medium']))
                                <img src="{{ $show['image']['medium'] }}"
                                    alt="Poster {{ $show['name'] }}"
                                    class="show-poster" loading="lazy">
                            @else
                                <div class="poster-empty">
                                    <span aria-hidden="true">🎬</span>
                                    <small>Poster belum tersedia</small>
                                </div>
                            @endif
                        </div>
                        <div class="show-card-body">
                            <h2 class="show-title">{{ $show['name'] }}</h2>
                            <p class="show-language">🌐 Bahasa: {{ $show['language'] ?? '-' }}</p>
                            <div class="show-meta">
                                <span class="meta-pill rating">⭐ Rating: {{ $show['rating']['average'] ?? '-' }}</span>
                            </div>
                            @if (is_array($showGenres) && count($showGenres) > 0)
                                <div class="genre-list">
                                    @foreach ($showGenres as $showGenre)
                                        <span class="genre-chip">{{ $showGenre }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <a class="btn-card" href="{{ route('serial.show', $show['id']) }}">
                                <span>Lihat detail serial</span><span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="message-panel">
                        <div class="fs-1 mb-2" aria-hidden="true">🎁</div>
                        <strong>Belum ada serial yang cocok.</strong>
                        <p class="mb-0 mt-1">Coba kata kunci atau genre lainnya, ya!</p>
                    </div>
                </div>
            @endforelse
        </div>
    @endif
@endsection
