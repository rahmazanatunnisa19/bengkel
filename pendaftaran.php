<?php
include 'db.php';

if(isset($_POST['submit'])){

    $id_service = $_POST['id_service'];
    $nama       = $_POST['nama'];
    $alamat     = $_POST['alamat'];
    $no_tlp     = $_POST['no_tlp'];

    mysqli_query($koneksi, "INSERT INTO pendaftaran
    (id_service, nama, alamat, no_tlp)
    VALUES
    ('$id_service','$nama','$alamat','$no_tlp')");

    echo "<script>alert('Berhasil daftar service!')</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Service</title>
    <link rel="stylesheet" href="pendaftaran.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="form-box">
        <h2>Pendaftaran Service</h2>
        <form method="POST">
            <select name="id_service" required>
                <option value="">Pilih Service</option>
                <?php
                $service = mysqli_query($koneksi, "SELECT * FROM service");
                while($s = mysqli_fetch_array($service)){
                    echo "
                        <option value='$s[id_service]'>
                            $s[jenis_service]
                        </option>";
                        }
                        ?>
            </select>
            <input 
            type="text" name="nama" placeholder="Nama" required>
            <input 
            type="text" name="alamat" placeholder="Alamat" required>
            <input 
            type="text" name="no_tlp" placeholder="No HP" required>

            <button type="submit" name="submit">Daftar</button>
        </form>
    </div>
</div>

</body>
</html>