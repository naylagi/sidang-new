<!-- Assign Penguji Tab -->
<div class="tab-pane fade" id="penguji">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Assign Penguji ke Mahasiswa</h5>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <form method="POST" action="{{ route('admin.assign.penguji') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Pilih Mahasiswa</label>
                            <select class="form-select" name="mahasiswa_id" required>
                                <option value="">Pilih Mahasiswa</option>
                                @php
                                    $mahasiswaList = \App\Models\User::where('role', 'mahasiswa')->orderBy('name')->get();
                                @endphp
                                @foreach($mahasiswaList as $mhs)
                                    <option value="{{ $mhs->id }}">{{ $mhs->name }} ({{ $mhs->nim }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Jenis Sidang</label>
                            <select class="form-select" name="jenis_sidang" id="jenisSidangSelect" required>
                                <option value="">Pilih Jenis Sidang</option>
                                <option value="kp">Kerja Praktik (KP) - 2 Penguji</option>
                                <option value="proposal">Proposal - 3 Penguji</option>
                                <option value="skripsi">Skripsi - 3 Penguji</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Penguji 1 <span class="text-danger">*</span></label>
                            <select class="form-select" name="penguji_1" required>
                                <option value="">Pilih Penguji 1</option>
                                @php
                                    $pengujiList = \App\Models\User::where('role', 'dosen')->orderBy('name')->get();
                                @endphp
                                @foreach($pengujiList as $penguji)
                                    <option value="{{ $penguji->id }}">{{ $penguji->name }} ({{ $penguji->fakultas }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Penguji 2 <span class="text-danger">*</span></label>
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
                            <label class="form-label">Ketua Penguji <span class="text-muted">(Untuk Proposal & Skripsi)</span></label>
                            <select class="form-select" name="penguji_3" id="penguji3Select">
                                <option value="">Pilih Ketua Penguji</option>
                                @foreach($pengujiList as $penguji)
                                    <option value="{{ $penguji->id }}">{{ $penguji->name }} ({{ $penguji->fakultas }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Catatan:</strong>
                    <ul class="mb-0 mt-2">
                        <li>KP memerlukan 2 penguji</li>
                        <li>Proposal dan Skripsi memerlukan 3 penguji (termasuk Ketua Penguji)</li>
                        <li>Penguji akan ditampilkan ke mahasiswa secara disamarkan (Penguji 1, Penguji 2, Ketua Penguji)</li>
                    </ul>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Assign Penguji
                </button>
            </form>
        </div>
    </div>
    
    <!-- Daftar Assignment -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Daftar Assignment Penguji</h5>
        </div>
        <div class="card-body">
            @php
                $assignments = \App\Models\PengujiAssignment::with(['mahasiswa', 'penguji'])
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->groupBy(function($item) {
                        return $item->mahasiswa_id . '_' . $item->jenis_sidang;
                    });
            @endphp
            
            @if($assignments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Jenis Sidang</th>
                                <th>Penguji 1</th>
                                <th>Penguji 2</th>
                                <th>Ketua Penguji</th>
                                <th>Tanggal Assign</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assignments as $key => $group)
                                @php
                                    $firstItem = $group->first();
                                    $penguji1 = $group->where('posisi', 'penguji_1')->first();
                                    $penguji2 = $group->where('posisi', 'penguji_2')->first();
                                    $ketua = $group->where('posisi', 'ketua_penguji')->first();
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $firstItem->mahasiswa->name }}</strong><br>
                                        <small class="text-muted">{{ $firstItem->mahasiswa->nim }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ strtoupper($firstItem->jenis_sidang) }}</span>
                                    </td>
                                    <td>{{ $penguji1 ? $penguji1->penguji->name : '-' }}</td>
                                    <td>{{ $penguji2 ? $penguji2->penguji->name : '-' }}</td>
                                    <td>{{ $ketua ? $ketua->penguji->name : '-' }}</td>
                                    <td>{{ $firstItem->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="bi bi-person-x text-muted fs-1"></i>
                    <p class="text-muted mt-2">Belum ada penguji yang di-assign</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.getElementById('jenisSidangSelect')?.addEventListener('change', function() {
    const penguji3 = document.getElementById('penguji3Select');
    if (this.value === 'kp') {
        penguji3.removeAttribute('required');
        penguji3.value = '';
        penguji3.disabled = true;
    } else {
        penguji3.setAttribute('required', 'required');
        penguji3.disabled = false;
    }
});
</script>
