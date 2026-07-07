@extends('notewise.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $course->name }}</h1>
    <div>
      <a class="btn btn-sm btn-outline-primary me-2" href="{{ route('courses.edit', $course) }}">Edit</a>
      <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-danger">Hapus</button>
      </form>
    </div>
  </div>
  <div class="mb-4">
    <div class="row">
      <div class="col-md-8">
        <h4>Daftar Tugas</h4>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <p class="mb-1"><strong>Semester:</strong> {{ $course->semester ?? '-' }}</p>
            <p class="mb-1"><strong>SKS:</strong> {{ $course->sks ?? 0 }}</p>
            <p class="mb-1"><strong>Jenis:</strong> {{ $course->jenis ?? '-' }}</p>
            <p class="mb-0"><strong>Syarat:</strong> {{ $course->syarat ? nl2br(e($course->syarat)) : '-' }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <a class="btn btn-sm btn-success mb-2" href="{{ route('tasks.create') }}?course={{ $course->id }}">Tambah Tugas</a>
  <ul class="list-group">
    @foreach($course->tasks as $task)
      @php $dd = $task->due_date; $given = $task->created_at; @endphp
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <strong><a href="{{ route('tasks.edit', $task) }}" class="text-decoration-none text-dark">{{ $task->title }}</a></strong>
          <div class="small text-muted">
            <div>Diberikan: {{ $given ? $given->format('Y-m-d') : '-' }} | Sampai: {{ $dd ? \Carbon\Carbon::parse($dd)->format('Y-m-d') : '-' }}</div>
            <div>Status: <span class="badge bg-{{ $task->status === 'done' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'secondary') }}">{{ ucfirst(str_replace('_',' ', $task->status)) }}</span></div>
          </div>
        </div>
        <div>
          
          <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </div>
      </li>
    @endforeach
  </ul>

@endsection
