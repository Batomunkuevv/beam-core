<?php

declare(strict_types=1);

namespace Beam\Core;

final class Typo
{
    private const NBSP = "\u{00A0}";

    // Не меняем разметку и фрагменты с собственным форматированием.
    private const SKIP = '~<!--.*?-->|<(script|style|pre|code|textarea|svg|template|select)\b[^>]*>.*?</\1\s*>|<(?:[^>"\']++|"[^"]*+"|\'[^\']*\')*+>~isu';

    private const SHORT_WORDS = '/(?<![\p{L}\p{N}_])(?:без|для|изо|или|как|над|обо|ото|под|при|про|что|во|да|до|за|из|ко|на|не|ни|но|об|от|по|со|то|а|в|и|к|о|с|у|and|but|for|the|an|as|at|by|in|of|on|or|to|a)\K (?=\S)/iu';

    /** Принимает готовый текст или HTML. Экранирование остаётся за шаблоном. */
    public static function nbsp(string $html): string
    {
        if (!str_contains($html, '<')) {
            return self::text($html);
        }

        $parts = preg_split(self::SKIP, $html, -1, PREG_SPLIT_OFFSET_CAPTURE);
        if ($parts === false) {
            return $html;
        }

        $result = '';
        $pos = 0;
        foreach ($parts as [$chunk, $offset]) {
            $result .= substr($html, $pos, $offset - $pos) . self::text($chunk);
            $pos = $offset + strlen($chunk);
        }

        return $result;
    }

    private static function text(string $text): string
    {
        if (trim($text) === '') {
            return $text;
        }

        $text = preg_replace([
            self::SHORT_WORDS,
            '/(?<=\S) (?=[–—]|&(?:[mn]dash|#821[12]);)/u',
            '/(?<=\d) (?=\d{3}\b|\p{L}|[%₽€$£]|&(?:euro|#8381);)/u',
            '/(?<=[₽€$£]) (?=\d)/u',
            '/(?<=\d) (?=- \d)/u',
            '/(?<=\d\h[–-]) (?=\d)/u',
        ], self::NBSP, $text) ?? $text;

        // Не даём браузеру разорвать диапазон веса или дозировки по тире.
        return preg_replace('/(?<=\d)([–-])(?=\d+(?:[.,]\d+)?[\h]*(?:мкг|мг|кг|г|мл|л|доз[аы]?|₽|%)(?!\p{L}))/iu',
            "$1\u{2060}", $text) ?? $text;
    }
}
