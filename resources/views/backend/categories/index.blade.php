@extends('layouts.app')
@section("title","Category List")
@section("content")
    <a href="{{ route("categories.create") }}" class="btn btn-primary mb-2">
        Create Category</a>
    <table class="table table-bordered table-hover table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category )
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->description }}</td>
                    <td>
                        <a href="{{ route("categories.show",$category->id) }}"
                            class="btn btn-info btn-sm">detail</a>
                        <a href="{{ route("categories.edit",$category->id) }}"
                            class="btn btn-success btn-sm">edit</a>
                        <form action="{{ route("categories.destroy",$category->id) }}" method="POST">
                            @csrf
                            @method("DELETE")
                            <input type="submit" value="Delete" name="delete"
                            onclick="return confirm('Do you to delete this record?')">
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No Category Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

