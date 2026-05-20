<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Interaktif Tsunami</title>

    <link rel="stylesheet"
        href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        body{
            margin:0;
            background:#081220;
            color:white;
            font-family:Arial;
        }

        #map{
            width:100%;
            height:100vh;
        }

        .topbar{
            position:absolute;
            top:15px;
            left:15px;
            z-index:1000;
            background:#0f2240;
            padding:10px 15px;
            border-radius:8px;
            border:1px solid #2563eb;
        }

        .btn{
            display:inline-block;
            margin-top:8px;
            color:#93c5fd;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="topbar">
    <h3>Peta Rawan Tsunami</h3>
    <div>{{ $ancaman->nama_ancaman }}</div>

    <a href="{{ url()->previous() }}" class="btn">
        ← Kembali Dashboard
    </a>
</div>

<div id="map"></div>

<script>

    const map = L.map('map').setView([-0.9471, 100.4172], 8);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    @foreach($petaRawans as $lokasi)

        L.circleMarker([
            {{ $lokasi->latitude }},
            {{ $lokasi->longitude }}
        ],{
            radius:10,
            color:'{{ $lokasi->warna_marker ?? "#ef4444" }}',
            fillOpacity:0.8
        })
        .addTo(map)
        .bindPopup(`
            <b>{{ $lokasi->nama_lokasi }}</b><br>
            Risiko: {{ strtoupper($lokasi->level_risiko) }}
        `);

    @endforeach

</script>

</body>
</html>