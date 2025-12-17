<?php
namespace App\EventListener;

use Pimcore\Event\BundleManager\PathsEvent;

class PimcoreAdminListener
{
    public function addJSFiles(PathsEvent $event): void
    {
        $event->addPaths([
            '/bundles/appadmin/js/object-editor-button.js', // percorso del tuo JS
        ]);
    }

    public function addCSSFiles(PathsEvent $event): void
    {
        $event->addPaths([
            '/bundles/appadmin/css/object-editor-button.css', // opzionale
        ]);
    }
}
?>