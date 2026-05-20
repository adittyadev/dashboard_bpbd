{{-- resources/views/operasi_tanggap_darurat/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operasi Tanggap Darurat — {{ $ancaman->bencana->nama_bencana ?? 'Bencana' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-deep:   #060d18;
            --bg-dark:   #0a1628;
            --bg-panel:  #0d1e35;
            --bg-card:   #0f2240;
            --bg-item:   #091729;
            --border:    #1a3554;
            --border-hi: #2563eb;
            --text-hi:   #e8f0fe;
            --text-mid:  #94a3b8;
            --text-lo:   #4a6080;
        }

        html, body { min-height: 100%; }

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
            box-shadow: 0 2px 20px rgba(0,0,0,.5);
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }

        .logo-shield {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #1d4ed8, #0e3a8a);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 12px rgba(37,99,235,.4);
            flex-shrink: 0;
        }

        .dash-title   { font-size: 13px; font-weight: 700; }
        .dash-subtitle{ font-size: 10px; color: var(--text-lo); margin-top: 1px; }

        .btn-back {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #7aafd4;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 11px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: border-color .2s;
        }
        .btn-back:hover { border-color: var(--border-hi); }

        /* ── PAGE BODY ── */
        .page-body {
            padding: 20px 24px;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, #0d1e35, #0a1a2e 60%, #061124);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px 28px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '📋';
            position: absolute;
            right: 24px; top: 50%;
            transform: translateY(-50%);
            font-size: 80px;
            opacity: .05;
        }

        .hero-label {
            font-size: 9px; font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 6px;
        }

        .hero-title {
            font-size: 22px; font-weight: 700;
            color: #93c5fd;
            margin-bottom: 4px;
        }

        .hero-sub { font-size: 12px; color: var(--text-lo); }

        .hero-stats {
            display: flex;
            gap: 14px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .hero-stat {
            background: rgba(9,23,41,.6);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 18px;
            text-align: center;
            min-width: 80px;
        }

        .hero-stat-num {
            font-size: 20px; font-weight: 700;
            color: #93c5fd;
            font-family: 'JetBrains Mono', monospace;
        }

        .hero-stat-label { font-size: 9px; color: var(--text-lo); margin-top: 2px; }

        /* ── ACTION BAR ── */
        .action-bar {
            display: flex; gap: 8px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .btn-action {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #7aafd4;
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 11px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: 'Space Grotesk', sans-serif;
            transition: border-color .2s, background .2s;
            cursor: pointer;
        }
        .btn-action:hover { border-color: var(--border-hi); background: #0f2240; }
        .btn-action.primary {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            border-color: #2563eb;
            color: #bfdbfe;
        }
        .btn-action.primary:hover { background: linear-gradient(135deg, #2563eb, #1d4ed8); }

        /* ── TIMELINE LAYOUT ── */
        .timeline {
            position: relative;
            padding-left: 36px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 14px;
            top: 0; bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, #2563eb 0%, #1a3554 80%, transparent 100%);
        }

        /* ── FASE CARD ── */
        .fase-card {
            position: relative;
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 14px;
            overflow: hidden;
            transition: border-color .2s, transform .15s;
        }

        .fase-card:last-child { margin-bottom: 0; }

        .fase-card:hover {
            border-color: #1e4976;
            transform: translateX(3px);
        }

        /* dot di timeline */
        .fase-card::before {
            content: '';
            position: absolute;
            left: -29px;
            top: 22px;
            width: 12px; height: 12px;
            background: #2563eb;
            border: 2px solid #0d1e35;
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(37,99,235,.5);
        }

        .fase-header {
            background: var(--bg-item);
            border-bottom: 1px solid var(--border);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .fase-header-left { display: flex; align-items: center; gap: 12px; }

        .fase-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .fase-icon.merah  { background: #450a0a; border: 1px solid #7f1d1d; }
        .fase-icon.orange { background: #431407; border: 1px solid #7c2d12; }
        .fase-icon.biru   { background: #1e3a5f; border: 1px solid #1e4976; }
        .fase-icon.hijau  { background: #052e16; border: 1px solid #166534; }
        .fase-icon.ungu   { background: #2e1065; border: 1px solid #4c1d95; }

        .fase-nama {
            font-size: 13px; font-weight: 700;
            color: #93c5fd;
        }

        .fase-nomor {
            font-size: 9px;
            color: var(--text-lo);
            font-family: 'JetBrains Mono', monospace;
            margin-top: 2px;
        }

        .fase-actions {
            display: flex; gap: 6px;
            flex-shrink: 0;
        }

        .btn-sm {
            font-size: 10px;
            padding: 4px 10px;
            border-radius: 5px;
            border: 1px solid var(--border);
            color: #7aafd4;
            background: var(--bg-card);
            cursor: pointer;
            text-decoration: none;
            font-family: 'Space Grotesk', sans-serif;
            transition: border-color .2s;
        }
        .btn-sm:hover { border-color: var(--border-hi); }
        .btn-sm.danger { color: #f87171; border-color: #450a0a; background: var(--bg-item); }
        .btn-sm.danger:hover { border-color: #dc2626; }

        .fase-body {
            padding: 14px 16px;
        }

        .tindakan-label {
            font-size: 9px; font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 6px;
        }

        .tindakan-text {
            font-size: 12px;
            color: var(--text-mid);
            line-height: 1.7;
            white-space: pre-line;
        }

        /* ── EMPTY ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-lo);
        }
        .empty-state .icon { font-size: 40px; margin-bottom: 12px; }
        .empty-state p { font-size: 13px; margin-bottom: 16px; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background: #1a3554; border-radius: 10px; }

        @media (max-width: 640px) {
            .page-body { padding: 12px 14px; }
            .timeline { padding-left: 26px; }
        }
    </style>
</head>
<body>

    {{-- ════ TOPBAR ════ --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="logo-shield">📋</div>
            <div>
                <div class="dash-title">Operasi Tanggap Darurat</div>
                <div class="dash-subtitle">
                    {{ $ancaman->bencana->nama_bencana ?? '-' }} · {{ $ancaman->nama_ancaman }}
                </div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px">
            <a href="{{ route('dashboard.tsunami', $ancaman_id) }}" class="btn-back">← Dashboard</a>
            <a href="{{ url()->previous() }}" class="btn-back">↩ Kembali</a>
        </div>
    </div>

    {{-- ════ BODY ════ --}}
    <div class="page-body">

        {{-- ── HERO ── --}}
        <div class="hero">
            <div class="hero-label">📋 Rencana Kontingensi</div>
            <div class="hero-title">Fase Operasi Tanggap Darurat</div>
            <div class="hero-sub">
                {{ $ancaman->bencana->nama_bencana ?? '-' }} — {{ $ancaman->nama_ancaman }}
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-num">{{ $operasiList->count() }}</div>
                    <div class="hero-stat-label">Total Fase</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num">
                        {{ $operasiList->whereNotNull('tindakan')->where('tindakan','!=','')->count() }}
                    </div>
                    <div class="hero-stat-label">Tindakan Terdefinisi</div>
                </div>
            </div>
        </div>

        {{-- ── TIMELINE ── --}}
        @if($operasiList->count() > 0)

            @php
                $icons  = ['🚨','🚁','🏕','🔄','✅','📡','🔧','🏛','⚡','🛡'];
                $warna  = ['merah','orange','biru','hijau','ungu','merah','biru','orange','hijau','ungu'];
            @endphp

            <div class="timeline">
                @foreach($operasiList as $i => $ops)

                <div class="fase-card" id="fase-{{ $ops->id }}">

                    <div class="fase-header">
                        <div class="fase-header-left">
                            <div class="fase-icon {{ $warna[$i % count($warna)] }}">
                                {{ $icons[$i % count($icons)] }}
                            </div>
                            <div>
                                <div class="fase-nama">{{ $ops->nama_fase }}</div>
                                <div class="fase-nomor">
                                    FASE #{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="fase-body">
                        <div class="tindakan-label">Tindakan & Prosedur</div>
                        @if($ops->tindakan)
                            <div class="tindakan-text">{{ $ops->tindakan }}</div>
                        @else
                            <div class="tindakan-text" style="color:var(--text-lo);font-style:italic">
                                Belum ada deskripsi tindakan.
                            </div>
                        @endif
                    </div>

                </div>

                @endforeach
            </div>

        @else

            <div class="empty-state">
                <div class="icon">📋</div>
                <p>Belum ada fase operasi untuk ancaman ini.</p>
                <a href="{{ route('operasi.create') }}"
                   style="display:inline-block;
                          background:linear-gradient(135deg,#1d4ed8,#1e40af);
                          border:1px solid #2563eb;color:#bfdbfe;
                          padding:8px 18px;border-radius:8px;
                          text-decoration:none;font-size:12px">
                    ＋ Tambah Fase Pertama
                </a>
            </div>

        @endif

    </div>

</body>
</html>