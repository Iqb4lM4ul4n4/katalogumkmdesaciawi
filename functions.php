<?php
// Data Dummy
$categories = [
  ["slug" => "makanan", "name" => "Makanan"],
  ["slug" => "minuman", "name" => "Minuman"],
  ["slug" => "kerajinan", "name" => "Kerajinan"],
  ["slug" => "fesyen", "name" => "Fesyen"],
  ["slug" => "agribisnis", "name" => "Agribisnis"],
];

$products = [
  [
    "id" => 1,
    "name" => "Kupat Tahu Karuhun",
    "price" => 18000,
    "category" => "makanan",
    "seller" => "UMKM Ibu Sari",
    "image" => "https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "id" => 2,
    "name" => "Kopi Arabika Ciawi 250gr",
    "price" => 45000,
    "category" => "minuman",
    "seller" => "Kopi Hegar",
    "image" => "https://images.unsplash.com/photo-1447933601403-0c6688de566e?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "id" => 3,
    "name" => "Keripik Pisang Manis",
    "price" => 12000,
    "category" => "makanan",
    "seller" => "Cemilan Mang Asep",
    "image" => "https://images.unsplash.com/photo-1514517521153-1be72277b32f?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "id" => 4,
    "name" => "Rajutan Tas Tangan",
    "price" => 85000,
    "category" => "kerajinan",
    "seller" => "Rajut Mawar",
    "image" => "https://images.unsplash.com/photo-1593030761757-71fae45fa0f7?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "id" => 5,
    "name" => "Batik Motif Padi",
    "price" => 150000,
    "category" => "fesyen",
    "seller" => "Batik Ciawi",
    "image" => "https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "id" => 6,
    "name" => "Madu Hutan 500ml",
    "price" => 70000,
    "category" => "agribisnis",
    "seller" => "Tani Sejahtera",
    "image" => "https://images.unsplash.com/photo-1544099858-75feeb8f2cd1?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "id" => 7,
    "name" => "Sambal Cibiuk Botolan",
    "price" => 20000,
    "category" => "makanan",
    "seller" => "Dapoer Teh Euis",
    "image" => "https://images.unsplash.com/photo-1604908176997-43162fdf4f88?q=80&w=1200&auto=format&fit=crop"
  ],
  [
    "id" => 8,
    "name" => "Teh Hijau Premium",
    "price" => 28000,
    "category" => "minuman",
    "seller" => "Teh Nyaneut",
    "image" => "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?q=80&w=1200&auto=format&fit=crop"
  ],
];

// Fungsi Helper
function rupiah($angka){
  return "Rp " . number_format($angka, 0, ',', '.');
}

// Cari produk berdasarkan ID
function findProductById($id) {
  global $products;
  foreach ($products as $p) {
    if ($p['id'] == $id) return $p;
  }
  return null;
}
