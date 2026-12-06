<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container mt-4">

        <h3 class="mb-3">Data Kategori</h3>

        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-pink">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Kode Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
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
