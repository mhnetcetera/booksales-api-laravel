<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku - Imelda</title>
</head>
<body>
    <h1>Nama - nama Buku:</h1>

    @foreach ($books as $book)
    <ul>
        <li>{{ $book['title'] }}</li>
        <li>{{ $book['description'] }}</li>
        <li>{{ $book['price'] }}</li>
        <li>{{ $book['stock'] }}</li>
    </ul>
    @endforeach
</body>
</html>