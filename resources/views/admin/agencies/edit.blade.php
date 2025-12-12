@extends('admin.layouts.app')

@section('content')
    <div class="container my-4">
        <h2>Agentliyi Redaktə Et</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.agencies.update', $agency->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Ad</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $agency->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $agency->email) }}" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Telefon</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $agency->phone) }}">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Ünvan</label>
                <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $agency->address) }}">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Təsvir</label>
                <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $agency->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="logo" class="form-label">Logo</label>
                <input type="file" name="logo" id="logo" class="form-control">
                @if($agency->logo)
                    <img src="{{ asset('storage/'.$agency->logo) }}" alt="Logo" class="mt-2" style="max-height: 100px;">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Yenilə</button>
            <a href="{{ route('admin.agencies.index') }}" class="btn btn-secondary">Geri</a>
        </form>

        <form action="{{ route('admin.agencies.destroy', $agency->id) }}" method="POST" class="mt-3" onsubmit="return confirm('Agentliyi silmək istədiyinizə əminsiniz?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Agentliyi Sil</button>
        </form>


    </div>
@endsection
