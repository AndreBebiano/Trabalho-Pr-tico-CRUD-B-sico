<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contactos</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #f3f4f6;
            color: #111827;
            font-family: Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(100% - 32px, 1000px);
            margin: 0 auto;
            padding: 32px 0;
        }

        .topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .titulo {
            font-size: 28px;
            font-weight: bold;
        }

        .caixa {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .conteudo {
            padding: 24px;
        }

        .cabecalho-caixa {
            padding: 18px 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        h1 {
            margin: 0;
            font-size: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f9fafb;
            color: #4b5563;
            font-size: 14px;
        }

        .acoes,
        .botoes {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn {
            display: inline-block;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: white;
            padding: 9px 13px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .btn:hover {
            background: #f9fafb;
        }

        .btn-principal {
            border-color: #2563eb;
            background: #2563eb;
            color: white;
        }

        .btn-principal:hover {
            background: #1d4ed8;
        }

        .btn-apagar {
            border-color: #dc2626;
            background: #dc2626;
            color: white;
        }

        .btn-apagar:hover {
            background: #b91c1c;
        }

        .mensagem {
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            background: #f0fdf4;
            padding: 12px 16px;
            color: #166534;
        }

        .vazio {
            padding: 32px 24px;
            color: #4b5563;
        }

        .tabela {
            overflow-x: auto;
        }

        .formulario {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .campo-grande {
            grid-column: span 2;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 10px;
            font: inherit;
        }

        input:focus,
        textarea:focus {
            border-color: #2563eb;
            outline: none;
        }

        .erro {
            margin: 6px 0 0;
            color: #dc2626;
            font-size: 14px;
        }

        .detalhes {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .detalhes dt {
            color: #6b7280;
            font-size: 14px;
            font-weight: bold;
        }

        .detalhes dd {
            margin: 6px 0 0;
        }

        .texto-longo {
            white-space: pre-line;
        }

        .linha-titulo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        @media (max-width: 700px) {
            .topo,
            .linha-titulo {
                align-items: stretch;
                flex-direction: column;
            }

            .formulario,
            .detalhes {
                grid-template-columns: 1fr;
            }

            .campo-grande {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="topo">
            <a href="{{ route('contactos.index') }}" class="titulo">Agenda de Contactos</a>
            <a href="{{ route('contactos.create') }}" class="btn btn-principal">Novo contacto</a>
        </div>

        @if (session('sucesso'))
            <div class="mensagem">
                {{ session('sucesso') }}
            </div>
        @endif

        @yield('conteudo')
    </main>
</body>
</html>
