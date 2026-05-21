@extends('layouts.app')

@section('title', 'Fruit Index')

@section('content')
    <div class="container">

        <center>
            <a href="{{route('fruits.create')}}" class="btn btn-primary">Add Fruits</a>
        </center>

        <br>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Fruit Name</th>
                    <th scope="col">Category</th>
                    <th scope="col">Price Per Kilogram</th>
                    <th scope="col">Stock Quantity</th>
                    <th scope="col">Description</th>
                    <th scope="col">Availability</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($fruits as $fruit)
                    <tr>
                        <th scope="row">{{ $fruit->id }}</th>
                        <td>{{ $fruit->fruit_name }}</td>
                        <td>{{ $fruit->category }}</td>
                        <td>{{ $fruit->price_per_kilogram }}</td>
                        <td>{{ $fruit->stock_quantity }}</td>
                        <td>{{ $fruit->description }}</td>
                        <td>{{ $fruit->availability }}</td>
                        <td>
                            <a href="{{route('fruits.show',$fruit)}}">View</a>
                            <a href="{{route('fruits.edit',$fruit)}}">Edit</a>

                            <form action="{{route('fruits.destroy',$fruit)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <div class="alert alert-secondary alert-dismissible fade show" role="alert">
                        <strong>OOPS!</strong> No Fruit Records Yet...
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
