<?php
require 'confiq.php';

// Ambil input pencarian (jika ada)
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Jika ada kata yang dicari, tampilkan hasil pencarian
if ($search !== "") {
  $stmt = $pdo->prepare("SELECT * FROM mahasiswa 
                           WHERE nama LIKE :s OR nim LIKE :s");
  $stmt->execute([':s' => "%$search%"]);
} else {
  // Kalau tidak ada pencarian, tampilkan semua data
  $stmt = $pdo->query("SELECT * FROM mahasiswa");
}
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-5">


    <!-- ===== Navbar ===== -->
    <nav class="navbar navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Speda</a>
        <ul class="navbar-nav flex-row">
          <li class="nav-item">
            <a class="nav-link" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="tambah.php">
              Tambah Mahasiswa
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Data Mahasiswa</h3>
      <a href="tambah.php" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <!-- 🔍 Form Pencarian -->
    <form class="row g-2 mb-3" method="get" action="index.php">
      <div class="col-auto">
        <input type="text" name="search" class="form-control" placeholder="Cari nama atau NIM"
          value="<?= htmlspecialchars($search) ?>">
      </div>
      <div class="col-auto">
        <button class="btn btn-outline-secondary">Cari</button>
        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>

    <!-- ===== Tabel ===== -->
    <div class="container mt-4">
      <table class="table table-dark table-hover text-center">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jenis Kelamin</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <?php if (count($rows) === 0): ?>
              <div class="alert alert-info">Tidak ada data.</div>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped bg-white">
                  <thead class="table-light">
                    <tr>
                      <th>#</th>
                      <th>NIM</th>
                      <th>Nama</th>
                      <th>Jenis Kelamin</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($rows as $i => $r): ?>
                      <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($r['nim']) ?></td>
                        <td><?= htmlspecialchars($r['nama']) ?></td>
                        <td><?= htmlspecialchars($r['jenis_kelamin']) ?></td>
                        <td>
                          <a href="updateData.php?id=<?= $data['id'] ?>"> <button type="button" class="btn btn-primary btn-sm">Update</button></a>
                          <button type="button" class="btn btn-danger btn-sm">Delete</button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
    </div>

    <!-- ===== Modal Update ===== -->
    <div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"> Hapus Data</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <p>apakah anda yakin menghapus mahasiswa? </p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
            <button type="button" class="btn btn-primary"> hapus</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form method="post" action="delete.php">
          <input type="hidden" name="id" id="delete-id">
          <div class="modal-content">

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</div>