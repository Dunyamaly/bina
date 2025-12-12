@extends('front.layouts.app')

@section('content')
    <div class="agency-create">
        <h2>Yeni Agentlik Əlavə Et</h2>

        <form action="{{ route('front.agencies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="name">Agentlik Adı</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required>
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="phone">Telefon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}">
                @error('phone') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="address">Ünvan</label>
                <input type="text" name="address" id="address" value="{{ old('address') }}">
                @error('address') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Təsvir</label>
                <textarea name="description" id="description">{{ old('description') }}</textarea>
                @error('description') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="logo">Logo</label>
                <input type="file" name="logo" id="logo">
                @error('logo') <span class="error">{{ $message }}</span> @enderror
            </div>

            <button type="submit">Əlavə et</button>
        </form>
    </div>
@endsection
