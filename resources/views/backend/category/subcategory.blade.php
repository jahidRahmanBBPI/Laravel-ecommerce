@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>Subcategory List</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach ($categories as $category )
                    <div class="col-lg-6 my-3">
                        <div class="card">
                            <div class="card-header">
                            <h3>{{ $category->category_name }}</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Subcategory</th>
                                    <th>Action</th>
                                </tr>
                                @foreach ($category->rel_to_subcategory as $sub_cat)
                                <tr>
                                    <td>{{ $sub_cat->subcategory_name }}</td>
                                    <td><a href="" class="btn btn-danger">Delete</a></td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h1>Add Sub Category</h1>
            </div>
            <div class="card-body">
                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('store.subcategory') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="" class="form-label">Select Category</label>
                    <select name="category_id" id="" class="form-control">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category )
                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Subcategory Name</label>
                    <input name="subcategory_name" type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary" type="submit">Add Subcategory</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
