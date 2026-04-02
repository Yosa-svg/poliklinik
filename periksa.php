<?php
// Inisialisasi variabel untuk menampung data saat proses Ubah (Edit)
$id_pasien = '';
$id_dokter = '';
$tgl_periksa = '';
$catatan = '';

if (isset($_GET['id'])) {
    $ambil = mysqli_query($mysqli, "SELECT * FROM periksa WHERE id='" . $_GET['id'] . "'");
    while ($row = mysqli_fetch_array($ambil)) {
        $id_pasien = $row['id_pasien'];
        $id_dokter = $row['id_dokter'];
        $catatan = $row['catatan'];
        // Format waktu dari database (YYYY-MM-DD HH:MM:SS) harus diubah 
        // ke format (YYYY-MM-DDTHH:MM) agar terbaca oleh input datetime-local HTML
        $tgl_periksa = date('Y-m-d\TH:i', strtotime($row['tgl_periksa']));
    }
}
?>

<form method="POST" action="">
    <?php if (isset($_GET['id'])) { ?>
        <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
    <?php } ?>

    <div class="mb-3">
        <label for="inputPasien" class="form-label fw-bold">Pasien</label>
        <select class="form-control" name="id_pasien" id="inputPasien" required>
            <option value="">Pilih Pasien...</option>
            <?php
            $pasien = mysqli_query($mysqli, "SELECT * FROM pasien");
            while ($data = mysqli_fetch_array($pasien)) {
                $selected = ($data['id'] == $id_pasien) ? 'selected="selected"' : '';
            ?>
                <option value="<?php echo $data['id'] ?>" <?php echo $selected ?>><?php echo $data['nama'] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="inputDokter" class="form-label fw-bold">Dokter</label>
        <select class="form-control" name="id_dokter" id="inputDokter" required>
            <option value="">Pilih Dokter...</option>
            <?php
            $dokter = mysqli_query($mysqli, "SELECT * FROM dokter");
            while ($data = mysqli_fetch_array($dokter)) {
                $selected = ($data['id'] == $id_dokter) ? 'selected="selected"' : '';
            ?>
                <option value="<?php echo $data['id'] ?>" <?php echo $selected ?>><?php echo $data['nama'] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="inputTanggal" class="form-label fw-bold">Tanggal Periksa</label>
        <input type="datetime-local" class="form-control" name="tgl_periksa" id="inputTanggal" value="<?php echo $tgl_periksa ?>" required>
    </div>

    <div class="mb-3">
        <label for="inputCatatan" class="form-label fw-bold">Catatan</label>
        <input type="text" class="form-control" name="catatan" id="inputCatatan" placeholder="Keluhan / Catatan" value="<?php echo $catatan ?>" required>
    </div>

    <div class="mb-4">
        <button type="submit" class="btn btn-primary rounded-pill px-4" name="simpan">Simpan</button>
    </div>
</form>
<hr>
<br>

<table class="table table-hover">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Pasien</th>
            <th scope="col">Dokter</th>
            <th scope="col">Tanggal Periksa</th>
            <th scope="col">Catatan</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Query LEFT JOIN
        $result = mysqli_query($mysqli, "SELECT pr.*,d.nama as 'nama_dokter', p.nama as 'nama_pasien' FROM periksa pr LEFT JOIN dokter d ON (pr.id_dokter=d.id) LEFT JOIN pasien p ON (pr.id_pasien=p.id) ORDER BY pr.tgl_periksa DESC");
        $no = 1;
        while ($data = mysqli_fetch_array($result)) {
        ?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $data['nama_pasien'] ?></td>
                <td><?php echo $data['nama_dokter'] ?></td>
                <td><?php echo $data['tgl_periksa'] ?></td>
                <td><?php echo $data['catatan'] ?></td>
                <td>
                    <a class="btn btn-success rounded-pill px-3 btn-sm" href="index.php?page=periksa&id=<?php echo $data['id'] ?>">Ubah</a>
                    <a class="btn btn-danger rounded-pill px-3 btn-sm" href="index.php?page=periksa&id=<?php echo $data['id'] ?>&aksi=hapus">Hapus</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>

<?php
// Blok proses simpan/ubah
if (isset($_POST['simpan'])) {
    if (isset($_POST['id'])) {
        $ubah = mysqli_query($mysqli, "UPDATE periksa SET 
                                        id_pasien = '" . $_POST['id_pasien'] . "',
                                        id_dokter = '" . $_POST['id_dokter'] . "',
                                        tgl_periksa = '" . $_POST['tgl_periksa'] . "',
                                        catatan = '" . $_POST['catatan'] . "'
                                        WHERE
                                        id = '" . $_POST['id'] . "'");
    } else {
        $tambah = mysqli_query($mysqli, "INSERT INTO periksa(id_pasien,id_dokter,tgl_periksa,catatan) 
                                        VALUES ( 
                                            '" . $_POST['id_pasien'] . "',
                                            '" . $_POST['id_dokter'] . "',
                                            '" . $_POST['tgl_periksa'] . "',
                                            '" . $_POST['catatan'] . "'
                                            )");
    }
    echo "<script>document.location='index.php?page=periksa';</script>";
}

if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'hapus') {
        $hapus = mysqli_query($mysqli, "DELETE FROM periksa WHERE id = '" . $_GET['id'] . "'");
    }
    echo "<script>document.location='index.php?page=periksa';</script>";
}
?>