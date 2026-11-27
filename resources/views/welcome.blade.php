@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <h1>Tasks for Today</h1>
    <p>{{ now()->format('l, F j, Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td class="{{ $task->status }}">{{ ucfirst($task->status) }}</td>
                    <td>{{ \Carbon\Carbon::parse($task->task_date)->format('F j, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No tasks for today.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection