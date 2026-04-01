@php
    $aspekLabels = [
        'nilai_matematika'   => 'Matematika',
        'nilai_materi'       => 'Isi / Materi',
        'nilai_analisis'     => 'Analisis',
        'nilai_implementasi' => 'Implementasi',
        'nilai_kegunaan'     => 'Kegunaan Praktis',
    ];

    // Hitung rata-rata akhir dari semua penguji yang sudah menilai
    $nilaiSelesai = $allNilai->filter(fn($n) => !is_null($n->nilai_rata_rata));
    $rataAkhir = $nilaiSelesai->count() > 0
        ? round($nilaiSelesai->avg('nilai_rata_rata'), 1)
        : null;

    $hurufAkhir = null;
    $angkaAkhir = null;
    if (!is_null($rataAkhir)) {
        if ($rataAkhir >= 80)      { $hurufAkhir = 'A'; $angkaAkhir = 4; }
        elseif ($rataAkhir >= 69)  { $hurufAkhir = 'B'; $angkaAkhir = 3; }
        elseif ($rataAkhir >= 56)  { $hurufAkhir = 'C'; $angkaAkhir = 2; }
        elseif ($rataAkhir >= 45)  { $hurufAkhir = 'D'; $angkaAkhir = 1; }
        else                       { $hurufAkhir = 'E'; $angkaAkhir = 0; }
    }
@endphp

<div class="card mb-4">
    <div class="card-header" style="background:#F5DEB3;">
        <h6 class="mb-0" style="color:#8B4513;"><i class="bi bi-bar-chart me-2"></i>Rekap Nilai {{ $jenis }}</h6>
    </div>
    <div class="card-body">
        @if($allNilai->count() > 0)
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Penguji</th>
                            @foreach($aspekLabels as $label)
                                <th class="text-center">{{ $label }}</th>
                            @endforeach
                            <th class="text-center">Rata-rata</th>
                            <th class="text-center">Mutu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allNilai as $idx => $n)
                        <tr>
                            <td>Penguji {{ $idx + 1 }}</td>
                            @foreach(array_keys($aspekLabels) as $field)
                                <td class="text-center">{{ $n->$field ?? '-' }}</td>
                            @endforeach
                            <td class="text-center fw-bold">{{ $n->nilai_rata_rata ?? '-' }}</td>
                            <td class="text-center">
                                @if(!is_null($n->nilai_rata_rata))
                                    @php $h = $n->huruf_mutu; $a = $n->angka_mutu; @endphp
                                    <span class="badge {{ $h=='A' ? 'bg-success' : ($h=='B' ? 'bg-primary' : ($h=='C' ? 'bg-warning text-dark' : ($h=='D' ? 'bg-secondary' : 'bg-danger'))) }}">
                                        {{ $h }} ({{ $a }})
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    @if(!is_null($rataAkhir))
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="{{ count($aspekLabels) + 1 }}" class="text-end">Nilai Akhir (rata-rata semua penguji)</td>
                            <td class="text-center">{{ $rataAkhir }}</td>
                            <td class="text-center">
                                <span class="badge mutu-badge {{ $hurufAkhir=='A' ? 'bg-success' : ($hurufAkhir=='B' ? 'bg-primary' : ($hurufAkhir=='C' ? 'bg-warning text-dark' : ($hurufAkhir=='D' ? 'bg-secondary' : 'bg-danger'))) }}">
                                    {{ $hurufAkhir }} ({{ $angkaAkhir }})
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
            @if(is_null($rataAkhir))
                <div class="alert alert-warning mb-0 py-2">
                    <i class="bi bi-hourglass-split me-1"></i>
                    <small>{{ $allNilai->count() }} penguji sudah menilai, menunggu penguji lain menyelesaikan penilaian</small>
                </div>
            @endif
        @else
            <p class="text-muted mb-0"><i class="bi bi-info-circle me-1"></i>Belum ada penguji yang memberikan nilai</p>
        @endif
    </div>
</div>
