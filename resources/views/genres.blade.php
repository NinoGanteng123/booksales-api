<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Genre</title>
</head>
<body>
    <nav>
        <a href="/genres">Genres</a> |
        <a href="/authors">Authors</a> |
        <a href="/books">Books</a>
    </nav>
    <h1>Daftar Genre</h1>
    @foreach ($genres as $item)
        <ul>
            <li><strong>ID:</strong> {{ $item->id }}</li>
            <li><strong>Name:</strong> {{ $item->name }}</li>
            <li><strong>Description:</strong> {{ $item->description }}</li>
        </ul>
    @endforeach
</body>
</html>
