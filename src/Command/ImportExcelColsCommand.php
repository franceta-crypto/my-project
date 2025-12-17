<?php

namespace App\Command;

use Pimcore\Model\Asset;
use Pimcore\Model\Asset\Folder as AssetFolder;
use Pimcore\Model\DataObject;
use Pimcore\Model\DataObject\ClassDefinition;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputOption;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportExcelColsCommand extends Command
{
    protected static $defaultName = 'import:excel-cols';

    protected function configure()
    {
        $this
            ->setDescription('Importa colonne da un file Excel e aggiorna una classe di Pimcore')
            ->addOption(
                'class',
                null,
                InputOption::VALUE_REQUIRED,
                'Nome della classe Pimcore da usare per importare i dati',
                'Temp'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $className = $input->getOption('class');
        $fullClassName = '\\Pimcore\\Model\\DataObject\\' . $className;

        if (!class_exists($fullClassName)) {
            $output->writeln("<error>❌ Classe PHP $fullClassName non trovata</error>");
            return Command::FAILURE;
        }

        $classDef = ClassDefinition::getByName($className);

        if (!$classDef) {
            $output->writeln("<error>❌ Classe Pimcore $className non trovata</error>");
            return Command::FAILURE;
        }

        $folder = Asset::getByPath('/in');
        if (!$folder || !$folder instanceof AssetFolder) {
            $output->writeln('<error>❌ Cartella /in non trovata nel DAM</error>');
            return Command::FAILURE;
        }

        $children = $folder->getChildren();
        $asset = null;

        foreach ($children as $child) {
            if (method_exists($child, 'getFilename')) {
                $extension = strtolower(pathinfo($child->getFilename(), PATHINFO_EXTENSION));
                if ($extension === 'xlsx') {
                    $asset = $child;
                    break;
                }
            }
        }

        if (!$asset) {
            $output->writeln('<error>❌ Nessun file Excel trovato in /in</error>');
            return Command::FAILURE;
        }

        $filenameWithoutExtension = pathinfo($asset->getFilename(), PATHINFO_FILENAME);
        $folderPath = '/' . $filenameWithoutExtension;
        $parentFolder = DataObject::getByPath($folderPath);

        if (!$parentFolder) {
            $parentFolder = new DataObject\Folder();
            $parentFolder->setKey(\Pimcore\Model\Element\Service::getValidKey($filenameWithoutExtension, 'object'));
            $parentFolder->setParentId(1);
            $parentFolder->save();
            $output->writeln("📁 Cartella creata: $folderPath");
        }

        $tmpFilePath = sys_get_temp_dir() . '/' . uniqid('excel_', true) . '.xlsx';
        file_put_contents($tmpFilePath, $asset->getData());

        try {
            $spreadsheet = IOFactory::load($tmpFilePath);
            $sheet = $spreadsheet->getActiveSheet();

            $headerRow = $sheet->rangeToArray('A1:' . $sheet->getHighestColumn() . '1')[0];
            $output->writeln("📊 Header: " . implode(', ', $headerRow));

            $existingFields = array_map(fn($f) => $f->getName(), $classDef->getFieldDefinitions());

            foreach ($headerRow as $colName) {
                $key = $this->sanitizeColumnName($colName);

                if (!in_array($key, $existingFields)) {
                    $output->writeln("➕ Aggiunta campo '$key'");

                    $inputField = new \Pimcore\Model\DataObject\ClassDefinition\Data\Input();
                    $inputField->setName($key);
                    $inputField->setTitle($colName);
                    $inputField->setMandatory(false);
                    $inputField->setNoteditable(false);
                    $inputField->setVisibleGridView(true);
                    $inputField->setVisibleSearch(true);
                    $inputField->setIndex(true);

                    $classDef->addFieldDefinition($key, $inputField);
                }
            }

            $classDef->save();
            $output->writeln("✅ Campi aggiornati nella classe $className");

            $highestRow = $sheet->getHighestDataRow();

            for ($row = 2; $row <= $highestRow; $row++) {
                $dataRow = $sheet->rangeToArray('A' . $row . ':' . $sheet->getHighestColumn() . $row)[0];

                $object = new $fullClassName();
                $object->setKey(\Pimcore\Model\Element\Service::getValidKey(uniqid(strtolower($className) . '_'), 'object'));
                $object->setParent($parentFolder);

                foreach ($headerRow as $i => $colName) {
                    $key = $this->sanitizeColumnName($colName);
                    $value = $dataRow[$i] ?? '';
                    $setter = 'set' . ucfirst($key);

                    if (method_exists($object, $setter)) {
                        $object->$setter($value);
                        $output->writeln("🔢 Riga $row ➜ Set $key ➜ $value");
                    } else {
                        $output->writeln("⚠️ Riga $row ➜ Setter $setter non trovato. Skippato.");
                    }
                }

                $object->save();
                $output->writeln("🎉 Riga $row ➜ Oggetto $className creato con successo");
            }

            $this->moveAssetToFolder($asset, '/out', $output);
        } catch (\Exception $e) {
            $output->writeln('<error>❌ Errore: ' . $e->getMessage() . '</error>');
            $this->moveAssetToFolder($asset, '/err', $output);
        } finally {
            if (file_exists($tmpFilePath)) {
                unlink($tmpFilePath);
            }
        }

        return Command::SUCCESS;
    }

    private function sanitizeColumnName(string $columnName): string
    {
        $sanitized = preg_replace('/[^a-zA-Z0-9_]/', '_', $columnName);
        return ucfirst(strtolower($sanitized));
    }

    private function moveAssetToFolder(Asset $asset, string $targetPath, OutputInterface $output): void
    {
        $targetFolder = Asset::getByPath($targetPath);

        if (!$targetFolder) {
            $targetFolder = new AssetFolder();
            $targetFolder->setFilename(basename($targetPath));
            $targetFolder->setParent(Asset::getByPath(dirname($targetPath)));
            $targetFolder->save();
            $output->writeln("📁 Cartella creata: $targetPath");
        }

        $asset->setParent($targetFolder);
        $asset->save();
        $output->writeln("📦 Asset spostato in: $targetPath");
    }
}
?>