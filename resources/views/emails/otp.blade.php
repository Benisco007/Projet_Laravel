<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background: #f4f6fa; padding: 40px; margin: 0;">
    <div style="max-width:480px; margin:auto; background:#ffffff;
                border-radius:8px; padding:32px; border-top:4px solid #f5c518; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="color:#1e3a8a; margin: 0 0 8px 0; font-size: 20px;">ENEAM — Code de connexion</h2>
            <p style="color:#6b7280; margin: 0; font-size: 13px;">Gestion des Mémoires Académiques</p>
        </div>
        <p style="color:#374151; font-size: 14px;">Bonjour,</p>
        <p style="color:#374151; font-size: 14px;">Voici votre code de connexion à usage unique pour accéder à votre espace :</p>
        <div style="font-size:2.5rem; font-weight:700; color:#2563eb;
                    letter-spacing:0.3em; text-align:center;
                    padding:16px; background:#f4f6fa; border-radius:6px; margin:24px 0; font-family: monospace;">
            {{ $code }}
        </div>
        <p style="color:#374151; font-size: 14px;">Ce code expire dans <strong>10 minutes</strong>.</p>
        <p style="color:#9ca3af; font-size:0.85rem; margin-top:24px; border-top: 1px solid #e5e7eb; pt: 16px;">
            Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet email en toute sécurité.
        </p>
    </div>
</body>
</html>
