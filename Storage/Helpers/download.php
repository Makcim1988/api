<?php
$zip = new ZipArchive();
$tmp = tempnam(sys_get_temp_dir(), 'zip');

if ($zip->open($tmp, ZipArchive::CREATE) !== true) {
    die('Не удалось создать архив');
}

$folder = __DIR__ . '/../phones/o';
foreach (scandir($folder) as $file) {
    if ($file !== '.' && $file !== '..') {
        $zip->addFile("$folder/$file", $file);
        // максимальное сжатие для каждого файла
        $zip->setCompressionName($file, ZipArchive::CM_DEFLATE, 9);
    }
}
$zip->close();

// Заголовки для скачивания
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="phones.zip"');
header('Content-Length: ' . filesize($tmp));
header('Cache-Control: no-cache');
header('Connection: close');

// Отдаём архив
readfile($tmp);
flush();

// Удаляем временный файл после отдачи
unlink($tmp);
exit;
