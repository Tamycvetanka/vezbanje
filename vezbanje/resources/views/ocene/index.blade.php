<!DOCTYPE html>
<html>
<head>
    <title>Lista ocena</title>
</head>
<body>

<h2>Lista ocena</h2>

<a href="{{ route('ocene.create') }}">Dodaj novu ocenu</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Predmet</th>
        <th>Ocena</th>
        <th>Profesor</th>
    </tr>

    @foreach($ocene as $ocena)
        <tr>
            <td>{{ $ocena->predmet }}</td>
            <td>{{ $ocena->ocena }}</td>
            <td>{{ $ocena->profesor }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>

