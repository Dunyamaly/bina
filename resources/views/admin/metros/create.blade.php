@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h3>Yeni Metro Stansiyası Yarat</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.metros.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Metro Adı</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Yarat</button>
            <a href="{{ route('admin.metros.index') }}" class="btn btn-secondary">Geri</a>
        </form>
    </div>
@endsection
