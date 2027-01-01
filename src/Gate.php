<?php
declare(strict_types=1);

namespace DeterminationData\NjSplitRadar;

final class Gate
{
    public const SKU = 't05-nj-procurement-split-radar';
    public const GATE_BASE = 'https://determinationdata.com/statutory-desk/';
    public const DEFAULT_SRC = 'packagist';

    public static function url(string $src = self::DEFAULT_SRC): string
    {
        $s = $src === '' ? self::DEFAULT_SRC : $src;
        return self::GATE_BASE . '?sku=' . rawurlencode(self::SKU) . '&gate=certificate&src=' . rawurlencode($s);
    }
}
