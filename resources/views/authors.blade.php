<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku - Imelda</title>
</head>
<body>
    <h1>Nama - nama authors:</h1>

    
    @foreach ($authors as $author)
    <ul>
        <li>{{ $author['name'] }}</li>
        <li>{{ $author['photo'] }}</li>
        <li>{{ $author['bio'] }}</li>
    </ul>
    @endforeach
</body>
</html>