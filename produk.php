<?php
include 'header.php';
include 'data.php';

// Ambil parameter pencarian & kategori
$q   = isset($_GET['q']) ? trim($_GET['q']) : '';
$cat = isset($_GET['cat']) ? trim($_GET['cat']) : '';

// Daftar kategori
$categories = [ 
  ["slug" => "makanan", "name" => "Makanan"],
  ["slug" => "minuman", "name" => "Minuman"],
  ["slug" => "kerajinan", "name" => "Kerajinan"],
  ["slug" => "fesyen", "name" => "Fesyen"],
  ["slug" => "agribisnis", "name" => "Agribisnis"],
];

// Filter produk berdasarkan pencarian dan kategori
$filtered = array_values(array_filter($products, function($p) use($q, $cat){
  $matchQ = $q === '' || stripos($p['name'], $q) !== false || stripos($p['seller'], $q) !== false;
  $matchC = $cat === '' || $p['category'] === $cat;
  return $matchQ && $matchC;
}));
?>

<div class="container my-5">
  <!-- Judul & Badge Filter -->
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
  </div>

  <!-- Tombol Filter Kategori -->
  <div class="d-flex flex-wrap gap-2 mb-4">
    <a href="produk.php" class="btn btn-sm <?= $cat=='' ? 'btn-success' : 'btn-outline-success' ?>">
      Semua
    </a>
    <?php foreach($categories as $c): ?>
      <a href="produk.php?cat=<?= $c['slug'] ?>" 
         class="btn btn-sm <?= $cat==$c['slug'] ? 'btn-success' : 'btn-outline-success' ?>">
         <?= $c['name'] ?>
      </a>
    <?php endforeach; ?>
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
            <img src="<?= htmlspecialchars($p['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>" />
            <div class="card-body d-flex flex-column">
              
              <!-- Chip kategori -->
              <div class="mb-2">
                <span class="badge bg-light text-success border">
                  <?= htmlspecialchars(ucfirst($p['category'])) ?>
                </span>
              </div>

              <!-- Nama Produk -->
              <h5 class="card-title mb-1"><?= htmlspecialchars($p['name']) ?></h5>
              <div class="text-muted small mb-2">Oleh <?= htmlspecialchars($p['seller']) ?></div>

              <!-- Harga -->
              <div class="fw-bold fs-5 text-success mb-3"><?= rupiah($p['price']) ?></div>

              <!-- Tombol Aksi -->
              <div class="mt-auto d-flex gap-2">
                <!-- Detail Produk -->
                <a href="produk-detail.php?id=<?= $p['id']; ?>" class="btn btn-outline-success w-100">
                  <i class="fa-regular fa-eye me-1"></i> Detail
                </a>
                <!-- Tombol WhatsApp dinamis -->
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

<?php include 'footer.php'; ?>
