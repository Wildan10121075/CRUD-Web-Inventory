<?php
include "koneksi.php";

$kodesupplier = "";
$namasupplier = "";
$sukses     = "";
$error      = "";

if(isset($_GET['op'])){
    $op = $_GET['op'];
}else{
    $op = "";
}
if ($op == 'delete') {
    $kodesupplier = $_GET['kodesupplier'];

    // Cek apakah ada data di detailfaktur yang terkait dengan barang yang akan dihapus
    $cek_faktur = "SELECT COUNT(*) as count FROM faktur WHERE kodesupplier = '$kodesupplier'";
    $result_cek = mysqli_query($koneksi, $cek_faktur);

    if ($result_cek) {
        $row_cek = mysqli_fetch_assoc($result_cek);

        if ($row_cek['count'] > 0) {
            $error = "Tidak dapat menghapus barang karena masih terdapat transaksi pada detail faktur.";
        } else {
            // Hapus data dari tabel faktur yang terkait
            $hapus_faktur = "DELETE FROM faktur WHERE kodesupplier = '$kodesupplier'";
            $result_hapus = mysqli_query($koneksi, $hapus_faktur);

            if ($result_hapus) {
                // Hapus data dari tabel barang
                $hapus_barang = "DELETE FROM supplier WHERE kodesupplier = '$kodesupplier'";
                $result_hapus_barang = mysqli_query($koneksi, $hapus_barang);

                if ($result_hapus_barang) {
                    $sukses = "Berhasil hapus data";
                } else {
                    $error = "Gagal hapus data pada tabel barang";
                }
            } else {
                $error = "Gagal hapus data pada tabel faktur";
            }
        }
    } else {
        $error = "Gagal melakukan pengecekan data pada tabel faktur";
    }
}
if($op == 'edit'){
    $kodesupplier = $_GET['kodesupplier'];
    $sql1 = "select * from supplier where kodesupplier = '$kodesupplier'";
    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $kodesupplier = $r1['kodesupplier'];
    $namasupplier = $r1['namasupplier'];

    if($kodesupplier == ""){
        $error = "Data tidak ditemukan";
    }

}
if(isset($_POST['simpan'])){ //untuk create
    $kodesupplier     = $_POST['kodesupplier'];
    $namasupplier     = $_POST['namasupplier'];

    if($kodesupplier && $namasupplier ){
        if($op == 'edit'){ // unntuk update
            $sql1 ="update supplier set kodesupplier = '$kodesupplier', namasupplier = '$namasupplier' where kodesupplier = '$kodesupplier'";
            $q1 = mysqli_query($koneksi,$sql1);
            if($q1){
                $sukses = "Data berhasil diubah";
            }else{
                $error ="Data gagal diubah";
            }
        }else{ //unutk insert
            $sql1   = "insert into supplier(kodesupplier,namasupplier) values('$kodesupplier','$namasupplier')";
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
            <a class="nav-link active" href="supplier.php">Supplier</a>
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
                        <label for="kodesupplier" class="col-sm-2 col-form-label">Kode Supplier</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kodesupplier" name="kodesupplier" value="<?php echo $kodesupplier ?>" <?php echo ($op == 'edit') ? 'readonly' : ''; ?>>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="namasupplier" class="col-sm-2 col-form-label">Nama Supplier</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="namasupplier" name="namasupplier" value="<?php echo $namasupplier?>">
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
                            <th scope="col">Kode Supplier</th>
                            <th scope="col">Nama Supplier</th>
                        </tr>
                        <tbody>
                            <?php
                            $sql2 = "select * from supplier order by kodesupplier desc";
                            $q2 = mysqli_query($koneksi,$sql2);
                            $urut = 1;
                            while($r2 = mysqli_fetch_array($q2)){
                                $kodesupplier = $r2['kodesupplier'];
                                $namasupplier = $r2['namasupplier'];


                                ?>
                                <tr>
                                    <th scope="row"><?php echo $urut++?></th>
                                    <td scope="row"><?php echo $kodesupplier?></td>
                                    <td scope="row"><?php echo $namasupplier?></td>
                                    <td scope="row">
                                        <a href="supplier.php?op=edit&kodesupplier=<?php echo $kodesupplier ?>"><button type="button" class="btn btn-warning">Edit</button></a>
                                        <a href="supplier.php?op=delete&kodesupplier=<?php echo $kodesupplier?>" onclick="return confirm('Yakin mau hapus data?')"><button type="button" class="btn btn-danger">Delete</button></a>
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