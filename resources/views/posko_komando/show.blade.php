<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Posko Komando</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .header {
            background: #1f2937;
            color: white;
            padding: 15px 20px;
            font-size: 18px;
        }

        .card {
            margin: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        #map-posko {
            height: 650px;
            width: 100%;
        }
    </style>
</head>

<body>

<div class="header">
    🗺 Peta Detail Posko Komando
</div>

<div class="card">
    <div id="map-posko"></div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // MAP INIT
    var map = L.map('map-posko').setView([0.5, 101.4], 10);

    // TILE LAYER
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

    var bounds = [];

    // MARKER DATA (DARI LARAVEL)
    @foreach($poskoKomando as $posko)
        @if(!empty($posko->latitude) && !empty($posko->longitude))

        var marker = L.marker(
            [{{ $posko->latitude }}, {{ $posko->longitude }}],
            { icon: poskoIcon }
        ).addTo(map);

        marker.bindPopup(`
            <div style="min-width:220px">
                <h3 style="margin:0 0 5px 0">🏢 {{ $posko->nama_posko }}</h3>

                <p style="margin:3px 0">
                    <b>Jenis:</b> {{ $posko->jenis_posko ?? '-' }}
                </p>

                <p style="margin:3px 0">
                    <b>Alamat:</b> {{ $posko->alamat ?? '-' }}
                </p>

                <a href="https://www.google.com/maps?q={{ $posko->latitude }},{{ $posko->longitude }}"
                   target="_blank"
                   style="color:blue;font-size:12px">
                   📍 Buka di Google Maps
                </a>
            </div>
        `);

        bounds.push([{{ $posko->latitude }}, {{ $posko->longitude }}]);

        @endif
    @endforeach

    // AUTO FIT MAP
    if(bounds.length > 0){
        map.fitBounds(bounds);
    }

});
</script>

</body>
</html>