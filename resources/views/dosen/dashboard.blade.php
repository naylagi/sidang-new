<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stats-card { background: white; border-radius: 12px; padding: 24px; }
        .table th { background: #F5DEB3; color: #8B4513; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Dosen
            </a>
            <div class="d-flex align-items-center">
                <div class="dropdown me-3">
                    <a class="nav-link dropdown-toggle d-flex align-items-center position-relative text-white" href="#" role="button" data-bs-toggle="dropdown" onclick="markNotificationsAsRead()">
                        <i class="bi bi-bell me-2"></i>
                        <span id="notificationBadge" class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; {{ isset($notifications) && $notifications->where('is_read', false)->count() > 0 ? '' : 'display: none;' }}">
                            {{ isset($notifications) ? $notifications->where('is_read', false)->count() : 0 }}
                        </span>
                        Notifikasi
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                        @if(isset($notifications) && $notifications->count() > 0)
                            @foreach($notifications as $notif)
                            <li>
                                <div class="dropdown-item-text {{ $notif->is_read ? '' : 'bg-light' }}">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-info-circle text-info me-2 mt-1"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-semibold">{{ $notif->title }}</h6>
                                            <p class="mb-1 small">{{ $notif->message }}</p>
                                            <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @if(!$loop->last)<li><hr class="dropdown-divider"></li>@endif
                            @endforeach
                        @else
                            <li><div class="dropdown-item-text text-center py-3">Tidak ada notifikasi</div></li>
                        @endif
                    </ul>
                </div>
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <img src="{{ Auth::user()->photo ? asset('storage/'.Auth::user()->photo) : 'https://via.placeholder.com/32x32/ffffff/ff7e5f?text='.substr(Auth::user()->name, 0, 1) }}" 
                             class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('dosen.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Edit Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="bi bi-people fs-1 text-primary mb-2"></i>
                    <h3 class="text-primary">{{ $totalBimbingan }}</h3>
                    <p class="text-muted">Total Bimbingan</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="bi bi-clock fs-1 text-warning mb-2"></i>
                    <h3 class="text-warning">{{ $menungguReview }}</h3>
                    <p class="text-muted">Menunggu Review</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
                    <h3 class="text-success">{{ $sudahDisetujui }}</h3>
                    <p class="text-muted">Sudah Disetujui</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Daftar Mahasiswa Bimbingan</h5>
                <a href="{{ route('dosen.jadwal') }}" class="btn btn-info">
                    <i class="bi bi-calendar-week me-1"></i>Lihat Jadwal Ruangan
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jenis Sidang</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bimbinganList as $bimbingan)
                            <tr>
                                <td>{{ $bimbingan->user->nim }}</td>
                                <td>{{ $bimbingan->user->name }}</td>
                                <td>
                                    <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $bimbingan->jenis_sidang)) }}</span>
                                </td>
                                <td>{{ Str::limit($bimbingan->judul, 40) }}</td>
                                <td>
                                    @if($bimbingan->pembimbing_status == 'pending')
                                        <span class="badge bg-warning">Menunggu Review</span>
                                    @elseif($bimbingan->pembimbing_status == 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>{{ $bimbingan->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('dosen.detail', $bimbingan->id) }}" class="btn btn-sm btn-primary me-1">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    @if($bimbingan->pembimbing_status == 'pending')
                                        <button class="btn btn-sm btn-success me-1" onclick="approveRegistration({{ $bimbingan->id }}, 'approved')">Setujui</button>
                                        <button class="btn btn-sm btn-danger" onclick="approveRegistration({{ $bimbingan->id }}, 'rejected')">Tolak</button>
                                    @elseif($bimbingan->pembimbing_status == 'approved' && !$bimbingan->jadwal)
                                        <button class="btn btn-sm btn-info" onclick="createJadwal({{ $bimbingan->id }})">Buat Jadwal</button>
                                    @elseif($bimbingan->jadwal)
                                        <span class="badge bg-success">Sudah Dijadwalkan</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Registration Approval -->
    <div class="modal fade" id="approvalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Persetujuan Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="approvalForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="approvalStatus" name="status">
                        <div class="mb-3">
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="Berikan catatan untuk mahasiswa..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal for Schedule Creation -->
    <div class="modal fade" id="jadwalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Jadwal Sidang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="jadwalForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Sidang</label>
                            <input type="date" class="form-control" name="tanggal" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jam Sidang</label>
                            <input type="time" class="form-control" name="jam" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ruangan</label>
                            <input type="text" class="form-control" name="ruang" placeholder="Contoh: Lab 1, Ruang 201" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Buat Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function approveRegistration(regId, status) {
            document.getElementById('approvalForm').action = `/dosen/registration/${regId}/approve`;
            document.getElementById('approvalStatus').value = status;
            new bootstrap.Modal(document.getElementById('approvalModal')).show();
        }
        
        function createJadwal(regId) {
            document.getElementById('jadwalForm').action = `/dosen/jadwal/create/${regId}`;
            new bootstrap.Modal(document.getElementById('jadwalModal')).show();
        }
        
        function markNotificationsAsRead() {
            fetch('/dosen/notifications/mark-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('notificationBadge').style.display = 'none';
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</body>
</html>