<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Mapa Interactivo | Creando Vida - Unión CBTA 35</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            forced-color-adjust: none !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        html, body {
            background-color: #ffffff !important;
            color: #000000 !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }
        a { text-decoration: none; }

        /* BARRA SUPERIOR VERDE SÓLIDA CON LETRAS NEGRAS (NO SE MUEVE AL BAJAR) */
        .navbar {
            background-color: #4ade80 !important;
            border-bottom: 4px solid #15803d;
            position: static;
            width: 100%;
        }
        .nav-container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 46px; height: 46px;
            background-color: #15803d;
            color: #ffffff;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; font-weight: bold;
        }
        .brand-title { font-size: 20px; font-weight: 900; color: #000000 !important; display: block; }
        .brand-sub { font-size: 12px; font-weight: 800; color: #052e16 !important; }

        .nav-links { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; font-size: 13px; font-weight: 900; text-transform: uppercase; }
        .nav-links a {
            color: #000000 !important;
            background-color: #bbf7d0 !important;
            padding: 8px 14px;
            border-radius: 8px;
            border: 2px solid #15803d;
            transition: 0.2s;
        }
        .nav-links a:hover, .nav-links a.activo {
            background-color: #15803d !important;
            color: #ffffff !important;
        }
        .user-badge {
            background-color: #ffffff !important;
            color: #000000 !important;
            border: 2px solid #15803d;
            padding: 8px 14px;
            border-radius: 999px;
            font-weight: 900;
            font-size: 12px;
        }

        /* ENCABEZADO DE SECCIÓN */
        .page-header {
            background-color: #dcfce7 !important;
            border-bottom: 4px solid #22c55e;
            padding: 36px 24px;
        }
        .container { max-width: 1240px; margin: 0 auto; }
        .pill {
            display: inline-block;
            background-color: #4ade80 !important;
            color: #000000 !important;
            border: 2px solid #15803d;
            font-size: 12px;
            font-weight: 900;
            padding: 6px 14px;
            border-radius: 999px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .page-header h1 { font-size: 34px; font-weight: 900; color: #000000 !important; margin-bottom: 8px; }
        .page-header p { font-size: 15px; color: #000000 !important; max-width: 800px; }

        /* CONTENIDO PRINCIPAL */
        .section { background-color: #ffffff !important; padding: 40px 24px; }

        /* GRID DEL MAPA Y PANEL LATERAL */
        .map-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 36px;
            align-items: stretch;
        }
        @media (max-width: 900px) {
            .map-layout { grid-template-columns: 1fr; }
        }
        .map-card {
            background-color: #dcfce7 !important;
            border: 3px solid #16a34a;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 460px;
        }
        .map-card-top {
            background-color: #4ade80 !important;
            border-bottom: 3px solid #15803d;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-weight: 900;
            font-size: 14px;
            color: #000000 !important;
        }
        #mapa-reforestacion {
            width: 100%;
            flex: 1;
            min-height: 420px;
            z-index: 1;
        }

        /* PANEL LATERAL DE SEDE CBTa 35 */
        .zones-panel {
            background-color: #f0fdf4 !important;
            border: 3px solid #22c55e;
            border-radius: 20px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }
        .zones-panel h2 { font-size: 20px; font-weight: 900; color: #000000 !important; margin-bottom: 10px; }
        .zone-item {
            background-color: #dcfce7 !important;
            border: 2px solid #16a34a;
            border-left: 8px solid #15803d;
            border-radius: 14px;
            padding: 18px;
            cursor: pointer;
            transition: 0.2s;
        }
        .zone-item:hover { background-color: #bbf7d0 !important; }
        .zone-badge {
            display: inline-block;
            background-color: #4ade80 !important;
            color: #000000 !important;
            border: 1px solid #14532d;
            font-size: 11px;
            font-weight: 900;
            padding: 3px 10px;
            border-radius: 999px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .zone-item h3 { font-size: 18px; font-weight: 900; color: #000000 !important; margin-bottom: 6px; }
        .zone-item p { font-size: 14px; color: #000000 !important; margin-bottom: 12px; }
        .zone-stats { display: flex; flex-direction: column; gap: 6px; font-size: 13px; font-weight: 900; color: #000000 !important; }

        .tip-box {
            background-color: #bbf7d0 !important;
            border: 2px solid #15803d;
            border-radius: 14px;
            padding: 16px;
            font-size: 13px;
            color: #000000 !important;
        }

        /* FORMULARIO PARA AGREGAR NUEVO PUNTO EN EL MAPA */
        .add-point-box {
            background-color: #dcfce7 !important;
            border: 3px solid #16a34a;
            border-radius: 20px;
            padding: 28px;
        }
        .add-point-box h2 { font-size: 22px; font-weight: 900; color: #000000 !important; margin-bottom: 8px; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-top: 16px;
        }
        .form-group label { display: block; font-size: 12px; font-weight: 900; text-transform: uppercase; margin-bottom: 6px; color: #000000 !important; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #15803d;
            border-radius: 10px;
            background-color: #ffffff !important;
            color: #000000 !important;
            font-weight: 700;
        }
        .btn-add {
            background-color: #22c55e !important;
            color: #000000 !important;
            border: 2px solid #14532d;
            font-weight: 900;
            font-size: 13px;
            text-transform: uppercase;
            padding: 12px 22px;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 16px;
        }
        .btn-add:hover { background-color: #4ade80 !important; }

        /* FOOTER */
        .footer {
            background-color: #4ade80 !important;
            border-top: 4px solid #15803d;
            text-align: center;
            padding: 28px 20px;
            font-size: 13px;
            color: #000000 !important;
            font-weight: 700;
        }
        .footer strong { color: #000000 !important; font-size: 16px; font-weight: 900; display: block; margin-bottom: 4px; }
    </style>
</head>
<body>

    <!-- BARRA DE NAVEGACIÓN -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ route('inicio') }}" class="brand">
                <div class="brand-icon"><i class="fa-solid fa-seedling"></i></div>
                <div>
                    <span class="brand-title">CREANDO VIDA</span>
                    <span class="brand-sub">Unión CBTA 35 • Reforestación Integral</span>
                </div>
            </a>

            <div class="nav-links">
                <a href="{{ route('inicio') }}">Inicio</a>
                <a href="{{ route('mapa') }}" class="activo">Mapa</a>
                <a href="{{ route('especies') }}">Especies</a>
                <a href="{{ route('jornadas') }}">Bitácora</a>
                <a href="{{ route('estadisticas') }}">Impacto</a>
                <span class="user-badge"><i class="fa-solid fa-user-graduate"></i> Julian Ramirez (3°B)</span>
            </div>
        </div>
    </nav>

    <!-- ENCABEZADO -->
    <header class="page-header">
        <div class="container">
            <span class="pill"><i class="fa-solid fa-map-location-dot"></i> Ubicación Oficial del Proyecto</span>
            <h1>Mapa de Reforestación • CBTa No. 35</h1>
            <p>
                Punto base de reforestación en las instalaciones del <strong>Centro de Bachillerato Tecnológico Agropecuario No. 35</strong>. Conforme avancen nuestras jornadas, aquí podrás registrar cada nueva área plantada dentro del plantel.
            </p>
        </div>
    </header>

    <!-- CONTENIDO DEL MAPA -->
    <main class="section">
        <div class="container">

            <!-- MAPA + PANEL DE SEDE -->
            <div class="map-layout">
                <div class="map-card">
                    <div class="map-card-top">
                        <span><i class="fa-solid fa-location-dot"></i> Sede Principal: CBTa No. 35</span>
                        <span id="coord-visor">Lat: 19.3289 | Lng: -98.9592</span>
                    </div>
                    <div id="mapa-reforestacion"></div>
                </div>

                <div class="zones-panel">
                    <div>
                        <h2><i class="fa-solid fa-school"></i> Punto Fijo del Plantel</h2>

                        <div class="zone-item" onclick="enfocarCBTA()">
                            <span class="zone-badge">Sede Base Activa</span>
                            <h3>CBTa No. 35 — Plantel</h3>
                            <p>
                                Área destinada a la reforestación escolar, barreras rompevientos, parcelas prácticas y recuperación de áreas verdes dentro del plantel.
                            </p>
                            <div class="zone-stats">
                                <span><i class="fa-solid fa-map-pin"></i> 19° 19' 44" N, 98° 57' 33" O</span>
                                <span><i class="fa-solid fa-seedling"></i> Estado: En planeación y arranque</span>
                                <span><i class="fa-solid fa-users"></i> Responsable: Grupo 3°B</span>
                            </div>
                        </div>
                    </div>

                    <div class="tip-box">
                        <strong><i class="fa-solid fa-hand-pointer"></i> ¿Cómo agregar puntos reales?</strong><br>
                        Cuando planten árboles en una jardinera, parcela o perímetro del CBTa 35, haz clic exactamente sobre ese lugar en el mapa y presiona <b>"Colocar Punto en el Mapa"</b>.
                    </div>
                </div>
            </div>

            <!-- AGREGAR NUEVO PUNTO EN VIVO -->
            <div class="add-point-box">
                <span class="pill"><i class="fa-solid fa-plus"></i> Registro de Nuevos Puntos</span>
                <h2>Marcar Punto de Plantación dentro del CBTa 35</h2>
                <p style="font-size: 14px;">Haz clic en cualquier lugar del mapa para capturar las coordenadas exactas y agregar el punto de reforestación.</p>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Área del Plantel</label>
                        <input type="text" id="nuevo-nombre" placeholder="Ej. Perímetro Norte / Jardineras">
                    </div>
                    <div class="form-group">
                        <label>Especie a Plantar</label>
                        <select id="nueva-especie">
                            <option value="Encino (Quercus)">Encino (Quercus)</option>
                            <option value="Mezquite (Prosopis)">Mezquite (Prosopis)</option>
                            <option value="Fresno (Fraxinus)">Fresno (Fraxinus)</option>
                            <option value="Pino (Pinus)">Pino (Pinus)</option>
                            <option value="Tepozán (Buddleja)">Tepozán (Buddleja)</option>
                            <option value="Huizache (Vachellia)">Huizache (Vachellia)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cantidad de Árboles</label>
                        <input type="number" id="nueva-cantidad" value="15" min="1">
                    </div>
                    <div class="form-group">
                        <label>Latitud</label>
                        <input type="text" id="nueva-lat" value="19.3289">
                    </div>
                    <div class="form-group">
                        <label>Longitud</label>
                        <input type="text" id="nueva-lng" value="-98.9592">
                    </div>
                </div>
                <button class="btn-add" onclick="agregarMarcador()"><i class="fa-solid fa-location-crosshairs"></i> Colocar Punto en el Mapa</button>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <strong>CREANDO VIDA • UNIÓN CBTA 35</strong>
        Centro de Bachillerato Tecnológico Agropecuario No. 35 • Proyecto de Reforestación y Educación Ambiental (2026)
    </footer>

    <!-- SCRIPT DE LEAFLET PARA EL MAPA INTERACTIVO -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Coordenadas exactas: 19° 19' 44" N (19.3289), 98° 57' 33" O (-98.9592)
        const latCBTA = 19.3289;
        const lngCBTA = -98.9592;

        const mapa = L.map('mapa-reforestacion').setView([latCBTA, lngCBTA], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap • Proyecto Creando Vida CBTA 35'
        }).addTo(mapa);

        // Asegura que el mapa rellene todo el recuadro sin bordes vacíos
        setTimeout(() => { mapa.invalidateSize(); }, 200);

        // Único punto fijo en tus coordenadas
        const zonaCBTA = L.circle([latCBTA, lngCBTA], {
            color: '#14532d',
            fillColor: '#22c55e',
            fillOpacity: 0.35,
            weight: 3,
            radius: 140
        }).addTo(mapa);

        const marcadorCBTA = L.marker([latCBTA, lngCBTA]).addTo(mapa);
        const popupCBTA = `
            <div style="font-family: 'Segoe UI', sans-serif; color: #000000; min-width: 210px;">
                <strong style="font-size: 15px; color: #15803d;">CBTa No. 35 — Sede Principal</strong><br>
                <hr style="margin: 6px 0; border-color: #22c55e;">
                <b>Proyecto:</b> Creando Vida<br>
                <b>Coordenadas:</b> 19.3289, -98.9592<br>
                <b>Estado:</b> Punto fijo de reforestación escolar
            </div>
        `;
        marcadorCBTA.bindPopup(popupCBTA).openPopup();
        zonaCBTA.bindPopup(popupCBTA);

        function enfocarCBTA() {
            mapa.setView([latCBTA, lngCBTA], 17);
            marcadorCBTA.openPopup();
        }

        // Clic en el mapa para capturar coordenadas
        mapa.on('click', function(e) {
            const lat = e.latlng.lat.toFixed(5);
            const lng = e.latlng.lng.toFixed(5);
            document.getElementById('coord-visor').textContent = `Lat: ${lat} | Lng: ${lng}`;
            document.getElementById('nueva-lat').value = lat;
            document.getElementById('nueva-lng').value = lng;
        });

        // Agregar nuevo punto real cuando se realice una plantación
        function agregarMarcador() {
            const nombre = document.getElementById('nuevo-nombre').value.trim() || 'Área Reforestada CBTa 35';
            const especie = document.getElementById('nueva-especie').value;
            const cantidad = document.getElementById('nueva-cantidad').value || 10;
            const lat = parseFloat(document.getElementById('nueva-lat').value);
            const lng = parseFloat(document.getElementById('nueva-lng').value);

            if (isNaN(lat) || isNaN(lng)) {
                alert('Por favor ingresa coordenadas válidas o haz clic en el mapa.');
                return;
            }

            const nuevoMarcador = L.marker([lat, lng]).addTo(mapa);
            nuevoMarcador.bindPopup(`
                <div style="font-family: 'Segoe UI', sans-serif; color: #000000;">
                    <strong style="color: #15803d;">${nombre}</strong><br>
                    <b>Árboles:</b> ${cantidad}<br>
                    <b>Especie:</b> ${especie}<br>
                    <b>Sede:</b> CBTa No. 35
                </div>
            `).openPopup();

            mapa.setView([lat, lng], 17);
        }
    </script>
</body>
</html>