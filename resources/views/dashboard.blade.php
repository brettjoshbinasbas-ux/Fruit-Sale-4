@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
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
@endsection
