<?php

namespace App\Importer\Processor;

use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;

class ExcelProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly ApplicationLogger $logger
    ) {}

    public function process(array $data): array
    {
        $normalized = [];
        foreach ($data as $key => $value) {
            $keyNormalized = is_string($key) ? trim(strtolower($key)) : $key;
            $valueNormalized = is_string($value) ? trim($value) : $value;
            $normalized[$keyNormalized] = $valueNormalized;
        }
        return $normalized;
    }
}
?>
