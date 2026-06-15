<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MapeamentoVinculoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vinculos = [
            'EFETIVOS (CONCURSADOS)' => 'EFETIVO',
            'APOSENTADO' => 'APOSENTADO',
            'COMISSIONADO' => 'COMISSIONADO',
            'SERVIDORES CEDIDOS (POR OUTRO ORGÃO)' => 'CEDIDO',
            'CONTRATADO TEMPORARIAMENTE' => 'CONTRATADO TEMPORARIAMENTE',
            'PENSIONISTA' => 'PENSIONISTA',
            'EFETIVOS (SEM CONCURSOS ESTAVEIS)' => 'EFETIVO',
            'AGENTES PÚBLICO (CONSELHEIRO TUTELAR)' => 'AGENTE PÚBLICO',
            'CONCURSO (EFETIVO)' => 'EFETIVO',
            'SEM CONCURSO' => 'SEM CONCURSO',
            'EFETIVOS (DECISÃO JUDICIAL)' => 'EFETIVO',
            'EFETIVO EM CARGO COMISSIONADO' => 'EFETIVO',
            'MANDATO ELETIVO' => 'MANDATO ELETIVO',
            'CONCURSADO' => 'EFETIVO',
            'EFETIVOS (CELETISTAS)' => 'EFETIVO',
            'EFETIVOS (EM CARGO COMISSIONADO)' => 'EFETIVO',
            'PENSÃO ESPECIAL' => 'PENSIONISTA',
            'SUBSTITUIÇÃO DE CARGO COMISSIONADO' => 'COMISSIONADO'
        ];

        foreach ($vinculos as $planilha => $oficial) {
            \App\Models\MapeamentoVinculo::updateOrCreate(
                ['nome_planilha' => $planilha],
                ['nome_oficial' => $oficial]
            );
        }
    }
}
