@extends('notewise.layout')

@section('content')
  <h1>Tambah Tugas</h1>

  <form method="POST" action="{{ route('tasks.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Mata Kuliah</label>
      <select name="course_id" class="form-select">
        @foreach($courses as $c)
          <option value="{{ $c->id }}" {{ request('course') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Due Date</label>
      <input name="due_date" type="date" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Progress (%)</label>
      <input name="progress" type="number" min="0" max="100" class="form-control" value="0">
    </div>
    <button class="btn btn-primary">Simpan</button>
  </form>

@endsection
