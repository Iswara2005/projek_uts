<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alter Ego Esports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-black fixed-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-danger" href="#" >Alter Ego</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="./">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="./about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{route('listpemain')}}">Player</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{route('listpertandingan')}}">Match</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{route('listpelatih')}}">Coach</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="./prestasi">Achievement</a>
        </li>
        
        
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-danger" type="submit">Search</button>
      </form>
  </nav>

  <!-- Hero Section (Full Screen Background) -->
  <section 
    class="vh-100 d-flex align-items-center justify-content-center text-center text-white position-relative"
    style="background: url('https://i.pinimg.com/736x/3e/64/eb/3e64eb415e797def876cb2514664f676.jpg') center/cover no-repeat;">
    
    <!-- Overlay Bootstrap -->
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

@yield('konten')
</body>
</html>