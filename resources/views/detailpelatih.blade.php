@extends('layout.app')

@section('judulpage', 'Detail Pelatih')

@section('konten')
<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="row g-0 align-items-center">
            <!-- FOTO PEMAIN -->
            <div class="col-md-4 text-center py-4">
                <img src="{{ asset('image/' . strtolower($pelatih['nama']) . '.jpg') }}" 
                     alt="{{ $pelatih['nama'] }}" 
                     class="img-fluid rounded-circle border-3 border-primary"
                     style="width: 220px; height: 220px; object-fit: cover;">
            </div>

            <!-- DETAIL PEMAIN -->
            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title fw-bold">{{ $pelatih['nama'] }}</h3>
                    <p class="card-text mb-2"><strong>Role:</strong> {{ $pelatih['posisi'] }}</p>
                    <p class="card-text mb-2"><strong>Asal:</strong> {{ $pelatih['asal'] }}</p>
                    <p class="card-text mb-3"><strong>Prestasi:</strong> {{ $pelatih['prestasi'] }}</p>

                    <a href="{{ route('listpelatih') }}" class="btn btn-danger">
                        ← Kembali ke Daftar pelatih
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
