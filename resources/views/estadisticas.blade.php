<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Impacto Ambiental | Creando Vida - Unión CBTA 35</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        /* ENCABEZADO */
        .page-header {
            background-color: #dcfce7 !important;
            border-bottom: 4px solid #22c55e;
            padding: 40px 24px;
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
        .page-header p { font-size: 15px; color: #000000 !important; max-width: 840px; }

        /* CONTENIDO PRINCIPAL */
        .section { background-color: #ffffff !important; padding: 42px 24px; }

        /* AVISO DE ESTADO REAL */
        .status-banner {
            background-color: #bbf7d0 !important;
            border: 3px solid #15803d;
            border-radius: 16px;
            padding: 18px 22px;
            margin-bottom: 28px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
        }
        .status-banner p { font-size: 14px; font-weight: 700; color: #000000 !important; }
        .btn-ir {
            background-color: #22c55e !important;
            color: #000000 !important;
            border: 2px solid #14532d;
            font-weight: 900;
            font-size: 12px;
            text-transform: uppercase;
            padding: 10px 18px;
            border-radius: 10px;
        }

        /* TARJETAS KPI REALES (ARRANCAN EN 0) */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 38px;
        }
        .kpi-card {
            background-color: #86efac !important;
            border: 3px solid #16a34a;
            border-radius: 18px;
            padding: 24px;
        }
        .kpi-card.lima { background-color: #bef264 !important; border-color: #4d7c0f; }
        .kpi-icon {
            width: 46px; height: 46px;
            background-color: #15803d;
            color: #ffffff;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }
        .kpi-num { font-size: 34px; font-weight: 900; color: #000000 !important; line-height: 1.1; }
        .kpi-label { font-size: 12px; font-weight: 900; text-transform: uppercase; color: #000000 !important; margin-top: 6px; }
        .kpi-sub { font-size: 12px; font-weight: 700; color: #052e16 !important; margin-top: 4px; }

        /* PANEL DE PROYECCIÓN DE IMPACTO (¿EN QUÉ AYUDARÍA REFORESTAR?) */
        .panel-verde {
            background-color: #f0fdf4 !important;
            border: 3px solid #22c55e;
            border-left: 10px solid #16a34a;
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 38px;
        }
        .panel-verde h2 { font-size: 26px; font-weight: 900; color: #000000 !important; margin-bottom: 10px; }
        .panel-verde p { font-size: 15px; color: #000000 !important; margin-bottom: 18px; }

        .simulador-bar {
            background-color: #dcfce7 !important;
            border: 2px solid #15803d;
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .sim-btns { display: flex; flex-wrap: wrap; gap: 10px; }
        .sim-btn {
            background-color: #ffffff !important;
            color: #000000 !important;
            border: 2px solid #15803d;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 900;
            font-size: 13px;
            cursor: pointer;
        }
        .sim-btn.active, .sim-btn:hover {
            background-color: #4ade80 !important;
            color: #000000 !important;
        }

        .impact-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 18px;
        }
        .impact-box {
            background-color: #dcfce7 !important;
            border: 2px solid #16a34a;
            border-top: 6px solid #15803d;
            border-radius: 16px;
            padding: 20px;
        }
        .impact-val { font-size: 26px; font-weight: 900; color: #15803d !important; margin-bottom: 4px; }
        .impact-box h3 { font-size: 17px; font-weight: 900; color: #000000 !important; margin-bottom: 6px; }
        .impact-box p { font-size: 13px; color: #000000 !important; margin-bottom: 0; }

        /* BENEFICIOS ECOLÓGICOS DETALLADOS EN VALLE DE CHALCO */
        .beneficios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 22px;
            margin-bottom: 38px;
        }
        .ben-card {
            background-color: #dcfce7 !important;
            border: 2px solid #22c55e;
            border-radius: 18px;
            padding: 24px;
        }
        .ben-icon {
            width: 44px; height: 44px;
            background-color: #4ade80 !important;
            border: 2px solid #14532d;
            color: #000000 !important;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }
        .ben-card h3 { font-size: 19px; font-weight: 900; color: #000000 !important; margin-bottom: 8px; }
        .ben-card p { font-size: 14px; color: #000000 !important; }

        /* TABLA DE EQUIVALENCIAS AMBIENTALES */
        .tabla-wrap {
            background-color: #ffffff !important;
            border: 3px solid #16a34a;
            border-radius: 18px;
            overflow: hidden;
        }
        .tabla-header { background-color: #4ade80 !important; padding: 18px 24px; border-bottom: 3px solid #15803d; }
        .tabla-header h3 { font-size: 21px; color: #000000 !important; font-weight: 900; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        th { background-color: #bbf7d0 !important; color: #000000 !important; padding: 14px 18px; text-transform: uppercase; font-size: 12px; font-weight: 900; border-bottom: 2px solid #16a34a; }
        td { padding: 14px 18px; border-bottom: 1px solid #86efac; color: #000000 !important; }
        tr:nth-child(even) { background-color: #f0fdf4 !important; }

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
                <a href="{{ route('mapa') }}">Mapa</a>
                <a href="{{ route('especies') }}">Especies</a>
                <a href="{{ route('jornadas') }}">Bitácora</a>
                <a href="{{ route('estadisticas') }}" class="activo">Impacto</a>
                <span class="user-badge"><i class="fa-solid fa-user-graduate"></i> Julian Ramirez (3°B)</span>
            </div>
        </div>
    </nav>

    <!-- ENCABEZADO -->
    <header class="page-header">
        <div class="container">
            <span class="pill"><i class="fa-solid fa-chart-line"></i> Indicadores Reales y Proyección Ecológica</span>
            <h1>Impacto Ambiental del Proyecto • CBTa No. 35</h1>
            <p>
                Aquí se reflejan únicamente los resultados reales registrados en nuestra <strong>Bitácora</strong> (iniciando en 0 hasta nuestra primera jornada) junto con el cálculo científico de cuánto ayudará reforestar el <strong>CBTa No. 35</strong> y Valle de Chalco.
            </p>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="section">
        <div class="container">

            <!-- AVISO DE AVANCE REAL -->
            <div class="status-banner">
                <p id="mensaje-estado">
                    <i class="fa-solid fa-circle-info"></i> <strong>Avance real actual:</strong> 0 árboles plantados todavía. Los indicadores subirán automáticamente en cuanto registremos nuestra primera jornada en la Bitácora.
                </p>
                <a href="{{ route('jornadas') }}" class="btn-ir"><i class="fa-solid fa-plus"></i> Ir a Bitácora</a>
            </div>

            <!-- 4 KPI REALES (EN 0 HASTA QUE SE REGISTREN JORNADAS) -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-icon"><i class="fa-solid fa-tree"></i></div>
                    <div class="kpi-num" id="stat-arboles">0</div>
                    <div class="kpi-label">Árboles Plantados Reales</div>
                    <div class="kpi-sub">Sincronizado con la Bitácora</div>
                </div>
                <div class="kpi-card lima">
                    <div class="kpi-icon"><i class="fa-solid fa-cloud"></i></div>
                    <div class="kpi-num" id="stat-co2">0 kg</div>
                    <div class="kpi-label">CO₂ Capturado / Año</div>
                    <div class="kpi-sub">Promedio: ~22 kg por árbol adulto</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon"><i class="fa-solid fa-wind"></i></div>
                    <div class="kpi-num" id="stat-oxigeno">0 kg</div>
                    <div class="kpi-label">Oxígeno Generado / Año</div>
                    <div class="kpi-sub">Promedio: ~118 kg por árbol al año</div>
                </div>
                <div class="kpi-card lima">
                    <div class="kpi-icon"><i class="fa-solid fa-droplet"></i></div>
                    <div class="kpi-num" id="stat-agua">0 L</div>
                    <div class="kpi-label">Agua Infiltrada / Año</div>
                    <div class="kpi-sub">Recarga de mantos freáticos</div>
                </div>
            </div>

            <!-- PROYECCIÓN: ¿QUÉ IMPACTO TENDRÁ CUANDO REFORESTEMOS? -->
            <div class="panel-verde">
                <span class="pill"><i class="fa-solid fa-calculator"></i> Proyección de Beneficios Ambientales</span>
                <h2>¿Qué impacto tendrá reforestar el CBTa No. 35?</h2>
                <p>
                    Aunque aún estamos por iniciar las jornadas en campo, podemos calcular el beneficio ecológico exacto que lograremos en el plantel según la meta de árboles nativos que plantemos. Selecciona una meta para ver el impacto estimado al año:
                </p>

                <div class="simulador-bar">
                    <span style="font-weight: 900; font-size: 14px;"><i class="fa-solid fa-bullseye"></i> Selecciona una meta de plantación:</span>
                    <div class="sim-btns">
                        <button class="sim-btn active" onclick="simularMeta(30, this)">Meta Inicial: 30 árboles</button>
                        <button class="sim-btn" onclick="simularMeta(60, this)">Meta Semestral: 60 árboles</button>
                        <button class="sim-btn" onclick="simularMeta(120, this)">Meta Anual: 120 árboles</button>
                        <button class="sim-btn" onclick="simularMeta(250, this)">Meta Plantel Completo: 250 árboles</button>
                    </div>
                </div>

                <div class="impact-cards">
                    <div class="impact-box">
                        <div class="impact-val" id="proy-co2">660 kg / año</div>
                        <h3>Captura de Dióxido de Carbono</h3>
                        <p>Cada árbol nativo maduro absorbe en promedio <strong>22 kg de CO₂ al año</strong>, limpiando las emisiones de vehículos cercanos al plantel.</p>
                    </div>
                    <div class="impact-box">
                        <div class="impact-val" id="proy-oxigeno">3,540 kg / año</div>
                        <h3>Producción de Oxígeno Puro</h3>
                        <p>Con <strong id="proy-num-txt">30 árboles</strong> se produce oxígeno suficiente para abastecer de aire limpio a decenas de estudiantes todos los días.</p>
                    </div>
                    <div class="impact-box">
                        <div class="impact-val" id="proy-agua">45,000 L / año</div>
                        <h3>Infiltración de Agua de Lluvia</h3>
                        <p>Las raíces abren paso en el suelo feozem de Valle de Chalco, evitando encharcamientos y recargando el subsuelo.</p>
                    </div>
                    <div class="impact-box">
                        <div class="impact-val" id="proy-polvo">150 kg / año</div>
                        <h3>Retención de Polvo y Tolvaneras</h3>
                        <p>Las hojas de encinos, pinos y fresnos atrapan hasta <strong>5 kg de partículas suspendidas (PM10/PM2.5)</strong> por árbol cada año.</p>
                    </div>
                </div>
            </div>

            <!-- ¿EN QUÉ AYUDA REFORESTAR EN VALLE DE CHALCO Y EL CBTA 35? -->
            <div style="margin-bottom: 22px;">
                <span class="pill"><i class="fa-solid fa-earth-americas"></i> Beneficios Directos en Nuestra Comunidad</span>
                <h2 style="font-size: 28px; font-weight: 900; color: #000000;">¿En qué ayudará nuestra reforestación?</h2>
            </div>

            <div class="beneficios-grid">
                <div class="ben-card">
                    <div class="ben-icon"><i class="fa-solid fa-temperature-arrow-down"></i></div>
                    <h3>1. Menos Calor en Patios y Aulas</h3>
                    <p>
                        La sombra directa de árboles como el fresno y el encino reduce la temperatura del suelo y el ambiente entre <strong>2 °C y 4 °C</strong> durante las horas de mayor radiación solar en el CBTa 35.
                    </p>
                </div>
                <div class="ben-card">
                    <div class="ben-icon"><i class="fa-solid fa-wind"></i></div>
                    <h3>2. Barrera Contra Tolvaneras</h3>
                    <p>
                        En Valle de Chalco, los vientos de febrero a abril levantan polvo seco del antiguo lecho lacustre. Una cortina perimetral de pinos y huizaches frena el viento y protege la salud respiratoria de alumnos y maestros.
                    </p>
                </div>
                <div class="ben-card">
                    <div class="ben-icon"><i class="fa-solid fa-seedling"></i></div>
                    <h3>3. Recuperación de Suelos Degradados</h3>
                    <p>
                        Especies leguminosas como el mezquite y el huizache fijan nitrógeno natural en la tierra, devolviendo fertilidad a las áreas compactadas o salinas del plantel sin usar fertilizantes químicos.
                    </p>
                </div>
                <div class="ben-card">
                    <div class="ben-icon"><i class="fa-solid fa-bee"></i></div>
                    <h3>4. Refugio para Aves y Polinizadores</h3>
                    <p>
                        Los árboles nativos como el tepozán atraen abejas, mariposas y aves locales, fortaleciendo la biodiversidad dentro de la escuela y apoyando las prácticas agropecuarias del CBTa 35.
                    </p>
                </div>
            </div>

            <!-- TABLA DE REFERENCIA TÉCNICA -->
            <div class="tabla-wrap">
                <div class="tabla-header">
                    <h3><i class="fa-solid fa-table"></i> Aporte Ecológico por Especie Nativa Seleccionada</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Especie</th>
                            <th>Principal Beneficio en el CBTa 35</th>
                            <th>Captura de CO₂</th>
                            <th>Beneficio al Suelo y Fauna</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Encino Nativo</strong></td>
                            <td>Infiltración de agua y sombra amplia</td>
                            <td>Muy Alta (~25 kg/año)</td>
                            <td>Forma capa rica de humus y protege aves locales.</td>
                        </tr>
                        <tr>
                            <td><strong>Fresno</strong></td>
                            <td>Enfriamiento urbano y purificación de aire</td>
                            <td>Alta (~24 kg/año)</td>
                            <td>Reduce islas de calor en andadores y áreas comunes.</td>
                        </tr>
                        <tr>
                            <td><strong>Pino Moctezuma</strong></td>
                            <td>Barrera rompevientos todo el año</td>
                            <td>Alta (~22 kg/año)</td>
                            <td>Retiene polvo en temporada seca y evita erosión.</td>
                        </tr>
                        <tr>
                            <td><strong>Mezquite</strong></td>
                            <td>Resistencia extrema a sequía y salinidad</td>
                            <td>Media-Alta (~19 kg/año)</td>
                            <td>Fija nitrógeno en suelos lacustres y alimenta abejas.</td>
                        </tr>
                        <tr>
                            <td><strong>Tepozán</strong></td>
                            <td>Cobertura rápida de terrenos degradados</td>
                            <td>Media (~16 kg/año)</td>
                            <td>Atrae mariposas y colibríes; mejora suelos compactados.</td>
                        </tr>
                        <tr>
                            <td><strong>Huizache</strong></td>
                            <td>Cerco vivo protector en perímetros</td>
                            <td>Media (~16 kg/año)</td>
                            <td>Amarra el suelo con raíces profundas y enriquece la tierra.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <strong>CREANDO VIDA • UNIÓN CBTA 35</strong>
        Centro de Bachillerato Tecnológico Agropecuario No. 35 • Proyecto de Reforestación y Educación Ambiental (2026)
    </footer>

    <!-- SCRIPT DE LECTURA REAL Y SIMULACIÓN DE IMPACTO -->
    <script>
        const STORAGE_KEY = 'creando_vida_jornadas_cbta35';

        function cargarDatosReales() {
            const data = localStorage.getItem(STORAGE_KEY);
            const jornadas = data ? JSON.parse(data) : [];

            let totalArboles = 0;
            jornadas.forEach(j => {
                totalArboles += parseInt(j.arboles, 10) || 0;
            });

            // Mostrar únicamente los datos reales (0 si aún no hay registros)
            document.getElementById('stat-arboles').textContent = totalArboles;
            document.getElementById('stat-co2').textContent = (totalArboles * 22).toLocaleString('es-MX') + ' kg';
            document.getElementById('stat-oxigeno').textContent = (totalArboles * 118).toLocaleString('es-MX') + ' kg';
            document.getElementById('stat-agua').textContent = (totalArboles * 1500).toLocaleString('es-MX') + ' L';

            if (totalArboles > 0) {
                document.getElementById('mensaje-estado').innerHTML = `
                    <i class="fa-solid fa-circle-check"></i> <strong>Avance real actualizado:</strong> Llevamos <b>${totalArboles} árboles</b> registrados en ${jornadas.length} jornada(s) del CBTa No. 35.
                `;
            }
        }

        function simularMeta(cantidad, boton) {
            document.querySelectorAll('.sim-btn').forEach(b => b.classList.remove('active'));
            boton.classList.add('active');

            document.getElementById('proy-num-txt').textContent = `${cantidad} árboles`;
            document.getElementById('proy-co2').textContent = (cantidad * 22).toLocaleString('es-MX') + ' kg / año';
            document.getElementById('proy-oxigeno').textContent = (cantidad * 118).toLocaleString('es-MX') + ' kg / año';
            document.getElementById('proy-agua').textContent = (cantidad * 1500).toLocaleString('es-MX') + ' L / año';
            document.getElementById('proy-polvo').textContent = (cantidad * 5).toLocaleString('es-MX') + ' kg / año';
        }

        cargarDatosReales();
    </script>
</body>
</html>