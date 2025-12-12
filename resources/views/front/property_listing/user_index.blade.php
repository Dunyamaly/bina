@extends('front.layouts.app')

@section('content')
    <div class="container my-4">

        <h2 class="mb-4">Mənim Elanlarım</h2>

        @if($listings->count() == 0)
            <div class="alert alert-info">
                Hal-hazırda elanınız yoxdur.
            </div>
        @endif

        <div class="row">
            @foreach($listings as $listing)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">

                        {{-- Şəkil --}}
                        @if($listing->images && count($listing->images) > 0)
                            <img src="{{ asset('storage/'.$listing->images[0]) }}" class="card-img-top" alt="">
                        @else
                            <img src="https://via.placeholder.com/400x250?text=No+Image" class="card-img-top" alt="">
                        @endif

                        <div class="card-body">
                            <h5 class="card-title">{{ $listing->title }}</h5>
                            <p class="mb-1"><strong>Qiymət:</strong> {{ $listing->price }} {{ $listing->price_type }}</p>
                            <p class="mb-1"><strong>Şəhər:</strong> {{ $listing->city }}</p>
                            <p>Status:
                                <span class="badge {{ $listing->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $listing->status === 'active' ? 'Aktiv' : 'İnaktiv' }}
                            </span>
                            </p>

                            @auth
                                @if($listing->user_id == auth()->id())
                                    <div class="d-flex justify-content-between mt-2">

                                        {{-- Status toggle --}}
                                        <a href="{{ route('front.listing.toggleStatus', $listing->id) }}"
                                           class="btn btn-sm {{ $listing->status === 'active' ? 'btn-warning' : 'btn-success' }}">
                                            {{ $listing->status === 'active' ? 'Deactivate' : 'Activate' }}
                                        </a>

                                        {{-- Redaktə --}}
                                        <a href="{{ route('front.listing.edit', $listing->id) }}" class="btn btn-sm btn-primary">
                                            Redaktə et
                                        </a>

                                        {{-- Sil --}}
                                        <form action="{{ route('front.listing.destroy', $listing->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Silmək istədiyinizə əminsiniz?')">Sil</button>
                                        </form>

                                    </div>
                                @endif
                            @endauth

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
