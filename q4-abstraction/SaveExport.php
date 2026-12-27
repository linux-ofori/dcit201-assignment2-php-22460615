<?php

declare(strict_types=1);

require_once "Exportable.php";
function saveReport(Exportable $e,array $rows,string $basename): string {
    $folder = "output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $extension = $e->getFileExtension();

    $filePath = $folder . "/" . $basename . "." . $extension;

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}