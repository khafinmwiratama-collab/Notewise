@extends('notewise.layout')

@section('content')
  <h1>Kalender — {{ $date->format('F Y') }}</h1>
  <div class="mb-3">
    <a class="btn btn-sm btn-outline-secondary" href="?month={{ $date->copy()->subMonth()->format('Y-m') }}">&laquo; Bulan Sebelumnya</a>
    <a class="btn btn-sm btn-outline-secondary" href="?month={{ $date->copy()->addMonth()->format('Y-m') }}">Bulan Berikutnya &raquo;</a>
  </div>

  <div class="row">
    @foreach($period as $day)
      <div class="col-1 p-1">
        <div class="card {{ $day->month != $date->month ? 'text-muted bg-white' : '' }}">
          <div class="card-body p-2">
            <div><a href="{{ route('calendar.show', $day->format('Y-m-d')) }}">{{ $day->format('j') }}</a></div>
            @if(isset($tasks[$day->toDateString()]))
              <div class="small mt-1">{{ $tasks[$day->toDateString()]->count() }} tugas</div>
            @endif
          </div>
        </div>
      </div>
    @endforeach
  </div>

@endsection
