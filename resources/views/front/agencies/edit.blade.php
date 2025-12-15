@extends('front.layouts.app')

@section('content')
    <div class="container my-5">
        <div class="card shadow-sm mx-auto" style="max-width: 700px;">
            <div class="card-header bg-warning text-white">
                <h3 class="mb-0">Agentliyi Redaktə Et</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('front.agencies.update', $agency->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Agentlik Adı <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $agency->name) }}" class="form-control" required>
                        @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $agency->email) }}" class="form-control" required>
                        @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Telefon</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $agency->phone) }}" class="form-control">
                        @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Ünvan</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $agency->address) }}" class="form-control">
                        @error('address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Təsvir</label>
                        <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $agency->description) }}</textarea>
                        @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="logo" class="form-label">Logo</label>
                        <input type="file" name="logo" id="logo" class="form-control">
                        @if($agency->logo)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $agency->logo) }}" alt="{{ $agency->name }}" width="150" class="img-thumbnail">
                            </div>
                        @endif
                        @error('logo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-warning w-100">Yenilə</button>
                </form>
            </div>
        </div>
    </div>
@endsection
