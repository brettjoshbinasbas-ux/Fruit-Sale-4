@extends('layouts.app')

@section('title', 'Reports')

@section('content')

    <center>
        <h2>Reports</h2>
        <br>
        <a href="{{route('reports.exportPdf')}}" class="btn btn-success btn-lg">Export PDF</a>
        <a href="{{route('reports.exportCsv')}}" class="btn btn-danger btn-lg">Export CSV</a>
        <br>
        <br>
    </center>

    {{-- CARDS --}}
    <div class="container">
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Citrus</h5>
                        <p class="card-text">{{ $citrusCount }}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Berry</h5>
                        <p class="card-text">{{ $berryCount }}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Available Fruits</h5>
                        <p class="card-text">{{ $availableCount }}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Unavailable Fruits</h5>
                        <p class="card-text">{{ $unavailableCount }}</p>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total Fruit Count</h5>
                        <p class="card-text">{{ $fruitCount }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <br>
    <br>
    <hr>
    <br>

    <center>
        <h3>CITRUS ONLY</h3>
    </center>

    {{-- LIST TABLES --}}
    <div class="container">
        {{-- CITRUS ONLY --}}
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
                @forelse ($citrusList as $fruit)
                    <tr>
                        <th scope="row">{{ $fruit->id }}</th>
                        <td>{{ $fruit->fruit_name }}</td>
                        <td>{{ $fruit->category }}</td>
                        <td>{{ $fruit->price_per_kilogram }}</td>
                        <td>{{ $fruit->stock_quantity }}</td>
                        <td>{{ $fruit->description }}</td>
                        <td>{{ $fruit->availability }}</td>
                        <td>
                            <a href="{{ route('fruits.show', $fruit) }}">View</a>
                            <a href="{{ route('fruits.edit', $fruit) }}">Edit</a>

                            <form action="{{ route('fruits.destroy', $fruit) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <div class="alert alert-secondary alert-dismissible fade show" role="alert">
                        <strong>OOPS!</strong> No CITRUS ONLY Records Yet...
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforelse
            </tbody>
        </table>

        <br>
        <br>
        <hr>

        <center>
            <h3>BERRY ONLY</h3>
        </center>

        {{-- BERRY ONLY --}}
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
                @forelse ($berryList as $fruit)
                    <tr>
                        <th scope="row">{{ $fruit->id }}</th>
                        <td>{{ $fruit->fruit_name }}</td>
                        <td>{{ $fruit->category }}</td>
                        <td>{{ $fruit->price_per_kilogram }}</td>
                        <td>{{ $fruit->stock_quantity }}</td>
                        <td>{{ $fruit->description }}</td>
                        <td>{{ $fruit->availability }}</td>
                        <td>
                            <a href="{{ route('fruits.show', $fruit) }}">View</a>
                            <a href="{{ route('fruits.edit', $fruit) }}">Edit</a>

                            <form action="{{ route('fruits.destroy', $fruit) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <div class="alert alert-secondary alert-dismissible fade show" role="alert">
                        <strong>OOPS!</strong> No BERRY ONLY Records Yet...
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
