<!-- resources/views/emails/verification-code.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Code de vérification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2d3748;
            text-align: center;
            font-size: 2em;
        }
        p {
            font-size: 1em;
            text-align: center;
        }
        .code {
            font-size: 2em;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            letter-spacing: 5px;
            color: #1a202c;
        }
        .expires {
            text-align: center;
            font-size: 0.9em;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bonjour,</h2>
        <p>Votre code de vérification est :</p>

        <div class="code">{{ $code }}</div>

        <p class="expires">Ce code expirera dans <strong>{{ $expiresIn }} secondes</strong>.</p>

    </div>
</body>
</html>
