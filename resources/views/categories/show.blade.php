<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container mt-4">

        <div class="card shadow-sm">
            <div class="card-header text-white"
                style="background-color: #e88aaa;">
                <h5 class="mb-0">Detail Kategori</h5>
            </div>

            <div class="card-body">

                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Kategori</th>
                        <td>{{ $category->nama_kategori }}</td>
                    </tr>

                    <tr>
                        <th>Kode Kategori</th>
                        <td>{{ $category->kode_kategori }}</td>
                    </tr>

                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $category->deskripsi }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{{ $category->status }}</td>
                    </tr>
                </table>

                <a href="/categories" class="btn btn-secondary">
                    Kembali
                </a>

                <a href="/categories/{{ $category->id }}/edit"
                    class="btn btn-warning">
                    Edit Kategori
                </a>

            </div>
        </div>

    </div>
</x-app>
