<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container mt-4">

        <div class="card shadow-sm">
            <div class="card-header text-white"
                style="background-color: #e88aaa;">
                <h5 class="mb-0">Tambah Data Subkategori</h5>
            </div>

            <div class="card-body">

                <form action="/subcategories" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select">
                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Subkategori</label>
                        <input type="text" name="nama_subkategori"
                            class="form-control"
                            value="{{ old('nama_subkategori') }}"
                            placeholder="Masukkan nama subkategori">
                        @error('nama_subkategori')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kode Subkategori</label>
                        <input type="text" name="kode_subkategori"
                            class="form-control"
                            value="{{ old('kode_subkategori') }}"
                            placeholder="Contoh: SUB-00001">
                        @error('kode_subkategori')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"
                            rows="3"
                            placeholder="Masukkan deskripsi">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">-- Pilih Status --</option>
                            <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" name="urutan"
                            class="form-control"
                            value="{{ old('urutan') }}"
                            placeholder="Masukkan urutan">
                        @error('urutan')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control"
                            rows="3"
                            placeholder="Masukkan keterangan">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn text-white"
                            style="background-color: #e88aaa;">
                            Simpan
                        </button>

                        <a href="/subcategories" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</x-app>
