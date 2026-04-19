<?php
include 'konektor.php';

$nama = $_POST['nama_lengkap'] ?? '';
$nisn = $_POST['nisn'] ?? '';
$tempat_lahir = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$jk = $_POST['jk'] ?? '';
$agama = $_POST['agama'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$hp_siswa = $_POST['hp_siswa'] ?? '';
$email_siswa = $_POST['email_siswa'] ?? '';

$asal = $_POST['asal_sekolah'] ?? '';
$tahun_lulus = $_POST['tahun_lulus'] ?? '';
$nilai_ujian = $_POST['nilai_ujian'] ?? '';

$jurusan = $_POST['jurusan'] ?? '';
$ekstra = $_POST['ekstra'] ?? [];
$ekstra_text = implode(", ", $ekstra);

$nama_ayah = $_POST['nama_ayah'] ?? '';
$pekerjaan_ayah = $_POST['pekerjaan_ayah'] ?? '';
$nama_ibu = $_POST['nama_ibu'] ?? '';
$pekerjaan_ibu = $_POST['pekerjaan_ibu'] ?? '';
$hp_ortu = $_POST['hp_ortu'] ?? '';

$query = mysqli_query($conn, "SELECT MAX(id) as max_id FROM pendaftaran");
$data = mysqli_fetch_assoc($query);

$id_terakhir = $data['max_id'];
$id_baru = $id_terakhir + 1;

$no_pendaftaran = "MURID-" . str_pad($id_baru, 3, "0", STR_PAD_LEFT);

$sql = "INSERT INTO pendaftaran (
no_pendaftaran,
nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jk, agama, alamat, hp_siswa, email_siswa,
asal_sekolah, tahun_lulus, nilai_ujian,
jurusan, ekstra,
nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, hp_ortu,
tanggal_daftar
)

VALUES (
'$no_pendaftaran',
'$nama','$nisn','$tempat_lahir','$tanggal_lahir','$jk','$agama','$alamat','$hp_siswa','$email_siswa',
'$asal','$tahun_lulus','$nilai_ujian',
'$jurusan','$ekstra_text',
'$nama_ayah','$pekerjaan_ayah','$nama_ibu','$pekerjaan_ibu','$hp_ortu',
CURDATE()
)";

mysqli_query($conn, $sql);

$tanggal_daftar = date("d-m-Y");
$tanggal_pengumuman = date("d-m-Y", strtotime("+7 days"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Pendaftaran SPMB</title>
    <link rel="stylesheet" href="proses.css">
    <link rel="shortcut icon" href="esemkita.jpg" type="image/x-icon">
</head>

<body class="fade-in">

    <div class="header">
        <img
            src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/Logo_of_Ministry_of_Education_and_Culture_of_Republic_of_Indonesia.svg/250px-Logo_of_Ministry_of_Education_and_Culture_of_Republic_of_Indonesia.svg.png">
        <h1>SPMB SMK NEGERI 1 BOYOLANGU</h1>
        <img src="esemkita.jpg">
    </div>

    <div class="line"></div>

    <div class="container">

        <h2>A. DATA SISWA</h2>
        <table>
            <tr>
                <td>Nama Lengkap</td>
                <td><?php echo $nama; ?></td>
            </tr>
            <tr>
                <td>NISN</td>
                <td><?php echo $nisn; ?></td>
            </tr>
            <tr>
                <td>Tempat Lahir</td>
                <td><?php echo $tempat_lahir; ?></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td><?php echo $tanggal_lahir; ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td><?php echo $jk; ?></td>
            </tr>
            <tr>
                <td>Agama</td>
                <td><?php echo $agama; ?></td>
            </tr>
            <tr>
                <td>Alamat Lengkap</td>
                <td><?php echo $alamat; ?></td>
            </tr>
            <tr>
                <td>Nomor HP Siswa</td>
                <td><?php echo $hp_siswa; ?></td>
            </tr>
            <tr>
                <td>Email Siswa</td>
                <td><?php echo $email_siswa; ?></td>
            </tr>
            <tr>
                <td>Nomor Pendaftaran</td>
                <td><?php echo $no_pendaftaran; ?></td>
            </tr>
        </table>

        <h2>B. DATA SEKOLAH ASAL</h2>
        <table>
            <tr>
                <td>Asal Sekolah</td>
                <td><?php echo $asal; ?></td>
            </tr>
            <tr>
                <td>Tahun Lulus</td>
                <td><?php echo $tahun_lulus; ?></td>
            </tr>
            <tr>
                <td>Rata-rata Nilai Ujian</td>
                <td><?php echo $nilai_ujian; ?></td>
            </tr>
        </table>

        <h2>C. JURUSAN & EKSTRAKURIKULER</h2>
        <table>
            <tr>
                <td>Jurusan Dipilih</td>
                <td><?php echo $jurusan; ?></td>
            </tr>
            <tr>
                <td>Ekstrakurikuler</td>
                <td><?php echo $ekstra_text; ?></td>
            </tr>
        </table>

        <h2>D. DATA ORANG TUA</h2>
        <table>
            <tr>
                <td>Nama Ayah</td>
                <td><?php echo $nama_ayah; ?></td>
            </tr>
            <tr>
                <td>Pekerjaan Ayah</td>
                <td><?php echo $pekerjaan_ayah; ?></td>
            </tr>
            <tr>
                <td>Nama Ibu</td>
                <td><?php echo $nama_ibu; ?></td>
            </tr>
            <tr>
                <td>Pekerjaan Ibu</td>
                <td><?php echo $pekerjaan_ibu; ?></td>
            </tr>
            <tr>
                <td>Nomor HP Orang Tua</td>
                <td><?php echo $hp_ortu; ?></td>
            </tr>
        </table>

        <h2>INFORMASI PENGUMUMAN</h2>
        <table>
            <tr>
                <td>Tanggal Pendaftaran</td>
                <td><?php echo $tanggal_daftar; ?></td>
            </tr>
            <tr>
                <td>Pengumuman Seleksi</td>
                <td><?php echo $tanggal_pengumuman; ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>Data masih dalam tahap seleksi</td>
            </tr>
        </table>

        <div class="center">
            <a href="Form.html"><button>Kembali</button></a>
        </div>

    </div>

</body>

</html>