<?php
include "koneksi.php";

$nofaktur = "";
$kodesupplier = "";
$tanggal = "";
$jumlah = "";
$sukses     = "";
$error      = "";

if(isset($_GET['op'])){
    $op = $_GET['op'];
}else{
    $op = "";
}
if($op == 'delete'){
    $nofaktur = $_GET['nofaktur'];
    $sql1 = "delete from faktur where nofaktur = '$nofaktur'";
    $q1 = mysqli_query($koneksi,$sql1);
    if($q1){
        $sukses = "Berhasil hapus data";
    }else{
        $error = "Gagal hapus data  ";
    }
}
if($op == 'edit'){
    $nofaktur = $_GET['nofaktur'];
    $sql1 = "SELECT f.*, s.namasupplier FROM faktur f JOIN supplier s ON f.kodesupplier = s.kodesupplier WHERE f.nofaktur = '$nofaktur'";
    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $nofaktur = $r1['nofaktur'];
    $kodesupplier = $r1['kodesupplier'];
    $tanggal = $r1['tanggal'];
    $jumlah = $r1['jumlah'];

    if($nofaktur == ""){
        $error = "Data tidak ditemukan";
    }

}
if(isset($_POST['simpan'])){ //untuk create
    $nofaktur     = $_POST['nofaktur'];
    $kodesupplier     = $_POST['kodesupplier'];
    $tanggal    = $_POST['tanggal'];
    $jumlah     = $_POST['jumlah'];


    if($nofaktur && $kodesupplier && $tanggal && $jumlah ){
        if($op == 'edit'){ // unntuk update
            $sql1 ="update faktur set nofaktur = '$nofaktur', kodesupplier = '$kodesupplier', tanggal = '$tanggal', jumlah = '$jumlah' where nofaktur = '$nofaktur'";
            $q1 = mysqli_query($koneksi,$sql1);
            if($q1){
                $sukses = "Data berhasil diubah";
            }else{
                $error ="Data gagal diubah";
            }
        }else{ //unutk insert
            $sql1   = "insert into faktur(nofaktur,kodesupplier,tanggal,jumlah) values('$nofaktur','$kodesupplier','$tanggal','$jumlah')";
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
            <a class="nav-link" href="barang.php">Barang</a>
            <a class="nav-link" href="supplier.php">Supplier</a>
            <a class="nav-link active" href="faktur.php">Faktur Barang</a>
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
                        <label for="nofaktur" class="col-sm-2 col-form-label">No Faktur</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nofaktur" name="nofaktur" value="<?php echo $nofaktur?>" <?php echo ($op == 'edit') ? 'readonly' : ''; ?>>
                        </div>
                    </div>
                    <div class="mb-3 row">
                         <label for="kodesupplier" class="col-sm-2 col-form-label">Kode Supplier</label>
                        <div class="col-sm-10">
                        <select class="form-select" id="kodesupplier" name="kodesupplier">
                             <?php
                                $sql_supplier = "SELECT kodesupplier, namasupplier FROM supplier";
                                 $result_supplier = mysqli_query($koneksi, $sql_supplier);

                                 while ($row_supplier = mysqli_fetch_assoc($result_supplier)) {
                                $selected = ($row_supplier['kodesupplier'] == $kodesupplier) ? 'selected' : '';
                                echo "<option value='{$row_supplier['kodesupplier']}' {$selected}>{$row_supplier['kodesupplier']}</option>";
                                }
                            ?>
                        </select>
                        </div>
                        </div>
                    <div class="mb-3 row">
                        <label for="tanggal" class="col-sm-2 col-form-label">Tanggal</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo $tanggal?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="jumlah" class="col-sm-2 col-form-label">Jumlah</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="jumlah" name="jumlah" value="<?php echo $jumlah?>">
                        </div>
                    </div>

                    <div class="col12">
                        <input type="submit" id="simpan" name="simpan" value="Simpan Data" class="btn btn-primary"/>
                        <a href="supplier.php?op=add" class="btn btn-success">Refresh Data</a>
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
                            <th scope="col">No Faktur</th>
                            <th scope="col">Kode Supplier</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Jumlah</th>
                        </tr>
                        <tbody>
                            <?php
                            $sql2 = "select * from faktur order by nofaktur desc";
                            $q2 = mysqli_query($koneksi,$sql2);
                            $urut = 1;
                            while($r2 = mysqli_fetch_array($q2)){
                                $nofaktur = $r2['nofaktur'];
                                $kodesupplier = $r2['kodesupplier'];
                                $tanggal = $r2['tanggal'];
                                $jumlah = $r2['jumlah'];


                                ?>
                                <tr>
                                    <th scope="row"><?php echo $urut++?></th>
                                    <td scope="row"><?php echo $nofaktur?></td>
                                    <td scope="row"><?php echo $kodesupplier?></td>
                                    <td scope="row"><?php echo $tanggal?></td>
                                    <td scope="row"><?php echo $jumlah?></td>
                                    <td scope="row">
                                        <a href="faktur.php?op=edit&nofaktur=<?php echo $nofaktur?>"><button type="button" class="btn btn-warning">Edit</button></a>
                                        <a href="faktur.php?op=delete&nofaktur=<?php echo $nofaktur?>" onclick="return confirm('Yakin mau hapus data?')"><button type="button" class="btn btn-danger">Delete</button></a>
                                        
                                        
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