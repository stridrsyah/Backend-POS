<?php
// Session & config sudah di-load oleh index.php
// $token dan $user di-pass dari AuthController::resetPassword()
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — PayraPOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --blue: #2563eb;
            --blue-dark: #1e40af;
            --blue-deep: #1e3a8a;
            --text: #0f172a;
            --text-mid: #475569;
            --text-muted: #94a3b8;
            --border: #cbd5e1;
            --input-bg: #eef1f8;
            --bg-page: #dde3ef;
            --bg-right: #f1f4fb;
            --white: #f8fafc;
            --success: #10b981;
            --radius: 12px;
            --shadow-lg: 0 16px 56px rgba(15, 23, 42, .16);
        }

        html,
        body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Keyframes ── */
        @keyframes glowPulse {
            0% {
                opacity: .5;
                transform: scale(1) rotate(0deg);
            }

            50% {
                opacity: 1;
                transform: scale(1.06) rotate(2deg);
            }

            100% {
                opacity: .6;
                transform: scale(1.02) rotate(-1deg);
            }
        }

        @keyframes floatA {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(18px, 22px) scale(1.08);
            }
        }

        @keyframes floatB {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(-16px, 20px) scale(1.06);
            }
        }

        @keyframes spinD {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes cardIn {
            from {
                opacity: 0;
                transform: translateY(18px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: linear-gradient(150deg, #1e3a8a 0%, #1e40af 45%, #2563eb 100%);
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='rgba(255,255,255,0.09)'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 25% 20%, rgba(96, 165, 250, .30) 0%, transparent 60%),
                radial-gradient(ellipse 50% 60% at 75% 80%, rgba(30, 58, 138, .50) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 60% 40%, rgba(37, 99, 235, .20) 0%, transparent 55%);
            animation: glowPulse 8s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: 0;
        }

        .bg-s {
            position: fixed;
            pointer-events: none;
            border-radius: 50%;
            z-index: 0;
        }

        .bs1 {
            width: 380px;
            height: 380px;
            border: 2px solid rgba(255, 255, 255, .12);
            top: -140px;
            right: -140px;
            animation: floatA 9s ease-in-out infinite alternate;
        }

        .bs2 {
            width: 250px;
            height: 250px;
            border: 2px solid rgba(255, 255, 255, .10);
            bottom: -90px;
            left: -90px;
            animation: floatB 12s ease-in-out infinite alternate;
        }

        .bs3 {
            width: 110px;
            height: 110px;
            background: rgba(147, 197, 253, .14);
            border: 1.5px solid rgba(255, 255, 255, .15);
            top: 15%;
            right: 8%;
            animation: floatA 7s ease-in-out infinite alternate-reverse;
        }

        .bs4 {
            width: 75px;
            height: 75px;
            background: rgba(96, 165, 250, .16);
            bottom: 22%;
            left: 6%;
            animation: floatB 10s ease-in-out infinite alternate;
        }

        .bg-d {
            position: fixed;
            pointer-events: none;
            z-index: 0;
        }

        .bd1 {
            width: 26px;
            height: 26px;
            border: 2.5px solid rgba(255, 255, 255, .30);
            top: 18%;
            right: 9%;
            animation: spinD 18s linear infinite;
        }

        .bd2 {
            width: 16px;
            height: 16px;
            background: rgba(255, 255, 255, .22);
            bottom: 22%;
            left: 8%;
            animation: spinD 13s linear infinite reverse;
        }

        .bd3 {
            width: 11px;
            height: 11px;
            border: 2px solid rgba(255, 255, 255, .22);
            top: 52%;
            left: 5%;
            animation: spinD 22s linear infinite;
        }

        .bd4 {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(147, 197, 253, .35);
            bottom: 40%;
            right: 6%;
            animation: spinD 16s linear infinite reverse;
        }

        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, .10);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 20px;
            padding: 44px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .30);
            animation: cardIn .4s ease both;
        }

        .card-logo {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 28px;
        }

        .card-logo-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, .20);
            border: 1px solid rgba(255, 255, 255, .30);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #fff;
        }

        .card-logo-name {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
        }

        .card-logo-name span {
            color: #93c5fd;
        }

        .card-icon {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #fff;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 24px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
            margin-bottom: 6px;
        }

        .card-desc {
            font-size: 14px;
            color: rgba(255, 255, 255, .70);
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .card-desc strong {
            color: #fff;
        }

        .alert {
            padding: 12px 14px;
            border-radius: var(--radius);
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .alert i {
            margin-top: 1px;
            flex-shrink: 0;
        }

        .alert-error {
            background: rgba(239, 68, 68, .15);
            border: 1px solid rgba(239, 68, 68, .35);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(16, 185, 129, .15);
            border: 1px solid rgba(16, 185, 129, .35);
            color: #6ee7b7;
        }

        .field {
            margin-bottom: 16px;
        }

        .field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: rgba(255, 255, 255, .85);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 7px;
        }

        .field-wrap {
            position: relative;
        }

        .field-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, .55);
            font-size: 13px;
            pointer-events: none;
            transition: color .2s;
        }

        .field-wrap:focus-within .field-icon {
            color: #fff;
        }

        .field-input {
            width: 100%;
            padding: 12px 14px 12px 38px;
            background: rgba(255, 255, 255, .12);
            border: 1.5px solid rgba(255, 255, 255, .20);
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 14px;
            color: #fff;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
            -webkit-appearance: none;
        }

        .field-input::placeholder {
            color: rgba(255, 255, 255, .45);
        }

        .field-input:focus {
            border-color: rgba(255, 255, 255, .55);
            background: rgba(255, 255, 255, .18);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, .12);
        }

        .field-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(255, 255, 255, .55);
            font-size: 13px;
            cursor: pointer;
            padding: 4px;
            transition: color .2s;
        }

        .field-toggle:hover {
            color: #fff;
        }

        .pw-strength {
            display: flex;
            gap: 4px;
            margin-top: 5px;
        }

        .pw-bar {
            height: 3px;
            flex: 1;
            border-radius: 2px;
            background: rgba(255, 255, 255, .20);
            transition: background .3s;
        }

        .pw-bar.weak {
            background: #ef4444;
        }

        .pw-bar.medium {
            background: #f59e0b;
        }

        .pw-bar.strong {
            background: #10b981;
        }

        .pw-hint {
            font-size: 11px;
            color: rgba(255, 255, 255, .55);
            margin-top: 3px;
        }

        .match-msg {
            font-size: 11px;
            margin-top: 3px;
            min-height: 14px;
        }

        .match-msg span {
            color: #fff !important;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: rgba(255, 255, 255, .20);
            border: 1.5px solid rgba(255, 255, 255, .40);
            color: #fff;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .2s, box-shadow .2s, transform .15s;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .20);
        }

        .btn-submit:hover {
            background: rgba(255, 255, 255, .28);
            transform: translateY(-1px);
            box-shadow: 0 6px 22px rgba(0, 0, 0, .25);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        .card-foot {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: rgba(255, 255, 255, .60);
        }

        .card-foot a {
            color: #93c5fd;
            font-weight: 700;
            text-decoration: none;
        }

        .card-foot a:hover {
            color: #fff;
            text-decoration: underline;
        }

        @media (max-width:480px) {
            .card {
                padding: 28px 20px;
            }

            .card-title {
                font-size: 20px;
            }
        }

        * {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        *::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body>
    <div class="bg-s bs1"></div>
    <div class="bg-s bs2"></div>
    <div class="bg-s bs3"></div>
    <div class="bg-s bs4"></div>
    <div class="bg-d bd1"></div>
    <div class="bg-d bd2"></div>
    <div class="bg-d bd3"></div>
    <div class="bg-d bd4"></div>

    <div class="card">
        <div class="card-logo">
            <div class="card-logo-icon"><i class="fas fa-cash-register"></i></div>
            <div class="card-logo-name">Payra<span>POS</span></div>
        </div>

        <div class="card-icon"><i class="fas fa-lock-open"></i></div>
        <div class="card-title">Buat Password Baru</div>
        <div class="card-desc">
            Halo, <strong><?= htmlspecialchars($user['name'] ?? '') ?></strong>! Masukkan password baru untuk akun Anda.
        </div>

        <?php $flash = getFlashMessage();
        if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= url('auth/reset-password/' . urlencode($token)) ?>" id="resetForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo csrf(); ?>">

            <div class="field">
                <label class="field-label">Password Baru</label>
                <div class="field-wrap">
                    <i class="fas fa-lock field-icon"></i>
                    <input type="password" name="password" id="pwNew" class="field-input"
                        placeholder="Minimal 6 karakter" required
                        autocomplete="new-password"
                        oninput="chkStr(this.value)" style="padding-right:38px">
                    <button type="button" class="field-toggle" onclick="tpw('pwNew',this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="pw-strength">
                    <div class="pw-bar" id="b1"></div>
                    <div class="pw-bar" id="b2"></div>
                    <div class="pw-bar" id="b3"></div>
                    <div class="pw-bar" id="b4"></div>
                </div>
                <div class="pw-hint" id="pwHint"></div>
            </div>

            <div class="field">
                <label class="field-label">Konfirmasi Password</label>
                <div class="field-wrap">
                    <i class="fas fa-lock field-icon"></i>
                    <input type="password" name="confirm_password" id="pwConf" class="field-input"
                        placeholder="Ulangi password baru" required
                        autocomplete="new-password"
                        oninput="chkMatch()" style="padding-right:38px">
                    <button type="button" class="field-toggle" onclick="tpw('pwConf',this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="match-msg" id="matchMsg"></div>
            </div>

            <button type="submit" class="btn-submit" id="btnReset">
                <i class="fas fa-check-circle"></i> Simpan Password Baru
            </button>
        </form>

        <div class="card-foot">
            <a href="<?= url('auth/login') ?>"><i class="fas fa-arrow-left"></i> Kembali ke halaman login</a>
        </div>
    </div>
    <script>
        function tpw(id, btn) {
            var i = document.getElementById(id),
                ic = btn.querySelector('i');
            if (i.type === 'password') {
                i.type = 'text';
                ic.className = 'fas fa-eye-slash';
            } else {
                i.type = 'password';
                ic.className = 'fas fa-eye';
            }
        }

        function chkStr(v) {
            ['b1', 'b2', 'b3', 'b4'].forEach(function(b) {
                document.getElementById(b).className = 'pw-bar';
            });
            var h = document.getElementById('pwHint');
            if (!v) {
                h.textContent = '';
                return;
            }
            var s = 0;
            if (v.length >= 6) s++;
            if (v.length >= 10) s++;
            if (/[A-Z]/.test(v) || /[0-9]/.test(v)) s++;
            if (/[^A-Za-z0-9]/.test(v)) s++;
            var lv = ['', 'weak', 'medium', 'medium', 'strong'],
                lb = ['', 'Lemah', 'Cukup', 'Baik', 'Kuat ✓'],
                cl = ['', '#ef4444', '#f59e0b', '#f59e0b', '#10b981'];
            for (var i = 0; i < s; i++) document.getElementById(['b1', 'b2', 'b3', 'b4'][i]).classList.add(lv[s]);
            h.textContent = 'Kekuatan: ' + lb[s];
            h.style.color = cl[s];
        }

        function chkMatch() {
            var pw = document.getElementById('pwNew').value,
                cf = document.getElementById('pwConf').value,
                el = document.getElementById('matchMsg');
            if (!cf) {
                el.innerHTML = '';
                return;
            }
            el.innerHTML = pw === cf ? '<i class="fas fa-check" style="color:#10b981;margin-right:4px"></i><span style="color:#065f46">Password cocok</span>' : '<i class="fas fa-times" style="color:#ef4444;margin-right:4px"></i><span style="color:#991b1b">Password tidak cocok</span>';
        }
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            var pw = document.getElementById('pwNew').value,
                cf = document.getElementById('pwConf').value;
            if (pw !== cf) {
                e.preventDefault();
                alert('Konfirmasi password tidak cocok!');
                return;
            }
            var b = document.getElementById('btnReset');
            b.disabled = true;
            b.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        });
    </script>
</body>

</html>