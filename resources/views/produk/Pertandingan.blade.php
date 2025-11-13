@extends('layout.app')

@section('judulpage', 'Pertandingan')

@section('konten')
    <section class="py-5">
        <div class="container">
            <h3 class="text-center mb-4">Daftar Pertandingan Season 17</h3>

            <table class="table table-bordered table-striped">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Team</th>
                        <th>Hasil Pertandingan</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($pertandingan as $item)
                        <tr>
                            <td>{{ $item['tanggal'] }}</td>
                            <td>{{ $item['nama_team'] }}</td>
                            <td>{{ $item['hasil'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-center mt-4">
                <a href="{{ route('listpemain') }}" class="btn btn-danger btn-md px-4 position-relative">Lihat pemain</a>
            </div>
        </div>
    </section>
@endsection
