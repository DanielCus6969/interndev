@extends('layout.main')
@section('content')

    <form action="{{ url("update-todo/".$todo->id)}}" method="post">
        @csrf
        <input type="text" value="{{ $todo->todo_name }}" name="todo" placeholder="Edit this todo">
        <button type="submit">Edit</button>
    </form>
@endsection