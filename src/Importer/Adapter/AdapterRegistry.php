<?php

namespace App\Importer\Adapter;

use RuntimeException;

class AdapterRegistry
{
    /**
     * @param iterable<AdapterInterface> $adapters
     */
    public function __construct(private iterable $adapters)
    {
    }

    public function getAdapterFor(string $source): AdapterInterface
    {
        foreach ($this->adapters as $adapter) {
            if ($adapter->supports($source)) {
                return $adapter;
            }
        }

        throw new RuntimeException("Nessun adapter disponibile per la sorgente: $source");
    }
}
?>