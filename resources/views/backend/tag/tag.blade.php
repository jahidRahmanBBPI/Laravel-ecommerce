@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>Tag List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Tag Name</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($tags as $index=>$tag)
                    <tr>
                        <th>{{ $index+1 }}</th>
                        <th>{{ $tag->tag_name }}</th>
                        <th>
                            <a href="{{ route('delete.tag', $tag->id) }}" class="btn btn-danger">Delete</a>
                        </th>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Add Tag</h3>
            </div>
            <div class="card-body">
                @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
                @endif
                <form action="{{ route('store.tag') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="" class="form-label">Add Tag</label>
                    <input type="text" name="tag_name" class="form-control">
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary" type="submit">Add Tag</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
