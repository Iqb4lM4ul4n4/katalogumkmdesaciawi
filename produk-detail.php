<?php 
include 'data.php';

// Ambil id dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Cari produk berdasarkan id
$product = null;
foreach ($products as $p) {
  if ($p['id'] === $id) {
    $product = $p;
    break;
  }
}

// Jika produk tidak ada, tampilkan pesan
if (!$product) {
  include 'header.php';
  echo '<div class="container py-5 text-center">
          <h3>Produk tidak ditemukan</h3>
          <a href="produk.php" class="btn btn-success mt-3">Kembali ke Produk</a>
        </div>';
  include 'footer.php';
  exit;
}

include 'header.php';
?>

<div class="container my-5">
  <div class="row g-5">
    <!-- Gambar Produk -->
    <div class="col-md-6">
      <img src="<?= htmlspecialchars($product['image']) ?>" 
           alt="<?= htmlspecialchars($product['name']) ?>" 
           class="img-fluid rounded shadow" />
    </div>

    <!-- Detail Produk -->
    <div class="col-md-6">
      <h2 class="fw-bold mb-3"><?= htmlspecialchars($product['name']) ?></h2>
      <span class="badge bg-success mb-3"><?= ucfirst($product['category']) ?></span>
      <h3 class="text-success fw-bold mb-4"><?= rupiah($product['price']) ?></h3>

      <!-- Info tambahan -->
      <ul class="list-group mb-4">
        <li class="list-group-item">
          <strong>Penjual:</strong> <?= htmlspecialchars($product['seller']) ?>
        </li>
        <li class="list-group-item">
          <strong>No. WhatsApp:</strong> <?= htmlspecialchars($product['phone']) ?>
        </li>
        <li class="list-group-item">
          <strong>Deskripsi:</strong> <?= isset($product['deskripsi']) ? htmlspecialchars($product['deskripsi']) : 'Belum ada deskripsi' ?>
        </li>
       <li class="list-group-item">
  <strong>Varian:</strong> <?= isset($product['varian']) ? $product['varian'] : 'Tidak ada' ?>
</li>
        <li class="list-group-item">
          <strong>Bahan Baku:</strong> <?= isset($product['bahan']) ? htmlspecialchars($product['bahan']) : 'Tidak tersedia' ?>
        </li>
      </ul>

      <!-- Tombol -->
      <div class="d-flex gap-3">
        <a href="produk.php" class="btn btn-outline-secondary">
          <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <a href="https://wa.me/<?= $product['phone']; ?>?text=Halo,%20saya%20ingin%20memesan%20<?= urlencode($product['name']); ?>" 
           target="_blank" class="btn btn-success">
          <i class="fa-brands fa-whatsapp me-1"></i> Pesan Sekarang
        </a>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
