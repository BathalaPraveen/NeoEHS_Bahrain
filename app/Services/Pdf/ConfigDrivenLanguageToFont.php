<?php

namespace App\Services\Pdf;

use Mpdf\Language\LanguageToFont;

class ConfigDrivenLanguageToFont extends LanguageToFont
{
    private array $scriptCodes = [
        'ta' => 'Taml',
    ];

    public function getLanguageOptions($llcc, $adobeCJK)
    {
        $map = config('pdf_fonts.languages');

        foreach ($map as $lang => [$font, $rtl]) {
            $script = $this->scriptCodes[$lang] ?? null;

            if (
                $llcc === $lang ||
                ($script && $llcc === 'und-' . $script) ||
                str_starts_with((string) $llcc, $lang . '-')
            ) {
                return [$rtl, $font];
            }
        }

        return parent::getLanguageOptions($llcc, $adobeCJK);
    }
}