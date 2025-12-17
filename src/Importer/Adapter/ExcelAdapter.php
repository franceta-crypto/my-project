<?php

namespace App\Importer\Adapter;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;
use RuntimeException;

class ExcelAdapter implements AdapterInterface
{
    public function __construct(
        private readonly ApplicationLogger $logger
    ) {}

    public function supports(string $source): bool
    {
        return preg_match('/\.(xls|xlsx)$/i', $source) === 1;
    }

    public function read(string $source, array $options = []): iterable
    {
        $this->logger->info("Inizio lettura Excel da sorgente: {$source}");

        $asset = \Pimcore\Model\Asset::getByPath($source);
        if (!$asset) {
            $this->logger->error("Impossibile trovare il file Excel: {$source}");
            throw new RuntimeException("Impossibile trovare il file Excel: {$source}");
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'excel_');
        file_put_contents($tmpFile, $asset->getData());

        $spreadsheet = IOFactory::load($tmpFile);
        $sheet = $spreadsheet->getActiveSheet();

        foreach ($sheet->toArray() as $row) {
            yield $row;
        }

        unlink($tmpFile);

        $this->logger->info("Lettura Excel completata");
    }
}
?>
