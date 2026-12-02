@extends('layouts.app')

@section('title', $show['name'] ?? 'Detail Serial')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="section-kicker">Behind the screen</div>
            <h1 class="section-title">Detail Serial</h1>
        </div>
        <a href="{{ route('serial.index') }}" class="btn btn-berry px-4 py-2">← Kembali ke Pencarian</a>
    </div>

    @if ($error)
        <div class="notice-card notice-error" role="alert">
            <strong>Ups, detail serial belum bisa dimuat.</strong>
            <div>{{ $error }}</div>
        </div>
    @elseif ($show)
        @php
            $image = $show['image']['original'] ?? ($show['image']['medium'] ?? null);
            $genres = $show['genres'] ?? [];
            $rating = $show['rating']['average'] ?? null;
            $summary = strip_tags($show['summary'] ?? '');
            $scheduleDays = $show['schedule']['days'] ?? [];
            $scheduleTime = $show['schedule']['time'] ?? '';
        @endphp

        <article class="detail-panel">
            <div class="row g-4 g-lg-5">
                <div class="col-12 col-md-4">
                    @if ($image)
                        <img src="{{ $image }}" alt="Poster {{ $show['name'] ?? 'serial' }}" class="detail-poster">
                    @else
                        <div class="poster-wrap rounded-4">
                            <div class="poster-empty">
                                <div class="text-center"><div>📺</div><small class="d-block fs-6">Poster belum tersedia</small></div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-12 col-md-8">
                    <div class="eyebrow">🎄 MerryScreen featured show</div>
                    <h2 class="detail-title">{{ $show['name'] ?? 'Tanpa judul' }}</h2>

                    <div class="result-meta mb-3">
                        @if ($rating)
                            <span class="meta-chip">⭐ Rating {{ $rating }}/10</span>
                        @endif
                        @if (!empty($show['status']))
                            <span class="meta-chip">{{ $show['status'] }}</span>
                        @endif
                        @if (!empty($show['type']))
                            <span class="meta-chip">{{ $show['type'] }}</span>
                        @endif
                    </div>

                    <div class="detail-list">
                        <div class="detail-item"><small>Bahasa</small><strong>{{ $show['language'] ?? '-' }}</strong></div>
                        <div class="detail-item"><small>Genre</small><strong>{{ implode(', ', $genres) ?: '-' }}</strong></div>
                        <div class="detail-item"><small>Tanggal tayang perdana</small><strong>{{ $show['premiered'] ?? '-' }}</strong></div>
                        <div class="detail-item">
                            <small>Jadwal tayang</small>
                            <strong>{{ $scheduleDays ? implode(', ', $scheduleDays) : '-' }}{{ $scheduleTime ? ' · ' . $scheduleTime : '' }}</strong>
                        </div>
                        <div class="detail-item">
                            <small>Durasi</small>
                            <strong>{{ $show['averageRuntime'] ?? $show['runtime'] ?? '-' }}{{ !empty($show['runtime']) || !empty($show['averageRuntime']) ? ' menit' : '' }}</strong>
                        </div>
                        <div class="detail-item">
                            <small>Jaringan / Platform</small>
                            <strong>{{ $show['network']['name'] ?? ($show['webChannel']['name'] ?? '-') }}</strong>
                        </div>
                    </div>

                    <h3 class="h5 fw-bold mt-4" style="color: var(--pine-dark);">Sinopsis</h3>
                    <p class="detail-description">{{ $summary !== '' ? $summary : 'Sinopsis untuk serial ini belum tersedia.' }}</p>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        @if (!empty($show['url']))
                            <a href="{{ $show['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-berry px-4 py-2">Lihat di TVmaze ↗</a>
                        @endif
                        <a href="{{ route('serial.index') }}" class="btn btn-christmas px-4">Cari Serial Lain</a>
                    </div>
                </div>
            </div>
        </article>
    @else
        <div class="notice-card">Detail serial tidak tersedia.</div>
    @endif
@endsection
