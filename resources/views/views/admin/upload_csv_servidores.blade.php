@extends('admin.base_site')
@section('content')
<div id="content-main">
    <p>Escolha o arquivo <strong>.csv</strong> que contém a listagem atualizada do RH. O arquivo deve conter as colunas exatas: <code>CPF</code>, <code>VÍNCULO</code>, <code>MATRÍCULA</code> e <code>SECRETARIA</code>.</p>
    
    <form action="{{ url()->current() }}" method="POST" enctype="multipart/form-data" style="background: #ffffff; padding: 25px; border: 1px solid #ccc; border-radius: 8px; max-width: 500px; margin-top: 20px;">
        @csrf
        <div style="margin-bottom: 20px;">
            <label for="file" style="display: block; font-weight: bold; margin-bottom: 10px;">Arquivo CSV:</label>
            <input type="file" name="file" id="file" accept=".csv" required style="padding: 10px; border: 1px solid #ddd; width: 100%; border-radius: 4px; box-sizing: border-box;">
        </div>
        <div>
            <button type="submit" class="default" style="background: #018333; color: white; border: none; padding: 12px 24px; border-radius: 4px; font-weight: bold; cursor: pointer;">
            Processar e Atualizar Base
            </button>
            <a href="{{ url('/dashboard') }}" style="margin-left: 15px; color: #666; text-decoration: none;">Cancelar</a>
        </div>
    </form>
</div>
@endsection