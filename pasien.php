<?php
// Inisialisasi variabel
$nama = '';
$alamat = '';
$no_hp = '';

// Proses hapus
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $hapus = mysqli_query($mysqli, "DELETE FROM pasien WHERE id='" . $_GET['id'] . "'");
    echo "<script>alert('Data berhasil dihapus'); window.location.href='index.php?page=pasien';</script>";
}

// Proses simpan
if (isset($_POST['simpan'])) {
    if (isset($_POST['id'])) {
        // Update
        $update = mysqli_query($mysqli, "UPDATE pasien SET nama='" . $_POST['nama'] . "', alamat='" . $_POST['alamat'] . "', no_hp='" . $_POST['no_hp'] . "' WHERE id='" . $_POST['id'] . "'");
    } else {
        // Insert
        $insert = mysqli_query($mysqli, "INSERT INTO pasien (nama, alamat, no_hp) VALUES ('" . $_POST['nama'] . "', '" . $_POST['alamat'] . "', '" . $_POST['no_hp'] . "')");
    }
}
// Mengambil data untuk proses Ubah (Edit)
if (isset($_GET['id'])) {
    $ambil = mysqli_query($mysqli, "SELECT * FROM pasien WHERE id='" . $_GET['id'] . "'");
    while ($row = mysqli_fetch_array($ambil)) {
        $nama = $row['nama'];
        $alamat = $row['alamat'];
        $no_hp = $row['no_hp'];
    }
}
?>

<form class="form row" method="POST" action="">
    <?php if (isset($_GET['id'])) { ?>
        <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
    <?php } ?>

    <div class="col">
        <label for="inputNama" class="form-label fw-bold">Nama</label>
        <input type="text" class="form-control" name="nama" id="inputNama" placeholder="Nama Pasien" value="<?php echo $nama ?>" required>
    </div>
    <div class="col">
        <label for="inputAlamat" class="form-label fw-bold">Alamat</label>
        <input type="text" class="form-control" name="alamat" id="inputAlamat" placeholder="Alamat Pasien" value="<?php echo $alamat ?>" required>
    </div>
    <div class="col mb-2">
        <label for="inputNoHp" class="form-label fw-bold">No HP</label>
        <input type="text" class="form-control" name="no_hp" id="inputNoHp" placeholder="No HP" value="<?php echo $no_hp ?>" required>
    </div>
    <div class="col d-flex align-items-end mb-2">
        <button type="submit" class="btn btn-primary rounded-pill px-3" name="simpan">Simpan</button>
    </div>
</form>

<br>

<table class="table table-hover">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nama</th>
            <th scope="col">Alamat</th>
            <th scope="col">No HP</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Query untuk menampilkan semua data pasien
        $result = mysqli_query($mysqli, "SELECT * FROM pasien");
        $no = 1;
        while ($data = mysqli_fetch_array($result)) {
        ?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $data['nama'] ?></td>
                <td><?php echo $data['alamat'] ?></td>
                <td><?php echo $data['no_hp'] ?></td>
                <td>
                    <a class="btn btn-success rounded-pill px-3 btn-sm" href="index.php?page=pasien&id=<?php echo $data['id'] ?>">Ubah</a>
                    <a class="btn btn-danger rounded-pill px-3 btn-sm" href="index.php?page=pasien&id=<?php echo $data['id'] ?>&aksi=hapus">Hapus</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
