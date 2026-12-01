@extends('layouts.admin')

@section('title','Edit Jadwal - Admin')

@section('content')
<div class="admin-container container-admin-limit">

    <!-- HERO SECTION -->
    <div class="hero-card mb-5">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="bi bi-calendar-check-fill"></i>
            </div>
            <div>
                <h1 class="hero-title">Edit Jadwal Pelajaran</h1>
                <p class="hero-subtitle mb-0">Perbarui jadwal mengajar dan mata pelajaran</p>
            </div>
        </div>
    </div>

    <!-- ERROR VALIDASI -->
    @if ($errors->any())
        <div class="alert-modern mb-4">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Periksa kembali data Anda</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- FORM EDIT JADWAL -->
    <div class="admin-card">
        <div class="admin-card-header">
            <i class="bi bi-calendar-week"></i>
            <span>Form Edit Jadwal</span>
        </div>

        <div class="admin-card-body admin-form">
            <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- INFO DASAR -->
                <div class="form-section-label">
                    <i class="bi bi-info-circle"></i> Informasi Dasar
                </div>

                <div class="row g-4 mb-2">

                    <!-- Jam -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-clock"></i> Jam
                        </label>
                        <input
                            type="text"
                            name="jam"
                            value="{{ old('jam', $jadwal->jam) }}"
                            class="form-control"
                            placeholder="07.00 - 07.45"
                            required>
                    </div>

                    <!-- Kelas -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-diagram-3"></i> Kelas
                        </label>
                        <input
                            type="text"
                            name="kelas"
                            value="{{ old('kelas', $jadwal->kelas) }}"
                            class="form-control"
                            placeholder="Contoh: 1"
                            required>
                    </div>

                    <!-- Guru -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-person-workspace"></i> Guru
                        </label>
                        <select name="guru_id" class="form-select">
                            <option value="">-- Pilih Guru --</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}"
                                    {{ old('guru_id', $jadwal->guru_id) == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <!-- MATA PELAJARAN PER HARI -->
                <div class="form-section-label mt-3">
                    <i class="bi bi-journal-text"></i> Mata Pelajaran per Hari
                </div>

                <div class="row g-4">
                    @foreach(['senin','selasa','rabu','kamis','jumat'] as $hari)
                        <div class="col-md-4">
                            <label class="form-label">
                                <i class="bi bi-calendar-day"></i> {{ ucfirst($hari) }}
                            </label>
                            <input
                                type="text"
                                name="{{ $hari }}"
                                value="{{ old($hari, $jadwal->$hari) }}"
                                class="form-control"
                                placeholder="Mata Pelajaran">
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 d-flex justify-content-end gap-3 form-actions">
                    <a href="{{ route('admin.jadwal.index') }}" class="admin-btn admin-btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="admin-btn admin-btn-primary">
                        <i class="bi bi-check2-circle"></i> Update Jadwal
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<style>
.admin-container {
    padding: 40px 15px;
    font-family: 'Poppins', sans-serif;
}

.container-admin-limit {
    max-width: 1100px;
    margin: auto;
}

/* ===== HERO ===== */
.hero-card {
    background: #fff;
    border-left: 4px solid #9c3b3b;
    padding: 18px 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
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

/* ===== ALERT ===== */
.alert-modern {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: #fdecec;
    border: 1px solid #f3b8b8;
    color: #8a2b2b;
    padding: 16px 20px;
    border-radius: 14px;
    font-size: 14px;
}
.alert-modern i {
    font-size: 20px;
    margin-top: 2px;
    color: #c0392b;
}
.alert-modern ul { padding-left: 18px; }

/* ===== CARD ===== */
.admin-card {
    border-radius: 18px;
    background: #fff;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.04);
}

.admin-card-header {
    padding: 18px 28px;
    font-weight: 600;
    font-size: 16px;
    background: #9c3b3b;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 10px;
}
.admin-card-header i { font-size: 18px; }

.admin-card-body { padding: 32px 28px; }

/* ===== FORM ===== */
.form-section-label {
    font-size: 12.5px;
    font-weight: 700;
    color: #9c3b3b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 1.5px dashed #f0dcdc;
}

.admin-form label {
    font-weight: 600;
    font-size: 13.5px;
    color: #4a4a4a;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.admin-form label i {
    color: #9c3b3b;
    font-size: 14px;
}

.admin-form .row > div{
    margin-bottom: 20px;
}

.admin-form .form-control,
.admin-form .form-select {
    width: 100%;
    border-radius: 10px;
    padding: 11px 14px;
    border: 1.5px solid #e5e5e5;
    font-size: 14.5px;
    transition: all 0.25s ease;
    background: #fafafa;
}

.admin-form .form-control:focus,
.admin-form .form-select:focus {
    border-color: #9c3b3b;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(156, 59, 59, 0.12);
    outline: none;
}

.admin-form .form-control::placeholder { color: #b3b3b3; }

/* ===== BUTTONS ===== */
.form-actions {
    border-top: 1px solid #f0f0f0;
    padding-top: 24px;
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
    box-shadow: 0 6px 18px rgba(156, 59, 59, 0.4);
}

.admin-btn-secondary {
    background: #f1f1f1;
    color: #555;
}
.admin-btn-secondary:hover {
    background: #e4e4e4;
    color: #333;
    transform: translateY(-2px);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 576px) {
    .admin-card-body { padding: 22px 18px; }
    .form-actions { flex-direction: column; }
    .admin-btn { width: 100%; justify-content: center; }
    .hero-card { padding: 14px 16px; }
}
</style>
@endsection