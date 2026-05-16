@extends('layouts.app')

@section('title', 'Buku Tamu - E-Tamu Bupati')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">
                <i class="fas fa-book me-2"></i> Buku Tamu
            </h2>
        </div>
        @if (auth()->user()->isPetugas() || auth()->user()->isAdmin())
            <a href="{{ route('buku-tamu.create') }}" class="btn btn-primary btn-custom">
                <i class="fas fa-plus me-2"></i> Tambah Tamu Baru
            </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('buku-tamu.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Cari</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama, NIK, Email..." value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="menunggu" {{ ($filters['status'] ?? '') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ ($filters['status'] ?? '') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="diterima" {{ ($filters['status'] ?? '') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="disposisi" {{ ($filters['status'] ?? '') === 'disposisi' ? 'selected' : '' }}>Disposisi</option>
                        <option value="selesai" {{ ($filters['status'] ?? '') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ ($filters['status'] ?? '') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prioritas</label>
                    <select name="prioritas" class="form-select">
                        <option value="">-- Semua Prioritas --</option>
                        <option value="biasa" {{ ($filters['prioritas'] ?? '') === 'biasa' ? 'selected' : '' }}>Biasa</option>
                        <option value="penting" {{ ($filters['prioritas'] ?? '') === 'penting' ? 'selected' : '' }}>Penting</option>
                        <option value="sangat penting" {{ ($filters['prioritas'] ?? '') === 'sangat penting' ? 'selected' : '' }}>Sangat Penting</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ $filters['tanggal_dari'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ $filters['tanggal_sampai'] ?? '' }}">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Instansi</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bukuTamus as $key => $tamu)
                            <tr>
                                <td>{{ ($bukuTamus->currentPage() - 1) * $bukuTamus->perPage() + $key + 1 }}</td>
                                <td>
                                    <strong>{{ $tamu->nama_lengkap }}</strong><br>
                                    <small class="text-muted">{{ $tamu->email }}</small>
                                </td>
                                <td>{{ $tamu->nik }}</td>
                                <td>{{ $tamu->instansi }}</td>
                                <td>
                                    {{ $tamu->tanggal_kunjungan->format('d M Y') }}<br>
                                    <small class="text-muted">{{ $tamu->jam_kunjungan?->format('H:i') ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ prioritasLabel($tamu->prioritas) }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ statusBadgeColor($tamu->status) }}">
                                        {{ statusLabel($tamu->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('buku-tamu.show', $tamu->id) }}" class="btn btn-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if (auth()->user()->isPetugas() || auth()->user()->isAdmin())
                                            <a href="{{ route('buku-tamu.edit', $tamu->id) }}" class="btn btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="#" class="btn btn-danger" onclick="deleteConfirm({{ $tamu->id }})" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        @endif
                                    </div>

                                    <form id="delete-form-{{ $tamu->id }}" action="{{ route('buku-tamu.destroy', $tamu->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-inbox text-muted" style="font-size: 48px; opacity: 0.3;"></i>
                                    <p class="text-muted mt-3">Tidak ada data tamu</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $bukuTamus->links() }}
            </div>
        </div>
    </div>
</div>
                    <div class="ml-3">
                        <h1 class="text-lg font-bold leading-tight">E-Tamu & Arsip</h1>
                        <p class="text-xs text-indigo-200">Kantor Bupati Kunjungan Digital</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm bg-indigo-800 px-3 py-1 rounded-full border border-indigo-700">🧑‍💼 Petugas Resepsionis</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- ALERT SUCCESS -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-900 rounded shadow-sm flex items-center justify-between">
            <div class="flex items-center">
                <span class="mr-2">✅</span>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KOLOM KIRI: FORMULIR INPUT TAMU BARU -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-xs border border-gray-200 p-6 sticky top-8">
                    <div class="border-b border-gray-100 pb-4 mb-4">
                        <h2 class="text-lg font-bold text-gray-900 flex items-center">
                            <span class="mr-2">📝</span> Input Tamu Baru
                        </h2>
                        <p class="text-xs text-gray-500 mt-1">Isi identitas tamu beserta berkas fisik yang dibawa.</p>
                    </div>

                    <form action="{{ route('buku-tamu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Nama Lengkap Tamu</label>
                            <input type="text" name="nama_tamu" required placeholder="Contoh: Ahmad Subarjo" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Instansi / Asal</label>
                            <input type="text" name="instansi_asal" required placeholder="Contoh: Dinas PU / Warga Desa B" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Nomor WhatsApp</label>
                            <input type="text" name="no_hp" required placeholder="Contoh: 08123456789" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Maksud & Tujuan Pertemuan</label>
                            <textarea name="tujuan_bertemu" rows="3" required placeholder="Sampaikan poin esensial tujuan menghadap bupati..." 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Unggah Arsip Berkas (Multiple)</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg bg-gray-50 hover:bg-gray-100 transition-colors relative">
                                <div class="space-y-1 text-center">
                                    <span class="text-2xl block">📁</span>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="file-upload" class="relative cursor-pointer bg-transparent rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-hidden">
                                            <span>Pilih dokumen</span>
                                            <input id="file-upload" name="berkas[]" type="file" class="sr-only" multiple accept=".pdf,.doc,.docx,.jpg,.png">
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-400">PDF, DOCX, PNG up to 10MB</p>
                                </div>
                            </div>
                            <div id="file-list" class="mt-2 text-xs text-gray-500 space-y-1"></div>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-4 rounded-lg shadow-sm transition-colors text-sm cursor-pointer">
                            Simpan & Daftarkan Tamu
                        </button>
                    </form>
                </div>
            </div>

            <!-- KOLOM KANAN: MONITORING BUKU TAMU & PERUBAHAN STATUS -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-xs border border-gray-200 p-6">
                    <div class="border-b border-gray-100 pb-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 flex items-center">
                                <span class="mr-2">📊</span> Monitoring Antrean Kunjungan
                            </h2>
                            <p class="text-xs text-gray-500 mt-1">Daftar berkas masuk dan status disposisi hari ini.</p>
                        </div>
                    </div>

                    <!-- TABLE AREA -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                                    <th class="py-3 px-4 font-semibold">Tamu & Instansi</th>
                                    <th class="py-3 px-4 font-semibold">Tujuan</th>
                                    <th class="py-3 px-4 font-semibold">Berkas</th>
                                    <th class="py-3 px-4 font-semibold">Status</th>
                                    <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @forelse($tamu as $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-gray-900">{{ $item->nama_tamu }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->instansi_asal }}</div>
                                        <div class="text-xs text-indigo-600 font-mono mt-0.5">{{ $item->no_hp }}</div>
                                    </td>
                                    <td class="py-4 px-4 max-w-xs">
                                        <p class="text-gray-700 truncate" title="{{ $item->tujuan_bertemu }}">{{ $item->tujuan_bertemu }}</p>
                                        <span class="text-[11px] text-gray-400 block mt-1">🕒 {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->translatedFormat('d M Y') }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($item->berkas->count() > 0)
                                            <div class="space-y-1">
                                                @foreach($item->berkas as $file)
                                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="inline-flex items-center text-xs bg-gray-100 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 px-2 py-1 rounded border border-gray-200 truncate max-w-[150px]">
                                                    📄 <span class="ml-1 truncate">{{ $file->nama_berkas }}</span>
                                                </a>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Tidak ada berkas</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        <!-- BADGE STATUS WARNA DINAMIS -->
                                        @php
                                            $badges = [
                                                'menunggu' => 'bg-amber-100 text-amber-800 border-amber-200',
                                                'diproses' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                'diterima' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                                'disposisi' => 'bg-purple-100 text-purple-800 border-purple-200',
                                                'selesai' => 'bg-gray-100 text-gray-800 border-gray-300',
                                                'ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                                            ];
                                            $badgeClass = $badges[$item->status] ?? 'bg-gray-100';
                                        @php
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeClass }} capitalize">
                                            {{ $item->status }}
                                        </span>
                                        @if($item->catatan_status)
                                            <p class="text-[11px] text-gray-500 mt-1 italic max-w-[150px] truncate" title="{{ $item->catatan_status }}">✍️ {{ $item->catatan_status }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <button onclick="openModalStatus('{{ $item->id }}', '{{ $item->status }}', '{{ $item->catatan_status }}')" 
                                            class="text-xs bg-white text-gray-700 hover:bg-gray-100 border border-gray-300 font-medium py-1 px-3 rounded shadow-xs transition-colors cursor-pointer">
                                            Ubah Status
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-400 italic">
                                        Belum ada antrean tamu hari ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- MODAL POPUP: UBAH STATUS & DISPOSISI -->
    <div id="modal-status" class="hidden fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4 animate-fade-in">
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 max-w-md w-full overflow-hidden">
            <div class="bg-indigo-900 text-white px-6 py-4 flex justify-between items-center">
                <h3 class="font-bold text-base">Pembaruan Status & Arahan</h3>
                <button onclick="closeModalStatus()" class="text-indigo-200 hover:text-white font-bold text-lg cursor-pointer">&times;</button>
            </div>
            
            <form id="form-update-status" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PATCH')
                
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Pilih Status Baru</label>
                    <select id="modal-select-status" name="status" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        <option value="menunggu">🟨 Menunggu</option>
                        <option value="diproses">🟦 Diproses</option>
                        <option value="diterima">🟩 Diterima</option>
                        <option value="disposisi">🟪 Disposisi</option>
                        <option value="selesai">⬛ Selesai</option>
                        <option value="ditolak">🟥 Ditolak</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Catatan Disposisi / Alasan</label>
                    <textarea id="modal-catatan" name="catatan_status" rows="3" placeholder="Tulis instruksi disposisi (misal: 'Teruskan ke Dinas PU') atau alasan penolakan di sini..." 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-100">
                    <button type="button" onclick="closeModalStatus()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC UNTUK INTERAKSI TEMPLATE -->
    <script>
        // Logika Menampilkan List File yang Dipilih Sebelum Diunggah
        const fileUpload = document.getElementById('file-upload');
        const fileList = document.getElementById('file-list');
        
        fileUpload.addEventListener('change', function() {
            fileList.innerHTML = '';
            if (this.files.length > 0) {
                fileList.innerHTML = '<p class="font-semibold text-indigo-600">Berkas siap unggah:</p>';
                for (let i = 0; i < this.files.length; i++) {
                    fileList.innerHTML += `<div>📄 ${this.files[i].name} (${(this.files[i].size/1024/1024).toFixed(2)} MB)</div>`;
                }
            }
        });

        // Logika Penanganan Modal Status & Jalur Route Dinamis
        function openModalStatus(id, currentStatus, currentNotes) {
            const modal = document.getElementById('modal-status');
            const form = document.getElementById('form-update-status');
            const selectStatus = document.getElementById('modal-select-status');
            const textCatatan = document.getElementById('modal-catatan');
            
            // Set action route Laravel secara dinamis dengan id yang dipilih
            form.action = `/buku-tamu/${id}/status`;
            
            // Set value sesuai kondisi data saat ini
            selectStatus.value = currentStatus;
            textCatatan.value = currentNotes === 'null' ? '' : currentNotes;
            
            // Tampilkan modal
            modal.classList.remove('hidden');
        }

        function closeModalStatus() {
            document.getElementById('modal-status').classList.add('hidden');
        }
    </script>
</body>
</html>