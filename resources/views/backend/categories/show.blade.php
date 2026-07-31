@extends("layouts.app")
@section("title","Category Detail")
@section("content")
    <div>{{ $category->name }}</div>
    <div>{{ $category->description }}</div>
    <a href="{{ route("categories.index") }}" class="btn btn-danger">
        Back to list</a>
@endsection

