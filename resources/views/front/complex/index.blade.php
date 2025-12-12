@extends('front.layouts.app')

@section('content')
    <div class="container my-4">
        <div class="agency-head" style="margin: 30px 0;">
            <div class="agency-head-h6"><h6>Yaşayış kompleksləri</h6></div>

            <div class="agency-search">
                <i class="fa fa-search"></i>
                <input type="text" placeholder="Yaşayış kompleksi qeyd edin" />
            </div>
        </div>

        @auth
            @if(!auth()->user()->complex)
                <a href="{{ route('front.complex.create') }}" class="btn btn-primary mb-3">Yeni Kompleks Yarat</a>
            @endif
        @endauth

        @if($complexes->count() == 0)
            <div class="alert alert-info">
                Hal-hazırda heç bir yaşayış kompleksi yoxdur.
            </div>
        @endif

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

        <div class="mt-4 d-flex justify-content-center">
            {{ $complexes->links() }}
        </div>
    </div>
@endsection
