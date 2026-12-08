@extends('layouts.app')

@section('content')
    <form method="GET" action="{{ route('names.index') }}">
        <input type="text" name="needle" value="{{ $needle }}" placeholder="Keresett név">
        <button type="submit">Keresés</button>
    </form>

    @isset($error)
        <p class="error">{{ $error }}</p>
    @endisset

    <ul>
        @forelse ($entities as $entity)
            <li><a href="{{ route('names.show', $entity->name) }}">{{ $entity->name }}</a></li>
        @empty
            <li>Nincs találat.</li>
        @endforelse
    </ul>

    @if ($nextPageToken)
        <a href="{{ route('names.index', ['needle' => $needle, 'pageToken' => $nextPageToken]) }}">Következő oldal</a>
    @endif
@endsection
