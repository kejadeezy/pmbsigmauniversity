<?php
session_start();

if (!isset($_SESSION['sesi'])) {
    echo "<script>
        alert('Silahkan Login Terlebih Dahulu!');
        window.location = '../auth/login.php';
    </script>";
    exit;
}

include __DIR__ . '/../auth/koneksi.php';

$id_siswa = $_SESSION['sesi'];

// Cek apakah sudah pernah mendaftar
$cek = mysqli_query($db, "SELECT id FROM pendaftaran WHERE id_user='$id_siswa' LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Kamu sudah pernah mengisi formulir pendaftaran.');
        window.location='status.php';
    </script>";
    exit;
}

$header = "Pendaftaran";
include '../header.php';
?>

<link href="/webusk/styles/user/pendaftaran.css" rel="stylesheet">

<div class="registration-wrapper py-5">
    <div class="container-fluid px-md-5">
        <div class="form-container-wide mx-auto">
            <div class="form-card p-4 p-md-5 position-relative overflow-hidden">
                <div class="form-circle-bg"></div>

                <div class="text-center mb-5 position-relative z-1">
                    <span class="badge bg-soft-cyan text-cyan px-3 py-2 rounded-pill mb-3 shadow-sm">
                        <i class="bi bi-pencil-square me-1"></i> PMB ONLINE 2026
                    </span>
                    <h2 class="form-title fw-bold">Formulir Pendaftaran Mahasiswa Baru</h2>
                    <p class="form-subtitle">Lengkapi data di bawah ini. Pastikan layar Anda cukup lebar untuk tampilan maksimal.</p>
                </div>

                <form method="post" action="../proses/proses_pendaftaran.php" id="formMaba" class="position-relative z-1">
                    <input type="hidden" name="id_user" value="<?= htmlspecialchars($id_siswa) ?>">

                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="group-box p-4 rounded-4 h-100">
                                <h6 class="group-title mb-4"><i class="bi bi-person-circle me-2"></i>Data Identitas</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control" name="nama" placeholder="Nama sesuai ijazah" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">NISN</label>
                                        <input type="number" class="form-control" name="nisn" placeholder="10 Digit NISN" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jenis Kelamin</label>
                                        <select name="kelamin" class="form-select" required>
                                            <option value="" disabled selected>Pilih</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Program Studi Tujuan</label>
                                    <select name="jurusan" class="form-select" required>
                                        <option value="" disabled selected>Pilih Jurusan</option>
                                        <option>Sistem Informasi</option>
                                        <option>Akuntansi</option>
                                        <option>Ilmu Politik</option>
                                        <option>Sastra Inggris</option>
                                    </select>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">Asal Sekolah</label>
                                    <input type="text" class="form-control" name="asal" placeholder="SMA/SMK/MA Asal" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="group-box p-4 rounded-4 h-100">
                                <h6 class="group-title mb-4"><i class="bi bi-geo-alt-fill me-2"></i>Domisili & Kelahiran</h6>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Provinsi</label>
                                        <select id="provinsi" class="form-select" required>
                                            <option value="" disabled selected>Pilih Provinsi</option>
                                            <option value="DKI Jakarta">DKI Jakarta</option>
                                            <option value="Jawa Barat">Jawa Barat</option>
                                            <option value="Jawa Tengah">Jawa Tengah</option>
                                            <option value="Jawa Timur">Jawa Timur</option>
                                            <option value="Banten">Banten</option>
                                            <option value="DI Yogyakarta">DI Yogyakarta</option>
                                            <option value="Bali">Bali</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Kota Lahir</label>
                                        <input type="text" class="form-control" name="tempat" id="kota" list="listKota" placeholder="Ketik Kota" required>
                                        <datalist id="listKota"></datalist>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tanggal" required>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea class="form-control" name="alamat" rows="4" placeholder="Jalan, No Rumah, RT/RW, Kec, Kab" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="confirmation-box p-3 rounded-3 d-flex align-items-center">
                                <input class="form-check-input me-3" type="checkbox" id="cekKonfirmasi">
                                <label class="form-check-label small fw-bold" for="cekKonfirmasi">
                                    Saya menyatakan bahwa data yang saya kirimkan adalah benar dan dapat dipertanggungjawabkan.
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4 align-items-center">
                        <div class="col-md-8 text-center text-md-start">
                            <p class="text-muted small mb-3 mb-md-0">
                                <i class="bi bi-shield-check text-success me-1"></i> 
                                Tombol simpan akan aktif secara otomatis setelah Anda memberikan centang konfirmasi.
                            </p>
                        </div>
                        <div class="col-md-4 text-center text-md-end">
                            <button type="submit" name="simpan" id="btnSubmit" class="btn-sigma-submit px-5 py-3 shadow" disabled>
                                Simpan Pendaftaran <i class="bi bi-cloud-arrow-up-fill ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Data Datalist Kota
    const dataKota = {
        "DKI Jakarta": ["Jakarta Pusat","Jakarta Barat","Jakarta Timur","Jakarta Selatan","Jakarta Utara"],
        "Jawa Barat": ["Bandung","Bekasi","Depok","Bogor","Cimahi"],
        "Jawa Tengah": ["Semarang","Solo","Magelang","Salatiga"],
        "Jawa Timur": ["Surabaya","Malang","Kediri","Jember"],
        "Banten": ["Tangerang","Serang","Cilegon"],
        "DI Yogyakarta": ["Yogyakarta","Sleman","Bantul"],
        "Bali": ["Denpasar","Singaraja"]
    };

    const provinsi = document.getElementById("provinsi");
    const datalist = document.getElementById("listKota");

    provinsi.addEventListener("change", function () {
        datalist.innerHTML = "";
        const kota = dataKota[this.value] || [];
        kota.forEach(k => {
            const opt = document.createElement("option");
            opt.value = k;
            datalist.appendChild(opt);
        });
    });

    // 2. Logika Button Simpan (Enable/Disable)
    const checkbox = document.getElementById('cekKonfirmasi');
    const btnSubmit = document.getElementById('btnSubmit');

    checkbox.addEventListener('change', function() {
        btnSubmit.disabled = !this.checked;
    });
</script>

<?php include '../footer.php'; ?>