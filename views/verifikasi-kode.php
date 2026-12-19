<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kode – Smart Finder</title>
    <link rel="stylesheet" href="<?= e(asset('css/smartfinder.css')) ?>">
</head>

<body>
    <div class="sf-center-page">
        <div class="sf-center-card">

            <div class="sf-center-logo-wrap" style="justify-content:center;">
                <img src="<?= e(asset('images/logo.png')) ?>" alt="Smart Finder Logo" class="brand-logo large">
            </div>

            <h1 class="sf-center-title">Masukkan Kode OTP</h1>
            <p class="sf-center-desc">
                Masukkan 6 digit kode verifikasi yang telah dikirim ke emailmu.
            </p>

            <?php if (errors()): ?>
            <div class="sf-error"><?= e(Session::firstError()) ?></div>
            <?php endif; ?>

            <form action="<?= e(route('verify.process')) ?>" method="POST" id="otpForm">
                <?= csrf_field() ?>
                
                <input type="hidden" name="kode" id="otpHidden">

                <div class="otp-grid" id="otpGrid">
                    <?php for ($i = 0; $i < 6; $i++): ?> <input class="otp-box" type="text" maxlength="1" inputmode="numeric"
                        pattern="\d" id="otp<?= e($i) ?>" data-index="<?= e($i) ?>" autocomplete="off">
                        <?php endfor; ?>
                </div>

                <button type="submit" class="btn-primary" style="margin-bottom:16px;">Verifikasi</button>
            </form>

            <div style="text-align:center;">
                <a href="<?= e(route('password.forgot')) ?>" class="sf-link" style="font-size:13px;">
                    Kirim ulang kode
                </a>
            </div>

        </div>
    </div>

    <script src="<?= e(asset('js/verifikasi-kode.js')) ?>"></script>
</body>

</html>