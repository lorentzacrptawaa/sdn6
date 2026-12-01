@extends('layouts.app')

@section('title','Data Guru - SD Negeri')

@section('content')

<div class="guru-section pb-5">
    <div class="container" style="max-width: 1100px; margin:auto;">

        <!-- Compact Breadcrumb Header -->
        <div class="guru-header mb-4">
            <p class="text-muted mb-1 small">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a>
                <i class="bi bi-chevron-right mx-1" style="font-size:0.65rem;"></i>
                Guru
            </p>
            <div class="d-flex align-items-center gap-2">
                <div class="guru-icon-badge">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div>
                    <h1 class="fw-bold mb-0" style="color:#9c3b3b; font-size:1.7rem;">Data Guru</h1>
                    <p class="text-muted small mb-0">Daftar guru aktif di SD Negeri 6 Tondano</p>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="guru-toolbar-card d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <span class="guru-count-badge">
                <i class="bi bi-people-fill me-1"></i>
                {{ $gurus->count() }} Guru
            </span>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="cariGuru" class="form-control" placeholder="Cari nama guru...">
            </div>
        </div>

        <div class="row g-4" id="guruList">
            @forelse($gurus as $guru)
                <div class="col-lg-4 col-md-6 col-12 guru-item">
                    <div class="card shadow-sm h-100 text-center border-0 guru-card">
                        <div class="guru-card-accent"></div>

                        <div class="pt-4 pb-4 px-3">
                            <img src="{{ $guru->gambar ? asset('storage/'.$guru->gambar) : asset('images/default.jpg') }}"
                                 class="card-img-top rounded-circle mx-auto shadow-sm guru-foto"
                                 style="width:120px; height:120px; object-fit:cover;"
                                 alt="{{ $guru->nama }}">

                            <div class="card-body mt-2 p-0">
                                <h5 class="card-title fw-bold nama-guru mb-2">{{ $guru->nama }}</h5>
                                <span class="nip-badge">
                                    <i class="bi bi-card-text"></i>
                                    NIP. {{ $guru->nip }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state text-center py-5">
                        <i class="bi bi-person-x"></i>
                        <p class="mb-0 mt-2">Belum ada data guru</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div id="noResult" class="empty-state text-center py-5 d-none">
            <i class="bi bi-search"></i>
            <p class="mb-0 mt-2">Guru tidak ditemukan</p>
        </div>

    </div>
</div>

{{-- ==============================
   🎨 STYLE KHUSUS HALAMAN GURU
================================ --}}
<style>
.guru-section, .guru-section * {
    font-family: 'Poppins', sans-serif;
}

.guru-icon-badge {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #9c3b3b, #7a2e2e);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

/* Toolbar */
.guru-toolbar-card {
    background: #fff;
    border: 1px solid #f1e4e4;
    border-radius: 14px;
    padding: 14px 18px;
    box-shadow: 0 3px 10px rgba(156,59,59,0.05);
}

.guru-count-badge {
    background: #fdf8f6;
    border: 1px solid #f1e4e4;
    color: #9c3b3b;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 6px 14px;
    border-radius: 999px;
    white-space: nowrap;
}

/* Card */
.guru-card {
    border-radius: 16px;
    transition: 0.3s ease;
    background: #ffffff;
    border: 1px solid #f1e4e4;
    overflow: hidden;
    position: relative;
}

.guru-card-accent {
    height: 5px;
    width: 100%;
    background: linear-gradient(90deg, #9c3b3b, #c98a3b);
}

.guru-card:hover {
    transform: translateY(-5px);
    background: #fdf5f5;
    box-shadow: 0 8px 20px rgba(156,59,59,0.15) !important;
}

.guru-foto {
    border: 3px solid #fdf8f6;
    outline: 2px solid #f1e4e4;
    outline-offset: 2px;
}

.card-title.nama-guru {
    font-size: 1.15rem;
    color: #9c3b3b;
    line-height: 1.35;
}

.nip-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fdf8f6;
    border: 1px solid #f1e4e4;
    color: #7a2e2e;
    font-size: 0.82rem;
    font-weight: 500;
    padding: 4px 12px;
    border-radius: 999px;
}

/* Search box */
.search-box {
    position: relative;
    min-width: 240px;
}

.search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #b08a8a;
}

.search-box input {
    padding-left: 38px;
    border-radius: 999px;
    border: 1px solid #e8d8d8;
    background: #fdf8f6;
    width: 100%;
}

.search-box input:focus {
    border-color: #9c3b3b;
    box-shadow: 0 0 0 0.2rem rgba(156,59,59,0.12);
}

/* Empty state */
.empty-state {
    color: #b98f8f;
    background: #fff;
    border: 1px dashed #f1e4e4;
    border-radius: 16px;
}

.empty-state i {
    font-size: 2.2rem;
}

@media (max-width: 767px) {
    .search-box {
        min-width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('cariGuru');
    const noResult = document.getElementById('noResult');
    if (!input) return;

    input.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        document.querySelectorAll('.guru-item').forEach(function (item) {
            const nama = item.querySelector('.nama-guru').textContent.toLowerCase();
            const match = nama.includes(keyword);
            item.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });

        noResult.classList.toggle('d-none', visibleCount !== 0);
    });
});
</script>

@endsection