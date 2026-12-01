<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Author</title>
</head>
<body>
    <nav>
        <a href="/genres">Genres</a> |
        <a href="/authors">Authors</a> |
        <a href="/books">Books</a>
    </nav>
    <h1>Daftar Author</h1>
    @foreach ($authors as $item)
        <ul>
            <li><strong>ID:</strong> {{ $item->id }}</li>
            <li><strong>Name:</strong> {{ $item->name }}</li>
            <li><strong>Photo:</strong> {{ $item->photo }}</li>
            <li><strong>Bio:</strong> {{ $item->bio }}</li>
        </ul>
    @endforeach
</body>
</html>
