<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
    <style>
        table { border-collapse: collapse; width: 50%; margin-bottom: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        button { margin: 10px 0; padding: 5px 10px; }
    </style>
</head>
<body>
    <h1>Utilisateur</h1>
    <button onclick="document.getElementById('tables').style.display='block'">
        Voir les tableaux
    </button>

    <div id="tables" style="display:none;">
        <h2>Étudiants</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
            </tr>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
            </tr>
            @endforeach
        </table>

        <h2>Profs</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
            </tr>
            @foreach($profs as $prof)
            <tr>
                <td>{{ $prof->id }}</td>
                <td>{{ $prof->name }}</td>
                <td>{{ $prof->email }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>
