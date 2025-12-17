<?php
/* 🔧 Operazione eseguita
Carica tutti gli oggetti della classe Autore

Per ogni oggetto, estrae il valore del campo Nome.

Cerca oggetti nella classe Temp

Per ogni valore di Nome trovato, cerca un oggetto Temp il cui campo Autore (sorgente dati) abbia esattamente lo stesso valore (dopo aver fatto trim() per rimuovere eventuali spazi iniziali/finali).

Associa l’oggetto Autore al campo relazione Autore_relation dell’oggetto Temp

Se trova una corrispondenza tra Autore.Nome e Temp.Autore, allora:

imposta il campo Autore_relation dell’oggetto Temp con il riferimento all’oggetto Autore corrispondente.

salva l’oggetto Temp aggiornato.

ATTENZIONE, IL COMANDO è OTTIMIZZATO PER IL TARGET CAMPO DI RELAZIONE, OTTIMIZZARLO*/

namespace App\Command;

use Pimcore\Model\DataObject;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'reconciliation')]
class ReconciliationCommand extends Command
{
    protected function configure(): void
    {
        $this
            ->setDescription('Associa oggetti da una classe target a oggetti di una classe source basandosi su un campo stringa normalizzato.')
            ->addOption('source-class', null, InputOption::VALUE_REQUIRED, 'Classe sorgente (es. Autore)')
            ->addOption('source-field', null, InputOption::VALUE_REQUIRED, 'Campo sorgente (es. Nome)')
            ->addOption('target-class', null, InputOption::VALUE_REQUIRED, 'Classe target (es. Temp)')
            ->addOption('target-field', null, InputOption::VALUE_REQUIRED, 'Campo relazione nella classe target (es. Autore_relation)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sourceClass = $input->getOption('source-class');
        $sourceField = $input->getOption('source-field');
        $targetClass = $input->getOption('target-class');
        $targetField = $input->getOption('target-field');

        if (!$sourceClass || !$sourceField || !$targetClass || !$targetField) {
            $output->writeln('<error>Devi specificare --source-class, --source-field, --target-class e --target-field</error>');
            return Command::FAILURE;
        }

        $sourceClassName = "\\Pimcore\\Model\\DataObject\\" . $sourceClass;
        $targetClassName = "\\Pimcore\\Model\\DataObject\\" . $targetClass;

        if (!class_exists($sourceClassName) || !class_exists($targetClassName)) {
            $output->writeln("<error>Classi non trovate: $sourceClassName o $targetClassName</error>");
            return Command::FAILURE;
        }

        $normalize = fn($str) => preg_replace('/\s+/', ' ', strtolower(trim(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $str))));

        $sourceListingClass = $sourceClassName . '\\Listing';
        $sourceList = new $sourceListingClass();
        $output->writeln("🔍 Oggetti trovati nella classe '$sourceClass': " . count($sourceList));

        $targetListingClass = $targetClassName . '\\Listing';
        $targetList = new $targetListingClass();
        $targetList->load();

        $count = 0;

        foreach ($sourceList as $sourceObject) {
            $getter = 'get' . ucfirst($sourceField);
            if (!method_exists($sourceObject, $getter)) {
                $output->writeln("<error>Il metodo '$getter' non esiste sulla classe '$sourceClass'</error>");
                continue;
            }

            $value = $normalize($sourceObject->$getter());
            $output->writeln("➤ ID: {$sourceObject->getId()} - Valore campo '$sourceField': '" . $value . "'");

            $matchedTarget = null;

            foreach ($targetList as $targetObject) {
                $targetValueGetter = 'get' . ucfirst(str_replace('_relation', '', $targetField));
                if (method_exists($targetObject, $targetValueGetter)) {
                    $targetValue = $normalize($targetObject->$targetValueGetter());
                    if ($targetValue === $value) {
                        $matchedTarget = $targetObject;
                        break;
                    }
                }
            }

            if ($matchedTarget) {
                $relationSetter = 'set' . ucfirst($targetField);
                if (method_exists($matchedTarget, $relationSetter)) {
                    // Passa un array contenente l'oggetto Autore
                    $matchedTarget->$relationSetter([$sourceObject]);
                    $matchedTarget->save();
                    $output->writeln("   ✅ Relazione impostata su oggetto ID {$matchedTarget->getId()}");
                    $count++;
                } else {
                    $output->writeln("<error>Il metodo '$relationSetter' non esiste su '$targetClass'</error>");
                }
            } else {
                $output->writeln("   ⚠ Oggetto target non trovato con il valore: '" . $value . "'");
            }
        }

        $output->writeln("✅ Totale oggetti aggiornati: $count");

        return Command::SUCCESS;
    }
}
?>