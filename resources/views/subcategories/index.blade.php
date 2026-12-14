<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Subkategori</h3>
            <a href="/subcategories/create" class="btn text-white"
                style="background-color: #e88aaa;">
                + Tambah Subkategori
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped data-table">
                        <thead class="table-pink">
                            <tr>
                                <th>No</th>
                                <th>Nama Subkategori</th>
                                <th>Kode Subkategori</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Urutan</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($subcategories as $subcategory)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $subcategory->nama_subkategori }}</td>
                                    <td>{{ $subcategory->kode_subkategori }}</td>
                                    <td>{{ $subcategory->category->nama_kategori ?? '-' }}</td>
                                    <td>{{ $subcategory->deskripsi }}</td>
                                    <td>{{ $subcategory->status }}</td>
                                    <td>{{ $subcategory->urutan }}</td>
                                    <td>{{ $subcategory->keterangan }}</td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="/subcategories/{{ $subcategory->id }}"
                                                class="btn btn-info btn-sm text-white">
                                                Detail
                                            </a>

                                            <a href="/subcategories/{{ $subcategory->id }}/edit"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="/subcategories/{{ $subcategory->id }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus subkategori ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">
                                        Belum ada data subkategori.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app>
