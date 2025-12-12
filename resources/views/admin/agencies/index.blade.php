@extends('admin.layouts.app')

@section('content')
    <h3>Agentliklər</h3>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Ad</th>
            <th>Email</th>
            <th>Telefon</th>
            <th>Elan</th>
            <th>Status</th>
            <th>Əməliyyatlar</th>
        </tr>
        </thead>
        <tbody>
        @foreach($agencies as $agency)
            <tr>
                <td>{{ $agency->id }}</td>
                <td>{{ $agency->name }}</td>
                <td style="max-width: 130px;  white-space: nowrap;  overflow: hidden;  text-overflow: ellipsis;">{{ $agency->email }}</td>
                <td>{{ $agency->phone }}</td>
                <td>
                    <a href="{{ route('admin.agencies.listings', $agency->id) }}" class="btn btn-sm btn-info">
                        {{ $agency->listings_count ?? $agency->listings->count() }}
                    </a>
                </td>
                <td>
                    @if($agency->is_active)
                        <span class="badge bg-success">Aktiv</span>
                    @else
                        <span class="badge bg-danger">Deaktiv</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.agencies.edit', $agency->id) }}" class="btn btn-primary btn-sm">Redaktə</a>

                    <form action="{{ route('admin.agencies.destroy', $agency->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Sil</button>
                    </form>

                    <form action="{{ route('admin.agencies.toggle', $agency->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button class="btn btn-warning btn-sm">
                            {{ $agency->is_active ? 'Deaktiv' : 'Aktiv Et' }}
                        </button>
                    </form>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $agencies->links() }}

@endsection
