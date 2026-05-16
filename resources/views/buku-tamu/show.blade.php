@extends('layouts.app')

@section('title', 'Detail Tamu - E-Tamu Bupati')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('buku-tamu.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Guest Info -->
            <div class="card mb-4">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-user text-primary me-2"></i> Informasi Tamu
                        </h5>
                        <span class="badge bg-{{ statusBadgeColor($bukuTamu->status) }} fs-6">
                            {{ statusLabel($bukuTamu->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            @if ($bukuTamu->foto)
                                <img src="{{ Storage::url($bukuTamu->foto) }}" class="img-fluid rounded" alt="Foto Tamu">
                            @else
                                <div class="bg-light rounded p-5 text-center">
                                    <i class="fas fa-user fa-4x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Nama Lengkap</strong></td>
                                    <td>: {{ $bukuTamu->nama_lengkap }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NIK</strong></td>
                                    <td>: {{ $bukuTamu->nik }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>: <a href="mailto:{{ $bukuTamu->email }}">{{ $bukuTamu->email }}</a></td>
                                </tr>
                                <tr>
                                    <td><strong>Nomor HP</strong></td>
                                    <td>: <a href="tel:{{ $bukuTamu->no_hp }}">{{ $bukuTamu->no_hp }}</a></td>
                                </tr>
                                <tr>
                                    <td><strong>Instansi</strong></td>
                                    <td>: {{ $bukuTamu->instansi }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jabatan</strong></td>
                                    <td>: {{ $bukuTamu->jabatan }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold">Alamat</h6>
                            <p>{{ $bukuTamu->alamat }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold">Tujuan Kunjungan</h6>
                            <p>{{ $bukuTamu->tujuan_kunjungan }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold">Bertemu Dengan</h6>
                            <p>{{ $bukuTamu->bertemu_dengan }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold">Keperluan</h6>
                            <p>{{ $bukuTamu->keperluan }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-3">
                            <strong>Tanggal Kunjungan:</strong><br>
                            {{ $bukuTamu->tanggal_kunjungan->format('d M Y') }}
                        </div>
                        <div class="col-md-3">
                            <strong>Jam Kunjungan:</strong><br>
                            {{ $bukuTamu->jam_kunjungan?->format('H:i') ?? '-' }}
                        </div>
                        <div class="col-md-3">
                            <strong>Prioritas:</strong><br>
                            <span class="badge bg-info">{{ prioritasLabel($bukuTamu->prioritas) }}</span>
                        </div>
                        <div class="col-md-3">
                            <strong>Input Oleh:</strong><br>
                            {{ $bukuTamu->user->name }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents -->
            <div class="card mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-files text-primary me-2"></i> Dokumen ({{ $bukuTamu->berkas->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    @if ($bukuTamu->berkas->count() > 0)
                        <div class="row">
                            @foreach ($bukuTamu->berkas as $berkas)
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas {{ getFileIcon($berkas->file_type) }} fa-2x text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <p class="mb-0 fw-bold text-truncate">{{ $berkas->nama_berkas }}</p>
                                                <small class="text-muted">
                                                    {{ formatFileSize($berkas->file_size) }} • Diupload {{ $berkas->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                            <div class="ms-2">
                                                <a href="{{ route('berkas.download', $berkas->id) }}" class="btn btn-sm btn-primary" title="Download">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                @if (auth()->user()->isPetugas() || auth()->user()->isAdmin())
                                                    <a href="#" class="btn btn-sm btn-danger" onclick="deleteFile({{ $berkas->id }})" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <form id="delete-file-form" action="" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    @else
                        <p class="text-muted text-center py-4">
                            <i class="fas fa-inbox fa-3x" style="opacity: 0.3;"></i>
                            <br>Belum ada dokumen yang diupload
                        </p>
                    @endif

                    @if (auth()->user()->isPetugas() || auth()->user()->isAdmin())
                        <hr>
                        <form method="POST" action="{{ route('berkas.upload', $bukuTamu->id) }}" enctype="multipart/form-data" id="uploadForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Upload Dokumen</label>
                                <input type="file" name="berkas[]" class="form-control" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                <small class="text-muted d-block mt-1">Format: PDF, DOC, DOCX, JPG, PNG. Ukuran maksimal: 5MB per file</small>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-2"></i> Upload
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Timeline -->
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-history text-primary me-2"></i> Timeline Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @forelse ($bukuTamu->statusHistories as $history)
                            <div class="timeline-item mb-4">
                                <div class="d-flex">
                                    <div class="timeline-marker">
                                        <div class="timeline-dot"></div>
                                    </div>
                                    <div class="timeline-content flex-grow-1 ms-3">
                                        <h6 class="mb-1">
                                            <span class="badge bg-{{ statusBadgeColor($history->status) }}">
                                                {{ statusLabel($history->status) }}
                                            </span>
                                        </h6>
                                        <small class="text-muted d-block mb-2">
                                            {{ $history->created_at->format('d M Y H:i') }} • Oleh: <strong>{{ $history->user->name }}</strong>
                                        </small>
                                        @if ($history->keterangan)
                                            <p class="mb-0 text-muted">{{ $history->keterangan }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center py-4">Belum ada perubahan status</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Status Update -->
            @if (auth()->user()->isAdmin() || auth()->user()->isBupati())
                <div class="card mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-tasks text-primary me-2"></i> Update Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('status.update', $bukuTamu->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-bold">Status Baru</label>
                                <select name="status" class="form-select" required>
                                    <option value="">-- Pilih Status --</option>
                                    @foreach (['menunggu', 'diproses', 'diterima', 'disposisi', 'selesai', 'ditolak'] as $status)
                                        <option value="{{ $status }}" {{ $bukuTamu->status === $status ? 'selected' : '' }}>
                                            {{ statusLabel($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan jika diperlukan..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-2"></i> Perbarui Status
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Edit Button -->
            @if (auth()->user()->isPetugas() || auth()->user()->isAdmin())
                <div class="card mb-4">
                    <div class="card-body">
                        <a href="{{ route('buku-tamu.edit', $bukuTamu->id) }}" class="btn btn-warning w-100 mb-2">
                            <i class="fas fa-edit me-2"></i> Edit Data
                        </a>
                        <a href="#" class="btn btn-danger w-100" onclick="deleteConfirm()">
                            <i class="fas fa-trash me-2"></i> Hapus
                        </a>

                        <form id="delete-confirm-form" action="{{ route('buku-tamu.destroy', $bukuTamu->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            @endif

            <!-- Quick Info -->
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Info Ringkas</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Status Terkini</small>
                        <strong class="fs-6">{{ statusLabel($bukuTamu->status) }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Jumlah Dokumen</small>
                        <strong class="fs-6">{{ $bukuTamu->berkas->count() }} berkas</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Perubahan Status</small>
                        <strong class="fs-6">{{ $bukuTamu->statusHistories->count() }} kali</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Input Terbaru</small>
                        <strong class="fs-6">{{ $bukuTamu->updated_at->diffForHumans() }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    position: relative;
}

.timeline-marker {
    position: relative;
    width: 30px;
}

.timeline-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #3498db;
    position: absolute;
    left: 9px;
    top: 5px;
    border: 3px solid white;
    box-shadow: 0 0 0 2px #3498db;
}

.timeline-item:not(:last-child) .timeline-marker::after {
    content: '';
    position: absolute;
    left: 14px;
    top: 27px;
    width: 2px;
    height: 30px;
    background: #e9ecef;
}
</style>

@push('scripts')
<script>
function deleteFile(id) {
    Swal.fire({
        title: 'Hapus Dokumen?',
        text: 'Anda yakin ingin menghapus dokumen ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-file-form').action = '/berkas/' + id;
            document.getElementById('delete-file-form').submit();
        }
    });
}

function deleteConfirm() {
    Swal.fire({
        title: 'Hapus Data Tamu?',
        text: 'Anda yakin ingin menghapus data tamu ini beserta semua dokumennya?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-confirm-form').submit();
        }
    });
}
</script>
@endpush
@endsection
