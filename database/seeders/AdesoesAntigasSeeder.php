<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AdesoesAntigasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sqlPath = base_path('clube_beneficios.sql');

        if (!File::exists($sqlPath)) {
            $this->command->warn("Arquivo clube_beneficios.sql não encontrado na raiz do projeto.");
            return;
        }

        $this->command->info("Lendo e importando o arquivo SQL linha a linha (modo seguro de memoria)...");

        $handle = fopen($sqlPath, "r");
        if ($handle) {
            $insertData = [];
            $count = 0;

            while (($line = fgets($handle)) !== false) {
                // A linha de insert é tipicamente: (79, 'Armando Silva', '06176789443', '1987-08-12', '321231', 'SAD', 'GDP', '...', '...', 1, '2024-07-22 17:35:23', 'Concordo', NULL, NULL),
                // Vamos usar regex para capturar o ID, Nome, CPF e Data de Adesao
                // Estrutura: (\d+),\s*'([^']*)',\s*'([^']*)',.*?,\s*'([^']+)',\s*'([^']*)'
                
                if (preg_match('/^\((\d+),\s*\'([^\']+)\',\s*\'([^\']+)\'.*?,\s*(\d+),\s*\'([^\']+)\'/u', trim($line), $matches)) {
                    // $matches[1] = id_adesao
                    // $matches[2] = nome_servidor
                    // $matches[3] = cpf_servidor
                    // $matches[4] = nivel
                    // $matches[5] = data_adesao
                    
                    $nome = $matches[2];
                    $cpf = preg_replace('/\D/', '', $matches[3]);
                    $data_adesao = $matches[5];

                    if (strlen($cpf) >= 11) {
                        $cpfLimpo = str_pad(substr($cpf, 0, 11), 11, '0', STR_PAD_LEFT);
                        
                        $insertData[] = [
                            'cpf' => $cpfLimpo,
                            'nome' => $nome,
                            'data_adesao' => $data_adesao,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $count++;
                    }
                }

                if (count($insertData) >= 500) {
                    DB::table('adesoes_antigas')->insertOrIgnore($insertData);
                    $insertData = [];
                }
            }

            if (count($insertData) > 0) {
                DB::table('adesoes_antigas')->insertOrIgnore($insertData);
            }

            fclose($handle);
            
            $total = DB::table('adesoes_antigas')->count();
            $this->command->info("Importação concluída via parsing! Total de registros em adesoes_antigas: {$total}");
        }
    }
}
