@extends('layout.app')
@section('judulpage', 'About')
@section('konten')

<section class="py-5 bg-dark text-light">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Gambar Kiri -->
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="https://i.pinimg.com/736x/35/e1/b2/35e1b217b9c654803f142dfea9c32de6.jpg" class="img-fluid rounded shadow" alt="Tentang Alter Ego">
      </div>

      <!-- Teks Kanan -->
      <div class="col-md-6">
        <h2 class="fw-bold text-danger mb-3">Tentang Kami</h2>
        <h4 class="fw-semibold">Alter Ego Esports</h4>
        <p class="text-secondary">
          Alter Ego Esports adalah organisasi esports profesional yang berfokus pada pengembangan tim dan pemain
          terbaik di berbagai cabang kompetisi. Kami berdedikasi untuk menjadi pelopor dalam dunia esports Indonesia
          dengan semangat kompetitif dan profesionalitas tinggi.
        </p>
        <p class="text-secondary">
          Dengan kerja sama tim yang kuat dan semangat juang tanpa henti, kami berkomitmen untuk terus memberikan
          performa terbaik di setiap pertandingan dan menginspirasi komunitas esports di tanah air.
        </p>
        <a href="{{ route('listpertandingan') }}" class="btn btn-danger btn-lg position-relative" style="z-index: 10;">Lihat Pertandingan</a>

      </div>
    </div>
  </div>
</section>

@endsection
