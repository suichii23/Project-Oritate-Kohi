<?php
require 'koneksi.php';

// Jika sudah login, langsung arahkan ke beranda
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$email_lama = $_SESSION['email_lama'] ?? '';
unset($_SESSION['email_lama']);
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Kohi Track</title>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        :root {
            --kohi-brown: #674431;
            --kohi-brown-dark: #543626;
            --kohi-cream: #FAF6F0;
            --kohi-text: #231B17;
            --kohi-muted: #7A7067;
            --kohi-border: #E5DDD3;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--kohi-cream);
            color: var(--kohi-text);
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            flex-wrap: wrap;
        }

        .brand-panel {
            background-color: var(--kohi-brown);
            color: #FFFFFF;
            flex: 0 0 43%;
            display: flex;
            align-items: center;
            padding: 3rem 4rem;
        }

        .brand-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.14);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
        }

        .brand-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.35rem;
            letter-spacing: -0.02em;
        }

        .brand-subtitle {
            font-size: 0.92rem;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 0;
        }

        .form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
            background-color: var(--kohi-cream);
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background-color: #FFFFFF;
            border: 1px solid #EFE9E1;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(35, 27, 23, 0.06);
            padding: 2rem;
        }

        .login-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--kohi-text);
            margin-bottom: 0.35rem;
        }

        .login-subtitle {
            font-size: 0.875rem;
            color: var(--kohi-muted);
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #4A3F38;
            margin-bottom: 0.4rem;
        }

        .form-control {
            border-color: var(--kohi-border);
            border-radius: 8px;
            padding: 0.6rem 0.85rem;
            font-size: 0.92rem;
            color: var(--kohi-text);
        }

        .form-control:focus {
            border-color: var(--kohi-brown);
            box-shadow: 0 0 0 0.2rem rgba(103, 68, 49, 0.15);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 2.6rem;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 0.65rem;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--kohi-muted);
            padding: 0.25rem;
            line-height: 1;
            cursor: pointer;
        }

        .toggle-password:hover {
            color: var(--kohi-text);
        }

        .forgot-link {
            font-size: 0.8rem;
            color: #7D5842;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            color: var(--kohi-brown-dark);
            text-decoration: underline;
        }

        .btn-kohi {
            background-color: var(--kohi-brown);
            border-color: var(--kohi-brown);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.65rem 1rem;
            border-radius: 8px;
        }

        .btn-kohi:hover,
        .btn-kohi:active {
            background-color: var(--kohi-brown-dark) !important;
            border-color: var(--kohi-brown-dark) !important;
            color: #FFFFFF !important;
        }

        .demo-bar {
            margin-top: 1.25rem;
            font-size: 0.78rem;
            color: var(--kohi-muted);
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.45rem;
        }

        .btn-demo {
            font-size: 0.75rem;
            color: #5E524A;
            background-color: #FFFFFF;
            border: 1px solid var(--kohi-border);
            border-radius: 6px;
            padding: 0.25rem 0.65rem;
            cursor: pointer;
        }

        .btn-demo:hover {
            background-color: #F4EEE6;
            border-color: #D2C5B6;
        }

        @media (max-width: 767.98px) {
            .brand-panel {
                flex: 0 0 100%;
                padding: 2.25rem 1.75rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <!-- Panel Kiri: Branding -->
        <div class="brand-panel">
            <div>
                <div class="brand-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.9"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                        <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                        <line x1="6" y1="2" x2="6" y2="4" />
                        <line x1="10" y1="2" x2="10" y2="4" />
                        <line x1="14" y1="2" x2="14" y2="4" />
                    </svg>
                </div>
                <h1 class="brand-title">Kohi Track</h1>
                <p class="brand-subtitle">Kafe Oritate Kohi &middot; Kota Padang</p>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="form-panel">
            <div class="login-card">
                <h2 class="login-title">Masuk ke Kohi Track</h2>
                <p class="login-subtitle">Gunakan akun yang diberikan Owner kafe.</p>

                <?php if (isset($_SESSION['pesan'])) : ?>
                    <div class="alert alert-<?= htmlspecialchars($_SESSION['pesan']['tipe']) ?> py-2 px-3 small" role="alert">
                        <?= htmlspecialchars($_SESSION['pesan']['teks']) ?>
                    </div>
                    <?php unset($_SESSION['pesan']); ?>
                <?php endif; ?>

                <div id="infoLupaSandi" class="alert alert-info py-2 px-3 small d-none" role="alert">
                    Silakan hubungi Owner Kafe Oritate Kohi untuk mengatur ulang kata sandi Anda.
                </div>

                <form id="formLogin" action="proses_login.php" method="post" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="owner@oritatekohi.id"
                            value="<?= htmlspecialchars($email_lama) ?>"
                            required autofocus>
                    </div>

                    <div class="mb-2">
                        <label for="password" class="form-label">Kata sandi</label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="••••••••" required>
                            <button type="button" class="toggle-password" id="togglePassword"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                                <svg id="eyeOffIcon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                    <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                                <svg id="eyeOnIcon" class="d-none" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="text-end mb-3">
                        <a href="#" id="linkLupaSandi" class="forgot-link">Lupa kata sandi?</a>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="login" value="1" class="btn btn-kohi">
                            Masuk
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>


</body>

</html>