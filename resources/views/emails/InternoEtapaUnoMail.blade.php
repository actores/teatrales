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
        
        .subtitle-mono {
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 1px;
            margin-top: 15px;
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

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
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
        
        .value-highlight { 
            color: #ffffff; 
            font-size: 18px; 
            font-style: italic;
        }

        /* Bloques de Documentos */
        .doc-item { 
            background-color: rgba(255, 255, 255, 0.01); 
            border: 1px solid rgba(255, 255, 255, 0.04); 
            padding: 14px; 
            margin-bottom: 10px; 
            border-left: 3px solid #D4DF2F; /* gold-lt */
        }
        
        .doc-tag {
            font-family: 'Inter', sans-serif;
            font-size: 9px; 
            color: #D4DF2F; 
            font-weight: 600; 
            margin-bottom: 4px;
            letter-spacing: 1px;
        }

        .doc-name { 
            font-family: 'DM Mono', monospace; 
            font-size: 12px; 
            color: rgba(255, 255, 255, 0.8); 
        }

        /* Badges Premium */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            font-family: 'Inter', sans-serif;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 2px;
        }
        .badge-premium { background: rgba(253, 190, 18, 0.1); color: #FDBE12; border: 1px solid rgba(253, 190, 18, 0.2); }
        .badge-outline { border: 1px solid rgba(255, 255, 255, 0.2); color: rgba(255, 255, 255, 0.6); }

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
                <div class="pill-tag">Reporte de Sistema // Auditoría</div>
                <h1 class="main-title">Nueva <em>Inscripción</em></h1>
                <div class="subtitle-mono">RADICADO: {{ $proyecto->codigo_radicado }}</div>
            </div>

            <div class="content">
                <div class="section-header">01. Datos de la Obra</div>
                <table>
                    <tr>
                        <td class="label">Título:</td>
                        <td class="value"><span class="value-highlight">"{{ mb_strtoupper($proyecto->titulo) }}"</span></td>
                    </tr>
                    <tr>
                        <td class="label">Radicado:</td>
                        <td class="value" style="font-family: 'DM Mono', monospace; color: #FDBE12;">{{ $proyecto->codigo_radicado }}</td>
                    </tr>
                    <tr>
                        <td class="label">Modalidad:</td>
                        <td class="value">
                            @if(($config['autoria'] ?? '') === 'si')
                                <span class="badge badge-premium">Autoría Propia</span>
                            @else
                                <span class="badge badge-outline">Cesión de Derechos</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Origen del Guion:</td>
                        <td class="value" style="font-size: 15px;">
                            @if(($config['autoria'] ?? '') === 'si')
                                <span>Guion Propio (Socio Proponente)</span>
                            @else
                                <span style="color: rgba(255,255,255,0.6);">Guion de Tercero (Contrato)</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <div class="section-header">02. Proponente (Socio)</div>
                <table>
                    <tr>
                        <td class="label">Nombre Socio:</td>
                        <td class="value" style="font-style: italic;">{{ mb_strtoupper($socio->name ?? 'N/A') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Identificación:</td>
                        <td class="value" style="font-family: 'DM Mono', monospace;">{{ $socio->identificacion ?? 'N/A' }}</td>
                    </tr>
                </table>

                <div class="section-header">03. Equipo de Dirección</div>
                <table>
                    @if(($config['directorPropio'] ?? '') === 'si')
                        <tr>
                            <td colspan="2" class="value" style="color: rgba(255,255,255,0.5); font-size: 14px; padding: 10px 0; font-style: italic;">
                                <span style="color: #D4DF2F; margin-right: 6px;">●</span>El socio proponente actúa como Director general de la obra.
                            </td>
                        </tr>
                    @else
                        @if($director)
                            <tr>
                                <td class="label">Director Externo:</td>
                                <td class="value" style="font-weight: 600;">{{ mb_strtoupper($director->nombre ?? $director->name ?? 'N/A') }}</td>
                            </tr>
                            <tr>
                                <td class="label">Identificación:</td>
                                <td class="value" style="font-family: 'DM Mono', monospace;">{{ $director->identificacion ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Email Contacto:</td>
                                <td class="value" style="font-size: 14px; font-family: 'DM Mono', monospace; color: rgba(255,255,255,0.6);">{{ $director->correo ?? $director->email ?? 'N/A' }}</td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="2" class="value" style="color: #ff4444; font-size: 14px; padding: 10px 0; font-family: 'Inter', sans-serif; font-weight: 600;">
                                    ⚠️ ATENCIÓN: No se detectaron datos de director externo en el sistema.
                                </td>
                            </tr>
                        @endif
                    @endif
                </table>

                <div class="section-header">04. Expediente Digital</div>
                <div style="margin-top: 15px;">
                    @php $hasDocs = false; @endphp
                    @foreach($proyecto->documentos as $doc)
                        @if(!($doc->tipo_documento_id == 3 && ($config['autoria'] ?? '') === 'si'))
                            @php $hasDocs = true; @endphp
                            <div class="doc-item">
                                <div class="doc-tag">DOCUMENTO ANEXADO</div>
                                <div class="doc-name">{{ basename($doc->ruta_archivo) }}</div>
                            </div>
                        @endif
                    @endforeach
                    
                    @if(!$hasDocs)
                        <div style="font-size: 15px; color: rgba(255,255,255,0.4); font-style: italic; padding: 10px 0;">No se registran archivos adjuntos en el expediente.</div>
                    @endif

                    @if(($config['autoria'] ?? '') === 'si')
                         <div style="font-size: 13px; color: rgba(255,255,255,0.4); font-style: italic; margin-top: 15px; line-height: 1.5;">
                            * El Anexo 3 (Cesión de Derechos) fue omitido de forma automática debido a la modalidad declarada de Autoría Propia.
                         </div>
                    @endif
                </div>
            </div>

            <div class="footer">
                <img src="https://incentivos.actores.tech/resources/imagenes/logo.png" 
                     alt="Logo Actores" 
                     width="110" 
                     style="display: block; margin: 0 auto 25px auto; border: 0; opacity: 0.7;">
                
                <div class="footer-legal">
                    ACTORES S.C.G. • BOGOTÁ, COLOMBIA • {{ date('Y') }}<br>
                    <span style="color: #FDBE12; font-weight: 600;">SISTEMA AUTOMATIZADO DE INCENTIVOS</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>