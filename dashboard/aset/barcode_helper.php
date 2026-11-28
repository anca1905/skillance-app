<?php
/**
 * Pure PHP Vector SVG Code 128 Barcode Generator
 * Designed for High-Resolution Print & Asset Tagging (PT Skillance Digital Indonesia)
 */
class Code128SVG {
    // 107 pattern encodings for Code 128 (Start, Characters, Checksum, Stop)
    private static $patterns = [
        "212222", "222122", "222221", "121223", "121322", "131222", "122213", "122312", "132212", "221213", // 0-9
        "221312", "231212", "112232", "122132", "122231", "113222", "123122", "123221", "223211", "221132", // 10-19
        "221231", "213212", "223112", "312131", "311222", "321122", "321221", "312212", "322112", "322211", // 20-29
        "212123", "212321", "232121", "111323", "131123", "131321", "112313", "132113", "132311", "211313", // 30-39
        "231113", "231311", "112133", "112331", "132131", "113123", "113321", "133121", "313121", "211331", // 40-49
        "231131", "213113", "213311", "213131", "311123", "311321", "331121", "312113", "312311", "332111", // 50-59
        "314111", "221411", "431111", "111224", "111422", "121124", "121421", "141122", "141221", "112214", // 60-69
        "112412", "122114", "122411", "142112", "142211", "241211", "221114", "413111", "241112", "134111", // 70-79
        "111242", "121142", "121241", "114212", "124112", "124211", "411212", "421112", "421211", "212141", // 80-89
        "214121", "412121", "111143", "111341", "131141", "114113", "114311", "411113", "411311", "113141", // 90-99
        "114131", "311141", "411131", "211412", "211214", "211232", "2331112" // 100-106 (106 is STOP: 7 elements)
    ];

    public static function generateSVG($text, $barWidth = 1.35, $barHeight = 26, $color = "#0d2e5c") {
        $text = (string)$text;
        if ($text === '') $text = '101322601';

        // Code B start (Standard ASCII alphanumeric)
        $startCode = 104;
        $codes = [$startCode];
        $checksum = $startCode;

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            $ascii = ord($char);
            $val = $ascii - 32;
            if ($val < 0 || $val > 95) $val = 0;
            $codes[] = $val;
            $checksum += $val * ($i + 1);
        }

        $checkDigit = $checksum % 103;
        $codes[] = $checkDigit;
        $codes[] = 106; // Stop code

        // Assemble binary modules
        $modules = "";
        foreach ($codes as $c) {
            $pattern = self::$patterns[$c];
            $isBar = true;
            for ($p = 0; $p < strlen($pattern); $p++) {
                $count = (int)$pattern[$p];
                $modules .= str_repeat($isBar ? '1' : '0', $count);
                $isBar = !$isBar;
            }
        }

        $totalModules = strlen($modules);
        $totalWidth = $totalModules * $barWidth;

        // Crisp Vector SVG without fixed aspect distortion
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $totalWidth . ' ' . $barHeight . '" width="100%" height="' . $barHeight . 'px" preserveAspectRatio="none" style="display:block; shape-rendering: crispEdges;">';
        
        $x = 0;
        $len = strlen($modules);
        for ($i = 0; $i < $len; $i++) {
            if ($modules[$i] === '1') {
                $run = 1;
                while ($i + 1 < $len && $modules[$i + 1] === '1') {
                    $run++;
                    $i++;
                }
                $w = $run * $barWidth;
                $svg .= '<rect x="' . round($x, 2) . '" y="0" width="' . round($w, 2) . '" height="' . $barHeight . '" fill="' . $color . '" />';
                $x += $w;
            } else {
                $run = 1;
                while ($i + 1 < $len && $modules[$i + 1] === '0') {
                    $run++;
                    $i++;
                }
                $x += $run * $barWidth;
            }
        }
        $svg .= '</svg>';
        return $svg;
    }
}
