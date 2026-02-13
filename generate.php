<?php

require __DIR__ . '/vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$contents = $input['contents'] ?? null;
$size     = $input['size'] ?? 300;
$logoUrl  = $input['logo'] ?? null;
$format   = $input['format'] ?? 'png';

if (!$contents) {
    http_response_code(400);
    echo json_encode(['error' => 'contents is required']);
    exit;
}

$filename  = time() . '_' . uniqid();
$uploadDir = __DIR__ . '/uploads/qr/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$logoPath        = '';
$logoResizeWidth = null;
if ($logoUrl) {
    $logoPath = $uploadDir . 'temp_logo_' . uniqid() . '.png';
    file_put_contents($logoPath, file_get_contents($logoUrl));
    $logoResizeWidth = (int) ($size * 0.5);
}

try {
    $writer = $format === 'svg' ? new SvgWriter() : new PngWriter();

    $builder = new Builder(
        writer: $writer,
        data: $contents,
        encoding: new Encoding('UTF-8'),
        errorCorrectionLevel: ErrorCorrectionLevel::High,
        size: (int) $size,
        margin: 10,
        logoPath: $logoPath,
        logoResizeToWidth: $logoResizeWidth
    );

    $result   = $builder->build();
    $filePath = $uploadDir . $filename . '.' . $format;
    $result->saveToFile($filePath);

    if ($logoPath !== '' && file_exists($logoPath)) {
        unlink($logoPath);
    }

    echo json_encode([
        'path' => '/uploads/qr/' . $filename . '.' . $format,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
    ]);
}
