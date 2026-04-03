<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Akses Dibatasi</title>
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <style>
        body { background-color: #f8f9fa; }
        .error-box { max-width: 500px; }
        .error-code { font-size: 120px; font-weight: 900; line-height: 1; color: #5d87ff; opacity: 0.2; position: absolute; top: -40px; left: 50%; transform: translateX(-50%); z-index: -1; }
    </style>
</head>
<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center">
        <div class="text-center px-4 position-relative error-box">
            <div class="error-code">403</div>

            <div class="mb-4">
                <i class="ti ti-shield-lock text-primary" style="font-size: 60px;"></i>
            </div>

            <h2 class="fw-bold text-dark mb-2">Akses Terbatas</h2>
            <p class="text-muted mb-4">
                Maaf, Anda tidak memiliki izin untuk masuk ke area ini. Silakan hubungi Administrator jika Anda merasa ini adalah kesalahan.
            </p>

            <div class="d-flex gap-2 justify-content-center">
                <a href="javascript:history.back()" class="btn btn-outline-primary px-4">
                    <i class="ti ti-arrow-left me-1"></i> Kembali
                </a>
                <a href="{{ url('/') }}" class="btn btn-primary px-4 shadow-sm">
                    <i class="ti ti-smart-home me-1"></i> Dashboard
                </a>
            </div>

            <div class="mt-5 pt-4 border-top">
                <p class="text-muted small mb-0">Terautentikasi sebagai:</p>
                <h6 class="fw-semibold mb-1">{{ auth()->user()->nama ?? auth()->user()->name ?? 'Guest' }}</h6>
                <span class="badge bg-light text-primary border border-primary border-opacity-25 px-3">
                    Role: {{ ucfirst(auth()->user()->role ?? 'None') }}
                </span>
            </div>
        </div>
    </div>
</body>
</html>
