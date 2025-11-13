@extends('layout.app')

@section('judulpage', 'Detail Pemain')

@section('konten')
<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="row g-0 align-items-center">
            <!-- FOTO PEMAIN -->
            <div class="col-md-4 text-center py-4">
                <img src="{{ asset('image/' . strtolower($pemain['nama']) . '.jpg') }}" 
                     alt="{{ $pemain['nama'] }}" 
                     class="img-fluid rounded-circle border-3 border-primary"
                     style="width: 220px; height: 220px; object-fit: cover;">
            </div>

            <!-- DETAIL PEMAIN -->
            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title fw-bold">{{ $pemain['nama'] }}</h3>
                    <p class="card-text mb-2"><strong>Role:</strong> {{ $pemain['role'] }}</p>
                    <p class="card-text mb-2"><strong>Asal:</strong> {{ $pemain['asal'] }}</p>
                    <p class="card-text mb-3"><strong>Prestasi:</strong> {{ $pemain['prestasi'] }}</p>

                    <a href="{{ route('listpemain') }}" class="btn btn-danger">
                        ← Kembali ke Daftar Pemain
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
