<?php

session_start();


// membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('login dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// membatasi halaman suseai user login
if ($_SESSION["level"] != 1 and $_SESSION["level"] != 3) {
    echo "<script>
        alert('Perhatian! Anda tidak punya hak akses.');
        document.location.href = 'crud-modal.php';
    </script>";
    exit;
}


$title = 'Daftar Mahasiswa';
include 'layout/header.php';


// Menampilkan data mahasiswa
$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");
?>

<div class="container mt-4">
   
<h1>Data Mahasiswa</h1>
    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-1">Tambah</a>
      
    <a href="download-excel-mahasiswa.php" class="btn btn-success mb-1">
  <i class="fas fa-file-excel"></i> Download Excel</a>
  <a href="../download-pdf-mahasiswa.php" target="_blank">Download PDF</a>



      
    <div class="table-responsive">
        <table id="example" class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Jenis Kelamin</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_mahasiswa)) : ?>
                    <?php $no = 1; ?>
                    <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $mahasiswa['nama']; ?></td>
                            <td><?= $mahasiswa['prodi']; ?></td>
                            <td><?= $mahasiswa['jk']; ?></td>
                            <td><?= $mahasiswa['telepon']; ?></td>
                            <td class="text-center" width="15%">
                                <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" 
                                class="btn btn-secondary btn-sm">
                                Detail (<?= $mahasiswa['id_mahasiswa']; ?>)
                                </a>
                                <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" 
                                   class="btn btn-success btn-sm">Ubah</a>
                                <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mhs['id_mahasiswa']; ?>" class="btn btn-secondary btn-sm"onclick="return confirm('Yakin Data Mahasiswa Akan Dihapus?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data mahasiswa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'layout/footer.php'; ?>