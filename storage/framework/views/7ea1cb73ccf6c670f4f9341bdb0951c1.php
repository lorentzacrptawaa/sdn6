

<?php $__env->startSection('title', 'Galeri'); ?>

<?php $__env->startSection('content'); ?>

<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-images"></i>
            </div>
            <div>
                <h1 class="hero-title">Kelola Galeri</h1>
                <p class="hero-subtitle mb-0">Dokumentasi foto kegiatan SD Negeri</p>
            </div>
        </div>
        <a href="<?php echo e(route('admin.galery.create')); ?>" class="hero-btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Foto
        </a>
    </div>

    <!-- NOTIFIKASI SUCCESS -->
    <?php if(session('success')): ?>
        <div class="alert-modern alert-success-modern mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <!-- SEARCH BOX -->
    <?php if($galeries->count() > 0): ?>
    <div class="search-box mb-4">
        <i class="bi bi-search search-icon"></i>
        <input
            type="text"
            id="searchGaleri"
            class="search-input"
            placeholder="Cari judul foto..."
            autocomplete="off">
        <button type="button" id="clearSearch" class="clear-search" style="display:none;">
            <i class="bi bi-x-circle-fill"></i>
        </button>
    </div>
    <?php endif; ?>

    <?php if($galeries->isEmpty()): ?>
        <!-- EMPTY STATE -->
        <div class="empty-state">
            <i class="bi bi-image"></i>
            <p>Belum ada foto di galeri.</p>
            <a href="<?php echo e(route('admin.galery.create')); ?>" class="admin-btn admin-btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Foto Pertama
            </a>
        </div>
    <?php else: ?>
        <!-- GRID GALERI -->
        <div class="gallery-grid" id="galeriGrid">
            <?php $__currentLoopData = $galeries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="gallery-card" data-judul="<?php echo e(strtolower($item->judul)); ?>">
                    <div class="gallery-thumb-wrap">
                        <img src="<?php echo e(asset('uploads/galery/'.$item->gambar)); ?>"
                             class="gallery-thumb" alt="<?php echo e($item->judul); ?>">
                        <div class="gallery-overlay">
                            <a href="<?php echo e(route('admin.galery.edit', $item->id)); ?>" class="overlay-btn overlay-edit" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="<?php echo e(route('admin.galery.destroy', $item->id)); ?>"
                                  method="POST"
                                  onsubmit="return confirm('Hapus foto ini?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="overlay-btn overlay-delete" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="gallery-info">
                        <h3 class="gallery-title"><?php echo e($item->judul); ?></h3>
                        <p class="gallery-desc"><?php echo e(Str::limit($item->deskripsi, 70)); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- PESAN TIDAK DITEMUKAN -->
        <div id="noResult" class="empty-state" style="display:none;">
            <i class="bi bi-search"></i>
            <p>Tidak ada foto dengan judul tersebut.</p>
        </div>
    <?php endif; ?>

</div>

<style>
.admin-container {
    padding: 40px 15px;
    font-family: 'Poppins', sans-serif;
}
.container-admin-limit {
    max-width: 1200px;
    margin: auto;
}

/* ===== HERO ===== */
.hero-card {
    background: #fff;
    border-left: 4px solid #9c3b3b;
    padding: 18px 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 32px;
}
.hero-left {
    display: flex;
    align-items: center;
    gap: 14px;
}
.hero-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    background: rgba(156, 59, 59, 0.1);
    color: #9c3b3b;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}
.hero-title {
    font-weight: 700;
    font-size: 19px;
    color: #2c2c2c;
    margin-bottom: 2px;
}
.hero-subtitle {
    font-size: 13px;
    color: #888;
}
.hero-btn-add {
    background: #9c3b3b;
    color: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: 0.25s;
    box-shadow: 0 4px 12px rgba(156,59,59,0.25);
}
.hero-btn-add:hover {
    background: #7a2e2e;
    color: #fff;
    transform: translateY(-2px);
}

/* ===== ALERT ===== */
.alert-modern {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
}
.alert-success-modern {
    background: #eafaf1;
    border: 1px solid #a9e5c1;
    color: #1e7e46;
}
.alert-success-modern i { font-size: 18px; }

/* ===== SEARCH BOX ===== */
.search-box {
    position: relative;
    display: flex;
    align-items: center;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    padding: 4px 16px;
    margin-bottom: 32px;
}
.search-icon {
    color: #9c3b3b;
    font-size: 16px;
    margin-right: 10px;
}
.search-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 12px 4px;
    font-size: 14.5px;
    background: transparent;
    color: #333;
}
.search-input::placeholder { color: #aaa; }
.clear-search {
    background: none;
    border: none;
    color: #bbb;
    font-size: 17px;
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    transition: 0.2s;
}
.clear-search:hover { color: #9c3b3b; }

/* ===== EMPTY STATE ===== */
.empty-state {
    background: #fff;
    border-radius: 16px;
    padding: 60px 20px;
    text-align: center;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}
.empty-state i {
    font-size: 42px;
    color: #ccc;
    margin-bottom: 12px;
    display: block;
}
.empty-state p {
    color: #888;
    margin-bottom: 18px;
}
.admin-btn {
    border: none;
    padding: 11px 26px;
    font-weight: 600;
    font-size: 14.5px;
    border-radius: 10px;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}
.admin-btn-primary {
    background: #9c3b3b;
    color: #fff;
    box-shadow: 0 4px 14px rgba(156, 59, 59, 0.3);
}
.admin-btn-primary:hover {
    background: #7a2e2e;
    color: #fff;
    transform: translateY(-2px);
}

/* ===== GRID GALERI ===== */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
}

.gallery-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.04);
    transition: all 0.25s ease;
}
.gallery-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(156,59,59,0.14);
}

.gallery-thumb-wrap {
    position: relative;
    width: 100%;
    height: 170px;
    overflow: hidden;
    background: #f5f5f5;
}
.gallery-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}
.gallery-card:hover .gallery-thumb {
    transform: scale(1.06);
}

.gallery-overlay {
    position: absolute;
    inset: 0;
    background: rgba(20, 10, 10, 0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    opacity: 0;
    transition: opacity 0.25s ease;
}
.gallery-card:hover .gallery-overlay {
    opacity: 1;
}

.overlay-btn {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    color: #fff;
    cursor: pointer;
    transition: 0.2s;
    transform: translateY(6px);
}
.gallery-card:hover .overlay-btn {
    transform: translateY(0);
}
.overlay-edit { background: #c98a3b; }
.overlay-edit:hover { background: #a86e28; color: #fff; }
.overlay-delete { background: #9c3b3b; }
.overlay-delete:hover { background: #7a2e2e; }

.gallery-info {
    padding: 14px 16px;
}
.gallery-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #2c2c2c;
    margin: 0 0 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.gallery-desc {
    font-size: 12.5px;
    color: #888;
    margin: 0;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .hero-card { flex-direction: column; align-items: flex-start; }
    .hero-btn-add { width: 100%; justify-content: center; }
    .gallery-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 14px; }
    .gallery-thumb-wrap { height: 130px; }
    /* Tampilkan tombol aksi permanen di mobile karena tidak ada hover */
    .gallery-overlay { opacity: 1; background: rgba(20,10,10,0.25); position: static; height: 0; padding: 0; }
}
@media (max-width: 480px) {
    .gallery-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchGaleri');
    if (!searchInput) return;

    const clearBtn = document.getElementById('clearSearch');
    const noResult = document.getElementById('noResult');
    const cards = document.querySelectorAll('#galeriGrid .gallery-card');

    function filterGaleri() {
        const keyword = searchInput.value.toLowerCase().trim();
        clearBtn.style.display = keyword ? 'flex' : 'none';

        let totalVisible = 0;

        cards.forEach(function (card) {
            const judul = card.getAttribute('data-judul') || '';
            const isMatch = judul.includes(keyword);
            card.style.display = isMatch ? '' : 'none';
            if (isMatch) totalVisible++;
        });

        noResult.style.display = (keyword && totalVisible === 0) ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterGaleri);
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        filterGaleri();
        searchInput.focus();
    });
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Riset\sdn\resources\views/admin/galery/index.blade.php ENDPATH**/ ?>