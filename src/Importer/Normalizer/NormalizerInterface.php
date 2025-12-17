<?php

namespace App\Importer\Normalizer;

interface NormalizerInterface
{
    /**
     * Normalizza una riga processata
     *
     * @param array $row Righe processate
     * @return array Righe normalizzate
     */
    public function normalize(array $row): array;
}
?>
