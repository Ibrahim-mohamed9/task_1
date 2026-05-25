<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products over $100 </title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; background: #f5f5f5; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        th { background: #e74c3c; color: white; padding: 12px; text-align: right; }
        td { padding: 12px; border-bottom: 1px solid #ddd; text-align: right; }
        tr:hover { background: #f1f1f1; }
    </style>
</head>
<body>

<h1> Products priced over $100 </h1>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Product Name </th>
            <th>Description</th>
            <th>Price  ($)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->desc }}</td>
            <td>{{ $product->price }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
