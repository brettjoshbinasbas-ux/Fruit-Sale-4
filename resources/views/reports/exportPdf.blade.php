<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Fruits Report</title>
</head>
<body>
    <h1>FRUITS REPORT</h1>
    <h3><strong>Fruit Count: </strong>{{$fruitCount}}</h3>
    <hr>
    @forelse ($fruitList as $fruit)
        <p><strong>Fruit Name: </strong>{{$fruit->fruit_name}}</p>
        <p><strong>Category: </strong>{{$fruit->category}}</p>
        <p><strong>PRice Per Kilogram: </strong>{{$fruit->price_per_kilogram}}</p>
        <p><strong>Stock Quantity: </strong>{{$fruit->stock_quantity}}</p>
        <p><strong>Description: </strong>{{$fruit->description}}</p>
        <p><strong>Availability: </strong>{{$fruit->availability}}</p>
        <br>
        <hr>
    @empty
        
    @endforelse
</body>
</html>