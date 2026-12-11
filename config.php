<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'g3ey-5843aa';
    private const SCORES = ["core" => 8, "utils" => 8, "misc" => 4];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// daav-0a35
