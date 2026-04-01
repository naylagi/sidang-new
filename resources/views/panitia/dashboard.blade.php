<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Panitia - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 12px; }
        .table th { background: #F5DEB3; color: #8B4513; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-clipboard-check me-2"></i>SIPESMA - Panitia Sidang
            </a>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <img src="https://via.placeholder.com/32x32/ffffff/A0522D?text={{ substr(Auth::user()->name, 0, 1) }}" 
                             class="rounded-circle me-2" width="32" height="32">
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link active" href="#assign" data-bs-toggle="tab">
                    <i class="bi bi-person-plus me-2"></i>Assign Penguji
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#monitoring" data-bs-toggle="tab">
                    <i class="bi bi-graph-up me-2"></i>Monitoring Penilaian
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#assignments" data-bs-toggle="tab">
                    <i class="bi bi-list-check me-2"></i>Daftar Assignment
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Assign Penguji Tab -->
            <div class="tab-pane fade show active" id="assign">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Assign Penguji ke Mahasiswa</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('panitia.assign') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Pilih Mahasiswa</label>
                                        <select class="form-select" name="mahasiswa_id" required>
                                            <option value="">Pilih Mahasiswa</option>
                                            @foreach($mahasiswaList as $mhs)
                                                <option value="{{ $mhs->id }}">{{ $mhs->name }} ({{ $mhs->nim }}) - {{ $mhs->prodi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Jenis Sidang</label>
                                        <select class="form-select" name="jenis_sidang" required>
                                            <option value="">Pilih Jenis Sidang</option>
                                            <option value="kp">Kerja Praktik (KP)</option>
                                            <option value="proposal">Proposal</option>
                                            <option value="skripsi">Skripsi</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Penguji 1</label>
                                        <select class="form-select" name="penguji_1" required>
                                            <option value="">Pilih Penguji 1</option>
                                            @foreach($pengujiList as $penguji)
                                                <option value="{{ $penguji->id }}">{{ $penguji->name }} ({{ $penguji->fakultas }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Penguji 2</label>
                                        <select class="form-select" name="penguji_2" required>
                                            <option value="">Pilih Penguji 2</option>
                                            @foreach($pengujiList as $penguji)
                                                <option value="{{ $penguji->id }}">{{ $penguji->name }} ({{ $penguji->fakultas }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Ketua Penguji</label>
                                        <select class="form-select" name="ketua_penguji" required>
                                            <option value="">Pilih Ketua Penguji</option>
                                            @foreach($pengujiList as $penguji)
                                                <option value="{{ $penguji->id }}">{{ $penguji->name }} ({{ $penguji->fakultas }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Assign Penguji
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Monitoring Tab -->
            <div class="tab-pane fade" id="monitoring">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Status Penilaian Mahasiswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Mahasiswa</th>
                                        <th>NIM</th>
                                        <th>Prodi</th>
                                        <th>KP</th>
                                        <th>Proposal</th>
                                        <th>Skripsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mahasiswaList as $mhs)
                                    <tr>
                                        <td>{{ $mhs->name }}</td>
                                        <td>{{ $mhs->nim }}</td>
                                        <td><span class="badge bg-info">{{ $mhs->prodi }}</span></td>
                                        <td>
                                            @if(isset($penilaianStats[$mhs->id]['kp']))
                                                <div class="progress" style="height: 25px;">
                                                    <div class="progress-bar bg-success" style="width: {{ $penilaianStats[$mhs->id]['kp']['progress'] }}%">
                                                        {{ $penilaianStats[$mhs->id]['kp']['sudah'] }}/{{ $penilaianStats[$mhs->id]['kp']['total'] }}
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($penilaianStats[$mhs->id]['proposal']))
                                                <div class="progress" style="height: 25px;">
                                                    <div class="progress-bar bg-warning" style="width: {{ $penilaianStats[$mhs->id]['proposal']['progress'] }}%">
                                                        {{ $penilaianStats[$mhs->id]['proposal']['sudah'] }}/{{ $penilaianStats[$mhs->id]['proposal']['total'] }}
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($penilaianStats[$mhs->id]['skripsi']))
                                                <div class="progress" style="height: 25px;">
                                                    <div class="progress-bar bg-primary" style="width: {{ $penilaianStats[$mhs->id]['skripsi']['progress'] }}%">
                                                        {{ $penilaianStats[$mhs->id]['skripsi']['sudah'] }}/{{ $penilaianStats[$mhs->id]['skripsi']['total'] }}
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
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

            <!-- Assignments List Tab -->
            <div class="tab-pane fade" id="assignments">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Daftar Assignment Penguji</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Sidang</th>
                                        <th>Penguji</th>
                                        <th>Posisi</th>
                                        <th>Tanggal Assign</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assignments as $assign)
                                    <tr>
                                        <td>
                                            <strong>{{ $assign->mahasiswa->name }}</strong><br>
                                            <small class="text-muted">{{ $assign->mahasiswa->nim }}</small>
                                        </td>
                                        <td><span class="badge bg-info">{{ strtoupper($assign->jenis_sidang) }}</span></td>
                                        <td>{{ $assign->penguji->name }}</td>
                                        <td>
                                            @if($assign->posisi == 'ketua_penguji')
                                                <span class="badge bg-danger">Ketua Penguji</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucwords(str_replace('_', ' ', $assign->posisi)) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $assign->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteAssignment({{ $assign->id }})">
                                                <i class="bi bi-trash"></i>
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteAssignment(id) {
            if (confirm('Hapus assignment ini?')) {
                fetch(`/panitia/assignment/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Gagal menghapus assignment');
                    }
                });
            }
        }
    </script>
</body>
</html>
