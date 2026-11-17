<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #f1f5f9; padding: 32px 16px;">
        <tr>
            <td align="center">
                <!-- Email Container Card -->
                <table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08); border: 1px solid #e2e8f0;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: #0b1324; padding: 32px 36px; text-align: left;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td>
                                        <div style="font-size: 22px; font-weight: 800; color: #ffffff; letter-spacing: -0.5px;">
                                            @if(filled($companyName ?? null) && $companyName !== 'Nolascorent')
                                                {{ $companyName }}
                                            @else
                                                Nolasco<span style="color: #818cf8;">rent</span>
                                            @endif
                                        </div>
                                        <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; margin-top: 4px;">
                                            Enterprise Real Estate Platform
                                        </div>
                                    </td>
                                    <td align="right">
                                        <span style="background-color: rgba(255, 255, 255, 0.12); color: #cbd5e1; font-size: 10px; font-weight: 700; text-transform: uppercase; padding: 4px 10px; border-radius: 9999px; border: 1px solid rgba(255, 255, 255, 0.15);">
                                            COMUNICACIÓN OFICIAL / OFFICIAL NOTICE
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Subject Banner -->
                    <tr>
                        <td style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 18px 36px;">
                            <div style="font-size: 11px; font-weight: 700; color: #4f46e5; text-transform: uppercase; letter-spacing: 0.5px;">
                                Asunto / Subject
                            </div>
                            <div style="font-size: 16px; font-weight: 700; color: #0f172a; margin-top: 2px;">
                                {{ $subjectLine }}
                            </div>
                        </td>
                    </tr>

                    <!-- Content Body -->
                    <tr>
                        <td style="padding: 36px; color: #334155; font-size: 14px; line-height: 1.65;">
                            <p style="margin-top: 0; margin-bottom: 20px; font-size: 15px; font-weight: 600; color: #0f172a;">
                                Estimado(a) {{ $recipientName }},
                            </p>

                            <div style="margin-bottom: 28px; white-space: pre-line; color: #334155; font-size: 14px; line-height: 1.7;">
                                {!! nl2br(e($messageBody)) !!}
                            </div>

                            <!-- Sender Signature Box -->
                            <div style="margin-top: 32px; padding: 18px; background-color: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                                <div style="font-size: 13px; font-weight: 700; color: #0f172a;">
                                    {{ $senderName }}
                                </div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    Gestor Inmobiliario / Property Management · {{ $companyName ?? 'Nolascorent' }}
                                </div>
                                @if($senderEmail)
                                    <div style="font-size: 12px; color: #4f46e5; margin-top: 2px;">
                                        {{ $senderEmail }}
                                    </div>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 36px; text-align: center; font-size: 11px; color: #94a3b8; line-height: 1.5;">
                            Este mensaje ha sido emitido de manera segura a través de la plataforma <strong>Nolascorent Enterprise</strong>.<br>
                            <em>This message was securely transmitted via Nolascorent Enterprise platform.</em><br>
                            &copy; {{ date('Y') }} Nolascorent.com. Todos los derechos reservados / All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
