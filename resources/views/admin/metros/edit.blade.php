@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h3>Metro Stansiyasını Redaktə Et</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.metros.update', $metro->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Metro Adı</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $metro->name) }}" required>
                @error('name')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Yadda Saxla</button>
            <a href="{{ route('admin.metros.index') }}" class="btn btn-secondary">Geri</a>
        </form>
    </div>
@endsection
