<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <meta name="theme-color" content="#000000">
    <title>Private Booking Request | Members Only</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #000000;
            --surface: #0c0c0d;
            --surface-2: #161616;
            --border: #2a2620;
            --border-focus: #d4af37;
            --text: #f5f1e8;
            --text-muted: #9a9488;
            --gold: #d4af37;
            --gold-2: #f2d57e;
            --gold-deep: #a8851f;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(1100px 600px at 50% -10%, rgba(212, 175, 55, 0.14), transparent 60%),
                radial-gradient(900px 500px at 100% 100%, rgba(212, 175, 55, 0.06), transparent 55%),
                #000000;
            color: var(--text);
            min-height: 100vh;
            padding: 24px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            width: 100%;
            max-width: 1100px;
        }

        /* ===== HERO TWO-COLUMN PANEL ===== */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
            margin-bottom: 28px;
        }

        .hero-left {
            background: linear-gradient(180deg, #0e0e0e, #050505);
            padding: 44px 40px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .brand img {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #000;
        }

        .brand span {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--gold);
            text-transform: uppercase;
        }

        .hero-left h1 {
            font-size: 2.4rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.5px;
            margin-bottom: 14px;
            background: linear-gradient(90deg, #ffffff, var(--gold-2));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-left p {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 26px;
        }

        .hero-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .hero-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            color: var(--text);
        }

        .hero-list .ic {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(212, 175, 55, 0.12);
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .hero-list .ic svg { width: 16px; height: 16px; stroke: var(--gold); }

        /* premium right panel */
        .hero-right {
            position: relative;
            padding: 44px 40px;
            background:
                linear-gradient(180deg, rgba(0,0,0,0.55), rgba(0,0,0,0.82)),
                url('/images/hero.png');
            background-size: cover;
            background-position: center;
        }

        .hero-right h2 {
            font-size: 1.9rem;
            font-weight: 800;
            margin-bottom: 6px;
            color: #fff;
        }

        .hero-right h2 .tag {
            display: inline-block;
            background: var(--gold);
            color: #000;
            font-size: 0.8rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 6px;
            vertical-align: middle;
            margin-left: 4px;
            letter-spacing: 1px;
        }

        .hero-right .sub {
            color: #e7dcc0;
            font-size: 0.95rem;
            margin-bottom: 24px;
        }

        .perk-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .perk {
            border: 1px solid rgba(212, 175, 55, 0.35);
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(4px);
            border-radius: 14px;
            padding: 18px 14px;
            text-align: center;
            transition: all 0.25s ease;
        }

        .perk:hover {
            border-color: var(--gold);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.18);
        }

        .perk .pic {
            width: 46px;
            height: 46px;
            margin: 0 auto 10px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(212, 175, 55, 0.5);
            background: rgba(212, 175, 55, 0.1);
        }

        .perk .pic svg { width: 22px; height: 22px; stroke: var(--gold); }
        .perk span { font-size: 0.85rem; font-weight: 700; color: #fff; }

        /* ===== FORM WRAPPER ===== */
        .form-wrapper {
            background: linear-gradient(180deg, rgba(18,18,18,0.95), rgba(10,10,10,0.95));
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
        }

        .form-header {
            text-align: center;
            margin-bottom: 34px;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 8px;
            background: linear-gradient(90deg, #ffffff, var(--gold-2));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-header p { color: var(--text-muted); font-size: 0.95rem; }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 999px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--gold-deep), var(--gold-2));
            width: 0%;
            border-radius: 999px;
            transition: width 0.4s ease;
            box-shadow: 0 0 16px rgba(212, 175, 55, 0.55);
        }

        .form-section {
            margin-bottom: 26px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title svg { width: 20px; height: 20px; stroke: var(--gold); flex-shrink: 0; }

        .section-title::before {
            content: '';
            width: 4px;
            height: 22px;
            background: linear-gradient(180deg, var(--gold-2), var(--gold-deep));
            border-radius: 2px;
            box-shadow: 0 0 12px rgba(212, 175, 55, 0.5);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .form-grid:last-child { margin-bottom: 0; }
        .form-grid.full { grid-template-columns: 1fr; }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 18px;
        }

        .form-group:last-child { margin-bottom: 0; }
        .form-grid .form-group { margin-bottom: 0; }

        label {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
            font-size: 0.92rem;
        }

        .required::after { content: ' *'; color: var(--gold); }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        input[type="time"],
        select,
        textarea {
            padding: 13px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.25s ease;
            background: var(--surface-2);
            color: var(--text);
        }

        input::placeholder, textarea::placeholder { color: #5c574c; }
        select option { background: #161616; color: var(--text); }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--border-focus);
            background: #1c1a14;
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.15);
        }

        textarea { resize: vertical; min-height: 80px; }

        .checkbox-group, .radio-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .checkbox-item, .radio-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
            transition: border-color 0.2s ease;
        }

        .checkbox-item:hover, .radio-item:hover { border-color: var(--gold-deep); }

        input[type="checkbox"], input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--gold);
            flex-shrink: 0;
        }

        .checkbox-item label, .radio-item label {
            margin-bottom: 0;
            font-weight: 500;
            cursor: pointer;
            color: var(--text);
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--gold-deep), var(--gold-2));
            color: #1a1407;
            border: none;
            border-radius: 14px;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 40px rgba(212, 175, 55, 0.45);
        }

        .submit-btn:active { transform: translateY(0); }
        .submit-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        .error-message {
            color: #e0a92e;
            font-size: 0.85rem;
            margin-top: 6px;
            display: none;
        }

        .error-message.show { display: block; }
        input.error, select.error, textarea.error { border-color: #e0a92e; }

        /* ===== CONTACT SECTION ===== */
        .contact-wrapper {
            margin-top: 28px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .contact-card {
            background: linear-gradient(180deg, rgba(18,18,18,0.95), rgba(10,10,10,0.95));
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 34px;
        }

        .contact-card h3 {
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--gold);
        }

        .contact-card .lead {
            color: var(--text-muted);
            font-size: 0.92rem;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .contact-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--surface-2);
            text-decoration: none;
            color: var(--text);
            margin-bottom: 14px;
            transition: all 0.25s ease;
        }

        .contact-link:hover {
            border-color: var(--gold);
            transform: translateX(4px);
            box-shadow: 0 8px 24px rgba(212, 175, 55, 0.12);
        }

        .contact-link .ic {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(212, 175, 55, 0.12);
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .contact-link .ic svg { width: 20px; height: 20px; stroke: var(--gold); }
        .contact-link .meta small { display: block; color: var(--text-muted); font-size: 0.78rem; margin-bottom: 2px; }
        .contact-link .meta b { font-size: 1rem; font-weight: 700; }

        /* ===== MODAL ===== */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(6px);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .modal.show { display: flex; justify-content: center; align-items: center; }

        .modal-content {
            background: linear-gradient(180deg, #161616, #0b0b0b);
            border: 1px solid var(--gold-deep);
            padding: 50px 40px;
            border-radius: 24px;
            text-align: center;
            max-width: 460px;
            margin: 20px;
            animation: slideUp 0.4s ease;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.7);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .success-icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(212, 175, 55, 0.12);
            border: 2px solid var(--gold);
            animation: pop 0.5s ease;
        }

        .success-icon svg { width: 38px; height: 38px; stroke: var(--gold); }

        @keyframes pop {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .modal-content h2 { color: var(--text); font-size: 1.7rem; margin-bottom: 14px; }
        .modal-content p { color: var(--text-muted); font-size: 1rem; margin-bottom: 24px; line-height: 1.6; }
        .redirect-message { color: var(--gold); font-weight: 700; font-size: 0.9rem; }

        /* ===== LIVE CHAT WIDGET ===== */
        .chat-toggle {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 900;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            background: linear-gradient(135deg, var(--gold-deep), var(--gold-2));
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.25s ease;
        }

        .chat-toggle:hover { transform: scale(1.08); }
        .chat-toggle svg { width: 28px; height: 28px; stroke: #1a1407; }

        .chat-toggle .badge {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #2ecc71;
            border: 2px solid #000;
        }

        .chat-panel {
            position: fixed;
            bottom: 98px;
            right: 24px;
            z-index: 901;
            width: 350px;
            max-width: calc(100vw - 48px);
            background: #0c0c0c;
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.7);
            display: none;
            flex-direction: column;
            animation: slideUp 0.3s ease;
        }

        .chat-panel.show { display: flex; }

        .chat-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 18px;
            background: linear-gradient(135deg, #161616, #0a0a0a);
            border-bottom: 1px solid var(--border);
        }

        .chat-head img { width: 40px; height: 40px; border-radius: 50%; border: 1px solid var(--gold-deep); }
        .chat-head .info b { display: block; font-size: 0.95rem; color: var(--gold); }
        .chat-head .info small { font-size: 0.78rem; color: #2ecc71; display: flex; align-items: center; gap: 5px; }
        .chat-head .info small::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: #2ecc71; }
        .chat-head .close-chat { margin-left: auto; background: none; border: none; color: var(--text-muted); font-size: 1.3rem; cursor: pointer; }

        .chat-body {
            padding: 18px;
            height: 280px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: #080808;
        }

        .msg {
            max-width: 80%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 0.9rem;
            line-height: 1.45;
        }

        .msg.bot {
            align-self: flex-start;
            background: var(--surface-2);
            border: 1px solid var(--border);
            color: var(--text);
            border-bottom-left-radius: 4px;
        }

        .msg.user {
            align-self: flex-end;
            background: linear-gradient(135deg, var(--gold-deep), var(--gold-2));
            color: #1a1407;
            font-weight: 600;
            border-bottom-right-radius: 4px;
        }

        .chat-input {
            display: flex;
            gap: 8px;
            padding: 14px;
            border-top: 1px solid var(--border);
            background: #0c0c0c;
        }

        .chat-input input {
            flex: 1;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--surface-2);
            color: var(--text);
            font-size: 0.92rem;
        }

        .chat-input input:focus { outline: none; border-color: var(--gold); }

        .chat-input button {
            width: 44px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--gold-deep), var(--gold-2));
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-input button svg { width: 18px; height: 18px; stroke: #1a1407; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 860px) {
            .hero { grid-template-columns: 1fr; }
            .contact-wrapper { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            body { padding: 14px; }
            .hero-left, .hero-right { padding: 30px 24px; }
            .hero-left h1 { font-size: 1.9rem; }
            .form-wrapper, .contact-card { padding: 24px; }
            .form-grid { grid-template-columns: 1fr; }
            .perk-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- ===== HERO TWO-COLUMN PANEL ===== -->
        <section class="hero">
            <div class="hero-left">
                <div class="brand">
                    <img src="images/logo.png" alt="Brand logo">
                    <span>Elite Encounters</span>
                </div>
                <h1>Private Booking Request</h1>
                <p>Discreet, verified and members-only. Complete your confidential request below and our team will reach out personally to confirm your appointment.</p>
                <ul class="hero-list">
                    <li>
                        <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
                        100% private &amp; confidential
                    </li>
                    <li>
                        <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
                        Verified &amp; vetted members
                    </li>
                    <li>
                        <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
                        24/7 concierge support
                    </li>
                </ul>
            </div>

            <div class="hero-right">
                <h2>VIP Membership <span class="tag">GOLD</span></h2>
                <p class="sub">Unlock the privileged experience.</p>
                <div class="perk-grid">
                    <div class="perk">
                        <div class="pic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 7h7l-5.5 4 2 7L12 16l-6.5 4 2-7L2 9h7z"/></svg></div>
                        <span>Priority Access</span>
                    </div>
                    <div class="perk">
                        <div class="pic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                        <span>Total Discretion</span>
                    </div>
                    <div class="perk">
                        <div class="pic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                        <span>Exclusive Circle</span>
                    </div>
                    <div class="perk">
                        <div class="pic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.5 12.5L18 22l-6-3-6 3 2.5-9.5"/></svg></div>
                        <span>Premium Status</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== BOOKING FORM ===== -->
        <div class="form-wrapper">
            <div class="form-header">
                <h2>Complete Your Booking</h2>
                <p>All information is kept strictly confidential</p>
            </div>

            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>

            <form id="bookingForm">
                <!-- PERSONAL DETAILS -->
                <div class="form-section">
                    <div class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Personal Details</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="required">Name</label>
                            <input type="text" name="name" placeholder="Your full name" required>
                            <span class="error-message">Name is required</span>
                        </div>
                        <div class="form-group">
                            <label class="required">Age</label>
                            <input type="number" name="age" placeholder="Your age" min="18" max="100" required>
                            <span class="error-message">Must be 18 or older</span>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="required">Phone/WhatsApp</label>
                            <input type="tel" name="phone" placeholder="Your contact number" required>
                            <span class="error-message">Valid phone number required</span>
                        </div>
                        <div class="form-group">
                            <label>Occupation</label>
                            <input type="text" name="occupation" placeholder="Your occupation (optional)">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="required">How did you hear about us?</label>
                        <select name="referral" required>
                            <option value="">-- Select one --</option>
                            <option value="friend">Friend/Referral</option>
                            <option value="social">Social Media</option>
                            <option value="search">Search Engine</option>
                            <option value="other">Other</option>
                        </select>
                        <span class="error-message">Please select a referral source</span>
                    </div>
                </div>

                <!-- VERIFICATION & SAFETY -->
                <div class="form-section">
                    <div class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Verification &amp; Safety</div>
                    <div class="form-group">
                        <label class="required">Have you completed ID verification?</label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" name="idVerified" value="yes" id="idYes" required>
                                <label for="idYes">Yes</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="idVerified" value="no" id="idNo">
                                <label for="idNo">No</label>
                            </div>
                        </div>
                        <span class="error-message">Please indicate ID verification status</span>
                    </div>
                    <div class="form-group">
                        <label>Any history of unsafe behavior?</label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" name="unsafeBehavior" value="no" id="unsafeNo" checked>
                                <label for="unsafeNo">No</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="unsafeBehavior" value="yes" id="unsafeYes">
                                <label for="unsafeYes">Yes</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Emergency Contact Name</label>
                        <input type="text" name="emergencyContact" placeholder="Leave blank if not applicable">
                    </div>
                </div>

                <!-- HEALTH & STANDARDS -->
                <div class="form-section">
                    <div class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg> Health &amp; Standards</div>
                    <div class="form-group">
                        <label class="required">Do you maintain good hygiene standards?</label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" name="hygiene" value="yes" id="hygieneYes" required>
                                <label for="hygieneYes">Yes</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="hygiene" value="no" id="hygieneNo">
                                <label for="hygieneNo">No</label>
                            </div>
                        </div>
                        <span class="error-message">This is required</span>
                    </div>
                    <div class="form-group">
                        <label>Any health concerns we should know about?</label>
                        <textarea name="healthConcerns" placeholder="Describe any relevant health information..."></textarea>
                    </div>
                    <div class="form-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="safetyAgreement" id="safetyAgreement" required>
                            <label for="safetyAgreement" class="required">I agree to safety standards and protocols</label>
                        </div>
                        <span class="error-message">You must agree to safety protocols</span>
                    </div>
                </div>

                <!-- EXPECTATIONS -->
                <div class="form-section">
                    <div class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg> Expectations &amp; Boundaries</div>
                    <div class="form-group">
                        <label>Brief Description</label>
                        <textarea name="description" placeholder="What are you looking for? (Optional)"></textarea>
                    </div>
                    <div class="form-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="boundaryRespect" id="boundaryRespect" checked>
                            <label for="boundaryRespect">I respect personal boundaries</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="consentUnderstanding" id="consentUnderstanding" checked>
                            <label for="consentUnderstanding">I understand the importance of consent</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Additional Notes</label>
                        <textarea name="additionalNotes" placeholder="Any other information..."></textarea>
                    </div>
                </div>

                <!-- SUBSTANCES POLICY -->
                <div class="form-section">
                    <div class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 22h8"/><path d="M7 10h10"/><path d="M12 15v7"/><path d="M5 2h14l-1.5 9a5.5 5.5 0 0 1-11 0z"/></svg> Substances Policy</div>
                    <div class="form-group">
                        <label class="required">Are you currently under the influence?</label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" name="underInfluence" value="no" id="influenceNo" required>
                                <label for="influenceNo">No</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" name="underInfluence" value="yes" id="influenceYes">
                                <label for="influenceYes">Yes</label>
                            </div>
                        </div>
                        <span class="error-message">Required</span>
                    </div>
                    <div class="form-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="noIllegalSubstances" id="noIllegalSubstances" required>
                            <label for="noIllegalSubstances" class="required">I agree to no illegal substances policy</label>
                        </div>
                        <span class="error-message">You must agree to this policy</span>
                    </div>
                </div>

                <!-- BOOKING DETAILS -->
                <div class="form-section">
                    <div class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> Booking Details</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="required">Duration</label>
                            <select name="duration" required>
                                <option value="">-- Select duration --</option>
                                <option value="1 Hour">1 Hour</option>
                                <option value="2 Hours">2 Hours</option>
                                <option value="3 Hours">3 Hours</option>
                                <option value="4 Hours">4 Hours</option>
                                <option value="Overnight">Overnight</option>
                                <option value="Custom">Custom</option>
                            </select>
                            <span class="error-message">Please select duration</span>
                        </div>
                        <div class="form-group">
                            <label class="required">Payment Method</label>
                            <select name="paymentMethod" required>
                                <option value="">-- Select method --</option>
                                <option value="bank-transfer">Bank Transfer</option>
                                <option value="cashapp">Cashapp</option>
                                <option value="paypal">Paypal</option>
                                <option value="chime">Chime</option>
                                <option value="venmo">Venmo</option>
                                <option value="gift-card">Gift Card</option>
                                <option value="crypto">Cryptocurrency</option>
                            </select>
                            <span class="error-message">Please select payment method</span>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="required">Amount</label>
                            <input type="number" name="amount" placeholder="0.00" min="0" step="0.01" required>
                            <span class="error-message">Valid amount required</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="uptrontPayment" id="uptrontPayment" required>
                            <label for="uptrontPayment" class="required">I agree to upfront payment</label>
                        </div>
                        <span class="error-message">You must agree to this term</span>
                    </div>
                </div>

                <!-- LOCATION -->
                <div class="form-section">
                    <div class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> Location &amp; Preferences</div>
                    <div class="form-group">
                        <label class="required">Preferred Location</label>
                        <select name="location" required>
                            <option value="">-- Select preference --</option>
                            <option value="To Be Discussed">To Be Discussed</option>
                            <option value="Your Place">Your Place</option>
                            <option value="My Place">My Place</option>
                            <option value="Hotel/Public">Hotel/Public Venue</option>
                        </select>
                        <span class="error-message">Please select location preference</span>
                    </div>
                    <div class="form-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="publicMeetingFirst" id="publicMeetingFirst" checked>
                            <label for="publicMeetingFirst">Prefer public meeting first</label>
                        </div>
                    </div>
                </div>

                <!-- CONFIRMATION -->
                <div class="form-section">
                    <div class="section-title"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg> Confirmation</div>
                    <div class="form-group">
                        <label class="required">Digital Signature (Your Name)</label>
                        <input type="text" name="signature" placeholder="Type your name to sign" required>
                        <span class="error-message">Signature required</span>
                    </div>
                    <div class="form-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="termsAgreed" id="termsAgreed" required>
                            <label for="termsAgreed" class="required">I agree to all terms and conditions</label>
                        </div>
                        <span class="error-message">You must agree to terms</span>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Complete Booking Request</button>
            </form>
        </div>

        <!-- ===== CONTACT SECTION ===== -->
        <section class="contact-wrapper">
            <div class="contact-card">
                <h3>Get In Touch</h3>
                <p class="lead">Have a question before booking? Reach out discreetly through any of the channels below. We respond around the clock.</p>

                <a class="contact-link" href="tel:6088951299">
                    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
                    <span class="meta"><small>Call us</small><b>+1 608 895 1299</b></span>
                </a>

                <a class="contact-link" href="https://wa.me/6088951299" target="_blank" rel="noopener">
                    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.5 7.5L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5z"/></svg></span>
                    <span class="meta"><small>WhatsApp</small><b>+1 608 895 1299</b></span>
                </a>

                <a class="contact-link" href="mailto:sophias104james@gmail.com">
                    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
                    <span class="meta"><small>Email</small><b>sophias104james@gmail.com</b></span>
                </a>
            </div>

            <div class="contact-card">
                <h3>Send a Message</h3>
                <p class="lead">Prefer to write? Drop us a note and we&apos;ll get back to you privately.</p>
                <form id="contactForm">
                    <div class="form-group">
                        <label class="required">Your Name</label>
                        <input type="text" name="cname" placeholder="Your name" required>
                        <span class="error-message">Name is required</span>
                    </div>
                    <div class="form-group">
                        <label class="required">Email or Phone</label>
                        <input type="text" name="ccontact" placeholder="How can we reach you?" required>
                        <span class="error-message">Contact info is required</span>
                    </div>
                    <div class="form-group">
                        <label class="required">Message</label>
                        <textarea name="cmessage" placeholder="Type your message..." required></textarea>
                        <span class="error-message">Message is required</span>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </section>
    </div>

    <!-- ===== SUCCESS MODAL ===== -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <div class="success-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
            <h2>Request Confirmed &amp; Received</h2>
            <p>Thank you for your discretion. Your private booking request has been securely received and forwarded to our concierge team. A dedicated coordinator will reach out shortly through your preferred contact method to verify details and arrange your experience. Your privacy is our highest priority.</p>
            <div class="redirect-message">
                Redirecting you in <span id="countdown">3</span> seconds...
            </div>
        </div>
    </div>

    <!-- ===== LIVE CHAT WIDGET ===== -->
    <button class="chat-toggle" id="chatToggle" aria-label="Open live chat">
        <span class="badge"></span>
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    </button>

    <div class="chat-panel" id="chatPanel">
        <div class="chat-head">
            <img src="/images/logo.png" alt="Support avatar">
            <div class="info">
                <b>Live Concierge</b>
                <small>Online now</small>
            </div>
            <button class="close-chat" id="closeChat" aria-label="Close chat">&times;</button>
        </div>
        <div class="chat-body" id="chatBody">
            <div class="msg bot">Hi there! Welcome to Elite Encounters. How can we help you today?</div>
        </div>
        <div class="chat-input">
            <input type="text" id="chatInput" placeholder="Type a message...">
            <button id="chatSend" aria-label="Send message">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>
    </div>

    <?php include __DIR__ . '/concierge.php'; ?>
    <script>
        const form = document.getElementById('bookingForm');
        const successModal = document.getElementById('successModal');
        const progressFill = document.querySelector('.progress-fill');
        const countdownEl = document.getElementById('countdown');

        // Update progress bar as user fills form
        function updateProgress() {
            const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            let filled = 0;
            inputs.forEach(input => {
                if (input.type === 'radio') {
                    const group = form.querySelectorAll(`input[name="${input.name}"]`);
                    if (Array.from(group).some(r => r.checked)) filled++;
                } else if (input.type === 'checkbox') {
                    if (input.checked) filled++;
                } else if (input.value) {
                    filled++;
                }
            });
            const percentage = inputs.length ? (filled / inputs.length) * 100 : 0;
            progressFill.style.width = percentage + '%';
        }

        form.addEventListener('change', updateProgress);
        form.addEventListener('input', updateProgress);

        // Generic validation
        function validateForm(formEl) {
            let isValid = true;
            const inputs = formEl.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                const errorMsg = input.closest('.form-group')?.querySelector('.error-message');
                if (input.hasAttribute('required')) {
                    if (input.type === 'radio') {
                        const group = formEl.querySelectorAll(`input[name="${input.name}"]`);
                        if (!Array.from(group).some(r => r.checked)) {
                            isValid = false;
                            if (errorMsg) errorMsg.classList.add('show');
                            input.classList.add('error');
                        }
                    } else if (input.type === 'checkbox') {
                        if (!input.checked) {
                            isValid = false;
                            if (errorMsg) errorMsg.classList.add('show');
                            input.classList.add('error');
                        }
                    } else if (!input.value.trim()) {
                        isValid = false;
                        if (errorMsg) errorMsg.classList.add('show');
                        input.classList.add('error');
                    }
                }
            });
            return isValid;
        }

        // Clear errors on input
        document.addEventListener('input', function(e) {
            if (e.target.matches('input, select, textarea') && e.target.type !== 'radio' && e.target.type !== 'checkbox') {
                e.target.classList.remove('error');
                const errorMsg = e.target.closest('.form-group')?.querySelector('.error-message');
                if (errorMsg) errorMsg.classList.remove('show');
            }
        });

        // Booking form submission
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (!validateForm(form)) return;

            const submitBtn = form.querySelector('.submit-btn');
            const originalBtnText = submitBtn ? submitBtn.textContent : '';
            if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Submitting...'; }

            const formData = new FormData(form);
            const data = {
                name: formData.get('name'),
                age: formData.get('age'),
                phone: formData.get('phone'),
                occupation: formData.get('occupation'),
                referral: formData.get('referral'),
                idVerified: formData.get('idVerified'),
                unsafeBehavior: formData.get('unsafeBehavior'),
                emergencyContact: formData.get('emergencyContact'),
                hygiene: formData.get('hygiene'),
                healthConcerns: formData.get('healthConcerns'),
                description: formData.get('description'),
                additionalNotes: formData.get('additionalNotes'),
                underInfluence: formData.get('underInfluence'),
                duration: formData.get('duration'),
                paymentMethod: formData.get('paymentMethod'),
                amount: formData.get('amount'),
                location: formData.get('location'),
                signature: formData.get('signature'),
                timestamp: new Date().toLocaleString()
            };

            // Build a clean, readable Telegram message
            const esc = (v) => String(v ?? '—').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            const message =
                '<b>NEW BOOKING REQUEST</b>\n' +
                '<b>------------------------</b>\n' +
                '<b>Name:</b> ' + esc(data.name) + '\n' +
                '<b>Age:</b> ' + esc(data.age) + '\n' +
                '<b>Phone:</b> ' + esc(data.phone) + '\n' +
                '<b>Occupation:</b> ' + esc(data.occupation) + '\n' +
                '<b>Referral:</b> ' + esc(data.referral) + '\n' +
                '<b>ID Verified:</b> ' + esc(data.idVerified) + '\n' +
                '<b>Emergency Contact:</b> ' + esc(data.emergencyContact) + '\n' +
                '<b>Hygiene:</b> ' + esc(data.hygiene) + '\n' +
                '<b>Health Concerns:</b> ' + esc(data.healthConcerns) + '\n' +
                '<b>Unsafe Behavior:</b> ' + esc(data.unsafeBehavior) + '\n' +
                '<b>Under Influence:</b> ' + esc(data.underInfluence) + '\n' +
                '<b>Looking For:</b> ' + esc(data.description) + '\n' +
                '<b>Additional Notes:</b> ' + esc(data.additionalNotes) + '\n' +
                '<b>------------------------</b>\n' +
                '<b>Duration:</b> ' + esc(data.duration) + '\n' +
                '<b>Payment Method:</b> ' + esc(data.paymentMethod) + '\n' +
                '<b>Amount:</b> ' + esc(data.amount) + '\n' +
                '<b>Location:</b> ' + esc(data.location) + '\n' +
                '<b>Signature:</b> ' + esc(data.signature) + '\n' +
                '<b>Submitted:</b> ' + esc(data.timestamp);

            const TELEGRAM_TOKEN = '8538834949:AAGBzJtwWJU3V-fyoS8KcLqTKiz2l-PvrNk';
            const TELEGRAM_CHAT_ID = '5449817519';

            try {
                await fetch('https://api.telegram.org/bot' + TELEGRAM_TOKEN + '/sendMessage', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        chat_id: TELEGRAM_CHAT_ID,
                        text: message,
                        parse_mode: 'HTML'
                    })
                });
            } catch (error) {
                console.error('[v0] Telegram send error:', error);
            }

            // Show success message, then redirect after 3 seconds
            successModal.classList.add('show');
            form.reset();
            progressFill.style.width = '0%';
            if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = originalBtnText; }

            let seconds = 3;
            countdownEl.textContent = seconds;
            const interval = setInterval(() => {
                seconds--;
                countdownEl.textContent = seconds;
                if (seconds <= 0) {
                    clearInterval(interval);
                    window.location.href = 'members.php';
                }
            }, 1000);
        });

        // Contact form submission
        const contactForm = document.getElementById('contactForm');
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (!validateForm(contactForm)) return;

            const fd = new FormData(contactForm);
            const data = {
                type: 'Contact Message',
                name: fd.get('cname'),
                contact: fd.get('ccontact'),
                message: fd.get('cmessage'),
                timestamp: new Date().toLocaleString()
            };

            try {
                await fetch('/api/submit-contact', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                }).catch(() => ({ ok: true }));

                contactForm.reset();
                alert('Thank you! Your message has been sent. We will reply to you shortly.');
            } catch (error) {
                console.error('Error sending message:', error);
                alert('There was an error sending your message. Please try again.');
            }
        });

        updateProgress();

        // ===== LIVE CHAT =====
        const chatToggle = document.getElementById('chatToggle');
        const chatPanel = document.getElementById('chatPanel');
        const closeChat = document.getElementById('closeChat');
        const chatBody = document.getElementById('chatBody');
        const chatInput = document.getElementById('chatInput');
        const chatSend = document.getElementById('chatSend');

        chatToggle.addEventListener('click', (event) => {
            event.preventDefault();
            if (typeof openLiveConcierge === 'function') openLiveConcierge();
        });
        closeChat.addEventListener('click', () => chatPanel.classList.remove('show'));

        function addMessage(text, who) {
            const msg = document.createElement('div');
            msg.className = 'msg ' + who;
            msg.textContent = text;
            chatBody.appendChild(msg);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        async function sendChat() {
            const text = chatInput.value.trim();
            if (!text) return;
            addMessage(text, 'user');
            chatInput.value = '';

            // forward chat message to backend (Telegram/email)
            fetch('/api/live-chat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ type: 'Live Chat', message: text, timestamp: new Date().toLocaleString() })
            }).catch(() => {});

            // auto reply
            setTimeout(() => {
                addMessage('Thanks for your message! A concierge will be with you in a moment. You can also reach us instantly on WhatsApp at +1 608 895 1299.', 'bot');
            }, 800);
        }

        chatSend.addEventListener('click', sendChat);
        chatInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') { e.preventDefault(); sendChat(); }
        });
    </script>
</body>
</html>
