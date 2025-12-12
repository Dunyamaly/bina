@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2>User Redaktə Et — {{ $user->name }}</h2>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Ad</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Yeni Parol</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Parolu Təsdiqlə</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>


            <button class="btn btn-primary">Yenilə</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Geri</a>
        </form>
    </div>
@endsection
