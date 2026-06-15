<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class CarteirinhaService
{
    private function arredondarCantos($img, $radius)
    {
        $gd = $img->core()->native();
        $width = imagesx($gd);
        $height = imagesy($gd);

        $mask = imagecreatetruecolor($width, $height);
        $transparent = imagecolorallocate($mask, 255, 0, 0);
        imagecolortransparent($mask, $transparent);
        imagefilledrectangle($mask, 0, 0, $width, $height, $transparent);
        
        $black = imagecolorallocate($mask, 0, 0, 0);

        imagefilledarc($mask, $radius, $radius, $radius*2, $radius*2, 180, 270, $black, IMG_ARC_PIE);
        imagefilledarc($mask, $width - $radius - 1, $radius, $radius*2, $radius*2, 270, 360, $black, IMG_ARC_PIE);
        imagefilledarc($mask, $width - $radius - 1, $height - $radius - 1, $radius*2, $radius*2, 0, 90, $black, IMG_ARC_PIE);
        imagefilledarc($mask, $radius, $height - $radius - 1, $radius*2, $radius*2, 90, 180, $black, IMG_ARC_PIE);

        imagefilledrectangle($mask, $radius, 0, $width - $radius, $height, $black);
        imagefilledrectangle($mask, 0, $radius, $width, $height - $radius, $black);

        $newGd = imagecreatetruecolor($width, $height);
        imagealphablending($newGd, false);
        imagesavealpha($newGd, true);
        $trans = imagecolorallocatealpha($newGd, 0, 0, 0, 127);
        imagefill($newGd, 0, 0, $trans);

        for($x = 0; $x < $width; $x++) {
            for($y = 0; $y < $height; $y++) {
                $c = imagecolorat($mask, $x, $y);
                if($c == $black) {
                    $color = imagecolorat($gd, $x, $y);
                    $alpha = ($color >> 24) & 0x7F;
                    $r = ($color >> 16) & 0xFF;
                    $g = ($color >> 8) & 0xFF;
                    $b = $color & 0xFF;
                    $newColor = imagecolorallocatealpha($newGd, $r, $g, $b, $alpha);
                    imagesetpixel($newGd, $x, $y, $newColor);
                }
            }
        }
        $img->core()->setNative($newGd);
        return $img;
    }

    public function gerarNovaCarteirinha(User $user): void
    {
        $user->carteirinha_uuid = Str::uuid()->toString();

        $manager = ImageManager::usingDriver(Driver::class);
        $img = $manager->decode(public_path('img/carteirinha_bg.png'));

        $w = $img->width();
        $h = $img->height();

        // ==========================================
        // A) CARIMBAR A FOTO 3x4
        // ==========================================
        // AQUI VOCÊ FAZ O MICRO AJUSTE DA FOTO:
        $fotoX = (int)($w * 0.032) - 2; // Eixo X (Esquerda/Direita)
        $fotoY = (int)($h * 0.354) - 4; // Eixo Y (Cima/Baixo)
        
        if ($user->selfie) {
            $fotoBytes = Storage::get($user->selfie);
            $foto = $manager->decode($fotoBytes);
            
            $fotoW = (int)($w * 0.245) + 4;
            $fotoH = (int)($h * 0.485);

            $foto->cover($fotoW, $fotoH); 
            
            // Arredondando os cantos da foto (Raio de 25px, ajustável)
            $this->arredondarCantos($foto, 25);

            $img->insert($foto, $fotoX, $fotoY);
        }

        // ==========================================
        // B) CARIMBAR OS TEXTOS (Alinhados com a Foto e Padding Menor)
        // ==========================================
        $fontPath = public_path('fonts/SpaceGrotesk-VariableFont_wght.ttf'); 

        $tamanhoTitulo = (int)($w * 0.016); 
        $tamanhoTexto  = (int)($w * 0.022); 
        
        $textoX = (int)($w * 0.31); 
        
        // 1. Alinha o topo do primeiro texto exatamente com o topo da foto
        // Como o texto desenha pela base, somamos o tamanho da fonte para ele descer o suficiente e alinhar o topo.
        $yBase = $fotoY + $tamanhoTitulo;

        // 2. Padding (Espaçamentos) Reduzidos para caber tudo caso a secretaria seja dupla
        $gapTituloValor = (int)($h * 0.045); // Espaço entre o "NOME:" verde e o nome da pessoa
        $gapEntreBlocos = (int)($h * 0.09);  // Espaço entre um bloco (ex: Nome) e o próximo (ex: Vínculo)

        // Variável de controle para descer linha a linha
        $yAtual = $yBase;

        // --- BLOCO: NOME ---
        $img->text('NOME:', $textoX, $yAtual, function($font) use ($fontPath, $tamanhoTitulo) {
            $font->file($fontPath); $font->size($tamanhoTitulo); $font->color('#018333'); $font->align('left'); 
        });
        $img->text($user->complete_name, $textoX, $yAtual + $gapTituloValor, function($font) use ($fontPath, $tamanhoTexto) {
            $font->file($fontPath); $font->size($tamanhoTexto); $font->color('#374151'); $font->align('left'); 
        });

        // --- BLOCO: VÍNCULO ---
        $yAtual += $gapEntreBlocos; // Desce para o próximo bloco
        $img->text('VÍNCULO:', $textoX, $yAtual, function($font) use ($fontPath, $tamanhoTitulo) {
            $font->file($fontPath); $font->size($tamanhoTitulo); $font->color('#018333'); $font->align('left'); 
        });
        $img->text($user->contract_type ?? 'NÃO INFORMADO', $textoX, $yAtual + $gapTituloValor, function($font) use ($fontPath, $tamanhoTexto) {
            $font->file($fontPath); $font->size($tamanhoTexto); $font->color('#374151'); $font->align('left'); 
        });

        // --- BLOCO: CPF ---
        $yAtual += $gapEntreBlocos;
        $img->text('CPF:', $textoX, $yAtual, function($font) use ($fontPath, $tamanhoTitulo) {
            $font->file($fontPath); $font->size($tamanhoTitulo); $font->color('#018333'); $font->align('left'); 
        });
        $cpfFormatado = preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $user->cpf);
        $img->text($cpfFormatado, $textoX, $yAtual + $gapTituloValor, function($font) use ($fontPath, $tamanhoTexto) {
            $font->file($fontPath); $font->size($tamanhoTexto); $font->color('#374151'); $font->align('left'); 
        });
        
        // --- BLOCO: SECRETARIA ---
        $yAtual += $gapEntreBlocos;
        $img->text('SECRETARIA:', $textoX, $yAtual, function($font) use ($fontPath, $tamanhoTitulo) {
            $font->file($fontPath); $font->size($tamanhoTitulo); $font->color('#018333'); $font->align('left'); 
        });
        
        $secretaria = $user->agency ?? 'SEM VÍNCULO';
        // Limita a 2 linhas (max 56 caracteres)
        if (strlen($secretaria) > 56) {
            $secretaria = substr($secretaria, 0, 53) . '...';
        }
        // Quebra a string em múltiplas linhas se exceder 28 caracteres
        $linhasSecretaria = explode("\n", wordwrap($secretaria, 28, "\n", true));
        
        $ySec = $yAtual + $gapTituloValor;
        foreach($linhasSecretaria as $linhaSec) {
            $img->text($linhaSec, $textoX, $ySec, function($font) use ($fontPath, $tamanhoTexto) {
                $font->file($fontPath); $font->size($tamanhoTexto); $font->color('#374151'); $font->align('left'); 
            });
            $ySec += (int)($tamanhoTexto * 1.5); // Espaçamento entre as linhas quebradas
        }

        // ==========================================
        // C) CARIMBAR O QR CODE E MENSAGEM
        // ==========================================
        $urlValidacao = route('validar_carteirinha', $user->carteirinha_uuid);
        // Coloquei o nível de correção de erro "M" (margin) ou "H" (High) na API para garantir que a logo no meio não quebre a leitura
        $qrResponse = Http::withoutVerifying()->get("https://api.qrserver.com/v1/create-qr-code/?size=400x400&ecc=H&data=" . urlencode($urlValidacao));
        
        if ($qrResponse->successful()) {
            $qrImg = $manager->decode($qrResponse->body());
            
            // AUMENTANDO O QR CODE DE 0.16 PARA 0.18
            $qrW = (int)($w * 0.18); 
            $qrX = (int)($w * 0.72); 
            $qrY = (int)($h * 0.44); // Desci um pouco o QR para dar espaço ao texto

            $qrImg->cover($qrW, $qrW); 
            $img->insert($qrImg, $qrX, $qrY);

            // LOGO NO MEIO DO QR CODE
            $caminhoLogo = public_path('img/logo-clube-cch.png');
            if (!file_exists($caminhoLogo)) $caminhoLogo = public_path('img/logo-clube.png');
            
            if (file_exists($caminhoLogo)) {
                $logoMini = $manager->decode($caminhoLogo);
                $logoSize = (int)($qrW * 0.25); // Logo ocupará 25% do tamanho do QR Code
                $logoMini->cover($logoSize, $logoSize);
                
                // Calcula o centro exato do QR code para colar a logo
                $centroLogoX = $qrX + (int)(($qrW - $logoSize) / 2);
                $centroLogoY = $qrY + (int)(($qrW - $logoSize) / 2);
                
                // Desenha o fundo branco "recortando" o QRCode
                $img->drawRectangle(function ($rect) use ($centroLogoX, $centroLogoY, $logoSize) {
                    $rect->size($logoSize + 6, $logoSize + 6);
                    $rect->at($centroLogoX - 3, $centroLogoY - 3);
                    $rect->background('#ffffff');
                });

                $img->insert($logoMini, $centroLogoX, $centroLogoY);
            }

            // Texto ESCANEIE PARA VALIDAR (AGORA ACIMA DO QR CODE)
            $centroQrX = $qrX + (int)($qrW / 2);
            $yTextoQr2 = $qrY - (int)($h * 0.02); 
            $yTextoQr1 = $yTextoQr2 - (int)($h * 0.025); 

            $img->text('ESCANEIE PARA', $centroQrX, $yTextoQr1, function($font) use ($fontPath, $tamanhoTitulo) {
                $font->file($fontPath); $font->size($tamanhoTitulo); $font->color('#018333'); $font->align('center'); 
            });
            $img->text('VALIDAR', $centroQrX, $yTextoQr2, function($font) use ($fontPath, $tamanhoTitulo) {
                $font->file($fontPath); $font->size($tamanhoTitulo); $font->color('#018333'); $font->align('center'); 
            });
        }

        // ==========================================
        // D) SALVAR RESULTADO FINAL
        // ==========================================
        $caminhoFinal = UploadPathService::caminhoCarteirinhaPng($user->cpf);
        
        if (method_exists($img, 'toPng')) {
            $imagemFinal = $img->toPng()->toString();
        } elseif (class_exists('\Intervention\Image\Encoders\PngEncoder')) {
            $imagemFinal = $img->encode(new \Intervention\Image\Encoders\PngEncoder())->toString();
        } else {
            $imagemFinal = (string) $img->encode('png');
        }

        Storage::put($caminhoFinal, $imagemFinal);

        $user->update([
            'carteirinha_preview' => $caminhoFinal, 
            'pode_emitir_carteirinha' => false
        ]);
    }

    public function apagarCarteirinha(User $user): void
    {
        if ($user->carteirinha_preview) {
            Storage::delete($user->carteirinha_preview);
        }

        $user->update([
            'carteirinha_preview' => null,
            'carteirinha_uuid' => null,
            'pode_emitir_carteirinha' => true 
        ]);
    }
}