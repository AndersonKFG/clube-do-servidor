<?php

namespace App\Services;

use Carbon\Carbon;

class UploadPathService
{
    /**
     * Caminho para a foto de identificação do servidor (Selfie).
     */
    public static function caminhoSelfieServidor(string $cpf, string $originalFilename): string
    {
        $extensao = pathinfo($originalFilename, PATHINFO_EXTENSION);
        $agora = Carbon::now()->format('Ymd_His');
        
        return "servidores/selfies/{$cpf}_{$agora}.{$extensao}";
    }

    /**
     * Caminho para a pré-visualização em imagem PNG da carteirinha.
     */
    public static function caminhoCarteirinhaPng(string $cpf): string
    {
        $agora = Carbon::now()->format('Ymd_His');
        return "servidores/carteirinhas/preview_{$cpf}_{$agora}.png";
    }

    /**
     * Caminho do documento PDF oficial gerado para o servidor.
     */
    public static function caminhoCarteirinhaServidor(string $cpf): string
    {
        $agora = Carbon::now()->format('Ymd_His');
        return "servidores/carteirinhas/carteirinha_{$cpf}_{$agora}.pdf";
    }

    /**
     * Caminho do logotipo comercial da empresa conveniada.
     */
    public static function caminhoLogoEmpresa(string $cnpj, string $originalFilename): string
    {
        $extensao = pathinfo($originalFilename, PATHINFO_EXTENSION);
        $agora = Carbon::now()->format('Ymd_His');
        
        return "empresas/logos/logo_{$cnpj}_{$agora}.{$extensao}";
    }

    /**
     * Caminho do banner publicitário da empresa conveniada.
     */
    public static function caminhoBannerEmpresa(string $cnpj, string $originalFilename): string
    {
        $extensao = pathinfo($originalFilename, PATHINFO_EXTENSION);
        $agora = Carbon::now()->format('Ymd_His');
        
        return "empresas/banners/banner_{$cnpj}_{$agora}.{$extensao}";
    }
}