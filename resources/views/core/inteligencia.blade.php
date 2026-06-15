<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inteligência - Base de Servidores</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
<div class="max-w-7xl mx-auto py-8 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Inteligência: Base Oficial de Servidores</h1>
        <div>
            <a href="{{ route('inteligencia.mapeamentos.index') }}" class="text-white bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg font-semibold mr-4 transition duration-200"> Gerenciar Mapeamentos</a>
            <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">&larr; Voltar ao Dashboard</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if(session('vinculos_desconhecidos') || session('secretarias_desconhecidas'))
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded mb-6">
            <h3 class="font-bold">Atenção! Valores desconhecidos encontrados na planilha:</h3>
            @if(session('vinculos_desconhecidos'))
                <p class="mt-2 font-semibold">Vínculos não mapeados:</p>
                <ul class="list-disc ml-6">
                    @foreach(session('vinculos_desconhecidos') as $vd)
                        <li>{{ $vd }}</li>
                    @endforeach
                </ul>
            @endif
            @if(session('secretarias_desconhecidas'))
                <p class="mt-2 font-semibold">Secretarias não mapeadas:</p>
                <ul class="list-disc ml-6">
                    @foreach(session('secretarias_desconhecidas') as $sd)
                        <li>{{ $sd }}</li>
                    @endforeach
                </ul>
            @endif
            <p class="mt-4 text-sm">Por favor, atualize as tabelas de mapeamento no banco de dados e tente enviar a planilha novamente.</p>
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-4" role="alert">
            <p class="font-bold">Atenção aos Cabeçalhos</p>
            <p class="text-sm">Para que o sistema processe corretamente, a planilha deve conter as seguintes colunas exatas na primeira linha: <strong>CPF</strong>, <strong>MATRICULA</strong>, <strong>VINCULO</strong> e <strong>SECRETARIA</strong>.</p>
        </div>
        <form action="{{ route('inteligencia.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Selecione o arquivo da planilha (Máx: 5MB)</label>
                <input type="file" name="planilha" accept=".xlsx" class="block w-full text-sm text-gray-500
                file:mr-4 file:py-2 file:px-4
                file:rounded-full file:border-0
                file:text-sm file:font-semibold
                file:bg-blue-50 file:text-blue-700
                hover:file:bg-blue-100" required>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200">Processar Planilha</button>
        </form>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold mb-2">Sincronização Manual</h2>
            <p class="text-sm text-gray-600">Utilize este botão para forçar a sincronização de todos os usuários do sistema com a última base de dados processada. Útil se algum servidor se cadastrou no aplicativo após o envio da planilha.</p>
        </div>
        <form action="{{ route('inteligencia.sincronizar') }}" method="POST" onsubmit="return confirm('Tem certeza? Isso irá reavaliar todos os usuários do aplicativo contra a base de servidores atual.');">
            @csrf
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg transition duration-200 shadow-md">Executar Sincronização</button>
        </form>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4 border-b pb-2">Histórico de Processamentos</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data do Envio</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Arquivo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tamanho</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Linhas Processadas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Responsável</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Resultado (Ins / Atu / Rem)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($historico as $h)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $h->data_envio->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $h->nome_arquivo }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($h->tamanho_bytes / 1024, 2) }} KB</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $h->qtd_linhas }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $h->user ? $h->user->name : 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($h->mudancas_json)
                                <span class="text-green-600 font-bold">+{{ $h->mudancas_json['inseridos'] ?? 0 }}</span> / 
                                <span class="text-blue-600 font-bold">~{{ $h->mudancas_json['atualizados'] ?? 0 }}</span> / 
                                <span class="text-red-600 font-bold">-{{ $h->mudancas_json['removidos'] ?? 0 }}</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Nenhuma planilha processada ainda.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
