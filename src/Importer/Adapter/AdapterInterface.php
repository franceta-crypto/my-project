<?php

namespace App\Importer\Adapter;

/**
 * Interfaccia per gli adapter di importazione dati.
 */
interface AdapterInterface
{
    /**
     * Indica se questo adapter può gestire la sorgente specificata.
     */
    public function supports(string $source): bool;

    /**
     * Legge una sorgente di dati e restituisce un iterable di righe.
     *
     * @param string $source Percorso o identificatore della sorgente (es. file CSV, URL, ecc.)
     * @param array $options Opzioni aggiuntive per la lettura
     *
     * @return iterable Righe lette
     */
    public function read(string $source, array $options = []): iterable;
}
?>