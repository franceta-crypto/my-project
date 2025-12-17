<?php

namespace App\Command;

use App\Importer\Adapter\AdapterRegistry;
use App\Importer\Processor\ProcessorInterface;
use App\Importer\Normalizer\NormalizerInterface;
use Pimcore\Bundle\ApplicationLoggerBundle\ApplicationLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:test-adapter',
    description: 'Test lettura, processamento e normalizzazione di sorgenti (singolo file o directory)'
)]
class TestAdapterCommand extends Command
{
    /**
     * @param iterable<ProcessorInterface> $processors
     */
    public function __construct(
        private readonly AdapterRegistry $adapterRegistry,
        private readonly ApplicationLogger $applicationLogger,
        private readonly iterable $processors,
        private readonly NormalizerInterface $normalizer
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument(
            'source',
            InputArgument::REQUIRED,
            'Percorso del file o della cartella da elaborare'
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $source = $input->getArgument('source');

        try {
            if (is_dir($source)) {
                // 📁 Se è una cartella → processa tutti i file contenuti
                $output->writeln("<info>Elaborazione cartella: {$source}</info>");
                $files = glob(rtrim($source, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '*');

                foreach ($files as $file) {
                    if (is_file($file)) {
                        $this->processFile($file, $output);
                    }
                }

                $output->writeln("<info>Elaborazione completata per tutti i file nella cartella.</info>");
            } else {
                // 📄 Se è un file singolo → processa solo quello
                $this->processFile($source, $output);
            }

        } catch (\Throwable $e) {
            $this->applicationLogger->error("Errore generale: " . $e->getMessage(), [
                'component' => 'Import',
                'trace' => $e->getTraceAsString(),
            ]);
            $output->writeln("<error>Errore generale: {$e->getMessage()}</error>");
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * Processa un singolo file sorgente.
     */
    private function processFile(string $source, OutputInterface $output): void
    {
        $this->applicationLogger->info("Inizio elaborazione file: {$source}");
        $output->writeln("<comment>Elaborazione file: {$source}</comment>");

        $adapter = $this->adapterRegistry->getAdapterFor($source);
        $adapterName = get_class($adapter);

        $this->applicationLogger->info("Usando adapter: {$adapterName}", [
            'component' => 'Import',
            'adapter' => $adapterName,
        ]);
        $output->writeln("<info>Usando adapter: {$adapterName}</info>");

        $count = 0;
        $header = null;
        $normalizedHeader = [];

        foreach ($adapter->read($source) as $rowIndex => $row) {
            // JSON → usa le chiavi del primo record come header
            if (!array_is_list($row) && $header === null) {
                $header = array_keys($row);
                $normalizedHeader = array_map(fn($h) => trim(strtolower($h)), $header);
                $this->applicationLogger->info("Intestazione JSON rilevata", ['header' => $header]);
            }

            // CSV → prima riga = intestazione
            if (array_is_list($row) && $header === null) {
                $header = $row;
                $normalizedHeader = array_map(fn($h) => trim(strtolower($h)), $header);
                $this->applicationLogger->info("Intestazione CSV", ['header' => $header]);
                continue;
            }

            // Prepara array associativo
            if (array_is_list($row)) {
                if (count($row) !== count($normalizedHeader)) {
                    $this->applicationLogger->warning(
                        "Riga #{$rowIndex} saltata: numero di colonne (" . count($row) . ") diverso dal numero di intestazioni (" . count($normalizedHeader) . ")",
                        ['row' => $row, 'header' => $header]
                    );
                    continue;
                }
                $assocRow = array_combine($normalizedHeader, $row);
            } else {
                $assocRow = $row;
            }

            // Applica Processor
            $processedRow = $assocRow;
            foreach ($this->processors as $processor) {
                $processedRow = $processor->process($processedRow, $header);
            }

            // Applica Normalizer
            $normalizedRow = $this->normalizer->normalize($processedRow);

            // Log riga elaborata
            $logMessage = "Riga #{$rowIndex} normalizzata\n";
            foreach ($normalizedRow as $colName => $value) {
                $logMessage .= "  {$colName}: {$value}\n";
            }

            $this->applicationLogger->info($logMessage);
            $count++;
        }

        $msg = "✅ File {$source} elaborato con successo — {$count} righe processate.";
        $this->applicationLogger->info($msg, ['component' => 'Import']);
        $output->writeln("<info>{$msg}</info>");
    }
}
?>