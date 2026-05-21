@extends('layouts.app')

@section('title', 'Fruit Create')

@section('content')
    <div class="container">
        <form action="{{route('fruits.store')}}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Fruit Name</label>
                <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                    name="fruit_name">
            </div>

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Category</label>
                <select class="form-select" aria-label="Default select example" name="category">
                    <option selected>Open this select menu</option>
                    @foreach ($categories as $key => $value)
                        <option value="{{$key}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Price Per Kilogram</label>
                <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="price_per_kilogram">
            </div>

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Stock Quantity</label>
                <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="stock_quantity">
            </div>

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Description</label>
                <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="description">
            </div>

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Availability</label>
                <select class="form-select" aria-label="Default select example" name="availability">
                    <option selected>Open this select menu</option>
                    @foreach ($availabilities as $key => $value)
                        <option value="{{$key}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('fruits.index') }}" class="btn btn-outline-secondary">Return</a>
        </form>
    </div>
@endsection
