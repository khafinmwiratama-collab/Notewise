@extends('notewise.layout')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Mata Kuliah</h1>
    <a class="btn btn-primary" href="{{ route('courses.create') }}">Tambah Matkul</a>
  </div>

  <div class="list-group">
    @foreach($courses as $course)
      <a href="{{ route('courses.show', $course) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
        <div>
          <strong>{{ $course->name }}</strong>
          <div><small class="text-muted">{{ $course->code }}</small></div>
        </div>
        <span class="badge bg-secondary">{{ $course->tasks_count ?? 0 }}</span>
      </a>
    @endforeach
  </div>
@endsection
