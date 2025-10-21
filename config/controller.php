<?php

function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}


//Fungsi menambahkan (create)
function create_barang($post)
{
    global $db;

    $nama = $post['nama'];
    $jumlah = $post['jumlah'];
    $Harga = $post['Harga'];
    $barcode = isset($post['barcode']) ? $post['barcode'] : null; // opsional

    // query tambah data
    $query = "INSERT INTO barang (nama, jumlah, Harga, Tanggal, barcode) 
              VALUES ('$nama', '$jumlah', '$Harga', CURRENT_TIMESTAMP(), '$barcode')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


// fungsi mengubah data barang
function update_barang($post)
{
    global $db;

    $id_barang = (int)$post['id_barang'];
    $nama = $post['nama'];
    $jumlah = $post['jumlah'];
    $harga = $post['Harga'];

    // query ubah data
    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', Harga = '$harga' WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data barang
function delete_barang($id_barang)
{
    global $db;

    // query hapus data barang
    $query = "DELETE FROM barang WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


// Fungsi menambahkan mahasiswa
function create_mahasiswa($post)
{
    global $db;

    $nama     = ($post['nama']);
    $prodi    = ($post['prodi']);
    $jk       = ($post['jk']);
    $telepon  = ($post['telepon']);
    $alamat = $_POST['alamat'];
    $email    = ($post['email']);
    $foto     = upload_file();

    // check upload file
if (!$foto) {
    return false;
}

    $query = "INSERT INTO mahasiswa VALUES(null, '$nama', '$prodi', '$jk', '$telepon', '$email', '$foto')";
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// 🔥 Fungsi upload file (FIXED)
function upload_file()
{
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    // Jika tidak ada file yang diupload
    if ($error === 4) {
        echo "<script>
                alert('Format File Tidak Valid');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        return false;
    }

    // Cek ekstensi file
    $ekstensiFileValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile = explode('.', $namaFile);
    $ekstensiFile = strtolower(end($ekstensiFile));

    if (!in_array($ekstensiFile, $ekstensiFileValid)) {
        echo "<script>
                alert('Format File Tidak Valid! Hanya boleh JPG, JPEG, atau PNG.');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        return false;
    }

    // Cek ukuran file maksimal 2 MB
    if ($ukuranFile > 2048000) {
        echo "<script>
                alert('Ukuran File Terlalu Besar! Maksimal 2MB.');
                document.location.href = 'tambah-mahasiswa.php';
              </script>";
        return false;
    }

    // Generate nama file baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiFile;

    // Pindahkan ke folder 'assets/img'
    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);

    return $namaFileBaru;
}

// fungsi menghapus data mahasiswa
function delete_mahasiswa($id_mahasiswa)
{
    global $db;

        // ambil foto sesuai data yang dipilih
    $foto = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
    unlink("assets/img/" . $foto['foto']);

    //query hapus data mahasiswa
    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi mengubah data mahasiswa
function update_mahasiswa($post)
{
    global $db;

    $id_mahasiswa = strip_tags($post['id_mahasiswa']);
    $nama         = strip_tags($post['nama']);
    $prodi        = strip_tags($post['prodi']);
    $jk           = strip_tags($post['jk']);
    $telepon      = strip_tags($post['telepon']);
    $alamat       = $_POST['alamat'];
    $email        = strip_tags($post['email']);
    $fotoLama     = strip_tags($post['fotolama']);

        // check upload foto baru atau tidak
    if ($_FILES['foto']['error'] == 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload_file();
    }

        // query ubah data
    $query = "UPDATE mahasiswa SET nama = '$nama', prodi = '$prodi', jk = '$jk', telepon = '$telepon', email = '$email', foto = '$foto' WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query); 
    
    return mysqli_affected_rows($db);
}

// fungsi tambah akun
function create_akun($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level = strip_tags($post['level']);

        // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);


    // query tambah data
    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Fungsi menghapus data akun
function delete_akun($id_akun)
{
    global $db;

    $query = "DELETE FROM akun WHERE id_akun = $id_akun";
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi tambah akun
function update_akun($post)
{
    global $db;

    $id_akun = $post['id_akun']; // ⬅️ Tambahkan ini!
    $nama = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level = strip_tags($post['level']);

    // Enkripsi password (opsional, hanya jika kamu memang ingin mengubah password-nya setiap update)
    $password = password_hash($password, PASSWORD_DEFAULT);

    // Query ubah data
    $query = "UPDATE akun 
              SET nama = '$nama', 
                  username = '$username', 
                  email = '$email', 
                  password = '$password', 
                  level = '$level' 
              WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
