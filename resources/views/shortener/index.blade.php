@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm">
    <h3>URL Rövidítő</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('shortener.shorten') }}" method="POST">
        @csrf

        <label class="form-label">Eredeti URL</label>
        <input type="url" name="url" class="form-control" placeholder="https://példa.hu/valami/hosszú/link" required>

        <button class="btn btn-primary mt-3">Rövidítés</button>
    </form>
</div>
@endsection
