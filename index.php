<?php include 'header.php'; ?>

<div class="container my-4">
  <div class="hero p-4 p-md-5 d-flex align-items-center">
    <div class="row w-100 g-4 align-items-center">
      <div class="col-lg-6">
        <span class="badge mb-3">KOLEKSI BARU</span>
        <h1 class="display-6 fw-bold">Temukan Produk UMKM Terbaik di Desa Ciawi</h1>
        <p class="lead mb-4">Dari pangan lokal, kerajinan tangan, hingga fashion — semua karya pelaku UMKM kita.</p>
        <a href="produk.php" class="btn btn-light btn-lg text-success fw-semibold">Belanja Sekarang</a>
      </div>
      <div class="col-lg-6 text-center">
        <img class="img-fluid rounded-4 shadow" alt="banner" src="gambar/umkm.jpg" />
      </div>
    </div>
  </div>
</div>

<!-- Feature Badges -->
<div class="container mb-4">
  <div class="row g-3">
    <div class="col-6 col-md-3">
      <div class="feature-badge h-100 d-flex align-items-center gap-3">
        <i class="fa-solid fa-chart-line"></i>
        <div>
          <div class="fw-semibold">Cita Rasa Asli Daerah</div>
          <small>Menghadirkan kekayaan rasa dan tradisi lokal yang khas.</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="feature-badge h-100 d-flex align-items-center gap-3">
        <i class="fa-solid fa-tags"></i>
        <div>
          <div class="fw-semibold">Mendukung Ekonomi</div>
          <small>Membantu meningkatkan kesejahteraan pelaku UMKM .</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="feature-badge h-100 d-flex align-items-center gap-3">
        <i class="fa-solid fa-gift"></i>
        <div>
          <div class="fw-semibold">Berkualitas & Terjangkau</div>
          <small>Mengutamakan kualitas dengan harga yang ramah di kantong</small>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="feature-badge h-100 d-flex align-items-center gap-3">
        <i class="fa-solid fa-seedling"></i>
        <div>
          <div class="fw-semibold">Produk Lokal</div>
          <small>Berkelanjutan & ramah</small>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Produk -->
<?php
include 'data.php';

// Ambil parameter pencarian & kategori
$q   = isset($_GET['q']) ? trim($_GET['q']) : '';
$cat = isset($_GET['cat']) ? trim($_GET['cat']) : '';

// Filter produk berdasarkan pencarian dan kategori
$filtered = array_values(array_filter($products, function($p) use($q, $cat){
  $matchQ = $q === '' || stripos($p['name'], $q) !== false || stripos($p['seller'], $q) !== false;
  $matchC = $cat === '' || $p['category'] === $cat;
  return $matchQ && $matchC;
}));
?>

<div class="container my-5">
  <!-- Judul & Filter -->
  <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
    <h2 class="h4 mb-0">Produk</h2>
    <?php if($q): ?>
      <span class="badge bg-success-subtle text-success border border-success">
        Cari: "<?= htmlspecialchars($q) ?>"
      </span>
    <?php endif; ?>
    <?php if($cat): ?>
      <span class="badge bg-info-subtle text-info border border-info">
        Kategori: <?= htmlspecialchars(ucfirst($cat)) ?>
      </span>
    <?php endif; ?>
    <a href="produk.php" class="btn btn-sm btn-outline-secondary ms-auto">
      <i class="fa-solid fa-list me-1"></i> Lihat Semua
    </a>
  </div>

  <!-- Jika produk kosong -->
  <?php if(empty($filtered)): ?>
    <div class="text-center py-5">
      <i class="fa-regular fa-face-frown fa-2x text-muted mb-3"></i>
      <p class="lead">Produk tidak ditemukan.</p>
      <a class="btn btn-brand" href="produk.php">Reset</a>
    </div>

  <!-- Jika ada produk -->
  <?php else: ?>
    <div class="row g-4">
      <?php foreach($filtered as $p): ?>
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card product-card h-100 shadow-sm border-0">
            <img src="<?= htmlspecialchars($p['image']) ?>" 
                 class="card-img-top product-img" 
                 alt="<?= htmlspecialchars($p['name']) ?>" />
            <div class="card-body d-flex flex-column">

              <div class="mb-2">
                <span class="badge bg-light text-success border">
                  <?= htmlspecialchars(ucfirst($p['category'])) ?>
                </span>
              </div>

              <h5 class="card-title mb-1"><?= htmlspecialchars($p['name']) ?></h5>
              <div class="text-muted small mb-2">Oleh <?= htmlspecialchars($p['seller']) ?></div>

              <div class="fw-bold fs-5 text-success mb-3"><?= rupiah($p['price']) ?></div>

              <div class="mt-auto d-flex gap-2">
                <a href="produk-detail.php?id=<?= $p['id']; ?>" class="btn btn-outline-success w-100">
                  <i class="fa-regular fa-eye me-1"></i> Detail
                </a>
                <a href="https://wa.me/<?= $p['phone']; ?>?text=Halo,%20saya%20ingin%20memesan%20<?= urlencode($p['name']); ?>" 
                   target="_blank" class="btn btn-success w-100">
                  <i class="fa-brands fa-whatsapp me-1"></i> Pesan
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<style>
  .product-card img.product-img {
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
  }
</style>

<?php include 'footer.php'; ?>
