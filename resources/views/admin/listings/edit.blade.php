@extends('admin.layouts.app')

@section('content')
    <div class="container my-4">
        <h3>Elanı Redaktə Et</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.listings.update', $listing->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')

            <!-- User ID (hidden) -->
            <input type="hidden" name="user_id" value="{{ $listing->user_id }}">

            <!-- Elan tipi (sale/rent) -->
            <div class="mb-3">
                <label class="form-label">Elan tipi</label>
                <select name="type" class="form-control" required>
                    <option value="sale" {{ $listing->type == 'sale' ? 'selected' : '' }}>Satış</option>
                    <option value="rent" {{ $listing->type == 'rent' ? 'selected' : '' }}>Kirayə</option>
                </select>
            </div>

            <!-- Title -->
            <div class="mb-3">
                <label class="form-label">Başlıq</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $listing->title) }}" required>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Kateqoriya</label>
                <select name="category_id" class="form-control" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $listing->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Ətraflı məlumat</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $listing->description) }}</textarea>
            </div>

            <!-- Property Details -->
            <div class="mb-3">
                <label class="form-label">Əmlak tipi</label>
                <input type="text" name="property_type" class="form-control" value="{{ old('property_type', $listing->property_type) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Otaq sayı</label>
                <input type="number" name="rooms" class="form-control" value="{{ old('rooms', $listing->rooms) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Sahə (m²)</label>
                <input type="number" name="area" class="form-control" value="{{ old('area', $listing->area) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Mərtəbə</label>
                <input type="number" name="floor" class="form-control" value="{{ old('floor', $listing->floor) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Ümumi mərtəbə sayı</label>
                <input type="number" name="total_floors" class="form-control" value="{{ old('total_floors', $listing->total_floors) }}">
            </div>

            <!-- Repair Status -->
            <div class="mb-3">
                <label class="form-label">Təmir vəziyyəti</label>
                <select name="repair_status" class="form-control" required>
                    <option value="repaired" {{ $listing->repair_status == 'repaired' ? 'selected' : '' }}>Təmir olunub</option>
                    <option value="not_repaired" {{ $listing->repair_status == 'not_repaired' ? 'selected' : '' }}>Təmir olunmayıb</option>
                    <option value="under_repair" {{ $listing->repair_status == 'under_repair' ? 'selected' : '' }}>Təmir altında</option>
                </select>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label class="form-label">Qiymət</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $listing->price) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Qiymət növü</label>
                <select name="price_type" class="form-control">
                    <option value="monthly" {{ $listing->price_type == 'monthly' ? 'selected' : '' }}>Aylıq</option>
                    <option value="daily" {{ $listing->price_type == 'daily' ? 'selected' : '' }}>Günlük</option>
                    <option value="total" {{ $listing->price_type == 'total' ? 'selected' : '' }}>Ümumi</option>
                </select>
            </div>

            <!-- Location -->
            <div class="mb-3">
                <label class="form-label">Şəhər</label>
                <input type="text" name="city" class="form-control" value="{{ old('city', $listing->city) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Rayon</label>
                <input type="text" name="region" class="form-control" value="{{ old('region', $listing->region) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Ünvan</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $listing->address) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Metro</label>
                <input type="text" name="metro" class="form-control" value="{{ old('metro', $listing->metro) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Latitude</label>
                <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $listing->latitude) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Longitude</label>
                <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $listing->longitude) }}">
            </div>

            <!-- Features -->
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="has_furniture" value="1" {{ $listing->has_furniture ? 'checked' : '' }}>
                <label class="form-check-label">Əşyalı</label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="has_internet" value="1" {{ $listing->has_internet ? 'checked' : '' }}>
                <label class="form-check-label">İnternet</label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="has_heating" value="1" {{ $listing->has_heating ? 'checked' : '' }}>
                <label class="form-check-label">İsitmə sistemi</label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="has_conditioner" value="1" {{ $listing->has_conditioner ? 'checked' : '' }}>
                <label class="form-check-label">Kondisioner</label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="has_parking" value="1" {{ $listing->has_parking ? 'checked' : '' }}>
                <label class="form-check-label">Parkinq</label>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="active" {{ $listing->status == 'active' ? 'selected' : '' }}>Aktiv</option>
                    <option value="inactive" {{ $listing->status == 'inactive' ? 'selected' : '' }}>Passiv</option>
                    <option value="pending" {{ $listing->status == 'pending' ? 'selected' : '' }}>Gözləyir</option>
                </select>
            </div>

            <!-- Existing Images -->
            <div class="mb-3">
                <label class="form-label">Mövcud şəkillər</label>
                <div class="d-flex gap-2 flex-wrap">
                    @foreach($listing->images as $index => $img)
                        <div class="position-relative">
                            <img src="{{ asset('storage/'.$img) }}" alt="Şəkil" width="100" class="border p-1">
                            <form action="{{ route('admin.listings.deleteImage', [$listing->id, $index]) }}"
                                  method="POST"
                                  class="position-absolute top-0 end-0"
                                  onsubmit="return confirm('Bu şəkli silmək istəyirsiniz?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">X</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- New Images -->
            <div class="mb-3">
                <label class="form-label">Yeni şəkillər əlavə et</label>
                <input type="file" name="images[]" class="form-control" multiple>
            </div>

            <button class="btn btn-primary">Yenilə</button>
        </form>

        <!-- Geri düyməsi -->
        <div class="mb-3">
            <a href="{{ route('admin.users.listings', $listing->user_id) }}" class="btn btn-secondary">
                ← Elanlar Siyahısına Qayıt
            </a>
        </div>
    </div>
@endsection
