@extends('layouts.admin')

@section('title','Kelola Jadwal - Admin')

@section('content')
<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-calendar-week-fill"></i>
            </div>
            <div>
                <h1 class="hero-title">Kelola Jadwal Pelajaran</h1>
                <p class="hero-subtitle mb-0">Manajemen jadwal mengajar SD Negeri</p>
            </div>
        </div>
        <a href="{{ route('admin.jadwal.create') }}" class="hero-btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal
        </a>
    </div>

    <!-- NOTIFIKASI SUCCESS -->
    @if(session('success'))
        <div class="alert-modern alert-success-modern mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- SEARCH BOX -->
    <div class="search-box mb-4">
        <i class="bi bi-search search-icon"></i>
        <input
            type="text"
            id="searchJadwal"
            class="search-input"
            placeholder="Cari kelas atau nama guru..."
            autocomplete="off">
        <button type="button" id="clearSearch" class="clear-search" style="display:none;">
            <i class="bi bi-x-circle-fill"></i>
        </button>
    </div>

    <!-- =========================
         TABEL DATA JADWAL
    ========================== -->
    <div class="admin-card">
        <div class="admin-card-header">
            <i class="bi bi-table"></i>
            <span>Daftar Jadwal Pelajaran</span>
            <span class="header-count">{{ $jadwals->count() }} jadwal</span>
        </div>

        <div class="admin-card-body admin-table">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th style="width: 110px;">Jam</th>
                            <th style="width: 70px;">Kelas</th>
                            <th class="text-start" style="width: 160px;">Guru</th>
                            <th>Senin</th>
                            <th>Selasa</th>
                            <th>Rabu</th>
                            <th>Kamis</th>
                            <th>Jumat</th>
                            <th style="width: 100px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="jadwalTableBody">
                        @forelse($jadwals as $index => $jadwal)
                            <tr data-kelas="{{ strtolower($jadwal->kelas) }}" data-guru="{{ strtolower($jadwal->guru->nama ?? '') }}">
                                <td class="col-no">{{ $index + 1 }}</td>
                                <td>
                                    <span class="jam-badge">{{ $jadwal->jam }}</span>
                                </td>
                                <td>
                                    <span class="kelas-badge">{{ $jadwal->kelas }}</span>
                                </td>
                                <td class="text-start">
                                        <span class="guru-name-text">{{ $jadwal->guru->nama ?? '-' }}</span>
                                </td>
                                <td>
                                    @if($jadwal->senin)
                                        <span class="mapel-pill">{{ $jadwal->senin }}</span>
                                    @else
                                        <span class="mapel-empty">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($jadwal->selasa)
                                        <span class="mapel-pill">{{ $jadwal->selasa }}</span>
                                    @else
                                        <span class="mapel-empty">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($jadwal->rabu)
                                        <span class="mapel-pill">{{ $jadwal->rabu }}</span>
                                    @else
                                        <span class="mapel-empty">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($jadwal->kamis)
                                        <span class="mapel-pill">{{ $jadwal->kamis }}</span>
                                    @else
                                        <span class="mapel-empty">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($jadwal->jumat)
                                        <span class="mapel-pill">{{ $jadwal->jumat }}</span>
                                    @else
                                        <span class="mapel-empty">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="aksi-group">
                                        <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn-edit" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST" class="aksi-form" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    <div class="empty-state-inline">
                                        <i class="bi bi-inbox"></i>
                                        <p class="mb-0">Belum ada data jadwal.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PESAN TIDAK DITEMUKAN -->
            <div id="noResult" class="empty-state-inline" style="display:none;">
                <i class="bi bi-search"></i>
                <p class="mb-0">Tidak ada jadwal dengan kelas/guru tersebut.</p>
            </div>
        </div>
    </div>

</div>

{{-- ==============================
   🎨 STYLE KHUSUS HALAMAN JADWAL
================================ --}}
<style>
.admin-container {
    padding: 40px 15px;
    font-family: 'Poppins', sans-serif;
}
.container-admin-limit {
    max-width: 1300px;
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

/* ===== CARD ===== */
.admin-card {
    border-radius: 16px;
    background: #fff;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.04);
}
.admin-card-header {
    padding: 16px 24px;
    font-weight: 700;
    background: linear-gradient(135deg, #9c3b3b, #7a2e2e);
    color: #fff;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.header-count {
    margin-left: auto;
    background: rgba(255,255,255,0.18);
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 12.5px;
    font-weight: 600;
}
.admin-card-body { padding: 20px; }

/* ===== TABEL ===== */
.admin-table table {
    border-collapse: separate;
    border-spacing: 0;
}
.admin-table table thead th {
    background: #fbeaea;
    padding: 12px 10px;
    font-weight: 700;
    font-size: 11.5px;
    color: #9c3b3b;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border: none;
    text-align: center;
    white-space: nowrap;
}
.admin-table table thead th:first-child { border-radius: 10px 0 0 10px; }
.admin-table table thead th:last-child { border-radius: 0 10px 10px 0; }

.admin-table td {
    padding: 10px;
    vertical-align: middle;
    font-size: 13.5px;
    text-align: center;
    color: #444;
    height: 58px;
}
.admin-table tbody tr {
    border-bottom: 1px solid #f2eeee;
    transition: background 0.15s ease;
}
.admin-table tbody tr:last-child { border-bottom: none; }
.admin-table tbody tr:nth-child(even) { background: #fcf8f8; }
.admin-table tbody tr:hover { background: #fbeaea; }

.col-no {
    color: #b3b3b3;
    font-weight: 600;
    font-size: 12.5px;
}

.jam-badge {
    display: inline-block;
    background: #f5f5f5;
    color: #555;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 6px;
    white-space: nowrap;
}

.kelas-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 28px;
    background: rgba(156, 59, 59, 0.1);
    color: #9c3b3b;
    font-weight: 700;
    font-size: 13px;
    border-radius: 8px;
    padding: 0 8px;
}

.guru-name-text {
    font-weight: 500;
    color: #333;
    font-size: 13px;
}

.mapel-pill {
    display: inline-block;
    background: #eef6ee;
    color: #2e7d4f;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 20px;
    max-width: 110px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.mapel-empty {
    color: #ccc;
    font-size: 13px;
}

/* AKSI */
.aksi-group {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}
.aksi-form { display: inline-flex; margin: 0; }
.btn-edit,
.btn-delete {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    color: #fff;
    border: none;
    font-size: 12px;
    transition: 0.25s;
    cursor: pointer;
}
.btn-edit { background: #c98a3b; }
.btn-edit:hover { background: #a86e28; transform: translateY(-2px); }
.btn-delete { background: #9c3b3b; }
.btn-delete:hover { background: #7a2e2e; transform: translateY(-2px); }

/* EMPTY / NO RESULT */
.empty-state-inline {
    text-align: center;
    padding: 40px 20px;
}
.empty-state-inline i {
    font-size: 34px;
    color: #ccc;
    margin-bottom: 10px;
    display: block;
}
.empty-state-inline p {
    color: #888;
    font-size: 14px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .hero-card { flex-direction: column; align-items: flex-start; }
    .hero-btn-add { width: 100%; justify-content: center; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchJadwal');
    const clearBtn = document.getElementById('clearSearch');
    const noResult = document.getElementById('noResult');
    const rows = document.querySelectorAll('#jadwalTableBody tr[data-kelas]');

    function filterJadwal() {
        const keyword = searchInput.value.toLowerCase().trim();
        clearBtn.style.display = keyword ? 'flex' : 'none';

        let totalVisible = 0;

        rows.forEach(function (row) {
            const kelas = row.getAttribute('data-kelas') || '';
            const guru = row.getAttribute('data-guru') || '';
            const isMatch = kelas.includes(keyword) || guru.includes(keyword);

            if (isMatch) {
                row.style.display = '';
                totalVisible++;
            } else {
                row.style.display = 'none';
            }
        });

        noResult.style.display = (keyword && totalVisible === 0 && rows.length > 0) ? 'block' : 'none';
    }

    if (rows.length > 0) {
        searchInput.addEventListener('input', filterJadwal);
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            filterJadwal();
            searchInput.focus();
        });
    }
});
</script>
@endsection