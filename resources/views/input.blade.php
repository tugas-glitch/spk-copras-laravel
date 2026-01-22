@extends('layout')

@section('content')
<h3 class="mb-4">Input Data Vendor & Bobot</h3>

{{-- Notifikasi sukses --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Reset Excel --}}
@if(session()->has('excel_vendors'))
    <a href="{{ route('reset.excel') }}" class="btn btn-danger mb-3">
        ❌ Reset Data Excel
    </a>
@endif

{{-- Tombol hitung langsung dari Excel --}}
@if(session()->has('excel_vendors'))
    <form action="{{ route('process') }}" method="POST" class="mb-4">
        @csrf

        @foreach(session('excel_vendors') as $i => $vendor)
            <input type="hidden" name="vendors[{{ $i }}][name]" value="{{ $vendor['name'] }}">
            <input type="hidden" name="vendors[{{ $i }}][biaya]" value="{{ $vendor['biaya'] }}">
            <input type="hidden" name="vendors[{{ $i }}][kualitas]" value="{{ $vendor['kualitas'] }}">
            <input type="hidden" name="vendors[{{ $i }}][waktu]" value="{{ $vendor['waktu'] }}">
            <input type="hidden" name="vendors[{{ $i }}][reputasi]" value="{{ $vendor['reputasi'] }}">
            <input type="hidden" name="vendors[{{ $i }}][complexity]" value="{{ $vendor['complexity'] }}">
        @endforeach

        @foreach($weights as $key => $weight)
            <input type="hidden" name="weights[{{ $key }}]" value="{{ $weight }}">
        @endforeach

        <button type="submit" class="btn btn-warning mb-3">
            ⚡ Hitung Langsung dari Excel
        </button>
    </form>
@endif

{{-- Form Upload Excel --}}
<div class="card mb-4">
    <div class="card-body">
        <h5>Import Data Vendor dari Excel</h5>
        <form action="{{ route('import.excel') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row align-items-center">
                <div class="col-md-8">
                    <input type="file" name="excel_file" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Upload Excel</button>
                </div>
            </div>
        </form>
        <small class="text-muted">
            Format: kode | nama_vendor | biaya | kualitas | waktu | reputasi | kompleksitas
        </small>
    </div>
</div>

{{-- Form Manual --}}
<form action="{{ route('process') }}" method="POST">
    @csrf

    <h5>Bobot Kriteria</h5>
    <div class="row mb-4">
        @foreach($weights as $key => $weight)
        <div class="col-md-3">
            <label class="form-label text-capitalize">{{ $key }}</label>
            <input type="number" step="0.01" name="weights[{{ $key }}]" value="{{ $weight }}" class="form-control" required>
        </div>
        @endforeach
    </div>

    <h5>Data Vendor</h5>

    <div id="vendor-wrapper">
        @foreach($vendors as $index => $vendor)
        <div class="card mb-3 vendor-item">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h6>Vendor</h6>
                    <button type="button" class="btn btn-danger btn-sm remove-vendor">Hapus</button>
                </div>

                <div class="row mt-2">
                    <div class="col-md-2">
                        <label>Nama</label>
                        <input type="text" name="vendors[{{ $index }}][name]" value="{{ $vendor['name'] }}" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Biaya</label>
                        <input type="number" name="vendors[{{ $index }}][biaya]" value="{{ $vendor['biaya'] }}" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Kualitas</label>
                        <input type="number" name="vendors[{{ $index }}][kualitas]" value="{{ $vendor['kualitas'] }}" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Waktu</label>
                        <input type="number" name="vendors[{{ $index }}][waktu]" value="{{ $vendor['waktu'] }}" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Reputasi</label>
                        <input type="number" name="vendors[{{ $index }}][reputasi]" value="{{ $vendor['reputasi'] }}" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Kompleksitas</label>
                        <input type="number" step="0.01" name="vendors[{{ $index }}][complexity]" value="{{ $vendor['complexity'] }}" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-secondary mb-3" id="addVendor">+ Tambah Vendor</button>
    <br>

    <button type="submit" class="btn btn-success">Proses COPRAS</button>
</form>

<script>
let vendorIndex = {{ count($vendors) }};

document.getElementById('addVendor').addEventListener('click', function () {
    const wrapper = document.getElementById('vendor-wrapper');

    const html = `
    <div class="card mb-3 vendor-item">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h6>Vendor</h6>
                <button type="button" class="btn btn-danger btn-sm remove-vendor">Hapus</button>
            </div>

            <div class="row mt-2">
                <div class="col-md-2">
                    <label>Nama</label>
                    <input type="text" name="vendors[${vendorIndex}][name]" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Biaya</label>
                    <input type="number" name="vendors[${vendorIndex}][biaya]" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Kualitas</label>
                    <input type="number" name="vendors[${vendorIndex}][kualitas]" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Waktu</label>
                    <input type="number" name="vendors[${vendorIndex}][waktu]" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Reputasi</label>
                    <input type="number" name="vendors[${vendorIndex}][reputasi]" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Kompleksitas</label>
                    <input type="number" step="0.01" name="vendors[${vendorIndex}][complexity]" class="form-control" required>
                </div>
            </div>
        </div>
    </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
    vendorIndex++;
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-vendor')) {
        e.target.closest('.vendor-item').remove();
    }
});
</script>
@endsection
