@extends('front.layouts.app')

@section('content')
    <div class="container my-5">
        <div class="card shadow-sm mx-auto" style="max-width: 800px;">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Yaşayış Kompleksi Redaktə Et — {{ $complex->name }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('front.complex.update', $complex->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Ad</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $complex->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Təsvir</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $complex->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ünvan</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $complex->address) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mobil Nömrələr</label>
                        <input type="text" name="mobile1" class="form-control mb-1" value="{{ old('mobile1', $complex->mobile1) }}">
                        <input type="text" name="mobile2" class="form-control mb-1" value="{{ old('mobile2', $complex->mobile2) }}">
                        <input type="text" name="mobile3" class="form-control" value="{{ old('mobile3', $complex->mobile3) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Daxili Kredit Şərtləri</label>
                        <textarea name="credit_conditions" rows="2" class="form-control">{{ old('credit_conditions', $complex->credit_conditions) }}</textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Blok sayı</label>
                            <input type="number" name="block_count" class="form-control" value="{{ old('block_count', $complex->block_count) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mərtəbə sayı</label>
                            <input type="number" name="floor_count" class="form-control" value="{{ old('floor_count', $complex->floor_count) }}">
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Başlanğıc Qiymət</label>
                            <input type="number" name="starting_price" class="form-control" value="{{ old('starting_price', $complex->starting_price) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Başlanğıc Sahə (m²)</label>
                            <input type="number" name="starting_area" class="form-control" value="{{ old('starting_area', $complex->starting_area) }}">
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label">Təhvil Tarixi / Status</label>
                        <select name="delivery_status" class="form-control">
                            <option value="">Seçin...</option>
                            <option value="delivered" {{ old('delivery_status', $complex->delivery_status)=='delivered' ? 'selected' : '' }}>Təhvil verilib</option>
                            <option value="pending" {{ old('delivery_status', $complex->delivery_status)=='pending' ? 'selected' : '' }}>Təhvil veriləcək</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">İnşaatçı (Developer)</label>
                        <input type="text" name="builder" class="form-control" value="{{ old('builder', $complex->builder) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Xüsusiyyətlər</label>
                        @if($complex->features)
                            @foreach($complex->features as $feature)
                                <input type="text" name="features[]" class="form-control mb-1" value="{{ $feature }}">
                            @endforeach
                        @endif
                        <input type="text" name="features[]" class="form-control mb-1" placeholder="Yeni xüsusiyyət əlavə et">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metro</label>
                        <select name="metros[]" class="form-control" multiple>
                            @foreach($metros as $metro)
                                <option value="{{ $metro->id }}" {{ in_array($metro->id, $complex->metros->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $metro->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Şəkil</label>
                        @if($complex->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $complex->image) }}" alt="Şəkil" class="img-thumbnail" width="150">
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Yadda saxla</button>
                </form>

                <form action="{{ route('front.complex.destroy', $complex->id) }}" method="POST" onsubmit="return confirm('Bu kompleksi silmək istədiyinizə əminsiniz?');" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger w-100">Sil</button>
                </form>
            </div>
        </div>
    </div>
@endsection
