@extends('front.layouts.app')

@section('content')
    <div class="container my-4">

        <h2 class="mb-4">Aktiv Elanlar</h2>

        @if($listings->count() == 0)
            <div class="alert alert-info">
                Hal-hazırda aktiv elan yoxdur.
            </div>
        @endif

        <div class="row g-3">
            @foreach($listings as $listing)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 listing-card">
                        @if($listing->images && count($listing->images) > 0)
                            <img src="{{ asset('storage/'.$listing->images[0]) }}" class="card-img-top" alt="{{ $listing->title }}">
                        @endif
                        <div class="card-body">
                            <h6 class="card-title text-truncate" title="{{ $listing->title }}">
                                {{ $listing->title }}
                            </h6>
                            <p class="mb-1 small">
                                <strong>Qiymət:</strong> {{ number_format($listing->price,0,',',' ') }} {{ $listing->price_type }}
                            </p>
                            <p class="mb-1 small">
                                <strong>Şəhər:</strong> {{ $listing->city }}
                            </p>
                            <p class="mb-1 small text-truncate" title="{{ $listing->category->category_name ?? '-' }}">
                                <strong>Kateqoriya:</strong> {{ $listing->category->category_name ?? '-' }}
                            </p>

                            <p class="mb-1 small">
                                <strong>Agentlik:</strong>
                                {{ $listing->agency ? $listing->agency->name : '-' }}
                            </p>

                        </div>
                        <div class="card-footer bg-white border-0 p-2">
                            <a href="{{ route('front.listing.show', $listing->id) }}" class="btn btn-sm btn-primary w-100">
                                Ətraflı bax
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $listings->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection
