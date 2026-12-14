<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nur Hikmah Tugas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light"
         style="background-color: #fce4ec;">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/dashboard"
               style="color: #c2185b;">
                DATA PRODUK
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="/dashboard">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="/categories">
                            Kategori
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="/subcategories">
                            Subkategori
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    {{-- Title --}}
    <div class="py-5 text-center text-white"
         style="background-color: #f7a8c4;">
        <h1 class="fw-bold">{{ $title }}</h1>
    </div>

    {{-- Content --}}
    <div class="container my-5">
        {{ $slot }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <script>
         $(document).ready(function () {
            $('.data-table').DataTable({
                language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
            }
            });
        });
    </script>


</body>
</html>
