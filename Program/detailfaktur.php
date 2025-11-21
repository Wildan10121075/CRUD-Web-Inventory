<?php
include "koneksi.php";

$nofaktur = "";
$kodebarang = "";
$kuantum = "";
$total = "";
$sukses     = "";
$error      = "";

if(isset($_GET['op'])){
    $op = $_GET['op'];
}else{
    $op = "";
}
if($op == 'delete'){
    $id = $_GET['id'];
    $sql1 = "delete from detailfaktur where id = '$id'";
    $q1 = mysqli_query($koneksi,$sql1);
    if($q1){
        $sukses = "Berhasil hapus data";
    }else{
        $error = "Gagal hapus data  ";
    }
}
if($op == 'edit'){
    $id = $_GET['id'];
    $sql1 = "select faktur.nofaktur, barang.kodebarang, detailfaktur.kuantum, detailfaktur.total
    from faktur,barang,detailfaktur
    where detailfaktur.nofaktur=faktur.nofaktur AND detailfaktur.kodebarang=barang.kodebarang
    AND detailfaktur.id = $id";

    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $nofaktur = $r1['nofaktur'];
    $kodebarang = $r1['kodebarang'];
    $kuantum = $r1['kuantum'];
    $total = $r1['total'];

    if($id == ""){
        $error = "Data tidak ditemukan";
    }
}
if(isset($_POST['simpan'])){ //untuk create
    $nofaktur     = $_POST['nofaktur'];
    $kodebarang     = $_POST['kodebarang'];
    $kuantum    = $_POST['kuantum'];
    $total     = $_POST['total'];


    if($nofaktur && $kodebarang && $kuantum && $total ){
        if($op == 'edit'){ // unntuk update
            $sql1 ="update detailfaktur set nofaktur = '$nofaktur', kodebarang = '$kodebarang', kuantum = '$kuantum', total = '$total' where id = '$id'";
            $q1 = mysqli_query($koneksi,$sql1);
            if($q1){
                $sukses = "Data berhasil diubah";
            }else{
                $error ="Data gagal diubah";
            }
        }else{ //unutk insert
            $sql1   = "insert into detailfaktur(nofaktur,kodebarang,kuantum,total) values('$nofaktur','$kodebarang','$kuantum','$total')";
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
            <a class="nav-link" href="faktur.php">Faktur Barang</a>
            <a class="nav-link active" href="detailfaktur.php">Detail Transaksi</a>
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
                        <label for="nofakturr" class="col-sm-2 col-form-label">No Faktur</label>
                        <div class="col-sm-10">
                        <select class="form-select" id="nofaktur" name="nofaktur">
                        <?php
                            $sql_faktur = "SELECT nofaktur, kodesupplier, tanggal, jumlah FROM faktur";
                            $result_faktur = mysqli_query($koneksi, $sql_faktur);

                            while ($row_faktur = mysqli_fetch_assoc($result_faktur)) {
                            $selected = ($row_faktur['nofaktur'] == $nofaktur) ? 'selected' : '';
                            echo "<option value='{$row_faktur['nofaktur']}' {$selected}>{$row_faktur['nofaktur']}</option>";
                        }
                        ?>
                        </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="kodebarang" class="col-sm-2 col-form-label">Kode Barang</label>
                        <div class="col-sm-10">
                        <select class="form-select" id="kodebarang" name="kodebarang">
                        <?php
                            $sql_barang = "SELECT kodebarang, namabarang FROM barang";
                            $result_barang = mysqli_query($koneksi, $sql_barang);

                            while ($row_barang = mysqli_fetch_assoc($result_barang)) {
                            $selected = ($row_barang['kodebarang'] == $kodebarang) ? 'selected' : '';
                            echo "<option value='{$row_barang['kodebarang']}' {$selected}>{$row_barang['kodebarang']}</option>";
                        }
                        ?>
                        </select>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="kuantum" class="col-sm-2 col-form-label">Kuantum</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kuantum" name="kuantum" value="<?php echo $kuantum?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="total" class="col-sm-2 col-form-label">Total</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="total" name="total" value="<?php echo $total?>">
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
                            <th scope="col">Kode Barang</th>
                            <th scope="col">Kuantum</th>
                            <th scope="col">Total</th>
                        </tr>
                        <tbody>
                            <?php
                            $sql2 = "select * from detailfaktur order by id desc";
                            $q2 = mysqli_query($koneksi,$sql2);
                            $urut = 1;
                            while($r2 = mysqli_fetch_array($q2)){
                                $nofaktur = $r2['nofaktur'];
                                $kodebarang = $r2['kodebarang'];
                                $kuantum = $r2['kuantum'];
                                $total = $r2['total'];


                                ?>
                                <tr>
                                    <th scope="row"><?php echo $urut++?></th>
                                    <td scope="row"><?php echo $nofaktur?></td>
                                    <td scope="row"><?php echo $kodebarang?></td>
                                    <td scope="row"><?php echo $kuantum?></td>
                                    <td scope="row"><?php echo $total?></td>
                                    <td scope="row">
                                    <a href="detailfaktur.php?op=edit&id=<?php echo $r2['id']?>"><button type="button" class="btn btn-warning">Edit</button></a>
                                    <a href="detailfaktur.php?op=delete&id=<?php echo $r2['id']?>" onclick="return confirm('Yakin mau hapus data?')"><button type="button" class="btn btn-danger">Delete</button></a>
                                        
                                        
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