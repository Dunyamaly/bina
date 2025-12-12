@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h3>Metro Stansiyaları</h3>

        <a href="{{ route('admin.metros.create') }}" class="btn btn-success mb-3">Yeni Metro Əlavə Et</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Ad</th>
                <th>Əməliyyatlar</th>
            </tr>
            </thead>
            <tbody>
            @foreach($metros as $metro)
                <tr>
                    <td>{{ $metro->id }}</td>
                    <td>{{ $metro->name }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.metros.edit', $metro->id) }}" class="btn btn-primary btn-sm">Redaktə</a>

                        <form action="{{ route('admin.metros.destroy', $metro->id) }}" method="POST" onsubmit="return confirm('Silmək istədiyinizə əminsiniz?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Sil</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $metros->links() }}
        </div>
    </div>
@endsection
