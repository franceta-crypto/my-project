<?php

namespace App\Importer\Processor;

interface ProcessorInterface
{
    /**
     * Elabora una singola riga o record di dati.
     *
     * @param array $data
     * @return array I dati elaborati
     */
    public function process(array $data): array;
}
?>