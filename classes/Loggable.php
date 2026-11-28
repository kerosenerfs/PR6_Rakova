<?php
interface Loggable {
    public function log(string $message): void;
    public function getLogs(): array;
}