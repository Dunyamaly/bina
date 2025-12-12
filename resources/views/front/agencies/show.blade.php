@extends('front.layouts.app')

@section('content')
    <div class="agency-detail">
        <div class="agency-header">
            <div class="agency-logo" style="background-image: url('{{ $agency->logo ? asset('storage/' . $agency->logo) : asset('img/default-logo.png') }}')"></div>
            <div class="agency-info">
                <h2>{{ $agency->name }}</h2>
                <p><strong>Email:</strong> {{ $agency->email }}</p>
                @if($agency->phone)
                    <p><strong>Telefon:</strong> {{ $agency->phone }}</p>
                @endif
                @if($agency->address)
                    <p><strong>Ünvan:</strong> {{ $agency->address }}</p>
                @endif
                @if($agency->description)
                    <p>{{ $agency->description }}</p>
                @endif
            </div>
        </div>

        <h3>Elanlar</h3>
        <div class="el-cards">
            @forelse($listings as $item)
                <div class="el-card">
                    <a href="{{ route('front.property_listing.show', $item->id) }}">
                        <div class="el-image" style="background-image: url('{{ asset('storage/' . ($item->images[0] ?? 'default.jpg')) }}')">
                            <div class="favorite-icon"><i class="fa-regular fa-heart"></i></div>
                        </div>
                        <div class="el-info">
                            <h3>{{ $item->price }} ₼</h3>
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
            @empty
                <p>Bu agentlik üçün elan yoxdur.</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $listings->links() }}
        </div>
    </div>
@endsection
