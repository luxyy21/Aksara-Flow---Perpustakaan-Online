<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #ffffff; background-color: #0f111a; margin: 0; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background: #1a1b2e; padding: 30px; border-radius: 20px; border: 1px solid #333333;">
        
        <div style="display: inline-block; padding: 5px 15px; background: #FF6B35; color: white; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 20px;">
            Akses Admin
        </div>

        <h3 style="margin-top: 0; color: #FF6B35; font-size: 22px;">Halo, {{ $user->nama }}!</h3>
        
        <p style="font-size: 15px; color: #808191;">Kami menerima permintaan reset password untuk akun admin <strong>AksaraFlow</strong> kamu.</p>
        
        <div style="margin: 30px 0;">
            <a href="{{ $resetLink }}" 
               style="background: #FF6B35; color: white; padding: 14px 25px; text-decoration: none; border-radius: 12px; font-weight: bold; display: inline-block; border-bottom: 4px solid #c0500a;">
               Reset Password Admin
            </a>
        </div>

        <p style="font-size: 13px; color: #666666;">Link ini hanya berlaku selama <strong>1 menit</strong>.</p>
        
        <hr style="border: none; border-top: 1px solid #333333; margin: 25px 0;">
        
        <p style="font-size: 14px; margin-bottom: 0; color: #808191;">Terima kasih,<br>
        <strong style="color: #FF6B35;">Tim AksaraFlow</strong></p>
    </div>

</body>
</html>