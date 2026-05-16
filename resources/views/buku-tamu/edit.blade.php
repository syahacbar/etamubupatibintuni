@extends('layouts.app')

@section('title', 'Edit Tamu - E-Tamu Bupati')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('buku-tamu.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-edit text-primary me-2"></i> Edit Data Tamu
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('buku-tamu.update', $bukuTamu->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                    value="{{ old('nama_lengkap', $bukuTamu->nama_lengkap) }}" required>
                                @error('nama_lengkap')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">NIK <span class="text-danger">*</span></label>
                                <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                                    value="{{ old('nik', $bukuTamu->nik) }}" required pattern="[0-9]{16}" placeholder="16 digit">
                                @error('nik')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $bukuTamu->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nomor HP <span class="text-danger">*</span></label>
                                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                    value="{{ old('no_hp', $bukuTamu->no_hp) }}" required placeholder="02... atau 62...">
                                @error('no_hp')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Instansi <span class="text-danger">*</span></label>
                                <input type="text" name="instansi" class="form-control @error('instansi') is-invalid @enderror"
                                    value="{{ old('instansi', $bukuTamu->instansi) }}" required>
                                @error('instansi')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jabatan <span class="text-danger">*</span></label>
                                <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror"
                                    value="{{ old('jabatan', $bukuTamu->jabatan) }}" required>
                                @error('jabatan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" required>{{ old('alamat', $bukuTamu->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tujuan Kunjungan <span class="text-danger">*</span></label>
                                <input type="text" name="tujuan_kunjungan" class="form-control @error('tujuan_kunjungan') is-invalid @enderror"
                                    value="{{ old('tujuan_kunjungan', $bukuTamu->tujuan_kunjungan) }}" required>
                                @error('tujuan_kunjungan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Bertemu Dengan <span class="text-danger">*</span></label>
                                <input type="text" name="bertemu_dengan" class="form-control @error('bertemu_dengan') is-invalid @enderror"
                                    value="{{ old('bertemu_dengan', $bukuTamu->bertemu_dengan) }}" required>
                                @error('bertemu_dengan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Keperluan <span class="text-danger">*</span></label>
                            <textarea name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" rows="3" required>{{ old('keperluan', $bukuTamu->keperluan) }}</textarea>
                            @error('keperluan')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Prioritas <span class="text-danger">*</span></label>
                                <select name="prioritas" class="form-select @error('prioritas') is-invalid @enderror" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="biasa" {{ old('prioritas', $bukuTamu->prioritas) === 'biasa' ? 'selected' : '' }}>Biasa</option>
                                    <option value="penting" {{ old('prioritas', $bukuTamu->prioritas) === 'penting' ? 'selected' : '' }}>Penting</option>
                                    <option value="sangat penting" {{ old('prioritas', $bukuTamu->prioritas) === 'sangat penting' ? 'selected' : '' }}>Sangat Penting</option>
                                </select>
                                @error('prioritas')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_kunjungan" class="form-control @error('tanggal_kunjungan') is-invalid @enderror"
                                    value="{{ old('tanggal_kunjungan', $bukuTamu->tanggal_kunjungan->format('Y-m-d')) }}" required>
                                @error('tanggal_kunjungan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Jam Kunjungan <span class="text-danger">*</span></label>
                                <input type="time" name="jam_kunjungan" class="form-control @error('jam_kunjungan') is-invalid @enderror"
                                    value="{{ old('jam_kunjungan', $bukuTamu->jam_kunjungan ? $bukuTamu->jam_kunjungan->format('H:i') : '') }}" required>
                                @error('jam_kunjungan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Foto</label>
                                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                                    accept="image/jpeg,image/png,image/jpg">
                                <small class="text-muted d-block mt-1">Format: JPG, PNG. Ukuran maksimal: 5MB</small>
                                @error('foto')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6" id="fotoPreview">
                                @if ($bukuTamu->foto)
                                    <img src="{{ Storage::url($bukuTamu->foto) }}" class="img-thumbnail" style="max-width: 200px;">
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $bukuTamu->catatan) }}</textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelector('input[name="foto"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('fotoPreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px;">';
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection
