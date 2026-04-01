@if($docs->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Dokumen</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($docs as $doc)
                <tr>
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
                    <td>
                        <button class="btn btn-sm btn-outline-primary"
                            onclick="previewFile('{{ route('file.show', str_replace('/', '_', $doc->file_path)) }}', '{{ $doc->document_name }}', '{{ pathinfo($doc->file_path, PATHINFO_EXTENSION) }}')">
                            <i class="bi bi-eye me-1"></i>Lihat
                        </button>
                        <a href="{{ route('file.show', str_replace('/', '_', $doc->file_path)) }}" target="_blank" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-download me-1"></i>Unduh
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="text-muted text-center py-3">Belum ada dokumen yang diupload</p>
@endif
