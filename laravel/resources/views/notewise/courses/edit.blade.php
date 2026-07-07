@extends('notewise.layout')

@section('content')
  <h1>Edit Mata Kuliah</h1>

  <form method="POST" action="{{ route('courses.update', $course) }}">
    @csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">Nama Mata Kuliah</label>
      <input name="name" class="form-control" value="{{ $course->name }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Kode (opsional)</label>
      <input name="code" class="form-control" value="{{ $course->code }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Semester</label>
      <input name="semester" class="form-control" value="{{ $course->semester }}">
    </div>
    <div class="mb-3">
      <label class="form-label">SKS</label>
      <input name="sks" type="number" min="0" class="form-control" value="{{ $course->sks ?? 0 }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Jenis (teori/praktikum)</label>
      <input name="jenis" class="form-control" value="{{ $course->jenis }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Syarat (opsional)</label>
      <textarea name="syarat" class="form-control">{{ $course->syarat }}</textarea>
    </div>
    <button class="btn btn-primary">Update</button>
  </form>

@endsection
