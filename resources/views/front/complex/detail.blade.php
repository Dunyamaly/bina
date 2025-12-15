@extends('front.layouts.app')

@section('content')

    <div class="banner">
        <div class="banner-images">
            {{-- Banner fon şəkli --}}
            <img class="banner-bg" src="{{ asset('front/assets/img/banner.jpg') }}" alt="Whitestone Estate">
        </div>

        <div class="banner-info">
            <div class="agn-banner-logo">
                <img src="{{ asset('front/assets/img/whitestone-logo.jpg') }}" alt="Whitestone Estate Logo">
                <button>{{ $properties->count() }} təklif</button>
            </div>

            <div class="agn-info-center">
                <h2>Whitestone Estate</h2>
                <p>
                    Lüks villa kompleksi Sabunçu rayonu, Bilgəh qəsəbəsində yerləşir.
                    6 otaqlı villalar, 320–460 m² sahə, müasir komfort və yüksək keyfiyyət təminatı.
                </p>
                <span>
                <i class="fa-regular fa-clock"></i> Hər gün: 08:00 - 23:00
            </span>
            </div>

            <div class="ag-inco">
                <button><i class="fa-solid fa-phone"></i> +994 51 123 4567</button>
                <p>
                    <i class="fa-solid fa-location-dot"></i>
                    Bakı şəh., Sabunçu ray., Bilgəh qəs.
                </p>
            </div>
        </div>
    </div>

    <!-- ================================================ -->

    <div class="yk agn-teklif">

        <div class="yk-head">
            <h4>Elanlar <span></span></h4>
            <a href="#">Bütün {{ $properties->total() }} təklifə baxmaq</a>
        </div>

        <div class="el-cards">

            @forelse($properties as $property)
                <div class="el-card">
                    <a href="">
                        <div class="el-image"
                             style="background-image: url('{{ $property->main_image ? asset('storage/'.$property->main_image) : asset('front/assets/img/no-image.jpg') }}')">
                            <div class="favorite-icon">
                                <i class="fa-regular fa-heart"></i>
                            </div>
                        </div>

                        <div class="el-info">
                            <h3>{{ number_format($property->price) }} ₼</h3>
                            <p>{{ $property->location ?? 'Bakı, Sabunçu' }}</p>

                            <ul>
                                <li>{{ $property->rooms }} otaqlı</li>
                                <li>{{ $property->area }} m²</li>
                                <li>{{ $property->floor }}/{{ $property->total_floor ?? 1 }} mərtəbə</li>
                            </ul>

                            <div>
                                <span>{{ $property->city ?? 'Bakı' }}, </span>
                                <span>{{ $property->created_at->format('d.m.Y H:i') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <p>Bu kompleksdə hələ elan yoxdur.</p>
            @endforelse

        </div>

        {{-- pagination --}}
        <div class="mt-4">
            {{ $properties->links() }}
        </div>

    </div>

@endsection
