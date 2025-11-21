<?php
include "koneksi.php";

$kodebarang = "";
$namabarang = "";
$harga      = "";
$stok       = "";
$sukses     = "";
$error      = "";

if(isset($_GET['op'])){
    $op = $_GET['op'];
}else{
    $op = "";
}
if($op == 'delete'){
    $kodebarang = $_GET['kodebarang'];

    // Cek apakah ada data di detailfaktur yang terkait dengan barang yang akan dihapus
    $cek_detailfaktur = "SELECT COUNT(*) as count FROM detailfaktur WHERE kodebarang = '$kodebarang'";
    $result_cek = mysqli_query($koneksi, $cek_detailfaktur);
    $row_cek = mysqli_fetch_assoc($result_cek);

    if($row_cek['count'] > 0) {
        $error = "Tidak dapat menghapus barang karena masih terdapat transaksi pada detail faktur.";
    } else {
        // Hapus data dari tabel detailfaktur yang terkait
        $hapus_detailfaktur = "DELETE FROM detailfaktur WHERE kodebarang = '$kodebarang'";
        $result_hapus = mysqli_query($koneksi, $hapus_detailfaktur);

        if ($result_hapus) {
            // Jika berhasil menghapus data dari detailfaktur, baru hapus data dari tabel barang
            $sql1 = "DELETE FROM barang WHERE kodebarang = '$kodebarang'";
            $q1 = mysqli_query($koneksi, $sql1);

            if ($q1) {
                $sukses = "Berhasil hapus data";
            } else {
                $error = "Gagal hapus data";
            }
        } else {
            $error = "Gagal hapus data pada detailfaktur";
        }
    }
}

if($op == 'edit'){
    $kodebarang = $_GET['kodebarang'];
    $sql1 = "select * from barang where kodebarang = '$kodebarang'";
    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $kodebarang = $r1['kodebarang'];
    $namabarang = $r1['namabarang'];
    $harga = $r1['harga'];
    $stok = $r1['stok'];

    if($kodebarang == ""){
        $error = "Data tidak ditemukan";
    }

}
if(isset($_POST['simpan'])){ //untuk create
    $kodebarang     = $_POST['kodebarang'];
    $namabarang     = $_POST['namabarang'];
    $harga          = $_POST['harga'];
    $stok           = $_POST['stok'];

    if($kodebarang && $namabarang && $harga && $stok){
        if($op == 'edit'){ // unntuk update
            $sql1 ="update barang set kodebarang = '$kodebarang', namabarang = '$namabarang', harga = '$harga', stok = '$stok' where kodebarang = '$kodebarang'";
            $q1 = mysqli_query($koneksi,$sql1);
            if($q1){
                $sukses = "Data berhasil diubah";
            }else{
                $error ="Data gagal diubah";
            }
        }else{ //unutk insert
            $sql1   = "insert into barang(kodebarang,namabarang,harga,stok) values('$kodebarang','$namabarang','$harga','$stok')";
            $q1     = mysqli_query($koneksi,$sql1);
            if($q1){
                $sukses = "Berhasil memasukan data baru";
            }else{
                $error = "Gagal memasukan data baru";
            }
        }
        
    }else{
        $error="Silahkan masukkan data";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        .mx-auto {
            width: 800px
        }

        .card {
            margin-top: 10px;
        }
    </style>

</head>

<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary navbar bg-primary" data-bs-theme="dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="home.php">PT SINAR PELANGI</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
        aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <center>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup" style="padding-right">
          <div class="navbar-nav me-auto">
            <a class="nav-link" aria-current="page" href="home.php">Home</a>
            <a class="nav-link active" href="barang.php">Barang</a>
            <a class="nav-link" href="supplier.php">Supplier</a>
            <a class="nav-link" href="faktur.php">Faktur Barang</a>
            <a class="nav-link" href="detailfaktur.php">Detail Transaksi</a>
            <a class="btn btn-primary" href="index.php" role="button">Logout</a>
          </div>
        </div>
      </center>
    </div>
  </nav>

    <div class="mx-auto">
        <div class="card">
            <div class="card-header">
                Create / Edit Data
            </div>
            <div class="card-body">
                <?php
                if($error){
                ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error?>
                    </div>
                <?php
                }
                ?>

                <?php
                if($sukses){
                ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $sukses?>
                    </div>
                <?php
                }
                ?>
                <form action="" method="POST">
                    <div class="mb-3 row">
                        <label for="kodebarang" class="col-sm-2 col-form-label">Kode Barang</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kodebarang" name="kodebarang" value="<?php echo $kodebarang?> " <?php echo ($op == 'edit') ? 'readonly' : ''; ?>>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="namabarang" class="col-sm-2 col-form-label">Nama Barang</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="namabarang" name="namabarang" value="<?php echo $namabarang?>" >
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="harga" class="col-sm-2 col-form-label">Harga</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="harga" name="harga" value="<?php echo $harga?>">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="stok" class="col-sm-2 col-form-label">Stok</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="stok" name="stok" value="<?php echo $stok?>">
                        </div>
                    </div>
                    <div class="col12">                        
                        <input type="submit" id="simpan" name="simpan" value="Simpan Data" class="btn btn-primary"/>
                        <a href="barang.php?op=add" class="btn btn-success">Refresh data</a>
                    </div>
                    
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header text-white bg-secondary">
                Data Barang
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Kode Barang</th>
                            <th scope="col">Nama Barang</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Aksi</th>
                        </tr>
                        <tbody>
                            <?php
                            $sql2 = "select * from barang order by kodebarang desc";
                            $q2 = mysqli_query($koneksi,$sql2);
                            $urut = 1;
                            while($r2 = mysqli_fetch_array($q2)){
                                $kodebarang = $r2['kodebarang'];
                                $namabarang = $r2['namabarang'];
                                $harga = $r2['harga'];
                                $stok = $r2['stok'];

                                ?>
                                <tr>
                                    <th scope="row"><?php echo $urut++?></th>
                                    <td scope="row"><?php echo $kodebarang?></td>
                                    <td scope="row"><?php echo $namabarang?></td>
                                    <td scope="row"><?php echo $harga?></td>
                                    <td scope="row"><?php echo $stok?></td>
                                    <td scope="row">
                                        <a href="barang.php?op=edit&kodebarang=<?php echo $kodebarang?>"><button type="button" class="btn btn-warning">Edit</button></a>
                                        <a href="barang.php?op=delete&kodebarang=<?php echo $kodebarang?>" onclick="return confirm('Yakin mau hapus data?')"><button type="button" class="btn btn-danger">Delete</button></a>
                                        
                                        
                                    </td>
                                </tr>
                                <?php

                            }
                            ?>
                        </tbody>
                    </thead>
                </table>
            </div>
        </div>
    </div>


</body>

</html>