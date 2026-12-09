<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Panel staf hanya tersedia di komputer</title>
    <style>
    @import url("<?= htmlspecialchars(isset($base_url) ? $base_url : '/', ENT_QUOTES, 'UTF-8') ?>assets/css/style.css");

    * {
        box-sizing: border-box;
    }

    html,
    body {
        margin: 0;
        padding: 0;
    }

    body {
        padding-bottom: 0 !important;
        background: #0c0e12 radial-gradient(780px 320px at 80% -10%, rgba(229, 37, 42, .12), transparent 62%) !important;
    }

    .notice {
        width: 100%;
        max-width: 560px;
        margin: 32px auto;
        padding: 0 16px;
    }

    .notice-card {
        background: var(--ink-2, #111317);
        border: 1px solid var(--line, #282b32);
        padding: 26px 24px;
    }

    .notice-logo {
        display: block;
        width: auto;
        height: 44px;
        margin-bottom: 22px;
    }

    h1 {
        margin: 0 0 14px;
        font-size: 22px;
        line-height: 1.3;
        color: #f1f5f9;
    }

    p {
        margin: 0 0 14px;
        font-size: 14px;
        line-height: 1.7;
        color: #b8c0cc;
    }

    p:last-child {
        margin-bottom: 0;
    }

    .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-lock {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 10px 16px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #282b32;
    }

    .btn-lock-primary {
        background: #e5252a;
        border-color: #e5252a;
        color: #fff;
    }

    .btn-lock-secondary {
        background: #1a1c20;
        color: #f1f5f9;
    }

    @media (max-width: 600px) {
        .notice {
            margin-top: 18px;
            padding: 0 12px;
        }

        .notice-card {
            padding: 22px 18px;
        }

        h1 {
            font-size: 20px;
        }
    }
    </style>
</head>

<body>
    <main class="notice">
        <div class="notice-card">
            <img class="notice-logo"
                src="<?= htmlspecialchars(isset($base_url) ? $base_url : '/', ENT_QUOTES, 'UTF-8') ?>assets/img/logo/flobiz-logo-all.png"
                alt="Flobiz Apparel">
            <h1>Panel staf hanya tersedia di komputer</h1>
            <p>Halaman admin, kasir, gudang, laporan, dan panel staf lainnya tidak bisa dibuka di ponsel. Silakan gunakan komputer atau laptop untuk mengelola panel staf.</p>
            <p>Halaman toko, keranjang, checkout, pelacakan pesanan, dan akun member tetap bisa dibuka di ponsel.</p>
            <div class="actions">
                <a class="btn-lock btn-lock-primary" href="<?= htmlspecialchars(isset($base_url) ? $base_url : '/', ENT_QUOTES, 'UTF-8') ?>">Kembali ke toko</a>
                <a class="btn-lock btn-lock-secondary" href="<?= htmlspecialchars((isset($base_url) ? $base_url : '/') . 'logout', ENT_QUOTES, 'UTF-8') ?>">Keluar</a>
            </div>
        </div>
    </main>
</body>

</html>
