<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'g3ey-5843aa';
    private const SCORES = ["core" => 6, "utils" => 6, "misc" => 8];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// hxd5-b89b
