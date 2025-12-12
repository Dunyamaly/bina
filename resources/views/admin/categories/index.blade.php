@extends('admin.layouts.app')

@section('content')

    <div class="container">
        <h1>Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">Add Category</a>

        ```
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Types</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($categories->groupBy('category_name') as $name => $group)
                <tr>
                    <td>{{ $group->first()->id }}</td>
                    <td>{{ $name }}</td>
                    <td>{{ $group->pluck('type')->join(', ') }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $group->first()->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $group->first()->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        ```

    </div>
@endsection
