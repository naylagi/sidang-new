<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 12px; }
        .stats-card { background: white; padding: 24px; transition: transform 0.2s; }
        .stats-card:hover { transform: translateY(-2px); }
        .table th { background: #F5DEB3; color: #8B4513; }
        .btn-action { margin: 2px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Admin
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
                        <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Edit Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-file-earmark fs-1 text-primary mb-2"></i>
                    <h3 class="text-primary">{{ $totalRegistrations }}</h3>
                    <p class="text-muted">Total Pendaftaran</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-clock fs-1 text-warning mb-2"></i>
                    <h3 class="text-warning">{{ $pendingAdmin }}</h3>
                    <p class="text-muted">Menunggu Review</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
                    <h3 class="text-success">{{ $approvedAdmin }}</h3>
                    <p class="text-muted">Disetujui Admin</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <i class="bi bi-person-check fs-1 text-info mb-2"></i>
                    <h3 class="text-info">{{ $pendingPembimbing }}</h3>
                    <p class="text-muted">Menunggu Pembimbing</p>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link active" href="#verifikasi" data-bs-toggle="tab">
                    <i class="bi bi-check-square me-2"></i>Verifikasi Pendaftaran
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#dokumen" data-bs-toggle="tab">
                    <i class="bi bi-file-check me-2"></i>Review Dokumen
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#users" data-bs-toggle="tab">
                    <i class="bi bi-people me-2"></i>Kelola Users
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#jadwal" data-bs-toggle="tab">
                    <i class="bi bi-calendar me-2"></i>Penjadwalan
                </a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Verifikasi Tab -->
            <div class="tab-pane fade show active" id="verifikasi">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Daftar Pendaftaran</h5>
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
                                        <th>Status Admin</th>
                                        <th>Status Pembimbing</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($registrations as $reg)
                                    <tr>
                                        <td>{{ $reg->user->nim }}</td>
                                        <td>{{ $reg->user->name }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $reg->jenis_sidang)) }}</span>
                                        </td>
                                        <td>{{ Str::limit($reg->judul, 30) }}</td>
                                        <td>
                                            @if($reg->admin_status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($reg->admin_status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($reg->pembimbing_status == 'pending')
                                                <span class="badge bg-secondary">Pending</span>
                                            @elseif($reg->pembimbing_status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>{{ $reg->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.detail.dokumen', $reg->id) }}" class="btn btn-sm btn-info btn-action">
                                                    <i class="bi bi-eye me-1"></i>Detail
                                                </a>
                                                <button class="btn btn-sm btn-outline-success btn-action" onclick="downloadAllDocuments({{ $reg->id }})">
                                                    <i class="bi bi-download me-1"></i>Unduh
                                                </button>
                                                @if($reg->admin_status == 'pending')
                                                    <button class="btn btn-sm btn-success btn-action" onclick="updateStatus({{ $reg->id }}, 'approved')">Setujui</button>
                                                    <button class="btn btn-sm btn-danger btn-action" onclick="updateStatus({{ $reg->id }}, 'rejected')">Tolak</button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dokumen Tab -->
            <div class="tab-pane fade" id="dokumen">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-check me-2"></i>Review Dokumen Mahasiswa</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $documents = \App\Models\DocumentVerification::with(['sidangRegistration.user'])
                                ->orderBy('created_at', 'desc')
                                ->get();
                        @endphp
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Sidang</th>
                                        <th>Dokumen</th>
                                        <th>Status</th>
                                        <th>Tanggal Upload</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($documents->count() > 0)
                                        @foreach($documents as $doc)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $doc->sidangRegistration->user->name }}</strong><br>
                                                    <small class="text-muted">{{ $doc->sidangRegistration->user->nim }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $doc->sidangRegistration->jenis_sidang)) }}</span>
                                            </td>
                                            <td>{{ $doc->document_name }}</td>
                                            <td>
                                                @if($doc->status == 'pending')
                                                    <span class="badge bg-warning">⏳ Review</span>
                                                @elseif($doc->status == 'approved')
                                                    <span class="badge bg-success">✅ Diterima</span>
                                                @else
                                                    <span class="badge bg-danger">❌ Ditolak</span>
                                                @endif
                                            </td>
                                            <td>{{ $doc->created_at->format('d M Y H:i') }}</td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <button class="btn btn-sm btn-outline-primary" onclick="previewFile('{{ asset('storage/'.$doc->file_path) }}', '{{ $doc->document_name }}', '{{ pathinfo($doc->file_path, PATHINFO_EXTENSION) }}')">
                                                        <i class="bi bi-eye me-1"></i>Lihat
                                                    </button>
                                                    <a href="/file/{{ str_replace('/', '_', $doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                        <i class="bi bi-download me-1"></i>Unduh
                                                    </a>
                                                    @if($doc->status == 'pending')
                                                        <button class="btn btn-sm btn-success" onclick="updateDocumentStatus({{ $doc->id }}, 'approved', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Setujui</button>
                                                        <button class="btn btn-sm btn-danger" onclick="updateDocumentStatus({{ $doc->id }}, 'rejected', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Tolak</button>
                                                    @elseif($doc->status == 'approved')
                                                        <button class="btn btn-sm btn-warning" onclick="updateDocumentStatus({{ $doc->id }}, 'pending', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Reset</button>
                                                        <button class="btn btn-sm btn-danger" onclick="updateDocumentStatus({{ $doc->id }}, 'rejected', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Tolak</button>
                                                    @elseif($doc->status == 'rejected')
                                                        <button class="btn btn-sm btn-success" onclick="updateDocumentStatus({{ $doc->id }}, 'approved', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Setujui</button>
                                                        <button class="btn btn-sm btn-warning" onclick="updateDocumentStatus({{ $doc->id }}, 'pending', '{{ $doc->document_name }}', '{{ $doc->sidangRegistration->user->name }}')">Reset</button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Belum ada dokumen yang diupload
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Tab -->
            <div class="tab-pane fade" id="users">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Mahasiswa</h5>
                            </div>
                            <div class="card-body">
                                <form id="mahasiswaForm" method="POST" action="/admin/create-user">
                                    @csrf
                                    <input type="hidden" name="role" value="mahasiswa">
                                    <div class="mb-3">
                                        <label class="form-label">NIM</label>
                                        <input type="text" class="form-control" name="nim" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Tambah Mahasiswa</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Tambah Dosen</h5>
                            </div>
                            <div class="card-body">
                                <form id="dosenForm" method="POST" action="/admin/create-user">
                                    @csrf
                                    <input type="hidden" name="role" value="dosen">
                                    <div class="mb-3">
                                        <label class="form-label">NIP</label>
                                        <input type="text" class="form-control" name="nip" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-success">Tambah Dosen</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Daftar Users</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Role</th>
                                        <th>NIM/NIP</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $users = \App\Models\User::whereIn('role', ['mahasiswa', 'dosen'])->orderBy('created_at', 'desc')->get();
                                    @endphp
                                    @foreach($users as $user)
                                    <tr>
                                        <td><span class="badge bg-{{ $user->role == 'dosen' ? 'success' : 'primary' }}">{{ ucfirst($user->role) }}</span></td>
                                        <td>{{ $user->nim ?? $user->nip }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->created_at->format('d M Y') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-danger" onclick="deleteUser({{ $user->id }})">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal Tab -->
            <div class="tab-pane fade" id="jadwal">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Penjadwalan Sidang</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Fitur penjadwalan akan ditampilkan di sini</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for File Preview -->
    <div class="modal fade" id="filePreviewModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewTitle">Preview Dokumen</h5>
                    <div class="d-flex align-items-center gap-2">
                        <button id="headerDownloadBtn" class="btn btn-primary btn-sm" onclick="downloadFile()" style="display: none;">
                            <i class="bi bi-download"></i> Download
                        </button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body text-center" id="previewContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer" id="downloadSection" style="display: none;">
                    <div class="input-group me-3" style="max-width: 400px;">
                        <span class="input-group-text">Nama File:</span>
                        <input type="text" class="form-control" id="downloadFileName" placeholder="Masukkan nama file...">
                        <button class="btn btn-success" onclick="downloadWithCustomName()">
                            <i class="bi bi-download"></i> Download
                        </button>
                    </div>
                    <button class="btn btn-warning me-2" onclick="saveFileToComputer()">
                        <i class="bi bi-save"></i> Simpan ke Komputer
                    </button>
                    <a id="downloadLink" href="#" target="_blank" class="btn btn-primary me-2">
                        <i class="bi bi-download"></i> Download Asli
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Document Review -->
    <div class="modal fade" id="documentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Review Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="documentForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="documentStatus" name="status">
                        <div class="mb-3">
                            <label class="form-label">Nama Dokumen</label>
                            <input type="text" class="form-control" id="documentName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mahasiswa</label>
                            <input type="text" class="form-control" id="studentName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan Review</label>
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
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Status Pendaftaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="statusForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="statusValue" name="status">
                        <div class="mb-3">
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Berikan catatan untuk mahasiswa..."></textarea>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentFilePath = '';
        
        function previewFile(fileUrl, fileName, fileExtension) {
            const modal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
            const previewContent = document.getElementById('previewContent');
            const previewTitle = document.getElementById('previewTitle');
            const downloadLink = document.getElementById('downloadLink');
            const downloadFileName = document.getElementById('downloadFileName');
            const downloadSection = document.getElementById('downloadSection');
            
            // Convert storage URL to file route
            const filePath = fileUrl.replace('/storage/', '');
            const secureFileUrl = `/file/${filePath}`;
            currentFilePath = filePath;
            
            previewTitle.textContent = fileName;
            downloadLink.href = secureFileUrl;
            downloadFileName.value = fileName;
            
            // Hide download section initially
            downloadSection.style.display = 'none';
            document.getElementById('headerDownloadBtn').style.display = 'none';
            
            // Clear previous content
            previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-hourglass-split fs-1 text-muted"></i><p class="text-muted mt-2">Memuat file...</p></div>';
            
            // Check file type and display accordingly
            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff'];
            const pdfExtensions = ['pdf'];
            const docExtensions = ['doc', 'docx', 'wps'];
            
            // Show modal first
            modal.show();
            
            // Load content based on file type
            if (imageExtensions.includes(fileExtension.toLowerCase())) {
                // Display image
                const img = new Image();
                img.onload = function() {
                    previewContent.innerHTML = `
                        <img src="${secureFileUrl}" class="img-fluid" style="max-height: 70vh; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);" alt="${fileName}">
                    `;
                    downloadSection.style.display = 'flex';
                    document.getElementById('headerDownloadBtn').style.display = 'block';
                };
                img.onerror = function() {
                    previewContent.innerHTML = '<div class="text-center py-4"><i class="bi bi-exclamation-triangle text-danger fs-1"></i><p class="text-danger mt-2">Gagal memuat gambar</p></div>';
                };
                img.src = secureFileUrl;
            } else if (pdfExtensions.includes(fileExtension.toLowerCase())) {
                // Display PDF in iframe
                previewContent.innerHTML = `
                    <iframe src="${secureFileUrl}" style="width: 100%; height: 70vh; border: none; border-radius: 8px;" onload="showDownloadSection()"></iframe>
                `;
            } else if (docExtensions.includes(fileExtension.toLowerCase())) {
                // For Word documents, show download option
                previewContent.innerHTML = `
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark-word text-primary" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">Dokumen Word</h5>
                        <p class="text-muted">File Word tidak dapat ditampilkan di browser.<br>Klik tombol di bawah untuk download.</p>
                    </div>
                `;
                downloadSection.style.display = 'flex';
                document.getElementById('headerDownloadBtn').style.display = 'block';
            } else {
                // For other file types
                previewContent.innerHTML = `
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark text-secondary" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">File ${fileExtension.toUpperCase()}</h5>
                        <p class="text-muted">File ini tidak dapat ditampilkan di browser.<br>Klik tombol di bawah untuk download.</p>
                    </div>
                `;
                downloadSection.style.display = 'flex';
                document.getElementById('headerDownloadBtn').style.display = 'block';
            }
        }
        
        function showDownloadSection() {
            document.getElementById('downloadSection').style.display = 'flex';
            document.getElementById('headerDownloadBtn').style.display = 'block';
        }
        
        function downloadFile() {
            const secureFileUrl = `/file/${currentFilePath}`;
            window.open(secureFileUrl, '_blank');
        }
        
        function downloadWithCustomName() {
            const customName = document.getElementById('downloadFileName').value.trim();
            if (!customName) {
                alert('Masukkan nama file terlebih dahulu!');
                return;
            }
            
            const downloadUrl = `/download/${currentFilePath}?name=${encodeURIComponent(customName)}`;
            window.open(downloadUrl, '_blank');
        }
        
        function saveFileToComputer() {
            const fileName = document.getElementById('downloadFileName').value.trim() || 'dokumen';
            const secureFileUrl = `/file/${currentFilePath}`;
            
            // Create a temporary link element and trigger download
            fetch(secureFileUrl)
                .then(response => response.blob())
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = fileName;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                    
                    // Show success message
                    alert(`File "${fileName}" berhasil disimpan ke komputer!`);
                })
                .catch(error => {
                    console.error('Error downloading file:', error);
                    alert('Gagal menyimpan file. Silakan coba lagi.');
                });
        }
        
        function updateStatus(regId, status) {
            document.getElementById('statusForm').action = `/admin/verifikasi/${regId}`;
            document.getElementById('statusValue').value = status;
            new bootstrap.Modal(document.getElementById('statusModal')).show();
        }
        
        function viewDetails(regId) {
            alert('Detail untuk ID: ' + regId);
        }
        
        function updateDocumentStatus(docId, status, docName, studentName) {
            document.getElementById('documentForm').action = `/admin/document/${docId}/update`;
            document.getElementById('documentStatus').value = status;
            document.getElementById('documentName').value = docName;
            document.getElementById('studentName').value = studentName;
            new bootstrap.Modal(document.getElementById('documentModal')).show();
        }
        
        function downloadAllDocuments(regId) {
            window.open(`/admin/download-all/${regId}`, '_blank');
        }
        
        function deleteUser(userId) {
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                fetch(`/admin/delete-user/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Gagal menghapus user');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }
        
        function markNotificationsAsRead() {
            fetch('/admin/notifications/mark-read', {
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