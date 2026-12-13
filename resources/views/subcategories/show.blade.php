<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container mt-4">
        <h3 class="mb-3">Detail Subkategori</h3>

        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-bordered">
                    <tr>
                        <th width="25%">Nama Subkategori</th>
                        <td>{{ $subcategory->nama_subkategori }}</td>
                    </tr>

                    <tr>
                        <th>Kode Subkategori</th>
                        <td>{{ $subcategory->kode_subkategori }}</td>
                    </tr>

                    <tr>
                        <th>Kategori</th>
                        <td>{{ $subcategory->category->nama_kategori ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $subcategory->deskripsi }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{{ $subcategory->status }}</td>
                    </tr>

                    <tr>
                        <th>Urutan</th>
                        <td>{{ $subcategory->urutan }}</td>
                    </tr>

                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $subcategory->keterangan }}</td>
                    </tr>
                </table>

                <a href="/subcategories" class="btn btn-secondary">
                    Kembali
                </a>

            </div>
        </div>
    </div>
</x-app>
