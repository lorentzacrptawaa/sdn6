

<?php $__env->startSection('title','Pendaftaran - SD Negeri'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
#peta-jarak {
    height: 320px;
    width: 100%;
    border-radius: 0.75rem;
    border: 1px solid #e8d8d8;
    z-index: 0;
}
.peta-info {
    background: #fdf8f6;
    border: 1px solid #e8d8d8;
    border-radius: 0.5rem;
    padding: 0.6rem 0.9rem;
    font-size: 0.85rem;
    color: #7a2e2e;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<section class="pendaftaran-section pb-5">
    <div class="container">

        <!-- Page Header -->
        <div class="text-center pt-4 pb-2 mb-4">
            <p class="text-muted mb-1 small">
                <a href="<?php echo e(route('home')); ?>" class="text-decoration-none text-muted">Beranda</a> / Pendaftaran
            </p>
            <h1 class="fw-bold mb-1" style="color:#9c3b3b; font-size:1.9rem;">Pendaftaran Siswa Baru</h1>
            <p class="text-muted mb-0">Silakan isi formulir berikut untuk mendaftar</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <?php if(session('success')): ?>
                    <div class="alert alert-success shadow-sm rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger shadow-sm rounded-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Terdapat kesalahan pada isian Anda. Mohon periksa kembali data di bawah.
                    </div>
                <?php endif; ?>

                <div class="card border-0 shadow-lg rounded-4 form-card">

                    <div class="card-header text-white text-center py-4 rounded-top-4 form-header">
                        <h3 class="mb-0 fw-bold">
                            <i class="bi bi-pencil-square me-2"></i>
                            Formulir Pendaftaran
                        </h3>
                    </div>

                    <div class="card-body p-4">

                        <form action="<?php echo e(route('pendaftaran.store')); ?>" method="POST" class="row g-4" id="form-pendaftaran">

                            <?php echo csrf_field(); ?>

                            <!-- Nama -->
                            <div class="col-12">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <div class="input-group input-group-modern">
                                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" name="nama" id="nama"
                                           class="form-control <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           placeholder="Masukkan nama lengkap"
                                           value="<?php echo e(old('nama')); ?>" required>
                                </div>
                                <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Nama Orang Tua -->
                            <div class="col-md-6">
                                <label for="nama_orangtua" class="form-label fw-semibold">Nama Orang Tua / Wali</label>
                                <div class="input-group input-group-modern">
                                    <span class="input-group-text"><i class="bi bi-people-fill"></i></span>
                                    <input type="text" name="nama_orangtua" id="nama_orangtua"
                                           class="form-control <?php $__errorArgs = ['nama_orangtua'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           placeholder="Masukkan nama orang tua / wali"
                                           value="<?php echo e(old('nama_orangtua')); ?>" required>
                                </div>
                                <?php $__errorArgs = ['nama_orangtua'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- No HP -->
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label fw-semibold">No. HP Orang Tua / Wali</label>
                                <div class="input-group input-group-modern">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="text" name="no_hp" id="no_hp"
                                           class="form-control <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           placeholder="Contoh : 081234567890"
                                           value="<?php echo e(old('no_hp')); ?>" required>
                                </div>
                                <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="col-md-4">
                                <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                                <div class="input-group input-group-modern">
                                    <span class="input-group-text"><i class="bi bi-calendar-date-fill"></i></span>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                           class="form-control <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           value="<?php echo e(old('tanggal_lahir')); ?>" required>
                                </div>
                                <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Jarak Rumah (hasil klik peta) -->
                            <div class="col-md-4">
                                <label for="jarak_rumah" class="form-label fw-semibold">Jarak Rumah (Km)</label>
                                <div class="input-group input-group-modern">
                                    <span class="input-group-text"><i class="bi bi-signpost-fill"></i></span>
                                    <input type="number" step="0.01" name="jarak_rumah" id="jarak_rumah"
                                           class="form-control <?php $__errorArgs = ['jarak_rumah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           placeholder="Klik di sini untuk buka peta"
                                           value="<?php echo e(old('jarak_rumah')); ?>" readonly required>
                                </div>
                                <?php $__errorArgs = ['jarak_rumah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <small class="text-muted d-block mt-1">
                                    <i class="bi bi-cursor-fill me-1"></i>Klik kotak di atas untuk membuka peta
                                </small>
                            </div>

                            <!-- Tanggal Pendaftaran -->
                            <div class="col-md-4">
                                <label for="tanggal_pendaftaran" class="form-label fw-semibold">Tanggal Pendaftaran</label>
                                <div class="input-group input-group-modern">
                                    <span class="input-group-text"><i class="bi bi-calendar-check-fill"></i></span>
                                    <input type="date" name="tanggal_pendaftaran" id="tanggal_pendaftaran"
                                           class="form-control <?php $__errorArgs = ['tanggal_pendaftaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           value="<?php echo e(old('tanggal_pendaftaran', date('Y-m-d'))); ?>" required>
                                </div>
                                <?php $__errorArgs = ['tanggal_pendaftaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Peta (disembunyikan sampai field Jarak Rumah diklik) -->
                            <div class="col-12 d-none" id="peta-wrapper">
                                <label class="form-label fw-semibold">Lokasi Rumah</label>
                                <div id="peta-jarak"></div>
                                <div class="peta-info mt-2">
                                    <i class="bi bi-info-circle-fill me-1"></i>
                                    Klik titik lokasi rumah Anda di peta. Marker merah menandai lokasi SD Negeri 6 Tondano, marker biru adalah lokasi rumah yang Anda pilih. Jarak akan terisi otomatis.
                                </div>
                                <div id="peta-error" class="text-danger small mt-2 d-none">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i>
                                    Silakan klik lokasi rumah Anda di peta sebelum mendaftar.
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn px-5 py-2 rounded-pill fw-bold shadow-sm btn-daftar">
                                    <i class="bi bi-send-fill me-2"></i>
                                    Daftar Sekarang
                                </button>
                            </div>

                        </form>

                    </div>

                </div>

                <div class="mt-4 text-center text-muted">
                    <p class="small mb-0">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Pastikan semua data yang diisi sudah benar sebelum menekan tombol daftar.
                    </p>
                </div>

            </div>
        </div>

    </div>
</section>

<style>
.form-header {
    background: linear-gradient(135deg, #9c3b3b 0%, #7a2e2e 100%);
}

.form-card {
    border: 1px solid #f1e4e4;
}

.input-group-modern .input-group-text {
    background: #fdf8f6;
    border: 1px solid #e8d8d8;
    border-right: none;
    color: #9c3b3b;
}

.input-group-modern .form-control {
    border: 1px solid #e8d8d8;
    border-left: none;
}

.input-group-modern .form-control:focus {
    border-color: #9c3b3b;
    box-shadow: 0 0 0 0.2rem rgba(156,59,59,0.12);
}

.input-group-modern:focus-within .input-group-text {
    border-color: #9c3b3b;
}

.input-group-modern .form-control[readonly] {
    background-color: #fdf8f6;
    cursor: not-allowed;
}

.btn-daftar {
    background-color: #9c3b3b;
    color: #fff;
    border: none;
    transition: 0.25s ease;
}

.btn-daftar:hover {
    background-color: #7a2e2e;
    color: #fff;
    transform: translateY(-2px);
}
</style>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Titik koordinat SD Negeri 6 Tondano
    var sekolahLat = 1.307192162329441;
    var sekolahLng = 124.91405826009353;

    var inputJarak = document.getElementById('jarak_rumah');
    var petaWrapper = document.getElementById('peta-wrapper');
    var pesanError = document.getElementById('peta-error');
    var map = null;
    var markerRumah = null;

    // Rumus Haversine — jarak garis lurus dalam km
    function hitungJarakKm(lat1, lng1, lat2, lng2) {
        var R = 6371; // radius bumi dalam km
        var dLat = (lat2 - lat1) * Math.PI / 180;
        var dLng = (lng2 - lng1) * Math.PI / 180;
        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLng / 2) * Math.sin(dLng / 2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    function perbaruiJarak(lat, lng) {
        var jarak = hitungJarakKm(sekolahLat, sekolahLng, lat, lng);
        inputJarak.value = jarak.toFixed(2);
        pesanError.classList.add('d-none');
    }

    // Peta baru dibuat sekali, saat field Jarak Rumah pertama kali diklik/difokus
    function bukaPeta() {
        petaWrapper.classList.remove('d-none');

        if (map) {
            // Sudah pernah dibuat sebelumnya, tinggal pastikan ukurannya benar
            map.invalidateSize();
            return;
        }

        map = L.map('peta-jarak').setView([sekolahLat, sekolahLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);

        // Marker sekolah (tetap)
        var iconSekolah = L.icon({
            iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });
        L.marker([sekolahLat, sekolahLng], { icon: iconSekolah })
            .addTo(map)
            .bindPopup('SD Negeri 6 Tondano')
            .openPopup();

        map.on('click', function (e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            if (markerRumah) {
                markerRumah.setLatLng([lat, lng]);
            } else {
                markerRumah = L.marker([lat, lng], { draggable: true }).addTo(map);
                markerRumah.on('dragend', function () {
                    var pos = markerRumah.getLatLng();
                    perbaruiJarak(pos.lat, pos.lng);
                });
            }

            perbaruiJarak(lat, lng);
        });

        // Peta baru dirender saat container-nya masih d-none tadi,
        // jadi ukurannya perlu dihitung ulang setelah ditampilkan
        setTimeout(function () { map.invalidateSize(); }, 100);
    }

    inputJarak.addEventListener('click', bukaPeta);
    inputJarak.addEventListener('focus', bukaPeta);

    // Validasi sebelum submit: pastikan lokasi sudah dipilih
    document.getElementById('form-pendaftaran').addEventListener('submit', function (e) {
        if (!inputJarak.value || parseFloat(inputJarak.value) <= 0) {
            e.preventDefault();
            bukaPeta();
            pesanError.classList.remove('d-none');
            document.getElementById('peta-wrapper').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/pendaftaran/index.blade.php ENDPATH**/ ?>