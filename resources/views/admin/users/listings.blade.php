@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2>{{ $user->name }} — Elanları</h2>

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary my-3">← Geri</a>

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>Başlıq</th>
                <th>Qiymət</th>
                <th>Status</th>
                <th>Tarix</th>
                <th>Əməliyyatlar</th>
            </tr>
            </thead>
            <tbody>
            @foreach($listings as $listing)
                <tr>
                    <td>{{ $listing->id }}</td>
                    <td>{{ $listing->title }}</td>
                    <td>{{ $listing->price }}</td>
                    <td>
                        @if($listing->status == 'active')
                            <span class="badge bg-success">Aktiv</span>
                        @else
                            <span class="badge bg-secondary">Deaktiv</span>
                        @endif
                    </td>
                    <td>{{ $listing->created_at->format('d.m.Y') }}</td>

                    <td>
                        {{-- Redaktə et --}}
                        <a href="{{ route('admin.listings.edit', $listing->id) }}" class="btn btn-sm btn-primary">
                            Redaktə et
                        </a>


                        {{-- Aktiv/Deaktiv et --}}
                        <a href="{{ route('admin.listings.toggleStatus', $listing->id) }}"
                           class="btn btn-sm {{ $listing->status == 'active' ? 'btn-warning' : 'btn-success' }}">
                            {{ $listing->status == 'active' ? 'Deaktiv et' : 'Aktiv et' }}
                        </a>


                        {{-- Sil --}}
                        <form action="{{ route('admin.listings.destroy', $listing->id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Bu elanı silmək istədiyinizə əminsiniz?')">
                                Sil
                            </button>
                        </form>
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $listings->links() }}
    </div>
@endsection
