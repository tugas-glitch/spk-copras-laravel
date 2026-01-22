@extends('layout')

@section('content')
<h3 class="mb-4">Hasil Perhitungan COPRAS</h3>

<div class="card mb-4">
    <div class="card-body">
        <h5>Bobot Kriteria</h5>
        <ul>
            @foreach($weights as $key => $weight)
                <li class="text-capitalize">{{ $key }}: <strong>{{ $weight }}</strong></li>
            @endforeach
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>Ranking Vendor</h5>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Rank</th>
                    <th>Nama Vendor</th>
                    <th>Skor Dasar</th>
                    <th>Faktor Kompleksitas</th>
                    <th>Skor Akhir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $index => $vendor)
                <tr class="{{ $index == 0 ? 'table-success' : '' }}">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $vendor['name'] }}</td>
                    <td>{{ $vendor['basic_score'] }}</td>
                    <td>{{ $vendor['complexity'] }}</td>
                    <td><strong>{{ $vendor['final_score'] }}</strong></td>
                    <td>
                        @if($index == 0)
                            <span class="badge bg-success">TERBAIK</span>
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('input') }}" class="btn btn-primary mt-3">Hitung Ulang</a>
        <a href="{{ route('process.detail') }}" class="btn btn-warning mt-3">Detail Proses</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Grafik Skor Akhir Vendor</h5>
        <canvas id="scoreChart" height="100"></canvas>
    </div>
</div>

<script>
    const labels = {!! json_encode(array_column($results, 'name')) !!};
    const dataScores = {!! json_encode(array_column($results, 'final_score')) !!};

    const ctx = document.getElementById('scoreChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Skor Akhir',
                data: dataScores,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection
