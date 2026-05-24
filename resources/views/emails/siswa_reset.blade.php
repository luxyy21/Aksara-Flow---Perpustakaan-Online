<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #4a3a20; background-color: #fff9f5; margin: 0; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 20px; border: 2px solid #f2e7d5;">
        
        <div style="display: inline-block; padding: 5px 15px; background: #9B59B6; color: white; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 20px;">
            Akses Siswa
        </div>

        <h3 style="margin-top: 0; color: #9B59B6; font-size: 22px;">Halo, {{ $user->nama }}!</h3>
        
        <p style="font-size: 15px;">Kami menerima permintaan reset password untuk akun <strong>AksaraFlow</strong> kamu</p>
        
        <div style="margin: 30px 0;">
            <a href="{{ $resetLink }}" 
               style="background: #9B59B6; color: white; padding: 14px 25px; text-decoration: none; border-radius: 12px; font-weight: bold; display: inline-block; border-bottom: 4px solid #804399;">
               Reset Password Sekarang
            </a>
        </div>

        <p style="font-size: 13px; color: #9b8b70;">Link ini hanya berlaku selama <strong>1 menit</strong></p>
        
        <hr style="border: none; border-top: 1px dashed #f2e7d5; margin: 25px 0;">
        
        <p style="font-size: 14px; margin-bottom: 0;">Terima kasih,<br>
        <strong style="color: #9B59B6;">Tim AksaraFlow</strong></p>
    </div>

</body>
</html>