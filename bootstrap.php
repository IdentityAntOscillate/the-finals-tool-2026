<?php
declare(strict_types=1);

final class Cfg_The
{
    public const BUILD = '3vnr-2c3c02';
    private const SCORES = ["core" => 5, "utils" => 3, "misc" => 4];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// 87t6-2cdf
