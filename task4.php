<?php
require_once 'classes/Report.php';

$report = new Report();
echo "JSON: " . $report->describe() . "\n";
echo "XML: " . $report->describeAsXml() . "\n";