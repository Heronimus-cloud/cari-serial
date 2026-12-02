@extends('layouts.app')

@section('title', 'Pencarian Serial')

@section('content')

    <h1 class="h3">Pencarian Serial TV</h1>

    <p class="text-secondary">
        Ketik judul, misalnya office, lalu tekan Cari.
    </p>

    <form method="GET" action="{{ route('serial.index') }}" class="mb-4">

        <label for="q" class="form-label">Judul serial</label>

        <div class="input-group">
            <input id="q" name="q" type="text" class="form-control" value="{{ old('q', $query) }}"
                placeholder="Contoh: office" maxlength="60">

            <button class="btn btn-primary" type="submit">
                Cari
            </button>
        </div>

        @error('q')
            <p class="text-danger mt-2">{{ $message }}</p>
        @enderror

    </form>

    @if ($error)

        <div class="alert alert-warning" role="alert">
            {{ $error }}
        </div>

    @elseif ($query === '')

        <div class="alert alert-info">
            Masukkan judul untuk mulai mencari.
        </div>

    @else

        <p>
            Hasil pencarian untuk:
            <strong>{{ $query }}</strong>
        </p>

        <div class="row g-4">

            @forelse ($results as $item)

                @php $show = $item['show']; @endphp

                <div class="col-12 col-md-6 col-lg-4">

                    <article class="card h-100">

                        @if (!empty($show['image']['medium']))

                            <img src="{{ $show['image']['medium'] }}" alt="Poster {{ $show['name'] }}" class="card-img-top poster"
                                loading="lazy">

                        @else

                            <div class="poster-empty d-flex align-items-center justify-content-center text-secondary">
                                Poster belum tersedia
                            </div>

                        @endif

                        <div class="card-body d-flex flex-column">

                            <h2 class="h5">
                                {{ $show['name'] }}
                            </h2>

                            <p class="mb-1">
                                Bahasa:
                                {{ $show['language'] ?? '-' }}
                            </p>

                            <p>
                                Rating:
                                {{ $show['rating']['average'] ?? '-' }}
                            </p>

                            <a class="btn btn-outline-primary mt-auto" href="{{ route('serial.show', $show['id']) }}">
                                Lihat detail
                            </a>

                        </div>

                    </article>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-secondary">
                        Serial tidak ditemukan. Coba kata lain.
                    </div>
                </div>

            @endforelse

        </div>

    @endif

@endsection