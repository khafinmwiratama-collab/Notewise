@extends('notewise.layout')

@section('content')
  <h1>Tugas pada {{ $d->format('Y-m-d') }}</h1>
  <a class="btn btn-sm btn-outline-secondary mb-2" href="{{ route('calendar') }}">Kembali ke Kalender</a>
  <ul class="list-group">
    @foreach($tasks as $task)
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <strong>{{ $task->title }}</strong>
          <div><small class="text-muted">{{ $task->course?->name }}</small></div>
        </div>
        <div>
          <a class="btn btn-sm btn-outline-secondary" href="{{ route('tasks.edit', $task) }}">Edit</a>
        </div>
      </li>
    @endforeach
  </ul>
@endsection
