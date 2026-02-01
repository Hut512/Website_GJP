<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Seite nicht gefunden</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <style>
        .error-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--green-dark) 0%, var(--green-primary) 100%);
            text-align: center;
            color: var(--white);
            padding: 20px;
        }
        .error-content h1 {
            font-size: 8rem;
            margin: 0;
            line-height: 1;
        }
        .error-content h2 {
            font-size: 2rem;
            margin: 20px 0;
        }
        .error-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="error-page">
        <div class="error-content">
            <h1>404</h1>
            <h2>Seite nicht gefunden</h2>
            <p>Die angeforderte Seite existiert nicht oder wurde verschoben.</p>
            <a href="/" class="btn btn-primary">Zur Startseite</a>
        </div>
    </div>
</body>
</html>
