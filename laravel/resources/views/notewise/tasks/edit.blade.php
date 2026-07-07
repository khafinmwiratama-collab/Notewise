@extends('notewise.layout')

@section('content')
  <h1>Edit Tugas</h1>

  <form method="POST" action="{{ route('tasks.update', $task) }}">
    @csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">Diberikan pada</label>
      <input class="form-control" value="{{ $task->created_at ? $task->created_at->format('d/m/Y H:i') : '-' }}" readonly>
    </div>
    <div class="mb-3">
      <label class="form-label">Mata Kuliah</label>
      <select name="course_id" class="form-select">
        @foreach($courses as $c)
          <option value="{{ $c->id }}" {{ $task->course_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input name="title" class="form-control" value="{{ $task->title }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="description" class="form-control">{{ $task->description }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Due Date</label>
      @php $dd = $task->due_date; @endphp
      <input name="due_date" type="date" class="form-control" value="{{ $dd ? \Carbon\Carbon::parse($dd)->format('Y-m-d') : '' }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Progress (%)</label>
      <input name="progress" type="number" min="0" max="100" class="form-control" value="{{ $task->progress }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="pending" {{ $task->status=='pending' ? 'selected':'' }}>Pending</option>
        <option value="in_progress" {{ $task->status=='in_progress' ? 'selected':'' }}>In Progress</option>
        <option value="done" {{ $task->status=='done' ? 'selected':'' }}>Done</option>
      </select>
    </div>
    <button class="btn btn-primary">Update</button>
  </form>

@endsection
