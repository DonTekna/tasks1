@extends('layouts.app')

@section('content')

<a href="{{ route('tasks.create') }}" class="btn">Add Task</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Is Completed</th>

        </tr>
    </thead>

    <tbody>
        @foreach($tasks as $t)
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->title }}</td>
            <td>{{ $t->iscompleted }}</td>

            <td>
                <a href="{{ route('tasks.edit',$t->id) }}" class="btn edit">Edit</a>

                <form action="{{ route('tasks.destroy',$t->id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn delete"
                        onclick="return confirm('Delete this?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
