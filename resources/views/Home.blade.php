@extends('layout.app')
@section('judulpage','Welcome Page')

@section('konten')
<div class="container py-5 position-relative z-1">
  <img src="/image/dc1f22d35fdbad2018de019e7e65c94d-removebg-preview.png" 
       alt="Alter Ego Logo" 
       class="img-fluid mb-4" 
       style="max-width: 200px;">
  <h1 class="fw-bold text-uppercase">ALTER EGO</h1>
  <h4 class="fw-semibold text-danger mb-3">ESPORTS</h4>
  <h4 class="fw-bold text-uppercase mb-3">#Halo AlterChamps</h4>
  <a href="./about" class="btn btn-danger btn-lg position-relative z-2">Klik disini</a>
</div>


@endsection