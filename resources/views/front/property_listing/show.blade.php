@extends('front.layouts.app')

@section('content')
    <div class="container my-4">

        <a href="{{ route('front.property_listing.index') }}" class="btn btn-secondary mb-3">&laquo; Geri</a>

        {{-- Əməliyyat düymələri yalnız elan sahibi üçün --}}
        @auth
            @if($listing->user_id == auth()->id())
                <div class="mb-4 d-flex gap-2">

                    {{-- Redaktə --}}
                    <a href="{{ route('front.listing.edit', $listing->id) }}" class="btn btn-warning">
                        Redaktə Et
                    </a>

                    {{-- Status Dəyiş --}}
                    <a href="{{ route('front.listing.toggleStatus', $listing->id) }}"
                       class="btn {{ $listing->status == 'active' ? 'btn-danger' : 'btn-success' }}">
                        {{ $listing->status == 'active' ? 'Deaktiv Et' : 'Aktiv Et' }}
                    </a>

                    {{-- Sil --}}
                    <form action="{{ route('front.listing.destroy', $listing->id) }}" method="POST"
                          onsubmit="return confirm('Elanı silmək istədiyinizə əminsiniz?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Sil</button>
                    </form>

                </div>
            @endif
        @endauth

        <div class="row">
            <div class="col-md-8">

                {{-- Şəkillər --}}
                @if($listing->images && count($listing->images) > 0)
                    <div id="listingImages" class="mb-3">
                        @foreach($listing->images as $index => $img)
                            <div class="mb-2 position-relative">
                                <img src="{{ asset('storage/'.$img) }}" class="img-fluid mb-2" alt="Listing Image">

                                {{-- Şəkil sil düyməsi yalnız elan sahibi üçün --}}
                                @auth
                                    @if($listing->user_id == auth()->id())
                                        <form action="{{ route('front.listing.deleteImage', [$listing->id, $index]) }}"
                                              method="POST"
                                              class="position-absolute top-0 end-0"
                                              onsubmit="return confirm('Bu şəkli silmək istəyirsiniz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">X</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        @endforeach
                    </div>
                @else
                    <img src="https://via.placeholder.com/800x400?text=No+Image" class="img-fluid mb-2" alt="">
                @endif

                {{-- Başlıq --}}
                <h2>{{ $listing->title }}</h2>

                {{-- Ətraflı məlumat --}}
                <p>{{ $listing->description ?? 'Ətraflı məlumat yoxdur.' }}</p>

                <hr>

                <p><strong>Qiymət:</strong> {{ $listing->price }} {{ $listing->price_type }}</p>
                <p><strong>Əmlak tipi:</strong> {{ $listing->property_type }}</p>
                <p><strong>Otaq sayı:</strong> {{ $listing->rooms }}</p>
                <p><strong>Sahə:</strong> {{ $listing->area }} m²</p>
                <p><strong>Mərtəbə:</strong> {{ $listing->floor }}/{{ $listing->total_floors }}</p>
                <p><strong>Təmir vəziyyəti:</strong>
                    @if($listing->repair_status == 'repaired') Təmir olunub
                    @elseif($listing->repair_status == 'not_repaired') Təmir olunmayıb
                    @else Təmir altında
                    @endif
                </p>

                <hr>

                <p><strong>Şəhər:</strong> {{ $listing->city }}</p>
                <p><strong>Rayon:</strong> {{ $listing->region }}</p>
                <p><strong>Ünvan:</strong> {{ $listing->address }}</p>
                <p><strong>Metro:</strong> {{ $listing->metro }}</p>

                @if($listing->latitude && $listing->longitude)
                    <div class="mb-3">
                        <iframe
                            width="100%" height="300"
                            src="https://maps.google.com/maps?q={{ $listing->latitude }},{{ $listing->longitude }}&z=15&output=embed"
                            frameborder="0" allowfullscreen>
                        </iframe>
                    </div>
                @endif

                <hr>

                <p><strong>Əlavə imkanlar:</strong></p>
                <ul>
                    @if($listing->has_furniture) <li>Əşyalı</li> @endif
                    @if($listing->has_internet) <li>İnternet</li> @endif
                    @if($listing->has_heating) <li>İsitmə sistemi</li> @endif
                    @if($listing->has_conditioner) <li>Kondisioner</li> @endif
                    @if($listing->has_parking) <li>Parkinq</li> @endif
                </ul>

            </div>

            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <h5>Əlaqə</h5>
                    <p><strong>Ad:</strong> {{ $listing->user->name ?? '-' }}</p>
                    <p><strong>Telefon:</strong> {{ $listing->contact_phone ?? '-' }}</p>
                    <p><strong>Kateqoriya:</strong> {{ $listing->category->category_name ?? '-' }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($listing->status) }}</p>

                    {{-- Agentlik məlumatı --}}
                    @if($listing->user && $listing->user->agency)
                        <hr>
                        <h6>Agentlik</h6>
                        <p><strong>Ad:</strong> {{ $listing->user->agency->name }}</p>
                        <p><strong>Email:</strong> {{ $listing->user->agency->email }}</p>
                        <p><strong>Telefon:</strong> {{ $listing->user->agency->phone ?? '-' }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
