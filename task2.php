<?php
require_once 'classes/Article.php';

function process(Storable $item): void {
    $item->save();
}

$article = new Article("PHP-интерфейсы", "Описание работы с интерфейсами");

$article->save();
$data = $article->load(1);
echo "Загружено: " . $data['title'] . "\n";

process($article);

echo "\nЛоги:\n";
foreach ($article->getLogs() as $log) {
    echo "- $log\n";
}