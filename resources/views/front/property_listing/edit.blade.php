@extends('front.layouts.app')

@section('content')
    <div class="container my-5 d-flex justify-content-center">
        <div class="card shadow-sm w-100" style="max-width: 800px;">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Elanı Redaktə Et</h3>
            </div>
            <div class="card-body p-4">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('front.listing.update', $listing->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Başlıq</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $listing->title) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kateqoriya</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $listing->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label">Ətraflı məlumat</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $listing->description) }}</textarea>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label class="form-label">Əmlak tipi</label>
                            <input type="text" name="property_type" class="form-control" value="{{ old('property_type', $listing->property_type) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Otaq sayı</label>
                            <input type="number" name="rooms" class="form-control" value="{{ old('rooms', $listing->rooms) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sahə (m²)</label>
                            <input type="number" name="area" class="form-control" value="{{ old('area', $listing->area) }}">
                        </div>
                    </div>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Mərtəbə</label>
                            <input type="number" name="floor" class="form-control" value="{{ old('floor', $listing->floor) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Binanın mərtəbə sayı</label>
                            <input type="number" name="total_floors" class="form-control" value="{{ old('total_floors', $listing->total_floors) }}">
                        </div>
                    </div>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Təmir vəziyyəti</label>
                            <select name="repair_status" class="form-select" required>
                                <option value="repaired" {{ old('repair_status', $listing->repair_status) == 'repaired' ? 'selected' : '' }}>Təmir olunub</option>
                                <option value="not_repaired" {{ old('repair_status', $listing->repair_status) == 'not_repaired' ? 'selected' : '' }}>Təmir olunmayıb</option>
                                <option value="under_repair" {{ old('repair_status', $listing->repair_status) == 'under_repair' ? 'selected' : '' }}>Təmir altında</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Qiymət</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', $listing->price) }}">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Qiymət növü</label>
                        <select name="price_type" class="form-select">
                            <option value="monthly" {{ old('price_type', $listing->price_type) == 'monthly' ? 'selected' : '' }}>Aylıq</option>
                            <option value="daily" {{ old('price_type', $listing->price_type) == 'daily' ? 'selected' : '' }}>Günlük</option>
                            <option value="total" {{ old('price_type', $listing->price_type) == 'total' ? 'selected' : '' }}>Ümumi</option>
                        </select>
                    </div>
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label class="form-label">Şəhər</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $listing->city) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Rayon</label>
                            <input type="text" name="region" class="form-control" value="{{ old('region', $listing->region) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ünvan</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $listing->address) }}">
                        </div>
                    </div>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Metro</label>
                            <input type="text" name="metro" class="form-control" value="{{ old('metro', $listing->metro) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Xəritə linki</label>
                            <input type="url" name="map_link" class="form-control" value="{{ old('map_link', $listing->map_link) }}" placeholder="https://maps.google.com/...">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label d-block">Xüsusiyyətlər</label>
                        @php
                            $features = [
                                'has_furniture' => 'Əşyalı',
                                'has_internet' => 'İnternet',
                                'has_heating' => 'İsitmə',
                                'has_conditioner' => 'Kondisioner',
                                'has_parking' => 'Parkinq'
                            ];
                        @endphp
                        @foreach($features as $field => $label)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="{{ $field }}" value="1" {{ old($field, $listing->$field) ? 'checked' : '' }}>
                                <label class="form-check-label">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Əlaqə nömrəsi</label>
                        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $listing->contact_phone) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mövcud şəkillər</label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($listing->images ?? [] as $index => $img)
                                <div class="position-relative">
                                    <img src="{{ asset('storage/'.$img) }}" alt="Şəkil" width="100" class="border p-1">
                                    <form action="{{ route('front.listing.deleteImage', [$listing->id, $index]) }}"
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
                    <div class="mb-3">
                        <label class="form-label">Yeni şəkillər əlavə et</label>
                        <input type="file" name="images[]" class="form-control" multiple>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mt-3">Yenilə</button>
                </form>
            </div>
        </div>
    </div>
@endsection
