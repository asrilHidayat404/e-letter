{{-- resources/views/admin/jenis-surat/edit.blade.php --}}
<x-app-layout header="✏️ Edit Jenis Surat">
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted">Edit data jenis surat</p>
            <a href="{{ route('admin.jenis-surat.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.jenis-surat.update', $jenisSurat->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kode <span class="text-danger">*</span></label>
                                <input type="text" name="kode"
                                       class="form-control @error('kode') is-invalid @enderror"
                                       value="{{ old('kode', $jenisSurat->kode) }}" required>
                                <small class="text-muted">Kode unik untuk jenis surat</small>
                                @error('kode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="nama"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama', $jenisSurat->nama) }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Icon</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        @if($jenisSurat->icon)
                                            <i class="{{ $jenisSurat->icon }}"></i>
                                        @else
                                            <i class="fas fa-file-alt"></i>
                                        @endif
                                    </span>
                                    <input type="text" name="icon"
                                           class="form-control @error('icon') is-invalid @enderror"
                                           value="{{ old('icon', $jenisSurat->icon) }}"
                                           placeholder="fas fa-file-alt">
                                </div>
                                <small class="text-muted">Font Awesome icon</small>
                                @error('icon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Warna</label>
                                <div class="d-flex align-items-center gap-3">
                                    <input type="color" name="warna"
                                           class="form-control form-control-color"
                                           value="{{ old('warna', $jenisSurat->warna) }}"
                                           style="width: 100px;">
                                    <span class="text-muted">Pilih warna untuk badge/kode</span>
                                </div>
                                @error('warna')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="3">{{ old('deskripsi', $jenisSurat->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" class="form-check-input"
                                   id="is_active" {{ old('is_active', $jenisSurat->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Aktif</label>
                            <small class="text-muted d-block">Status aktif/nonaktif jenis surat</small>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('admin.jenis-surat.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informasi -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td width="150">ID</td>
                        <td>: {{ $jenisSurat->id }}</td>
                    </tr>
                    <tr>
                        <td>Dibuat</td>
                        <td>: {{ $jenisSurat->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td>Terakhir Update</td>
                        <td>: {{ $jenisSurat->updated_at->format('d F Y H:i') }}</td>
                    </tr>
                    @if($jenisSurat->deleted_at)
                        <tr>
                            <td>Dihapus</td>
                            <td>: {{ $jenisSurat->deleted_at->format('d F Y H:i') }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
