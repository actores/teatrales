<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incentivos 2026 - Etapa II</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;700;900&display=swap');

        body {
            margin: 0;
            padding: 0;
            background-color: #000000;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
            color: #ffffff;
        }

        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #ffffff;
            padding-bottom: 60px;
        }

        .main-card {
            max-width: 600px;
            margin: 40px auto;
            background-color: #000000;
            border: 1px solid #1a1a1a;
            overflow: hidden;
        }

        .industrial-header {
            background-color: #ff6600;
            padding: 60px 20px;
            text-align: center;
            border-bottom: 15px solid #000000;
        }

        .hud-tag {
            display: inline-block;
            background-color: #000000;
            color: #ffffff;
            font-family: monospace;
            font-size: 10px;
            padding: 5px 15px;
            letter-spacing: 4px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .font-bebas {
            font-family: 'Bebas Neue', 'Arial Black', sans-serif;
        }

        .main-title {
            font-size: 70px;
            line-height: 0.85;
            color: #000000;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: -2px;
        }

        .content {
            padding: 50px 40px;
            text-align: center;
        }

        .welcome-tag {
            font-size: 12px;
            color: #ff6600;
            font-weight: 900;
            letter-spacing: 5px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .user-name {
            font-size: 42px;
            line-height: 0.9;
            color: #ffffff;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .info-text {
            font-size: 14px;
            line-height: 1.8;
            color: #888888;
            margin-bottom: 35px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .project-title {
            color: #ffffff;
            font-weight: 900;
            border-bottom: 2px solid #ff6600;
        }

        .status-box {
            background-color: #080808;
            border: 2px dashed #333;
            padding: 40px 20px;
            text-align: center;
            margin-bottom: 40px;
        }

        .status-label {
            font-size: 10px;
            font-weight: 900;
            color: #ff6600;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 15px;
            display: block;
        }

        .status-code {
            font-size: 40px;
            color: #ffffff;
            letter-spacing: 2px;
            line-height: 1;
            text-transform: uppercase;
        }

        .action-container {
            background-color: #ffffff;
            padding: 60px 30px;
            text-align: center;
        }

        .action-title {
            font-size: 26px;
            color: #000000;
            line-height: 1.1;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        .btn-industrial {
            background-color: #000000;
            color: #ffffff !important;
            padding: 20px 35px;
            text-decoration: none;
            font-size: 24px;
            letter-spacing: 3px;
            display: inline-block;
            border: 4px solid #000000;
            box-shadow: 8px 8px 0px #ff6600;
            text-transform: uppercase;
        }

        .footer {
            padding: 50px 20px;
            text-align: center;
            background-color: #000000;
        }

        .footer-legal {
            font-size: 9px;
            color: #ffffff;
            letter-spacing: 2px;
            text-transform: uppercase;
            line-height: 2;
            opacity: 0.5;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="main-card">
            <!-- Navegación -->
            <nav style="background-color: #000000; width: 100%; border-bottom: 1px solid #1a1a1a; text-align: center;">
                <div style="max-width: 600px; margin: 0 auto; padding: 50px 0 30px 0;">

                    <!-- Contenedor de Texto con centrado forzado -->
                    <div style="text-align: center; width: 100%; margin-bottom: 35px;">
                        <div style="color: #ffffff; font-family: 'Arial', sans-serif; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 4px; display: inline-block;">
                            ACTORES S.C.G.
                        </div>
                    </div>

                    <!-- Contenedor de Imagen -->
                    <div style="text-align: center; width: 100%;">
                        <img src="https://incentivos.actores.tech/resources/imagenes/logo_incentivos.svg"
                            alt="Logo Incentivos"
                            style="height: 100px; width: auto; display: inline-block; border: 0;">
                    </div>

                </div>
            </nav>

            <!-- Cabecera -->
            <div class="industrial-header">
                <div class="hud-tag"><span style="color: #00ff00;">●</span> ESTADO_ACTUALIZADO</div>
                <h1 class="font-bebas main-title">
                    ETAPA II<br><span style="color: #ffffff; letter-spacing: 3px;">RECIBIDA</span></h1>
            </div>

            <div class="content">
                <div class="welcome-tag font-bebas">PROPONENTE IDENTIFICADO</div>
                <div class="font-bebas user-name">{{ mb_strtoupper($proyecto->user->name ?? 'SOCIO') }}</div>

                <p class="info-text">
                    TU PROPUESTA TITULADA <span class="project-title">"{{ mb_strtoupper($proyecto->titulo) }}"</span> HA PASADO A REVISIÓN.
                    <br><br>
                    LA DOCUMENTACIÓN TÉCNICA JUNTO CON LOS JURADOS ASIGNADOS SERÁN LOS COMPONENTES DETERMINANTES PARA LA CALIFICACIÓN FINAL.
                </p>

                <div class="status-box">
                    <span class="status-label">ESTADO ACTUAL</span>
                    <div class="font-bebas status-code">EN REVISIÓN</div>
                </div>

                <div class="action-container" style="background-color: #ffffff; padding: 60px 30px; text-align: center;">

                    <!-- Título ajustado para que no se vea gigante -->
                    <div class="font-bebas action-title" style="font-family: 'Bebas Neue', 'Arial Black', sans-serif; font-size: 24px; color: #000000; line-height: 1.1; margin-bottom: 30px; text-transform: uppercase; letter-spacing: 1px;">
                        HAZ SEGUIMIENTO A TU POSTULACIÓN POR CADA ETAPA.<br>
                        <span style="font-size: 18px; color: #ff6600;">RESULTADOS: 4 DE JUNIO DE 2026</span>
                    </div>

                    <!-- Botón con estilos Inline (Garantiza que se vea igual) -->
                    <a href="https://incentivos.actores.tech/proyectos-inscritos"
                        class="font-bebas btn-industrial"
                        style="font-family: 'Bebas Neue', 'Arial Black', sans-serif; background-color: #000000; color: #ffffff !important; padding: 18px 35px; text-decoration: none; font-size: 22px; letter-spacing: 3px; display: inline-block; border: 4px solid #000000; box-shadow: 8px 8px 0px #ff6600; text-transform: uppercase;">
                        VER MI ESTADO →
                    </a>

                    <!-- Link de regreso -->
                    <div style="margin-top: 45px;">
                        <a href="https://incentivos.actores.tech"
                            style="color: #000; font-size: 10px; text-transform: uppercase; font-weight: 900; letter-spacing: 2px; text-decoration: none; border-bottom: 2px solid #ff6600;">
                            Regresar al portal principal
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="footer-legal">
                    <img src="https://incentivos.actores.tech/resources/imagenes/logo.png" alt="Logo Actores" width="120" style="display: block; margin: 0 auto 20px auto; border: 0;">
                    ACTORES S.C.G. | SISTEMA DE INCENTIVOS 2026<br>
                    <span style="color: #ff6600; font-weight: bold;">MENSAJE DEL SISTEMA • NO RESPONDER</span>
                </div>
            </div>
        </div>
    </div>
</body>

</html>