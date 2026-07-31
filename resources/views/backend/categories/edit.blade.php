@extends("layouts.app")
@section("title","Create Category")
@section("content")
    <div class="card">
        <div class="card-header">
            <h3>Update Category</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('categories.update',$category->id) }}" method="POST">
                @csrf
                @method("PUT")
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" value="{{ old('name',$category->name) }}" id="name" name="name">
                    @error("name")
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description">{{ old("description",$category->description) }}</textarea>
                    @error("description")
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection

