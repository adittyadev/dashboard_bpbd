<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Titik Evakuasi</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .card {
            margin: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
        }

        .card-header {
            padding: 15px;
            background: #1f2937;
            color: white;
        }

        .card-body {
            padding: 0;
        }

        #map-evakuasi {
            height: 600px;
            width: 100%;
        }
    </style>
</head>

<body>

<div class="card">
    <div class="card-header">
        <h3>Peta Interaktif Titik Evakuasi</h3>
    </div>

    <div class="card-body">
        <div id="map-evakuasi"></div>
    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- Leaflet JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    var map = L.map('map-evakuasi').setView([0.5, 101.4], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // ICON EVAKUASI
    var evakuasiIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
        iconSize: [38, 38],
        iconAnchor: [19, 38],
        popupAnchor: [0, -30]
    });

    // DATA MARKER
    @foreach($titikEvakuasi as $evak)
        @if($evak->latitude && $evak->longitude)

            L.marker([{{ $evak->latitude }}, {{ $evak->longitude }}], {
                icon: evakuasiIcon
            })
            .addTo(map)
            .bindPopup(`
                <div style="min-width:200px">
                    <h4 style="margin:0 0 5px 0;">🏕 {{ $evak->nama_tempat }}</h4>

                    <p style="margin:2px 0;">
                        <b>📦 Kapasitas:</b> {{ number_format($evak->kapasitas) }} jiwa
                    </p>

                    <p style="margin:2px 0;">
                        <b>📍 Alamat:</b> {{ $evak->alamat ?? 'Tidak tersedia' }}
                    </p>

                    <p style="margin:2px 0;">
                        <b>📌 Status:</b>
                        <span style="
                            padding:2px 6px;
                            border-radius:5px;
                            color:white;
                            background: {{ $evak->status == 'aktif' ? '#22c55e' : '#ef4444' }};
                        ">
                            {{ strtoupper($evak->status) }}
                        </span>
                    </p>
                </div>
            `);

        @endif
    @endforeach

});
</script>

</body>
</html>