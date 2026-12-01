<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
</head>
<body>
    <nav>
        <a href="/genres">Genres</a> |
        <a href="/authors">Authors</a> |
        <a href="/books">Books</a>
    </nav>
    <h1>Daftar Buku</h1>
    @foreach ($books as $item)
        <ul>
            <li><strong>ID:</strong> {{ $item->id }}</li>
            <li><strong>Title:</strong> {{ $item->title }}</li>
            <li><strong>Description:</strong> {{ $item->description }}</li>
            <li><strong>Price:</strong> Rp {{ number_format($item->price, 0, ',', '.') }}</li>
            <li><strong>Stock:</strong> {{ $item->stock }}</li>
            <li><strong>Cover Photo:</strong> {{ $item->cover_photo }}</li>
            <li><strong>Genre:</strong> {{ $item->genre->name ?? '-' }}</li>
            <li><strong>Author:</strong> {{ $item->author->name ?? '-' }}</li>
        </ul>
    @endforeach
</body>
</html>
