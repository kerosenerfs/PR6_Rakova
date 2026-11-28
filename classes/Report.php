<?php
require_once __DIR__ . '/JsonExporter.php';
require_once __DIR__ . '/XmlExporter.php';

class Report {
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }
}