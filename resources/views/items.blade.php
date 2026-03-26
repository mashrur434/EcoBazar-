<!DOCTYPE html>
<html>
<head>
    <title>Items</title>
</head>
<body>

<h2>Items List</h2>

@foreach($items as $item)

<div style="border:1px solid #ccc; margin-bottom:15px; padding:10px;">

Name: {{ $item->name }} <br>

Price: {{ $item->Price }} <br>

Description: {{ $item->detail->description ?? 'No detail' }} <br>

Weight: {{ $item->detail->weight ?? 'No weight' }} <br>

</div>

@endforeach

</body>
</html>