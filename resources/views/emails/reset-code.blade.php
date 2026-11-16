<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Код восстановления пароля</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #0f172a; color: #f8fafc; padding: 40px 20px; margin: 0;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; background: rgba(30, 41, 59, 0.95); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 24px; padding: 32px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
        <tr>
            <td align="center" style="padding-bottom: 24px;">
                <div style="display: inline-block; padding: 12px 24px; background: linear-gradient(135deg, #10b981, #06b6d4); border-radius: 16px; font-weight: 800; font-size: 22px; color: #ffffff; letter-spacing: -0.5px;">
                    🛒 Abdy Market
                </div>
            </td>
        </tr>
        <tr>
            <td style="font-size: 16px; line-height: 24px; color: #cbd5e1; padding-bottom: 16px;">
                Здравствуйте, <strong style="color: #ffffff;">{{ $userName }}</strong>!
            </td>
        </tr>
        <tr>
            <td style="font-size: 15px; line-height: 22px; color: #94a3b8; padding-bottom: 24px;">
                Вы запросили сброс пароля для вашей учетной записи в интернет-магазине продуктов <strong>Abdy Market</strong>. Используйте следующий 6-значный код подтверждения:
            </td>
        </tr>
        <tr>
            <td align="center" style="padding: 20px 0 28px 0;">
                <div style="display: inline-block; letter-spacing: 10px; font-size: 34px; font-weight: 800; color: #10b981; background: rgba(16, 185, 129, 0.1); border: 2px dashed #10b981; padding: 16px 28px; border-radius: 16px;">
                    {{ $code }}
                </div>
            </td>
        </tr>
        <tr>
            <td style="font-size: 13px; line-height: 20px; color: #64748b; padding-bottom: 24px; text-align: center;">
                Код действителен в течение <strong>15 минут</strong>. Если вы не запрашивали сброс пароля, просто проигнорируйте это письмо.
            </td>
        </tr>
        <tr>
            <td style="border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px; font-size: 12px; color: #475569; text-align: center;">
                © {{ date('Y') }} Abdy Market. Все права защищены.
            </td>
        </tr>
    </table>
</body>
</html>

