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
            padding: 50px 40px 30px 40px;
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
            margin-bottom: 25px;
        }
        
        .main-title { 
            font-family: 'Playfair Display', 'Georgia', serif;
            font-size: 40px; 
            line-height: 1.1; 
            color: #ffffff; 
            margin: 0; 
            font-weight: 400;
        }

        .main-title em {
            font-style: italic;
            color: #FDBE12; /* gold */
        }
        
        .radicado-badge {
            font-family: 'DM Mono', monospace;
            font-size: 12px;
            color: #FDBE12; /* gold */
            background-color: rgba(253, 190, 18, 0.08);
            border: 1px solid rgba(253, 190, 18, 0.2);
            display: inline-block;
            padding: 6px 16px;
            margin-top: 20px;
            letter-spacing: 1px;
        }

        .content { padding: 20px 40px 40px 40px; }
        
        .section-header { 
            font-family: 'Playfair Display', serif; 
            font-size: 20px; 
            font-style: italic;
            color: #FDBE12; /* gold */
            border-bottom: 1px solid rgba(253, 190, 18, 0.2); 
            margin: 35px 0 15px 0; 
            padding-bottom: 6px;
        }

        /* Tablas */
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        td { padding: 12px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.03); font-size: 16px; vertical-align: middle; }
        
        .label { 
            width: 35%; 
            color: rgba(255, 255, 255, 0.4); 
            font-family: 'Inter', sans-serif;
            font-weight: 600; 
            text-transform: uppercase; 
            font-size: 10px; 
            letter-spacing: 2px; 
        }
        
        .value { 
            width: 65%; 
            color: rgba(255, 255, 255, 0.9); 
            font-weight: 400; 
        }

        /* Expediente y Documentos */
        .doc-item { 
            background-color: rgba(255, 255, 255, 0.01); 
            border: 1px solid rgba(255, 255, 255, 0.04); 
            padding: 16px; 
            margin-bottom: 12px; 
            border-left: 3px solid #D4DF2F; /* gold-lt */
        }
        
        .doc-type-tag { 
            font-family: 'Inter', sans-serif;
            font-size: 9px; 
            color: #D4DF2F; 
            font-weight: 600; 
            margin-bottom: 6px; 
            letter-spacing: 1px;
        }
        
        .doc-name { 
            font-family: 'DM Mono', monospace; 
            font-size: 12px; 
            color: rgba(255, 255, 255, 0.8); 
            margin-bottom: 12px; 
            word-break: break-all; 
        }
        
        .btn-download {
            display: inline-block;
            background-color: transparent;
            color: #FDBE12 !important; /* gold */
            border: 1px solid rgba(253, 190, 18, 0.4);
            padding: 6px 14px;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        /* Elenco / Actores */
        .actor-item {
            background-color: rgba(30, 13, 43, 0.3); /* deep/30 */
            border: 1px solid rgba(255, 255, 255, 0.03);
            padding: 16px;
            margin-bottom: 10px;
        }
        
        .actor-name { 
            font-family: 'Playfair Display', serif;
            font-size: 18px; 
            color: #ffffff; 
            font-style: italic;
        }
        
        .actor-meta { 
            font-family: 'DM Mono', monospace; 
            font-size: 11px; 
            color: rgba(255, 255, 255, 0.4); 
            margin-top: 6px; 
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
            
            <nav style="padding: 35px 0 25px 0; text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.03);">
                <img src="{{ asset('resources/imagenes/logo_incentivos.svg') }}"
                     alt="Logo Incentivos"
                     style="height: 65px; width: auto; display: inline-block; border: 0;">
            </nav>
            
            <div class="header-section">
                <div class="pill-tag">Reporte Técnico // Expediente</div>
                <h1 class="main-title">Etapa II <em>Completada</em></h1>
                <div class="radicado-badge">RADICADO: {{ $proyecto->codigo_radicado }}</div>
            </div>

            <div class="content">
                <div class="section-header">01. Datos del Proyecto</div>
                <table>
                    <tr>
                        <td class="label">Obra:</td>
                        <td class="value" style="font-style: italic; color: #ffffff;">"{{ mb_strtoupper($proyecto->titulo) }}"</td>
                    </tr>
                    <tr>
                        <td class="label">Proponente:</td>
                        <td class="value">{{ mb_strtoupper($proyecto->user->name) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Fecha Reporte:</td>
                        <td class="value" style="font-family: 'DM Mono', monospace; color: rgba(255,255,255,0.6);">{{ now()->format('d/m/Y H:i:s') }}</td>
                    </tr>
                </table>

                <div class="section-header">02. Expediente Técnico (Etapa 2)</div>
                @foreach($proyecto->documentos->whereIn('tipo_documento_id', [8, 9, 10, 11, 12]) as $doc)
                    <div class="doc-item">
                        <div class="doc-type-tag">
                            {{ match((int)$doc->tipo_documento_id) { 
                                8 => 'Guion Final', 
                                9 => 'Radicado DNDA', 
                                10 => 'Propuesta Creativa', 
                                11 => 'Presupuesto', 
                                12 => 'Cronograma', 
                                default => 'Documento Técnico' 
                            } }}
                        </div>
                        <div class="doc-name">{{ basename($doc->ruta_archivo) }}</div>
                        <a href="{{ url('storage/' . $doc->ruta_archivo) }}" target="_blank" class="btn-download">
                            Descargar para revisión
                        </a>
                    </div>
                @endforeach

                <div class="section-header">03. Elenco y Cartas de Intención</div>
                @foreach($proyecto->elenco as $actor)
                    <div class="actor-item">
                        <div class="actor-name">{{ mb_strtoupper($actor->name) }}</div>
                        <div class="actor-meta">
                            ID: {{ $actor->identificacion }}<br>
                            <span style="color: rgba(255,255,255,0.3);">DOC: {{ basename($actor->pivot->archivo_autorizacion_path) }}</span>
                        </div>
                        <div style="margin-top: 14px;">
                            <a href="{{ url('storage/' . $actor->pivot->archivo_autorizacion_path) }}" target="_blank" class="btn-download" style="color: #D4DF2F !important; border-color: rgba(214, 223, 47, 0.3);">
                                Ver carta intención
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="footer">
                <img src="https://incentivos.actores.tech/resources/imagenes/logo.png" 
                     alt="Logo Actores" 
                     width="110" 
                     style="display: block; margin: 0 auto 25px auto; border: 0; opacity: 0.7;">
                
                <div class="footer-legal">
                    ACTORES S.C.G. • BOGOTÁ, COLOMBIA • {{ date('Y') }}<br>
                    <span style="color: #FDBE12; font-weight: 600;">SISTEMA INTERNO DE GESTIÓN DE INCENTIVOS</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>