<?php

namespace App\Importer\Adapter;

use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;
use Pimcore\Model\Asset;
use RuntimeException;

class CsvAdapter implements AdapterInterface
{
    public function __construct(
        private readonly ApplicationLogger $logger
    ) {}

    public function supports(string $source): bool
    {
        return str_ends_with(strtolower($source), '.csv');
    }

    public function read(string $source, array $options = []): iterable
    {
        $asset = Asset::getByPath($source);
        if (!$asset) {
            throw new RuntimeException("Impossibile trovare il file CSV: {$source}");
        }

        $stream = $asset->getStream();
        if (!$stream) {
            throw new RuntimeException("Impossibile aprire lo stream per: {$source}");
        }

        $handle = fopen('php://temp', 'r+');
        stream_copy_to_stream($stream, $handle);
        rewind($handle);

        $header = null;
        $normalizedHeader = [];

        // Rileva separatore (',' o ';')
        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            // Pulisce spazi e BOM
            $row = array_map(fn($v) => trim($v, " \t\n\r\0\x0B\xEF\xBB\xBF"), $row);

            if ($header === null) {
                $header = $row;
                $normalizedHeader = array_map(fn($h) => trim(strtolower($h)), $header);
                continue;
            }

            // Salta righe vuote
            if (count(array_filter($row, fn($v) => $v !== '')) === 0) {
                continue;
            }

            // Restituisce array associativo
            if (count($row) !== count($normalizedHeader)) {
                $this->logger->warning(
                    "Riga saltata: numero di colonne (" . count($row) . ") diverso dal numero di intestazioni (" . count($normalizedHeader) . ")",
                    ['row' => $row, 'header' => $header]
                );
                continue;
            }

            yield array_combine($normalizedHeader, $row);
        }

        fclose($handle);
        fclose($stream);
    }
}
?>
