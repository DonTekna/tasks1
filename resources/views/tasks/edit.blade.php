@extends('layouts.app')

@section('content')

<h2>Edit Task</h2>

<form method="POST" action="{{ route('tasks.update',$task->id) }}">
    @csrf
    @method('PUT')


    <label>ID</label>
    <input type="number" name="id" value="{{ $task->id }}" required>

    <label>Title</label>
    <input type="text" name="title" value="{{ $task->title }}" required>

    <label>Is Completed</label>
    <input type="number" name="iscompleted" value="{{ $task->iscompleted }}" required>

    <button type="submit" class="btn">Update</button>
    <a href="{{ route('tasks.index') }}" class="btn back">Back</a>
</form>

@endsection
