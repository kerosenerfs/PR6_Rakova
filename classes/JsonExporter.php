<?php
trait JsonExporter {
    public function describe(): string {
        return json_encode(['type' => get_class($this), 'format' => 'JSON']);
    }
}