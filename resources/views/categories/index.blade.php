<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Kategori</h3>

            <a href="/categories/create" class="btn text-white"
                style="background-color: #e88aaa;">
                + Tambah Kategori
            </a>
        </div>


@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-bordered table-striped data-table">
                    <thead class="table-pink">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Kode Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->nama_kategori }}</td>
                                <td>{{ $category->kode_kategori }}</td>
                                <td>{{ $category->deskripsi }}</td>
                                <td>{{ $category->status }}</td>

     
                        <td>
                            <div class="d-flex align-items-center gap-2">

                            <a href="/categories/{{ $category->id }}"
                             class="btn btn-info btn-sm text-white">
                             Detail
                            </a>

                            <a href="/categories/{{ $category->id }}/edit"
                             class="btn btn-warning btn-sm">
                             Edit
                            </a>

        <form action="/categories/{{ $category->id }}"
            method="POST" class="m-0">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger btn-sm"
                onclick="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">
                Hapus
            </button>
        </form>

    </div>
</td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>
</x-app>
