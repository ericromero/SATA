<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: Arial, Helvetica, sans-serif; color: #1f2937;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 32px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb;">
                    <!-- Encabezado -->
                    <tr>
                        <td style="background-color: #2a1054; padding: 24px 32px; color: #ffffff;">
                            <span style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #5eead4; font-weight: bold;">
                                Plataforma SATA • {{ $tipo === 'aviso' ? 'Aviso Académico' : 'Mensaje Directo' }}
                            </span>
                            <h1 style="margin: 8px 0 0 0; font-size: 20px; font-weight: bold;">
                                {{ $titulo }}
                            </h1>
                        </td>
                    </tr>

                    <!-- Cuerpo -->
                    <tr>
                        <td style="padding: 28px 32px;">
                            <p style="margin: 0 0 16px 0; font-size: 15px;">
                                Hola, <strong>{{ $destinatarioNombre }}</strong>:
                            </p>
                            <p style="margin: 0 0 16px 0; font-size: 14px; color: #4b5563;">
                                Has recibido {{ $tipo === 'aviso' ? 'un nuevo aviso' : 'un nuevo mensaje' }} de <strong>{{ $remitenteNombre }}</strong>:
                            </p>

                            <div style="background-color: #f9fafb; border-left: 4px solid #5b4cff; padding: 16px 20px; border-radius: 6px; margin-bottom: 24px; font-size: 14px; line-height: 1.6; color: #111827; white-space: pre-line;">{{ $cuerpo }}</div>

                            <table cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background-color: #5b4cff; border-radius: 8px;">
                                        <a href="{{ $urlDestino }}" style="display: inline-block; padding: 12px 24px; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: bold;">
                                            Abrir en Buzón SATA
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Pie -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 16px 32px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #6b7280;">
                            Este correo fue generado automáticamente por el módulo de Buzón de SATA.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>