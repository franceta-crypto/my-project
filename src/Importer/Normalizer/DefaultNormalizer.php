<?php

namespace App\Importer\Normalizer;

use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;

class DefaultNormalizer implements NormalizerInterface
{
    public function __construct(
        private readonly ApplicationLogger $logger
    ) {}

    public function normalize(array $row): array
    {
        $normalized = [];

        foreach ($row as $key => $value) {
            $originalValue = $value;

            // 1️⃣ Trim stringhe
            if (is_string($value)) {
                $value = trim($value);
            }

            // 2️⃣ Normalizza valori booleani
            if (is_string($value) && in_array(strtolower($value), ['yes', 'y', 'true', '1'], true)) {
                $value = true;
            } elseif (is_string($value) && in_array(strtolower($value), ['no', 'n', 'false', '0'], true)) {
                $value = false;
            }

            // 3️⃣ Riconosce e normalizza numeri
            elseif (is_string($value) && preg_match('/^-?\d+([,.]\d+)?$/', $value)) {
                $value = (float) str_replace(',', '.', $value);
            }

            // 4️⃣ Riconosce e normalizza date in formati comuni
            elseif (is_string($value) && $this->looksLikeDate($value)) {
                $date = $this->parseDate($value);
                $value = $date ? $date->format('Y-m-d') : $originalValue;
            }

            // 5️⃣ Valori vuoti → null
            elseif ($value === '' || $value === null) {
                $value = null;
            }

            $normalized[$key] = $value;
        }

        $this->logger->info('Riga normalizzata', ['normalized' => $normalized]);

        return $normalized;
    }

    private function looksLikeDate(string $value): bool
    {
        return preg_match('/\b\d{1,4}[-\/]\d{1,2}[-\/]\d{1,4}\b/', $value);
    }

    private function parseDate(string $value): ?\DateTime
    {
        $formats = [
            'Y-m-d',
            'd/m/Y',
            'd-m-Y',
            'Y/m/d',
            'm/d/Y',
            'd.m.Y',
        ];

        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date instanceof \DateTime) {
                return $date;
            }
        }

        return null;
    }
}
?>