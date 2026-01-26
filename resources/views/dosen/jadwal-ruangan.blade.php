<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Ruangan - SIPESMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 50%, #F5DEB3 100%); }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table th { background: #F5DEB3; color: #8B4513; }
        .room-card { border-left: 4px solid #A0522D; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>SIPESMA - Jadwal Ruangan
            </a>
            <a href="{{ route('dosen.dashboard') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            @for($i = 1; $i <= 4; $i++)
            <div class="col-md-6 mb-4">
                <div class="card room-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-door-open me-2"></i>Ruang {{ $i }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Sidang</th>
                                        <th>Dosen Pembimbing</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $jadwalRuang = $jadwalList->filter(function($jadwal) use ($i) {
                                            return stripos($jadwal->ruang, "ruang {$i}") !== false || 
                                                   stripos($jadwal->ruang, "ruang{$i}") !== false ||
                                                   stripos($jadwal->ruang, "lab {$i}") !== false;
                                        })->sortBy('tanggal');
                                    @endphp
                                    @if($jadwalRuang->count() > 0)
                                        @foreach($jadwalRuang as $jadwal)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</td>
                                            <td>{{ $jadwal->jam }}</td>
                                            <td>
                                                <strong>{{ $jadwal->sidangRegistration->user->name }}</strong><br>
                                                <small class="text-muted">{{ $jadwal->sidangRegistration->user->nim }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $jadwal->sidangRegistration->jenis_sidang)) }}</span>
                                            </td>
                                            <td>
                                                <small>{{ $jadwal->dosen_pembimbing ?? $jadwal->sidangRegistration->dosen_pembimbing }}</small>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">
                                                <i class="bi bi-calendar-x"></i> Belum ada jadwal
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>