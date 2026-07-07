@extends('notewise.layout')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Semua Tugas</h1>
    <a class="btn btn-primary" href="{{ route('tasks.create') }}">Tambah Tugas</a>
  </div>

  <form class="row g-2 mb-3">
    <div class="col-auto">
      <select name="course" class="form-select">
        <option value="">Semua Matkul</option>
        @foreach($courses as $c)
          <option value="{{ $c->id }}" {{ request('course') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-auto">
      <select name="status" class="form-select">
        <option value="">Semua Status</option>
        <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
        <option value="in_progress" {{ request('status')=='in_progress' ? 'selected' : '' }}>In Progress</option>
        <option value="done" {{ request('status')=='done' ? 'selected' : '' }}>Done</option>
      </select>
    </div>
    <div class="col-auto">
      <button class="btn btn-secondary">Filter</button>
    </div>
  </form>

  <div class="list-group">
    @foreach($tasks as $task)
      @php $dd = $task->due_date; @endphp
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <a href="{{ route('tasks.edit', $task) }}" class="text-decoration-none text-dark flex-grow-1">
          <div>
            <strong>{{ $task->title }}</strong>
            <div><small class="text-muted">{{ $task->course?->name }} — {{ $dd ? \Carbon\Carbon::parse($dd)->format('Y-m-d') : '' }}</small></div>
          </div>
        </a>
        <div class="ms-3 d-flex align-items-center">
          <span class="badge me-2 bg-{{ $task->status === 'done' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'secondary') }}">{{ ucfirst(str_replace('_',' ', $task->status)) }}</span>
          <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-3">{{ $tasks->links() }}</div>

@endsection
