<?php

$produk = [
  [
    "nama" => "Special Matcha",
    "harga" => 15000,
    "gambar" => "img/matcha1_lia.png",
    "deskripsi" => "Enjoy the special matcha sensation"
  ],
  [
    "nama" => "Teh Hijau Matcha",
    "harga" => 15000,
    "gambar" => "img/matcha_teh.png",
    "deskripsi" => "Fresh tea mixed with matcha"
  ],
  [
    "nama" => "Matcha Latte",
    "harga" => 15000,
    "gambar" => "img/matcha_kopi_lia.png",
    "deskripsi" => "The combination of matcha and fresh coffee"
  ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lia's Drink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Lia's Drink</a>
    </div>
  </nav>

  <header class="text-center text-white py-5">
    <h1>Hai! Welcome to Lia's Drink</h1>
    <p>The drinks here can quench your thirst</p>
  </header>

  <section class="container py-5">
    <h2 class="text-center mb-4">Our Product</h2>
    <div class="row g-4">
      <?php foreach ($produk as $item): ?>
        <div class="col-md-4">
          <div class="card h-100">
            <img src="<?= $item['gambar']; ?>" class="card-img-top" alt="<?= $item['nama']; ?>">
            <div class="card-body">
              <h5 class="card-title"><?= $item['nama']; ?></h5>
              <p class="card-text"><?= $item['deskripsi']; ?></p>
              <p class="text-danger fw-bold">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></p>
              <button class="btn btn-success tambah-btn">Tambah ke Keranjang</button>
              <button class="btn btn-danger batalkan-btn">Batalkan</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <footer class="text-center py-3">
    <p>© 2025 Lia's Drink | Dibuat oleh Amelia Futri</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="script.js"></script>
</body>
</html>

