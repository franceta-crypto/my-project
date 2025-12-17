<?php

namespace App\Importer\Processor;

use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;

class CsvProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly ApplicationLogger $logger
    ) {}

    /**
     * @param array $data Riga dei dati (associativa)
     * @param array $header Intestazione del CSV
     */
    public function process(array $data, array $header = []): array
    {
        $normalized = [];
        $issues = [];

        foreach ($header as $colName) {
            $trimmedKey = trim(strtolower($colName));
            $value = $data[$trimmedKey] ?? null;
            $trimmedValue = trim((string) $value);

            // Normalizzazione valori
            if (in_array(strtolower($trimmedValue), ['yes', 'y', 'true'], true)) {
                $trimmedValue = true;
            } elseif (in_array(strtolower($trimmedValue), ['no', 'n', 'false'], true)) {
                $trimmedValue = false;
            } elseif (is_numeric(str_replace(',', '.', $trimmedValue))) {
                $trimmedValue = (float) str_replace(',', '.', $trimmedValue);
            } elseif (empty($trimmedValue)) {
                $issues[] = "Campo '{$trimmedKey}' vuoto";
            }

            $normalized[$trimmedKey] = $trimmedValue;
        }

        return $normalized;
    }
}
?>
