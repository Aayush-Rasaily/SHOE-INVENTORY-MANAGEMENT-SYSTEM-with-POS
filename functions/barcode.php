<?php
// Safe barcode image generator — returns PNG or a tiny transparent PNG on error
// Usage: functions/barcode.php?code=12345
ini_set('display_errors', 0);
error_reporting(0);
// Start output buffering to prevent accidental output (warnings/whitespace) before image
if (!ob_get_level()) {
	ob_start();
}

require __DIR__ . '/../vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorSVG;

// Get and sanitize code
$code = isset($_GET['code']) ? (string) $_GET['code'] : '000000';
$code = preg_replace('/[^0-9A-Za-z\-]/', '', $code);
if ($code === '') {
	$code = '000000';
}

try {
	// Use SVG generator (no GD dependency)
	$generator = new BarcodeGeneratorSVG();
	// Width factor and height tuned for table display
	$svg = $generator->getBarcode($code, $generator::TYPE_CODE_128, 1.5, 40, 'black');
	if ($svg === false || $svg === null || trim($svg) === '') {
		throw new \RuntimeException('SVG generator returned no data');
	}
	// Clear any buffered output and send clean SVG
	if (ob_get_length() !== false) {
		@ob_end_clean();
	}
	header('Content-Type: image/svg+xml');
	header('Cache-Control: public, max-age=3600');
	echo $svg;
} catch (\Throwable $e) {
	// Log the error for debugging
	$logDir = __DIR__ . '/logs';
	if (!is_dir($logDir)) {
		@mkdir($logDir, 0755, true);
	}
	$logFile = $logDir . '/barcode_errors.log';
	$msg = date('Y-m-d H:i:s') . " | code=" . $code . " | " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n";
	@file_put_contents($logFile, $msg, FILE_APPEND | LOCK_EX);

	// Clear any buffered output and send a clean SVG fallback
	if (ob_get_length() !== false) {
		@ob_end_clean();
	}
	header('Content-Type: image/svg+xml');
	header('Cache-Control: no-cache');
	$safe = htmlspecialchars($code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	$svg = <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="300" height="80" viewBox="0 0 300 80">
  <rect width="100%" height="100%" fill="#ffffff"/>
  <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="20" fill="#000">$safe</text>
</svg>
SVG;
	echo $svg;
}
 