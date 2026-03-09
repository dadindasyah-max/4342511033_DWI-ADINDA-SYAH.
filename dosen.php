<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dosen</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  
</head>
<body>
<div class="container mt-5">
<h3 class="text-center">DAFTAR DATA DOSEN</h3>
<button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Dosen</button>
<br><br>

<table class="table table-bordered">
<tr>
    <th>NIDN</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Jabatan</th>
</tr>

<?php
$query = mysqli_query($koneksi, "SELECT * FROM dosen");
while($data = mysqli_fetch_array($query)){
?>
<tr>
    <td><?php echo $data['nidn']; ?></td>
    <td><?php echo $data['nama']; ?></td>
    <td><?php echo $data['alamat']; ?></td>
    <td><?php echo $data['jabatan']; ?></td>
</tr>
<?php } ?>
</table>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Tambah Data Dosen</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="tambah_dosen.php" method="POST">
<div class="modal-body">
    <label>NIDN</label>
    <input type="text" name="nidn" class="form-control" required>

    <label>Nama</label>
    <input type="text" name="nama" class="form-control" required>

    <label>Alamat</label>
    <input type="text" name="alamat" class="form-control" required>

    <label>Jabatan</label>
    <input type="text" name="jabatan" class="form-control" required>
</div>

<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>
</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>