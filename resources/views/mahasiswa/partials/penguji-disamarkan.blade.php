@if($pengujiList->count() > 0)
    <div class="card mb-3">
        <div class="card-header bg-light">
            <h6 class="mb-0"><i class="bi bi-people me-2"></i>Dewan Penguji</h6>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($pengujiList as $penguji)
                    <div class="col-md-{{ $pengujiList->count() == 2 ? '6' : '4' }} mb-2">
                        <div class="border rounded p-3 text-center">
                            <i class="bi bi-person-badge fs-3 text-primary mb-2 d-block"></i>
                            <strong>
                                @if($penguji->posisi == 'penguji_1')
                                    Penguji 1
                                @elseif($penguji->posisi == 'penguji_2')
                                    Penguji 2
                                @else
                                    Ketua Penguji
                                @endif
                            </strong>
                            <p class="text-muted small mb-0 mt-1">Identitas disamarkan</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="alert alert-info mt-3 mb-0">
                <i class="bi bi-info-circle me-2"></i>
                <small>Identitas penguji akan diumumkan pada hari pelaksanaan sidang</small>
            </div>
        </div>
    </div>
@endif
