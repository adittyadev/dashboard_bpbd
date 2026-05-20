{{-- resources/views/dashboard/tsunami.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Rencana Kontingensi — {{ $ancaman->bencana->nama_bencana ?? 'Tsunami' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-deep: #060d18;
            --bg-dark: #0a1628;
            --bg-panel: #0d1e35;
            --bg-card: #0f2240;
            --bg-item: #091729;
            --border: #1a3554;
            --border-hi: #2563eb;
            --text-hi: #e8f0fe;
            --text-mid: #94a3b8;
            --text-lo: #4a6080;
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--bg-deep);
            color: var(--text-hi);
            font-size: 12px;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: linear-gradient(90deg, #070f1e, #0b1930);
            border-bottom: 1px solid var(--border);
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0, 0, 0, .5);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-shield {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #1d4ed8, #0e3a8a);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 12px rgba(37, 99, 235, .4);
            flex-shrink: 0;
        }

        .dash-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-hi);
        }

        .dash-subtitle {
            font-size: 10px;
            color: var(--text-lo);
            margin-top: 1px;
        }

        .status-badge {
            padding: 5px 14px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .8px;
            font-family: 'JetBrains Mono', monospace;
            text-transform: uppercase;
        }

        .status-badge.normal {
            background: #0d2137;
            color: #4a7fa3;
            border: 1px solid #1a3554;
        }

        .status-badge.siaga {
            background: #431407;
            color: #fb923c;
            border: 1px solid #7c3000;
        }

        .status-badge.awas {
            background: #7c2d12;
            color: #fcd34d;
            border: 1px solid #ca8a04;
        }

        .status-badge.darurat {
            background: #dc2626;
            color: #fff;
            border: 1px solid #ef4444;
            box-shadow: 0 0 14px rgba(220, 38, 38, .5);
            animation: stab-pulse 2s infinite;
        }

        @keyframes stab-pulse {

            0%,
            100% {
                box-shadow: 0 0 14px rgba(220, 38, 38, .5)
            }

            50% {
                box-shadow: 0 0 24px rgba(220, 38, 38, .85)
            }
        }

        .clock-wrap {
            text-align: right;
        }

        .clock-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 14px;
            font-weight: 600;
        }

        .clock-date {
            font-size: 10px;
            color: var(--text-lo);
            margin-top: 1px;
        }

        .btn-back {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #7aafd4;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
            text-decoration: none;
            display: inline-block;
        }

        /* ── ALERT BANNER ── */
        .alert-banner {
            background: linear-gradient(90deg, #5c0a0a, #7f1d1d, #5c0a0a);
            border-bottom: 1px solid #c91c1c;
            padding: 7px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
        }

        .alert-dot {
            width: 9px;
            height: 9px;
            background: #f87171;
            border-radius: 50%;
            flex-shrink: 0;
            animation: blink 1s infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
                box-shadow: 0 0 0 0 rgba(248, 113, 113, .6)
            }

            50% {
                opacity: .5;
                box-shadow: 0 0 0 5px rgba(248, 113, 113, 0)
            }
        }

        /* ── LAYOUT ── */
        .dash-body {
            padding: 12px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .stat-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .row-3col {
            display: grid;
            grid-template-columns: 1.3fr 1fr 1.2fr;
            gap: 10px;
        }

        .row-3col2 {
            display: grid;
            grid-template-columns: 1fr 1.2fr 1fr;
            gap: 10px;
        }

        .row-4col {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        /* ── STAT CARD ── */
        .stat-card {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform .15s, border-color .2s;
        }

        .stat-card:hover {
            transform: translateY(-1px);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 10px 10px 0 0;
        }

        .stat-card.red::before {
            background: linear-gradient(90deg, #991b1b, #dc2626);
        }

        .stat-card.orange::before {
            background: linear-gradient(90deg, #9a3412, #ea580c);
        }

        .stat-card.blue::before {
            background: linear-gradient(90deg, #1e40af, #2563eb);
        }

        .stat-card.teal::before {
            background: linear-gradient(90deg, #115e59, #0d9488);
        }

        .stat-card:hover.red {
            border-color: #dc2626;
        }

        .stat-card:hover.blue {
            border-color: #2563eb;
        }

        .stat-card:hover.orange {
            border-color: #ea580c;
        }

        .stat-card:hover.teal {
            border-color: #0d9488;
        }

        .sc-label {
            font-size: 9px;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .sc-value {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.1;
        }

        .sc-value.red {
            color: #f87171;
        }

        .sc-value.orange {
            color: #fb923c;
        }

        .sc-value.blue {
            color: #93c5fd;
        }

        .sc-value.teal {
            color: #5eead4;
        }

        .sc-sub {
            font-size: 10px;
            color: var(--text-lo);
            margin-top: 3px;
        }

        .sc-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 8px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
        }

        .badge.red {
            background: #450a0a;
            color: #fca5a5;
            border: 1px solid #7f1d1d;
        }

        .badge.orange {
            background: #431407;
            color: #fdba74;
            border: 1px solid #7c2d12;
        }

        .badge.blue {
            background: #1e3a5f;
            color: #93c5fd;
            border: 1px solid #1e4976;
        }

        .badge.teal {
            background: #134e4a;
            color: #5eead4;
            border: 1px solid #115e59;
        }

        .badge.green {
            background: #052e16;
            color: #86efac;
            border: 1px solid #166534;
        }

        .badge.yellow {
            background: #422006;
            color: #fcd34d;
            border: 1px solid #713f12;
        }

        .badge.gray {
            background: #1e2d42;
            color: #94a3b8;
            border: 1px solid #2a3f58;
        }

        /* ── PANEL ── */
        .panel {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .panel-header {
            background: var(--bg-item);
            border-bottom: 1px solid var(--border);
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .panel-title {
            font-size: 10px;
            font-weight: 700;
            color: #7aafd4;
            text-transform: uppercase;
            letter-spacing: .8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .panel-tag {
            font-size: 9px;
            color: var(--text-lo);
            font-family: 'JetBrains Mono', monospace;
        }

        .panel-body {
            padding: 12px 14px;
            flex: 1;
            overflow-y: auto;
        }

        .section-label {
            font-size: 9px;
            font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding-bottom: 4px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 8px;
        }

        /* ── MAP ── */
        .map-wrap {
            background: var(--bg-item);
            border-radius: 8px;
            height: 185px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            border: 1px solid var(--border);
        }

        .map-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(9, 23, 41, .75);
            transition: background .2s;
        }

        .map-wrap:hover .map-overlay {
            background: rgba(9, 23, 41, .5);
        }

        .map-label {
            background: rgba(9, 23, 41, .9);
            color: #7aafd4;
            font-size: 11px;
            padding: 5px 12px;
            border-radius: 5px;
            border: 1px solid #1e3a5f;
            font-weight: 600;
        }

        .zone-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
        }

        .zone-item {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 10px;
            color: #8ba3b8;
        }

        .zone-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .map-action {
            margin-top: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #7aafd4;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            width: 100%;
            justify-content: center;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 500;
            transition: border-color .2s;
            text-decoration: none;
        }

        .map-action:hover {
            border-color: var(--border-hi);
        }

        /* ── SKENARIO ── */
        .prob-ring {
            width: 82px;
            height: 82px;
            margin: 0 auto 8px;
            position: relative;
        }

        .prob-ring svg {
            width: 82px;
            height: 82px;
            transform: rotate(-90deg);
        }

        .prob-inner {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .prob-pct {
            font-size: 20px;
            font-weight: 700;
            color: #f97316;
            font-family: 'JetBrains Mono', monospace;
        }

        .prob-sub {
            font-size: 9px;
            color: var(--text-lo);
        }

        .skenario-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4px 0;
            border-bottom: 1px solid var(--border);
        }

        .skenario-row:last-child {
            border-bottom: none;
        }

        .skenario-label {
            color: var(--text-lo);
            font-size: 10px;
        }

        .skenario-val {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-hi);
            max-width: 55%;
            text-align: right;
        }

        .skenario-val.red {
            color: #f87171;
        }

        .skenario-val.orange {
            color: #fb923c;
        }

        .time-row {
            display: flex;
            gap: 6px;
            margin-top: 8px;
        }

    .time-box {
    flex: 1;
    background: #7c2d12;
    border-radius: 6px;
    padding: 4px 6px;
    text-align: center;
    border: 1px solid #9a3412;
    }

        .time-box.alt {
            background: #1e3a5f;
            border-color: var(--border);
        }

        .time-num {
            font-size: 9px;
            font-weight: 700;
            color: #fb923c;
            font-family: 'JetBrains Mono', monospace;
        }

        .time-num.alt {
            color: #93c5fd;
        }

        .time-unit {
            font-size: 9px;
            color: var(--text-lo);
            margin-top: 1px;
        }

        /* ── KRB ── */
        .krb-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 8px;
            background: var(--bg-item);
            border-radius: 6px;
            border: 1px solid var(--border);
            font-size: 10px;
            margin-bottom: 5px;
        }

        .krb-badge {
            width: 22px;
            height: 22px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .krb-badge.tinggi {
            background: #450a0a;
            color: #fca5a5;
            border: 1px solid #7f1d1d;
        }

        .krb-badge.sedang {
            background: #431407;
            color: #fdba74;
            border: 1px solid #7c2d12;
        }

        .krb-badge.rendah {
            background: #052e16;
            color: #86efac;
            border: 1px solid #166534;
        }

        /* ── KOMANDO ── */
        .komando-tree {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .komando-top {
            background: linear-gradient(135deg, #1e3a5f, #162d4a);
            border: 1px solid var(--border-hi);
            border-radius: 7px;
            padding: 7px 16px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            color: #93c5fd;
            min-width: 190px;
        }

        .komando-top-sub {
            font-size: 9px;
            color: var(--text-lo);
            font-weight: 400;
            margin-top: 2px;
        }

        .komando-line {
            width: 1px;
            height: 14px;
            background: var(--border);
        }

        .komando-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            width: 100%;
            margin-top: 14px;
        }

        .komando-box {
            background: var(--bg-item);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 6px 8px;
            text-align: center;
            font-size: 10px;
            color: #7aafd4;
            cursor: pointer;
            transition: border-color .2s;
        }

        .komando-box:hover {
            border-color: var(--border-hi);
        }

        /* ── LOGISTIK ── */
        .logistik-item {
            margin-bottom: 8px;
        }

        .logistik-item:last-child {
            margin-bottom: 0;
        }

        .logistik-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
        }

        .logistik-name {
            font-size: 11px;
            color: var(--text-hi);
        }

        .logistik-pct {
            font-size: 10px;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
        }

        .prog-track {
            height: 7px;
            background: var(--bg-item);
            border-radius: 4px;
            overflow: hidden;
        }

        .prog-fill {
            height: 100%;
            border-radius: 4px;
            transition: width .6s;
        }

        .prog-fill.aman {
            background: linear-gradient(90deg, #15803d, #22c55e);
        }

        .prog-fill.menipis {
            background: linear-gradient(90deg, #c2410c, #f97316);
        }

        .prog-fill.habis {
            background: linear-gradient(90deg, #991b1b, #ef4444);
        }

        /* ── EWS ── */
        .ews-card {
            background: #052e16;
            border: 1px solid #166534;
            border-radius: 7px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .ews-dot {
            width: 10px;
            height: 10px;
            background: #22c55e;
            border-radius: 50%;
            flex-shrink: 0;
            animation: ews-pulse 2s infinite;
        }

        @keyframes ews-pulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, .5)
            }

            60% {
                box-shadow: 0 0 0 7px rgba(34, 197, 94, 0)
            }
        }

        .ews-title {
            font-size: 11px;
            color: #86efac;
            font-weight: 700;
        }

        .ews-sub {
            font-size: 9px;
            color: #4ade80;
            margin-top: 1px;
        }

        /* ── TABS ── */
        .tab-bar {
            display: flex;
            gap: 4px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid var(--border);
            color: var(--text-lo);
            background: transparent;
            transition: all .15s;
            font-family: 'Space Grotesk', sans-serif;
        }

        .tab-btn.active {
            background: var(--bg-card);
            color: #7aafd4;
            border-color: var(--border-hi);
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .dampak-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px solid #0f2240;
        }

        .dampak-row:last-child {
            border-bottom: none;
        }

        .dampak-label {
            color: var(--text-lo);
            font-size: 10px;
        }

        .dampak-val {
            font-size: 11px;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
        }

        .dampak-val.red {
            color: #f87171;
        }

        .dampak-val.orange {
            color: #fb923c;
        }

        .dampak-val.yellow {
            color: #fbbf24;
        }

        .dampak-val.blue {
            color: #93c5fd;
        }

        /* ── MONITORING PROGRESS ── */
        .prog-year-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
        }

        .prog-year {
            font-size: 10px;
            color: var(--text-lo);
            min-width: 32px;
            font-family: 'JetBrains Mono', monospace;
        }

        .prog-track2 {
            flex: 1;
            height: 13px;
            background: var(--bg-item);
            border-radius: 3px;
            overflow: hidden;
        }

        .prog-fill2 {
            height: 100%;
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 5px;
            font-size: 9px;
            font-weight: 700;
        }

        .pf-blue {
            background: linear-gradient(90deg, #1e40af, #2563eb);
            color: #bfdbfe;
        }

        .pf-teal {
            background: linear-gradient(90deg, #0f766e, #0d9488);
            color: #99f6e4;
        }

        .pf-orange {
            background: linear-gradient(90deg, #c2410c, #ea580c);
            color: #fed7aa;
        }

        /* ── OPERASI ── */
        .ops-card {
            background: var(--bg-item);
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 8px 10px;
            margin-bottom: 5px;
        }

        .ops-card:last-child {
            margin-bottom: 0;
        }

        .ops-fase {
            font-size: 10px;
            font-weight: 700;
            color: #93c5fd;
            margin-bottom: 4px;
        }

        .ops-tindakan {
            font-size: 10px;
            color: var(--text-lo);
            line-height: 1.5;
        }

        /* ── EVAKUASI ── */
        .evak-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            margin-bottom: 8px;
        }

        .evak-stat {
            background: var(--bg-item);
            border-radius: 7px;
            padding: 7px 10px;
            text-align: center;
            border: 1px solid var(--border);
        }

        .evak-num {
            font-size: 18px;
            font-weight: 700;
            color: #22d3ee;
            font-family: 'JetBrains Mono', monospace;
        }

        .evak-label {
            font-size: 9px;
            color: var(--text-lo);
            margin-top: 1px;
        }

        .jalur-chip {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            background: #052e16;
            border: 1px solid #166534;
            border-radius: 5px;
            font-size: 10px;
            color: #86efac;
            margin-bottom: 5px;
        }

        .evak-item {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            padding: 3px 0;
            border-bottom: 1px solid #0f2240;
        }

        .evak-item:last-child {
            border-bottom: none;
        }

        /* ── JARINGAN ── */
        .jaringan-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
            border-bottom: 1px solid #0f2240;
        }

        .jaringan-item:last-child {
            border-bottom: none;
        }

        .j-icon {
            width: 30px;
            height: 30px;
            background: var(--bg-card);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
            border: 1px solid var(--border);
        }

        .j-name {
            font-size: 11px;
            color: var(--text-hi);
            font-weight: 600;
        }

        .j-detail {
            font-size: 9px;
            color: var(--text-lo);
            margin-top: 1px;
        }

        .j-status {
            margin-left: auto;
        }

        .j-badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 700;
        }

        .j-badge.aktif {
            background: #052e16;
            color: #4ade80;
            border: 1px solid #166534;
        }

        .j-badge.standby {
            background: #1e3a5f;
            color: #93c5fd;
            border: 1px solid #1e4976;
        }

        /* ── ALBUM ── */
        .album-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .album-card {
            background: var(--bg-item);
            border: 1px solid var(--border);
            border-radius: 7px;
            overflow: hidden;
            cursor: pointer;
            transition: border-color .2s;
        }

        .album-card:hover {
            border-color: #3b82f6;
        }

        .album-thumb {
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e3a5f, #0d2137);
            overflow: hidden;
        }

        .album-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .album-label {
            padding: 4px 7px 6px;
            font-size: 9px;
            color: var(--text-lo);
        }

        /* ── DOKUMEN ── */
        .doc-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 8px;
            background: var(--bg-item);
            border: 1px solid var(--border);
            border-radius: 7px;
            cursor: pointer;
            transition: border-color .2s;
            margin-bottom: 5px;
            text-decoration: none;
        }

        .doc-item:last-child {
            margin-bottom: 0;
        }

        .doc-item:hover {
            border-color: #3b82f6;
        }

        .doc-icon {
            font-size: 15px;
            flex-shrink: 0;
        }

        .doc-title {
            font-size: 10px;
            color: var(--text-hi);
            font-weight: 500;
        }

        .doc-meta {
            font-size: 9px;
            color: var(--text-lo);
            margin-top: 1px;
        }

        .doc-dl {
            margin-left: auto;
            font-size: 11px;
            color: #7aafd4;
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 20px 10px;
            color: var(--text-lo);
            font-size: 10px;
        }

        .empty-state .icon {
            font-size: 24px;
            margin-bottom: 6px;
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-deep);
        }

        ::-webkit-scrollbar-thumb {
            background: #1a3554;
            border-radius: 10px;
        }

        .card-head-flex{
    display:flex;
    justify-content:space-between;
    gap:12px;
    align-items:flex-start;
}

.btn-ancaman{
    border:none;
    background:#dc2626;
    color:#fff;
    padding:10px 14px;
    border-radius:10px;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.btn-ancaman:hover{
    transform:translateY(-2px);
    background:#ef4444;
}

.ancaman-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px;
    border-radius:12px;
    margin-bottom:10px;
    background:#1e293b;
    text-decoration:none;
    color:#fff;
    transition:.3s;
}

.ancaman-item:hover{
    background:#334155;
    color:#fff;
    transform:translateX(4px);
}

/* ── CUSTOM MODAL ── */
.custom-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(6, 13, 24, 0.75);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    align-items: center;
    justify-content: center;
}

.custom-modal-backdrop.show {
    display: flex;
}

.custom-modal-dialog {
    background: #0d1e35;
    border: 1px solid #1a3554;
    border-radius: 14px;
    width: 90%;
    max-width: 560px;
    max-height: 80vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
    animation: modal-pop 0.2s ease;
}

@keyframes modal-pop {
    from { opacity: 0; transform: scale(0.95) translateY(-10px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}

.custom-modal-header {
    padding: 16px 20px;
    border-bottom: 1px solid #1a3554;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}

.custom-modal-title {
    font-size: 14px;
    font-weight: 700;
    color: #93c5fd;
}

.custom-modal-close {
    background: #0f2240;
    border: 1px solid #1a3554;
    color: #7aafd4;
    width: 30px;
    height: 30px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .2s, border-color .2s;
    flex-shrink: 0;
}

.custom-modal-close:hover {
    background: #1e3a5f;
    border-color: #2563eb;
}

.custom-modal-body {
    padding: 16px 20px;
    overflow-y: auto;
    flex: 1;
}

.custom-modal-body input[type="text"] {
    width: 100%;
    background: #091729;
    border: 1px solid #1a3554;
    border-radius: 8px;
    color: #e8f0fe;
    padding: 9px 14px;
    font-size: 12px;
    font-family: 'Space Grotesk', sans-serif;
    outline: none;
    margin-bottom: 12px;
    transition: border-color .2s;
}

.custom-modal-body input[type="text"]:focus {
    border-color: #2563eb;
}

.custom-modal-body input[type="text"]::placeholder {
    color: #4a6080;
}
    </style>
</head>

<body>

    {{-- ════════ TOPBAR ════════ --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="logo-shield">🛡</div>
            <div>
                <div class="dash-title">Dashboard Rencana Kontingensi — {{ $ancaman->bencana->nama_bencana ?? '-' }}</div>
                <div class="dash-subtitle">{{ $ancaman->bencana->jenis_bencana ?? '-' }} · {{ $ancaman->bencana->deskripsi ?? '' }}</div>
            </div>
        </div>

        <div>
            {{-- Status dari DB: ancamans.status --}}
            <span class="status-badge {{ $ancaman->status }}">
                {{ $ancaman->status === 'darurat' ? '⚡ TANGGAP DARURAT' : strtoupper($ancaman->status) }}
            </span>
        </div>

<button class="btn-ancaman" onclick="bukaModal()">
Cari Ancaman
</button>

        <div style="display:flex;align-items:center;gap:12px">
            <div class="clock-wrap">
                <div class="clock-time" id="clock">00:00:00</div>
                <div class="clock-date" id="cdate"></div>
            </div>
            <a href="{{ url()->previous() }}" class="btn-back">← Kembali</a>
        </div>
    </div>

    {{-- ════════ ALERT BANNER (hanya tampil jika status darurat / siaga / awas) ════════ --}}
    @if(in_array($ancaman->status, ['darurat','siaga','awas']))
    <div class="alert-banner">
        <div class="alert-dot"></div>
        <span style="color:#fca5a5;font-weight:700">⚠ PERINGATAN DINI AKTIF</span>
        <span style="color:#fc8181;margin-left:6px">
            — {{ $ancaman->nama_ancaman }} terdeteksi
            @if($ancaman->magnitudo) · Magnitudo {{ $ancaman->magnitudo }} @endif
            @if($ancaman->tinggi_gelombang) · Tinggi Gelombang {{ $ancaman->tinggi_gelombang }} @endif
        </span>
        <span style="color:#4a6080;margin-left:auto;font-family:'JetBrains Mono',monospace;font-size:10px">EWS InaTEWS · BMKG ●</span>
    </div>
    @endif

    {{-- ════════ BODY ════════ --}}
    <div class="dash-body">

        {{-- ── ROW 1: STAT CARDS — data dari tabel ancamans ── --}}
        <div class="stat-row">

            <div class="stat-card red">

    <div class="card-head-flex">

        <div>
            <div class="sc-label">⚠ Ancaman Utama</div>
            <div class="sc-value red">{{ $ancaman->nama_ancaman }}</div>
            <div class="sc-sub">
                {{ $ancaman->bencana->nama_bencana ?? '-' }}
            </div>
        </div>

    </div>

    <div class="sc-badges">

        @if($ancaman->magnitudo)
        <span class="badge red">
            🔴 {{ $ancaman->magnitudo }}
        </span>
        @endif

        <span class="badge {{ $ancaman->status === 'darurat' ? 'red' : ($ancaman->status === 'siaga' ? 'orange' : 'green') }}">
            STATUS: {{ strtoupper($ancaman->status) }}
        </span>

    </div>

</div>
            <div class="stat-card orange">
                <div class="sc-label">🌊 Tinggi Gelombang</div>
                <div class="sc-value orange">{{ $ancaman->tinggi_gelombang ?? '-' }}</div>
                <div class="sc-sub">Skenario Paling Buruk</div>
                <div class="sc-badges">
                    @if($skenario)
                    @if($skenario->jarak)
                    <span class="badge orange">Jarak: {{ $skenario->jarak }}</span>
                    @endif
                    @if($skenario->landaan_tsunami)
                    <span class="badge red">Landaan: {{ $skenario->landaan_tsunami }}</span>
                    @endif
                    @endif
                </div>
            </div>

            <div class="stat-card blue">
                <div class="sc-label">👥 Penduduk Terdampak</div>
                <div class="sc-value blue">{{ number_format($ancaman->penduduk_terdampak) }} Jiwa</div>
                <div class="sc-sub">{{ $ancaman->bencana->nama_bencana ?? '' }}</div>
                <div class="sc-badges">
                    <span class="badge blue">± {{ number_format($ancaman->pengungsi) }} Mengungsi</span>
                    @if($totalWilayah['luka_berat'] > 0)
                    <span class="badge orange">{{ number_format($totalWilayah['luka_berat']) }} Luka Berat</span>
                    @endif
                </div>
            </div>

            <div class="stat-card teal">
                <div class="sc-label">📋 Korban Jiwa</div>
                <div class="sc-value teal">{{ number_format($ancaman->korban_jiwa) }} Jiwa</div>
                <div class="sc-sub">Estimasi Korban</div>
                <div class="sc-badges">
                    @if($totalWilayah['hilang'] > 0)
                    <span class="badge orange">{{ number_format($totalWilayah['hilang']) }} Hilang</span>
                    @endif
                    @if($totalWilayah['wna_terdampak'] > 0)
                    <span class="badge gray">{{ number_format($totalWilayah['wna_terdampak']) }} WNA</span>
                    @endif
                </div>
            </div>

        </div>

        {{-- ── ROW 2: PETA + SKENARIO + KRB ── --}}
        <div class="row-3col">

            {{-- Peta Rawan — data dari tabel peta_rawans --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🗺 Peta Daerah Rawan Tsunami</div>
                    <span class="panel-tag">peta_rawans</span>
                </div>
                <div class="panel-body">
                   <a href="{{ route('peta-rawan.show', $ancaman_id) }}"
   class="map-wrap"
   style="display:block;text-decoration:none;position:relative">

    <div id="mini-map"
         style="width:100%;height:185px;border-radius:8px;z-index:1">
    </div>

    <div class="map-overlay" style="pointer-events:none">
        <div class="map-label">
            @if($petaRawans->flatten()->count() > 0)
                🗺 {{ $petaRawans->flatten()->count() }} Titik Rawan
            @else
                🗺 Belum ada data peta
            @endif
        </div>
    </div>

</a>

                    <div class="zone-legend">
                        @if(isset($petaRawans['tinggi']))
                        <div class="zone-item">
                            <div class="zone-dot" style="background:#ef4444"></div> Tinggi ({{ $petaRawans['tinggi']->count() }})
                        </div>
                        @endif
                        @if(isset($petaRawans['sedang']))
                        <div class="zone-item">
                            <div class="zone-dot" style="background:#f97316"></div> Sedang ({{ $petaRawans['sedang']->count() }})
                        </div>
                        @endif
                        @if(isset($petaRawans['rendah']))
                        <div class="zone-item">
                            <div class="zone-dot" style="background:#fbbf24"></div> Rendah ({{ $petaRawans['rendah']->count() }})
                        </div>
                        @endif
                        @if($petaRawans->flatten()->isEmpty())
                        <div class="zone-item" style="color:#4a6080">Belum ada data lokasi</div>
                        @endif
                    </div>
                    <a href="{{ route('peta-rawan.show', $ancaman_id) }}" class="map-action">
    🗺 Buka Peta Interaktif →
</a>
                </div>
            </div>

            {{-- Skenario Kejadian — data dari tabel skenario_kejadians --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">⚡ Skenario Kejadian</div>
                    <span class="panel-tag">skenario_kejadians</span>
                </div>
                <div class="panel-body">
                    @if($skenario)
                    <div style="text-align:center;margin-bottom:10px">
                        <div class="prob-ring">
                            <svg viewBox="0 0 82 82">
                                <circle cx="41" cy="41" r="34" fill="none" stroke="#1e3a5f" stroke-width="7" />
                                <circle cx="41" cy="41" r="34" fill="none" stroke="#f97316" stroke-width="7"
                                    stroke-dasharray="213.6" stroke-dashoffset="53.4" stroke-linecap="round" />
                            </svg>
                            <div class="prob-inner">
                                <div class="prob-pct">75%</div>
                                <div class="prob-sub">Probablitas</div>
                            </div>
                        </div>
                        <div style="font-size:10px;color:#fb923c;font-weight:600">Risiko TINGGI</div>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:3px">
                        @if($skenario->waktu_kejadian)
                        <div class="skenario-row">
                            <span class="skenario-label">Waktu Kejadian</span>
                            <span class="skenario-val red">{{ $skenario->waktu_kejadian }}</span>
                        </div>
                        @endif
                        @if($skenario->lokasi)
                        <div class="skenario-row">
                            <span class="skenario-label">Lokasi</span>
                            <span class="skenario-val">{{ $skenario->lokasi }}</span>
                        </div>
                        @endif
                        @if($skenario->pemicu)
                        <div class="skenario-row">
                            <span class="skenario-label">Pemicu</span>
                            <span class="skenario-val orange">{{ $skenario->pemicu }}</span>
                        </div>
                        @endif
                        @if($skenario->jarak)
                        <div class="skenario-row">
                            <span class="skenario-label">Jarak Episenter</span>
                            <span class="skenario-val">{{ $skenario->jarak }}</span>
                        </div>
                        @endif
                        @if($skenario->landaan_tsunami)
                        <div class="skenario-row">
                            <span class="skenario-label">Landaan Tsunami</span>
                            <span class="skenario-val red">{{ $skenario->landaan_tsunami }}</span>
                        </div>
                        @endif
                        @if($skenario->durasi)
                        <div class="skenario-row">
                            <span class="skenario-label">Durasi Gelombang</span>
                            <span class="skenario-val">{{ $skenario->durasi }}</span>
                        </div>
                        @endif
                        @if($skenario->cakupan_wilayah)
                        <div class="skenario-row">
                            <span class="skenario-label">Cakupan Wilayah</span>
                            <span class="skenario-val">{{ $skenario->cakupan_wilayah }}</span>
                        </div>
                        @endif
                        @if($skenario->peringatan_dini)
                        <div class="skenario-row">
                            <span class="skenario-label">Peringatan Dini</span>
                            <span class="skenario-val orange">{{ $skenario->peringatan_dini }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="time-row">
                        @if($skenario->gelombang_pertama)
                        <div class="time-box">
                            <div class="time-num">{{ $skenario->gelombang_pertama }}</div>
                            <div class="time-unit">Gelombang Pertama</div>
                        </div>
                        @endif
                        @if($skenario->gelombang_lanjutan)
                        <div class="time-box alt">
                            <div class="time-num alt">{{ $skenario->gelombang_lanjutan }}</div>
                            <div class="time-unit">Gelombang Lanjutan</div>
                        </div>
                        @endif
                    </div>

@if($skenario->video_url)

@php

    preg_match(
        '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/',
        $skenario->video_url,
        $match
    );

    $youtubeId = $match[1] ?? null;

@endphp

@if($youtubeId)

<div style="margin-top:10px">

    <div style="
        font-size:10px;
        color:#7aafd4;
        margin-bottom:6px;
        font-weight:600;
        text-transform:uppercase;
        letter-spacing:1px;
    ">
        🎬 Dokumentasi Skenario
    </div>

    <div style="
        border-radius:8px;
        overflow:hidden;
        border:1px solid #1e3a5f;
        background:#091729;
    ">

<iframe
    width="100%"
    height="170"
    src="https://www.youtube.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}"
    title="Video Dokumentasi"
    frameborder="0"
    allow="autoplay; encrypted-media"
    allowfullscreen>
</iframe>

    </div>

</div>

@endif
@endif
                    @else
                    <div class="empty-state">
                        <div class="icon">⚡</div>
                        Belum ada data skenario kejadian.<br>Tambahkan di menu Skenario.
                    </div>
                    @endif
                </div>
            </div>

            {{-- KRB + Komando — data dari peta_rawans & struktur_komandos --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🏘 KRB & Struktur Komando</div>
                    <span class="panel-tag">peta_rawans · struktur_komandos</span>
                </div>
                <div class="panel-body">
                    <div class="section-label">Kawasan Rawan Bencana</div>
                    @foreach(['tinggi' => ['I','tinggi','BAHAYA'], 'sedang' => ['II','sedang','WASPADA'], 'rendah' => ['III','rendah','AMAN']] as $level => [$romawi, $cls, $labelBadge])
                    @if(isset($petaRawans[$level]))
                    <div class="krb-item">
                        <div class="krb-badge {{ $cls }}">{{ $romawi }}</div>
                        <div style="flex:1">
                            <div style="font-size:10px;font-weight:600;color:{{ $cls === 'tinggi' ? '#fca5a5' : ($cls === 'sedang' ? '#fdba74' : '#86efac') }}">
                                KRB {{ ucfirst($level) }} — {{ $petaRawans[$level]->count() }} Lokasi
                            </div>
                            <div style="font-size:9px;color:var(--text-lo)">
                                {{ $petaRawans[$level]->pluck('nama_lokasi')->take(2)->implode(', ') }}
                                {{ $petaRawans[$level]->count() > 2 ? '...' : '' }}
                            </div>
                        </div>
                        <span class="badge {{ $cls === 'tinggi' ? 'red' : ($cls === 'sedang' ? 'orange' : 'green') }}">{{ $labelBadge }}</span>
                    </div>
                    @endif
                    @endforeach
                    @if($petaRawans->flatten()->isEmpty())
                    <div class="empty-state">
                        <div class="icon">🏘</div>Belum ada data KRB.
                    </div>
                    @endif

                    <div style="margin-top:10px" class="section-label">Struktur Komando</div>
                    @if($strukturKomandos->count() > 0)
                    <div class="komando-tree">
                        <div class="komando-top">
                            Komando Tanggap Darurat
                            <div class="komando-top-sub">{{ $ancaman->bencana->nama_bencana ?? '' }}</div>
                        </div>
                        <div class="komando-line"></div>
                        <div class="komando-grid">
                            @foreach($strukturKomandos->take(4) as $sk)
                            <div class="komando-box" title="{{ $sk->tugas }}">
                                {{ $sk->nama_bidang }}
                                @if($sk->pimpinan)
                                <div style="font-size:9px;color:var(--text-lo);margin-top:2px">{{ $sk->pimpinan }}</div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="empty-state">
                        <div class="icon">🏛</div>Belum ada data struktur komando.
                    </div>
                    @endif
                   <a href="{{ route('struktur-komando.show', $ancaman_id) }}" class="map-action" style="margin-top:8px">
    Lihat Struktur Lengkap
</a>
                </div>
            </div>

        </div>

        {{-- ── ROW 3: LOGISTIK + DAMPAK + MONITORING ── --}}
        <div class="row-3col2">

            {{-- Logistik — data dari tabel logistiks --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">📦 Stok Logistik</div>
                    <span class="panel-tag">logistiks</span>
                </div>
                <div class="panel-body">
                    @if($logistiks->count() > 0)
                    @foreach($logistiks as $log)
                    <div class="logistik-item">
                        <div class="logistik-header">
                            <span class="logistik-name">{{ $log->nama_logistik }}</span>
                            <span class="logistik-pct" style="color:{{ $log->status_ketersediaan === 'aman' ? '#22c55e' : ($log->status_ketersediaan === 'menipis' ? '#f97316' : '#ef4444') }}">
                                {{ $log->persentase }}%
                            </span>
                        </div>
                        <div class="prog-track">
                            <div class="prog-fill {{ $log->status_ketersediaan }}" style="width:{{ $log->persentase }}%"></div>
                        </div>
                        <div style="font-size:9px;color:var(--text-lo);margin-top:2px">
                            {{ number_format($log->jumlah) }} {{ $log->satuan }}
                            · <span style="color:{{ $log->status_ketersediaan === 'aman' ? '#4ade80' : ($log->status_ketersediaan === 'menipis' ? '#fb923c' : '#f87171') }}">
                                {{ strtoupper($log->status_ketersediaan) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div class="empty-state">
                        <div class="icon">📦</div>Belum ada data logistik.
                    </div>
                    @endif
                    <a href="{{ route('logistik.index', $ancaman_id) }}" class="map-action" style="margin-top:10px">📦 Kelola Logistik →</a>
                </div>
            </div>

            {{-- Asumsi Dampak + EWS — data dari wilayah_terdampaks, asumsi_dampaks, fasilitas_terdampaks --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">📊 Asumsi Dampak + EWS</div>
                    <span class="panel-tag">wilayah_terdampaks · asumsi_dampaks</span>
                </div>
                <div class="panel-body">
                    <div class="ews-card">
                        <div class="ews-dot"></div>
                        <div>
                            <div class="ews-title">EWS Aktif — InaTEWS BMKG</div>
                            <div class="ews-sub">Status: {{ strtoupper($ancaman->status) }} · Sirine Aktif · Level IV</div>
                        </div>
                    </div>

                    <div class="tab-bar">
                        <button class="tab-btn active" onclick="switchTab(this,'penduduk')">Penduduk</button>
                        <button class="tab-btn" onclick="switchTab(this,'fasilitas')">Fasilitas</button>
                        <button class="tab-btn" onclick="switchTab(this,'asumsi')">Asumsi</button>
                    </div>

                    {{-- TAB: Penduduk — dari wilayah_terdampaks --}}
                    <div id="tab-penduduk" class="tab-panel active">
                        @if($wilayahTerdampaks->count() > 0)
                        <div class="dampak-row">
                            <span class="dampak-label">Total Penduduk Terdampak</span>
                            <span class="dampak-val red">{{ number_format($totalWilayah['jumlah_penduduk']) }}</span>
                        </div>
                        <div class="dampak-row">
                            <span class="dampak-label">Meninggal Dunia</span>
                            <span class="dampak-val red">{{ number_format($totalWilayah['meninggal']) }}</span>
                        </div>
                        <div class="dampak-row">
                            <span class="dampak-label">Mengungsi</span>
                            <span class="dampak-val orange">{{ number_format($totalWilayah['mengungsi']) }}</span>
                        </div>
                        <div class="dampak-row">
                            <span class="dampak-label">Hilang</span>
                            <span class="dampak-val orange">{{ number_format($totalWilayah['hilang']) }}</span>
                        </div>
                        <div class="dampak-row">
                            <span class="dampak-label">Luka Berat</span>
                            <span class="dampak-val orange">{{ number_format($totalWilayah['luka_berat']) }}</span>
                        </div>
                        <div class="dampak-row">
                            <span class="dampak-label">Luka Sedang</span>
                            <span class="dampak-val yellow">{{ number_format($totalWilayah['luka_sedang']) }}</span>
                        </div>
                        <div class="dampak-row">
                            <span class="dampak-label">Luka Ringan</span>
                            <span class="dampak-val yellow">{{ number_format($totalWilayah['luka_ringan']) }}</span>
                        </div>
                        @if($totalWilayah['wna_terdampak'] > 0)
                        <div class="dampak-row">
                            <span class="dampak-label">WNA Terdampak</span>
                            <span class="dampak-val blue">{{ number_format($totalWilayah['wna_terdampak']) }}</span>
                        </div>
                        @endif
                        @else
                        <div class="empty-state">
                            <div class="icon">👥</div>Belum ada data wilayah terdampak.
                        </div>
                        @endif
                    </div>

                    {{-- TAB: Fasilitas — dari fasilitas_terdampaks --}}
                    <div id="tab-fasilitas" class="tab-panel">
                        @if($fasilitasTerdampaks->count() > 0)
                        @foreach($fasilitasTerdampaks as $kategori => $items)
                        @foreach($items as $f)
                        <div class="dampak-row">
                            <span class="dampak-label">{{ $f->kategori }} — {{ $f->nama_wilayah }}</span>
                            <span class="dampak-val orange">{{ number_format($f->jumlah) }} {{ $f->satuan }}</span>
                        </div>
                        @endforeach
                        @endforeach
                        @else
                        <div class="empty-state">
                            <div class="icon">🏥</div>Belum ada data fasilitas terdampak.
                        </div>
                        @endif
                    </div>

                    {{-- TAB: Asumsi — dari asumsi_dampaks --}}
                    <div id="tab-asumsi" class="tab-panel">
                        @if($asumsiDampaks->count() > 0)
                        @foreach($asumsiDampaks as $kat => $items)
                        @foreach($items as $a)
                        <div class="dampak-row">
                            <span class="dampak-label">{{ $a->kategori }}</span>
                            <span class="dampak-val orange" style="font-size:9px;font-family:inherit;font-weight:400;color:var(--text-mid);max-width:60%;text-align:right">{{ $a->deskripsi }}</span>
                        </div>
                        @endforeach
                        @endforeach
                        @else
                        <div class="empty-state">
                            <div class="icon">📊</div>Belum ada data asumsi dampak.
                        </div>
                        @endif
                    </div>

                    <a href="{{ route('wilayah-terdampak.index', $ancaman_id) }}" class="map-action" style="margin-top:8px">📊 Detail Dampak per Wilayah →</a>
                </div>
            </div>

            {{-- Operasi Tanggap Darurat — data dari operasi_tanggap_darurats --}}
            <div class="panel">
    <div class="panel-header">
        <div class="panel-title">📈 Operasi Tanggap Darurat</div>
        <span class="panel-tag">operasi_tanggap_darurats</span>
    </div>

    <div class="panel-body">

        <div class="section-label">Fase Operasi (nama_fase · tindakan)</div>

        @if($operasiTanggapDarurats->count() > 0)
            @foreach($operasiTanggapDarurats as $i => $ops)
                <div class="ops-card">
                    <div class="ops-fase">
                        {{ ['🚨','🚁','🏕','🔄','✅'][$i % 5] }} {{ $ops->nama_fase }}
                    </div>
                    <div class="ops-tindakan">{{ $ops->tindakan }}</div>
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <div class="icon">📋</div>
                Belum ada data fase operasi.
            </div>
        @endif

        <a href="{{ route('operasi.show', $ancaman_id) }}" class="map-action">
            📋 Semua Fase Operasi →
        </a>

    </div>
</div>



        </div>

        {{-- ── ROW 4: EVAKUASI + KOMUNIKASI + ALBUM + DOKUMEN ── --}}
        <div class="row-4col">

            {{-- Titik Evakuasi — data dari titik_evakuasis --}}
            <div class="panel">
    <div class="panel-header">
        <div class="panel-title">🏕 Titik Evakuasi</div>
        <span class="panel-tag">titik_evakuasis</span>
    </div>

    <div class="panel-body">

        {{-- MINI MAP --}}
        <a href="{{ route('titik-evakuasi.show', $ancaman_id) }}"
           class="map-wrap"
           style="display:block;text-decoration:none;position:relative">

            <div id="mini-evakuasi-map"
                 style="width:100%;height:185px;border-radius:8px;z-index:1">
            </div>

            <div class="map-overlay" style="pointer-events:none">
                <div class="map-label">
                    @if($titikEvakuasis->count() > 0)
                        🏕 {{ $titikEvakuasis->count() }} Titik Evakuasi
                    @else
                        🏕 Belum ada data evakuasi
                    @endif
                </div>
            </div>
        </a>

        {{-- STAT --}}
        <div class="evak-stats">
            <div class="evak-stat">
                <div class="evak-num">{{ $jumlahShelterAktif }}</div>
                <div class="evak-label">Shelter Aktif</div>
            </div>
            <div class="evak-stat">
                <div class="evak-num">
                    {{ $totalKapasitasEvakuasi >= 1000 
                        ? number_format($totalKapasitasEvakuasi / 1000, 1) . 'K'
                        : $totalKapasitasEvakuasi }}
                </div>
                <div class="evak-label">Total Kapasitas</div>
            </div>
        </div>

        {{-- LIST --}}
        @if($titikEvakuasis->count() > 0)
            @foreach($titikEvakuasis->take(4) as $evak)
                <div class="evak-item">
                    <span>🏕 {{ $evak->nama_tempat }}</span>
                    <span class="badge green">{{ number_format($evak->kapasitas) }} Jiwa</span>
                </div>
            @endforeach

            @if($titikEvakuasis->count() > 4)
                <div style="font-size:10px;text-align:center;color:#aaa;margin-top:4px">
                    +{{ $titikEvakuasis->count() - 4 }} lainnya
                </div>
            @endif
        @else
            <div class="empty-state">
                <div class="icon">🏕</div>
                Belum ada data titik evakuasi.
            </div>
        @endif

        <a href="{{ route('titik-evakuasi.show', $ancaman_id) }}"
           class="map-action"
           style="margin-top:8px">
            🗺 Buka Peta Interaktif →
        </a>

    </div>
</div>

            {{-- Jaringan Komunikasi — data dari jaringan_komunikasis --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">📡 Jaringan Komunikasi</div>
                    <span class="panel-tag">jaringan_komunikasis</span>
                </div>
                <div class="panel-body">
                    @if($jaringanKomunikasis->count() > 0)
                    @foreach($jaringanKomunikasis as $jk)
                    <div class="jaringan-item">
                        <div class="j-icon">📡</div>
                        <div>
                            <div class="j-name">{{ $jk->jenis_komunikasi }}</div>
                            <div class="j-detail">
                                {{ $jk->nama_instansi }}
                                @if($jk->frekuensi) · {{ $jk->frekuensi }} @endif
                                @if($jk->kontak) · {{ $jk->kontak }} @endif
                            </div>
                            @if($jk->keterangan)
                            <div style="font-size:9px;color:var(--text-lo);margin-top:1px">{{ $jk->keterangan }}</div>
                            @endif
                        </div>
                        <div class="j-status"><span class="j-badge aktif">AKTIF</span></div>
                    </div>
                    @endforeach
                    @else
                    <div class="empty-state">
                        <div class="icon"></div>Belum ada data jaringan komunikasi.
                    </div>
                    @endif
                    <a href="{{ route('jaringan_komunikasi.show', $ancaman_id) }}" class="map-action" style="margin-top:8px">
                        Detail Komunikasi
</a>
                </div>
            </div>

            {{-- Album Peta — data dari album_petas --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🖼 Album Peta</div>
                    <span class="panel-tag">album_petas</span>
                </div>
                <div class="panel-body">
                    @if($albumPetas->count() > 0)
                    <div class="album-grid">
                        @foreach($albumPetas->take(4) as $album)
                        <a href="{{ asset('storage/' . $album->gambar) }}" target="_blank" class="album-card" style="text-decoration:none">
                            <div class="album-thumb">
                                <img src="{{ asset('storage/' . $album->gambar) }}"
                                    alt="{{ $album->judul_peta }}"
                                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                <div style="display:none;font-size:22px;align-items:center;justify-content:center;width:100%;height:100%">🗺</div>
                            </div>
                            <div class="album-label" title="{{ $album->deskripsi }}">{{ $album->judul_peta }}</div>
                        </a>
                        @endforeach
                    </div>
                    @if($albumPetas->count() > 4)
                    <div style="font-size:9px;color:var(--text-lo);text-align:center;margin-top:6px">
                        +{{ $albumPetas->count() - 4 }} peta lainnya
                    </div>
                    @endif
                    @else
                    <div class="empty-state">
                        <div class="icon">🖼</div>Belum ada album peta.<br>Upload di menu Album Peta.
                    </div>
                    @endif
                    <a href="{{ route('album-peta.index', $ancaman_id) }}" class="map-action" style="margin-top:8px">🖼 Kelola Album Peta →</a>
                </div>
            </div>

            {{-- Dokumen — data dari dokumens --}}
            <div class="panel">
    <div class="panel-header">
        <div class="panel-title">🗺 Posko Komando</div>
        <span class="panel-tag">posko_komandos</span>
    </div>

    <div class="panel-body">

        {{-- MINI MAP --}}
        <a href="{{ route('posko-komando.index', $ancaman_id) }}"
           style="display:block;text-decoration:none;position:relative">

            <div id="mini-posko-map"
                 style="height:185px;width:100%;border-radius:8px"></div>

            <div class="map-overlay" style="pointer-events:none">
                <div class="map-label">
                    @if($poskoKomandos->count() > 0)
                        🏢 {{ $poskoKomandos->count() }} Posko Aktif
                    @else
                        🏢 Belum ada posko
                    @endif
                </div>
            </div>
        </a>

        {{-- LIST --}}
        @if($poskoKomandos->count() > 0)
            @foreach($poskoKomandos->take(3) as $posko)
                <div style="font-size:10px;display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #0f2240">
                    <span>{{ $posko->nama_posko }}</span>
                    <span class="badge gray">{{ $posko->jenis_posko }}</span>
                </div>
            @endforeach
        @else
            <div style="font-size:10px;text-align:center;color:#888;padding:6px">
                Belum ada data posko.
            </div>
        @endif

        {{-- ACTION --}}
        <a href="{{ route('posko-komando.show', $ancaman_id) }}" class="map-action">
            🗺 Buka Peta Posko Komando →
        </a>

    </div>
</div>

        </div>

    </div>{{-- end dash-body --}}

    <!-- CUSTOM MODAL ANCAMAN -->
<div class="custom-modal-backdrop" id="modalAncaman">
    <div class="custom-modal-dialog">

        <div class="custom-modal-header">
            <div class="custom-modal-title">🌊 Pilih Ancaman Tsunami</div>
            <button class="custom-modal-close" onclick="tutupModal()">✕</button>
        </div>

        <div class="custom-modal-body">
            <input type="text"
                   id="searchAncaman"
                   placeholder="🔍 Cari ancaman...">

            <div id="listAncaman">
                @foreach($semuaAncaman as $item)
                <a href="{{ route('dashboard.tsunami', $item->id) }}"
                   class="ancaman-item">
                    <div>
                        <div class="fw-bold">{{ $item->nama_ancaman }}</div>
                        <small>{{ $item->bencana->nama_bencana }}</small>
                    </div>
                    <span class="badge badge-danger">{{ strtoupper($item->status) }}</span>
                </a>
                @endforeach
            </div>
        </div>

    </div>
</div>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ── Clock ──
        (function tick() {
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            document.getElementById('clock').textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`;
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            document.getElementById('cdate').textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()} · WIB`;
            setTimeout(tick, 1000);
        })();

        // ── Tabs ──
        function switchTab(btn, panel) {
            const body = btn.closest('.panel-body');
            body.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            body.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            const el = document.getElementById('tab-' + panel);
            if (el) el.classList.add('active');
        }


        const miniMap = L.map('mini-map', {
        zoomControl: false,
        attributionControl: false,
        dragging: false,
        scrollWheelZoom: false,
        doubleClickZoom: false,
        boxZoom: false,
        keyboard: false,
        tap: false,
        touchZoom: false
    }).setView([-0.9471, 100.4172], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: ''
    }).addTo(miniMap);

    @foreach($petaRawans->flatten() as $titik)

        @php
            $warna =
                $titik->level_risiko == 'tinggi' ? '#ef4444' :
                ($titik->level_risiko == 'sedang' ? '#f97316' : '#fbbf24');
        @endphp

        L.circleMarker(
            [
                {{ $titik->latitude ?? '-0.9471' }},
                {{ $titik->longitude ?? '100.4172' }}
            ],
            {
                radius: 7,
                color: '{{ $warna }}',
                fillColor: '{{ $warna }}',
                fillOpacity: 0.9
            }
        ).addTo(miniMap);

    @endforeach

    document.addEventListener("DOMContentLoaded", function () {

    var map = L.map('mini-evakuasi-map').setView([0.5, 101.4], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    @foreach($titikEvakuasis as $evak)
        @if($evak->latitude && $evak->longitude)
            L.marker([{{ $evak->latitude }}, {{ $evak->longitude }}])
                .addTo(map)
                .bindPopup("<b>{{ $evak->nama_tempat }}</b><br>Kapasitas: {{ $evak->kapasitas }} jiwa");
        @endif
    @endforeach

});

document.addEventListener("DOMContentLoaded", function () {

    var map = L.map('mini-posko-map').setView([0.5, 101.4], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // ICON POSKO
    var poskoIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684809.png',
        iconSize: [38, 38],
        iconAnchor: [19, 38],
        popupAnchor: [0, -30]
    });

    @foreach($poskoKomandos as $posko)
        @if($posko->latitude && $posko->longitude)

        L.marker([{{ $posko->latitude }}, {{ $posko->longitude }}], {
            icon: poskoIcon
        })
        .addTo(map)
        .bindPopup(`
            <div style="min-width:200px">
                <h4 style="margin:0">🏢 {{ $posko->nama_posko }}</h4>

                <p style="margin:3px 0">
                    <b>Jenis:</b> {{ $posko->jenis_posko }}
                </p>

                <p style="margin:3px 0">
                    <b>Alamat:</b> {{ $posko->alamat ?? '-' }}
                </p>

                <a href="https://www.google.com/maps?q={{ $posko->latitude }},{{ $posko->longitude }}"
                   target="_blank"
                   style="color:blue;font-size:11px">
                   📍 Buka di Google Maps
                </a>
            </div>
        `);

        @endif
    @endforeach

});

function bukaModal() {
    document.getElementById('modalAncaman').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function tutupModal() {
    document.getElementById('modalAncaman').classList.remove('show');
    document.body.style.overflow = '';
}

// Tutup saat klik backdrop (di luar dialog)
document.getElementById('modalAncaman').addEventListener('click', function(e) {
    if (e.target === this) tutupModal();
});

// Tutup dengan tombol Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') tutupModal();
});

// Pencarian real-time
document.getElementById('searchAncaman').addEventListener('keyup', function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll('.ancaman-item').forEach(item => {
        item.style.display = item.innerText.toLowerCase().includes(value) ? 'flex' : 'none';
    });
});
    </script>
</body>

</html>