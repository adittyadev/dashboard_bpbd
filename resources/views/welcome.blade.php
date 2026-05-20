{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGAB — Sistem Informasi Kebencanaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@400;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ocean: #0a1628;
            --ocean-mid: #0d2040;
            --ocean-hi: #1e4976;
            --ocean-glow: #38bdf8;
            --lava: #140909;
            --lava-mid: #3b0f0f;
            --lava-hi: #991b1b;
            --lava-glow: #f97316;
            --white: #f0f4f8;
            --white-dim: rgba(240,244,248,0.6);
            --white-ghost: rgba(240,244,248,0.12);
        }

        html, body { height: 100%; overflow: hidden; }

        body {
            font-family: 'Syne', sans-serif;
            background: #060c14;
            color: var(--white);
            cursor: none;
        }

        /* ── CUSTOM CURSOR ── */
        .cursor {
            position: fixed;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.1s, background 0.3s;
            mix-blend-mode: difference;
            background: #fff;
            transform: translate(-50%, -50%);
        }

        .cursor-ring {
            position: fixed;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.4);
            pointer-events: none;
            z-index: 9998;
            transition: transform 0.18s cubic-bezier(.25,.46,.45,.94), width 0.3s, height 0.3s, border-color 0.3s;
            transform: translate(-50%, -50%);
        }

        /* ── SPLIT LAYOUT ── */
        .split-wrap {
            width: 100vw;
            height: 100vh;
            display: flex;
            position: relative;
        }

        /* ── DIVIDER ── */
        .divider {
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            z-index: 50;
            transform: translateX(-50%);
        }

        .divider-line {
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg,
                transparent 0%,
                rgba(255,255,255,0.15) 15%,
                rgba(255,255,255,0.5) 40%,
                rgba(255,255,255,0.5) 60%,
                rgba(255,255,255,0.15) 85%,
                transparent 100%);
        }

        .divider-badge {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #0b1220;
            border: 1.5px solid rgba(255,255,255,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px;
            font-weight: 500;
            color: rgba(255,255,255,0.5);
            letter-spacing: 1px;
            text-align: center;
            line-height: 1.3;
        }

        /* ── PANEL BASE ── */
        .panel {
            flex: 1;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: flex 0.7s cubic-bezier(.25,.46,.45,.94);
        }

        .split-wrap:has(.panel-ocean:hover) .panel-ocean { flex: 1.18; }
        .split-wrap:has(.panel-ocean:hover) .panel-volcano { flex: 0.82; }
        .split-wrap:has(.panel-volcano:hover) .panel-volcano { flex: 1.18; }
        .split-wrap:has(.panel-volcano:hover) .panel-ocean { flex: 0.82; }

        /* ── OCEAN PANEL ── */
        .panel-ocean { background: var(--ocean); }

        .ocean-bg {
            position: absolute;
            inset: 0;
        }

        /* wave SVG background */
        .ocean-waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            animation: drift 18s linear infinite;
        }

        @keyframes drift {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .ocean-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(56,189,248,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56,189,248,0.04) 1px, transparent 1px);
            background-size: 44px 44px;
        }

        .ocean-vignette {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 30% 50%,
                transparent 20%,
                rgba(6,12,20,0.7) 100%);
        }

        /* depth rings */
        .ocean-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(56,189,248,0.08);
            animation: ring-expand 6s ease-out infinite;
        }

        .ocean-ring:nth-child(1) { width: 400px; height: 400px; bottom: -100px; left: -80px; animation-delay: 0s; }
        .ocean-ring:nth-child(2) { width: 600px; height: 600px; bottom: -200px; left: -180px; animation-delay: 1.5s; }
        .ocean-ring:nth-child(3) { width: 800px; height: 800px; bottom: -320px; left: -280px; animation-delay: 3s; }

        @keyframes ring-expand {
            0%   { opacity: 0.6; transform: scale(0.95); }
            100% { opacity: 0;   transform: scale(1.05); }
        }

        /* floating particles */
        .particle {
            position: absolute;
            border-radius: 50%;
            animation: float-up linear infinite;
        }

        @keyframes float-up {
            0%   { opacity: 0;   transform: translateY(0) scale(0.5); }
            20%  { opacity: 1; }
            80%  { opacity: 0.6; }
            100% { opacity: 0;   transform: translateY(-120px) scale(1); }
        }

        /* ── VOLCANO PANEL ── */
        .panel-volcano { background: var(--lava); }

        .lava-glow-base {
            position: absolute;
            bottom: -60px;
            left: 50%;
            transform: translateX(-50%);
            width: 500px;
            height: 300px;
            background: radial-gradient(ellipse, rgba(249,115,22,0.25) 0%, transparent 70%);
            animation: lava-breathe 4s ease-in-out infinite;
        }

        @keyframes lava-breathe {
            0%,100% { opacity: 0.6; transform: translateX(-50%) scaleY(1); }
            50%      { opacity: 1;   transform: translateX(-50%) scaleY(1.15); }
        }

        .volcano-shape {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 220px solid transparent;
            border-right: 220px solid transparent;
            border-bottom: 280px solid #1a0a0a;
            filter: drop-shadow(0 0 30px rgba(249,115,22,0.15));
        }

        .volcano-crater {
            position: absolute;
            bottom: 275px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 20px;
            background: #2a0d0d;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(249,115,22,0.4), inset 0 4px 8px rgba(0,0,0,0.8);
        }

        /* ash particles */
        .ash {
            position: absolute;
            border-radius: 50%;
            background: rgba(200,150,80,0.6);
            animation: ash-fall linear infinite;
        }

        @keyframes ash-fall {
            0%   { opacity: 0;   transform: translateY(-20px) translateX(0) scale(0.3); }
            15%  { opacity: 0.8; }
            100% { opacity: 0;   transform: translateY(200px) translateX(var(--drift)) scale(1); }
        }

        .ember {
            position: absolute;
            border-radius: 50%;
            background: #f97316;
            box-shadow: 0 0 6px #f97316;
            animation: ember-shoot linear infinite;
        }

        @keyframes ember-shoot {
            0%   { opacity: 1;   transform: translate(0,0) scale(1); }
            100% { opacity: 0;   transform: translate(var(--ex), var(--ey)) scale(0.2); }
        }

        .lava-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(249,115,22,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(249,115,22,0.04) 1px, transparent 1px);
            background-size: 44px 44px;
        }

        .lava-vignette {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 70% 50%,
                transparent 20%,
                rgba(20,9,9,0.75) 100%);
        }

        /* ── CONTENT ── */
        .panel-content {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            z-index: 10;
            padding: 0 56px;
        }

        .panel-ocean .panel-content { align-items: flex-start; padding-right: 80px; }
        .panel-volcano .panel-content { align-items: flex-end; padding-left: 80px; text-align: right; }

        .panel-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0;
            animation: fade-up 0.8s ease forwards;
        }

        .panel-ocean .panel-tag { color: var(--ocean-glow); animation-delay: 0.4s; }
        .panel-volcano .panel-tag { color: var(--lava-glow); animation-delay: 0.6s; flex-direction: row-reverse; }

        .tag-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .panel-ocean .tag-dot { background: var(--ocean-glow); box-shadow: 0 0 8px var(--ocean-glow); animation: dot-pulse 2s infinite; }
        .panel-volcano .tag-dot { background: var(--lava-glow); box-shadow: 0 0 8px var(--lava-glow); animation: dot-pulse 2s 0.5s infinite; }

        @keyframes dot-pulse {
            0%,100% { box-shadow: 0 0 4px currentColor; }
            50%      { box-shadow: 0 0 14px currentColor; }
        }

        .panel-emoji {
            font-size: 52px;
            line-height: 1;
            margin-bottom: 16px;
            opacity: 0;
            animation: fade-up 0.8s ease forwards;
            filter: drop-shadow(0 4px 24px rgba(0,0,0,0.5));
        }

        .panel-ocean .panel-emoji { animation-delay: 0.5s; }
        .panel-volcano .panel-emoji { animation-delay: 0.7s; }

        .panel-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(48px, 5.5vw, 80px);
            line-height: 0.95;
            letter-spacing: 2px;
            margin-bottom: 16px;
            opacity: 0;
            animation: fade-up 0.8s ease forwards;
        }

        .panel-ocean .panel-title {
            color: #e0f2fe;
            text-shadow: 0 0 60px rgba(56,189,248,0.3);
            animation-delay: 0.6s;
        }

        .panel-volcano .panel-title {
            color: #fff1f0;
            text-shadow: 0 0 60px rgba(249,115,22,0.3);
            animation-delay: 0.8s;
        }

        .panel-desc {
            font-size: 13px;
            font-weight: 400;
            line-height: 1.7;
            max-width: 300px;
            margin-bottom: 36px;
            opacity: 0;
            animation: fade-up 0.8s ease forwards;
        }

        .panel-ocean .panel-desc { color: rgba(186,230,255,0.7); animation-delay: 0.7s; }
        .panel-volcano .panel-desc { color: rgba(255,210,180,0.7); animation-delay: 0.9s; }

        /* ── STATS ROW ── */
        .panel-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 36px;
            opacity: 0;
            animation: fade-up 0.8s ease forwards;
        }

        .panel-ocean .panel-stats { animation-delay: 0.75s; }
        .panel-volcano .panel-stats { animation-delay: 0.95s; flex-direction: row-reverse; }

        .stat-pill {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .stat-num {
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 500;
            line-height: 1;
        }

        .panel-ocean .stat-num { color: var(--ocean-glow); }
        .panel-volcano .stat-num { color: var(--lava-glow); }

        .stat-lbl {
            font-size: 9px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.35);
            font-family: 'JetBrains Mono', monospace;
        }

        .stat-divider {
            width: 1px;
            background: rgba(255,255,255,0.1);
            align-self: stretch;
        }

        /* ── BUTTON ── */
        .btn-enter {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 32px;
            border-radius: 6px;
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-decoration: none;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
            cursor: none;
            opacity: 0;
            animation: fade-up 0.8s ease forwards;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .btn-enter::before {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            transition: transform 0.4s cubic-bezier(.25,.46,.45,.94);
        }

        .btn-enter:hover::before { transform: translateX(0); }
        .btn-enter:hover { transform: translateY(-2px); }

        .btn-ocean {
            background: rgba(14,42,80,0.6);
            border: 1px solid rgba(56,189,248,0.35);
            color: #7dd3fc;
            box-shadow: 0 0 0 0 rgba(56,189,248,0.2), inset 0 1px 0 rgba(56,189,248,0.1);
            animation-delay: 0.85s;
        }

        .btn-ocean::before { background: rgba(56,189,248,0.08); }
        .btn-ocean:hover { box-shadow: 0 8px 32px rgba(56,189,248,0.25), inset 0 1px 0 rgba(56,189,248,0.2); border-color: rgba(56,189,248,0.6); color: #e0f2fe; }

        .btn-lava {
            background: rgba(80,14,14,0.6);
            border: 1px solid rgba(249,115,22,0.35);
            color: #fb923c;
            box-shadow: 0 0 0 0 rgba(249,115,22,0.2), inset 0 1px 0 rgba(249,115,22,0.1);
            animation-delay: 1.05s;
        }

        .btn-lava::before { background: rgba(249,115,22,0.08); }
        .btn-lava:hover { box-shadow: 0 8px 32px rgba(249,115,22,0.25), inset 0 1px 0 rgba(249,115,22,0.2); border-color: rgba(249,115,22,0.6); color: #fed7aa; }

        .btn-arrow {
            font-size: 16px;
            transition: transform 0.25s;
        }

        .btn-enter:hover .btn-arrow { transform: translateX(4px); }

        /* ── CORNER DECORATIONS ── */
        .corner-tl, .corner-br {
            position: absolute;
            width: 24px;
            height: 24px;
            opacity: 0.25;
        }

        .corner-tl { top: 20px; left: 20px; border-top: 1.5px solid currentColor; border-left: 1.5px solid currentColor; }
        .corner-br { bottom: 20px; right: 20px; border-bottom: 1.5px solid currentColor; border-right: 1.5px solid currentColor; }

        .panel-ocean .corner-tl,
        .panel-ocean .corner-br { color: var(--ocean-glow); }
        .panel-volcano .corner-tl,
        .panel-volcano .corner-br { color: var(--lava-glow); }

        /* ── HEADER BAR ── */
        .header-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 60;
            padding: 20px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            backdrop-filter: blur(8px);
            background: rgba(6,12,20,0.5);
        }

        .header-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-mark {
            width: 34px;
            height: 34px;
            border-radius: 7px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .logo-text {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 22px;
            letter-spacing: 3px;
            color: rgba(255,255,255,0.9);
        }

        .logo-sub {
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px;
            color: rgba(255,255,255,0.3);
            letter-spacing: 2px;
            margin-top: 1px;
        }

        .header-meta {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .meta-item {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            color: rgba(255,255,255,0.3);
            letter-spacing: 1px;
        }

        .meta-item span { color: rgba(255,255,255,0.6); }

        .status-live {
            display: flex;
            align-items: center;
            gap: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px;
            color: #4ade80;
            letter-spacing: 1.5px;
        }

        .live-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #22c55e;
            animation: dot-pulse 1.5s infinite;
        }

        /* ── BOTTOM BAR ── */
        .bottom-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 60;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(8px);
            background: rgba(6,12,20,0.4);
        }

        .bottom-hint {
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px;
            color: rgba(255,255,255,0.2);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .bottom-clock {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            color: rgba(255,255,255,0.3);
        }

        /* ── ANIMATIONS ── */
        @keyframes fade-up {
            0%   { opacity: 0; transform: translateY(18px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* ── HOVER INDICATOR (line at bottom) ── */
        .panel::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .panel-ocean::after { background: linear-gradient(90deg, transparent, var(--ocean-glow), transparent); }
        .panel-volcano::after { background: linear-gradient(90deg, transparent, var(--lava-glow), transparent); }
        .panel:hover::after { opacity: 1; }
    </style>
</head>
<body>

    <!-- Cursor -->
    <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <!-- Header Bar -->
    <div class="header-bar">
        <div class="header-logo">
            <div class="logo-mark">🛡</div>
            <div>
                <div class="logo-text">SIGAB</div>
                <div class="logo-sub">Sistem Informasi Kebencanaan</div>
            </div>
        </div>
        <div class="header-meta">
            <div class="meta-item">VERSI <span>2.1.0</span></div>
            <div class="meta-item">BMKG / PVMBG / BNPB</div>
            <div class="status-live">
                <div class="live-dot"></div>
                SISTEM AKTIF
            </div>
        </div>
    </div>

    <!-- Split Layout -->
    <div class="split-wrap">

        <!-- ══ PANEL KIRI: TSUNAMI ══ -->
        <div class="panel panel-ocean">

            <!-- Background layers -->
            <div class="ocean-bg">
                <div class="ocean-grid"></div>
                <!-- Wave SVG -->
                <svg class="ocean-waves" viewBox="0 0 1440 320" preserveAspectRatio="none" style="height:260px">
                    <path fill="rgba(14,42,80,0.7)" d="M0,160L48,144C96,128,192,96,288,106.7C384,117,480,171,576,181.3C672,192,768,160,864,138.7C960,117,1056,107,1152,122.7C1248,139,1344,181,1392,202.7L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/>
                    <path fill="rgba(30,73,118,0.5)" d="M0,224L48,213.3C96,203,192,181,288,160C384,139,480,117,576,128C672,139,768,181,864,192C960,203,1056,181,1152,165.3C1248,149,1344,139,1392,133.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/>
                    <path fill="rgba(8,47,73,0.9)" d="M0,288L48,277.3C96,267,192,245,288,240C384,235,480,245,576,250.7C672,256,768,256,864,245.3C960,235,1056,213,1152,218.7C1248,224,1344,256,1392,272L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/>
                </svg>
                <div class="ocean-ring"></div>
                <div class="ocean-ring"></div>
                <div class="ocean-ring"></div>
                <div class="ocean-vignette"></div>
            </div>

            <!-- Particles -->
            <div class="particle" style="width:3px;height:3px;background:rgba(56,189,248,0.5);left:15%;top:60%;animation-duration:5s;animation-delay:0s"></div>
            <div class="particle" style="width:2px;height:2px;background:rgba(56,189,248,0.3);left:25%;top:70%;animation-duration:7s;animation-delay:1.2s"></div>
            <div class="particle" style="width:4px;height:4px;background:rgba(56,189,248,0.4);left:38%;top:75%;animation-duration:6s;animation-delay:2.5s"></div>
            <div class="particle" style="width:2px;height:2px;background:rgba(125,211,252,0.5);left:8%;top:65%;animation-duration:8s;animation-delay:0.8s"></div>
            <div class="particle" style="width:3px;height:3px;background:rgba(56,189,248,0.3);left:42%;top:80%;animation-duration:5.5s;animation-delay:3.5s"></div>

            <!-- Decorations -->
            <div class="corner-tl"></div>
            <div class="corner-br"></div>

            <!-- Content -->
            <div class="panel-content">
                <div class="panel-tag">
                    <div class="tag-dot"></div>
                    InaTEWS · BMKG · Level IV
                </div>
                <div class="panel-emoji">🌊</div>
                <div class="panel-title">RENCANA<br>KONTINGENSI<br>TSUNAMI</div>
                <div class="panel-desc">
                    Sistem pemantauan dan rencana operasional tanggap darurat bencana tsunami berbasis data real-time InaTEWS BMKG.
                </div>
                <div class="panel-stats">
                    <div class="stat-pill">
                        <div class="stat-num">4</div>
                        <div class="stat-lbl">Zona KRB</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-pill">
                        <div class="stat-num">24/7</div>
                        <div class="stat-lbl">Pemantauan</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-pill">
                        <div class="stat-num">EWS</div>
                        <div class="stat-lbl">Aktif</div>
                    </div>
                </div>
                <a href="{{ route('dashboard.tsunami') }}" class="btn-enter btn-ocean">
                    Masuk Dashboard
                    <span class="btn-arrow">→</span>
                </a>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider">
            <div class="divider-line"></div>
            <div class="divider-badge">VS<br>OR</div>
        </div>

        <!-- ══ PANEL KANAN: GUNUNG MARAPI ══ -->
        <div class="panel panel-volcano">

            <!-- Background layers -->
            <div class="lava-grid"></div>
            <div class="lava-glow-base"></div>
            <div class="volcano-shape"></div>
            <div class="volcano-crater"></div>

            <!-- Ash particles -->
            <div class="ash" style="width:4px;height:4px;left:calc(50% - 10px);bottom:280px;animation-duration:3.5s;animation-delay:0s;--drift:-30px"></div>
            <div class="ash" style="width:3px;height:3px;left:calc(50% + 5px);bottom:275px;animation-duration:4.2s;animation-delay:0.6s;--drift:25px"></div>
            <div class="ash" style="width:5px;height:5px;left:calc(50% - 5px);bottom:278px;animation-duration:3.8s;animation-delay:1.2s;--drift:-15px"></div>
            <div class="ash" style="width:3px;height:3px;left:calc(50% + 12px);bottom:272px;animation-duration:4.5s;animation-delay:1.8s;--drift:40px"></div>
            <div class="ash" style="width:4px;height:4px;left:calc(50% - 15px);bottom:280px;animation-duration:3.2s;animation-delay:2.5s;--drift:-45px"></div>
            <div class="ash" style="width:2px;height:2px;left:calc(50% + 8px);bottom:276px;animation-duration:5s;animation-delay:0.3s;--drift:20px"></div>

            <!-- Embers -->
            <div class="ember" style="width:4px;height:4px;left:calc(50% - 8px);bottom:278px;animation-duration:2s;animation-delay:0.5s;--ex:-60px;--ey:-80px"></div>
            <div class="ember" style="width:3px;height:3px;left:calc(50%);bottom:275px;animation-duration:2.5s;animation-delay:1s;--ex:70px;--ey:-100px"></div>
            <div class="ember" style="width:5px;height:5px;left:calc(50% + 6px);bottom:280px;animation-duration:1.8s;animation-delay:1.8s;--ex:-40px;--ey:-60px"></div>
            <div class="ember" style="width:3px;height:3px;left:calc(50% - 3px);bottom:272px;animation-duration:2.2s;animation-delay:2.8s;--ex:50px;--ey:-90px"></div>

            <div class="lava-vignette"></div>

            <!-- Decorations -->
            <div class="corner-tl"></div>
            <div class="corner-br"></div>

            <!-- Content -->
            <div class="panel-content">
                <div class="panel-tag">
                    <div class="tag-dot"></div>
                    PVMBG · ESDM · Level IV
                </div>
                <div class="panel-emoji">🌋</div>
                <div class="panel-title">RENCANA<br>KONTINGENSI<br>GUNUNG MARAPI</div>
                <div class="panel-desc">
                    Pemantauan aktivitas vulkanik dan sistem operasional tanggap darurat erupsi Gunung Marapi berbasis data PVMBG ESDM.
                </div>
                <div class="panel-stats">
                    <div class="stat-pill">
                        <div class="stat-num">KRB III</div>
                        <div class="stat-lbl">Level Risiko</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-pill">
                        <div class="stat-num">3 km</div>
                        <div class="stat-lbl">Radius Bahaya</div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-pill">
                        <div class="stat-num">SIAGA</div>
                        <div class="stat-lbl">Status Gunapi</div>
                    </div>
                </div>
                <a href="{{ route('dashboard.gunung_marapi') }}" class="btn-enter btn-lava">
                    Masuk Dashboard
                    <span class="btn-arrow">→</span>
                </a>
            </div>
        </div>

    </div><!-- end split-wrap -->

    <!-- Bottom Bar -->
    <div class="bottom-bar">
        <div class="bottom-hint">Pilih dashboard untuk melanjutkan · Hover untuk memperluas panel</div>
        <div class="bottom-clock" id="footer-clock">--:--:-- WIB</div>
    </div>

    <script>
        /* ── Custom Cursor ── */
        const cursor = document.getElementById('cursor');
        const ring   = document.getElementById('cursorRing');
        let mx = 0, my = 0, rx = 0, ry = 0;

        document.addEventListener('mousemove', e => {
            mx = e.clientX; my = e.clientY;
            cursor.style.left = mx + 'px';
            cursor.style.top  = my + 'px';
        });

        (function animRing() {
            rx += (mx - rx) * 0.14;
            ry += (my - ry) * 0.14;
            ring.style.left = rx + 'px';
            ring.style.top  = ry + 'px';
            requestAnimationFrame(animRing);
        })();

        document.querySelectorAll('a, button').forEach(el => {
            el.addEventListener('mouseenter', () => {
                ring.style.width = '56px';
                ring.style.height = '56px';
                ring.style.borderColor = 'rgba(255,255,255,0.6)';
            });
            el.addEventListener('mouseleave', () => {
                ring.style.width = '36px';
                ring.style.height = '36px';
                ring.style.borderColor = 'rgba(255,255,255,0.4)';
            });
        });

        document.querySelector('.panel-ocean').addEventListener('mouseenter', () => {
            ring.style.borderColor = 'rgba(56,189,248,0.7)';
        });

        document.querySelector('.panel-volcano').addEventListener('mouseenter', () => {
            ring.style.borderColor = 'rgba(249,115,22,0.7)';
        });

        /* ── Clock ── */
        (function tick() {
            const now = new Date();
            const p = n => String(n).padStart(2,'0');
            document.getElementById('footer-clock').textContent =
                `${p(now.getHours())}:${p(now.getMinutes())}:${p(now.getSeconds())} WIB`;
            setTimeout(tick, 1000);
        })();
    </script>
</body>
</html>