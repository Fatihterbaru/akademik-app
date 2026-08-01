<!DOCTYPE html>
<html>
<head>
    <title>Sistem Akademik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="/">
            Admin Akademik
        </a>

        <div class="navbar-nav">

            <a class="nav-link" href="/">
                Dashboard
            </a>
            <a class="nav-link" href="/about">
    About
</a>

            <a class="nav-link" href="/mahasiswa">
                Mahasiswa
            </a>
            <a class="nav-link" href="/jurusan">
    Jurusan
</a>
<a class="nav-link" href="/mata-kuliah">
    Mata Kuliah
</a>
<a class="nav-link" href="/nilai">
    Nilai
</a>

        </div>

    </div>

</nav>

<div class="container mt-4">

    @yield('content')

</div>
<footer class="text-center mt-5 mb-3 text-muted">

    <hr>

    <p>
        © 2026 Sistem Akademik Mahasiswa - Laravel 12
    </p>

</footer>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))

<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    })
</script>
<script>

    document.querySelectorAll('.form-delete').forEach(form => {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            Swal.fire({
                title: 'Yakin?',
                text: "Data akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

</script>

@endif
@if(session('success'))

<script>

    Swal.fire({

        icon: 'success',

        title: 'Berhasil',

        text: '{{ session('success') }}',

        timer: 2000,

        showConfirmButton: false

    });

</script>

@endif
</body>
</html>