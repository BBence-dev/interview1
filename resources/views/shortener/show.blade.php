@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm">
    <h3>Siker! Elkészült a rövid link</h3>

    <p>Eredeti URL:</p>
    <a href="{{ $url->original_url }}" target="_blank">{{ $url->original_url }}</a>

    <hr>

    <p>Rövid URL:</p>
    <h4>
        <a href="{{ route('shortener.redirect', $url->short_code) }}" target="_blank">
            {{ url('r/'.$url->short_code) }}
        </a>
    </h4>

    <a href="/" class="btn btn-secondary mt-3">Új URL rövidítése</a>
</div>
@endsection
