<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

use KHT\Security;

Security::sendSecurityHeaders();
$csrfToken = Security::csrfToken();
$today = date('Y-m-d');
$maxDate = date('Y-m-d', strtotime('+30 days'));
$hospitalId = htmlspecialchars(DEFAULT_HOSPITAL_ID, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; base-uri 'self'; form-action 'self'; object-src 'none'; img-src 'self' data:; font-src 'self' https://cdnjs.cloudflare.com https://fonts.gstatic.com data:; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; connect-src 'self'; frame-src 'none'">
    <title>Navonnati Patient Appointment Booking</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha384-t1nt8BQoYMLFN5p42tRAtuAAFQaCQODekUVeKKZrEnEyp4H2R0RHFz0KWpmj7i8g" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --brand: #912570;
            --brand-dark: #6f1c57;
            --brand-light: #f8ecf4;
            --brand-ring: rgba(145, 37, 112, 0.18);
            --bg: #f6f3f6;
            --line: #ecdfe8;
            --muted: #6b5a68;
            --ink: #241521;
            --accent-indigo: #912570;
            --accent-green: #15803d;
        }
        * { font-family: "Plus Jakarta Sans", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        body {
            background: var(--bg);
            min-height: 100vh;
            padding: 0 0 48px;
            color: var(--ink);

              background-image:
        /* linear-gradient(
            rgba(255, 255, 255, 0.82),
            rgba(255, 255, 255, 0.82)
        ), */
        url("images/back.webp");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
        }

/* new */

/* ===================================
   NAVONNATI TOP HEADER
=================================== */

.navonnati-top-header {
    width: 100%;
    background: #ffffff;
    padding: 14px 0;
    border-bottom: 1px solid #f0e3ec;
    box-shadow: 0 3px 15px rgba(145, 37, 112, 0.08);
    position: relative;
    z-index: 100;
}

/* .navonnati-top-header .container {
    max-width: 1200px;
} */

/* Logo */
.navonnati-logo-link {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
}

.backmain{
      background-image:
        linear-gradient(
            rgba(255, 255, 255, 0.82),
            rgba(255, 255, 255, 0.82)
        ),
        url("images/back.webp");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
.navonnati-logo {
    width: auto;
    height: 58px;
    max-width: 220px;
    object-fit: contain;
    display: block;
}

/* Home Button */
.navonnati-home-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    background: #912570;
    color: #ffffff;
    text-decoration: none;

    padding: 11px 22px;
    border: 2px solid #912570;
    border-radius: 8px;

    font-size: 15px;
    font-weight: 600;

    transition: all 0.3s ease;
}

.navonnati-home-btn i {
    font-size: 14px;
}

/* Hover */
.navonnati-home-btn:hover {
    background: #ffffff;
    color: #912570;
    border-color: #912570;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(145, 37, 112, 0.18);
}

/* Tablet */
@media (max-width: 991px) {

    .navonnati-top-header {
        padding: 12px 0;
    }

    .navonnati-logo {
        height: 52px;
        max-width: 200px;
    }

    .navonnati-home-btn {
        padding: 10px 19px;
        font-size: 14px;
    }
}

/* Mobile */
@media (max-width: 576px) {

    .navonnati-top-header {
        padding: 10px 0;
    }

    .navonnati-logo {
        height: 44px;
        max-width: 160px;
    }

    .navonnati-home-btn {
        padding: 9px 14px;
        font-size: 13px;
        gap: 6px;
        border-radius: 7px;
    }

    .navonnati-home-btn i {
        font-size: 12px;
    }
}

/* Very Small Mobile */
@media (max-width: 360px) {

    .navonnati-logo {
        height: 38px;
        max-width: 135px;
    }

    .navonnati-home-btn {
        padding: 8px 11px;
        font-size: 12px;
    }
}
/* new */









        .wizard-wrap { max-width: 900px; margin: 0 auto; }

        /* ---------- Solid-color header band (no gradients) ---------- */
        .header-band {
            background: var(--brand);
            padding: 60px 12px 66px;
            border-radius: 0 0 32px 32px;
        }
        .header-band .brand-title { color: #fff; font-weight: 700; font-size:32px; }
        .header-band .brand-title i { color: #fff; }
        .header-band .brand-sub { color: rgba(255,255,255,.86); }

        /* ---------- Stepper (replaces old progress bar) ---------- */
        .stepper { display: flex; align-items: flex-start; justify-content: space-between; margin-top: 26px; }
        .stepper-item { display: flex; flex-direction: column; align-items: center; gap: 8px; flex: 0 0 auto; }
        .stepper-circle {
            width: 38px; height: 38px; border-radius: 50%;
            background: rgba(255,255,255,.14); border: 2px solid rgba(255,255,255,.55); color: #fff;
            display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;
            transition: all .2s ease;
        }
        .stepper-label { font-size: 11px; font-weight: 600; color: rgba(255,255,255,.82); text-align: center; max-width: 76px; line-height: 1.25; }
        .stepper-line { flex: 1 1 auto; height: 2px; background: rgba(255,255,255,.3); margin: 18px 4px 0; }
        .stepper-item.active .stepper-circle { background: #fff; border-color: #fff; color: var(--brand); }
        .stepper-item.active .stepper-label { color: #fff; font-weight: 800; }
        .stepper-item.completed .stepper-circle { background: #fff; border-color: #fff; color: #912570; }
        .stepper-line.completed { background: #fff; }

        /* ---------- Cards ---------- */
        .main-cards { margin-top: 28px; }
        .step-card {
            background: #fff; border: 1px solid var(--line); border-left: 5px solid var(--brand);
            border-radius: 16px; box-shadow: 0 12px 30px rgba(145, 118, 130, 0.14); padding: 30px 34px;
        }
        .step-header {
            display: flex; align-items: center; gap: 12px; margin-bottom: 22px;
            padding-bottom: 14px; border-bottom: 1px solid var(--line);
        }
        .step-number {
            width: 36px; height: 36px; border-radius: 50%; background: var(--brand); color: #fff;
            display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;
        }
        .step-title { font-size: 1.12rem; font-weight: 700; margin: 0; color: var(--ink); }

        .form-control, .form-select { border-radius: 10px; border-color: #ddcdda; padding: .7rem .9rem; }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand); box-shadow: 0 0 0 .2rem var(--brand-ring);
        }
        input[type="date"] { cursor: pointer; }

        /* ---------- Custom dropdown (always opens BELOW the field, own scroll) ---------- */
        .custom-select-wrap { position: relative; }
        .custom-select-wrap select { display: none; }
        .custom-select-trigger {
            width: 100%; text-align: left; background: #fff; border: 1.5px solid #ddcdda;
            border-radius: 10px; padding: .7rem .9rem; display: flex; align-items: center;
            justify-content: space-between; gap: 10px; cursor: pointer; color: var(--ink);
        }
        .custom-select-trigger span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .custom-select-trigger i { color: var(--muted); flex-shrink: 0; transition: transform .15s ease; }
        .custom-select-trigger.open i { transform: rotate(180deg); }
        .custom-select-trigger:focus, .custom-select-trigger.open {
            outline: none; border-color: var(--brand); box-shadow: 0 0 0 .2rem var(--brand-ring);
        }
        .custom-select-trigger:disabled { opacity: .6; cursor: not-allowed; }
        .custom-select-panel {
            position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 60;
            background: #fff; border: 1px solid var(--line); border-radius: 12px;
            box-shadow: 0 14px 34px rgba(145, 118, 130, 0.22);
            display: none; flex-direction: column; max-height: 300px; overflow: hidden;
        }
        .custom-select-search {
            border: none; border-bottom: 1px solid var(--line); padding: .65rem .9rem;
            font-size: .9rem; border-radius: 12px 12px 0 0;
        }
        .custom-select-search:focus { outline: none; background: var(--brand-light); }
        .custom-select-options { overflow-y: auto; padding: 6px; }
        .custom-select-option {
            padding: .55rem .8rem; border-radius: 8px; cursor: pointer; font-size: .92rem; color: var(--ink);
        }
        .custom-select-option:hover, .custom-select-option.active { background: var(--brand-light); }
        .custom-select-option.no-match { color: var(--muted); cursor: default; }
        .custom-select-option.no-match:hover { background: transparent; }

        .btn-brand {
            background: var(--brand); border: none; color: #fff; border-radius: 10px;
            padding: .65rem 1.35rem; font-weight: 600; transition: background .15s ease, transform .1s ease;
        }
        .btn-brand:hover, .btn-brand:focus { background: var(--brand-dark); color: #fff; }
        .btn-brand:active { transform: scale(.98); }
        .btn-brand:disabled { opacity: .5; }
        .btn-outline-brand {
            background: #fff; border: 1.5px solid var(--brand); color: var(--brand); border-radius: 10px;
            padding: .5rem 1.1rem; font-weight: 600; transition: all .15s ease;
        }
        .btn-outline-brand:hover:not(:disabled) { background: var(--brand-light); color: var(--brand-dark); }
        .btn-outline-brand:disabled { opacity: .45; cursor: not-allowed; }
        .btn-otp {
            background: var(--accent-green); border: none; color: #fff; border-radius: 10px;
            padding: .65rem 1.35rem; font-weight: 600;
        }
        .btn-otp:hover { background: #116830; color: #fff; }
        .btn-otp:disabled { opacity: .55; }
        .btn-submit {
            background: var(--accent-indigo); border: none; color: #fff; border-radius: 10px;
            padding: .65rem 1.35rem; font-weight: 600;
        }
        .btn-submit:hover { background: #a92582; color: #fff; }
        .btn-submit:disabled { opacity: .55; }

        .time-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(132px, 1fr)); gap: 10px; }
        .slot-btn {
            border: 1.5px solid #e3d5e0; background: #fff; border-radius: 10px;
            padding: 10px 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: .15s ease;
            color: var(--ink);
        }
        .slot-btn:hover:not(:disabled) { border-color: var(--brand); background: var(--brand-light); }
        .slot-btn.selected { background: var(--brand); border-color: var(--brand); color: #fff; }
        .slot-btn:disabled { opacity: .4; cursor: not-allowed; background: #f5f2f4; }

        .profile-box {
            display: none; margin-top: 14px; padding: 14px 16px; background: var(--brand-light);
            border-radius: 10px; border-left: 3px solid var(--brand);
        }

        /* ---------- Toast notifications (custom, matches design mock) ---------- */
        .toast-container {
            position: fixed; top: 16px; right: 16px; z-index: 1080;
            display: flex; flex-direction: column; gap: 12px;
            width: min(340px, calc(100vw - 24px));
        }
        .toast-item {
            position: relative; overflow: hidden;
            display: flex; align-items: center; gap: 12px;
            padding: 14px 16px 16px; border-radius: 10px; color: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,.22);
            animation: toastSlideIn .25s ease-out;
        }
        .toast-item.is-hiding { animation: toastSlideOut .2s ease-in forwards; }
        .toast-item.toast-info { background: #2f8fe0; }
        .toast-item.toast-danger { background: #e0393e; }
        .toast-item.toast-warning { background: #f2b705; }
        .toast-item.toast-success { background: #22b14c; }
        .toast-icon {
            width: 24px; height: 24px; border-radius: 50%; flex-shrink: 0;
            background: rgba(255,255,255,.28);
            display: inline-flex; align-items: center; justify-content: center; font-size: 12px;
        }
        .toast-msg { flex: 1; font-size: 14px; font-weight: 600; line-height: 1.3; }
        .toast-close {
            background: none; border: none; color: #fff; opacity: .85; cursor: pointer;
            font-size: 14px; line-height: 1; padding: 4px; flex-shrink: 0;
        }
        .toast-close:hover { opacity: 1; }
        .toast-progress {
            position: absolute; left: 0; bottom: 0; height: 3px; width: 100%;
            background: rgba(255,255,255,.55);
            animation-name: toastProgress; animation-timing-function: linear; animation-fill-mode: forwards;
        }
        @keyframes toastProgress { from { width: 100%; } to { width: 0%; } }
        @keyframes toastSlideIn { from { opacity: 0; transform: translateX(24px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes toastSlideOut { from { opacity: 1; transform: translateX(0); } to { opacity: 0; transform: translateX(24px); } }
        @media (max-width: 576px) {
            .toast-container { top: 10px; right: 10px; left: 10px; width: auto; }
        }

        .loading-overlay {
            display: none; position: fixed; inset: 0; background: rgba(36,21,33,.32);
            z-index: 2000; align-items: center; justify-content: center;
        }
        .loading-overlay.show { display: flex; }
        .spinner-box {
            background: #fff; border-radius: 14px; padding: 18px 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,.15); font-weight: 600; color: var(--brand);
        }
        .spinner-box i { color: var(--brand); }
        .hint { font-size: .9rem; color: var(--muted); }
        /* DD-MM-YYYY display for date fields (Appointment Date, Date of Birth).
           The real input[type=date] (.date-native) is kept fully functional
           (value, min/max, required, validation, native picker) but made
           invisible; it sits on top so every click/tap still opens the native
           calendar. .date-display is a readonly text field underneath that
           only ever shows "DD-MM-YYYY" or the picked date in that format. */
        .date-field-wrap { position: relative; }
        .date-field-wrap .date-display { padding-right: 2.6rem; }
        .date-field-wrap .date-display-icon {
            position: absolute; right: .9rem; top: 50%; transform: translateY(-50%);
            color: #6c757d; pointer-events: none;
        }
        .date-field-wrap input.date-native {
            position: absolute; inset: 0; width: 100%; height: 100%;
            opacity: 0; margin: 0; padding: 0; border: 0; cursor: pointer;
        }
        .empty-state {
            border: 1px dashed #d8c4d3; border-radius: 12px; padding: 18px; color: var(--muted);
            background: var(--brand-light); text-align: center;
        }
        .booking-panel { border: 1px solid #e3d5e0; border-radius: 14px; padding: 22px; background: #fff; }
        .booking-panel h4 { font-size: 1.15rem; font-weight: 700; margin-bottom: 18px; color: var(--ink); }
        .otp-timer {
            width: 52px; height: 52px; border-radius: 50%;
            border: 3px solid var(--accent-green); color: var(--accent-green);
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px; flex-shrink: 0;
        }
        .otp-timer.expired { border-color: #94a3b8; color: #94a3b8; }
        .otp-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .otp-row input#otpInput { max-width: 180px; }
        .highlight-pulse { animation: pulseRing 1.4s ease-out 2; }
        @keyframes pulseRing {
            0% { box-shadow: 0 0 0 0 var(--brand-ring); }
            70% { box-shadow: 0 0 0 8px rgba(145,37,112,0); }
            100% { box-shadow: 0 0 0 0 rgba(145,37,112,0); }
        }
        .success-wrap {
            max-width: 640px; margin: 40px auto; background: #fff;
            border: 1px solid var(--line); border-radius: 16px; padding: 36px 28px;
            box-shadow: 0 16px 40px rgba(145, 118, 130, 0.18);
            border-top: 4px solid var(--brand);
        }
        .success-wrap h2 { text-align: center; font-size: 1.6rem; font-weight: 800; margin-bottom: 12px; color: var(--ink); }
        .success-msg { text-align: center; color: var(--accent-green); font-weight: 700; margin-bottom: 22px; }
        .success-row { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-bottom: 1px solid #f1e6ee; }
        .success-row:last-of-type { border-bottom: 0; }
        .success-row span:first-child { font-weight: 700; color: var(--muted); }
        .success-actions { margin-top: 22px; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .success-actions a { color: var(--brand); font-weight: 600; text-decoration: none; }

        @media (max-width: 767px) {

        .header-band .brand-title {

            font-size: 26px;
        }

            .step-card { padding: 20px; }
            .time-grid { grid-template-columns: repeat(2, 1fr); }
            .stepper-label { font-size: 9px; max-width: 54px; }
            .stepper-circle { width: 30px; height: 30px; font-size: 12px; }
            .success-row { flex-direction: column; }
        }
        @media print {
            body { background: #fff; padding: 0; }
            .header-band, .loading-overlay, .toast-container { display: none !important; }
            .success-wrap { box-shadow: none; border: 0; margin: 0; max-width: 100%; }
            .success-actions { display: none; }
        }
    </style>
</head>
<body>
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner-box"><i class="fas fa-circle-notch fa-spin me-2"></i><span id="loadingText">Please wait...</span></div>
</div>

<!-- Top Header -->
<header class="navonnati-top-header">
    <div class="container">
        <div class="row align-items-center">
            
            <!-- Logo -->
            <div class="col-6">
                <a href="index.php" class="navonnati-logo-link">
                    <img src="images/Navonnati-logo.png"
                         alt="Navonnati"
                         class="navonnati-logo">
                </a>
            </div>

            <!-- Home Button -->
            <div class="col-6 text-end">
                <a href="https://navonnati.com/" class="navonnati-home-btn" rel="noopener noreferrer" referrerpolicy="strict-origin-when-cross-origin">
                    <i class="fas fa-house"></i>
                    <span>Home</span>
                </a>
            </div>

        </div>
    </div>
</header>



<div class="header-band">
    <div class="container wizard-wrap">
        <div class="text-center">
            <h2 class="brand-title"><i class="fas fa-hospital me-2"></i>Navonnati Patient Appointment Booking</h2>
            <p class="brand-sub mb-0">Book your doctor appointment in a few easy steps</p>
        </div>

        <div class="stepper" id="stepperNav">
            <div class="stepper-item" data-step="1">
                <div class="stepper-circle">1</div>
                <span class="stepper-label">Speciality</span>
            </div>
            <div class="stepper-line" data-line="1"></div>
            <div class="stepper-item" data-step="2">
                <div class="stepper-circle">2</div>
                <span class="stepper-label">Doctor</span>
            </div>
            <div class="stepper-line" data-line="2"></div>
            <div class="stepper-item" data-step="3">
                <div class="stepper-circle">3</div>
                <span class="stepper-label">Date</span>
            </div>
            <div class="stepper-line" data-line="3"></div>
            <div class="stepper-item" data-step="4">
                <div class="stepper-circle">4</div>
                <span class="stepper-label">Time</span>
            </div>
            <div class="stepper-line" data-line="4"></div>
            <div class="stepper-item" data-step="5">
                <div class="stepper-circle">5</div>
                <span class="stepper-label">Login / OTP</span>
            </div>
        </div>
    </div>
</div>

<div class="container wizard-wrap main-cards" id="wizardRoot">

    <!-- 1: Specialisation -->
    <div class="step-card" id="step1">
        <div class="step-header"><span class="step-number">1</span><h3 class="step-title">Select Specialisation</h3></div>
        <label class="form-label fw-semibold">Department / Specialisation</label>
        <div class="custom-select-wrap" id="specSelectWrap">
            <select id="specSelect"><option value="">Loading...</option></select>
            <button type="button" class="custom-select-trigger" id="specSelectTrigger" disabled>
                <span id="specSelectTriggerText">Loading...</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="custom-select-panel" id="specSelectPanel">
                <input type="text" class="custom-select-search" id="specSelectSearch" placeholder="Search specialisation...">
                <div class="custom-select-options" id="specSelectOptions"></div>
            </div>
        </div>
        <div class="hint mt-2" id="specHint"></div>
        <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-brand" id="step1Next" disabled>Next <i class="fas fa-arrow-right ms-1"></i></button>
        </div>
    </div>

    <!-- 2: Doctor -->
    <div class="step-card" id="step2" style="display:none;">
        <div class="step-header"><span class="step-number">2</span><h3 class="step-title">Select Doctor</h3></div>
        <p class="hint mb-3">Specialisation: <strong id="specLabel"></strong></p>
        <label class="form-label fw-semibold">Doctor</label>
        <select id="doctorSelect" class="form-select"><option value="">-- Select Doctor --</option></select>
        <div class="profile-box" id="doctorProfile">
            <div class="fw-semibold" id="profName"></div>
            <div class="small text-muted" id="profMeta"></div>
        </div>
        <div class="hint mt-2" id="doctorHint"></div>
        <div class="d-flex justify-content-between mt-4">
            <button class="btn btn-outline-secondary" type="button" onclick="goToStep(1)"><i class="fas fa-arrow-left me-1"></i> Back</button>
            <button class="btn btn-brand" id="step2Next" disabled>Next <i class="fas fa-arrow-right ms-1"></i></button>
        </div>
    </div>

    <!-- 3: Date -->
    <div class="step-card" id="step3" style="display:none;">
        <div class="step-header"><span class="step-number">3</span><h3 class="step-title">Select Appointment Date</h3></div>
        <p class="hint">Doctor: <strong id="dateDoctorLabel"></strong></p>
        <label class="form-label fw-semibold">Date</label>
        <div class="date-field-wrap">
            <input type="text" id="appointmentDateDisplay" class="form-control date-display" readonly placeholder="DD-MM-YYYY">
            <i class="fas fa-calendar-days date-display-icon"></i>
            <input type="date" id="appointmentDate" class="date-native"
                   min="<?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?>"
                   max="<?= htmlspecialchars($maxDate, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="hint mt-2" id="dateHint"></div>
        <div class="d-flex justify-content-between mt-4">
            <button class="btn btn-outline-secondary" type="button" onclick="goToStep(2)"><i class="fas fa-arrow-left me-1"></i> Back</button>
            <button class="btn btn-brand" id="step3Next" disabled>Next <i class="fas fa-arrow-right ms-1"></i></button>
        </div>
    </div>

    <!-- 4: Time -->
    <div class="step-card" id="step4" style="display:none;">
        <div class="step-header"><span class="step-number">4</span><h3 class="step-title">Select Available Time</h3></div>
        <p class="hint mb-3">
            <strong id="slotDoctorLabel"></strong> on <strong id="slotDateLabel"></strong>
        </p>
        <div class="time-grid" id="timeSlotGrid"></div>
        <div class="hint mt-2" id="slotHint"></div>
        <div class="d-flex justify-content-between mt-4">
            <button class="btn btn-outline-secondary" type="button" onclick="goToStep(3)"><i class="fas fa-arrow-left me-1"></i> Back</button>
            <button class="btn btn-brand" id="step4Next" disabled>Next <i class="fas fa-arrow-right ms-1"></i></button>
        </div>
    </div>

    <!-- 5: Login / Register / OTP / Book (no UHID field) -->
    <div class="step-card" id="step5" style="display:none;">
        <div class="step-header"><span class="step-number">5</span><h3 class="step-title">Login / Register</h3></div>

        <div class="booking-panel" id="loginBookPanel">
            <h4 id="bookingAtTitle">Booking</h4>

            <div class="mb-3">
                <label class="form-label fw-semibold">Time Slot</label>
                <input type="text" id="loginSlotDisplay" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Mobile Number</label>
                <input type="tel" id="loginMobile" class="form-control" maxlength="10" placeholder="10-digit mobile" inputmode="numeric">
            </div>

            <div class="mb-3" id="patientNameWrap" style="display:none;">
                <label class="form-label fw-semibold d-flex justify-content-between align-items-center">
                    <span>Patient Name</span>
                    <button type="button" class="btn btn-link btn-sm p-0" id="refreshPatientsBtn" title="Refresh patient list">
                        <i class="fas fa-rotate-right"></i>
                    </button>
                </label>
                <select id="patientSelect" class="form-select">
                    <option value="">Select Patient Name</option>
                </select>
                <div class="hint mt-1" id="patientLookupHint">Enter mobile number to load linked patients.</div>
            </div>

            <div class="mb-3" id="otpWrap" style="display:none;">
                <label class="form-label fw-semibold">OTP</label>
                <div class="otp-row">
                    <input type="text" id="otpInput" class="form-control" maxlength="6" inputmode="numeric" placeholder="Enter OTP" autocomplete="one-time-code">
                    <button type="button" class="btn btn-outline-brand" id="resendOtpBtn" disabled>
                        <i class="fas fa-rotate-right me-1"></i>Resend OTP
                    </button>
                    <div class="otp-timer expired" id="otpTimer" style="display:none;">60s</div>
                </div>
                <div class="hint mt-1" id="otpHint"></div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                <button type="button" class="btn btn-submit" id="submitBookBtn" disabled>Submit</button>
                <button type="button" class="btn btn-otp" id="getOtpBtn">Get OTP</button>
                <button type="button" class="btn btn-outline-brand btn-sm" id="showRegisterBtn">
                    <i class="fas fa-user-plus me-1"></i> Register New Patient
                </button>
            </div>
        </div>

        <div class="booking-panel mt-3" id="registerPanel" style="display:none;">
            <h4>New Patient Registration</h4>
            <p class="hint">Your selected doctor, date and slot will be preserved.</p>
            <form id="registerForm" autocomplete="off">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Salutation *</label>
                        <select name="Salutation" id="salutationSelect" class="form-select" required>
                            <option value="">Loading...</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">First Name *</label>
                        <input type="text" name="FName" id="regFirstName" class="form-control" required maxlength="50">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Last Name *</label>
<input type="text" name="LName" class="form-control" maxlength="50" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Gender *</label>
                        <select name="Gender" class="form-select" required>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date of Birth *</label>
                        <div class="date-field-wrap">
                            <input type="text" id="regDOBDisplay" class="form-control date-display" readonly placeholder="DD-MM-YYYY">
                            <i class="fas fa-calendar-days date-display-icon"></i>
                            <input type="date" name="DOB" id="regDOB" class="date-native" required max="<?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Mobile *</label>
                        <input type="tel" name="MobileNo" id="regMobile" class="form-control" required maxlength="10" pattern="[6-9][0-9]{9}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="EmailId" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" name="Address1" class="form-control" maxlength="120">
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-brand" type="submit" id="registerBtn">
                            <i class="fas fa-user-plus me-1"></i> Register &amp; Continue
                        </button>
                        <button class="btn btn-outline-secondary" type="button" id="cancelRegisterBtn">Cancel</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <button class="btn btn-outline-secondary" type="button" onclick="goToStep(4)"><i class="fas fa-arrow-left me-1"></i> Back</button>
        </div>
    </div>
</div>

<!-- Success / Appointment Details -->
<div class="container" id="successRoot" style="display:none;">
    <div class="success-wrap" id="successCard">
        <h2>Appointment Details</h2>
        <div class="success-msg" id="successMessage">Doctor Appointment Successfully Booked</div>
        <div class="success-row"><span>Specialisation:</span><span id="successSpec"></span></div>
        <div class="success-row"><span>Doctor Name:</span><span id="successDoctor"></span></div>
        <div class="success-row"><span>Patient Name:</span><span id="successPatient"></span></div>
        <div class="success-row"><span>Patient Mobile:</span><span id="successMobile"></span></div>
        <div class="success-row"><span>Booked Date:</span><span id="successDate"></span></div>
        <div class="success-row"><span>Booked Time:</span><span id="successTime"></span></div>
        <div class="success-actions">
            <a href="#" id="bookAgainLink">Click here to Book an another appointment.</a>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="printBtn" title="Print">
                <i class="fas fa-print"></i>
            </button>
        </div>
    </div>
</div>

<!-- Toast notifications render here (see showToast() in script) -->
<div class="toast-container" id="toastContainer"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const HOSPITAL_ID = '<?= $hospitalId ?>';
    const TOTAL_STEPS = 5;
    const LS_KEY = 'navoneethi_patients_by_mobile';
    const OTP_SECONDS = 60;
    const SAFE_ERROR_MSG = 'Something went wrong. Please try again.';
    const TOAST_DURATION_MS = 3800;

    const booking = {
        specId: null,
        specName: '',
        doctorId: null,
        doctorName: '',
        doctorProfile: null,
        availableDays: {},
        loadedSlots: [],
        dateYmd: '',
        dateDmy: '',
        fromTime: '',
        toTime: '',
        mobile: '',
        patients: [],
        selectedPatient: null,
        otpSent: false,
        otpForUhid: null,
        otpTimerId: null,
        otpEndsAt: 0,
    };

    let saving = false;
    let registering = false;
    let lookupTimer = null;
    let sendingOtp = false;

    const steps = [null,
        document.getElementById('step1'),
        document.getElementById('step2'),
        document.getElementById('step3'),
        document.getElementById('step4'),
        document.getElementById('step5')
    ];

    /**
     * Custom toast matching the design mock: colored bar, icon circle,
     * message, close button and a draining progress bar along the bottom.
     * Signature kept identical to the old Bootstrap-based version
     * (message, type) so every existing showToast(...) call still works.
     * type: 'success' | 'danger' | 'warning' | 'info'
     */
    function showToast(message, type) {
        const container = document.getElementById('toastContainer');
        const kind = ['success', 'danger', 'warning', 'info'].includes(type) ? type : 'danger';
        const icons = {
            info: 'fa-info',
            danger: 'fa-exclamation',
            warning: 'fa-triangle-exclamation',
            success: 'fa-check',
        };

        const toast = document.createElement('div');
        toast.className = 'toast-item toast-' + kind;
        toast.setAttribute('role', 'alert');

        const icon = document.createElement('div');
        icon.className = 'toast-icon';
        icon.innerHTML = '<i class="fas ' + icons[kind] + '"></i>';

        const msg = document.createElement('div');
        msg.className = 'toast-msg';
        msg.textContent = String(message || '');

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'toast-close';
        closeBtn.setAttribute('aria-label', 'Close');
        closeBtn.innerHTML = '<i class="fas fa-xmark"></i>';

        const progress = document.createElement('div');
        progress.className = 'toast-progress';
        progress.style.animationDuration = TOAST_DURATION_MS + 'ms';

        toast.appendChild(icon);
        toast.appendChild(msg);
        toast.appendChild(closeBtn);
        toast.appendChild(progress);
        container.appendChild(toast);

        let dismissed = false;
        let autoTimer = null;

        function dismiss() {
            if (dismissed) return;
            dismissed = true;
            clearTimeout(autoTimer);
            toast.classList.add('is-hiding');
            toast.addEventListener('animationend', function () {
                toast.remove();
            }, { once: true });
        }

        closeBtn.addEventListener('click', dismiss);
        autoTimer = setTimeout(dismiss, TOAST_DURATION_MS);
    }

    function setLoading(show, text) {
        document.getElementById('loadingText').textContent = text || 'Please wait...';
        document.getElementById('loadingOverlay').classList.toggle('show', !!show);
    }

    /** Avoid showing credentials, tokens, stack traces, or HTML error pages in the UI. */
    function safeUserMessage(message, fallback) {
        const msg = String(message || '').trim();
        if (!msg) return fallback || SAFE_ERROR_MSG;
        if (msg.length > 180) return fallback || SAFE_ERROR_MSG;
        if (/[<>]|client[_ ]?secret|access[_ ]?token|authorization|bearer\s|stack trace|exception|credentials|php\.|\/src\/|\/vendor\/|\.env|password|api[_ ]?key/i.test(msg)) {
            return fallback || SAFE_ERROR_MSG;
        }
        return msg;
    }

    function maskMobile(mobile) {
        const m = String(mobile || '').replace(/\D+/g, '');
        if (m.length < 4) return 'your mobile';
        return '******' + m.slice(-4);
    }

    function ymdToDmy(ymd) {
        const p = (ymd || '').split('-');
        if (p.length !== 3) return '';
        return p[2] + '-' + p[1] + '-' + p[0];
    }

    /** Extract UHID only — never persist full patient PHI in localStorage. */
    function normalizeUhidList(list) {
        if (!Array.isArray(list)) return [];
        const out = [];
        list.forEach((item) => {
            const uhid = typeof item === 'string' ? item : (item && item.uhid ? String(item.uhid) : '');
            const clean = String(uhid).trim();
            if (clean && out.indexOf(clean) === -1) out.push(clean);
        });
        return out;
    }

    function readLocalMap() {
        try {
            const map = JSON.parse(localStorage.getItem(LS_KEY) || '{}') || {};
            let dirty = false;
            Object.keys(map).forEach((mobile) => {
                const normalized = normalizeUhidList(map[mobile]);
                const raw = map[mobile];
                const needsMigrate = !Array.isArray(raw)
                    || raw.some((item) => typeof item === 'object' && item !== null)
                    || JSON.stringify(raw) !== JSON.stringify(normalized);
                if (needsMigrate) {
                    map[mobile] = normalized;
                    dirty = true;
                }
            });
            if (dirty) writeLocalMap(map);
            return map;
        } catch (e) {
            return {};
        }
    }

    function writeLocalMap(map) {
        try {
            localStorage.setItem(LS_KEY, JSON.stringify(map));
        } catch (e) { /* quota / private mode — ignore */ }
    }

    function saveLocalPatient(mobile, patient) {
        if (!mobile || !patient || !patient.uhid) return;
        const map = readLocalMap();
        const list = normalizeUhidList(map[mobile]);
        const uhid = String(patient.uhid).trim();
        if (uhid && list.indexOf(uhid) === -1) list.push(uhid);
        map[mobile] = list;
        writeLocalMap(map);
    }

    /**
     * Replace (not merge) the cached UHID list for a mobile with the backend's
     * current patient list, so deleted/removed patients drop out of the cache too.
     * Backend remains the source of truth; this cache only seeds the lookup hint.
     */
    function reconcileLocalPatients(mobile, patients) {
        if (!mobile) return;
        const map = readLocalMap();
        map[mobile] = normalizeUhidList((patients || []).map((p) => p && p.uhid));
        writeLocalMap(map);
    }

    function localUhidsForMobile(mobile) {
        return normalizeUhidList(readLocalMap()[mobile]);
    }

    function clearAfterSpec() {
        booking.doctorId = null;
        booking.doctorName = '';
        booking.doctorProfile = null;
        clearAfterDoctor();
        document.getElementById('doctorSelect').innerHTML = '<option value="">-- Select Doctor --</option>';
        document.getElementById('doctorProfile').style.display = 'none';
        document.getElementById('step2Next').disabled = true;
        document.getElementById('doctorHint').textContent = '';
    }

    function clearAfterDoctor() {
        booking.availableDays = {};
        booking.dateYmd = '';
        booking.dateDmy = '';
        clearAfterDate();
        document.getElementById('appointmentDate').value = '';
        syncAppointmentDateDisplay();
        document.getElementById('appointmentDate').disabled = false;
        document.getElementById('step3Next').disabled = true;
        document.getElementById('dateHint').textContent = '';
        document.getElementById('dateHint').style.color = '';
    }

    function clearAfterDate() {
        booking.loadedSlots = [];
        booking.fromTime = '';
        booking.toTime = '';
        clearLoginOtpState(false);
        document.getElementById('timeSlotGrid').innerHTML = '';
        document.getElementById('step4Next').disabled = true;
        document.getElementById('slotHint').textContent = '';
    }

    function clearLoginOtpState(clearMobile) {
        booking.patients = [];
        booking.selectedPatient = null;
        booking.otpSent = false;
        booking.otpForUhid = null;
        stopOtpTimer();
        if (clearMobile) {
            booking.mobile = '';
            document.getElementById('loginMobile').value = '';
        }
        document.getElementById('patientSelect').innerHTML = '<option value="">Select Patient Name</option>';
        document.getElementById('patientNameWrap').style.display = 'none';
        document.getElementById('patientLookupHint').textContent = 'Enter mobile number to load linked patients.';
        document.getElementById('otpWrap').style.display = 'none';
        document.getElementById('otpInput').value = '';
        document.getElementById('otpHint').textContent = '';
        document.getElementById('otpTimer').style.display = 'none';
        document.getElementById('submitBookBtn').disabled = true;
        document.getElementById('getOtpBtn').disabled = false;
        document.getElementById('getOtpBtn').style.display = 'inline-block';
        document.getElementById('resendOtpBtn').disabled = true;
        document.getElementById('registerPanel').style.display = 'none';
        document.getElementById('loginBookPanel').style.display = 'block';
    }

    async function callApi(action, params, method, body) {
        params = params || {};
        method = method || 'GET';
        const url = new URL('api.php', window.location.href);
        url.searchParams.set('action', action);
        url.searchParams.set('hospitalid', HOSPITAL_ID);
        Object.keys(params).forEach((k) => {
            if (params[k] === undefined || params[k] === null) return;
            url.searchParams.set(k, params[k]);
        });
        const options = {
            method: method,
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        };
        if (body) options.body = JSON.stringify(body);
        let res;
        try {
            res = await fetch(url, options);
        } catch (e) {
            return { success: false, message: 'Network error. Please check your connection.', data: null };
        }
        let payload;
        try {
            payload = await res.json();
        } catch (e) {
            return { success: false, message: 'Invalid server response', data: null };
        }
        if (!payload || typeof payload !== 'object') {
            return { success: false, message: 'Invalid server response', data: null };
        }
        if (payload.message) {
            payload.message = safeUserMessage(payload.message, SAFE_ERROR_MSG);
        }
        return payload;
    }

    function updateStepper(step) {
        document.querySelectorAll('#stepperNav .stepper-item').forEach((item) => {
            const s = parseInt(item.getAttribute('data-step'), 10);
            item.classList.toggle('active', s === step);
            item.classList.toggle('completed', s < step);
        });
        document.querySelectorAll('#stepperNav .stepper-line').forEach((line) => {
            const idx = parseInt(line.getAttribute('data-line'), 10);
            line.classList.toggle('completed', idx < step);
        });
    }

    window.goToStep = function (step) {
        document.getElementById('wizardRoot').style.display = 'block';
        document.getElementById('successRoot').style.display = 'none';
        steps.forEach((el, idx) => { if (el) el.style.display = idx === step ? 'block' : 'none'; });
        updateStepper(step);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    // Click anywhere on a date field (not just the calendar icon) to open the native picker.
    function enableClickToOpenDate(input) {
        if (!input) return;
        input.addEventListener('click', function () {
            if (typeof this.showPicker === 'function') {
                try { this.showPicker(); } catch (e) { /* browser blocked / unsupported, ignore */ }
            }
        });
        input.addEventListener('focus', function () {
            if (typeof this.showPicker === 'function') {
                try { this.showPicker(); } catch (e) { /* ignore */ }
            }
        });
    }
    enableClickToOpenDate(document.getElementById('appointmentDate'));
    enableClickToOpenDate(document.getElementById('regDOB'));

    // Purely visual: mirrors a real (invisible) date input's value into its
    // readonly text field as DD-MM-YYYY. Does not touch the native input's
    // value, min/max, required/validation, or any booking/form data.
    function syncDateDisplay(nativeId, displayId) {
        const input = document.getElementById(nativeId);
        const display = document.getElementById(displayId);
        display.value = input.value ? ymdToDmy(input.value) : '';
    }
    function syncAppointmentDateDisplay() { syncDateDisplay('appointmentDate', 'appointmentDateDisplay'); }
    function syncRegDOBDisplay() { syncDateDisplay('regDOB', 'regDOBDisplay'); }

    document.getElementById('appointmentDate').addEventListener('change', syncAppointmentDateDisplay);
    document.getElementById('regDOB').addEventListener('change', syncRegDOBDisplay);
    syncAppointmentDateDisplay();
    syncRegDOBDisplay();

    function fillPatientDropdown(patients, selectUhid) {
        const select = document.getElementById('patientSelect');
        select.innerHTML = '<option value="">Select Patient Name</option>';
        booking.patients = Array.isArray(patients) ? patients : [];
        booking.patients.forEach((p) => {
            if (!p.uhid) return;
            const opt = document.createElement('option');
            opt.value = p.uhid;
            opt.textContent = p.fullName || p.firstName || 'Patient';
            select.appendChild(opt);
        });
        if (selectUhid) {
            select.value = selectUhid;
        } else if (booking.patients.length === 1) {
            select.value = booking.patients[0].uhid;
        }
        onPatientSelected();
    }

    // Draw attention to the patient dropdown and focus it so the user
    // immediately sees/confirms the auto-loaded patient(s).
    function focusPatientDropdown() {
        const select = document.getElementById('patientSelect');
        select.focus();
        select.classList.remove('highlight-pulse');
        void select.offsetWidth;
        select.classList.add('highlight-pulse');
    }

    // Auto-switch to the registration panel (used when a mobile number
    // has no linked patient) instead of waiting for a manual click.
    function showRegisterPanel() {
        document.getElementById('loginBookPanel').style.display = 'none';
        document.getElementById('registerPanel').style.display = 'block';
        document.getElementById('regMobile').value = document.getElementById('loginMobile').value.trim();
        document.getElementById('regFirstName').focus();
    }

    function onPatientSelected() {
        const uhid = document.getElementById('patientSelect').value;
        booking.selectedPatient = booking.patients.find((p) => p.uhid === uhid) || null;
        // An OTP was requested for a specific patient (upstream ties OTP to the
        // patient name sent to generateOTP). If the selection no longer matches
        // that patient, force a fresh OTP so we never book against a stale pairing.
        if (booking.otpSent && (!booking.selectedPatient || booking.selectedPatient.uhid !== booking.otpForUhid)) {
            booking.otpSent = false;
            booking.otpForUhid = null;
            stopOtpTimer();
            document.getElementById('otpWrap').style.display = 'none';
            document.getElementById('otpInput').value = '';
            document.getElementById('otpHint').textContent = '';
            document.getElementById('otpTimer').style.display = 'none';
            document.getElementById('getOtpBtn').disabled = false;
            document.getElementById('getOtpBtn').style.display = 'inline-block';
            document.getElementById('resendOtpBtn').disabled = true;
        }
        updateSubmitEnabled();
    }

    function updateSubmitEnabled() {
        const otp = document.getElementById('otpInput').value.trim();
        document.getElementById('submitBookBtn').disabled = !(
            booking.otpSent &&
            otp.length >= 4 &&
            booking.selectedPatient &&
            booking.selectedPatient.uhid &&
            booking.mobile &&
            booking.fromTime &&
            !saving
        );
    }

    function stopOtpTimer() {
        if (booking.otpTimerId) {
            clearInterval(booking.otpTimerId);
            booking.otpTimerId = null;
        }
        booking.otpEndsAt = 0;
    }

    function startOtpTimer() {
        stopOtpTimer();
        const el = document.getElementById('otpTimer');
        const resendBtn = document.getElementById('resendOtpBtn');
        el.style.display = 'inline-flex';
        el.classList.remove('expired');
        resendBtn.disabled = true;
        booking.otpEndsAt = Date.now() + (OTP_SECONDS * 1000);
        const tick = () => {
            const left = Math.max(0, Math.ceil((booking.otpEndsAt - Date.now()) / 1000));
            el.textContent = left + 's';
            if (left <= 0) {
                el.classList.add('expired');
                resendBtn.disabled = false;
                stopOtpTimer();
            }
        };
        tick();
        booking.otpTimerId = setInterval(tick, 250);
    }

    // Custom dropdown controller: renders the panel BELOW the trigger field
    // (never above it) with its own scroll + search, backed by a real
    // <select> so all existing change-listener logic keeps working.
    function setupCustomSelect(config) {
        const wrap = document.getElementById(config.wrapId);
        const select = document.getElementById(config.selectId);
        const trigger = document.getElementById(config.triggerId);
        const triggerText = document.getElementById(config.triggerTextId);
        const panel = document.getElementById(config.panelId);
        const search = document.getElementById(config.searchId);
        const optionsWrap = document.getElementById(config.optionsId);

        function buildOptions(filter) {
            optionsWrap.innerHTML = '';
            const opts = Array.from(select.options).filter((o) => o.value);
            const f = (filter || '').trim().toLowerCase();
            const filtered = f ? opts.filter((o) => o.textContent.toLowerCase().includes(f)) : opts;
            if (!filtered.length) {
                const div = document.createElement('div');
                div.className = 'custom-select-option no-match';
                div.textContent = 'No match found';
                optionsWrap.appendChild(div);
                return;
            }
            filtered.forEach((o) => {
                const div = document.createElement('div');
                div.className = 'custom-select-option' + (o.value === select.value ? ' active' : '');
                div.textContent = o.textContent;
                div.addEventListener('click', function () {
                    if (select.value === o.value) { closePanel(); return; }
                    select.value = o.value;
                    select.dispatchEvent(new Event('change'));
                    triggerText.textContent = o.textContent;
                    closePanel();
                });
                optionsWrap.appendChild(div);
            });
        }

        function openPanel() {
            if (trigger.disabled) return;
            buildOptions('');
            search.value = '';
            panel.style.display = 'flex';
            trigger.classList.add('open');
            search.focus();
            document.addEventListener('mousedown', onOutsideClick);
        }
        function closePanel() {
            panel.style.display = 'none';
            trigger.classList.remove('open');
            document.removeEventListener('mousedown', onOutsideClick);
        }
        function onOutsideClick(e) {
            if (!wrap.contains(e.target)) closePanel();
        }

        trigger.addEventListener('click', function () {
            if (panel.style.display === 'flex') closePanel();
            else openPanel();
        });
        search.addEventListener('input', function () { buildOptions(this.value); });
        search.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePanel(); });

        wrap.refreshCustomSelect = function () {
            trigger.disabled = select.disabled || !Array.from(select.options).some((o) => o.value);
            const selectedOpt = Array.from(select.options).find((o) => o.value === select.value);
            triggerText.textContent = selectedOpt ? selectedOpt.textContent : (config.placeholder || '-- Select --');
        };
        wrap.refreshCustomSelect();
        return wrap;
    }

    setupCustomSelect({
        wrapId: 'specSelectWrap', selectId: 'specSelect', triggerId: 'specSelectTrigger',
        triggerTextId: 'specSelectTriggerText', panelId: 'specSelectPanel',
        searchId: 'specSelectSearch', optionsId: 'specSelectOptions',
        placeholder: '-- Select Specialisation --',
    });

    async function loadSpecialisations() {
        setLoading(true, 'Loading specialisations...');
        const result = await callApi('getSpecialisation');
        setLoading(false);
        const select = document.getElementById('specSelect');
        select.innerHTML = '<option value="">-- Select Specialisation --</option>';
        const items = (result.success && result.data && Array.isArray(result.data.items)) ? result.data.items : [];
        if (!result.success) {
            document.getElementById('specHint').textContent = result.message || 'Failed to load specialisations';
            showToast(result.message || 'Failed to load specialisations', 'danger');
            document.getElementById('specSelectWrap').refreshCustomSelect();
            return;
        }
        if (!items.length) {
            document.getElementById('specHint').textContent = 'No specialisations available.';
            showToast('No specialisations available', 'warning');
            document.getElementById('specSelectWrap').refreshCustomSelect();
            return;
        }
        document.getElementById('specHint').textContent = '';
        items.filter((s) => s.id && s.name).forEach((s) => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name;
            select.appendChild(opt);
        });
        document.getElementById('specSelectWrap').refreshCustomSelect();
    }

    async function loadSalutations() {
        const result = await callApi('getSalutation');
        const select = document.getElementById('salutationSelect');
        select.innerHTML = '';
        const items = (result.success && result.data && Array.isArray(result.data.items)) ? result.data.items : [];
        if (!items.length) {
            select.innerHTML = '<option value="1">Mr.</option><option value="9">Mrs.</option><option value="3">Ms.</option><option value="2">Dr.</option>';
            return;
        }
        items.forEach((s) => {
            if (!s.id) return;
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name || ('ID ' + s.id);
            select.appendChild(opt);
        });
    }

    document.getElementById('specSelect').addEventListener('change', function () {
        booking.specId = this.value || null;
        booking.specName = this.value ? this.options[this.selectedIndex].textContent.trim() : '';
        clearAfterSpec();
        document.getElementById('step1Next').disabled = !booking.specId;
    });

    document.getElementById('step1Next').addEventListener('click', async function () {
        if (!booking.specId) return;
        document.getElementById('specLabel').textContent = booking.specName;
        setLoading(true, 'Loading doctors...');
        const result = await callApi('getDoctorsBySpecialisation', { specialisationId: booking.specId });
        setLoading(false);
        const select = document.getElementById('doctorSelect');
        select.innerHTML = '<option value="">-- Select Doctor --</option>';
        document.getElementById('doctorProfile').style.display = 'none';
        document.getElementById('step2Next').disabled = true;
        booking.doctorId = null;

        const doctors = (result.success && result.data && Array.isArray(result.data.doctors)) ? result.data.doctors : [];
        if (!result.success) {
            document.getElementById('doctorHint').textContent = result.message || 'Failed to load doctors';
            showToast(result.message || 'Failed to load doctors', 'danger');
            goToStep(2);
            return;
        }
        if (!doctors.length) {
            document.getElementById('doctorHint').textContent = 'No doctor available for this specialisation.';
            showToast('No doctor available for this specialisation', 'warning');
            goToStep(2);
            return;
        }
        document.getElementById('doctorHint').textContent = '';
        doctors.forEach((d) => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = d.name + (d.consultantType ? ' (' + d.consultantType + ')' : '');
            select.appendChild(opt);
        });
        goToStep(2);
    });

    document.getElementById('doctorSelect').addEventListener('change', async function () {
        const id = this.value;
        clearAfterDoctor();
        booking.doctorId = id || null;
        booking.doctorName = id ? this.options[this.selectedIndex].textContent.trim() : '';
        document.getElementById('step2Next').disabled = !id;
        document.getElementById('doctorProfile').style.display = 'none';
        if (!id) return;

        setLoading(true, 'Loading doctor profile...');
        const result = await callApi('getDoctorProfile', { doctorId: id });
        setLoading(false);
        if (result.success && result.data) {
            booking.doctorProfile = result.data;
            booking.doctorName = result.data.name || booking.doctorName;
            document.getElementById('profName').textContent = result.data.name;
            const bits = [
                result.data.specialisation,
                result.data.qualification,
                result.data.designation,
                result.data.consultantType,
                result.data.deptName
            ].filter(Boolean);
            document.getElementById('profMeta').textContent = bits.join(' · ');
            document.getElementById('doctorProfile').style.display = 'block';
        }
    });

    document.getElementById('step2Next').addEventListener('click', async function () {
        if (!booking.doctorId) return;
        const selectedDoctorId = booking.doctorId;
        const selectedDoctorName = booking.doctorName;
        document.getElementById('dateDoctorLabel').textContent = selectedDoctorName;
        clearAfterDoctor();
        booking.doctorId = selectedDoctorId;
        booking.doctorName = selectedDoctorName;

        setLoading(true, 'Loading available dates...');
        const result = await callApi('getAvailableDays', { doctorId: booking.doctorId });
        setLoading(false);

        if (!result.success) {
            document.getElementById('dateHint').style.color = '#b45309';
            document.getElementById('dateHint').textContent = result.message || 'Failed to load available dates.';
            showToast(result.message || 'Failed to load available dates', 'danger');
            goToStep(3);
            return;
        }

        const days = (result.data && Array.isArray(result.data.days)) ? result.data.days : [];
        days.forEach((d) => {
            if (d.date) booking.availableDays[d.date] = !!d.available;
        });
        const availableCount = Object.values(booking.availableDays).filter(Boolean).length;
        if (!availableCount) {
            document.getElementById('dateHint').style.color = '#b45309';
            document.getElementById('dateHint').textContent = 'No date available for this doctor in the selected range.';
            document.getElementById('appointmentDate').disabled = true;
            showToast('No date available', 'warning');
        } else {
            document.getElementById('appointmentDate').disabled = false;
            document.getElementById('dateHint').style.color = '';
            document.getElementById('dateHint').textContent = availableCount + ' available day(s). Choose an available date.';
        }
        goToStep(3);
    });

    document.getElementById('appointmentDate').addEventListener('change', function () {
        const ymd = this.value;
        clearAfterDate();
        booking.dateYmd = ymd;
        booking.dateDmy = ymd ? ymdToDmy(ymd) : '';
        document.getElementById('step3Next').disabled = true;

        if (!ymd) {
            document.getElementById('dateHint').textContent = 'Select an available appointment date.';
            return;
        }

        const availableCount = Object.values(booking.availableDays).filter(Boolean).length;
        if (!availableCount || !booking.availableDays[ymd]) {
            document.getElementById('dateHint').style.color = '#b45309';
            document.getElementById('dateHint').textContent = 'This date is not available. Please choose another date.';
            showToast('Selected date is not available', 'warning');
            this.value = '';
            booking.dateYmd = '';
            booking.dateDmy = '';
            return;
        }

        document.getElementById('dateHint').style.color = '#0f766e';
        document.getElementById('dateHint').textContent = 'Date selected. Click Next to load available time slots.';
        document.getElementById('step3Next').disabled = false;
    });

    document.getElementById('step3Next').addEventListener('click', async function () {
        if (!booking.doctorId || !booking.dateDmy) return;

        const grid = document.getElementById('timeSlotGrid');
        grid.innerHTML = '';
        document.getElementById('step4Next').disabled = true;
        booking.fromTime = '';
        booking.toTime = '';
        booking.loadedSlots = [];
        document.getElementById('slotDoctorLabel').textContent = booking.doctorName;
        document.getElementById('slotDateLabel').textContent = booking.dateDmy;
        document.getElementById('slotHint').textContent = '';

        setLoading(true, 'Loading slots...');
        const result = await callApi('getAppointments', {
            docId: booking.doctorId,
            date: booking.dateDmy,
        });
        setLoading(false);
        goToStep(4);

        if (!result.success) {
            document.getElementById('slotHint').textContent = result.message || 'Failed to load slots.';
            showToast(result.message || 'Failed to load slots', 'danger');
            return;
        }

        const slots = ((result.data && Array.isArray(result.data.slots)) ? result.data.slots : [])
            .filter((s) => s.available);
        booking.loadedSlots = slots;

        if (!slots.length) {
            grid.innerHTML = '<div class="empty-state">No slot available on this date. Please choose another date.</div>';
            document.getElementById('slotHint').textContent = 'No available slots.';
            showToast('No slot available', 'warning');
            return;
        }

        slots.forEach((slot) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'slot-btn';
            btn.textContent = slot.from + ' - ' + slot.to;
            btn.addEventListener('click', function () {
                grid.querySelectorAll('.slot-btn').forEach((b) => b.classList.remove('selected'));
                this.classList.add('selected');
                booking.fromTime = slot.from;
                booking.toTime = slot.to;
                document.getElementById('step4Next').disabled = false;
            });
            grid.appendChild(btn);
        });
        document.getElementById('slotHint').textContent = slots.length + ' available slot(s).';
    });

    document.getElementById('step4Next').addEventListener('click', function () {
        if (!booking.fromTime || !booking.toTime) {
            showToast('Select an available time slot first', 'danger');
            return;
        }
        clearLoginOtpState(true);
        document.getElementById('bookingAtTitle').textContent = 'Booking at ' + booking.dateDmy;
        document.getElementById('loginSlotDisplay').value = booking.fromTime + '-' + booking.toTime;
        goToStep(5);
    });

    async function lookupMobilePatients(mobile) {
        if (!/^[6-9]\d{9}$/.test(mobile)) {
            fillPatientDropdown([]);
            document.getElementById('patientNameWrap').style.display = 'none';
            document.getElementById('patientLookupHint').textContent = 'Enter a valid 10-digit mobile number.';
            return;
        }
        booking.mobile = mobile;
        // Remember who was selected before this refresh so we can detect a
        // patient that has been deleted/changed on the backend since then.
        const previousUhid = booking.selectedPatient ? booking.selectedPatient.uhid : null;
        const uhids = localUhidsForMobile(mobile);
        setLoading(true, 'Checking patient...');
        const result = await callApi('lookupPatientByMobile', {
            mobile: mobile,
            uhids: uhids.join(','),
        });
        setLoading(false);

        if (!result.success || !result.data || !Array.isArray(result.data.patients) || !result.data.patients.length) {
            // No registered patient found -> keep dropdown hidden. Backend is the
            // source of truth, so drop any locally cached UHIDs for this mobile too.
            reconcileLocalPatients(mobile, []);
            fillPatientDropdown([]);
            document.getElementById('patientNameWrap').style.display = 'none';
            if (previousUhid) {
                showToast('Your previously selected patient is no longer available. Please select or register again.', 'warning');
            } else {
                showToast(result.message || 'New user. Redirecting to registration...', 'warning');
            }
            showRegisterPanel();
            return;
        }

        // Backend response is authoritative: replace (not merge) the local cache
        // so patients removed/deleted upstream also disappear from the cache.
        reconcileLocalPatients(mobile, result.data.patients);
        document.getElementById('patientNameWrap').style.display = 'block';
        fillPatientDropdown(result.data.patients);
        document.getElementById('patientLookupHint').textContent = result.data.patients.length + ' patient(s) linked to this mobile.';
        if (previousUhid && !result.data.patients.some((p) => p.uhid === previousUhid)) {
            showToast('Your previously selected patient is no longer available. Please select again.', 'warning');
        }
        focusPatientDropdown();
    }

    document.getElementById('loginMobile').addEventListener('input', function () {
        this.value = this.value.replace(/\D+/g, '').slice(0, 10);
        booking.otpSent = false;
        booking.otpForUhid = null;
        document.getElementById('otpWrap').style.display = 'none';
        document.getElementById('otpInput').value = '';
        stopOtpTimer();
        document.getElementById('otpTimer').style.display = 'none';
        document.getElementById('getOtpBtn').disabled = false;
        document.getElementById('getOtpBtn').style.display = 'inline-block';
        document.getElementById('resendOtpBtn').disabled = true;

        // Mobile number changed: drop any patient list/UHID tied to the previous
        // number immediately, so nothing stale can be submitted with the new one.
        fillPatientDropdown([]);
        document.getElementById('patientNameWrap').style.display = 'none';
        updateSubmitEnabled();

        const mobile = this.value.trim();
        if (lookupTimer) clearTimeout(lookupTimer);
        if (mobile.length < 10) {
            document.getElementById('patientLookupHint').textContent = 'Enter mobile number to load linked patients.';
            return;
        }
        lookupTimer = setTimeout(() => lookupMobilePatients(mobile), 350);
    });

    document.getElementById('patientSelect').addEventListener('change', onPatientSelected);

    async function requestOtp() {
        if (sendingOtp) return;
        if (!booking.fromTime) {
            showToast('Select an appointment slot first', 'danger');
            return;
        }
        const mobile = document.getElementById('loginMobile').value.trim();
        if (!/^[6-9]\d{9}$/.test(mobile)) {
            showToast('Enter a valid 10-digit mobile number', 'danger');
            return;
        }
        if (!booking.selectedPatient || !booking.selectedPatient.uhid) {
            showToast('Select a patient name first', 'danger');
            return;
        }
        booking.mobile = mobile;
        const patientName = booking.selectedPatient.fullName || booking.selectedPatient.firstName || '';
        if (!patientName) {
            showToast('Patient name is required for OTP', 'danger');
            return;
        }

        sendingOtp = true;
        document.getElementById('getOtpBtn').disabled = true;
        document.getElementById('resendOtpBtn').disabled = true;
        setLoading(true, 'Sending OTP...');
        const result = await callApi('generateOTP', {
            phone: mobile,
            date: booking.dateDmy,
            patientName: patientName,
        });
        setLoading(false);
        sendingOtp = false;

        if (!result.success) {
            booking.otpSent = false;
            showToast(result.message || 'OTP generation failure', 'danger');
            document.getElementById('getOtpBtn').disabled = false;
            const timerHidden = document.getElementById('otpTimer').style.display === 'none';
            const timerExpired = document.getElementById('otpTimer').classList.contains('expired');
            document.getElementById('resendOtpBtn').disabled = !(timerHidden || timerExpired);
            updateSubmitEnabled();
            return;
        }

        booking.otpSent = true;
        booking.otpForUhid = booking.selectedPatient.uhid;
        document.getElementById('getOtpBtn').style.display = 'none';
        document.getElementById('otpWrap').style.display = 'block';
        document.getElementById('otpInput').value = '';
        document.getElementById('otpInput').focus();
        document.getElementById('otpHint').textContent = 'OTP sent to ' + maskMobile(mobile);
        startOtpTimer();
        updateSubmitEnabled();
        showToast('OTP sent to your mobile', 'success');
    }

    document.getElementById('getOtpBtn').addEventListener('click', requestOtp);
    document.getElementById('resendOtpBtn').addEventListener('click', requestOtp);

    document.getElementById('otpInput').addEventListener('input', function () {
        this.value = this.value.replace(/\D+/g, '').slice(0, 6);
        updateSubmitEnabled();
    });

    document.getElementById('showRegisterBtn').addEventListener('click', function () {
        showRegisterPanel();
    });

    document.getElementById('refreshPatientsBtn').addEventListener('click', function () {
        const mobile = document.getElementById('loginMobile').value.trim();
        if (!/^[6-9]\d{9}$/.test(mobile)) {
            showToast('Enter a valid 10-digit mobile number first', 'warning');
            return;
        }
        lookupMobilePatients(mobile);
    });

    document.getElementById('cancelRegisterBtn').addEventListener('click', function () {
        document.getElementById('registerForm').reset();
        syncRegDOBDisplay();
        document.getElementById('registerPanel').style.display = 'none';
        document.getElementById('loginBookPanel').style.display = 'block';
    });

    document.getElementById('registerForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        if (registering) return;

        const form = document.getElementById('registerForm');
        if (!form.reportValidity()) return;
        const data = Object.fromEntries(new FormData(form).entries());
        if (!/^[6-9]\d{9}$/.test(data.MobileNo || '')) {
            showToast('Enter a valid 10-digit mobile number', 'danger');
            return;
        }
        if (booking.doctorId) data.Consultantid = booking.doctorId;

        registering = true;
        const regBtn = document.getElementById('registerBtn');
        regBtn.disabled = true;
        setLoading(true, 'Registering patient...');
        let result;
        try {
            result = await callApi('patientRegistration', {}, 'POST', data);
        } finally {
            setLoading(false);
            registering = false;
            regBtn.disabled = false;
        }

        if (!result.success || !result.data || !result.data.uhid) {
            showToast(result.message || 'Registration failed. Hospital did not return a UHID.', 'danger');
            return;
        }

        const patient = result.data;
        booking.mobile = patient.mobile || data.MobileNo;
        saveLocalPatient(booking.mobile, patient);
        document.getElementById('loginMobile').value = booking.mobile;

        // Reset the registration form now so it's blank next time (e.g. registering
        // a second patient under the same mobile), without touching the selected
        // doctor/date/slot which live outside this form.
        form.reset();
        syncRegDOBDisplay();

        document.getElementById('registerPanel').style.display = 'none';
        document.getElementById('loginBookPanel').style.display = 'block';
        // Same mobile can have multiple patients: re-fetch the full list from the
        // backend and select the one just registered, rather than assuming it's alone.
        await lookupMobilePatients(booking.mobile);
        document.getElementById('patientNameWrap').style.display = 'block';
        fillPatientDropdown(booking.patients.length ? booking.patients : [patient], patient.uhid);
        showToast('Registration successful. Continue with OTP.', 'success');
    });

    document.getElementById('submitBookBtn').addEventListener('click', async function () {
        if (saving) return;
        const otp = document.getElementById('otpInput').value.trim();
        const patient = booking.selectedPatient;
        if (!patient || !patient.uhid) {
            showToast('Select a patient before booking', 'danger');
            return;
        }
        if (!booking.otpSent || otp.length < 4) {
            showToast('Enter a valid OTP', 'danger');
            return;
        }
        if (!booking.mobile || booking.mobile !== document.getElementById('loginMobile').value.trim()) {
            showToast('Use the same mobile number that received the OTP', 'danger');
            return;
        }

        saving = true;
        updateSubmitEnabled();
        const payload = {
            hospitalid: HOSPITAL_ID,
            Doc_id: booking.doctorId,
            title_id: patient.titleId || '1',
            first_name: patient.firstName || 'Patient',
            middle_name: patient.middleName || '',
            last_name: patient.lastName || '',
            gender: patient.gender || 'M',
            dob: patient.dob || '01-01-2000',
            age: patient.age || '',
            appointment_date: booking.dateDmy,
            from_time: booking.fromTime,
            to_time: booking.toTime,
            description: '',
            phoneno: booking.mobile,
            OTP: otp,
            Uhid: patient.uhid,
        };
        setLoading(true, 'Booking appointment...');
        const result = await callApi('saveAppointment', {}, 'POST', payload);
        setLoading(false);
        saving = false;
        updateSubmitEnabled();

        if (!result.success) {
            showToast(result.message || 'Appointment save failure', 'danger');
            return;
        }

        const patientName = patient.fullName || patient.firstName || 'Patient';
        document.getElementById('wizardRoot').style.display = 'none';
        document.getElementById('successRoot').style.display = 'block';
        document.getElementById('successMessage').textContent =
            'Doctor Appointment Successfully Booked for ' + patientName;
        document.getElementById('successSpec').textContent = booking.specName;
        document.getElementById('successDoctor').textContent = booking.doctorName;
        document.getElementById('successPatient').textContent = patientName;
        document.getElementById('successMobile').textContent = booking.mobile;
        document.getElementById('successDate').textContent = booking.dateDmy;
        document.getElementById('successTime').textContent = booking.fromTime + ' to ' + booking.toTime;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    document.getElementById('bookAgainLink').addEventListener('click', function (e) {
        e.preventDefault();
        location.reload();
    });
    document.getElementById('printBtn').addEventListener('click', function () {
        window.print();
    });

    loadSpecialisations();
    loadSalutations();
    goToStep(1);
})();
</script>
</body>
</html>