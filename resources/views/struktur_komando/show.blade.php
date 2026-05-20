{{-- resources/views/struktur_komando/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Komando — {{ $ancaman->bencana->nama_bencana ?? 'Bencana' }}</title>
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

        html, body { height: 100%; }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--bg-deep);
            color: var(--text-hi);
            font-size: 12px;
            min-height: 100vh;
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

        .dash-title   { font-size: 13px; font-weight: 700; color: var(--text-hi); }
        .dash-subtitle{ font-size: 10px; color: var(--text-lo); margin-top: 1px; }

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
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: border-color .2s;
        }
        .btn-back:hover { border-color: var(--border-hi); }

        /* ── PAGE BODY ── */
        .page-body {
            padding: 20px 24px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ── HERO SECTION ── */
        .hero {
            background: linear-gradient(135deg, #0d1e35 0%, #0a1a2e 60%, #061124 100%);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px 28px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '🏛';
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 80px;
            opacity: .06;
        }

        .hero-label {
            font-size: 9px;
            font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 6px;
        }

        .hero-title {
            font-size: 22px;
            font-weight: 700;
            color: #93c5fd;
            margin-bottom: 4px;
        }

        .hero-sub {
            font-size: 12px;
            color: var(--text-lo);
        }

        .hero-stats {
            display: flex;
            gap: 20px;
            margin-top: 16px;
        }

        .hero-stat {
            background: rgba(9,23,41,.6);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 16px;
            text-align: center;
            min-width: 80px;
        }

        .hero-stat-num {
            font-size: 18px;
            font-weight: 700;
            color: #93c5fd;
            font-family: 'JetBrains Mono', monospace;
        }

        .hero-stat-label {
            font-size: 9px;
            color: var(--text-lo);
            margin-top: 2px;
        }

        /* ── GRID LAYOUT ── */
        .komando-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 16px;
            align-items: start;
        }

        /* ── PANEL ── */
        .panel {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .panel-header {
            background: var(--bg-item);
            border-bottom: 1px solid var(--border);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-title {
            font-size: 10px;
            font-weight: 700;
            color: #7aafd4;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .panel-count {
            font-size: 9px;
            font-family: 'JetBrains Mono', monospace;
            color: var(--text-lo);
        }

        .panel-body { padding: 14px 16px; }

        /* ── ORG TREE ── */
        .tree-root {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 16px 0;
        }

        .tree-top {
            background: linear-gradient(135deg, #1e3a5f, #162d4a);
            border: 2px solid #2563eb;
            border-radius: 10px;
            padding: 10px 20px;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            color: #93c5fd;
            min-width: 220px;
            box-shadow: 0 0 20px rgba(37,99,235,.2);
        }

        .tree-top-sub {
            font-size: 9px;
            color: var(--text-lo);
            font-weight: 400;
            margin-top: 3px;
        }

        .tree-line-v {
            width: 2px;
            height: 20px;
            background: linear-gradient(to bottom, #2563eb, #1a3554);
        }

        .tree-branch {
            display: flex;
            flex-direction: column;
            gap: 6px;
            width: 100%;
            padding: 0 8px;
        }

        .tree-node {
            background: var(--bg-item);
            border: 1px solid var(--border);
            border-left: 3px solid #2563eb;
            border-radius: 8px;
            padding: 10px 12px;
            cursor: pointer;
            transition: border-color .2s, background .2s, transform .15s;
            position: relative;
        }

        .tree-node:hover {
            border-color: #2563eb;
            background: #0f2240;
            transform: translateX(3px);
        }

        .tree-node.active {
            border-color: #38bdf8;
            background: #0c1f3a;
            box-shadow: 0 0 12px rgba(56,189,248,.15);
        }

        .tree-node-name {
            font-size: 11px;
            font-weight: 700;
            color: #7aafd4;
        }

        .tree-node-pimpinan {
            font-size: 10px;
            color: #e8f0fe;
            margin-top: 2px;
        }

        .tree-node-badge {
            position: absolute;
            top: 8px;
            right: 10px;
            font-size: 8px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 10px;
            background: #1e3a5f;
            color: #93c5fd;
            border: 1px solid #1e4976;
            font-family: 'JetBrains Mono', monospace;
        }

        /* ── DETAIL CARD ── */
        .detail-card {
            background: var(--bg-item);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 10px;
            transition: border-color .2s;
        }

        .detail-card:last-child { margin-bottom: 0; }

        .detail-card:hover { border-color: #1e4976; }

        .detail-card-header {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .detail-card-left { display: flex; align-items: center; gap: 10px; }

        .bidang-icon {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, #1e3a5f, #162d4a);
            border: 1px solid var(--border-hi);
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .detail-card-nama {
            font-size: 12px;
            font-weight: 700;
            color: #93c5fd;
        }

        .detail-card-pimpinan {
            font-size: 10px;
            color: var(--text-mid);
            margin-top: 1px;
        }

        .detail-card-body {
            padding: 10px 14px;
        }

        .tugas-label {
            font-size: 9px;
            font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .tugas-text {
            font-size: 11px;
            color: var(--text-mid);
            line-height: 1.6;
        }

        /* ── INDEX NUMBER ── */
        .index-num {
            font-size: 10px;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
            color: var(--text-lo);
            background: var(--bg-item);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 2px 7px;
            flex-shrink: 0;
        }

        /* ── EMPTY ── */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-lo);
        }
        .empty-state .icon { font-size: 36px; margin-bottom: 10px; }
        .empty-state p { font-size: 12px; }

        /* ── ACTION BAR ── */
        .action-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .btn-action {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #7aafd4;
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 11px;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: border-color .2s, background .2s;
        }
        .btn-action:hover { border-color: var(--border-hi); background: #0f2240; }
        .btn-action.primary {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            border-color: #2563eb;
            color: #bfdbfe;
        }
        .btn-action.primary:hover { background: linear-gradient(135deg, #2563eb, #1d4ed8); }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background: #1a3554; border-radius: 10px; }

        /* ICON EMOJIS per bidang */
        .icon-ops    { /* no class needed, inline */ }

        /* responsive */
        @media (max-width: 900px) {
            .komando-layout { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .hero-stats { flex-wrap: wrap; }
            .page-body { padding: 12px 14px; }
        }
    </style>
</head>
<body>

    {{-- ════ TOPBAR ════ --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="logo-shield">🏛</div>
            <div>
                <div class="dash-title">Struktur Komando Tanggap Darurat</div>
                <div class="dash-subtitle">
                    {{ $ancaman->bencana->nama_bencana ?? '-' }} · {{ $ancaman->nama_ancaman }}
                </div>
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:8px">
            <a href="{{ route('dashboard.tsunami', $ancaman_id) }}" class="btn-back">
                ← Dashboard
            </a>
            <a href="{{ url()->previous() }}" class="btn-back">
                ↩ Kembali
            </a>
        </div>
    </div>

    {{-- ════ BODY ════ --}}
    <div class="page-body">

        {{-- ── HERO ── --}}
        <div class="hero">
            <div class="hero-label">📋 Rencana Kontingensi</div>
            <div class="hero-title">Struktur Komando Lengkap</div>
            <div class="hero-sub">
                {{ $ancaman->bencana->nama_bencana ?? '-' }} — {{ $ancaman->nama_ancaman }}
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-num">{{ $strukturKomandos->count() }}</div>
                    <div class="hero-stat-label">Total Bidang</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num">
                        {{ $strukturKomandos->whereNotNull('pimpinan')->count() }}
                    </div>
                    <div class="hero-stat-label">Sudah Ada Pimpinan</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num">
                        {{ $strukturKomandos->whereNotNull('tugas')->count() }}
                    </div>
                    <div class="hero-stat-label">Tugas Terdefinisi</div>
                </div>
            </div>
        </div>

        {{-- ── MAIN LAYOUT ── --}}
        <div class="komando-layout">

            {{-- ── TREE (kiri) ── --}}
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">🌲 Bagan Organisasi</span>
                    <span class="panel-count">{{ $strukturKomandos->count() }} Bidang</span>
                </div>
                <div class="panel-body">
                    <div class="tree-root">
                        <div class="tree-top">
                            Komando Tanggap Darurat
                            <div class="tree-top-sub">
                                {{ $ancaman->bencana->nama_bencana ?? '-' }}
                            </div>
                        </div>
                        <div class="tree-line-v"></div>

                        @if($strukturKomandos->count() > 0)
                        <div class="tree-branch">
                            @foreach($strukturKomandos as $i => $sk)
                            <div class="tree-node"
                                 onclick="scrollToCard('card-{{ $sk->id }}')"
                                 id="node-{{ $sk->id }}">
                                <div class="tree-node-badge">#{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="tree-node-name">{{ $sk->nama_bidang }}</div>
                                @if($sk->pimpinan)
                                <div class="tree-node-pimpinan">👤 {{ $sk->pimpinan }}</div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="empty-state" style="padding:20px 10px">
                            <div class="icon">🏛</div>
                            <p>Belum ada bidang</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ── DETAIL CARDS (kanan) ── --}}
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">📄 Detail Setiap Bidang</span>
                    <span class="panel-count">struktur_komandos</span>
                </div>
                <div class="panel-body">

                    @if($strukturKomandos->count() > 0)

                        @php
                            $icons = ['🚨','📡','🚁','🏕','🚑','🔧','📋','🏛','⚡','🛡'];
                        @endphp

                        @foreach($strukturKomandos as $i => $sk)
                        <div class="detail-card" id="card-{{ $sk->id }}">

                            <div class="detail-card-header">
                                <div class="detail-card-left">
                                    <div class="bidang-icon">
                                        {{ $icons[$i % count($icons)] }}
                                    </div>
                                    <div>
                                        <div class="detail-card-nama">{{ $sk->nama_bidang }}</div>
                                        @if($sk->pimpinan)
                                        <div class="detail-card-pimpinan">👤 {{ $sk->pimpinan }}</div>
                                        @else
                                        <div class="detail-card-pimpinan" style="color:var(--text-lo);font-style:italic">
                                            Pimpinan belum ditentukan
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($sk->tugas)
                            <div class="detail-card-body">
                                <div class="tugas-label">Tugas & Tanggung Jawab</div>
                                <div class="tugas-text">{{ $sk->tugas }}</div>
                            </div>
                            @else
                            <div class="detail-card-body">
                                <div class="tugas-label">Tugas & Tanggung Jawab</div>
                                <div class="tugas-text" style="color:var(--text-lo);font-style:italic">
                                    Belum ada deskripsi tugas.
                                </div>
                            </div>
                            @endif

                        </div>
                        @endforeach

                    @else
                        <div class="empty-state">
                            <div class="icon">🏛</div>
                            <p>Belum ada data struktur komando untuk ancaman ini.</p>
                            <a href="{{ route('struktur-komando.create') }}"
                               style="display:inline-block;margin-top:12px;
                                      background:linear-gradient(135deg,#1d4ed8,#1e40af);
                                      border:1px solid #2563eb;color:#bfdbfe;
                                      padding:7px 16px;border-radius:7px;
                                      text-decoration:none;font-size:11px">
                                ＋ Tambah Bidang Pertama
                            </a>
                        </div>
                    @endif

                </div>
            </div>

        </div>{{-- end komando-layout --}}

    </div>{{-- end page-body --}}

    <script>
        function scrollToCard(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.style.borderColor = '#38bdf8';
            setTimeout(() => { el.style.borderColor = ''; }, 1500);
        }
    </script>

</body>
</html>