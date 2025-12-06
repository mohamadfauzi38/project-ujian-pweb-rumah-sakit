<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- KONEKSI DATABASE ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "rumah_sakit";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Tidak bisa terkoneksi ke database: " . mysqli_connect_error());
}

$nama           = "";
$jenis_kelamin  = "";
$tanggal_lahir  = "";
$no_telepon     = "";
$alamat         = "";
$keluhan_pasien = "";
$sukses         = "";
$error          = "";

// untuk operasi edit/delete
$op = isset($_GET['op']) ? $_GET['op'] : "";
$id = isset($_GET['id']) ? $_GET['id'] : "";

// --------- PROSES DELETE ----------
if ($op == 'delete' && $id != "") {
    $sql_del = "DELETE FROM pasien WHERE id_pasien = '$id'";
    $q_del   = mysqli_query($koneksi, $sql_del);
    if ($q_del) {
        $sukses = "Berhasil menghapus data";
    } else {
        $error  = "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}

// --------- AMBIL DATA UNTUK EDIT ----------
if ($op == 'edit' && $id != "") {
    $sql_edit = "SELECT * FROM pasien WHERE id_pasien = '$id'";
    $q_edit   = mysqli_query($koneksi, $sql_edit);
    $r_edit   = mysqli_fetch_array($q_edit);

    if ($r_edit) {
        $nama           = $r_edit['Nama'];
        $jenis_kelamin  = $r_edit['Jenis_kelamin'];
        $tanggal_lahir  = $r_edit['Tanggal_lahir'];
        $no_telepon     = $r_edit['No_telepon'];      
        $alamat         = $r_edit['Alamat'];
        $keluhan_pasien = $r_edit['Keluhan_pasien'];
    } else {
        $error = "Data tidak ditemukan untuk di-edit";
    }
}

// --------- PROSES SIMPAN (INSERT / UPDATE) ----------
if (isset($_POST['simpan'])) {
    // ambil data dari form
    $nama           = $_POST['nama'];
    $jenis_kelamin  = $_POST['jenis_kelamin'];
    $tanggal_lahir  = $_POST['tanggal_lahir'];
    $no_telepon     = $_POST['no_telepon'];
    $alamat         = $_POST['alamat'];
    $keluhan_pasien = $_POST['keluhan_pasien'];

    // validasi sederhana: semua harus diisi
    if ($nama && $jenis_kelamin && $tanggal_lahir && $no_telepon && $alamat && $keluhan_pasien) {

        if ($op == 'edit' && $id != "") {
            // UPDATE data
            $sql1 = "UPDATE pasien SET
                        Nama          = '$nama',
                        Jenis_kelamin = '$jenis_kelamin',
                        Tanggal_lahir = '$tanggal_lahir',
                        No_telepon    = '$no_telepon',
                        Alamat        = '$alamat',
                        Keluhan_pasien= '$keluhan_pasien'
                     WHERE id_pasien  = '$id'";
            $pesan_sukses = "Berhasil mengupdate data";
        } else {
            // INSERT data baru
            $sql1 = "INSERT INTO pasien
                        (Nama, Jenis_kelamin, Tanggal_lahir, No_telepon, Alamat, Keluhan_pasien)
                     VALUES
                        ('$nama','$jenis_kelamin','$tanggal_lahir','$no_telepon','$alamat','$keluhan_pasien')";
            $pesan_sukses = "Berhasil memasukkan data baru";
        }

        $q1 = mysqli_query($koneksi, $sql1);

        if ($q1) {
            $sukses = $pesan_sukses;
            // kosongkan form setelah simpan
            $nama = $jenis_kelamin = $tanggal_lahir = $no_telepon = $alamat = $keluhan_pasien = "";
            // reset op supaya form kembali ke mode "tambah"
            $op = "";
            $id = "";
        } else {
            $error  = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    } else {
        $error = "Silakan isi semua data terlebih dahulu.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .mx-auto {
            width: 900px;
            margin-top: 20px;
        }
        .header-rs {
            background-color: #e0f0ff;   /* biru muda */
            font-weight: 600;
            font-size: 20px;
        }
        .header-rs h4 {
            margin: 0;
        }
        .card-form {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }
    </style>
</head>
<body>
    <div class="mx-auto">

        <!-- untuk memasukkan data -->
        <div class="card">
            <div class="card-header text-center header-rs">
                <h4>Rumah Sakit Mitra</h4>
            </div>

            <!-- FORM INPUT -->
            <div class="card-body card-form">

                <!-- pesan error -->
                <?php if ($error) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <!-- pesan sukses -->
                <?php if ($sukses) { ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $sukses; ?>
                    </div>
                <?php } ?>

                <form action="" method="POST">
                    <div class="mb-3 row">
                        <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nama" name="nama"
                                   value="<?php echo $nama; ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="jenis_kelamin" class="col-sm-2 col-form-label">Jenis Kelamin</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin">
                                <option value="">- Pilih jenis kelamin -</option>
                                <option value="L" <?php if ($jenis_kelamin=="L") echo "selected"; ?>>Laki-laki</option>
                                <option value="P" <?php if ($jenis_kelamin=="P") echo "selected"; ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="tanggal_lahir" class="col-sm-2 col-form-label">Tanggal Lahir</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                   value="<?php echo $tanggal_lahir; ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="no_telepon" class="col-sm-2 col-form-label">Nomor Telepon</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="no_telepon" name="no_telepon"
                                   value="<?php echo $no_telepon; ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="alamat" name="alamat"
                                   value="<?php echo $alamat; ?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="keluhan_pasien" class="col-sm-2 col-form-label">Keluhan Pasien</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="keluhan_pasien" name="keluhan_pasien"
                                   value="<?php echo $keluhan_pasien; ?>">
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" name="simpan" class="btn btn-primary">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- untuk mengeluarkan data -->
        <div class="card mt-3">
            <div class="card-header text-white bg-danger">
                Data Pasien
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Jenis Kelamin</th>
                            <th scope="col">Tanggal Lahir</th>
                            <th scope="col">No Telepon</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Keluhan Pasien</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql2 = "SELECT * FROM pasien ORDER BY id_pasien DESC";
                        $q2   = mysqli_query($koneksi, $sql2);
                        $urut = 1;
                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id_pasien  = $r2['id_pasien'];
                            $nama_db    = $r2['Nama'];
                            $jk_db      = $r2['Jenis_kelamin'];
                            $tgl_db     = $r2['Tanggal_lahir'];
                            // kalau di DB masih No.telepon, ganti jadi $r2['No.telepon'];
                            $telp_db    = $r2['No_telepon']; 
                            $alamat_db  = $r2['Alamat'];
                            $keluhan_db = $r2['Keluhan_pasien'];
                        ?>
                        <tr>
                            <th scope="row"><?php echo $urut++; ?></th>
                            <td><?php echo $nama_db; ?></td>
                            <td><?php echo $jk_db; ?></td>
                            <td><?php echo $tgl_db; ?></td>
                            <td><?php echo $telp_db; ?></td>
                            <td><?php echo $alamat_db; ?></td>
                            <td><?php echo $keluhan_db; ?></td>
                            <td>
                                <a href="index.php?op=edit&id=<?php echo $id_pasien; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="index.php?op=delete&id=<?php echo $id_pasien; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin mau hapus data ini?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
