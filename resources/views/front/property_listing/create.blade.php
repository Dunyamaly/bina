@extends('front.layouts.app')

@section('content')
    <div class="container my-5 d-flex justify-content-center">
        <div class="card shadow-sm w-100" style="max-width: 800px;">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Yeni Elan Yarat</h3>
            </div>
            <div class="card-body p-4">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('front.listing.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                    @if($agency)
                        <div class="mb-3">
                            <label class="form-label">Elan sahibini seçin</label>
                            <select name="agency_or_user" class="form-select">
                                <option value="user" {{ old('agency_or_user') == 'user' ? 'selected' : '' }}>Şəxsi
                                    adımla
                                </option>
                                <option value="agency" {{ old('agency_or_user') == 'agency' ? 'selected' : '' }}>
                                    Agentlik adı ilə ({{ $agency->name }})
                                </option>
                            </select>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Elan tipi</label>
                            <select name="type" class="form-select" required>
                                <option value="">Seçin...</option>
                                <option value="sale" {{ old('type') == 'sale' ? 'selected' : '' }}>Satış</option>
                                <option value="rent" {{ old('type') == 'rent' ? 'selected' : '' }}>Kirayə</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Başlıq</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label">Kateqoriya</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Seçin...</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ətraflı məlumat</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Əmlak tipi</label>
                            <input type="text" name="property_type" class="form-control"
                                   value="{{ old('property_type') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Otaq sayı</label>
                            <input type="number" name="rooms" class="form-control" value="{{ old('rooms') }}">
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label class="form-label">Sahə (m²)</label>
                            <input type="number" name="area" class="form-control" value="{{ old('area') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mərtəbə</label>
                            <input type="number" name="floor" class="form-control" value="{{ old('floor') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Binanın mərtəbə sayı</label>
                            <input type="number" name="total_floors" class="form-control"
                                   value="{{ old('total_floors') }}">
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label">Təmir vəziyyəti</label>
                        <select name="repair_status" class="form-select" required>
                            <option value="repaired" {{ old('repair_status') == 'repaired' ? 'selected' : '' }}>Təmir
                                olunub
                            </option>
                            <option value="not_repaired" {{ old('repair_status') == 'not_repaired' ? 'selected' : '' }}>
                                Təmir olunmayıb
                            </option>
                            <option value="under_repair" {{ old('repair_status') == 'under_repair' ? 'selected' : '' }}>
                                Təmir altında
                            </option>
                        </select>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Qiymət</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Qiymət növü</label>
                            <select name="price_type" class="form-select">
                                <option value="monthly" {{ old('price_type') == 'monthly' ? 'selected' : '' }}>Aylıq
                                </option>
                                <option value="daily" {{ old('price_type') == 'daily' ? 'selected' : '' }}>Günlük
                                </option>
                                <option value="total" {{ old('price_type') == 'total' ? 'selected' : '' }}>Ümumi
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label class="form-label">Şəhər</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Rayon</label>
                            <input type="text" name="region" class="form-control" value="{{ old('region') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ünvan</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Metro</label>
                            <input type="text" name="metro" class="form-control" value="{{ old('metro') }}">
                        </div>
                        <div class="mb-3 mt-3">
                            <label class="form-label">Xəritə linki</label>
                            <input type="url" name="map_link" class="form-control" value="{{ old('map_link') }}" placeholder="https://maps.google.com/...">
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label d-block">Xüsusiyyətlər</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="has_furniture"
                                   value="1" {{ old('has_furniture') ? 'checked' : '' }}>
                            <label class="form-check-label">Əşyalı</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="has_internet"
                                   value="1" {{ old('has_internet') ? 'checked' : '' }}>
                            <label class="form-check-label">İnternet</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="has_heating"
                                   value="1" {{ old('has_heating') ? 'checked' : '' }}>
                            <label class="form-check-label">İsitmə</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="has_conditioner"
                                   value="1" {{ old('has_conditioner') ? 'checked' : '' }}>
                            <label class="form-check-label">Kondisioner</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="has_parking"
                                   value="1" {{ old('has_parking') ? 'checked' : '' }}>
                            <label class="form-check-label">Parkinq</label>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label">Əlaqə nömrəsi</label>
                        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Şəkillər</label>
                        <input type="file" name="images[]" class="form-control" multiple>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-3">Elanı Yerləşdir</button>

                </form>
            </div>
        </div>
    </div>
@endsection
