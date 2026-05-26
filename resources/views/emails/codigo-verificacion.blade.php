<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Mono:wght@400;500&family=Inter:wght@300;400;600;700&display=swap');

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
            padding: 40px 40px 10px 40px;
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
            margin-bottom: 20px;
        }

        .user-name {
            font-family: 'Playfair Display', 'Georgia', serif;
            font-size: 42px;
            line-height: 1.1;
            color: #ffffff;
            margin: 0;
            font-weight: 400;
        }

        .user-name em {
            font-style: italic;
            color: #FDBE12; /* gold */
        }

        .content {
            padding: 0 50px 50px 50px;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, rgba(253, 190, 18, 0.2), transparent);
            margin: 25px 0 30px 0;
        }

        .info-text {
            font-size: 17px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 35px;
        }

        /* Caja de Código Exclusiva */
        .otp-box {
            background-color: rgba(5, 2, 7, 0.4); /* ink/40 */
            border: 1px solid rgba(253, 190, 18, 0.3); /* gold/30 */
            padding: 35px 20px;
            text-align: center;
            margin-bottom: 40px;
        }

        .otp-label {
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 600;
            color: #D4DF2F; /* gold-lt */
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 15px;
            display: block;
        }

        .otp-code {
            font-family: 'DM Mono', monospace;
            font-size: 52px;
            font-weight: 500;
            color: #ffffff;
            letter-spacing: 12px;
            line-height: 1;
            margin-left: 12px; /* Compensa el letter-spacing del último dígito */
        }

        /* Contenedor de Próximos Pasos */
        .steps-container {
            background-color: rgba(255, 255, 255, 0.01);
            border: 1px solid rgba(255, 255, 255, 0.03);
            padding: 22px 25px;
            border-left: 3px solid #D4DF2F; /* gold-lt */
        }

        .step-title {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-style: italic;
            color: #FDBE12; /* gold */
            margin-bottom: 12px;
            display: block;
        }

        .step-item {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 6px;
            display: block;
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
            text-transform: uppercase;
            letter-spacing: 2px;
            line-height: 2;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-card">
            <div class="top-brand-line"></div>
            
            <!-- Navegación Superior Unificada -->
            <nav style="padding: 35px 0 25px 0; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.03);">
                <img src="{{ asset('resources/imagenes/logo_incentivos.svg') }}" 
                     alt="Logo Incentivos" 
                     style="height: 65px; width: auto; display: inline-block; border: 0;">
            </nav>
            
            <div class="header-section">
                <div class="pill-tag">Seguridad // Convocatoria 2026</div>
                <h1 class="user-name">Hola, <em>{{ mb_strtoupper($user->name) }}</em></h1>
            </div>

            <div class="content">
                <div class="divider"></div>

                <p class="info-text">
                    Has iniciado el proceso de validación de identidad para la **Convocatoria de Incentivos 2026**. 
                    Para proteger tus datos de postulación y confirmar tu acceso seguro como socio(a), ingresa el siguiente código único de verificación en el portal:
                </p>

                <!-- Caja OTP Estilizada -->
                <div class="otp-box">
                    <span class="otp-label">Código de Acceso Único</span>
                    <div class="otp-code">{{ $codigo }}</div>
                </div>

                <!-- Recordatorios del Proceso -->
                <div class="steps-container">
                    <span class="step-title">Recuerda tener preparado:</span>
                    <span class="step-item">• Anexo 1: Manifestación de Interés</span>
                    <span class="step-item">• Anexo 2: Experiencia previa</span>
                    <span class="step-item">• Identificación digital (Formato PDF)</span>
                </div>
            </div>

            <!-- Footer Unificado -->
            <div class="footer">
                <img src="https://incentivos.actores.tech/resources/imagenes/logo.png" 
                     alt="Logo Actores" 
                     width="110" 
                     style="display: block; margin: 0 auto 25px auto; border: 0; opacity: 0.7;">
                
                <div class="footer-legal">
                    ACTORES S.C.G. • BOGOTÁ, COLOMBIA • {{ date('Y') }}<br>
                    <span style="color: #FDBE12; font-weight: 600;">SISTEMA INTERNO DE GESTIÓN DE INCENTIVOS</span><br>
                    <span style="color: rgba(255,255,255,0.15); margin-top: 10px; display: block; font-size: 8px;">POR FAVOR NO RESPONDA A ESTE MENSAJE AUTOMÁTICO</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>