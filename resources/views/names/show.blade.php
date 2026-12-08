@extends('layouts.app')

@section('content')
    <h2>{{ $entity->name }}</h2>

    <h3>Leírás</h3>
    <p>{{ $entity->description ?? 'Nincs leírás.' }}</p>

    <h3>Névnapok</h3>
    <ul>
        @forelse ($namedays as $nameday)
            <li>
                {{ $nameday->hu }}
                @if ($nameday->main)
                    (fő névnap)
                @endif
            </li>
        @empty
            <li>Nincs névnap adat.</li>
        @endforelse
    </ul>

    <h3>Statisztika</h3>
    <table>
        <tr>
            <th>Év</th>
            <th>Első névként</th>
            <th>Második névként</th>
        </tr>
        @forelse ($stats as $stat)
            <tr>
                <td>{{ $stat->year }}</td>
                <td>{{ $stat->first }}</td>
                <td>{{ $stat->middle }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Nincs statisztikai adat.</td></tr>
        @endforelse
    </table>

    <p><a href="{{ route('names.index') }}">Vissza a listához</a></p>
@endsection
