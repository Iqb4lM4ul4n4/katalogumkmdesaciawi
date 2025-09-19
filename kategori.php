<?php include 'data.php'; ?>
<?php include 'header.php'; ?>

<div class="container my-5">
  <h2 class="h4 mb-3">Belanja per Kategori</h2>
  <div class="row g-3">
    <?php foreach($categories as $c): ?>
      <div class="col-6 col-md-4 col-lg-2">
        <a class="category-tile d-block" href="produk.php?cat=<?= urlencode($c['slug']) ?>">
          <img class="w-100" alt="<?=htmlspecialchars($c['name'])?>" src="https://picsum.photos/seed/<?=htmlspecialchars($c['slug'])?>/600/400" />
          <div class="overlay"><div class="fw-semibold"><?=htmlspecialchars($c['name'])?></div></div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
