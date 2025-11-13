@extends('layout.app')
@section('judulpage', 'Prestasi')

@section('konten')
<div class="container mt-5">
    <h3 class="text-center mb-4 text-light">Prestasi Alter Ego Esports</h3>

    <div class="row justify-content-center">
        @foreach ($prestasi as $item)
        <div class="col-10 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card shadow-lg border-0 bg-dark text-white h-100">
                <div class="ratio ratio-4x3">
                    <img src="{{ asset('image/' . $item['gambar']) }}" 
                         class="card-img-top img-fluid" 
                         alt="{{ $item['turnamen'] }}"
                         style="object-fit: cover;">
                </div>

                <div class="card-body">
                    <h5 class="card-title text-danger fw-bold fs-6">{{ $item['turnamen'] }}</h5>
                    <p class="card-text mb-1 fs-7"><strong>Tahun:</strong> {{ $item['tahun'] }}</p>
                    <p class="card-text mb-1 fs-7"><strong>Posisi:</strong> {{ $item['posisi'] }}</p>
                    <p class="card-text fs-7" style="max-height: 4.5em; overflow: hidden; text-overflow: ellipsis;">
                        {{ $item['deskripsi'] }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-3 mb-4">
        <a href="./about" class="btn btn-danger px-4 position-relative">Kembali ke About</a>
    </div>
</div>
@endsection
