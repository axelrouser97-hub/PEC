<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Especies Nativas | Creando Vida - Unión CBTA 35</title>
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
        .page-header p { font-size: 15px; color: #000000 !important; max-width: 850px; }

        /* CONTENIDO PRINCIPAL */
        .section { background-color: #ffffff !important; padding: 42px 24px; }

        /* PANEL DE DIAGNÓSTICO DE VALLE DE CHALCO */
        .diagnostico-panel {
            background-color: #f0fdf4 !important;
            border: 3px solid #22c55e;
            border-left: 10px solid #16a34a;
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 36px;
        }
        .diagnostico-panel h2 { font-size: 26px; font-weight: 900; color: #000000 !important; margin-bottom: 12px; }
        .diagnostico-panel p { font-size: 15px; color: #000000 !important; margin-bottom: 16px; }

        .datos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
            margin-top: 18px;
            margin-bottom: 20px;
        }
        .dato-box {
            background-color: #dcfce7 !important;
            border: 2px solid #16a34a;
            border-radius: 14px;
            padding: 20px;
        }
        .dato-box h3 { font-size: 17px; font-weight: 900; color: #000000 !important; margin-bottom: 8px; }
        .dato-box p { font-size: 14px; color: #000000 !important; margin-bottom: 0; }

        .porque-box {
            background-color: #bbf7d0 !important;
            border: 2px solid #15803d;
            border-radius: 14px;
            padding: 20px;
        }
        .porque-box h3 { font-size: 17px; font-weight: 900; color: #000000 !important; margin-bottom: 6px; }

        /* FILTROS DE ESPECIES */
        .filter-bar {
            background-color: #f0fdf4 !important;
            border: 3px solid #22c55e;
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 26px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .filter-btns { display: flex; flex-wrap: wrap; gap: 10px; }
        .filter-btn {
            background-color: #ffffff !important;
            color: #000000 !important;
            border: 2px solid #15803d;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 900;
            font-size: 12px;
            text-transform: uppercase;
            cursor: pointer;
        }
        .filter-btn.active, .filter-btn:hover {
            background-color: #4ade80 !important;
            color: #000000 !important;
        }

        /* CATÁLOGO DE 6 ESPECIES CON IMÁGENES */
        .species-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 24px;
            margin-bottom: 36px;
        }
        .species-card {
            background-color: #dcfce7 !important;
            border: 2px solid #22c55e;
            border-top: 8px solid #16a34a;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .species-img-wrap {
            width: 100%;
            height: 200px;
            background-color: #86efac !important;
            border-bottom: 3px solid #16a34a;
            position: relative;
            overflow: hidden;
        }
        .species-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .species-tag {
            position: absolute;
            top: 12px;
            right: 12px;
            background-color: #4ade80 !important;
            color: #000000 !important;
            border: 2px solid #14532d;
            font-size: 11px;
            font-weight: 900;
            padding: 4px 12px;
            border-radius: 999px;
            text-transform: uppercase;
        }
        .species-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
            justify-content: space-between;
        }
        .species-body h3 { font-size: 22px; font-weight: 900; color: #000000 !important; }
        .species-sci { font-size: 13px; font-style: italic; font-weight: 800; color: #14532d !important; margin-bottom: 12px; display: block; }
        .species-desc { font-size: 14px; color: #000000 !important; margin-bottom: 14px; }

        .ideal-box {
            background-color: #bbf7d0 !important;
            border: 2px solid #15803d;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 13px;
            color: #000000 !important;
            margin-bottom: 14px;
        }

        .specs-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            font-size: 12px;
            font-weight: 800;
            color: #000000 !important;
        }
        .spec-pill {
            background-color: #ffffff !important;
            border: 1.5px solid #16a34a;
            border-radius: 8px;
            padding: 6px 10px;
        }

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
                <a href="{{ route('especies') }}" class="activo">Especies</a>
                <a href="{{ route('jornadas') }}">Bitácora</a>
                <a href="{{ route('estadisticas') }}">Impacto</a>
                <span class="user-badge"><i class="fa-solid fa-user-graduate"></i> Julian Ramirez (3°B)</span>
            </div>
        </div>
    </nav>

    <!-- ENCABEZADO -->
    <header class="page-header">
        <div class="container">
            <span class="pill"><i class="fa-solid fa-tree"></i> Selección Botánica Regional</span>
            <h1>Especies Ideales para Reforestar en Valle de Chalco</h1>
            <p>
                Conoce el diagnóstico climático y edafológico (tipo de suelo) de la zona donde se ubica el <strong>CBTa No. 35</strong>, y descubre por qué estas 6 especies nativas del Valle de México garantizan la mayor tasa de supervivencia y recuperación ecológica.
            </p>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="section">
        <div class="container">

            <!-- MÓDULO TÉCNICO: SUELO Y CLIMA DE VALLE DE CHALCO -->
            <div class="diagnostico-panel">
                <span class="pill"><i class="fa-solid fa-mountain-sun"></i> Diagnóstico Ambiental • Valle de Chalco Solidaridad</span>
                <h2>¿Cómo es el clima y el suelo donde está el CBTa No. 35?</h2>
                <p>
                    El <strong>CBTa No. 35</strong> se encuentra en la planicie lacustre de Valle de Chalco Solidaridad, Estado de México (a una altitud aproximada de <strong>2,240 metros sobre el nivel del mar</strong>). Antes de plantar un solo árbol, es indispensable adaptar la selección de especies a las condiciones reales de nuestra región:
                </p>

                <div class="datos-grid">
                    <div class="dato-box">
                        <h3><i class="fa-solid fa-cloud-sun-rain"></i> Clima Templado Subhúmedo</h3>
                        <p>
                            Temperatura media anual de <strong>15 °C a 17 °C</strong>, con lluvias concentradas en verano (junio a septiembre, ~600–700 mm anuales) y una temporada seca marcada de noviembre a abril con heladas invernales ligeras.
                        </p>
                    </div>
                    <div class="dato-box">
                        <h3><i class="fa-solid fa-layer-group"></i> Suelo Feozem y Lacustre</h3>
                        <p>
                            Al ubicarse sobre el antiguo lecho del Lago de Chalco, predominan suelos de tipo <strong>Feozem y Solonchak</strong>: tierras oscuras ricas en materia orgánica en zonas agrícolas, pero con áreas arcillosas, compactadas y con ligero contenido de sales.
                        </p>
                    </div>
                    <div class="dato-box">
                        <h3><i class="fa-solid fa-wind"></i> Retos Ambientales Locales</h3>
                        <p>
                            Tolvaneras en época seca, compactación del terreno urbano-escolar, alta radiación solar al mediodía y escasez de riego durante los meses de estiaje (febrero a mayo).
                        </p>
                    </div>
                </div>

                <div class="porque-box">
                    <h3><i class="fa-solid fa-circle-check"></i> ¿Por qué estas 6 especies son las más ideales para el CBTa 35?</h3>
                    <p style="margin-bottom:0;">
                        A diferencia de árboles exóticos como el eucalipto o el ficus (que consumen demasiada agua, rompen banquetas o secan el suelo), el <strong>Encino, Pino, Mezquite, Tepozán, Fresno y Huizache</strong> son especies nativas del centro de México: toleran suelos arcillosos y ligeramente salinos, resisten las heladas de Valle de Chalco, requieren poco riego una vez establecidos y atraen aves y polinizadores locales.
                    </p>
                </div>
            </div>

            <!-- BARRA DE FILTROS -->
            <div class="filter-bar">
                <div class="filter-btns">
                    <button class="filter-btn active" onclick="filtrarEspecies('todas', this)"><i class="fa-solid fa-border-all"></i> Todas (6)</button>
                    <button class="filter-btn" onclick="filtrarEspecies('sequia', this)"><i class="fa-solid fa-sun"></i> Alta Resistencia a Sequía</button>
                    <button class="filter-btn" onclick="filtrarEspecies('sombra', this)"><i class="fa-solid fa-tree"></i> Sombra y Barrera Escolar</button>
                    <button class="filter-btn" onclick="filtrarEspecies('suelo', this)"><i class="fa-solid fa-seedling"></i> Regeneración de Suelo</button>
                </div>
                <span style="font-size: 13px; font-weight: 900;"><i class="fa-solid fa-leaf"></i> 100% Especies Nativas Adaptadas</span>
            </div>

            <!-- TARJETAS DE LAS 6 ESPECIES -->
            <div class="species-grid">

                <!-- 1. ENCINO -->
                <div class="species-card" data-cat="sombra suelo">
                    <div class="species-img-wrap">
                        <img src="{{ asset('img/encino.jpg') }}" alt="Encino (Quercus rugosa)">
                        <span class="species-tag">Sombra y Agua</span>
                    </div>
                    <div class="species-body">
                        <div>
                            <h3>1. Encino Nativo</h3>
                            <span class="species-sci">Quercus rugosa / Quercus mexicana</span>
                            <p class="species-desc">
                                Árbol emblemático de los bosques del Valle de México. Posee hojas gruesas y resistentes que reducen la pérdida de agua y una copa amplia ideal para áreas verdes escolares.
                            </p>
                            <div class="ideal-box">
                                <strong>¿Por qué es ideal en Valle de Chalco?</strong><br>
                                Resiste heladas invernales sin perder vitalidad, infiltra grandes cantidades de agua de lluvia al subsuelo y su hojarasca enriquece los suelos feozem del plantel.
                            </div>
                        </div>
                        <div class="specs-list">
                            <div class="spec-pill"><i class="fa-solid fa-droplet"></i> Riego: Moderado</div>
                            <div class="spec-pill"><i class="fa-solid fa-arrows-up-down"></i> Altura: 10 – 18 m</div>
                            <div class="spec-pill"><i class="fa-solid fa-cloud"></i> Captura CO₂: Muy Alta</div>
                            <div class="spec-pill"><i class="fa-solid fa-temperature-low"></i> Heladas: Alta tolerancia</div>
                        </div>
                    </div>
                </div>

                <!-- 2. PINO -->
                <div class="species-card" data-cat="sombra suelo">
                    <div class="species-img-wrap">
                        <img src="{{ asset('img/pino.jpg') }}" alt="Pino Moctezuma (Pinus montezumae)">
                        <span class="species-tag">Barrera Rompevientos</span>
                    </div>
                    <div class="species-body">
                        <div>
                            <h3>2. Pino Moctezuma / Piñonero</h3>
                            <span class="species-sci">Pinus montezumae / Pinus cembroides</span>
                            <p class="species-desc">
                                Conífera perenne de rápido establecimiento en zonas altas y perimetrales. Sus agujas (acículas) permanecen verdes todo el año filtrando polvo y tolvaneras.
                            </p>
                            <div class="ideal-box">
                                <strong>¿Por qué es ideal en Valle de Chalco?</strong><br>
                                Soporta perfectamente los vientos secos de febrero y marzo en la planicie de Chalco, actúa como cortina contra el polvo y estabiliza terrenos inclinados o bordes de parcelas.
                            </div>
                        </div>
                        <div class="specs-list">
                            <div class="spec-pill"><i class="fa-solid fa-droplet"></i> Riego: Bajo-Moderado</div>
                            <div class="spec-pill"><i class="fa-solid fa-arrows-up-down"></i> Altura: 12 – 20 m</div>
                            <div class="spec-pill"><i class="fa-solid fa-wind"></i> Uso: Cortina de aire</div>
                            <div class="spec-pill"><i class="fa-solid fa-temperature-low"></i> Heladas: Muy resistente</div>
                        </div>
                    </div>
                </div>

                <!-- 3. MEZQUITE -->
                <div class="species-card" data-cat="sequia suelo">
                    <div class="species-img-wrap">
                        <img src="{{ asset('img/mezquite.jpg') }}" alt="Mezquite (Prosopis laevigata)">
                        <span class="species-tag">Suelos Salinos</span>
                    </div>
                    <div class="species-body">
                        <div>
                            <h3>3. Mezquite</h3>
                            <span class="species-sci">Prosopis laevigata</span>
                            <p class="species-desc">
                                Leguminosa arbórea de raíces sumamente profundas capaz de sobrevivir en condiciones extremas de sequía y suelos difíciles donde otros árboles no prosperan.
                            </p>
                            <div class="ideal-box">
                                <strong>¿Por qué es ideal en Valle de Chalco?</strong><br>
                                Tolera la salinidad y alcalinidad característica del antiguo lecho lacustre de Chalco; además, fija nitrógeno atmosférico en la tierra, fertilizando naturalmente el suelo del CBTa 35.
                            </div>
                        </div>
                        <div class="specs-list">
                            <div class="spec-pill"><i class="fa-solid fa-droplet"></i> Riego: Mínimo</div>
                            <div class="spec-pill"><i class="fa-solid fa-arrows-up-down"></i> Altura: 6 – 12 m</div>
                            <div class="spec-pill"><i class="fa-solid fa-flask"></i> Suelo: Tolera salinidad</div>
                            <div class="spec-pill"><i class="fa-solid fa-bee"></i> Fauna: Melífero (abejas)</div>
                        </div>
                    </div>
                </div>

                <!-- 4. TEPOZÁN -->
                <div class="species-card" data-cat="sequia suelo">
                    <div class="species-img-wrap">
                        <img src="{{ asset('img/tepozan.jpg') }}" alt="Tepozán (Buddleja cordata)">
                        <span class="species-tag">Rápido Crecimiento</span>
                    </div>
                    <div class="species-body">
                        <div>
                            <h3>4. Tepozán</h3>
                            <span class="species-sci">Buddleja cordata</span>
                            <p class="species-desc">
                                Árbol pionero nativo del centro de México, famoso por su velocidad de crecimiento y por sus hojas aterciopeladas que atrapan partículas suspendidas en el aire.
                            </p>
                            <div class="ideal-box">
                                <strong>¿Por qué es ideal en Valle de Chalco?</strong><br>
                                Crece en suelos perturbados, compactados o pedregosos con muy poca agua; es clave para recuperar terrenos degradados en poco tiempo y atraer mariposas y colibríes.
                            </div>
                        </div>
                        <div class="specs-list">
                            <div class="spec-pill"><i class="fa-solid fa-droplet"></i> Riego: Bajo</div>
                            <div class="spec-pill"><i class="fa-solid fa-arrows-up-down"></i> Altura: 5 – 10 m</div>
                            <div class="spec-pill"><i class="fa-solid fa-bolt"></i> Crecimiento: Rápido</div>
                            <div class="spec-pill"><i class="fa-solid fa-butterfly"></i> Fauna: Polinizadores</div>
                        </div>
                    </div>
                </div>

                <!-- 5. FRESNO -->
                <div class="species-card" data-cat="sombra">
                    <div class="species-img-wrap">
                        <img src="{{ asset('img/fresno.jpg') }}" alt="Fresno (Fraxinus uhdei)">
                        <span class="species-tag">Sombra Escolar</span>
                    </div>
                    <div class="species-body">
                        <div>
                            <h3>5. Fresno</h3>
                            <span class="species-sci">Fraxinus uhdei</span>
                            <p class="species-desc">
                                Árbol frondoso de porte elegante y follaje verde brillante, ampliamente recomendado para áreas abiertas, andadores y perímetros escolares.
                            </p>
                            <div class="ideal-box">
                                <strong>¿Por qué es ideal en Valle de Chalco?</strong><br>
                                Aprovecha muy bien la humedad de los suelos feozem profundos de Valle de Chalco, reduce la temperatura ambiental hasta 4 °C en patios y purifica el aire urbano.
                            </div>
                        </div>
                        <div class="specs-list">
                            <div class="spec-pill"><i class="fa-solid fa-droplet"></i> Riego: Moderado</div>
                            <div class="spec-pill"><i class="fa-solid fa-arrows-up-down"></i> Altura: 12 – 18 m</div>
                            <div class="spec-pill"><i class="fa-solid fa-sun"></i> Sombra: Muy amplia</div>
                            <div class="spec-pill"><i class="fa-solid fa-lungs"></i> Aire: Filtra partículas</div>
                        </div>
                    </div>
                </div>

                <!-- 6. HUIZACHE -->
                <div class="species-card" data-cat="sequia suelo">
                    <div class="species-img-wrap">
                        <img src="{{ asset('img/huizache.jpg') }}" alt="Huizache (Vachellia farnesiana)">
                        <span class="species-tag">Todo Terreno</span>
                    </div>
                    <div class="species-body">
                        <div>
                            <h3>6. Huizache</h3>
                            <span class="species-sci">Vachellia farnesiana</span>
                            <p class="species-desc">
                                Especie rústica nativa de flores amarillas aromáticas. Su sistema radicular amarra firmemente la tierra evitando el desgaste por viento y lluvia.
                            </p>
                            <div class="ideal-box">
                                <strong>¿Por qué es ideal en Valle de Chalco?</strong><br>
                                Sobrevive sin problemas a los meses más secos del año en Valle de Chalco, mejora suelos pobres aportando nitrógeno y sirve como cerco vivo protector en linderos.
                            </div>
                        </div>
                        <div class="specs-list">
                            <div class="spec-pill"><i class="fa-solid fa-droplet"></i> Riego: Mínimo</div>
                            <div class="spec-pill"><i class="fa-solid fa-arrows-up-down"></i> Altura: 4 – 8 m</div>
                            <div class="spec-pill"><i class="fa-solid fa-shield-halved"></i> Función: Cerco vivo</div>
                            <div class="spec-pill"><i class="fa-solid fa-seedling"></i> Suelo: Fija nitrógeno</div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <strong>CREANDO VIDA • UNIÓN CBTA 35</strong>
        Centro de Bachillerato Tecnológico Agropecuario No. 35 • Proyecto de Reforestación y Educación Ambiental (2026)
    </footer>

    <!-- SCRIPT DE FILTRO -->
    <script>
        function filtrarEspecies(categoria, boton) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            boton.classList.add('active');

            document.querySelectorAll('.species-card').forEach(card => {
                const cats = card.getAttribute('data-cat');
                if (categoria === 'todas' || cats.includes(categoria)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>