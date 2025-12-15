@extends('front.layouts.app')

@section('content')

    <div class="banner">
        <div class="banner-images">

            <img class="banner-bg" src="{{ asset('front/assets/img/banner.jpg') }}" alt="">

        <img class="banner-in"
                 src="{{ $agency->logo ? asset('storage/'.$agency->logo) : asset('img/default-agency.png') }}"
                 alt="">
        </div>

        <div class="banner-info">
            <div class="agn-banner-logo">
                <img src="{{ $agency->logo ? asset('storage/'.$agency->logo) : asset('img/default-agency.png') }}" alt="">
                <button>{{ $agency->listings_count ?? $listings->total() }} təklif</button>
            </div>

            <div class="agn-info-center">
                <h2>{{ $agency->name }}</h2>

                <p>
                    {{ $agency->description ?? 'Agentlik haqqında məlumat əlavə edilməyib.' }}
                </p>

                <span>
                <i class="fa-regular fa-clock"></i>
                Hər gün: 08:00 - 23:00
            </span>
            </div>

            <div class="ag-inco">
                @if($agency->phone)
                    <button>
                        <i class="fa-solid fa-phone"></i> {{ $agency->phone }}
                    </button>
                @endif

                @if($agency->address)
                    <p>
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $agency->address }}
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- ================================================ -->

    <div class="yk agn-teklif">

        <div class="yk-head">
            <h4>Elanlar <span></span></h4>
            <a href="">
                Bütün {{ $listings->total() }} təklifə baxmaq
            </a>
        </div>

        <div class="el-cards">

            @forelse($listings as $listing)
                <div class="el-card">
                    <a href="{{ route('front.property_listing.show', $listing->id) }}">

                    <div class="el-image"
                             style="background-image: url('{{ $listing->main_image ? asset('storage/'.$listing->main_image) : asset('img/no-image.jpg') }}')">
                            <div class="favorite-icon">
                                <i class="fa-regular fa-heart"></i>
                            </div>
                        </div>

                        <div class="el-info">
                            <h3>{{ number_format($listing->price) }} ₼</h3>
                            <p>{{ $listing->metro ?? '—' }}</p>

                            <ul>
                                <li>{{ $listing->rooms }} otaqlı</li>
                                <li>{{ $listing->area }} m²</li>
                                <li>{{ $listing->floor }}/{{ $listing->total_floor }} mərtəbə</li>
                            </ul>

                            <div>
                                <span>{{ $listing->city ?? 'Bakı' }}, </span>
                                <span>{{ $listing->created_at->format('d.m.Y H:i') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <p>Bu agentliyin hələ elanı yoxdur.</p>
            @endforelse

        </div>

        <div class="mt-4">
            {{ $listings->links() }}
        </div>

    </div>

@endsection
