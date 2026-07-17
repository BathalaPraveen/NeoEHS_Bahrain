<?php

namespace App\Services\Pdf;

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class PdfService
{
    public static function make(array $overrides = []): Mpdf
    {
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs      = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $builtInFontData   = $defaultFontConfig['fontdata'];

        $customFontData = config('pdf_fonts.fonts');

        $config = array_merge([
            'tempDir'          => public_path('pdf/temp/'),
            'mode'             => 'utf-8',
            'format'           => 'A4',
            'default_font'     => config('pdf_fonts.default_font'),
            'fontDir'          => array_merge($fontDirs, [public_path('assets/fonts/pdf/')]),
            'fontdata'         => $builtInFontData + $customFontData,
            'languageToFont'   => new ConfigDrivenLanguageToFont(),
            'useSubstitutions' => true,
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
        ], $overrides);

        return new Mpdf($config);
    }
}