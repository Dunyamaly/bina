@extends('admin.layouts.app')

@section('content')
    <div class="container mt-5">
        <h4 class="mb-4">Admin Ayarları</h4>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">
                {{ session('info') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="" method="POST" class="card p-4 shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $admin->email) }}">
                @error('email')
                <div class="invalid-feedback">

                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Şifrə:</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')
                <div class="invalid-feedback">

                </div>
                @enderror
                <small class="form-text text-muted">Şifrəni dəyişmək istəmirsinizsə boş buraxın</small>
            </div>

            <button type="submit" class="btn btn-primary">Yenilə</button>
        </form>
    </div>
@endsection
