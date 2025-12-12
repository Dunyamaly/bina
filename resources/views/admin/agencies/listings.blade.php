@extends('admin.layouts.app')

@section('content')
    <h3>{{ $agency->name }} agentliyinin elanları</h3>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Başlıq</th>
            <th>Yaranma tarixi</th>
            <th>Status</th>
            <th>Yaradan</th>
        </tr>
        </thead>
        <tbody>
        @foreach($listings as $listing)
            <tr>
                <td>{{ $listing->id }}</td>
                <td>{{ $listing->title }}</td>
                <td>{{ $listing->created_at->format('d.m.Y H:i') }}</td>
                <td>{{ ucfirst($listing->status) }}</td>
                <td>{{ $listing->user->name ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $listings->links() }}
    </div>

@endsection
