<?php

namespace App\Command;

use Pimcore\Console\AbstractCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Pimcore\Model\DataObject;
use Pimcore\Model\DataObject\Temp;

class UnifyTempObjectsByEanCommand extends AbstractCommand
{
    protected function configure()
    {
        $this
            ->setName('app:unify-temp-objects')
            ->setDescription('Unifica oggetti Temp per EAN in uno solo per ciascun EAN.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln("<info>Inizio unificazione oggetti Temp per EAN</info>");

        $list = new DataObject\Temp\Listing();
        $objects = $list->load();

        $grouped = [];

        foreach ($objects as $obj) {
            $ean = $obj->getEan();

            if (!$ean) {
                $output->writeln("<comment>Oggetto ID {$obj->getId()} senza EAN, saltato.</comment>");
                continue;
            }

            $grouped[$ean][] = $obj;
        }

        // Verifica o crea la cartella "EAN"
        $targetFolderPath = '/EAN';
        $folder = DataObject\Folder::getByPath($targetFolderPath);
        if (!$folder) {
            $folder = new DataObject\Folder();
            $folder->setKey('EAN');
            $folder->setParent(DataObject::getByPath('/'));
            $folder->save();
        }

        foreach ($grouped as $ean => $group) {
            // Controlla se esiste già un oggetto con questo EAN come chiave
            $existing = DataObject::getByPath("/EAN/{$ean}");
            if ($existing instanceof Temp) {
                $output->writeln("<comment>Oggetto con EAN {$ean} già esistente, salto.</comment>");
                continue;
            }

            $merged = new Temp();
            $merged->setParent($folder);
            $merged->setKey($ean);
            $merged->setEan($ean);

            // Otteniamo solo i campi reali definiti nella classe Temp
            $fieldNames = [];
            $rawFieldDefinitions = $merged->getClass()->getFieldDefinitions();

            foreach ($rawFieldDefinitions as $field => $definition) {
                if ($field !== 'ean') {
                    $fieldNames[] = $field;
                }
            }

            foreach ($fieldNames as $field) {
                $getter = 'get' . ucfirst($field);
                $setter = 'set' . ucfirst($field);

                $values = [];

                foreach ($group as $obj) {
                    if (method_exists($obj, $getter)) {
                        $val = $obj->$getter();
                        if ($val) {
                            if (is_array($val)) {
                                $stringVal = implode(', ', array_map('strval', $val));
                            } else {
                                $stringVal = (string) $val;
                            }

                            $values[] = trim($stringVal);
                        }
                    }
                }

                if (method_exists($merged, $setter)) {
                    $merged->$setter(implode(' | ', array_unique($values)));
                }
            }

            try {
                $merged->save();
                $output->writeln("<info>Creato oggetto unificato per EAN: {$ean}</info>");
            } catch (\Exception $e) {
                $output->writeln("<error>Errore nel salvataggio per EAN {$ean}: {$e->getMessage()}</error>");
            }
        }

        $output->writeln("<info>Unificazione completata con successo.</info>");
        return self::SUCCESS;
    }
}
?>