<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Mapeamentos - Inteligência</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-7xl mx-auto py-8 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Mapeamentos de Dados</h1>
        <a href="{{ route('inteligencia.mapeamentos.index') }}" class="text-blue-600 hover:underline">&larr; Voltar para Inteligência</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            <ul class="list-disc ml-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Vínculos -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-bold border-b pb-2 mb-4 text-blue-800">Mapeamento de Vínculos</h2>
            
            <form action="{{ route('inteligencia.mapeamentos.vinculo.store') }}" method="POST" class="mb-6 bg-gray-50 p-4 rounded border">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Nome na Planilha (Como o RH envia)</label>
                    <input type="text" name="nome_planilha" class="w-full border p-2 rounded uppercase" placeholder="Ex: CONTRATADO TEMPORARIAMENTE" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Nome Oficial (Como fica no sistema)</label>
                    <input type="text" name="nome_oficial" class="w-full border p-2 rounded uppercase" placeholder="Ex: TEMPORÁRIO" required>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Adicionar Vínculo</button>
            </form>

            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 border">Na Planilha</th>
                        <th class="p-2 border">Oficial</th>
                        <th class="p-2 border w-10">#</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vinculos as $v)
                    <tr>
                        <td class="p-2 border text-gray-700">{{ $v->nome_planilha }}</td>
                        <td class="p-2 border font-semibold text-blue-700">{{ $v->nome_oficial }}</td>
                        <td class="p-2 border text-center">
                            <form action="{{ route('inteligencia.mapeamentos.vinculo.destroy', $v->id) }}" method="POST" onsubmit="confirmarExclusaoMapeamento(event, this)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold">X</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Secretarias -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-bold border-b pb-2 mb-4 text-green-800">Mapeamento de Secretarias</h2>
            
            <form action="{{ route('inteligencia.mapeamentos.secretaria.store') }}" method="POST" class="mb-6 bg-gray-50 p-4 rounded border">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Nome na Planilha</label>
                    <input type="text" name="nome_planilha" class="w-full border p-2 rounded uppercase" placeholder="Ex: SEC DE SAUDE" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Nome Oficial</label>
                    <input type="text" name="nome_oficial" class="w-full border p-2 rounded uppercase" placeholder="Ex: SECRETARIA DE SAÚDE (SESAU)" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium mb-1">Sigla</label>
                    <input type="text" name="sigla" class="w-full border p-2 rounded uppercase" placeholder="Ex: SESAU" required>
                </div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Adicionar Secretaria</button>
            </form>

            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 border">Na Planilha</th>
                        <th class="p-2 border">Oficial</th>
                        <th class="p-2 border w-10">#</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($secretarias as $s)
                    <tr>
                        <td class="p-2 border text-gray-700">{{ $s->nome_planilha }}</td>
                        <td class="p-2 border font-semibold text-green-700">
                            {{ $s->nome_oficial }} <br>
                            <span class="text-xs text-gray-500 border border-gray-300 rounded px-1">{{ $s->sigla }}</span>
                        </td>
                        <td class="p-2 border text-center">
                            <form action="{{ route('inteligencia.mapeamentos.secretaria.destroy', $s->id) }}" method="POST" onsubmit="confirmarExclusaoMapeamento(event, this)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold">X</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    function confirmarExclusaoMapeamento(e, form) {
        e.preventDefault();
        Swal.fire({
            title: 'Excluir mapeamento?',
            text: 'Tem certeza que deseja excluir esta regra de mapeamento?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Sim, Excluir',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
</body>
</html>
