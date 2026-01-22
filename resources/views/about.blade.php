@extends('layout')

@section('content')
<h3 class="mb-4">Metode COPRAS (Complex Proportional Assessment)</h3>

<div class="card mb-4">
    <div class="card-body">
        <h5>Pengertian</h5>
        <p>
            COPRAS (Complex Proportional Assessment) adalah metode pengambilan keputusan multikriteria
            yang digunakan untuk menentukan alternatif terbaik berdasarkan beberapa kriteria
            yang memiliki bobot berbeda.
        </p>
        <p>
            Metode ini mempertimbangkan proporsi kepentingan tiap kriteria serta faktor kompleksitas
            antar kriteria yang saling mempengaruhi, sehingga cocok digunakan dalam sistem
            pendukung keputusan (SPK).
        </p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>Tujuan Penggunaan COPRAS</h5>
        <ul>
            <li>Membantu pengambilan keputusan secara objektif</li>
            <li>Menghasilkan peringkat alternatif</li>
            <li>Mengurangi subjektivitas</li>
            <li>Menyederhanakan proses pemilihan</li>
            <li>Meningkatkan akurasi keputusan</li>
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>Langkah-langkah Metode COPRAS</h5>
        <ol>
            <li>Menentukan kriteria</li>
            <li>Menentukan bobot kriteria</li>
            <li>Menentukan alternatif</li>
            <li>Memberikan nilai pada setiap alternatif</li>
            <li>Menghitung skor dasar</li>
            <li>Mengalikan dengan faktor kompleksitas</li>
            <li>Mengurutkan hasil (ranking)</li>
            <li>Menentukan alternatif terbaik</li>
        </ol>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>Rumus</h5>

        <p><strong>Skor Dasar:</strong></p>
        <p>
            Skor = (Biaya × Bobot) + (Kualitas × Bobot) + (Waktu × Bobot) + (Reputasi × Bobot)
        </p>

        <p><strong>Skor Akhir:</strong></p>
        <p>
            Skor Akhir = Skor Dasar × Faktor Kompleksitas
        </p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>Kelebihan Metode COPRAS</h5>
        <ul>
            <li>Mudah dipahami dan diterapkan</li>
            <li>Menghasilkan peringkat yang jelas</li>
            <li>Cocok untuk SPK</li>
            <li>Transparan</li>
            <li>Dapat dikembangkan</li>
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>Kekurangan Metode COPRAS</h5>
        <ul>
            <li>Hasil sangat tergantung pada bobot</li>
            <li>Masih mengandung subjektivitas</li>
            <li>Perlu validasi ahli</li>
        </ul>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5>Penerapan pada Aplikasi Ini</h5>
        <p>
            Aplikasi ini menggunakan metode COPRAS untuk menentukan vendor terbaik
            berdasarkan beberapa kriteria seperti biaya, kualitas, waktu, dan reputasi.
        </p>
        <p>
            Sistem ini mendukung input manual maupun dari file Excel, sehingga memudahkan
            pengguna dalam melakukan analisis dan pengambilan keputusan.
        </p>
    </div>
</div>

<a href="{{ route('input') }}" class="btn btn-primary">Kembali ke Aplikasi</a>
@endsection
