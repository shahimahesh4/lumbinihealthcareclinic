<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings->maintenance_title ?: 'We’ll Be Back Soon' }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f0f5f8; color: #223645; font-family: Arial, sans-serif; }
        main { max-width: 620px; margin: 24px; padding: 56px 42px; text-align: center; background: #fff; border-radius: 24px; box-shadow: 0 24px 60px rgba(34,54,69,.14); }
        .mark { width: 64px; height: 64px; display: grid; place-items: center; margin: 0 auto 24px; border-radius: 50%; background: #b10303; color: #fff; font-size: 28px; }
        h1 { margin: 0 0 16px; font-family: Georgia, serif; font-size: clamp(2rem, 5vw, 3rem); }
        p { margin: 0; color: #647589; font-size: 1.1rem; line-height: 1.7; }
    </style>
</head>
<body>
    <main>
        <div class="mark">+</div>
        <h1>{{ $settings->maintenance_title ?: 'We’ll Be Back Soon' }}</h1>
        <p>{{ $settings->maintenance_message ?: 'We are carrying out scheduled maintenance. Please check back shortly.' }}</p>
    </main>
</body>
</html>
