<?php

namespace App\Command;

use Pimcore\Model\DataObject;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'reset:key')]
class ResetKeyCommand extends Command
{
    protected function configure(): void
    {
        $this
            ->setDescription('Aggiorna la chiave (key) degli oggetti Pimcore usando un campo interno.')
            ->addOption('class', null, InputOption::VALUE_REQUIRED, 'Classe Pimcore (es. Autore)')
            ->addOption('from', null, InputOption::VALUE_REQUIRED, 'Campo da cui prendere il valore per la chiave');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $class = $input->getOption('class');
        $fromField = $input->getOption('from');

        if (!$class || !$fromField) {
            $output->writeln('<error>Devi specificare sia --class che --from</error>');
            return Command::FAILURE;
        }

        $className = "\\Pimcore\\Model\\DataObject\\" . $class;
        if (!class_exists($className)) {
            $output->writeln("<error>Classe '$className' non trovata</error>");
            return Command::FAILURE;
        }

        $listingClass = $className . '\\Listing';
        $list = new $listingClass();
        $output->writeln("🔍 Oggetti trovati: " . count($list));

        $usedKeys = [];
        $count = 0;

        foreach ($list as $object) {
            $getter = 'get' . ucfirst($fromField);
            if (!method_exists($object, $getter)) {
                $output->writeln("<error>Il metodo '$getter' non esiste sulla classe '$class'</error>");
                continue;
            }

            $value = $object->$getter();
            $output->writeln("➤ ID: {$object->getId()} - Valore campo '$fromField': " . var_export($value, true));

            if ($value) {
                // Mantieni solo caratteri alfanumerici, spazi, trattini, @ e .
                $key = strtolower(preg_replace('/[^a-z0-9@\.\- ]+/i', '', trim($value)));
                $key = trim($key, '-'); // Pulisci trattini ai margini

                // Rendi la chiave univoca
                $originalKey = $key;
                $suffix = 1;
                while (in_array($key, $usedKeys)) {
                    $key = $originalKey . '-' . $suffix;
                    $suffix++;
                }

                $usedKeys[] = $key;

                $output->writeln("   ↳ Chiave generata: $key");

                $object->setKey($key);
                $object->save();
                $output->writeln("   ✅ Oggetto aggiornato!");
                $count++;
            } else {
                $output->writeln("   ⚠ Campo vuoto, oggetto ignorato.");
            }
        }

        $output->writeln("✅ Totale oggetti aggiornati: $count");

        return Command::SUCCESS;
    }
}
?>