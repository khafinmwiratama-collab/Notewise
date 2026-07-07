@extends('notewise.layout')

@section('content')
  <h1>Dashboard</h1>

  <div class="row">
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Mata Kuliah</h5>
          <p class="card-text">{{ $courses->count() }} mata kuliah</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Tugas</h5>
          <p class="card-text">Total: {{ $total }} — Selesai: {{ $done }}</p>
        </div>
      </div>
    </div>
  </div>

  <h3>Upcoming</h3>
  <ul class="list-group">
    @foreach($upcoming as $task)
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <strong>{{ $task->title }}</strong> <br>
          @php $dd = $task->due_date; @endphp
          <small class="text-muted">{{ optional($task->course)->name }} — {{ $dd ? \Carbon\Carbon::parse($dd)->format('Y-m-d') : '' }}</small>
        </div>
        <div>
          <span class="badge bg-{{ $task->status === 'done' ? 'success' : 'warning' }}">{{ $task->status }}</span>
        </div>
      </li>
    @endforeach
  </ul>

@endsection
