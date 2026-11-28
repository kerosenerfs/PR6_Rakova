<?php
trait Loggable {
    private array $logs = [];

    public function log(string $message): void {
        $this->logs[] = "[" . date('Y-m-d H:i:s') . "] " . $message;
    }

    public function printLogs(): void {
        foreach ($this->logs as $log) {
            echo $log . "\n";
        }
    }
}