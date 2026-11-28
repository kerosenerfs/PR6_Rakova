<?php
require_once __DIR__ . '/Loggable.php';
require_once __DIR__ . '/Storable.php';

class Article implements Loggable, Storable {
    private array $logs = [];

    public function __construct(
        private string $title,
        private string $text
    ) {}

    public function log(string $message): void {
        $this->logs[] = "[" . date('Y-m-d H:i:s') . "] " . $message;
    }

    public function getLogs(): array {
        return $this->logs;
    }

    public function save(): bool {
        $this->log("Статья сохранена");
        return true;
    }

    public function load(int $id): mixed {
        $this->log("Загрузка статьи ID=$id");
        return ['id' => $id, 'title' => $this->title, 'text' => $this->text];
    }
}