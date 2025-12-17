<?php

namespace App\Importer\Processor;

use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;

class JsonProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly ApplicationLogger $logger
    ) {}

    public function process(array $data): array
    {
        $normalized = [];
        foreach ($data as $key => $value) {
            $normalized[trim(strtolower($key))] = is_string($value) ? trim($value) : $value;
        }

        return $normalized;
    }
}
?>
