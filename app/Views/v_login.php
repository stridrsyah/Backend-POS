<?php
// Session & config sudah di-load oleh index.php
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PAYPOS</title>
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
            --blue-mid: #60a5fa;
            --text: #0f172a;
            --text-mid: #475569;
            --text-muted: #94a3b8;
            --border: #cbd5e1;
            --input-bg: #eef1f8;
            --bg-page: #dde3ef;
            --bg-right: #f1f4fb;
            --white: #f8fafc;
            --success: #10b981;
            --error: #ef4444;
            --radius: 12px;
            --shadow-lg: 0 16px 56px rgba(15, 23, 42, .16);
        }

        html,
        body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            min-height: 100vh;
            background: var(--bg-page);
        }

        /* ── LAYOUT ── */
        .auth-wrap {
            display: grid;
            grid-template-columns: 1fr 460px;
            min-height: 100vh;
        }

        /* ── LEFT ── */
        .panel-left {
            background: linear-gradient(150deg, var(--blue-deep) 0%, var(--blue-dark) 45%, var(--blue) 100%);
            display: flex;
            flex-direction: column;
            padding: 48px 56px;
            position: relative;
            overflow: hidden;
        }

        /* dot grid */
        .panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='rgba(255,255,255,0.09)'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* gradient glow overlay bergerak */
        .panel-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 25% 20%, rgba(96, 165, 250, .30) 0%, transparent 60%),
                radial-gradient(ellipse 50% 60% at 75% 80%, rgba(30, 58, 138, .50) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 60% 40%, rgba(37, 99, 235, .20) 0%, transparent 55%);
            animation: glowPulse 8s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: 0;
        }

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

        /* ── Floating circles ── */
        .deco {
            position: absolute;
            pointer-events: none;
            border-radius: 50%;
            z-index: 0;
        }

        .deco-1 {
            width: 400px;
            height: 400px;
            border: 2px solid rgba(255, 255, 255, .12);
            top: -140px;
            right: -140px;
            animation: floatA 9s ease-in-out infinite alternate;
        }

        .deco-2 {
            width: 260px;
            height: 260px;
            border: 2px solid rgba(255, 255, 255, .10);
            bottom: -90px;
            left: -90px;
            animation: floatB 12s ease-in-out infinite alternate;
        }

        .deco-3 {
            width: 130px;
            height: 130px;
            background: rgba(147, 197, 253, .14);
            border: 1.5px solid rgba(255, 255, 255, .15);
            bottom: 140px;
            right: 80px;
            animation: floatA 7s ease-in-out infinite alternate-reverse;
        }

        /* dot ekstra */
        .deco-4 {
            position: absolute;
            pointer-events: none;
            border-radius: 50%;
            z-index: 0;
            width: 80px;
            height: 80px;
            background: rgba(96, 165, 250, .16);
            top: 20%;
            left: 7%;
            animation: floatB 10s ease-in-out infinite alternate;
        }

        .deco-5 {
            position: absolute;
            pointer-events: none;
            border-radius: 50%;
            z-index: 0;
            width: 50px;
            height: 50px;
            background: rgba(147, 197, 253, .12);
            top: 65%;
            right: 12%;
            animation: floatA 13s ease-in-out infinite alternate-reverse;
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

        /* ── Rotating diamonds ── */
        .deco-d {
            position: absolute;
            pointer-events: none;
            z-index: 0;
        }

        .deco-d1 {
            width: 26px;
            height: 26px;
            border: 2.5px solid rgba(255, 255, 255, .30);
            top: 18%;
            right: 9%;
            animation: spinD 18s linear infinite;
        }

        .deco-d2 {
            width: 16px;
            height: 16px;
            background: rgba(255, 255, 255, .22);
            bottom: 22%;
            left: 8%;
            animation: spinD 13s linear infinite reverse;
        }

        .deco-d3 {
            position: absolute;
            pointer-events: none;
            z-index: 0;
            width: 11px;
            height: 11px;
            border: 2px solid rgba(255, 255, 255, .22);
            top: 52%;
            left: 14%;
            animation: spinD 22s linear infinite;
        }

        .deco-d4 {
            position: absolute;
            pointer-events: none;
            z-index: 0;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(147, 197, 253, .35);
            top: 40%;
            right: 18%;
            animation: spinD 16s linear infinite reverse;
        }

        @keyframes spinD {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* ── Pulse dot status ── */
        .left-bottom {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, .12);
            position: relative;
            z-index: 1;
        }

        .left-bottom-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #10b981;
            flex-shrink: 0;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, .7);
            animation: rippleDot 2s ease-out infinite;
        }

        @keyframes rippleDot {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, .7);
            }

            70% {
                box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .left-bottom span {
            font-size: 12.5px;
            color: rgba(255, 255, 255, .55);
        }

        .left-bottom strong {
            color: rgba(255, 255, 255, .85);
        }

        /* ── card fade-in ── */
        @keyframes cardIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-box {
            animation: cardIn .4s ease both;
        }

        .panel-left-inner {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .left-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .left-logo-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
        }

        .left-logo-name {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.4px;
        }

        .left-logo-name span {
            color: #93c5fd;
        }

        .left-body {
            margin: auto 0;
            padding: 48px 0 40px;
        }

        .left-tagline {
            font-size: 38px;
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -.6px;
            color: #fff;
            margin-bottom: 18px;
        }

        .left-tagline em {
            color: #93c5fd;
            font-style: normal;
        }

        .left-desc {
            font-size: 15px;
            color: rgba(255, 255, 255, .68);
            line-height: 1.78;
            max-width: 380px;
            margin-bottom: 44px;
        }

        .left-stats {
            display: flex;
            gap: 36px;
            margin-bottom: 44px;
        }

        .stat-num {
            display: block;
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
            line-height: 1;
        }

        .stat-num span {
            color: #93c5fd;
        }

        .stat-lbl {
            display: block;
            font-size: 12px;
            color: rgba(255, 255, 255, .5);
            margin-top: 5px;
        }

        .left-features {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .feat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, .72);
        }

        .feat-icon {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #93c5fd;
        }

        .mobile-deco,
        .mobile-deco-d {
            display: none;
        }

        /* ── RIGHT ── */
        .panel-right {
            background: var(--bg-right);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 56px 48px;
            border-left: 1px solid rgba(203, 213, 225, .6);
        }

        .form-box {
            width: 100%;
            max-width: 360px;
        }

        .mobile-logo {
            display: none;
            align-items: center;
            gap: 11px;
            margin-bottom: 28px;
        }

        .mobile-logo-icon {
            width: 40px;
            height: 40px;
            background: var(--blue);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #fff;
        }

        .mobile-logo-name {
            font-size: 18px;
            font-weight: 800;
            color: var(--text);
        }

        .mobile-logo-name span {
            color: var(--blue);
        }

        .form-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -.5px;
            margin-bottom: 6px;
        }

        .form-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        /* alert */
        .alert {
            padding: 12px 14px;
            border-radius: var(--radius);
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .alert i {
            margin-top: 1px;
            flex-shrink: 0;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-success {
            background: #d1fae5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        /* Google button */
        .btn-google {
            width: 100%;
            padding: 11px 14px;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-mid);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background .2s, border-color .2s, box-shadow .2s;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .btn-google:hover {
            background: #fff;
            border-color: #93c5fd;
            box-shadow: 0 2px 10px rgba(37, 99, 235, .10);
        }

        .btn-google img {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .divider span {
            font-size: 12px;
            color: var(--text-muted);
            white-space: nowrap;
        }

        /* fields */
        .field {
            margin-bottom: 16px;
        }

        .field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text);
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
            color: var(--text-muted);
            font-size: 13px;
            pointer-events: none;
            transition: color .2s;
        }

        .field-wrap:focus-within .field-icon {
            color: var(--blue);
        }

        .field-input {
            width: 100%;
            padding: 12px 14px 12px 38px;
            background: var(--input-bg);
            border: 1.5px solid transparent;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
            -webkit-appearance: none;
        }

        .field-input::placeholder {
            color: var(--text-muted);
            font-size: 13.5px;
        }

        .field-input:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .field-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 13px;
            cursor: pointer;
            padding: 4px;
            transition: color .2s;
        }

        .field-toggle:hover {
            color: var(--blue);
        }

        .field-foot {
            display: flex;
            justify-content: flex-end;
            margin-top: 7px;
        }

        .link-sm {
            font-size: 12.5px;
            color: var(--text-muted);
            text-decoration: none;
            transition: color .2s;
        }

        .link-sm:hover {
            color: var(--blue);
        }

        /* submit */
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: var(--blue);
            color: #fff;
            border: none;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .2s, box-shadow .2s, transform .15s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, .28);
        }

        .btn-submit:hover {
            background: var(--blue-dark);
            box-shadow: 0 6px 22px rgba(37, 99, 235, .38);
            transform: translateY(-1px);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        .form-foot {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }

        .form-foot a {
            color: var(--blue);
            font-weight: 700;
            text-decoration: none;
        }

        .form-foot a:hover {
            text-decoration: underline;
        }

        /* ── RESPONSIVE ── */
        @media (max-width:1060px) {
            .auth-wrap {
                grid-template-columns: 1fr;
            }

            .panel-left {
                display: none;
            }

            .panel-right {
                min-height: 100vh;
                /* Background biru sama persis dengan panel kiri */
                background:
                    linear-gradient(150deg, var(--blue-deep) 0%, var(--blue-dark) 45%, var(--blue) 100%);
                border-left: none;
                padding: 48px 24px;
                position: relative;
                overflow: hidden;
            }

            /* dot grid di mobile */
            .panel-right::before {
                content: '';
                position: absolute;
                inset: 0;
                background-image: url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='rgba(255,255,255,0.09)'/%3E%3C/svg%3E");
                pointer-events: none;
                z-index: 0;
            }

            /* glow overlay di mobile */
            .panel-right::after {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(ellipse 60% 50% at 20% 20%, rgba(96, 165, 250, .28) 0%, transparent 60%),
                    radial-gradient(ellipse 50% 50% at 80% 80%, rgba(30, 58, 138, .45) 0%, transparent 60%);
                animation: glowPulse 8s ease-in-out infinite alternate;
                pointer-events: none;
                z-index: 0;
            }

            /* floating shapes di mobile */
            .mobile-deco {
                display: block;
                position: absolute;
                pointer-events: none;
                border-radius: 50%;
                z-index: 0;
            }

            .md-1 {
                width: 300px;
                height: 300px;
                border: 2px solid rgba(255, 255, 255, .12);
                top: -100px;
                right: -100px;
                animation: floatA 9s ease-in-out infinite alternate;
            }

            .md-2 {
                width: 200px;
                height: 200px;
                border: 2px solid rgba(255, 255, 255, .10);
                bottom: -70px;
                left: -70px;
                animation: floatB 12s ease-in-out infinite alternate;
            }

            .md-3 {
                width: 80px;
                height: 80px;
                background: rgba(147, 197, 253, .14);
                top: 15%;
                left: 5%;
                animation: floatB 10s ease-in-out infinite alternate;
            }

            .mobile-deco-d {
                display: block;
                position: absolute;
                pointer-events: none;
                z-index: 0;
            }

            .mdd-1 {
                width: 22px;
                height: 22px;
                border: 2.5px solid rgba(255, 255, 255, .28);
                top: 12%;
                right: 8%;
                animation: spinD 18s linear infinite;
            }

            .mdd-2 {
                width: 14px;
                height: 14px;
                background: rgba(255, 255, 255, .20);
                bottom: 18%;
                left: 7%;
                animation: spinD 13s linear infinite reverse;
            }

            .form-box {
                background: rgba(255, 255, 255, .10);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, .20);
                border-radius: 20px;
                padding: 40px 36px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, .25);
                position: relative;
                z-index: 1;
            }

            /* Sesuaikan warna teks form di atas background biru */
            .form-title {
                color: #fff;
            }

            .form-subtitle {
                color: rgba(255, 255, 255, .70);
            }

            .field-label {
                color: rgba(255, 255, 255, .85);
            }

            .field-input {
                background: rgba(255, 255, 255, .12);
                border-color: rgba(255, 255, 255, .20);
                color: #fff;
            }

            .field-input::placeholder {
                color: rgba(255, 255, 255, .45);
            }

            .field-input:focus {
                background: rgba(255, 255, 255, .18);
                border-color: rgba(255, 255, 255, .55);
                box-shadow: 0 0 0 3px rgba(255, 255, 255, .12);
            }

            .field-icon {
                color: rgba(255, 255, 255, .55);
            }

            .field-wrap:focus-within .field-icon {
                color: rgba(255, 255, 255, .9);
            }

            .field-toggle {
                color: rgba(255, 255, 255, .55);
            }

            .field-toggle:hover {
                color: #fff;
            }

            .link-sm {
                color: rgba(255, 255, 255, .65);
            }

            .link-sm:hover {
                color: #fff;
            }

            .divider::before,
            .divider::after {
                background: rgba(255, 255, 255, .20);
            }

            .divider span {
                color: rgba(255, 255, 255, .55);
            }

            .btn-google {
                background: rgba(255, 255, 255, .10);
                border-color: rgba(255, 255, 255, .25);
                color: #fff;
            }

            .btn-google:hover {
                background: rgba(255, 255, 255, .18);
                border-color: rgba(255, 255, 255, .45);
            }

            .form-foot {
                color: rgba(255, 255, 255, .60);
            }

            .form-foot a {
                color: #93c5fd;
            }

            .mobile-logo-name {
                color: #fff;
            }

            .mobile-logo-name span {
                color: #93c5fd;
            }

            .alert-error {
                background: rgba(239, 68, 68, .15);
                border-color: rgba(239, 68, 68, .35);
                color: #fca5a5;
            }

            .alert-success {
                background: rgba(16, 185, 129, .15);
                border-color: rgba(16, 185, 129, .35);
                color: #6ee7b7;
            }

            .mobile-logo {
                display: flex;
            }
        }

        @media (max-width:520px) {
            .panel-right {
                padding: 24px 16px;
            }

            .form-box {
                padding: 28px 20px;
                border-radius: 16px;
            }

            .form-title {
                font-size: 22px;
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
    <div class="auth-wrap">

        <!-- LEFT -->
        <div class="panel-left">
            <div class="deco deco-1"></div>
            <div class="deco deco-2"></div>
            <div class="deco deco-3"></div>
            <div class="deco-4"></div>
            <div class="deco-5"></div>
            <div class="deco-d deco-d1"></div>
            <div class="deco-d deco-d2"></div>
            <div class="deco-d3"></div>
            <div class="deco-d4"></div>
            <div class="panel-left-inner">
                <div class="left-logo">
                    <div class="left-logo-icon"><i class="fas fa-cash-register"></i></div>
                    <div class="left-logo-name">PAY<span>POS</span></div>
                </div>
                <div class="left-body">
                    <h1 class="left-tagline">Kasir Digital<br>untuk Bisnis <em>Modern</em></h1>
                    <p class="left-desc">Kelola transaksi, stok, dan laporan penjualan dalam satu platform yang cepat, aman, dan mudah digunakan.</p>
                    <div class="left-stats">
                        <div><span class="stat-num">12<span>K+</span></span><span class="stat-lbl">Pengguna aktif</span></div>
                        <div><span class="stat-num">99<span>%</span></span><span class="stat-lbl">Uptime sistem</span></div>
                        <div><span class="stat-num">4.9<span>★</span></span><span class="stat-lbl">Rating pengguna</span></div>
                    </div>
                    <div class="left-features">
                        <div class="feat-item">
                            <div class="feat-icon"><i class="fas fa-chart-line"></i></div>Laporan penjualan real-time
                        </div>
                        <div class="feat-item">
                            <div class="feat-icon"><i class="fas fa-boxes-stacked"></i></div>Manajemen stok otomatis
                        </div>
                        <div class="feat-item">
                            <div class="feat-icon"><i class="fas fa-users"></i></div>Multi kasir &amp; multi cabang
                        </div>
                        <div class="feat-item">
                            <div class="feat-icon"><i class="fas fa-shield-halved"></i></div>Data aman &amp; terenkripsi
                        </div>
                    </div>
                </div>
                <div class="left-bottom">
                    <div class="left-bottom-dot"></div>
                    <span>Dipercaya oleh <strong>12.000+</strong> pemilik bisnis di Indonesia</span>
                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="panel-right">
            <!-- Mobile decorative elements (hidden on desktop) -->
            <div class="mobile-deco md-1"></div>
            <div class="mobile-deco md-2"></div>
            <div class="mobile-deco md-3"></div>
            <div class="mobile-deco-d mdd-1"></div>
            <div class="mobile-deco-d mdd-2"></div>
            <div class="form-box">
                <div class="mobile-logo">
                    <div class="mobile-logo-icon"><i class="fas fa-cash-register"></i></div>
                    <div class="mobile-logo-name">PAY<span>POS</span></div>
                </div>

                <div class="form-title">Selamat datang</div>
                <div class="form-subtitle">Masuk ke akun PAYPOS Anda</div>

                <?php $flash = getFlashMessage();
                if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                        <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                        <span><?= $flash['message'] ?></span>
                    </div>
                <?php endif; ?>

                <!-- Tombol Google -->
                <a href="<?= url('auth/google-redirect') ?>" class="btn-google">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                    Masuk dengan Google
                </a>

                <div class="divider"><span>atau masuk dengan email</span></div>

                <form id="loginForm" method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf(); ?>">

                    <div class="field">
                        <label class="field-label">Email</label>
                        <div class="field-wrap">
                            <i class="fas fa-envelope field-icon"></i>
                            <input type="email" name="email" class="field-input" placeholder="contoh@email.com"
                                value="<?= htmlspecialchars(old('email', '')) ?>" autocomplete="email">
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label">Password</label>
                        <div class="field-wrap">
                            <i class="fas fa-lock field-icon"></i>
                            <input type="password" name="password" id="pwLogin" class="field-input"
                                placeholder="••••••••" style="padding-right:40px" autocomplete="current-password">
                            <button type="button" class="field-toggle" onclick="tpw('pwLogin',this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="field-foot">
                            <a href="<?= url('auth/forgot-password') ?>" class="link-sm">
                                <i class="fas fa-key" style="font-size:11px"></i> Lupa password?
                            </a>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="btnLogin">
                        <i class="fas fa-right-to-bracket"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="form-foot">
                    Belum punya akun? <a href="<?= url('auth/register') ?>"><i class="fas fa-user-plus"></i> Daftar gratis</a>
                    <br><span style="font-size:11.5px;margin-top:4px;display:block">&copy; <?= date('Y') ?> PAYPOS. All rights reserved.</span>
                </div>
            </div>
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
        document.getElementById('loginForm').addEventListener('submit', function() {
            var b = document.getElementById('btnLogin');
            b.disabled = true;
            b.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        });
    </script>
</body>
</html>