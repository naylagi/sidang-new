<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 12px; }
        .table th { background: #F5DEB3; color: #8B4513; }
        .nav-tabs .nav-link.active { border-bottom: 3px solid #A0522D; color: #A0522D; font-weight: 600; }
        .nav-tabs .nav-link { color: #6c757d; }
        .mutu-badge { font-size: 1.1rem; padding: 6px 14px; border-radius: 8px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dosen.dashboard') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Detail Mahasiswa
            </a>
            <a href="{{ route('dosen.dashboard') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </nav>

    <div class="container mt-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Biodata Mahasiswa -->
        <div class="card mb-4" style="background: linear-gradient(135deg, #A0522D 0%, #D2B48C 100%); color: white;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <div style="width:64px;height:64px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;">
                            {{ strtoupper(substr($mahasiswa->name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="col">
                        <h4 class="mb-1">{{ $mahasiswa->name }}</h4>
                        <div class="row g-3 mt-0">
                            <div class="col-auto"><i class="bi bi-person-badge me-1"></i>NIM: <strong>{{ $mahasiswa->nim ?? '-' }}</strong></div>
                            <div class="col-auto"><i class="bi bi-mortarboard me-1"></i>Prodi: <strong>{{ $mahasiswa->prodi == 'IF' ? 'Teknik Informatika' : ($mahasiswa->prodi == 'SI' ? 'Sistem Informasi' : ($mahasiswa->prodi ?? '-')) }}</strong></div>
                            <div class="col-auto"><i class="bi bi-layers me-1"></i>Semester: <strong>{{ $mahasiswa->semester ?? '-' }}</strong></div>
                            <div class="col-auto"><i class="bi bi-calendar me-1"></i>Angkatan: <strong>{{ $mahasiswa->nim ? '20'.substr($mahasiswa->nim, 0, 2) : '-' }}</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs: KP / Proposal / Skripsi / Jadwal -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link {{ $kpData ? 'active' : '' }}" href="#kp" data-bs-toggle="tab">
                    <i class="bi bi-briefcase me-1"></i>Kerja Praktik
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ !$kpData && $proposalData ? 'active' : '' }}" href="#proposal" data-bs-toggle="tab">
                    <i class="bi bi-file-text me-1"></i>Proposal
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ !$kpData && !$proposalData && $skripsiData ? 'active' : '' }}" href="#skripsi" data-bs-toggle="tab">
                    <i class="bi bi-book me-1"></i>Skripsi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#jadwal" data-bs-toggle="tab">
                    <i class="bi bi-calendar-check me-1"></i>Jadwal Sidang
                </a>
            </li>
        </ul>

        <div class="tab-content">

            {{-- ===== TAB KP ===== --}}
            <div class="tab-pane fade {{ $kpData ? 'show active' : '' }}" id="kp">
                @if($kpData)
                    @php
                        $kpAssignment = \App\Models\PengujiAssignment::where('penguji_id', auth()->id())
                            ->where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'kp')->first();
                        $kpNilai = \App\Models\PenilaianSidang::where('penguji_id', auth()->id())
                            ->where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'kp')->first();
                        $allKpNilai = \App\Models\PenilaianSidang::where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'kp')->get();
                    @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Info KP</h6></div>
                                <div class="card-body">
                                    <p class="mb-2"><strong>Judul:</strong> {{ $kpData->judul }}</p>
                                    <p class="mb-2"><strong>Dosen Pembimbing:</strong> {{ $kpData->dosen_pembimbing }}</p>
                                    <p class="mb-2"><strong>Tempat KP:</strong> {{ $kpData->tempat_kp ?? '-' }}</p>
                                    <p class="mb-2"><strong>Durasi:</strong> {{ $kpData->durasi ?? '-' }}</p>
                                    <p class="mb-0"><strong>Status:</strong>
                                        <span class="badge bg-{{ $kpData->status == 'diterima' ? 'success' : ($kpData->status == 'menunggu' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($kpData->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @include('dosen.partials.rekap-nilai', ['allNilai' => $allKpNilai, 'jenis' => 'KP'])
                        </div>
                    </div>

                    @if($kpAssignment)
                    <div class="card mb-4">
                        <div class="card-header" style="background:#F5DEB3;">
                            <h6 class="mb-0" style="color:#8B4513;"><i class="bi bi-star me-2"></i>Form Penilaian KP — Posisi Anda: <span class="badge bg-primary">{{ $kpAssignment->posisi == 'penguji_1' ? 'Penguji 1' : 'Penguji 2' }}</span></h6>
                        </div>
                        <div class="card-body">
                            @include('dosen.partials.form-penilaian', ['jenis' => 'kp', 'existing' => $kpNilai, 'mahasiswaId' => $mahasiswa->id])
                        </div>
                    </div>
                    @endif

                    <div class="card">
                        <div class="card-header"><h6 class="mb-0"><i class="bi bi-file-check me-2"></i>Dokumen KP</h6></div>
                        <div class="card-body">
                            @include('dosen.partials.dokumen-table', ['docs' => $kpData->documentVerifications])
                        </div>
                    </div>
                @else
                    <div class="text-center py-5"><i class="bi bi-briefcase text-muted" style="font-size:4rem;"></i><p class="text-muted mt-3">Belum ada data KP</p></div>
                @endif
            </div>

            {{-- ===== TAB PROPOSAL ===== --}}
            <div class="tab-pane fade {{ !$kpData && $proposalData ? 'show active' : '' }}" id="proposal">
                @if($proposalData)
                    @php
                        $propAssignment = \App\Models\PengujiAssignment::where('penguji_id', auth()->id())
                            ->where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'proposal')->first();
                        $propNilai = \App\Models\PenilaianSidang::where('penguji_id', auth()->id())
                            ->where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'proposal')->first();
                        $allPropNilai = \App\Models\PenilaianSidang::where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'proposal')->get();
                    @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Info Proposal</h6></div>
                                <div class="card-body">
                                    <p class="mb-2"><strong>Judul:</strong> {{ $proposalData->judul }}</p>
                                    <p class="mb-2"><strong>Dosen Pembimbing:</strong> {{ $proposalData->dosen_pembimbing }}</p>
                                    <p class="mb-2"><strong>Bidang Penelitian:</strong> {{ $proposalData->bidang_penelitian ?? '-' }}</p>
                                    <p class="mb-0"><strong>Status:</strong>
                                        <span class="badge bg-{{ $proposalData->status == 'diterima' ? 'success' : ($proposalData->status == 'menunggu' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($proposalData->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @include('dosen.partials.rekap-nilai', ['allNilai' => $allPropNilai, 'jenis' => 'Proposal'])
                        </div>
                    </div>

                    @if($propAssignment)
                    <div class="card mb-4">
                        <div class="card-header" style="background:#F5DEB3;">
                            @php $posisiLabel = $propAssignment->posisi == 'penguji_1' ? 'Penguji 1' : ($propAssignment->posisi == 'penguji_2' ? 'Penguji 2' : 'Ketua Penguji'); @endphp
                            <h6 class="mb-0" style="color:#8B4513;"><i class="bi bi-star me-2"></i>Form Penilaian Proposal — Posisi Anda: <span class="badge bg-primary">{{ $posisiLabel }}</span></h6>
                        </div>
                        <div class="card-body">
                            @include('dosen.partials.form-penilaian', ['jenis' => 'proposal', 'existing' => $propNilai, 'mahasiswaId' => $mahasiswa->id])
                        </div>
                    </div>
                    @endif

                    <div class="card">
                        <div class="card-header"><h6 class="mb-0"><i class="bi bi-file-check me-2"></i>Dokumen Proposal</h6></div>
                        <div class="card-body">
                            @include('dosen.partials.dokumen-table', ['docs' => $proposalData->documentVerifications])
                        </div>
                    </div>
                @else
                    <div class="text-center py-5"><i class="bi bi-file-text text-muted" style="font-size:4rem;"></i><p class="text-muted mt-3">Belum ada data Proposal</p></div>
                @endif
            </div>

            {{-- ===== TAB SKRIPSI ===== --}}
            <div class="tab-pane fade {{ !$kpData && !$proposalData && $skripsiData ? 'show active' : '' }}" id="skripsi">
                @if($skripsiData)
                    @php
                        $skripsiAssignment = \App\Models\PengujiAssignment::where('penguji_id', auth()->id())
                            ->where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'skripsi')->first();
                        $skripsiNilai = \App\Models\PenilaianSidang::where('penguji_id', auth()->id())
                            ->where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'skripsi')->first();
                        $allSkripsiNilai = \App\Models\PenilaianSidang::where('mahasiswa_id', $mahasiswa->id)
                            ->where('jenis_sidang', 'skripsi')->get();
                    @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Info Skripsi</h6></div>
                                <div class="card-body">
                                    <p class="mb-2"><strong>Judul:</strong> {{ $skripsiData->judul }}</p>
                                    <p class="mb-2"><strong>Dosen Pembimbing 1:</strong> {{ $skripsiData->dosen_pembimbing }}</p>
                                    <p class="mb-2"><strong>Dosen Pembimbing 2:</strong> {{ $skripsiData->dosen_pembimbing_2 ?? '-' }}</p>
                                    <p class="mb-2"><strong>Progress:</strong> {{ $skripsiData->progress ?? '-' }}</p>
                                    <p class="mb-0"><strong>Status:</strong>
                                        <span class="badge bg-{{ $skripsiData->status == 'diterima' ? 'success' : ($skripsiData->status == 'menunggu' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($skripsiData->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @include('dosen.partials.rekap-nilai', ['allNilai' => $allSkripsiNilai, 'jenis' => 'Skripsi'])
                        </div>
                    </div>

                    @if($skripsiAssignment)
                    <div class="card mb-4">
                        <div class="card-header" style="background:#F5DEB3;">
                            @php $posisiLabel = $skripsiAssignment->posisi == 'penguji_1' ? 'Penguji 1' : ($skripsiAssignment->posisi == 'penguji_2' ? 'Penguji 2' : 'Ketua Penguji'); @endphp
                            <h6 class="mb-0" style="color:#8B4513;"><i class="bi bi-star me-2"></i>Form Penilaian Skripsi — Posisi Anda: <span class="badge bg-primary">{{ $posisiLabel }}</span></h6>
                        </div>
                        <div class="card-body">
                            @include('dosen.partials.form-penilaian', ['jenis' => 'skripsi', 'existing' => $skripsiNilai, 'mahasiswaId' => $mahasiswa->id])
                        </div>
                    </div>
                    @endif

                    <div class="card">
                        <div class="card-header"><h6 class="mb-0"><i class="bi bi-file-check me-2"></i>Dokumen Skripsi</h6></div>
                        <div class="card-body">
                            @include('dosen.partials.dokumen-table', ['docs' => $skripsiData->documentVerifications])
                        </div>
                    </div>
                @else
                    <div class="text-center py-5"><i class="bi bi-book text-muted" style="font-size:4rem;"></i><p class="text-muted mt-3">Belum ada data Skripsi</p></div>
                @endif
            </div>

            {{-- ===== TAB JADWAL ===== --}}
            <div class="tab-pane fade" id="jadwal">
                <div class="card">
                    <div class="card-header"><h6 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Jadwal Sidang</h6></div>
                    <div class="card-body">
                        @php
                            $jadwalIndividual = \App\Models\JadwalIndividual::where('mahasiswa_id', $mahasiswa->id)->latest()->first();
                        @endphp
                        @if($jadwalIndividual)
                            <div class="alert border-0" style="background: rgba(160,82,45,0.08); border-left: 4px solid #A0522D !important;">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <small class="text-muted d-block">Tanggal</small>
                                        <strong>{{ $jadwalIndividual->tanggal->format('d F Y') }}</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted d-block">Waktu</small>
                                        <strong>{{ $jadwalIndividual->jam }}</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted d-block">Ruangan</small>
                                        <strong>{{ $jadwalIndividual->ruang }}</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted d-block">Dosen Pembimbing</small>
                                        <strong>{{ $jadwalIndividual->dosen_pembimbing ?? '-' }}</strong>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-calendar-x text-muted" style="font-size:4rem;"></i>
                                <p class="text-muted mt-3">Belum ada jadwal sidang yang ditetapkan</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal File Preview -->
    <div class="modal fade" id="filePreviewModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewTitle">Preview Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center" id="previewContent"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Live hitung rata-rata saat input nilai
        document.querySelectorAll('.nilai-input').forEach(input => {
            input.addEventListener('input', function() {
                const form = this.closest('form');
                const inputs = form.querySelectorAll('.nilai-input');
                let sum = 0, count = 0;
                inputs.forEach(i => { if (i.value !== '') { sum += parseFloat(i.value); count++; } });
                const avg = count === inputs.length ? (sum / count).toFixed(1) : '-';
                const avgEl = form.querySelector('.avg-display');
                const mutuEl = form.querySelector('.mutu-display');
                if (avgEl) avgEl.textContent = avg !== '-' ? avg : '-';
                if (mutuEl && avg !== '-') {
                    const n = parseFloat(avg);
                    let huruf, angka, cls;
                    if (n >= 80)      { huruf='A'; angka=4; cls='bg-success'; }
                    else if (n >= 69) { huruf='B'; angka=3; cls='bg-primary'; }
                    else if (n >= 56) { huruf='C'; angka=2; cls='bg-warning text-dark'; }
                    else if (n >= 45) { huruf='D'; angka=1; cls='bg-orange'; }
                    else              { huruf='E'; angka=0; cls='bg-danger'; }
                    mutuEl.innerHTML = `<span class="badge ${cls} mutu-badge">${huruf} (${angka})</span>`;
                }
            });
        });

        function previewFile(fileUrl, fileName, fileExtension) {
            const modal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
            document.getElementById('previewTitle').textContent = fileName;
            const content = document.getElementById('previewContent');
            content.innerHTML = '<div class="py-4"><i class="bi bi-hourglass-split fs-1 text-muted"></i></div>';
            modal.show();
            const imgExts = ['jpg','jpeg','png','gif','bmp','tiff'];
            if (imgExts.includes(fileExtension.toLowerCase())) {
                content.innerHTML = `<img src="${fileUrl}" class="img-fluid" style="max-height:70vh;border-radius:8px;">`;
            } else if (fileExtension.toLowerCase() === 'pdf') {
                content.innerHTML = `<iframe src="${fileUrl}" style="width:100%;height:70vh;border:none;border-radius:8px;"></iframe>`;
            } else {
                content.innerHTML = `<div class="py-5"><i class="bi bi-file-earmark text-secondary" style="font-size:4rem;"></i><h5 class="mt-3">File ${fileExtension.toUpperCase()}</h5><a href="${fileUrl}" target="_blank" class="btn btn-primary mt-2">Download</a></div>`;
            }
        }
    </script>
</body>
</html>
