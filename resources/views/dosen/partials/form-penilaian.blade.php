<form method="POST" action="{{ route('dosen.penilaian.store') }}">
    @csrf
    <input type="hidden" name="mahasiswa_id" value="{{ $mahasiswaId }}">
    <input type="hidden" name="jenis_sidang" value="{{ $jenis }}">

    <div class="table-responsive">
        <table class="table table-sm align-middle mb-3">
            <thead>
                <tr>
                    <th>Aspek Penilaian</th>
                    <th style="width:140px">Nilai (0–100)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $aspek = [
                        'nilai_matematika'   => 'Matematika',
                        'nilai_materi'       => 'Isi / Materi',
                        'nilai_analisis'     => 'Analisis',
                        'nilai_implementasi' => 'Implementasi',
                        'nilai_kegunaan'     => 'Kegunaan Praktis',
                    ];
                @endphp
                @foreach($aspek as $field => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td>
                        <input type="number" class="form-control form-control-sm nilai-input"
                               name="{{ $field }}" min="0" max="100"
                               value="{{ $existing?->$field }}" required>
                    </td>
                </tr>
                @endforeach
                <tr class="table-light fw-bold">
                    <td>Rata-rata</td>
                    <td>
                        <span class="avg-display me-2">
                            @if($existing && !is_null($existing->nilai_rata_rata))
                                {{ $existing->nilai_rata_rata }}
                            @else
                                -
                            @endif
                        </span>
                        <span class="mutu-display">
                            @if($existing && !is_null($existing->nilai_rata_rata))
                                @php $h = $existing->huruf_mutu; $a = $existing->angka_mutu; @endphp
                                <span class="badge mutu-badge
                                    {{ $h=='A' ? 'bg-success' : ($h=='B' ? 'bg-primary' : ($h=='C' ? 'bg-warning text-dark' : ($h=='D' ? 'bg-secondary' : 'bg-danger'))) }}">
                                    {{ $h }} ({{ $a }})
                                </span>
                            @endif
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mb-3">
        <label class="form-label">Catatan</label>
        <textarea class="form-control" name="catatan" rows="2">{{ $existing?->catatan }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-check-circle me-1"></i>{{ $existing ? 'Update Nilai' : 'Simpan Nilai' }}
    </button>
</form>
