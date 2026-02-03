<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
</head>
<body>

    <br>
    <h1>Todo List</h1>
    <form action="{{ url("store-todo")}}" method="post">
        @csrf
        <input type="text" name="todo" placeholder="Add a new todo">
        <button type="submit">Add</button>
    </form>

    <ul>
        @foreach ($todos as $todo)
            <li>{{ $todo->todo_name }} <a href="{{ url("edit-todo/".$todo->id)}}">Edit</a> <a href="{{ url("delete-todo/".$todo->id)}}">Delete</a></li>
        @endforeach
    </ul>

    <button><a href="{{ url("note-list")}}">Notes</a></button>

</body>
</html>