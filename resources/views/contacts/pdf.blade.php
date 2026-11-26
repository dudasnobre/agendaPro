
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <title>Minha Agenda - AgendaPro</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
        }

        .header h1 {
            color: #4f46e5;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 2px solid #555;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        th {
            background-color: #f3f4f6;
            color: #374151;
            padding: 10px;
            text-align: left;
            border: 1.5px solid #888;
        }

        td {
            padding: 10px;
            border: 1.5px solid #888;
            vertical-align: middle;
        }

        .type-badge {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            color: #666;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #999;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>AgendaPro - Lista de Contatos</h1>

        <p>
            Usuário: {{ auth()->user()->name }}
            |
            Data: {{ date('d/m/Y H:i') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Telefone</th>
                <th>E-mail</th>
                <th>Categoria</th>
            </tr>
        </thead>

        <tbody>
            @forelse($contacts as $contact)
                <tr>
                    <td>
                        <strong>{{ $contact->name }}</strong>
                    </td>

                    <td>{{ $contact->phone }}</td>

                    <td>{{ $contact->email ?? 'N/A' }}</td>

                    <td class="type-badge">
                        {{ $contact->type }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">
                        Nenhum contato cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Gerado automaticamente pelo sistema AgendaPro Laravel.
    </div>

</body>
</html>
