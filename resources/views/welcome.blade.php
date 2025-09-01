<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Framework Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <!-- Header -->
    <header>
        <h2 class="text-gold">My Framework Page</h2>
        <nav>
            <a href="/">Home</a> |
            <a href="https://laravel.com" target="_blank">Laravel</a>
        </nav>
    </header>

    <!-- Content -->
    <div class="container">
        <h1 class="fw-bold">Framework Web</h1>
        <p>
            Framework web adalah <b>kerangka kerja</b> yang membantu developer membangun website 
            atau aplikasi web dengan lebih cepat, terstruktur, dan mudah dipelihara. 
            Ibaratnya seperti pondasi dan peralatan siap pakai, sehingga tidak perlu membuat semuanya dari nol.
        </p>

        <div class="card">
            <h3>Manfaat Framework Web</h3>
            <ul>
                <li><b>Mempercepat pengembangan</b> — sudah ada fitur dasar seperti routing, autentikasi, dan koneksi database.</li>
                <li><b>Kode lebih terstruktur</b> — mudah dibaca, dipahami, dan dipelihara.</li>
                <li><b>Keamanan lebih baik</b> — banyak framework melindungi dari SQL Injection, XSS, CSRF, dll.</li>
                <li><b>Mendukung kerja tim</b> — standar penulisan kode jelas sehingga memudahkan kolaborasi.</li>
            </ul>
        </div>

        <div class="card">
            <h3>Contoh Framework Web Populer</h3>
            <ul>
                <li>Laravel (PHP)</li>
                <li>Django (Python)</li>
                <li>Express.js (Node.js)</li>
                <li>Spring Boot (Java)</li>
                <li>React.js (JavaScript - Frontend)</li>
            </ul>
        </div>

        <!-- Tambahkan Gambar -->
        <div class="mt-4 text-center">
            <img src="{{ asset('images/framework.jpg') }}" alt="Framework Web">
            <p class="mt-2 text-muted">Gambar ilustrasi Framework Web</p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Fahru Rizal Almufariz | Dibuat dengan Laravel</p>
    </footer>


</body>
</html>
