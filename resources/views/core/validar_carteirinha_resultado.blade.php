<div style="text-align: center;">
    @if(isset($error))
        <div style="font-size: 3.5rem; color: #ef4444; margin-bottom: 10px;"></div>
        <h3 style="color: #ef4444; margin: 0 0 10px 0;">Validação Recusada</h3>
        <p style="color: #64748b; font-size: 1rem; margin-bottom: 20px;">{{ $error }}</p>
    @elseif(isset($servidor))
        <div style="font-size: 3.5rem; color: #10b981; margin-bottom: 10px;"></div>
        <h3 style="color: #10b981; margin: 0 0 15px 0;">Servidor Autorizado</h3>
        
        @if($servidor->selfie)
            <img src="{{ route('foto.segura', ['arquivo' => basename($servidor->selfie)]) }}" alt="Foto" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #10b981; margin-bottom: 15px;">
        @endif
        
        <h4 style="font-size: 1.2rem; color: #1e293b; margin: 0 0 5px 0;">{{ $servidor->complete_name }}</h4>
        <p style="color: #64748b; font-size: 0.95rem; margin: 0;"><strong>CPF:</strong> {{ substr($servidor->cpf, 0, 3) }}.***.***-{{ substr($servidor->cpf, 9) }}</p>
        <p style="color: #64748b; font-size: 0.95rem; margin: 5px 0;"><strong>Secretaria:</strong> {{ $servidor->agency }}</p>
        <p style="color: #64748b; font-size: 0.95rem; margin: 0;"><strong>Vínculo:</strong> {{ $servidor->contract_type }}</p>
    @else
        <div style="font-size: 3.5rem; color: #f59e0b; margin-bottom: 10px;">️</div>
        <h3 style="color: #f59e0b; margin: 0 0 10px 0;">Erro Desconhecido</h3>
    @endif
</div>
