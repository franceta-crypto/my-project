<?php

namespace App\Importer\Adapter;

use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;
use RuntimeException;

class XmlAdapter implements AdapterInterface
{
    public function __construct(
        private readonly ApplicationLogger $logger
    ) {}

    public function supports(string $source): bool
    {
        return str_ends_with(strtolower($source), '.xml');
    }

    public function read(string $source, array $options = []): iterable
    {
        $asset = \Pimcore\Model\Asset::getByPath($source);
        if (!$asset) {
            $this->logger->error("Impossibile trovare il file XML: {$source}");
            throw new RuntimeException("Impossibile trovare il file XML: {$source}");
        }

        $xml = simplexml_load_string($asset->getData(), 'SimpleXMLElement', LIBXML_NOERROR | LIBXML_ERR_FATAL);
        if ($xml === false) {
            $this->logger->error("Errore parsing XML: {$source}");
            throw new RuntimeException("Errore parsing XML: {$source}");
        }

        foreach ($xml as $row) {
            yield json_decode(json_encode($row), true); // converte SimpleXMLElement in array
        }
    }
}
?>
