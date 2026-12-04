<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Inicio | Creando Vida - Unión CBTA 35</title>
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
            line-height: 1.65;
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

        /* PORTADA PRINCIPAL */
        .hero {
            background-color: #dcfce7 !important;
            border-bottom: 4px solid #22c55e;
            padding: 44px 24px;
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
            margin-bottom: 14px;
        }
        .hero h1 { font-size: 38px; font-weight: 900; color: #000000 !important; line-height: 1.15; margin-bottom: 14px; max-width: 850px; }
        .hero p { font-size: 16px; color: #000000 !important; margin-bottom: 24px; max-width: 820px; }

        .hero-btns { display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 28px; }
        .btn-primary {
            background-color: #22c55e !important;
            color: #000000 !important;
            border: 3px solid #14532d;
            font-weight: 900;
            font-size: 14px;
            text-transform: uppercase;
            padding: 12px 22px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover { background-color: #4ade80 !important; }
        .btn-secondary {
            background-color: #ffffff !important;
            color: #000000 !important;
            border: 3px solid #15803d;
            font-weight: 900;
            font-size: 14px;
            text-transform: uppercase;
            padding: 12px 22px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-secondary:hover { background-color: #bbf7d0 !important; }

        /* CONTADORES REALES (ARRANCAN EN 0) */
        .hero-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            max-width: 680px;
        }
        .h-stat {
            background-color: #ffffff !important;
            border: 2px solid #16a34a;
            border-radius: 14px;
            padding: 14px;
            text-align: center;
        }
        .h-stat-num { font-size: 26px; font-weight: 900; color: #15803d !important; line-height: 1.1; }
        .h-stat-lbl { font-size: 11px; font-weight: 900; text-transform: uppercase; color: #000000 !important; margin-top: 4px; }

        /* SECCIONES */
        .section { background-color: #ffffff !important; padding: 52px 24px; border-bottom: 2px solid #bbf7d0; }
        .section-alt { background-color: #f0fdf4 !important; padding: 52px 24px; border-bottom: 2px solid #bbf7d0; }
        .sec-header { margin-bottom: 28px; }
        .sec-header h2 { font-size: 30px; font-weight: 900; color: #000000 !important; margin-bottom: 10px; }
        .sec-header p { font-size: 16px; color: #000000 !important; max-width: 920px; }

        /* BLOQUE 1: ¿QUÉ ES LA REFORESTACIÓN? */
        .concept-box {
            background-color: #dcfce7 !important;
            border: 3px solid #15803d;
            border-left: 10px solid #15803d;
            border-radius: 18px;
            padding: 28px;
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 24px;
            align-items: center;
        }
        @media (max-width: 850px) {
            .concept-box { grid-template-columns: 1fr; }
        }
        .concept-box p { font-size: 15px; color: #000000 !important; margin-bottom: 12px; }
        .concept-box p:last-child { margin-bottom: 0; }
        .concept-highlights {
            background-color: #ffffff !important;
            border: 2px solid #16a34a;
            border-radius: 14px;
            padding: 20px;
        }
        .concept-highlights h4 {
            font-size: 15px;
            font-weight: 900;
            text-transform: uppercase;
            color: #15803d !important;
            margin-bottom: 12px;
        }
        .concept-highlights ul { list-style: none; }
        .concept-highlights li {
            font-size: 14px;
            font-weight: 700;
            color: #000000 !important;
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .concept-highlights li i { color: #15803d; margin-top: 4px; }

        /* BLOQUE 2: ¿POR QUÉ DEBERÍAMOS REFORESTAR? (6 TARJETAS CON IMÁGENES + DATOS CLAVE) */
        .why-intro-banner {
            background-color: #ffffff !important;
            border: 2px solid #16a34a;
            border-left: 8px solid #15803d;
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 28px;
            font-size: 15px;
            color: #000000 !important;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 24px;
        }
        .info-card {
            background-color: #dcfce7 !important;
            border: 3px solid #16a34a;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .info-card-img-wrap {
            width: 100%;
            height: 200px;
            background-color: #bbf7d0 !important;
            border-bottom: 3px solid #16a34a;
            overflow: hidden;
        }
        .info-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .info-card-body {
            padding: 22px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .info-card-body h3 {
            font-size: 20px;
            font-weight: 900;
            color: #000000 !important;
            margin-bottom: 10px;
        }
        .info-card-body p {
            font-size: 14px;
            color: #000000 !important;
            margin-bottom: 14px;
        }
        .card-fact {
            background-color: #ffffff !important;
            border: 2px solid #15803d;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12.5px;
            font-weight: 800;
            color: #052e16 !important;
        }

        /* BLOQUE 3: ¿QUÉ IMPORTANCIA TIENE EL HACERLO? (AMPLIADO EN GENERAL) */
        .imp-lead {
            background-color: #dcfce7 !important;
            border: 3px solid #15803d;
            border-radius: 16px;
            padding: 24px 28px;
            margin-bottom: 28px;
        }
        .imp-lead h3 {
            font-size: 20px;
            font-weight: 900;
            color: #000000 !important;
            margin-bottom: 8px;
        }
        .imp-lead p {
            font-size: 15px;
            color: #000000 !important;
        }
        .imp-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 22px;
            margin-bottom: 30px;
        }
        .imp-card {
            background-color: #ffffff !important;
            border: 3px solid #15803d;
            border-top: 8px solid #22c55e;
            border-radius: 16px;
            padding: 24px;
        }
        .imp-num {
            display: inline-block;
            background-color: #4ade80 !important;
            border: 2px solid #14532d;
            color: #000000 !important;
            font-weight: 900;
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 8px;
            margin-bottom: 12px;
            text-transform: uppercase;
        }
        .imp-card h3 {
            font-size: 19px;
            font-weight: 900;
            color: #000000 !important;
            margin-bottom: 10px;
        }
        .imp-card p {
            font-size: 14px;
            color: #000000 !important;
            margin-bottom: 12px;
        }
        .imp-list {
            list-style: none;
            border-top: 2px dashed #86efac;
            padding-top: 10px;
        }
        .imp-list li {
            font-size: 13px;
            font-weight: 700;
            color: #000000 !important;
            margin-bottom: 6px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .imp-list li i { color: #15803d; margin-top: 3px; }

        .cta-banner {
            background-color: #4ade80 !important;
            border: 3px solid #14532d;
            border-radius: 18px;
            padding: 26px 28px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
        }
        .cta-banner h3 { font-size: 22px; font-weight: 900; color: #000000 !important; margin-bottom: 4px; }
        .cta-banner p { font-size: 14px; font-weight: 700; color: #000000 !important; max-width: 720px; }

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
                <a href="{{ route('inicio') }}" class="activo">Inicio</a>
                <a href="{{ route('mapa') }}">Mapa</a>
                <a href="{{ route('especies') }}">Especies</a>
                <a href="{{ route('jornadas') }}">Bitácora</a>
                <a href="{{ route('estadisticas') }}">Impacto</a>
                <span class="user-badge"><i class="fa-solid fa-user-graduate"></i> Julian Ramirez (3°B)</span>
            </div>
        </div>
    </nav>

    <!-- ENCABEZADO / PORTADA -->
    <header class="hero">
        <div class="container">
            <span class="pill"><i class="fa-solid fa-leaf"></i> Iniciativa Ambiental • Creando Vida</span>
            <h1>Reforestación Integral para un Futuro Sostenible</h1>
            <p>
                <strong>Creando Vida – Unión CBTA 35</strong> es una plataforma dedicada a promover la conciencia ecológica, planear jornadas de plantación con especies nativas y dar seguimiento real a cada árbol sembrado en beneficio de nuestras comunidades y del planeta.
            </p>

            <div class="hero-btns">
                <a href="{{ route('mapa') }}" class="btn-primary"><i class="fa-solid fa-map-location-dot"></i> Explorar Mapa</a>
                <a href="{{ route('especies') }}" class="btn-secondary"><i class="fa-solid fa-tree"></i> Catálogo de Especies</a>
            </div>

            <div class="hero-stats">
                <div class="h-stat">
                    <div class="h-stat-num" id="inicio-arboles">0</div>
                    <div class="h-stat-lbl">Árboles Plantados</div>
                </div>
                <div class="h-stat">
                    <div class="h-stat-num" id="inicio-jornadas">0</div>
                    <div class="h-stat-lbl">Jornadas Reales</div>
                </div>
                <div class="h-stat">
                    <div class="h-stat-num">6</div>
                    <div class="h-stat-lbl">Especies Nativas</div>
                </div>
            </div>
        </div>
    </header>

    <!-- SECCIÓN 1: ¿QUÉ ES LA REFORESTACIÓN? -->
    <section class="section">
        <div class="container">
            <div class="sec-header">
                <span class="pill"><i class="fa-solid fa-book-open"></i> Concepto Fundamental</span>
                <h2>¿Qué es la reforestación?</h2>
            </div>

            <div class="concept-box">
                <div>
                    <p>
                        La <strong>reforestación</strong> es el proceso planificado de volver a poblar con árboles y vegetación nativa aquellas zonas que han perdido su cubierta forestal a causa de la deforestación, los incendios, la expansión urbana, la agricultura intensiva o el desgaste del suelo.
                    </p>
                    <p>
                        Lejos de consistir únicamente en plantar un árbol al azar, una reforestación efectiva implica analizar el <strong>clima, la altitud y el tipo de suelo</strong> de cada región, elegir especies nativas adaptadas al ecosistema, preparar adecuadamente el terreno y garantizar su riego y cuidado durante los primeros años de vida para asegurar su supervivencia.
                    </p>
                </div>
                <div class="concept-highlights">
                    <h4>Pilares de una reforestación exitosa</h4>
                    <ul>
                        <li><i class="fa-solid fa-circle-check"></i><span>Selección de especies nativas propias del ecosistema local.</span></li>
                        <li><i class="fa-solid fa-circle-check"></i><span>Preparación adecuada del suelo y apertura correcta de cepas.</span></li>
                        <li><i class="fa-solid fa-circle-check"></i><span>Riego de auxilio, protección y monitoreo continuo en bitácora.</span></li>
                        <li><i class="fa-solid fa-circle-check"></i><span>Participación activa y corresponsable de toda la sociedad.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN 2: ¿POR QUÉ DEBERÍAMOS REFORESTAR? (EN GENERAL + 6 TARJETAS CON IMÁGENES) -->
    <section class="section-alt">
        <div class="container">
            <div class="sec-header">
                <span class="pill"><i class="fa-solid fa-earth-americas"></i> Razones Ambientales y Globales</span>
                <h2>¿Por qué deberíamos reforestar?</h2>
                <p>
                    Cada año el planeta pierde millones de hectáreas de bosques y selvas, acelerando el cambio climático, la escasez de agua y la extinción de especies. Reforestar es una de las soluciones naturales más efectivas y accesibles para revertir el deterioro ambiental por seis razones esenciales:
                </p>
            </div>

            <div class="why-intro-banner">
                <strong><i class="fa-solid fa-globe"></i> Una urgencia compartida:</strong> Los bosques y áreas arboladas regulan el clima de la Tierra, producen gran parte del oxígeno que respiramos, abastecen de agua dulce a las ciudades y sostienen la biodiversidad. Sin una acción decidida para recuperar la cobertura vegetal, los ecosistemas pierden su capacidad de regenerarse.
            </div>

            <div class="info-grid">
                <!-- TARJETA 1 -->
                <div class="info-card">
                    <div class="info-card-img-wrap">
                        <img src="/img/clima.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/clima.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/clima.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/clima.png';}"
                             alt="Frena el Calentamiento Global">
                    </div>
                    <div class="info-card-body">
                        <div>
                            <h3>1. Frena el Calentamiento Global</h3>
                            <p>Los árboles actúan como sumideros naturales de carbono: absorben dióxido de carbono (CO₂) de la atmósfera durante la fotosíntesis y lo almacenan en su tronco, ramas y raíces durante décadas, reduciendo los gases de efecto invernadero que calientan el planeta.</p>
                        </div>
                        <div class="card-fact"><i class="fa-solid fa-chart-line"></i> Dato clave: Un árbol adulto absorbe en promedio 22 kg de CO₂ al año.</div>
                    </div>
                </div>

                <!-- TARJETA 2 -->
                <div class="info-card">
                    <div class="info-card-img-wrap">
                        <img src="/img/agua.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/agua.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/agua.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/agua.png';}"
                             alt="Produce y Filtra Agua Dulce">
                    </div>
                    <div class="info-card-body">
                        <div>
                            <h3>2. Produce y Filtra Agua Dulce</h3>
                            <p>Las copas de los árboles amortiguan la caída de la lluvia y sus raíces crean canales subterráneos que filtran y conducen el agua hacia los mantos freáticos, recargando ríos y acuíferos y previniendo tanto inundaciones como sequías extremas.</p>
                        </div>
                        <div class="card-fact"><i class="fa-solid fa-droplet"></i> Dato clave: Más del 75% del agua dulce accesible del mundo proviene de cuencas forestales.</div>
                    </div>
                </div>

                <!-- TARJETA 3 -->
                <div class="info-card">
                    <div class="info-card-img-wrap">
                        <img src="/img/suelo.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/suelo.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/suelo.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/suelo.png';}"
                             alt="Evita la Erosión y Deslaves">
                    </div>
                    <div class="info-card-body">
                        <div>
                            <h3>3. Evita la Erosión y Deslaves</h3>
                            <p>Sin raíces que sostengan la tierra, el viento y las lluvias torrenciales arrastran la capa fértil del suelo, provocando desertificación y deslaves. La vegetación fija el terreno, aporta nutrientes y devuelve fertilidad a suelos degradados.</p>
                        </div>
                        <div class="card-fact"><i class="fa-solid fa-seedling"></i> Dato clave: La hojarasca y raíces regeneran el suelo fértil y frenan la desertificación.</div>
                    </div>
                </div>

                <!-- TARJETA 4 -->
                <div class="info-card">
                    <div class="info-card-img-wrap">
                        <img src="/img/aire.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/aire.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/aire.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/aire.png';}"
                             alt="Purifica el Aire y Protege la Salud">
                    </div>
                    <div class="info-card-body">
                        <div>
                            <h3>4. Purifica el Aire y Protege la Salud</h3>
                            <p>El follaje funciona como un filtro natural que atrapa partículas suspendidas (polvo, humo y cenizas), absorbe gases contaminantes como óxidos de nitrógeno y ozono, y libera oxígeno puro indispensable para la salud respiratoria.</p>
                        </div>
                        <div class="card-fact"><i class="fa-solid fa-lungs"></i> Dato clave: Un árbol adulto produce alrededor de 118 kg de oxígeno puro cada año.</div>
                    </div>
                </div>

                <!-- TARJETA 5 -->
                <div class="info-card">
                    <div class="info-card-img-wrap">
                        <img src="/img/fauna.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/fauna.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/fauna.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/fauna.png';}"
                             alt="Salva Especies y Polinizadores">
                    </div>
                    <div class="info-card-body">
                        <div>
                            <h3>5. Salva Especies y Polinizadores</h3>
                            <p>Los bosques albergan cerca del 80% de la biodiversidad terrestre. Reforestar reconstruye hábitats y corredores biológicos para aves, mamíferos, insectos y polinizadores (abejas y mariposas) de los que depende nuestra seguridad alimentaria.</p>
                        </div>
                        <div class="card-fact"><i class="fa-solid fa-bee"></i> Dato clave: Más del 75% de los cultivos alimentarios dependen de la polinización.</div>
                    </div>
                </div>

                <!-- TARJETA 6 -->
                <div class="info-card">
                    <div class="info-card-img-wrap">
                        <img src="/img/urbano.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/urbano.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/urbano.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/urbano.png';}"
                             alt="Regula el Clima Urbano">
                    </div>
                    <div class="info-card-body">
                        <div>
                            <h3>6. Regula el Clima Urbano</h3>
                            <p>En pueblos y ciudades, el concreto y el asfalto retienen el calor creando "islas térmicas". Los árboles proporcionan sombra directa, refrescan el ambiente mediante evapotranspiración y reducen la contaminación acústica en espacios públicos.</p>
                        </div>
                        <div class="card-fact"><i class="fa-solid fa-temperature-arrow-down"></i> Dato clave: Las zonas arboladas reducen entre 2 °C y 5 °C la temperatura urbana.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN 3: ¿QUÉ IMPORTANCIA TIENE EL HACERLO? (AMPLIADA EN GENERAL) -->
    <section class="section">
        <div class="container">
            <div class="sec-header">
                <span class="pill"><i class="fa-solid fa-star"></i> Trascendencia Ecológica, Social y Humana</span>
                <h2>¿Qué importancia tiene el hacerlo?</h2>
                <p>
                    Reforestar no es solo una actividad ecológica: es una inversión directa en la supervivencia, la salud, la economía y el bienestar de toda la sociedad frente a los desafíos ambientales del siglo XXI.
                </p>
            </div>

            <div class="imp-lead">
                <h3><i class="fa-solid fa-seedling"></i> ¿Por qué es fundamental pasar de la preocupación a la acción?</h3>
                <p>
                    La degradación ambiental afecta a todas las personas por igual, sin importar dónde vivan. Cuando las comunidades, escuelas y ciudadanos participan activamente en la reforestación, se detiene el deterioro de los ecosistemas, se asegura el abasto futuro de agua y aire limpio, y se construye una cultura de respeto hacia la naturaleza capaz de transformar nuestro entorno de forma permanente.
                </p>
            </div>

            <div class="imp-grid">
                <div class="imp-card">
                    <span class="imp-num">01 • EQUILIBRIO ECOLÓGICO</span>
                    <h3>Restauración de Ecosistemas Dañados</h3>
                    <p>Permite que áreas deforestadas o erosionadas recuperen su ciclo natural de vida, devolviendo fertilidad a la tierra y restableciendo la cadena trófica de plantas y animales.</p>
                    <ul class="imp-list">
                        <li><i class="fa-solid fa-check"></i><span>Frena la pérdida irreversible de suelos fértiles.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Reconecta fragmentos de bosques y áreas verdes aisladas.</span></li>
                    </ul>
                </div>

                <div class="imp-card">
                    <span class="imp-num">02 • SEGURIDAD HÍDRICA</span>
                    <h3>Garantía de Agua para el Futuro</h3>
                    <p>Sin árboles las montañas y planicies pierden su capacidad de retener la lluvia. Reforestar protege las cuencas hidrográficas que abastecen de agua potable a millones de habitantes.</p>
                    <ul class="imp-list">
                        <li><i class="fa-solid fa-check"></i><span>Mantiene vivos manantiales, ríos y mantos subterráneos.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Reduce el riesgo de inundaciones y deslaves en temporada de lluvias.</span></li>
                    </ul>
                </div>

                <div class="imp-card">
                    <span class="imp-num">03 • SALUD PÚBLICA</span>
                    <h3>Prevención de Enfermedades y Bienestar</h3>
                    <p>Vivir cerca de áreas arboladas disminuye la exposición a contaminantes atmosféricos, reduce el estrés y mejora tanto la salud física como la salud mental de las personas.</p>
                    <ul class="imp-list">
                        <li><i class="fa-solid fa-check"></i><span>Disminuye padecimientos respiratorios asociados al polvo y esmog.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Brinda espacios frescos y seguros para la convivencia comunitaria.</span></li>
                    </ul>
                </div>

                <div class="imp-card">
                    <span class="imp-num">04 • CULTURA AMBIENTAL</span>
                    <h3>Educación y Corresponsabilidad Ciudadana</h3>
                    <p>Involucrar a jóvenes y familias en la plantación y cuidado de árboles genera conciencia real sobre el valor de los recursos naturales y fomenta hábitos sostenibles.</p>
                    <ul class="imp-list">
                        <li><i class="fa-solid fa-check"></i><span>Convierte a cada persona en agente activo de cambio ambiental.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Fortalece el trabajo colaborativo y el compromiso social.</span></li>
                    </ul>
                </div>

                <div class="imp-card">
                    <span class="imp-num">05 • JUSTICIA INTERGENERACIONAL</span>
                    <h3>Un Legado Vivo para Próximas Generaciones</h3>
                    <p>Un árbol tarda años en alcanzar su madurez, pero vive décadas o siglos. Reforestar hoy es asegurar que las futuras generaciones hereden un planeta habitable y biodiverso.</p>
                    <ul class="imp-list">
                        <li><i class="fa-solid fa-check"></i><span>Sus beneficios ambientales crecen y se multiplican con el tiempo.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Repara hoy el daño ecológico acumulado durante décadas.</span></li>
                    </ul>
                </div>

                <div class="imp-card">
                    <span class="imp-num">06 • RESILIENCIA CLIMÁTICA</span>
                    <h3>Defensa Natural ante Eventos Extremos</h3>
                    <p>Ante ondas de calor, sequías prolongadas y vientos intensos cada vez más frecuentes, las masas forestales actúan como escudos naturales que protegen cultivos y poblaciones.</p>
                    <ul class="imp-list">
                        <li><i class="fa-solid fa-check"></i><span>Amortigua temperaturas extremas y protege contra heladas.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Sostiene la productividad agrícola y la estabilidad ambiental.</span></li>
                    </ul>
                </div>
            </div>

            <!-- LLAMADO A LA ACCIÓN FINAL -->
            <div class="cta-banner">
                <div>
                    <h3>¿Listo para sumar tu esfuerzo a la reforestación?</h3>
                    <p>Consulta el mapa de ubicación, conoce las especies nativas recomendadas o registra tus jornadas de plantación en la bitácora.</p>
                </div>
                <a href="{{ route('jornadas') }}" class="btn-secondary"><i class="fa-solid fa-clipboard-list"></i> Ir a Bitácora</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <strong>CREANDO VIDA • UNIÓN CBTA 35</strong>
        Plataforma de Reforestación Integral y Educación Ambiental • Centro de Bachillerato Tecnológico Agropecuario No. 35 (2026)
    </footer>

    <!-- SINCRONIZACIÓN REAL CON LA BITÁCORA (0 SI AÚN NO HAY REGISTROS) -->
    <script>
        const STORAGE_KEY = 'creando_vida_jornadas_cbta35';
        const data = localStorage.getItem(STORAGE_KEY);
        const jornadas = data ? JSON.parse(data) : [];

        let totalArboles = 0;
        jornadas.forEach(j => {
            totalArboles += parseInt(j.arboles, 10) || 0;
        });

        document.getElementById('inicio-arboles').textContent = totalArboles;
        document.getElementById('inicio-jornadas').textContent = jornadas.length;
    </script>
</body>
</html>