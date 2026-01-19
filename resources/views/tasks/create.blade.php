
@extends('layouts.app')


@section('head')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endsection


@section('content')
<h2>Add Task</h2>

<form method="POST" action="{{ route('tasks.store') }}">
    @csrf

    <label>ID</label>
    <input type="number" name="id" required>

    <label>Title</label>
    <input type="text" name="title" required>

    <label>Is Completed</label>
    <input type="number" name="iscompleted" required>


    <button type="submit" class="btn">Save</button>
    <a href="{{ route('tasks.index') }}" class="btn back">Back</a>
</form>

@endsection
