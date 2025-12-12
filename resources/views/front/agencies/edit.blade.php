@extends('front.layouts.app')

@section('content')
    <div class="agency-edit">
        <h2>Agentliyi Redaktə Et</h2>

        <form action="{{ route('front.agencies.update', $agency->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Agentlik Adı</label>
                <input type="text" name="name" id="name" value="{{ old('name', $agency->name) }}" required>
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $agency->email) }}" required>
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="phone">Telefon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $agency->phone) }}">
                @error('phone') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="address">Ünvan</label>
                <input type="text" name="address" id="address" value="{{ old('address', $agency->address) }}">
                @error('address') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Təsvir</label>
                <textarea name="description" id="description">{{ old('description', $agency->description) }}</textarea>
                @error('description') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="logo">Logo</label>
                <input type="file" name="logo" id="logo">
                @if($agency->logo)
                    <div class="current-logo">
                        <img src="{{ asset('storage/' . $agency->logo) }}" alt="{{ $agency->name }}" width="150">
                    </div>
                @endif
                @error('logo') <span class="error">{{ $message }}</span> @enderror
            </div>

            <button type="submit">Yenilə</button>
        </form>
    </div>
@endsection
