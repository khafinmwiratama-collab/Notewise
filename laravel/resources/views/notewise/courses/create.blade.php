@extends('notewise.layout')

@section('content')
  <h1>Tambah Mata Kuliah</h1>

  <form method="POST" action="{{ route('courses.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Nama Mata Kuliah</label>
      <input name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Kode (opsional)</label>
      <input name="code" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Semester</label>
      <input name="semester" class="form-control" placeholder="Ganjil 2026">
    </div>
    <div class="mb-3">
      <label class="form-label">SKS</label>
      <input name="sks" type="number" min="0" class="form-control" value="0">
    </div>
    <div class="mb-3">
      <label class="form-label">Jenis (teori/praktikum)</label>
      <input name="jenis" class="form-control" placeholder="Teori">
    </div>
    <div class="mb-3">
      <label class="form-label">Syarat (opsional)</label>
      <textarea name="syarat" class="form-control"></textarea>
    </div>
    <button class="btn btn-primary">Simpan</button>
  </form>

@endsection
