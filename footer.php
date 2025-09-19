<?php
// footer.php: bagian footer dan penutup html
?>
 <!-- Tentang -->
<div id="tentang" class="container my-5">
  <div class="row align-items-center g-4">
    <div class="col-lg-6">
      <div class="ratio ratio-16x9 shadow rounded-4 overflow-hidden">
        <iframe
          class="w-100 h-100 border-0"
          loading="lazy"
          allowfullscreen
          referrerpolicy="no-referrer-when-downgrade"
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15809.779278219885!2d108.1362471!3d-7.1610265!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f4c02155e55a3%3A0x645d599c514119fe!2sCiawi%2C%20Kec.%20Ciawi%2C%20Kabupaten%20Tasikmalaya%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1693900000000!5m2!1sid!2sid" >
        </iframe>
      </div>
    </div>
    <div class="col-lg-6">
      <h2 class="h4 mb-3">Tentang Katalog UMKM Desa Ciawi</h2>
      <p>
        Katalog ini hadir untuk mempromosikan produk-produk terbaik dari pelaku UMKM Desa Ciawi. 
        Desain sederhana, bersih, dan mudah digunakan agar warga dan wisatawan dapat menemukan produk lokal berkualitas.
      </p>
      <ul>
        <li>Berbagai UMKM (Makanan, Minuman,Fashion, Kerajinan).</li>
        <li>Pencarian &amp; filter kategori.</li>
        <li>Desain responsif dan modern terinspirasi e-commerce.</li>
      </ul>
    </div>
  </div>
</div>

  <!-- Footer -->
  <footer id="kontak" class="footer pt-5 mt-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5 class="text-white">UMKM Ciawi </h5>
          <p>Platform katalog produk UMKM Desa Ciawi. KKN UNCIP.</p>
        </div>
        <div class="col-md-4">
          <h6 class="text-white">Kontak</h6>
          <ul class="list-unstyled">
            <li><i class="fa-solid fa-location-dot me-2"></i>Desa Ciawi, Indonesia</li>
            <li><i class="fa-solid fa-envelope me-2"></i>halo@umkmciawi.id</li>
            <li><i class="fa-solid fa-phone me-2"></i>0831-xxx-xxxx</li>
          </ul>
        </div>
        <div class="col-md-4">
          <h6 class="text-white">Ikuti Kami</h6>
          <div class="d-flex gap-3">
            <a href="#"><i class="fa-brands fa-facebook fa-lg"></i></a>
            <a href="#"><i class="fa-brands fa-instagram fa-lg"></i></a>
            <a href="#"><i class="fa-brands fa-tiktok fa-lg"></i></a>
          </div>
        </div>
      </div>
      <hr class="border-secondary-subtle my-4" />
      <div class="d-flex justify-content-between pb-4 small">
        <span>© <?= date('Y') ?> UMKM Desa Ciawi</span>
        <span>Dibuat dengan ❤️ untuk memberdayakan UMKM</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
