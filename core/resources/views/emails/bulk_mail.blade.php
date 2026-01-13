<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $subject }}</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; padding:20px; border-radius:6px;">
        <h2 style="color:#333;">Hello {{ $user->username ?? 'User' }},</h2>

        <p style="font-size:15px; color:#555;">
            {!! nl2br(e($messageBody)) !!}
        </p>

        <hr>

        <p style="font-size:12px; color:#999;">
            Regards,<br>
            {{ config('app.name') }}
        </p>
    </div>
</body>
</html>
