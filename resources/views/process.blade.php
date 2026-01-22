@extends('layout')

@section('content')
<h3 class="mb-4">Detail Proses Perhitungan COPRAS</h3>

<div class="card mb-4">
    <div class="card-body">
        <h5>Rumus</h5>
        <p>
            <strong>Skor Dasar</strong> = (Biaya × Bobot) + (Kualitas × Bobot) + (Waktu × Bobot) + (Reputasi × Bobot)
        </p>
        <p>
            <strong>Skor Akhir</strong> = Skor Dasar × Faktor Kompleksitas
        </p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>Bobot Kriteria</h5>
        <ul>
            @foreach($weights as $key => $weight)
                <li class="text-capitalize">{{ $key }} = {{ $weight }}</li>
            @endforeach
        </ul>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Perhitungan Tiap Vendor</h5>

        @foreach($results as $vendor)
            <div class="border rounded p-3 mb-3">
                <h6>{{ $vendor['name'] }}</h6>

                <p>
                    Skor Dasar =
                    ({{ $vendor['biaya'] }} × {{ $weights['biaya'] }}) +
                    ({{ $vendor['kualitas'] }} × {{ $weights['kualitas'] }}) +
                    ({{ $vendor['waktu'] }} × {{ $weights['waktu'] }}) +
                    ({{ $vendor['reputasi'] }} × {{ $weights['reputasi'] }})
                </p>

                <p>
                    Skor Dasar = <strong>{{ $vendor['basic_score'] }}</strong>
                </p>

                <p>
                    Skor Akhir = {{ $vendor['basic_score'] }} × {{ $vendor['complexity'] }}
                </p>

                <p>
                    Skor Akhir = <strong>{{ $vendor['final_score'] }}</strong>
                </p>
            </div>
        @endforeach
    </div>
</div>

<a href="{{ route('result') }}" class="btn btn-success mt-3">Kembali ke Ranking</a>
@endsection
