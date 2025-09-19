<?php
// header.php: topbar, navbar, mulai tag html dan head
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>KATALOG UMKMM DESA CIAWI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
    :root{
      --brand:#2dbd6e;
      --brand-dark:#1f9b59;
      --brand-soft:#e9f9f0;
    }
    body{background:#f8fafb;}
    .topbar{background:var(--brand); color:#fff; font-size:.9rem}
    .topbar a{color:#fff; text-decoration:none}
    .navbar{box-shadow:0 4px 12px rgba(0,0,0,.06)}
    .navbar .form-control{border-radius:2rem}
    .btn-brand{background:var(--brand); color:#fff; border:none}
    .btn-brand:hover{background:var(--brand-dark); color:#fff}

    /* Hero */
    .hero{background:linear-gradient(90deg, var(--brand) 0%, #37d07a 100%); color:#fff; border-radius:1.25rem}
    .hero .badge{background:#fff; color:var(--brand);}

    /* Feature badges */
    .feature-badge{background:var(--brand-soft); border:1px solid #d2f1e1; border-radius:1rem; padding:1rem}
    .feature-badge i{font-size:1.4rem; color:var(--brand)}

    /* Cards */
    .product-card{border:none; border-radius:1rem; overflow:hidden; box-shadow:0 6px 16px rgba(0,0,0,.06)}
    .product-card img{height:180px; object-fit:cover}
    .category-chip{display:inline-block; padding:.35rem .7rem; border-radius:999px; background:var(--brand-soft); color:#197149; font-weight:600; font-size:.85rem}
    .category-tile{border-radius:1rem; overflow:hidden; position:relative; box-shadow:0 6px 16px rgba(0,0,0,.06)}
    .category-tile img{height:140px; object-fit:cover; filter:brightness(.9)}
    .category-tile .overlay{position:absolute; inset:0; display:flex; align-items:end; background:linear-gradient(180deg, rgba(0,0,0,0) 40%, rgba(0,0,0,.55)); color:#fff; padding:1rem}

    .footer{background:#0f172a; color:#cbd5e1}
    .footer a{color:#cbd5e1; text-decoration:none}
  </style>
</head>
<body>
  <!-- Topbar -->
  <div class="topbar py-2 d-none d-md-block">
    <div class="container d-flex justify-content-between">
      <div>
        <i class="fa-solid fa-location-dot"></i> UMKM DESA CIAWI &nbsp; | &nbsp;
        Dari Desa Untuk Bangsa, Ciawi Jaya
      </div>
      <div>
        <i class="fa-solid fa-medal"></i> Produk UMKM Terbaik Desa Ciawi
      </div>
    </div>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="./">
        <img src="gambar/logo.jpeg" width="80" height="80" class="me-2" alt="logo" />
        KATALOG DIGITAL <span class="text-success">UMKM DESA CIAWI</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="kategori.php">Kategori</a></li>
          <li class="nav-item"><a class="nav-link" href="produk.php">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
        </ul>
        <form class="d-flex w-50" role="search" method="get" action="">
          <input class="form-control me-2" type="search" name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Cari produk, merek UMKM, dll…" />
          <?php if (!empty($cat)): ?>
            <input type="hidden" name="cat" value="<?= htmlspecialchars($cat) ?>" />
          <?php endif; ?>
          <button class="btn btn-brand" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <div class="ms-3 d-none d-lg-flex gap-3 align-items-center">
          <a class="text-secondary" href="#"><i class="fa-regular fa-user"></i></a>
          <a class="text-secondary position-relative" href="#">
            <i class="fa-regular fa-heart"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">0</span>
          </a>
          <a class="text-secondary position-relative" href="#">
            <i class="fa-solid fa-bag-shopping"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">0</span>
          </a>
        </div>
      </div>
    </div>
  </nav>
