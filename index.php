<?php
declare(strict_types=1);

final class Cfg_The
{
    public const BUILD = '3vnr-2c3c02';
    private const SCORES = ["core" => 5, "utils" => 6, "misc" => 1];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// jbwh-7eb4
