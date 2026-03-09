<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pegawai</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  
</head>
<body>
<div class="container mt-5">
<h3 class="text-center">DAFTAR DATA PEGAWAI</h3>
<button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Pegawai</button>
<br><br>

<table class="table table-bordered">
<tr>
    <th>NIK</th>
    <th>Nama</th>
    <th>Bagian</th>
</tr>

<?php
$query = mysqli_query($koneksi, "SELECT * FROM pegawai");
while($data = mysqli_fetch_array($query)){
?>
<tr>
    <td><?php echo $data['nik']; ?></td>
    <td><?php echo $data['nama']; ?></td>
    <td><?php echo $data['bagian']; ?></td>
</tr>
<?php } ?>
</table>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Tambah Data Pegawai</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="tambah_pegawai.php" method="POST">
<div class="modal-body">
    <label>NIP</label>
    <input type="text" name="nik" class="form-control" required>

    <label>Nama</label>
    <input type="text" name="nama" class="form-control" required>

    <label>Bagian</label>
    <input type="text" name="bagian" class="form-control" required>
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