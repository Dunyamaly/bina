@extends('front.layouts.app')

@section('content')

    <div>
        @auth
            @if($myAgency)
                <a href="{{ route('front.agencies.edit', $myAgency->id) }}" class="btn btn-warning" style="margin-left: 70px">
                    Agentliyimi Redaktə Et
                </a>
            @else
                <a href="{{ route('front.agencies.create') }}" class="btn btn-warning" style="margin-left: 70px">
                    Yeni Agentlik Əlavə Et
                </a>
            @endif
        @endauth
    </div>

    <div class="agency">
        <div class="agency-head">
            <div class="agency-head-h6"><h6>Bakıda daşınmaz əmlak agentlikləri</h6></div>

            <div class="agency-search">
                <i class="fa fa-search"></i>
                <input type="text" placeholder="Agentliyi qeyd edin" />
            </div>
        </div>

        <div class="agency-cards">
            @foreach($agencies as $agency)
                <div class="agency-card">
                    <a href="{{ route('front.agencies.detail', $agency->id) }}">
                        <div class="ag-ch">
                            <div class="logo" style="background-image: url('{{ asset('storage/' . $agency->logo) }}')"
                            ></div>
                            <div>
                                <h3>{{ $agency->name }}</h3>
                                <span>{{ $agency->listings_count }} təklif</span>
                            </div>
                        </div>
                        <p>{{ Str::limit($agency->description, 150) }}</p>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

@endsection
