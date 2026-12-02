@extends('layouts.app')

@section('title', 'Detail Serial')

@section('content')

    <a href="{{ route('serial.index') }}" class="btn btn-secondary mb-4">
        Kembali ke pencarian
    </a>

    @if ($error)

        <div class="alert alert-warning" role="alert">
            {{ $error }}
        </div>

    @elseif ($show)

        <div class="row g-4">

            <div class="col-md-4">

                @if (!empty($show['image']['medium']))

                    <img src="{{ $show['image']['medium'] }}" alt="Poster {{ $show['name'] }}" class="img-fluid rounded">

                @else

                    <p>Poster belum tersedia.</p>

                @endif

            </div>

            <div class="col-md-8">

                <h1 class="h2">
                    {{ $show['name'] }}
                </h1>

                <dl class="row">

                    <dt class="col-sm-3">Bahasa</dt>
                    <dd class="col-sm-9">
                        {{ $show['language'] ?? '-' }}
                    </dd>

                    <dt class="col-sm-3">Genre</dt>
                    <dd class="col-sm-9">
                        {{ implode(', ', $show['genres'] ?? []) ?: '-' }}
                    </dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">
                        {{ $show['status'] ?? '-' }}
                    </dd>

                    <dt class="col-sm-3">Rating</dt>
                    <dd class="col-sm-9">
                        {{ $show['rating']['average'] ?? '-' }}
                    </dd>

                </dl>

                <h2 class="h5">Ringkasan</h2>

                <p>
                    {{ strip_tags($show['summary'] ?? 'Belum tersedia.') }}
                </p>

                <a href="https://www.tvmaze.com/shows/{{ $show['id'] }}" class="btn btn-outline-primary">
                    Sumber data di TVmaze
                </a>

            </div>

        </div>

    @endif

@endsection