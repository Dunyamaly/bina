@extends('admin.layouts.app')

@section('content')
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Yaşayış Kompleksləri</h3>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($complexes->count() == 0)
            <div class="alert alert-info">
                Hal-hazırda heç bir kompleks yoxdur.
            </div>
        @endif

        @if($complexes->count() > 0)
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Şəkil</th>
                    <th>Ad</th>
                    <th>Ünvan</th>
                    <th>Blok / Mərtəbə</th>
                    <th>Mobil</th>
                    <th>İnşaatçı</th>
                    <th>Metro</th>
                    <th width="140">Əməliyyatlar</th>
                </tr>
                </thead>

                <tbody>
                @foreach($complexes as $complex)
                    <tr>
                        <td>{{ $complex->id }}</td>

                        {{-- Şəkil --}}
                        <td>
                            @if($complex->image)
                                <img src="{{ asset('storage/' . $complex->image) }}"
                                     alt="image"
                                     width="60"
                                     height="60"
                                     style="object-fit: cover; border-radius: 6px;">
                            @else
                                <span class="text-muted">Şəkil yoxdur</span>
                            @endif
                        </td>

                        <td>{{ $complex->name }}</td>
                        <td>{{ $complex->address ?? '-' }}</td>

                        <td>
                            {{ $complex->block_count ?? '-' }} /
                            {{ $complex->floor_count ?? '-' }}
                        </td>

                        {{-- Mobil nömrələr --}}
                        <td>
                            @php
                                $phones = array_filter([$complex->mobile1, $complex->mobile2, $complex->mobile3]);
                            @endphp

                            {{ count($phones) ? implode(', ', $phones) : '-' }}
                        </td>

                        <td>{{ $complex->builder ?? '-' }}</td>

                        {{-- Metro --}}
                        <td>
                            {{ $complex->metros->pluck('name')->join(', ') ?: '-' }}
                        </td>

                        {{-- Əməliyyatlar --}}
                        <td>
                            <div class="d-flex flex-column gap-1">

                                <a href="{{ route('admin.complex.edit', $complex->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Redaktə
                                </a>

                                <form action="{{ route('admin.complex.destroy', $complex->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Bu kompleksi silmək istədiyinizə əminsiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger w-100">
                                        Sil
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>

            <div class="mt-3">
                {{ $complexes->links() }}
            </div>
        @endif

    </div>
@endsection
