<!DOCTYPE html>
<html>
<head>
    <title>Unos ocene</title>
</head>
<body>

<h2>Unos ocene</h2>

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('ocene.store') }}">
    @csrf

    <label>Predmet:</label><br>
    <input type="text" name="predmet"><br><br>

    <label>Ocena:</label><br>
    <input type="number" name="ocena" min="1" max="5"><br><br>

    <label>Profesor:</label><br>
    <input type="text" name="profesor"><br><br>

    <button type="submit">Sačuvaj</button>
</form>

</body>
</html>
