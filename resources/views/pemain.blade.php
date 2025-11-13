@extends('layout.app')
@section('judulpage', 'Data Pemain')

@section('konten')
<div class="container mt-4">
    <h3 class="text-center mb-4">Daftar Pemain Season 17</h3>

    <div class="konten">
        @if(empty($pemain))
            <p class="text-center">Tidak ada data pemain</p>
        @else
            <table class="table table-bordered table-striped">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Asal</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($pemain as $item)
                        <tr>
                            <td>{{ $item['nama'] }}</td>
                            <td>{{ $item['role'] }}</td>
                            <td>{{ $item['asal'] }}</td>
                            <td>
                                <a href="{{ route('detailteman', ['id' => $item['id']]) }}" 
                                   class="btn btn-danger btn-sm position-relative">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Tombol ke halaman pertandingan -->
        <div class="text-center mt-4">
            <a href="{{ route('listpelatih') }}" 
               class="btn btn-danger btn-md px-4 position-relative" 
               style="z-index: 9999;">
               Lihat Coach
            </a>
        </div>
    </div>
</div>
@endsection
