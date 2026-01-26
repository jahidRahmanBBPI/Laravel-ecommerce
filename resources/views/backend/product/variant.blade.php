@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>Color List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Color Name</th>
                        <th>Color</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($colors as $index=>$color)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $color->color_name }}</td>
                        <td>
                            <i class="d-block" style="width: 30px; height: 30px; background-color:{{ $color->color_code }};"></i>
                        </td>
                        <td>
                            <a href="" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3>Size List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Size</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($sizes as $index=>$size)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $size->size_name }}</td>
                        <td>
                            <a href="" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Add Color</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('add.color') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="" class="form-label">Color Name</label>
                    <input type="text" name="color_name" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Color Code</label>
                    <input type="text" name="color_code" class="form-control">
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary">Add Color</button>
                </div>
                </form>
            </div>
        </div>
        <form action="{{ route('store.size') }}" method="post">
        @csrf
        <div class="card mt-3">
            <div class="card-header">
                <div class="h3">Add Size</div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="" class="form-label">Add Size</label>
                    <input type="text" name="size_name" class="form-control">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Add Size</button>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>



@endsection
