<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes List</title>
</head>
<body>

<form action="{{ url("update-todo/".$todo->id)}}" method="post">
        @csrf
        <input type="text" value="{{ $todo->todo_name }}" name="todo" placeholder="Edit this note">
        <button type="submit">Edit</button>
    </form>
</body>
</html>