<div class="yk">
    <!-- ==================Yaşayış Kompleksləri====================== -->

    <div class="yk-head">
        <div class="yk-title"><h4>Yaşayış kompleksləri</h4></div>
        <div class="yk-alotof"><a href="">Daha çox</a></div>
    </div>

    <div class="yk-cards">

        @foreach($complexes as $complex)
            <div class="yk-card">
                <a href="{{ route('front.complex.show', $complex->id) }}" target="_blank">

                    <div class="yk-image"
                         style="
                        background-image: url('{{ $complex->image ? asset('storage/' . $complex->image) : asset('no-image.png') }}');
                     ">
                    </div>

                    <div class="yk-info">

                        <h3>
                            {{ $complex->starting_price ?? '0' }}
                            <i class="fa-solid fa-manat-sign"></i>-dən
                        </h3>

                        <p>{{ $complex->name }}</p>

                        <ul>
                            <li>
                                <i class="fa fa-building"></i>
                                {{ $complex->builder ?? 'Naməlum' }}
                            </li>

                            <li>
                                <i class="fa fa-map-marker-alt"></i>
                                {{ $complex->address ?? 'Naməlum' }}
                            </li>

                            <li>
                                <i class="fa fa-subway"></i>
                                {{ $complex->metros->pluck('name')->join(', ') ?: 'Metro yoxdur' }}
                            </li>
                        </ul>

                    </div>

                </a>
            </div>
        @endforeach

    </div>


    <!-- ==================Elanlar====================== -->
    <div class="yk-head">
        <h4>Elanlar <span>({{ $listingCount }})</span></h4>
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
