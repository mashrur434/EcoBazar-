<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>

    <style>

        body{
            font-family: Arial;
            background:#f5f5f5;
        }

        .container{
            width:80%;
            margin:auto;
            margin-top:40px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th,td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        th{
            background:#333;
            color:white;
        }

        img{
            width:80px;
        }

        .btn{
            padding:6px 12px;
            border:none;
            color:white;
            cursor:pointer;
        }

        .update{
            background:green;
        }

        .remove{
            background:red;
        }

        .total{
            margin-top:20px;
            font-size:20px;
            text-align:right;
        }

    </style>

</head>
<body>

<div class="container">

<h2>Your Cart</h2>

@if(session('cart'))

@php $grandTotal = 0; @endphp

<table>

<tr>
<th>Image</th>
<th>Name</th>
<th>Type</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Update</th>
<th>Remove</th>
</tr>

@foreach(session('cart') as $id => $item)

@php
    $Price = $item['Price'] ?? 0;
    $quantity = $item['quantity'] ?? 1;
    $total = $Price * $quantity;
    $grandTotal += $total;
@endphp

<tr>

<td>
<img src="{{ asset('storage/'.$item['image']) }}">
</td>

<td>
{{ $item['name'] }}
</td>

<td>
{{ $item['type'] }}
</td>

<td>
{{ $item['Price'] }}
</td>

<td>
{{ $item['quantity'] }}
</td>

<td>

<form action="{{ route('cart.update', $id) }}" method="POST">
    @csrf
    <input type="number" name="quantity" value="{{ $quantity }}" min="1" style="width:60px">
    <button class="btn update" type="submit">Update</button>
</form>

<!-- Remove Item -->
    <td>
        <form action="{{ route('cart.remove', $id) }}" method="POST">
            @csrf
            <button type="submit" class="btn remove">Remove</button>
        </form>
    </td>

</td>

<td>
{{ $total }}
</td>

<td>

</td>

<td>

<form action="{{ route('cart.remove', $id) }}" method="POST">

@csrf

<button class="btn remove">Remove</button>

</form>

</td>

</tr>

@endforeach

</table>

<div class="total">

Grand Total : {{ $grandTotal }}

</div>

@else

<h3>Cart is Empty</h3>

@endif
<form action="{{ route('cart.clear') }}" method="POST">

@csrf

<button type="submit">Clear Cart</button>

</form>

</div>

</body>
</html>