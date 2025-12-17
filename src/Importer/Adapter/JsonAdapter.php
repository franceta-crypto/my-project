<?php

namespace App\Importer\Adapter;

use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;
use RuntimeException;

class JsonAdapter implements AdapterInterface
{
    public function __construct(
        private readonly ApplicationLogger $logger
    ) {}

    public function supports(string $source): bool
    {
        return str_ends_with(strtolower($source), '.json');
    }

    public function read(string $source, array $options = []): iterable
    {
        $asset = \Pimcore\Model\Asset::getByPath($source);
        if (!$asset) {
            $this->logger->error("Impossibile trovare il file JSON: {$source}");
            throw new RuntimeException("Impossibile trovare il file JSON: {$source}");
        }

        $content = $asset->getData(); // ottieni il contenuto come stringa
        $data = json_decode($content, true);

        if (!is_array($data)) {
            $this->logger->error("Errore parsing JSON: {$source}");
            throw new RuntimeException("Errore parsing JSON: {$source}");
        }

        foreach ($data as $row) {
            yield $row;
        }
    }
}
?>
