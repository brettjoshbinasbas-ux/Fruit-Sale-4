@extends('layouts.app')

@section('title', 'Fruit Show')

@section('content')
    <div class="container">
        <div class="card text-center">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="true" href="#">Details</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <h5 class="card-title"><strong>Fruit Name: </strong>{{$fruit->fruit_name}}</h5>
                <p class="card-text"><strong>Category: </strong>{{$fruit->category}}</p>
                <p class="card-text"><strong>Price Per Kilogram: </strong>{{$fruit->price_per_kilogram}}</p>
                <p class="card-text"><strong>Stock Quantity: </strong>{{$fruit->stock_quantity}}</p>
                <p class="card-text"><strong>Description: </strong>{{$fruit->description}}</p>
                <p class="card-text"><strong>Availability: </strong>{{$fruit->availability}}</p>
                <a href="{{route('fruits.index')}}" class="btn btn-secondary">Return</a>
            </div>
        </div>
    </div>
@endsection
