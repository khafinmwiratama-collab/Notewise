<h3>Pengingat Tugas: {{ $task->title }}</h3>
<p>Halo,</p>
<p>Ini pengingat untuk tugas <strong>{{ $task->title }}</strong> pada mata kuliah <strong>{{ $task->course?->name }}</strong>.</p>
@php $dd = $task->due_date; @endphp
@if($dd)
<p>Deadline: {{ \Carbon\Carbon::parse($dd)->format('Y-m-d') }}</p>
@endif
<p>Deskripsi: {{ $task->description }}</p>
<p>Salam,<br>Notewise</p>
