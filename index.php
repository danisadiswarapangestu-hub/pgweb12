<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM kdkmp_temanggung ORDER BY id ASC";
$result = $conn->query($sql);
$data_kdkmp = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Normalisasi jika kolom latitude (110.xxx) dan longitude (-7.xxx) tertukar di database
        $lat = (float) $row["latitude"];
        $lng = (float) $row["longitude"];
        if (abs($lat) > 90 && abs($lng) <= 90) {
            $temp = $lat;
            $lat = $lng;
            $lng = $temp;
        }
        $row["lat_fix"] = $lat;
        $row["lng_fix"] = $lng;
        $data_kdkmp[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebGIS Sebaran KDKMP Kabupaten Temanggung</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #2c3e50;
        }

        /* Peta Full Width di Bagian Atas */
        #map {
            width: 100%;
            height: 58vh;
            min-height: 430px;
            border-bottom: 2px solid #dce1e7;
        }

        /* Kotak Legenda Mengambang di Kiri */
        .legend-control {
            background: rgba(255, 255, 255, 0.96);
            padding: 12px 14px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
            max-width: 240px;
            max-height: 270px;
            overflow-y: auto;
            font-size: 12px;
            line-height: 1.5;
        }
        .legend-title {
            font-weight: 700;
            font-size: 12.5px;
            color: #1e293b;
            margin: 8px 0 4px 0;
        }
        .legend-title:first-child {
            margin-top: 0;
        }
        .legend-control img {
            display: block;
            max-width: 100%;
            height: auto;
        }

        /* Styling Popup Detail Informasi */
        .leaflet-popup-content {
            margin: 12px 14px;
            min-width: 250px;
        }
        .popup-header {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            padding-bottom: 6px;
            margin-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .popup-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .popup-table td {
            padding: 4px 2px;
            vertical-align: top;
        }
        .popup-label {
            font-weight: 600;
            color: #475569;
            width: 85px;
        }
        .popup-colon {
            width: 10px;
            color: #475569;
        }

        /* Container Tabel Atribut di Bawah */
        .table-section {
            max-width: 1200px;
            margin: 24px auto 40px auto;
            padding: 0 20px;
        }
        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin: 0 0 4px 0;
            color: #1e293b;
        }
        .section-subtitle {
            font-size: 13px;
            color: #64748b;
            margin: 0 0 14px 0;
        }
        .table-wrapper {
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }
        table.attr-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        table.attr-table thead {
            background-color: #2c3e50;
            color: #ffffff;
        }
        table.attr-table th {
            padding: 12px 14px;
            text-align: left;
            font-weight: 600;
        }
        table.attr-table td {
            padding: 11px 14px;
            border-bottom: 1px solid #eef2f6;
        }
        table.attr-table tbody tr {
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        table.attr-table tbody tr:hover {
            background-color: #f1f5f9;
        }
        table.attr-table tbody tr.active-row {
            background-color: #e8f3ff;
        }
    </style>
</head>
<body>

    <div id="map"></div>

    <div class="table-section">
        <h2 class="section-title">Data Atribut Sebaran KDKMP Kabupaten Temanggung</h2>
        <p class="section-subtitle">
            Klik pada salah satu titik di peta atau klik baris pada tabel di bawah untuk melihat detail lokasi KDKMP.
        </p>

        <div class="table-wrapper">
            <table class="attr-table" id="attrTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama KDKMP</th>
                        <th>Kecamatan</th>
                        <th>Kabupaten</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data_kdkmp)): ?>
                        <?php foreach ($data_kdkmp as $index => $row): ?>
                            <tr data-index="<?= $index ?>">
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row["nama_kdkmp"]) ?></td>
                                <td><?= htmlspecialchars($row["kecamatan"]) ?></td>
                                <td><?= htmlspecialchars($row["kabupaten"]) ?></td>
                                <td><?= htmlspecialchars($row["lat_fix"]) ?></td>
                                <td><?= htmlspecialchars($row["lng_fix"]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #64748b;">Tidak ada data KDKMP.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var map = L.map('map').setView([-7.295, 110.13], 12);

            // 1. Basemap
            var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            var esriImagery = L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                { attribution: 'Esri, Maxar, Earthstar Geographics' }
            );

            // 2. Layer WMS dari GeoServer
            var geoserverUrl = 'http://localhost:8080/geoserver/pgweb/wms';

            var wmsBatas = L.tileLayer.wms(geoserverUrl, {
                layers: 'pgweb:ADMINISTRASIDESA_AR_25K',
                format: 'image/png',
                transparent: true,
                version: '1.1.0',
                zIndex: 2
            }).addTo(map);

            var wmsJalan = L.tileLayer.wms(geoserverUrl, {
                layers: 'pgweb:JALAN_LN_25K',
                format: 'image/png',
                transparent: true,
                version: '1.1.0',
                zIndex: 3
            }).addTo(map);

            var wmsTitik = L.tileLayer.wms(geoserverUrl, {
                layers: 'pgweb:kdkmp_temanggung',
                format: 'image/png',
                transparent: true,
                version: '1.1.0',
                zIndex: 4
            }).addTo(map);

            // 3. Layer Marker Interaktif dari MySQL
            var mysqlPointLayer = L.layerGroup().addTo(map);

            var baseMaps = {
                'OpenStreetMap': osm,
                'Esri World Imagery': esriImagery
            };

            var overlayMaps = {
                'Batas Administrasi Desa (GeoServer)': wmsBatas,
                'Jaringan Jalan (GeoServer)': wmsJalan,
                'Titik KDKMP (GeoServer)': wmsTitik,
                'Titik KDKMP Interaktif (MySQL)': mysqlPointLayer
            };

            L.control.layers(baseMaps, overlayMaps, { position: 'topright' }).addTo(map);

            // 4. Legenda Mengambang di Kiri (diambil langsung dari GeoServer GetLegendGraphic)
            var legend = L.control({ position: 'bottomleft' });
            legend.onAdd = function () {
                var div = L.DomUtil.create('div', 'legend-control');
                var legendBase = geoserverUrl + '?REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=';

                div.innerHTML =
                    div.innerHTML =
                    div.innerHTML =
                    '<div class="legend-title">Titik KDKMP Temanggung</div>' +
                    '<div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">' +
                    '  <span style="width:12px; height:12px; border-radius:50%; background:#e11d48; border:1.5px solid #1e293b; display:inline-block;"></span>' +
                    '  <span>Lokasi KDKMP</span>' +
                    '</div>' +
                    '<div class="legend-title">Jaringan Jalan</div>' +
                    '<img src="' + legendBase + 'pgweb:JALAN_LN_25K" alt="Legenda Jalan">' +
                    '<div class="legend-title">Batas Administrasi Desa</div>' +
                    '<img src="' + legendBase + 'pgweb:ADMINISTRASIDESA_AR_25K" alt="Legenda Batas">';

                L.DomEvent.disableScrollPropagation(div);
                return div;
            };
            legend.addTo(map);

            // 5. Render Titik & Hubungkan dengan Tabel
            var locations = <?php echo json_encode($data_kdkmp, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
            var markers = [];
            var validCoords = [];

            function highlightRow(idx) {
                document.querySelectorAll('#attrTable tbody tr').forEach(function (tr) {
                    tr.classList.remove('active-row');
                });
                var activeTr = document.querySelector('#attrTable tbody tr[data-index="' + idx + '"]');
                if (activeTr) {
                    activeTr.classList.add('active-row');
                }
            }

            locations.forEach(function (item, idx) {
                var lat = parseFloat(item.lat_fix);
                var lng = parseFloat(item.lng_fix);

                if (!isNaN(lat) && !isNaN(lng) && Math.abs(lat) <= 90 && Math.abs(lng) <= 180) {
                    validCoords.push([lat, lng]);

                    var marker = L.circleMarker([lat, lng], {
                        radius: 7,
                        fillColor: '#e11d48',
                        color: '#1e293b',
                        weight: 1.5,
                        opacity: 1,
                        fillOpacity: 0.9
                    }).addTo(mysqlPointLayer);

                    var popupHtml =
                        '<div class="popup-header">Detail Informasi KDKMP</div>' +
                        '<table class="popup-table">' +
                        '<tr><td class="popup-label">Nama</td><td class="popup-colon">:</td><td>' + (item.nama_kdkmp || '-') + '</td></tr>' +
                        '<tr><td class="popup-label">Kecamatan</td><td class="popup-colon">:</td><td>' + (item.kecamatan || '-') + '</td></tr>' +
                        '<tr><td class="popup-label">Kabupaten</td><td class="popup-colon">:</td><td>' + (item.kabupaten || '-') + '</td></tr>' +
                        '<tr><td class="popup-label">Koordinat</td><td class="popup-colon">:</td><td>' + lat + ', ' + lng + '</td></tr>' +
                        '</table>';

                    marker.bindPopup(popupHtml);
                    marker.on('click', function () {
                        highlightRow(idx);
                    });

                    markers[idx] = marker;
                }
            });

            if (validCoords.length > 0) {
                map.fitBounds(L.latLngBounds(validCoords).pad(0.25));
            }

            // Klik baris tabel -> fokus peta & buka popup
            document.querySelectorAll('#attrTable tbody tr[data-index]').forEach(function (row) {
                row.addEventListener('click', function () {
                    var idx = parseInt(this.getAttribute('data-index'), 10);
                    var marker = markers[idx];
                    if (marker) {
                        highlightRow(idx);
                        map.flyTo(marker.getLatLng(), 15, { duration: 0.8 });
                        marker.openPopup();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            });
        });
    </script>
</body>
</html>