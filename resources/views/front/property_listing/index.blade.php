@extends('front.layouts.app')

@section('content')
    <div class="container my-4">

        <h2 class="mb-4">Elanlarım</h2>

        @if($listings->count() == 0)
            <div class="alert alert-info">
                Hal-hazırda elan yoxdur.
            </div>
        @else

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Şəkil</th>
                        <th>Başlıq</th>
                        <th>Qiymət</th>
                        <th>Şəhər</th>
                        <th>Kateqoriya</th>
                        <th>Status</th>
                        <th>Əməliyyatlar</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($listings as $index => $listing)
                        <tr>
                            <td class="text-center">
                                {{ $listings->firstItem() + $index }}
                            </td>

                            <td class="text-center">
                                @if($listing->images && count($listing->images) > 0)
                                    <img src="{{ asset('storage/'.$listing->images[0]) }}"
                                         width="70" height="50"
                                         style="object-fit: cover; border-radius: 4px;">
                                @else
                                    —
                                @endif
                            </td>

                            <td>
                                {{ Str::limit($listing->title, 40) }}
                            </td>

                            <td>
                                {{ number_format($listing->price, 0, ',', ' ') }}
                                {{ $listing->price_type == 'total' ? 'Ümumi' : ($listing->price_type == 'monthly' ? 'Aylıq' : 'Günlük') }}
                            </td>

                            <td>{{ $listing->city }}</td>

                            <td>{{ $listing->category->category_name ?? '-' }}</td>

                            <td class="text-center">
                                <span class="badge {{ $listing->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $listing->status == 'active' ? 'Aktiv' : 'Deaktiv' }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="btn-group btn-group-sm">

                                    @if($listings->count() > 0)
                                        <a href="{{ route('front.property_listing.detail', $listings->first()->id) }}" class="btn btn-primary">
                                            Bax
                                        </a>
                                    @endif



                                    <a href="{{ route('front.listing.edit', $listing->id) }}"
                                       class="btn btn-warning">
                                        Redaktə
                                    </a>

                                    <a href="{{ route('front.listing.toggleStatus', $listing->id) }}"
                                       class="btn {{ $listing->status == 'active' ? 'btn-secondary' : 'btn-success' }}">
                                        {{ $listing->status == 'active' ? 'Deaktiv et' : 'Aktiv et' }}
                                    </a>

                                    <form action="{{ route('front.listing.destroy', $listing->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Elanı silmək istədiyinizə əminsiniz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger">
                                            Sil
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $listings->links('pagination::bootstrap-5') }}
            </div>

        @endif
    </div>
@endsection
