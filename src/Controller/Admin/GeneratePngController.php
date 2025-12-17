<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Process\Process;
use Pimcore\Model\Asset;
use Pimcore\Model\Asset\Folder;

class GeneratePngController extends AbstractController
{
    #[Route('/admin/run-html-to-png', name: 'admin_run_html_to_png')]
    public function runPythonScript(): JsonResponse
    {
        // Percorso dello script Python
        $scriptPath = '/var/www/html/src/Command/Locandine/html_to_png.py';

        // Percorso assoluto di Python
        $pythonPath = '/Library/Frameworks/Python.framework/Versions/3.13/bin/python3';

        // Percorso temporaneo dove verrà generato il PNG
        $tempOutput = sys_get_temp_dir() . '/locandina_output.png';

        // Esegui lo script Python
        $process = new Process(['/usr/bin/env', 'python3', $scriptPath, $tempOutput]);
        $process->run();

        if (!$process->isSuccessful()) {
            return new JsonResponse([
                'success' => false,
                'error' => trim($process->getErrorOutput() ?: 'Errore sconosciuto durante l’esecuzione dello script.'),
            ], 500);
        }

        // Salva il PNG nella cartella Assets → Locandine/output
        try {
            $folderPath = '/Locandine/output';

            // Trova o crea la cartella
            $folder = Asset::getByPath($folderPath);
            if (!$folder instanceof Folder) {
                $locandineFolder = Asset::getByPath('/Locandine');
                if (!$locandineFolder instanceof Folder) {
                    $locandineFolder = Folder::create(['parentId' => 1, 'filename' => 'Locandine']);
                }
                $folder = Folder::create(['parentId' => $locandineFolder->getId(), 'filename' => 'output']);
            }

            // Carica il file come nuovo asset
            $asset = new Asset();
            $asset->setParent($folder);
            $asset->setFilename('locandina_' . date('Ymd_His') . '.png');
            $asset->setData(file_get_contents($tempOutput));
            $asset->setMimeType('image/png');
            $asset->save();

        } catch (\Throwable $e) {
            return new JsonResponse([
                'success' => false,
                'error' => 'Errore durante il salvataggio negli Asset: ' . $e->getMessage(),
            ], 500);
        }

        return new JsonResponse([
            'success' => true,
            'message' => '✅ PNG generato e salvato in /Locandine/output',
        ]);
    }
}
?>