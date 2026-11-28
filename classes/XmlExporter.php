<?php
trait XmlExporter {
    public function describe(): string {
        return "<report><type>" . get_class($this) . "</type><format>XML</format></report>";
    }
}