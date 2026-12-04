<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Bitácora de Jornadas | Creando Vida - Unión CBTA 35</title>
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
        .page-header p { font-size: 15px; color: #000000 !important; max-width: 820px; }

        /* CONTENIDO PRINCIPAL */
        .section { background-color: #ffffff !important; padding: 42px 24px; }

        /* RESUMEN DE CONTADORES EN VIVO */
        .mini-kpis {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 32px;
        }
        .mini-kpi {
            background-color: #86efac !important;
            border: 3px solid #16a34a;
            border-radius: 16px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .mini-kpi-icon {
            width: 46px; height: 46px;
            background-color: #15803d;
            color: #ffffff;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .mini-kpi-num { font-size: 28px; font-weight: 900; color: #000000 !important; line-height: 1.1; }
        .mini-kpi-lbl { font-size: 12px; font-weight: 900; text-transform: uppercase; color: #000000 !important; }

        /* FORMULARIO PARA REGISTRAR JORNADA REAL */
        .form-panel {
            background-color: #f0fdf4 !important;
            border: 3px solid #22c55e;
            border-left: 10px solid #16a34a;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 38px;
        }
        .form-panel h2 { font-size: 24px; font-weight: 900; color: #000000 !important; margin-bottom: 8px; }
        .form-panel p { font-size: 14px; color: #000000 !important; margin-bottom: 18px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            margin-bottom: 6px;
            color: #000000 !important;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #15803d;
            border-radius: 10px;
            background-color: #ffffff !important;
            color: #000000 !important;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
        }
        .btn-save {
            background-color: #22c55e !important;
            color: #000000 !important;
            border: 2px solid #14532d;
            font-weight: 900;
            font-size: 13px;
            text-transform: uppercase;
            padding: 14px 26px;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-save:hover { background-color: #4ade80 !important; }

        /* ENCABEZADO DEL HISTORIAL */
        .historial-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .historial-header h2 { font-size: 26px; font-weight: 900; color: #000000 !important; }
        .ciclo-badge {
            background-color: #bbf7d0 !important;
            border: 2px solid #15803d;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 900;
            color: #000000 !important;
        }

        /* ESTADO VACÍO (CUANDO AÚN NO HAY JORNADAS) */
        .empty-state {
            background-color: #dcfce7 !important;
            border: 3px dashed #16a34a;
            border-radius: 20px;
            padding: 48px 24px;
            text-align: center;
        }
        .empty-icon {
            width: 64px; height: 64px;
            background-color: #4ade80 !important;
            border: 2px solid #14532d;
            color: #000000 !important;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 14px;
        }
        .empty-state h3 { font-size: 22px; font-weight: 900; color: #000000 !important; margin-bottom: 8px; }
        .empty-state p { font-size: 15px; color: #000000 !important; max-width: 560px; margin: 0 auto; }

        /* TARJETAS DE JORNADAS REALES REGISTRADAS */
        .jornadas-list { display: flex; flex-direction: column; gap: 20px; }
        .jornada-card {
            background-color: #dcfce7 !important;
            border: 3px solid #22c55e;
            border-left: 10px solid #15803d;
            border-radius: 18px;
            padding: 24px;
        }
        .jornada-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .estado-tag {
            background-color: #4ade80 !important;
            color: #000000 !important;
            border: 2px solid #14532d;
            font-size: 12px;
            font-weight: 900;
            padding: 4px 12px;
            border-radius: 999px;
            text-transform: uppercase;
        }
        .fecha-tag { font-size: 13px; font-weight: 900; color: #000000 !important; }
        .jornada-card h3 { font-size: 21px; font-weight: 900; color: #000000 !important; margin-bottom: 6px; }
        .jornada-desc { font-size: 14px; color: #000000 !important; margin-bottom: 16px; }

        .jornada-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
            background-color: #ffffff !important;
            border: 2px solid #16a34a;
            border-radius: 12px;
            padding: 14px 16px;
        }
        .meta-item span { display: block; font-size: 11px; font-weight: 900; text-transform: uppercase; color: #15803d !important; }
        .meta-item strong { font-size: 15px; font-weight: 900; color: #000000 !important; }

        .btn-delete {
            background-color: #ffffff !important;
            color: #000000 !important;
            border: 2px solid #14532d;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            margin-top: 14px;
        }
        .btn-delete:hover { background-color: #bbf7d0 !important; }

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
                <a href="{{ route('jornadas') }}" class="activo">Bitácora</a>
                <a href="{{ route('estadisticas') }}">Impacto</a>
                <span class="user-badge"><i class="fa-solid fa-user-graduate"></i> Julian Ramirez (3°B)</span>
            </div>
        </div>
    </nav>

    <!-- ENCABEZADO -->
    <header class="page-header">
        <div class="container">
            <span class="pill"><i class="fa-solid fa-clipboard-list"></i> Control de Campo • CBTa No. 35</span>
            <h1>Bitácora Oficial de Brigadas y Jornadas</h1>
            <p>
                Registra aquí únicamente las jornadas reales de reforestación, apertura de cepas y riego que realicemos dentro del <strong>CBTa No. 35</strong>. Cada registro se guarda automáticamente para llevar el historial verídico del proyecto.
            </p>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="section">
        <div class="container">

            <!-- CONTADORES EN TIEMPO REAL -->
            <div class="mini-kpis">
                <div class="mini-kpi">
                    <div class="mini-kpi-icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <div>
                        <div class="mini-kpi-num" id="total-jornadas">0</div>
                        <div class="mini-kpi-lbl">Jornadas Registradas</div>
                    </div>
                </div>
                <div class="mini-kpi">
                    <div class="mini-kpi-icon"><i class="fa-solid fa-tree"></i></div>
                    <div>
                        <div class="mini-kpi-num" id="total-arboles">0</div>
                        <div class="mini-kpi-lbl">Árboles Plantados</div>
                    </div>
                </div>
                <div class="mini-kpi">
                    <div class="mini-kpi-icon"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <div class="mini-kpi-num" id="total-alumnos">0</div>
                        <div class="mini-kpi-lbl">Participantes Acumulados</div>
                    </div>
                </div>
            </div>

            <!-- FORMULARIO DE NUEVA JORNADA REAL -->
            <div class="form-panel">
                <span class="pill"><i class="fa-solid fa-plus-circle"></i> Nueva Actividad en el Plantel</span>
                <h2>Registrar Jornada Realizada en el CBTa 35</h2>
                <p>Llena los datos cuando terminemos una actividad de plantación o mantenimiento en el plantel.</p>

                <form id="form-jornada" onsubmit="guardarJornada(event)">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Zona o Sector del CBTa 35</label>
                            <input type="text" id="j-sector" placeholder="Ej. Perímetro Norte / Jardineras" required>
                        </div>
                        <div class="form-group">
                            <label>Fecha de la Jornada</label>
                            <input type="date" id="j-fecha" required>
                        </div>
                        <div class="form-group">
                            <label>Estado de la Actividad</label>
                            <select id="j-estado">
                                <option value="Completada">Completada</option>
                                <option value="Seguimiento de Riego">Seguimiento de Riego</option>
                                <option value="Preparación de Cepas">Preparación de Cepas</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Especie Plantada</label>
                            <select id="j-especie">
                                <option value="Encino Nativo">Encino Nativo</option>
                                <option value="Fresno">Fresno</option>
                                <option value="Mezquite">Mezquite</option>
                                <option value="Pino Moctezuma">Pino Moctezuma</option>
                                <option value="Tepozán">Tepozán</option>
                                <option value="Huizache">Huizache</option>
                                <option value="Mixta (Varias Nativas)">Mixta (Varias Nativas)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Árboles Plantados</label>
                            <input type="number" id="j-arboles" min="1" placeholder="Ej. 25" required>
                        </div>
                        <div class="form-group">
                            <label>Brigada / Grupo</label>
                            <input type="text" id="j-brigada" value="3°B • CBTA 35" required>
                        </div>
                        <div class="form-group">
                            <label>Número de Participantes</label>
                            <input type="number" id="j-participantes" min="1" placeholder="Ej. 18" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 18px;">
                        <label>Descripción de Actividades Realizadas</label>
                        <textarea id="j-desc" rows="2" placeholder="Ej. Apertura de cepas de 40x40 cm, aplicación de composta y primer riego de auxilio." required></textarea>
                    </div>

                    <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Guardar Jornada en Bitácora</button>
                </form>
            </div>

            <!-- HISTORIAL DE BRIGADAS REALES -->
            <div class="historial-header">
                <h2><i class="fa-solid fa-book"></i> Historial de Brigadas Realizadas</h2>
                <span class="ciclo-badge">Ciclo Escolar 2026 • CBTa 35</span>
            </div>

            <div id="contenedor-jornadas"></div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <strong>CREANDO VIDA • UNIÓN CBTA 35</strong>
        Centro de Bachillerato Tecnológico Agropecuario No. 35 • Proyecto de Reforestación y Educación Ambiental (2026)
    </footer>

    <!-- SCRIPT DE BITÁCORA LIMPIA Y PERSISTENTE -->
    <script>
        const STORAGE_KEY = 'creando_vida_jornadas_cbta35';

        // Establecer fecha de hoy por defecto en el input
        document.getElementById('j-fecha').valueAsDate = new Date();

        function obtenerJornadas() {
            const data = localStorage.getItem(STORAGE_KEY);
            return data ? JSON.parse(data) : [];
        }

        function formatearFecha(fechaISO) {
            if (!fechaISO) return '';
            const [y, m, d] = fechaISO.split('-');
            const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
            return `${d} ${meses[parseInt(m, 10) - 1]} ${y}`;
        }

        function renderizarJornadas() {
            const jornadas = obtenerJornadas();
            const contenedor = document.getElementById('contenedor-jornadas');

            // Actualizar contadores superiores
            let sumaArboles = 0;
            let sumaAlumnos = 0;
            jornadas.forEach(j => {
                sumaArboles += parseInt(j.arboles, 10) || 0;
                sumaAlumnos += parseInt(j.participantes, 10) || 0;
            });

            document.getElementById('total-jornadas').textContent = jornadas.length;
            document.getElementById('total-arboles').textContent = sumaArboles;
            document.getElementById('total-alumnos').textContent = sumaAlumnos;

            // Si aún no hay jornadas registradas, mostrar aviso limpio
            if (jornadas.length === 0) {
                contenedor.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fa-solid fa-seedling"></i></div>
                        <h3>Aún no hay jornadas registradas</h3>
                        <p>
                            La bitácora está limpia y lista para comenzar. Cuando realicemos nuestra primera jornada de reforestación en el <strong>CBTa No. 35</strong>, regístrala en el formulario de arriba para que aparezca aquí.
                        </p>
                    </div>
                `;
                return;
            }

            // Mostrar las jornadas reales registradas
            let html = '<div class="jornadas-list">';
            jornadas.forEach((j, index) => {
                html += `
                    <div class="jornada-card">
                        <div class="jornada-top">
                            <span class="estado-tag">${j.estado}</span>
                            <span class="fecha-tag"><i class="fa-regular fa-calendar"></i> ${formatearFecha(j.fecha)}</span>
                        </div>
                        <h3>${j.sector}</h3>
                        <p class="jornada-desc">${j.desc}</p>
                        <div class="jornada-meta">
                            <div class="meta-item">
                                <span>Especie</span>
                                <strong>${j.especie}</strong>
                            </div>
                            <div class="meta-item">
                                <span>Árboles</span>
                                <strong>${j.arboles} ejemplares</strong>
                            </div>
                            <div class="meta-item">
                                <span>Brigada</span>
                                <strong>${j.brigada}</strong>
                            </div>
                            <div class="meta-item">
                                <span>Participantes</span>
                                <strong>${j.participantes} alumnos</strong>
                            </div>
                        </div>
                        <button class="btn-delete" onclick="eliminarJornada(${index})">
                            <i class="fa-solid fa-trash-can"></i> Eliminar registro
                        </button>
                    </div>
                `;
            });
            html += '</div>';
            contenedor.innerHTML = html;
        }

        function guardarJornada(e) {
            e.preventDefault();

            const nueva = {
                sector: document.getElementById('j-sector').value.trim(),
                fecha: document.getElementById('j-fecha').value,
                estado: document.getElementById('j-estado').value,
                especie: document.getElementById('j-especie').value,
                arboles: parseInt(document.getElementById('j-arboles').value, 10),
                brigada: document.getElementById('j-brigada').value.trim(),
                participantes: parseInt(document.getElementById('j-participantes').value, 10),
                desc: document.getElementById('j-desc').value.trim()
            };

            const jornadas = obtenerJornadas();
            jornadas.unshift(nueva); // Agrega la más reciente arriba
            localStorage.setItem(STORAGE_KEY, JSON.stringify(jornadas));

            document.getElementById('form-jornada').reset();
            document.getElementById('j-fecha').valueAsDate = new Date();
            document.getElementById('j-brigada').value = '3°B • CBTA 35';

            renderizarJornadas();
        }

        function eliminarJornada(indice) {
            if (!confirm('¿Seguro que deseas eliminar este registro de la bitácora?')) return;
            const jornadas = obtenerJornadas();
            jornadas.splice(indice, 1);
            localStorage.setItem(STORAGE_KEY, JSON.stringify(jornadas));
            renderizarJornadas();
        }

        // Cargar estado inicial al abrir la página
        renderizarJornadas();
    </script>
</body>
</html>