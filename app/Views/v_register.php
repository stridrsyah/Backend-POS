<?php
if (!isset($_SESSION)) session_start();
require_once __DIR__ . '/../../config/config.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — PAYPOS</title>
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
            --blue-light: #93c5fd;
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
            --warn: #f59e0b;
            --radius: 12px;
            --shadow-lg: 0 16px 56px rgba(15, 23, 42, .16);
        }

        html,
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }

        body {
            background: var(--bg-page);
        }

        /* ══ LAYOUT ══ */
        .auth-wrap {
            display: grid;
            grid-template-columns: 1fr 500px;
            min-height: 100vh;
        }

        /* ══ LEFT PANEL ══ */
        .panel-left {
            background: linear-gradient(150deg, var(--blue-deep) 0%, var(--blue-dark) 45%, var(--blue) 100%);
            display: flex;
            flex-direction: column;
            padding: 0;
            position: relative;
            overflow: hidden;
        }

        /* dot grid */
        .panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E");
            pointer-events: none;
        }

        /* decorative circles */
        .deco {
            position: absolute;
            pointer-events: none;
            border-radius: 50%;
        }

        /* ── Animasi ── */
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

        @keyframes mobileBgPulse {
            0% {
                background-position: 0% 0%, 100% 0%, 50% 100%, 0 0;
            }

            100% {
                background-position: 4% 6%, 96% 4%, 54% 96%, 0 0;
            }
        }

        /* panel-left glow overlay */
        .panel-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 25% 20%, rgba(96, 165, 250, .30) 0%, transparent 60%),
                radial-gradient(ellipse 50% 60% at 75% 80%, rgba(30, 58, 138, .50) 0%, transparent 60%);
            animation: glowPulse 8s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: 0;
        }

        .deco-1 {
            width: 420px;
            height: 420px;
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
            width: 110px;
            height: 110px;
            background: rgba(147, 197, 253, .14);
            border: 1.5px solid rgba(255, 255, 255, .15);
            top: 48%;
            right: 80px;
            animation: floatA 7s ease-in-out infinite alternate-reverse;
        }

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

        .deco-d {
            position: absolute;
            pointer-events: none;
            z-index: 0;
        }

        .deco-d1 {
            width: 26px;
            height: 26px;
            border: 2.5px solid rgba(255, 255, 255, .30);
            top: 38%;
            right: 10%;
            animation: spinD 18s linear infinite;
        }

        .deco-d2 {
            width: 16px;
            height: 16px;
            background: rgba(255, 255, 255, .22);
            bottom: 32%;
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
            animation: rippleDot 2s ease-out infinite;
        }

        .left-bottom span {
            font-size: 12.5px;
            color: rgba(255, 255, 255, .55);
        }

        .left-bottom strong {
            color: rgba(255, 255, 255, .85);
        }

        .mobile-deco,
        .mobile-deco-d {
            display: none;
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
            padding: 44px 52px;
        }

        /* logo */
        .left-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .left-logo-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .28);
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
            color: var(--blue-light);
        }

        /* center body */
        .left-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 32px 0;
        }

        .left-tagline {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.5px;
            color: #fff;
            margin-bottom: 16px;
        }

        .left-tagline em {
            color: var(--blue-light);
            font-style: normal;
        }

        .left-desc {
            font-size: 14.5px;
            color: rgba(255, 255, 255, .65);
            line-height: 1.75;
            max-width: 360px;
            margin-bottom: 36px;
        }

        /* benefit cards */
        .benefit-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 14px;
            padding: 14px 16px;
            transition: background .2s;
        }

        .benefit-item:hover {
            background: rgba(255, 255, 255, .11);
        }

        .benefit-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .12);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: var(--blue-light);
        }

        .benefit-text {
            padding-top: 1px;
        }

        .benefit-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 3px;
        }

        .benefit-desc {
            font-size: 12px;
            color: rgba(255, 255, 255, .55);
            line-height: 1.5;
        }

        /* bottom note */
        .left-bottom {
            flex-shrink: 0;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, .1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .left-bottom-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--success);
            flex-shrink: 0;
            box-shadow: 0 0 6px rgba(16, 185, 129, .6);
        }

        .left-bottom span {
            font-size: 12.5px;
            color: rgba(255, 255, 255, .55);
        }

        .left-bottom strong {
            color: rgba(255, 255, 255, .8);
        }

        /* ══ RIGHT PANEL ══ */
        .panel-right {
            background: var(--bg-right);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 44px 48px;
            border-left: 1px solid rgba(203, 213, 225, .5);
            overflow-y: auto;
        }

        .form-box {
            width: 100%;
            max-width: 390px;
        }

        /* mobile logo */
        .mobile-logo {
            display: none;
            align-items: center;
            gap: 11px;
            margin-bottom: 24px;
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
            font-size: 24px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -.5px;
            margin-bottom: 5px;
        }

        .form-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-bottom: 22px;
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
            margin-bottom: 16px;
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

        /* Google btn */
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
            transition: all .2s;
            text-decoration: none;
            margin-bottom: 18px;
        }

        .btn-google:hover {
            background: #fff;
            border-color: var(--blue-mid);
            box-shadow: 0 2px 12px rgba(37, 99, 235, .12);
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
            margin-bottom: 18px;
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
            margin-bottom: 13px;
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .field-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 6px;
        }

        .req {
            color: var(--error);
        }

        .field-wrap {
            position: relative;
        }

        .field-icon {
            position: absolute;
            left: 12px;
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
            padding: 11px 13px 11px 36px;
            background: var(--input-bg);
            border: 1.5px solid transparent;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 13.5px;
            color: var(--text);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
            -webkit-appearance: none;
        }

        .field-input::placeholder {
            color: var(--text-muted);
            font-size: 13px;
        }

        .field-input:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .field-toggle {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 13px;
            cursor: pointer;
            padding: 3px;
            transition: color .2s;
        }

        .field-toggle:hover {
            color: var(--blue);
        }

        /* strength */
        .pw-strength {
            display: flex;
            gap: 4px;
            margin-top: 5px;
        }

        .pw-bar {
            height: 3px;
            flex: 1;
            border-radius: 2px;
            background: var(--border);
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
            color: var(--text-muted);
            margin-top: 3px;
        }

        .match-msg {
            font-size: 11px;
            margin-top: 3px;
            min-height: 14px;
        }

        /* info box */
        .info-box {
            padding: 10px 12px;
            border-radius: 9px;
            background: #fef9c3;
            border: 1px solid #fde68a;
            font-size: 11.5px;
            color: #78350f;
            display: flex;
            gap: 8px;
            align-items: flex-start;
            line-height: 1.55;
            margin: 10px 0 14px;
        }

        .info-box i {
            color: var(--warn);
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* submit */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--blue);
            color: #fff;
            border: none;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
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

        /* footer */
        .form-foot {
            margin-top: 16px;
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

        /* ══ RESPONSIVE ══ */
        @media (max-width:1100px) {
            .auth-wrap {
                grid-template-columns: 1fr;
            }

            .panel-left {
                display: none;
            }

            .panel-right {
                min-height: 100vh;
                background: linear-gradient(150deg, var(--blue-deep) 0%, var(--blue-dark) 45%, var(--blue) 100%);
                border-left: none;
                padding: 40px 24px;
                position: relative;
                overflow: hidden;
            }

            .panel-right::before {
                content: '';
                position: absolute;
                inset: 0;
                background-image: url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='rgba(255,255,255,0.09)'/%3E%3C/svg%3E");
                pointer-events: none;
                z-index: 0;
            }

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
                padding: 36px 32px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, .25);
                position: relative;
                z-index: 1;
            }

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

            .info-box {
                background: rgba(245, 158, 11, .15);
                border-color: rgba(245, 158, 11, .35);
                color: #fcd34d;
            }

            .info-box i {
                color: #fbbf24;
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

            .pw-hint {
                color: rgba(255, 255, 255, .55);
            }

            .match-msg span {
                color: #fff !important;
            }

            .req {
                color: #fca5a5;
            }

            .mobile-logo {
                display: flex;
            }
        }

        @media (max-width:540px) {
            .panel-right {
                padding: 20px 14px;
            }

            .form-box {
                padding: 24px 18px;
                border-radius: 16px;
            }

            .field-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-title {
                font-size: 21px;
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

        <!-- ══ LEFT ══ -->
        <div class="panel-left">
            <div class="deco deco-1"></div>
            <div class="deco deco-2"></div>
            <div class="deco deco-3"></div>
            <div class="deco-4"></div>
            <div class="deco-d deco-d1"></div>
            <div class="deco-d deco-d2"></div>
            <div class="deco-d3"></div>

            <div class="panel-left-inner">
                <!-- Logo -->
                <div class="left-logo">
                    <div class="left-logo-icon"><i class="fas fa-cash-register"></i></div>
                    <div class="left-logo-name">PAY<span>POS</span></div>
                </div>

                <!-- Body -->
                <div class="left-body">
                    <h1 class="left-tagline">
                        Mulai Kelola<br>Bisnis Anda <em>Hari Ini</em>
                    </h1>
                    <p class="left-desc">
                        Daftar gratis dan nikmati semua fitur kasir digital yang membantu bisnis Anda tumbuh lebih cepat dan efisien.
                    </p>

                    <div class="benefit-list">
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fas fa-bolt"></i></div>
                            <div class="benefit-text">
                                <div class="benefit-title">Setup dalam 5 Menit</div>
                                <div class="benefit-desc">Tidak perlu keahlian teknis, langsung bisa digunakan</div>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fas fa-shield-halved"></i></div>
                            <div class="benefit-text">
                                <div class="benefit-title">Data Aman &amp; Terenkripsi</div>
                                <div class="benefit-desc">Keamanan berlapis untuk melindungi data bisnis Anda</div>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fas fa-chart-line"></i></div>
                            <div class="benefit-text">
                                <div class="benefit-title">Laporan Real-time</div>
                                <div class="benefit-desc">Pantau performa toko kapan saja dan di mana saja</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom -->
                <div class="left-bottom">
                    <div class="left-bottom-dot"></div>
                    <span>Bergabung dengan <strong>12.000+</strong> pengguna aktif PAYPOS</span>
                </div>
            </div>
        </div>

        <!-- ══ RIGHT ══ -->
        <div class="panel-right">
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

                <div class="form-title">Buat Akun Baru</div>
                <div class="form-subtitle">Daftar dan mulai kelola bisnis Anda sekarang</div>

                <?php $flash = getFlashMessage();
                if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                        <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                        <span><?= htmlspecialchars($flash['message']) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Google -->
                <a href="<?= url('auth/google-redirect') ?>" class="btn-google">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                    Daftar dengan Google
                </a>

                <div class="divider"><span>atau daftar dengan email</span></div>

                <form method="POST" action="<?= url('auth/register') ?>" id="regForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= csrf() ?>">

                    <div class="field-row">
                        <div class="field">
                            <label class="field-label">Nama Lengkap <span class="req">*</span></label>
                            <div class="field-wrap">
                                <i class="fas fa-user field-icon"></i>
                                <input type="text" name="name" class="field-input" placeholder="Nama Anda"
                                    value="<?= htmlspecialchars(old('name', '')) ?>" required autocomplete="name">
                            </div>
                        </div>
                        <div class="field">
                            <label class="field-label">No. Telepon</label>
                            <div class="field-wrap">
                                <i class="fas fa-phone field-icon"></i>
                                <input type="tel" name="phone" class="field-input" placeholder="08xx"
                                    value="<?= htmlspecialchars(old('phone', '')) ?>" autocomplete="tel">
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label">Email <span class="req">*</span></label>
                        <div class="field-wrap">
                            <i class="fas fa-envelope field-icon"></i>
                            <input type="email" name="email" class="field-input" placeholder="email@contoh.com"
                                value="<?= htmlspecialchars(old('email', '')) ?>" required autocomplete="email">
                        </div>
                    </div>

                    <div class="field">
                        <label class="field-label">Password <span class="req">*</span></label>
                        <div class="field-wrap">
                            <i class="fas fa-lock field-icon"></i>
                            <input type="password" name="password" id="pwReg" class="field-input"
                                placeholder="Minimal 6 karakter" required autocomplete="new-password"
                                oninput="chkStr(this.value)" style="padding-right:36px">
                            <button type="button" class="field-toggle" onclick="tpw('pwReg',this)">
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
                        <label class="field-label">Konfirmasi Password <span class="req">*</span></label>
                        <div class="field-wrap">
                            <i class="fas fa-lock field-icon"></i>
                            <input type="password" name="confirm_password" id="pwConf" class="field-input"
                                placeholder="Ulangi password" required autocomplete="new-password"
                                oninput="chkMatch()" style="padding-right:36px">
                            <button type="button" class="field-toggle" onclick="tpw('pwConf',this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="match-msg" id="matchMsg"></div>
                    </div>

                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        <span>Akun ini akan memiliki role <strong>Kasir</strong>. Hubungi admin untuk role lainnya.</span>
                    </div>

                    <button type="submit" class="btn-submit" id="btnReg">
                        <i class="fas fa-user-plus"></i> Buat Akun
                    </button>
                </form>

                <div class="form-foot">
                    Sudah punya akun?
                    <a href="<?= url('auth/login') ?>"><i class="fas fa-sign-in-alt"></i> Login di sini</a>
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
            var lv = ['', 'weak', 'medium', 'medium', 'strong'];
            var lb = ['', 'Lemah', 'Cukup', 'Baik', 'Kuat ✓'];
            var cl = ['', '#ef4444', '#f59e0b', '#f59e0b', '#10b981'];
            for (var i = 0; i < s; i++) document.getElementById(['b1', 'b2', 'b3', 'b4'][i]).classList.add(lv[s]);
            h.textContent = 'Kekuatan: ' + lb[s];
            h.style.color = cl[s];
        }

        function chkMatch() {
            var pw = document.getElementById('pwReg').value;
            var cf = document.getElementById('pwConf').value;
            var el = document.getElementById('matchMsg');
            if (!cf) {
                el.innerHTML = '';
                return;
            }
            el.innerHTML = pw === cf ?
                '<i class="fas fa-check" style="color:#10b981;margin-right:4px"></i><span style="color:#065f46">Password cocok</span>' :
                '<i class="fas fa-times" style="color:#ef4444;margin-right:4px"></i><span style="color:#991b1b">Password tidak cocok</span>';
        }
        document.getElementById('regForm').addEventListener('submit', function(e) {
            var pw = document.getElementById('pwReg').value;
            var cf = document.getElementById('pwConf').value;
            if (pw !== cf) {
                e.preventDefault();
                alert('Konfirmasi password tidak cocok!');
                return;
            }
            var b = document.getElementById('btnReg');
            b.disabled = true;
            b.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        });
    </script>
</body>
</html>