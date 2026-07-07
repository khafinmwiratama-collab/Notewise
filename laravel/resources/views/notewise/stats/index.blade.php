@extends('notewise.layout')

@section('content')
  <h1>Statistik</h1>

  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card p-3">
        <h5>Persentase Selesai</h5>
        <canvas id="pieChart"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3">
        <h5>Tren Penyelesaian (14 hari)</h5>
        <canvas id="lineChart"></canvas>
      </div>
    </div>
  </div>

  <h4>Per Mata Kuliah</h4>
  <ul class="list-group">
    @foreach($byCourse as $c)
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>{{ $c->name }}</div>
        <div>{{ $c->completed_count }} / {{ $c->tasks_count }} selesai</div>
      </li>
    @endforeach
  </ul>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const total = {{ $total }};
    const done = {{ $done }};
    const pieCtx = document.getElementById('pieChart');
    new Chart(pieCtx, { type: 'doughnut', data: { labels: ['Selesai','Belum'], datasets: [{ data: [done, Math.max(0,total-done)], backgroundColor: ['#198754','#ffc107'] }] } });

    const trend = @json(array_column($trend,'count'));
    const labels = @json(array_column($trend,'date'));
    const lineCtx = document.getElementById('lineChart');
    new Chart(lineCtx, { type: 'line', data: { labels: labels, datasets: [{ label: 'Selesai per hari', data: trend, borderColor: '#0d6efd', tension: 0.3 }] } });
  </script>

@endsection
