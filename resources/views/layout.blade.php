<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de contactos</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #f5f5f5;
            color: #111;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 24px;
        }

        .topo {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 24px;
            align-items: center;
        }

        .titulo {
            font-size: 26px;
            font-weight: 700;
        }

        .card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 20px;
        }

        h1 {
            margin: 0 0 18px;
            font-size: 22px;
        }

        .btn {
            display: inline-block;
            border: 1px solid #2d6cdf;
            border-radius: 8px;
            background: #2d6cdf;
            color: #fff;
            padding: 10px 14px;
            font-weight: 700;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn-secondary {
            background: transparent;
            color: #2d6cdf;
        }

        .message {
            margin-bottom: 18px;
            padding: 14px 16px;
            border: 1px solid #a5d8ff;
            background: #e7f5ff;
            border-radius: 10px;
            color: #102a43;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccd0d5;
            border-radius: 8px;
            font: inherit;
            color: #111;
            background: #fff;
            box-sizing: border-box;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .field-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .error {
            margin: 6px 0 0;
            color: #d82c0d;
            font-size: 14px;
        }

        .list-item {
            padding: 16px;
            border-bottom: 1px solid #eee;
        }

        .list-item:last-child {
            border-bottom: none;
        }

        .item-title {
            margin: 0 0 8px;
            font-size: 18px;
            font-weight: 700;
        }

        .item-row {
            margin: 4px 0;
            color: #555;
        }

        .item-actions {
            margin-top: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .item-actions form {
            display: inline;
        }

        @media (max-width: 700px) {
            .topo {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="topo">
            <a href="{{ route('contactos.index') }}" class="titulo">Lista de contactos</a>
            <a href="{{ route('contactos.create') }}" class="btn">Novo contacto</a>
        </div>

        @if (session('sucesso'))
            <div class="message">
                {{ session('sucesso') }}
            </div>
        @endif

        @yield('conteudo')
    </main>
</body>
</html>
