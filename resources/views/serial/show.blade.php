@extends('layouts.app')

@section('title', 'Detail Serial')

@section('content')
    <a href="{{ route('serial.index') }}" class="detail-back">
        <span aria-hidden="true">←</span> Kembali ke MerryScreen
    </a>

    @if ($error)
        <div class="alert alert-warning" role="alert">
            <strong>🎄 Detail belum tersedia.</strong>
            <div>{{ $error }}</div>
        </div>
    @elseif ($show)
        @php $showGenres = $show['genres'] ?? []; @endphp

        <div class="mb-3">
            <span class="section-kicker">✦ Christmas series collection ✦</span>
        </div>

        <article class="detail-card">
            <div class="row g-0">
                <div class="col-12 col-md-4">
                    <div class="detail-poster-panel">
                        @if (!empty($show['image']['medium']))
                            <img src="{{ $show['image']['medium'] }}"
                                alt="Poster {{ $show['name'] }}" class="detail-poster">
                        @else
                            <div class="poster-empty">
                                <span aria-hidden="true">🎬</span>
                                <small>Poster belum tersedia</small>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <div class="detail-content">
                        <span class="section-kicker">🎬 Serial spotlight</span>
                        <h1>{{ $show['name'] }}</h1>

                        @if (is_array($showGenres) && count($showGenres) > 0)
                            <div class="detail-genres">
                                @foreach ($showGenres as $showGenre)
                                    <span class="genre-chip">{{ $showGenre }}</span>
                                @endforeach
                            </div>
                        @endif

                        <dl class="detail-facts">
                            <div class="fact-box">
                                <dt>Bahasa</dt><dd>{{ $show['language'] ?? '-' }}</dd>
                            </div>
                            <div class="fact-box">
                                <dt>Status</dt><dd>{{ $show['status'] ?? '-' }}</dd>
                            </div>
                            <div class="fact-box">
                                <dt>Rating</dt><dd>⭐ {{ $show['rating']['average'] ?? '-' }}</dd>
                            </div>
                            <div class="fact-box">
                                <dt>Genre</dt>
                                <dd>{{ is_array($showGenres) && count($showGenres) ? implode(', ', $showGenres) : '-' }}</dd>
                            </div>
                        </dl>

                        <h2 class="summary-title">Sinopsis Serial</h2>
                        <p class="summary-text">
                            {{ strip_tags($show['summary'] ?? 'Ringkasan serial belum tersedia.') }}
                        </p>

                        <a href="https://www.tvmaze.com/shows/{{ $show['id'] }}"
                            class="btn-tvmaze" target="_blank" rel="noopener noreferrer">
                            Lihat sumber data di TVmaze ↗
                        </a>
                    </div>
                </div>
            </div>
        </article>
    @else
        <div class="message-panel">
            <div class="fs-1 mb-2" aria-hidden="true">❄️</div>
            <strong>Detail serial belum dapat ditampilkan.</strong>
            <p class="mb-0 mt-1">Silakan kembali ke halaman pencarian.</p>
        </div>
    @endif
@endsection
