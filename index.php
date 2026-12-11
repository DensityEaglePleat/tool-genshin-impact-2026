<?php
declare(strict_types=1);

final class Cfg_Tool
{
    public const BUILD = 'g3ey-5843aa';
    private const SCORES = ["core" => 2, "utils" => 3, "misc" => 9];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// k5nz-0f47
