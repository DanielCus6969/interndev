<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Note list</title>
</head>
<body>
<h1>Notes</h1>

<form action="{{ url("store-note")}}" method="post">
    @csrf
    <input type="text" name="note" placeholder="Add a new note">
    <button type="submit">Add</button>
</form>

<ul>
    @foreach ($notes as $note)
        <li>{{ $note->note_name }} - {{ $note->created_at }} <a href="{{ url("edit-note/".$note->id)}}">Edit</a> <a href="{{ url("delete-note/".$note->id)}}">Delete</a></li>
    @endforeach
</ul>

<button><a href="{{ url("todo-list")}}">Todo</a></button>

</body>
</html>