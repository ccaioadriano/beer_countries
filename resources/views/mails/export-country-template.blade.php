<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Relatório Está Pronto!</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }

        p {
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #777777;
            font-size: 12px;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 150px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Seu Relatório Está Pronto!</h1>

        <p>Olá {{ auth()->user()->name }},</p>

        <p>Temos o prazer de informar que o relatório que você solicitou está pronto e foi anexado a este email.</p>

        <p>Se você tiver alguma dúvida ou precisar de ajuda, entre em contato conosco.</p>

        <p>Atenciosamente,<br>
            A Equipe {{ config('app.name') }}</p>

        <div class="footer">
            <p>© {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.</p>
        </div>
    </div>
</body>

</html>