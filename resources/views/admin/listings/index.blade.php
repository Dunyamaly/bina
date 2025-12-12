@extends('admin.layouts.app')

@section('content')
    <div class="container my-4">
        <h2>Elanlar Siyahısı</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover mt-3">
            <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Başlıq</th>
                <th>Yaradılma Tarixi</th>
                <th>Status</th>
                <th>Yaradan Şəxs / Agentlik</th>
                <th>Əməliyyatlar</th>
            </tr>
            </thead>
            <tbody>
            @foreach($listings as $listing)
                <tr>
                    <td>{{ $listing->id }}</td>
                    <td>{{ $listing->title }}</td>
                    <td>{{ $listing->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <span class="badge {{ $listing->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($listing->status) }}
                        </span>
                    </td>
                    <td>
                        {{ $listing->agency ? $listing->agency->name : ($listing->user ? $listing->user->name : '-') }}
                    </td>
                    <td class="d-flex gap-1">
                        {{-- Redaktə --}}
                        <a href="{{ route('admin.listings.edit', $listing->id) }}" class="btn btn-sm btn-warning">Redaktə</a>

                        {{-- Status dəyiş --}}
                        <form action="{{ route('admin.listings.toggleStatus', $listing->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $listing->status == 'active' ? 'btn-danger' : 'btn-success' }}">
                                {{ $listing->status == 'active' ? 'Deaktiv' : 'Aktiv Et' }}
                            </button>
                        </form>

                        {{-- Sil --}}
                        <form action="{{ route('admin.listings.destroy', $listing->id) }}" method="POST"
                              onsubmit="return confirm('Bu elanı silmək istədiyinizə əminsiniz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-3">
            {{ $listings->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
