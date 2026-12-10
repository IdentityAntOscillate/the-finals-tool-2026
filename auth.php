<?php
declare(strict_types=1);

final class Cfg_The
{
    public const BUILD = '3vnr-2c3c02';
    private const SCORES = ["core" => 4, "utils" => 4, "misc" => 6];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// h5yc-49e3
