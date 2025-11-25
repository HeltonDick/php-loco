<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema — Home</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f5f5f5;
        }

        .navbar {
            background: #333;
            padding: 12px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-size: 17px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .container {
            margin: 40px auto;
            width: 90%;
            max-width: 900px;
            background: white;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        h1 {
            margin-top: 0;
        }

        .subtitle {
            color: #666;
            font-size: 18px;
        }
    </style>
</head>

<body>

    <!-- Menu -->
    <div class="navbar">
    <a href="index.php?route=home">🏠 Home</a>

    <a href="index.php?route=activities/index">📌 Atividades</a>
    <a href="index.php?route=persons/index">🧑 Pessoas</a>
    <a href="index.php?route=addresses/index">📍 Endereços</a>
    <a href="index.php?route=institutions/index">🏫 Instituições</a>
    <a href="index.php?route=person_in_activity/index">🤝 Pessoa ↔ Atividade</a>
    </div>

    <!-- Conteúdo -->
    <div class="container">
        <h1>Bem-vindo ao Sistema</h1>
        <p class="subtitle">
            Use o menu acima para navegar entre as entidades.
        </p>

        <p>
            Este sistema segue o padrão MVC simples com rotas via 
            <strong>?route=controller/method</strong>.
        </p>

        <p>
            Se quiser, posso gerar também:
        </p>

        <ul>
            <li>Templates base para todas as Views (index, create, edit)</li>
            <li>Um layout global para evitar repetir HTML</li>
            <li>CSS separado</li>
            <li>Bootstrap ou Tailwind em vez de CSS puro</li>
        </ul>
    </div>

</body>
</html>
