<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incentivos 2026 - Etapa II</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Mono:wght@400;500&family=Inter:wght@300;400;600&display=swap');

        body {
            margin: 0;
            padding: 0;
            background-color: #12081a; /* night */
            font-family: 'Cormorant Garamond', 'Georgia', serif;
            color: #ffffff;
            -webkit-font-smoothing: antialiased;
        }

        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #050207; /* ink */
            padding-bottom: 60px;
        }

        .main-card {
            max-width: 600px;
            margin: 40px auto;
            background-color: #12081a; /* night */
            border: 1px solid rgba(255, 255, 255, 0.05);
            overflow: hidden;
        }

        .top-brand-line {
            height: 2px;
            background-color: #FDBE12; /* gold */
            width: 100%;
        }

        .header-section {
            padding: 50px 40px 40px 40px;
            text-align: center;
        }

        .pill-tag {
            display: inline-block;
            border: 1px solid rgba(214, 223, 47, 0.2); /* gold-lt/20 */
            background-color: rgba(214, 223, 47, 0.02);
            color: #D4DF2F; /* gold-lt */
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            padding: 6px 16px;
            letter-spacing: 4px;
            margin-bottom: 30px;
        }

        .main-title {
            font-family: 'Playfair Display', 'Georgia', serif;
            font-size: 42px;
            line-height: 1.1;
            color: #ffffff;
            font-weight: 400;
            margin: 0 0 10px 0;
        }

        .main-title em {
            font-style: italic;
            color: #D4DF2F; /* gold-lt */
        }

        .subtitle {
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 5px;
            text-transform: uppercase;
            font-weight: 500;
            margin-top: 15px;
        }

        .content {
            padding: 20px 40px 40px 40px;
            text-align: center;
        }

        .welcome-tag {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            color: #FDBE12; /* gold */
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .user-name {
            font-family: 'Playfair Display', 'Georgia', serif;
            font-size: 32px;
            color: #ffffff;
            margin-bottom: 25px;
            font-style: italic;
        }

        .info-text {
            font-size: 18px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 35px;
            font-weight: 300;
        }

        .project-title {
            color: #ffffff;
            border-bottom: 1px solid rgba(253, 190, 18, 0.3);
            font-style: italic;
        }

        /* Contenedor de Estado Estilo param-card de la Web */
        .status-box {
            background-color: rgba(30, 13, 43, 0.4); /* deep/40 */
            border: 1px solid rgba(253, 190, 18, 0.1);
            padding: 30px 20px;
            margin-bottom: 45px;
            position: relative;
        }

        .status-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background-color: #D4DF2F; /* gold-lt */
        }

        .status-label {
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: block;
        }

        .status-code {
            font-family: 'Playfair Display', 'Georgia', serif;
            font-size: 32px;
            color: #FDBE12; /* gold */
            font-style: italic;
            letter-spacing: 1px;
        }

        .action-container {
            padding: 20px 20px 40px 20px;
            text-align: center;
        }

        .action-title {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: rgba(255, 255, 255, 0.5);
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .btn-premium {
            display: inline-block;
            background-color: #FDBE12; /* gold */
            color: #050207 !important; /* ink */
            font-family: 'DM Mono', monospace;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 16px 36px;
            text-decoration: none;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .portal-link {
            font-family: 'Inter', sans-serif;
            color: rgba(255, 255, 255, 0.4);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: none;
            border-bottom: 1px solid rgba(253, 190, 18, 0.2);
            padding-bottom: 2px;
        }

        .footer {
            padding: 50px 40px;
            text-align: center;
            background-color: #050207; /* ink */
            border-top: 1px solid rgba(255, 255, 255, 0.02);
        }

        .footer-legal {
            font-family: 'Inter', sans-serif;
            font-size: 9px;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 2px;
            text-transform: uppercase;
            line-height: 2;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="main-card">
            <div class="top-brand-line"></div>
            
            <nav style="padding: 35px 0 25px 0; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.03);">
                <img src="{{ asset('resources/imagenes/logo_incentivos.svg') }}"
                     alt="Logo Incentivos"
                     style="height: 65px; width: auto; display: inline-block; border: 0;">
            </nav>

            <div class="header-section">
                <div class="pill-tag"><span style="color: #00ff00; font-size: 8px; vertical-align: middle;">●</span> Documentación Recibida</div>
                <h1 class="main-title">Etapa II<br><em>en evaluación.</em></h1>
                <div class="subtitle">Componentes Técnicos en Revisión</div>
            </div>

            <div class="content">
                <div class="welcome-tag">Proponente Identificado</div>
                <div class="user-name">{{ mb_strtoupper($proyecto->user->name ?? 'SOCIO') }}</div>

                <p class="info-text">
                    Tu propuesta titulada <span class="project-highlight">"{{ mb_strtoupper($proyecto->titulo ?? 'SIN TÍTULO') }}"</span> ha pasado a la fase de revisión.
                    <br><br>
                    La documentación técnica junto con los jurados asignados serán los componentes determinantes para la calificación final.
                </p>

                <div class="status-box">
                    <span class="status-label">Estado Actual de la Obra</span>
                    <div class="status-code">En Revisión</div>
                </div>

                <div class="action-container">
                    <div class="action-title">
                        Haz seguimiento a tu postulación por cada etapa.<br>
                        <span style="color: #D4DF2F; font-weight: 600;">RESULTADOS: 4 DE JUNIO DE 2026</span>
                    </div>

                    <a href="{{ url(route('inscritos.publico')) }}" class="btn-premium">
                        Ver mi estado →
                    </a>

                    <div style="margin-top: 45px;">
                        <a href="https://incentivos.actores.tech" class="portal-link">
                            Regresar al portal principal
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer">
                <img src="https://incentivos.actores.tech/resources/imagenes/logo.png" 
                     alt="Logo Actores" 
                     width="110" 
                     style="display: block; margin: 0 auto 25px auto; border: 0; opacity: 0.8;">
                
                <div class="footer-legal">
                    ACTORES S.C.G. • SOCIEDAD COLOMBIANA DE GESTIÓN<br>
                    SISTEMA DE INCENTIVOS TEATRALES 2026<br>
                    <span style="color: #D4DF2F; font-weight: 600; display: block; margin-top: 15px;">MENSAJE DEL SISTEMA • NO RESPONDER</span>
                </div>
            </div>
        </div>
    </div>
</body>

</html>