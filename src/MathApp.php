<?php
namespace Hp250g7\LabComposer;

class MathApp
{
    public function sum(int $a, int $b): int
    {
        return $a + $b;
    }

    public function factorial(int $n): int
    {
        if ($n <= 1) return 1;
        $result = 1;
        for ($i = 2; $i <= $n; $i++) {
            $result *= $i;
        }
        return $result;
    }
}