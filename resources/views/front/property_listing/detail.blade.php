@extends('front.layouts.app')

@section('content')

    <div class="elan-content">

        <p class="content-head">
            {{ $listing->title ?? 'Elan başlığı yoxdur' }}
        </p>

        <div class="tek-elan">

            <div class="info">

                <div class="slider-container">
                    <div class="slider">

                        @if(!empty($listing->images))
                            @foreach($listing->images as $key => $image)
                                <div class="slide {{ $key === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/'.$image) }}" alt="Elan şəkli">
                                </div>
                            @endforeach
                        @else
                            <div class="slide active">
                                <img src="{{ asset('images/default.jpg') }}" alt="Default">
                            </div>
                        @endif

                    </div>

                    <div class="navigation">
                        <button class="nav-btn prev">&lt;</button>
                        <button class="nav-btn next">&gt;</button>
                    </div>

                    <div class="dots-container"></div>
                </div>

                <div class="desc">
                    {!! nl2br(e($listing->description)) !!}
                </div>

                <div class="elan-bt">
                    <p>
                        {{ $listing->city }},
                        {{ $listing->region }},
                        {{ $listing->address }}
                    </p>

                    <a href="{{ $listing->map_link ?? '#' }}" target="_blank">Xəritədə aç</a>
                </div>

                <ul>
                    <li>№ {{ $listing->id }}</li>
                    <li>Status: {{ ucfirst($listing->status) }}</li>
                    <li>Yenilənmə: {{ $listing->updated_at->format('d.m.Y H:i') }}</li>
                </ul>

            </div>

            <div class="contact">

                <div class="c1">
                    <h3>
                        {{ number_format($listing->price, 0, '.', ' ') }} AZN
                        /
                        {{ $listing->price_type === 'monthly' ? 'ay' : 'ümumi' }}
                    </h3>

                    <ul>
                        <li>
                            {{ $listing->rooms }} otaqlı
                            <br>
                            <span>{{ $listing->property_type }}</span>
                        </li>
                        <li>
                            {{ $listing->area }} m²
                            <br>
                            <span>sahə</span>
                        </li>
                        <li>
                            {{ $listing->floor }}/{{ $listing->total_floors }}
                            <br>
                            <span>mərtəbə</span>
                        </li>
                    </ul>

                    <p>
                        @if($listing->repair_status === 'repaired') Təmirli
                        @elseif($listing->repair_status === 'not_repaired') Təmir olunmayıb
                        @else Təmir gedir
                        @endif
                    </p>
                </div>

                <hr>

                <div class="c2">

                    <div class="agn">
                        <div>{{ $listing->user->name ?? 'Elan sahibi' }}</div>
                        <i class="fa-solid fa-user"></i>
                    </div>

                    @if($listing->contact_phone)
                        <a href="tel:{{ $listing->contact_phone }}">
                            <button>
                                <i class="fa-solid fa-phone"></i>
                                {{ $listing->contact_phone }}
                            </button>
                        </a>
                    @endif

                    @if($listing->agency)
                        <div class="agn">
                            <div>
                                {{ $listing->agency->name }}
                                <br>
                                <span>Agentlik</span>
                            </div>

                            <div class="agn-logo"
                                 style="background-image:url('{{ asset('storage/'.$listing->agency->logo) }}')">
                            </div>
                        </div>

                        <div class="agn-address">
                            <ul>
                                <li>
                                    <i class="fa-solid fa-location-dot"></i>
                                    {{ $listing->agency->address }}
                                </li>
                                <li>
                                    <i class="fa-solid fa-phone"></i>
                                    {{ $listing->agency->phone }}
                                </li>
                            </ul>
                        </div>
                    @endif

                </div>

                <p class="agn-link">
                    <a href="">
                        Bütün {{ $listingCount }} təklifə bax
                    </a>
                </p>

            </div>
        </div>

        <div class="yk-head">
            <h4>Yeni elanlar <span>({{ $latestListings->count() }})</span></h4>
            <a href="">Daha çox</a>
        </div>

        <div class="el-cards">
            @foreach ($latestListings as $item)
                <div class="el-card">
                    <div class="el-image" style="background-image: url('{{ asset('storage/' . ($item->images[0] ?? 'default.jpg')) }}')">
                        <form action="" method="POST">
                            @csrf
                            <button type="submit" class="favorite-icon" style="border:none; background:none;">
                                <div class="favorite-icon" data-id="{{ $item->id }}">
                                    <i class="fa-regular fa-heart"></i>
                                </div>

                            </button>
                        </form>
                    </div>
                    <a href="{{ route('front.property_listing.detail', $item->id) }}">
                        <div class="el-info">

                            <h3>{{ number_format($item->price,0,' ',' ') }} <i class="fa-solid fa-manat-sign"></i></h3>
                            <p>{{ $item->metro }}</p>
                            <ul>
                                <li>{{ $item->rooms }} otaqlı</li>
                                <li>{{ $item->area }} m²</li>
                                <li>{{ $item->floor }}/{{ $item->total_floors }} mərtəbə</li>
                            </ul>
                            <div>
                                <span>{{ $item->city }}, </span>
                                <span>{{ $item->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

    </div>

@endsection
