<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déconnecté - Café Lumière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
        }
        .message-box {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            width: min(460px, 90%);
            box-shadow: 0 14px 40px rgba(0,0,0,0.2);
        }
        .message-box h1 {
            margin-bottom: 16px;
        }
        .message-box p {
            margin-bottom: 24px;
            color: #f0f4ff;
        }
        .message-box a {
            display: inline-block;
            padding: 12px 22px;
            background: #f39c12;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s ease;
        }
        .message-box a:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="message-box">
        <h1>Déconnecté</h1>
        <p>Vous êtes bien déconnecté de l'interface d'administration.</p>
        <a href="../../accueil.html">Retour à l'accueil</a>
    </div>
</body>
</html>
