@extends('front.layouts.app')

@section('content')
    <div class="container my-4">
        <h3>Yeni Yaşayış Kompleksi Yarat</h3>

        <form action="{{ route('front.complex.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Ad</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Təsvir</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Ünvan</label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Mobil Nömrələr</label>
                <input type="tel" name="mobile1" class="form-control mb-1" placeholder="Mobil 1" value="{{ old('mobile1') }}">
                <input type="tel" name="mobile2" class="form-control mb-1" placeholder="Mobil 2" value="{{ old('mobile2') }}">
                <input type="tel" name="mobile3" class="form-control" placeholder="Mobil 3" value="{{ old('mobile3') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Daxili Kredit Şərtləri</label>
                <textarea name="credit_conditions" rows="2" class="form-control">{{ old('credit_conditions') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Blok sayı</label>
                <input type="number" name="block_count" class="form-control" value="{{ old('block_count') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Mərtəbə sayı</label>
                <input type="number" name="floor_count" class="form-control" value="{{ old('floor_count') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Iframe Link</label>
                <input type="url" name="iframe" class="form-control" value="{{ old('iframe') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Başlanğıc Qiymət</label>
                <input type="number" name="starting_price" class="form-control" value="{{ old('starting_price') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Başlanğıc Sahə (m²)</label>
                <input type="number" name="starting_area" class="form-control" value="{{ old('starting_area') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Təhvil Tarixi / Status</label>
                <select name="delivery_status" class="form-control">
                    <option value="">Seçin...</option>
                    <option value="delivered" {{ old('delivery_status')=='delivered' ? 'selected' : '' }}>Təhvil verilib</option>
                    <option value="pending" {{ old('delivery_status')=='pending' ? 'selected' : '' }}>Təhvil veriləcək</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">İnşaatçı (Developer)</label>
                <input type="text" name="builder" class="form-control" value="{{ old('builder') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Xüsusiyyətlər</label>
                <input type="text" name="features[]" class="form-control mb-1" placeholder="Xüsusiyyət 1">
                <input type="text" name="features[]" class="form-control mb-1" placeholder="Xüsusiyyət 2">
            </div>

            <div class="mb-3">
                <label class="form-label">Metro</label>
                <select name="metros[]" class="form-control" multiple>
                    @foreach($metros as $metro)
                        <option value="{{ $metro->id }}">{{ $metro->name }}</option>
                    @endforeach
                </select>
                <small class="text-muted">Ctrl düyməsi ilə bir neçə metro seçə bilərsiniz.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Şəkil</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button class="btn btn-primary">Yarat</button>
        </form>
    </div>
@endsection
