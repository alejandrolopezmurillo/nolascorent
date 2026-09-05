<?php

namespace App\Services;

use App\Models\Payment;

/**
 * Generador autónomo de Códigos QR en PHP nativo (ISO/IEC 18004).
 * No requiere paquetes externos ni conexión a internet.
 * Compatible con DomPDF (SVG & Base64 PNG).
 */
class QrCodeService
{
    /**
     * Genera la URL oficial de verificación del recibo con firma de seguridad.
     */
    public static function verificationUrl(Payment $payment): string
    {
        return url('/receipts/verify/'.$payment->id.'?sig='.$payment->verificationHash());
    }

    /**
     * Genera el código QR en formato SVG.
     */
    public static function svg(
        string $text,
        int $size = 180,
        int $margin = 2,
        string $dark = '#0f172a',
        string $light = '#ffffff'
    ): string {
        $matrix = self::encode($text);
        $count = count($matrix);
        $totalModules = $count + ($margin * 2);
        $moduleSize = $size / $totalModules;

        $svg = [];
        $svg[] = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="%d" height="%d" viewBox="0 0 %d %d">',
            $size,
            $size,
            $size,
            $size
        );

        if ($light !== 'transparent') {
            $svg[] = sprintf('<rect width="%d" height="%d" fill="%s" />', $size, $size, htmlspecialchars($light));
        }

        $path = [];
        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c]) {
                    $x = ($c + $margin) * $moduleSize;
                    $y = ($r + $margin) * $moduleSize;
                    $path[] = sprintf('M%.2f,%.2fh%.2fv%.2fh-%.2fZ', $x, $y, $moduleSize, $moduleSize, $moduleSize);
                }
            }
        }

        $svg[] = sprintf('<path d="%s" fill="%s" />', implode(' ', $path), htmlspecialchars($dark));
        $svg[] = '</svg>';

        return implode("\n", $svg);
    }

    /**
     * Genera un Data URI (PNG base64 si GD está disponible, o SVG base64) para incrustar en HTML o DomPDF.
     */
    public static function dataUri(string $text, int $size = 180, int $margin = 2): string
    {
        if (function_exists('imagecreatetruecolor') && function_exists('imagepng')) {
            $pngBinary = self::pngBinary($text, $size, $margin);
            if ($pngBinary !== null) {
                return 'data:image/png;base64,'.base64_encode($pngBinary);
            }
        }

        $svg = self::svg($text, $size, $margin);

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    /**
     * Genera los bytes binarios de un PNG usando PHP GD.
     */
    public static function pngBinary(string $text, int $size = 180, int $margin = 2): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $matrix = self::encode($text);
        $count = count($matrix);
        $totalModules = $count + ($margin * 2);
        $scale = max(2, (int) round($size / $totalModules));
        $imageSize = $totalModules * $scale;

        $im = imagecreatetruecolor($imageSize, $imageSize);
        if (! $im) {
            return null;
        }

        $white = imagecolorallocate($im, 255, 255, 255);
        $dark = imagecolorallocate($im, 15, 23, 42); // Slate-900

        imagefilledrectangle($im, 0, 0, $imageSize, $imageSize, $white);

        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c]) {
                    $x1 = ($c + $margin) * $scale;
                    $y1 = ($r + $margin) * $scale;
                    $x2 = $x1 + $scale - 1;
                    $y2 = $y1 + $scale - 1;
                    imagefilledrectangle($im, $x1, $y1, $x2, $y2, $dark);
                }
            }
        }

        ob_start();
        imagepng($im);
        $binary = ob_get_clean();
        imagedestroy($im);

        return $binary ?: null;
    }

    /**
     * Genera la matriz booleana 2D de módulos QR para el texto dado.
     *
     * @return array<int, array<int, bool>>
     */
    public static function encode(string $text): array
    {
        return (new QrEncoder)->encodeToMatrix($text);
    }
}

/**
 * Motor de codificación QR ISO/IEC 18004 autónomo.
 */
class QrEncoder
{
    // Constantes de Modo
    private const MODE_BYTE = 4;

    // Tablas de capacidades para corrección de errores Media (M)
    // [Versión => [TotalCodewords, ECCodewords, DataCodewords, BlocksG1, DataPerBlockG1, BlocksG2, DataPerBlockG2]]
    private static array $versionSpecs = [
        1 => [26, 10, 16, 1, 16, 0, 0],
        2 => [44, 16, 28, 1, 28, 0, 0],
        3 => [70, 26, 44, 1, 44, 0, 0],
        4 => [100, 36, 64, 2, 32, 0, 0],
        5 => [134, 48, 86, 2, 43, 0, 0],
        6 => [172, 64, 108, 4, 27, 0, 0],
        7 => [196, 72, 124, 4, 31, 0, 0],
        8 => [242, 88, 154, 2, 38, 2, 39],
        9 => [292, 110, 182, 3, 36, 2, 37],
        10 => [346, 130, 216, 4, 43, 1, 44],
    ];

    // Posiciones de patrones de alineación para versiones 2 a 10
    private static array $alignmentPatternPositions = [
        2 => [6, 18],
        3 => [6, 22],
        4 => [6, 26],
        5 => [6, 30],
        6 => [6, 34],
        7 => [6, 22, 38],
        8 => [6, 24, 42],
        9 => [6, 26, 46],
        10 => [6, 28, 50],
    ];

    // Información de formato para corrección M (bits 0 a 7 de máscara)
    private static array $formatInfo = [
        0 => 0b101010000010010,
        1 => 0b101000100100101,
        2 => 0b101111001111100,
        3 => 0b101101101001011,
        4 => 0b100010111111001,
        5 => 0b100000011001110,
        6 => 0b100111110010111,
        7 => 0b100101010100000,
    ];

    // Tablas de Galois Field GF(256)
    private static ?array $gfExp = null;

    private static ?array $gfLog = null;

    public function __construct()
    {
        self::initGf();
    }

    /**
     * Codifica texto en matriz booleana.
     */
    public function encodeToMatrix(string $text): array
    {
        $dataLength = strlen($text);
        $version = self::selectVersion($dataLength);
        $size = 17 + ($version * 4);

        // 1. Generar bitstream de datos
        $dataBytes = self::generateDataCodewords($text, $version);

        // 2. Generar bloques con corrección de errores (Reed-Solomon)
        $finalCodewords = self::interleaveBlocks($dataBytes, $version);

        // 3. Crear matriz base con patrones fijos (Buscadores, Timing, Alineación)
        $matrix = array_fill(0, $size, array_fill(0, $size, null));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        self::placeFinderPatterns($matrix, $reserved, $size);
        self::placeTimingPatterns($matrix, $reserved, $size);
        self::placeAlignmentPatterns($matrix, $reserved, $version);
        self::reserveFormatAreas($matrix, $reserved, $size);

        // 4. Colocar datos en la matriz seleccionando la mejor máscara (0 a 7)
        $bestMask = 0;
        $lowestPenalty = PHP_INT_MAX;
        $bestMatrix = null;

        for ($mask = 0; $mask < 8; $mask++) {
            $testMatrix = $matrix;
            self::placeDataAndMask($testMatrix, $reserved, $finalCodewords, $mask, $size);
            self::placeFormatInfo($testMatrix, $mask, $size);

            $penalty = self::calculatePenalty($testMatrix, $size);
            if ($penalty < $lowestPenalty) {
                $lowestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $testMatrix;
            }
        }

        // Convertir cualquier null restante en false
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                $bestMatrix[$r][$c] = (bool) ($bestMatrix[$r][$c] ?? false);
            }
        }

        return $bestMatrix;
    }

    private static function selectVersion(int $dataLength): int
    {
        foreach (self::$versionSpecs as $ver => $spec) {
            $maxData = $spec[2];
            // Header: 4 bits mode + (version < 10 ? 8 : 16) bits count
            $charCountBits = $ver < 10 ? 8 : 16;
            $requiredBits = 4 + $charCountBits + ($dataLength * 8);
            $requiredBytes = (int) ceil($requiredBits / 8);

            if ($requiredBytes <= $maxData) {
                return $ver;
            }
        }

        return 10;
    }

    private static function generateDataCodewords(string $text, int $version): array
    {
        $spec = self::$versionSpecs[$version];
        $totalDataCodewords = $spec[2];
        $dataLength = strlen($text);

        // Bit stream
        $bits = '';
        $bits .= '0100'; // Byte mode
        $charCountBits = $version < 10 ? 8 : 16;
        $bits .= str_pad(decbin($dataLength), $charCountBits, '0', STR_PAD_LEFT);

        for ($i = 0; $i < $dataLength; $i++) {
            $bits .= str_pad(decbin(ord($text[$i])), 8, '0', STR_PAD_LEFT);
        }

        // Terminator
        $maxBits = $totalDataCodewords * 8;
        $bits .= str_repeat('0', min(4, max(0, $maxBits - strlen($bits))));

        // Padding to byte boundary
        while (strlen($bits) % 8 !== 0) {
            $bits .= '0';
        }

        $bytes = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $bytes[] = bindec(substr($bits, $i, 8));
        }

        // Pad codewords
        $pad = [0xEC, 0x11];
        $padIdx = 0;
        while (count($bytes) < $totalDataCodewords) {
            $bytes[] = $pad[$padIdx % 2];
            $padIdx++;
        }

        return $bytes;
    }

    private static function interleaveBlocks(array $dataBytes, int $version): array
    {
        $spec = self::$versionSpecs[$version];
        $totalCodewords = $spec[0];
        $ecPerBlock = (int) ($spec[1] / ($spec[3] + $spec[5]));
        $blocksG1 = $spec[3];
        $dataG1 = $spec[4];
        $blocksG2 = $spec[5];
        $dataG2 = $spec[6];

        $totalBlocks = $blocksG1 + $blocksG2;
        $dataBlocks = [];
        $ecBlocks = [];

        $offset = 0;
        // Group 1
        for ($b = 0; $b < $blocksG1; $b++) {
            $blockData = array_slice($dataBytes, $offset, $dataG1);
            $offset += $dataG1;
            $dataBlocks[] = $blockData;
            $ecBlocks[] = self::calculateReedSolomon($blockData, $ecPerBlock);
        }

        // Group 2
        for ($b = 0; $b < $blocksG2; $b++) {
            $blockData = array_slice($dataBytes, $offset, $dataG2);
            $offset += $dataG2;
            $dataBlocks[] = $blockData;
            $ecBlocks[] = self::calculateReedSolomon($blockData, $ecPerBlock);
        }

        // Interleave data
        $final = [];
        $maxDataLen = max($dataG1, $dataG2);
        for ($i = 0; $i < $maxDataLen; $i++) {
            for ($b = 0; $b < $totalBlocks; $b++) {
                if (isset($dataBlocks[$b][$i])) {
                    $final[] = $dataBlocks[$b][$i];
                }
            }
        }

        // Interleave EC
        for ($i = 0; $i < $ecPerBlock; $i++) {
            for ($b = 0; $b < $totalBlocks; $b++) {
                $final[] = $ecBlocks[$b][$i];
            }
        }

        return $final;
    }

    private static function placeFinderPatterns(array &$matrix, array &$reserved, int $size): void
    {
        $corners = [[0, 0], [$size - 7, 0], [0, $size - 7]];

        foreach ($corners as [$top, $left]) {
            for ($r = 0; $r < 7; $r++) {
                for ($c = 0; $c < 7; $c++) {
                    $val = ($r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4));
                    $matrix[$top + $r][$left + $c] = $val;
                    $reserved[$top + $r][$left + $c] = true;
                }
            }

            // Separators
            for ($r = -1; $r <= 7; $r++) {
                for ($c = -1; $c <= 7; $c++) {
                    $row = $top + $r;
                    $col = $left + $c;
                    if ($row >= 0 && $row < $size && $col >= 0 && $col < $size) {
                        if (! isset($matrix[$row][$col])) {
                            $matrix[$row][$col] = false;
                            $reserved[$row][$col] = true;
                        }
                    }
                }
            }
        }
    }

    private static function placeTimingPatterns(array &$matrix, array &$reserved, int $size): void
    {
        for ($i = 8; $i < $size - 8; $i++) {
            if (! $reserved[6][$i]) {
                $matrix[6][$i] = ($i % 2 === 0);
                $reserved[6][$i] = true;
            }
            if (! $reserved[$i][6]) {
                $matrix[$i][6] = ($i % 2 === 0);
                $reserved[$i][6] = true;
            }
        }
    }

    private static function placeAlignmentPatterns(array &$matrix, array &$reserved, int $version): void
    {
        if ($version < 2) {
            return;
        }

        $pos = self::$alignmentPatternPositions[$version] ?? [];
        foreach ($pos as $r) {
            foreach ($pos as $c) {
                if ($reserved[$r][$c]) {
                    continue; // Skip finder corners
                }

                for ($dr = -2; $dr <= 2; $dr++) {
                    for ($dc = -2; $dc <= 2; $dc++) {
                        $val = (abs($dr) === 2 || abs($dc) === 2 || ($dr === 0 && $dc === 0));
                        $matrix[$r + $dr][$c + $dc] = $val;
                        $reserved[$r + $dr][$c + $dc] = true;
                    }
                }
            }
        }
    }

    private static function reserveFormatAreas(array &$matrix, array &$reserved, int $size): void
    {
        for ($i = 0; $i <= 8; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }

        for ($i = 0; $i <= 7; $i++) {
            $reserved[8][$size - 1 - $i] = true;
            $reserved[$size - 1 - $i][8] = true;
        }

        // Dark module
        $matrix[$size - 8][8] = true;
        $reserved[$size - 8][8] = true;
    }

    private static function placeDataAndMask(array &$matrix, array $reserved, array $data, int $mask, int $size): void
    {
        $bitIndex = 0;
        $totalBits = count($data) * 8;
        $upward = true;

        for ($right = $size - 1; $right > 0; $right -= 2) {
            if ($right === 6) {
                $right--; // Skip vertical timing column
            }

            for ($vert = 0; $vert < $size; $vert++) {
                $r = $upward ? ($size - 1 - $vert) : $vert;

                for ($colOffset = 0; $colOffset < 2; $colOffset++) {
                    $c = $right - $colOffset;

                    if ($reserved[$r][$c]) {
                        continue;
                    }

                    $bit = false;
                    if ($bitIndex < $totalBits) {
                        $byte = $data[(int) ($bitIndex / 8)];
                        $bitShift = 7 - ($bitIndex % 8);
                        $bit = (bool) (($byte >> $bitShift) & 1);
                        $bitIndex++;
                    }

                    // Apply mask
                    $invert = match ($mask) {
                        0 => ($r + $c) % 2 === 0,
                        1 => $r % 2 === 0,
                        2 => $c % 3 === 0,
                        3 => ($r + $c) % 3 === 0,
                        4 => ((int) ($r / 2) + (int) ($c / 3)) % 2 === 0,
                        5 => (($r * $c) % 2) + (($r * $c) % 3) === 0,
                        6 => ((($r * $c) % 2) + (($r * $c) % 3)) % 2 === 0,
                        7 => ((($r + $c) % 2) + (($r * $c) % 3)) % 2 === 0,
                        default => false,
                    };

                    $matrix[$r][$c] = $invert ? ! $bit : $bit;
                }
            }

            $upward = ! $upward;
        }
    }

    private static function placeFormatInfo(array &$matrix, int $mask, int $size): void
    {
        $bits = self::$formatInfo[$mask] ?? 0;

        $formatBits = [];
        for ($i = 0; $i < 15; $i++) {
            $formatBits[$i] = (bool) (($bits >> $i) & 1);
        }

        // Left top
        $matrix[8][0] = $formatBits[0];
        $matrix[8][1] = $formatBits[1];
        $matrix[8][2] = $formatBits[2];
        $matrix[8][3] = $formatBits[3];
        $matrix[8][4] = $formatBits[4];
        $matrix[8][5] = $formatBits[5];
        $matrix[8][7] = $formatBits[6];
        $matrix[8][8] = $formatBits[7];
        $matrix[7][8] = $formatBits[8];
        $matrix[5][8] = $formatBits[9];
        $matrix[4][8] = $formatBits[10];
        $matrix[3][8] = $formatBits[11];
        $matrix[2][8] = $formatBits[12];
        $matrix[1][8] = $formatBits[13];
        $matrix[0][8] = $formatBits[14];

        // Bottom and Right
        $matrix[$size - 1][8] = $formatBits[0];
        $matrix[$size - 2][8] = $formatBits[1];
        $matrix[$size - 3][8] = $formatBits[2];
        $matrix[$size - 4][8] = $formatBits[3];
        $matrix[$size - 5][8] = $formatBits[4];
        $matrix[$size - 6][8] = $formatBits[5];
        $matrix[$size - 7][8] = $formatBits[6];
        $matrix[8][$size - 8] = $formatBits[7];
        $matrix[8][$size - 7] = $formatBits[8];
        $matrix[8][$size - 6] = $formatBits[9];
        $matrix[8][$size - 5] = $formatBits[10];
        $matrix[8][$size - 4] = $formatBits[11];
        $matrix[8][$size - 3] = $formatBits[12];
        $matrix[8][$size - 2] = $formatBits[13];
        $matrix[8][$size - 1] = $formatBits[14];
    }

    private static function calculatePenalty(array $matrix, int $size): int
    {
        $penalty = 0;

        // Condition 1: 5 or more same consecutive modules in row/col
        for ($r = 0; $r < $size; $r++) {
            $sameCount = 1;
            for ($c = 1; $c < $size; $c++) {
                if ($matrix[$r][$c] === $matrix[$r][$c - 1]) {
                    $sameCount++;
                    if ($sameCount === 5) {
                        $penalty += 3;
                    } elseif ($sameCount > 5) {
                        $penalty++;
                    }
                } else {
                    $sameCount = 1;
                }
            }
        }

        for ($c = 0; $c < $size; $c++) {
            $sameCount = 1;
            for ($r = 1; $r < $size; $r++) {
                if ($matrix[$r][$c] === $matrix[$r - 1][$c]) {
                    $sameCount++;
                    if ($sameCount === 5) {
                        $penalty += 3;
                    } elseif ($sameCount > 5) {
                        $penalty++;
                    }
                } else {
                    $sameCount = 1;
                }
            }
        }

        // Condition 2: 2x2 blocks of same color
        for ($r = 0; $r < $size - 1; $r++) {
            for ($c = 0; $c < $size - 1; $c++) {
                $val = $matrix[$r][$c];
                if ($matrix[$r + 1][$c] === $val && $matrix[$r][$c + 1] === $val && $matrix[$r + 1][$c + 1] === $val) {
                    $penalty += 3;
                }
            }
        }

        return $penalty;
    }

    // --- Galois Field 2^8 arithmetic for Reed-Solomon ---

    private static function initGf(): void
    {
        if (self::$gfExp !== null) {
            return;
        }

        self::$gfExp = array_fill(0, 512, 0);
        self::$gfLog = array_fill(0, 256, 0);

        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$gfExp[$i] = $x;
            self::$gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D; // Primitive polynomial x^8 + x^4 + x^3 + x^2 + 1
            }
        }

        for ($i = 255; $i < 512; $i++) {
            self::$gfExp[$i] = self::$gfExp[$i - 255];
        }
    }

    private static function gfMultiply(int $x, int $y): int
    {
        if ($x === 0 || $y === 0) {
            return 0;
        }

        return self::$gfExp[self::$gfLog[$x] + self::$gfLog[$y]];
    }

    private static function calculateReedSolomon(array $data, int $ecLength): array
    {
        // Compute generator polynomial of degree ecLength
        $gen = [1];
        for ($i = 0; $i < $ecLength; $i++) {
            $term = [1, self::$gfExp[$i]];
            // Multiply polynomials $gen * $term
            $newGen = array_fill(0, count($gen) + count($term) - 1, 0);
            for ($j = 0; $j < count($gen); $j++) {
                for ($k = 0; $k < count($term); $k++) {
                    $newGen[$j + $k] ^= self::gfMultiply($gen[$j], $term[$k]);
                }
            }
            $gen = $newGen;
        }

        // Multiply data by x^ecLength
        $res = array_merge($data, array_fill(0, $ecLength, 0));

        // Synthetic division
        for ($i = 0; $i < count($data); $i++) {
            $coef = $res[$i];
            if ($coef !== 0) {
                for ($j = 0; $j < count($gen); $j++) {
                    $res[$i + $j] ^= self::gfMultiply($gen[$j], $coef);
                }
            }
        }

        return array_slice($res, count($data));
    }
}
