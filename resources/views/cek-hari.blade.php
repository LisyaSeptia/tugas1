@extends('layouts.app')

@section('title', 'Cek Hari Kerja / Weekend')

@section('content')
    <h2>Checking Weekday / Weekend</h2>

    <form method="POST" action="/cek-hari">
        @csrf
        <label>Choice Date</label>
        <input type="date" name="tanggal" value="{{ $tanggal }}" required>

        <button type="submit">Check Day</button>
    </form>

    <div class="result">
        <p>Date: <strong>{{ $tanggal }}</strong></p>
        <p>Day: <strong>{{ $hari }}</strong></p>
        <p>Status:
            @if ($status === 'Weekday')
                <span class="status-kerja">{{ $status }}</span>
            @else
                <span class="status-weekend">{{ $status }}</span>
            @endif
        </p>
    </div>
@endsection
