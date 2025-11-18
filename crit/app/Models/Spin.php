<?php

namespace App\Models;

class Spin
{
    public const Symbols = [
        0 => 'C', // cherry (10 credits reward)
        1 => 'L', // lemon (20 credits reward)
        2 => 'O', // orange (30 credits reward)
        3 => 'W', // watermelon (40 credits reward)
    ];

    /**
     * array of size 3 containing ints from 0 to 3
     * @var $values array
     */
    public $values;

    public function __construct(?array $spin = [])
    {
        $this->values = $spin;
    }

    public function newInstance(array $spin): Spin
    {
        return new static((array)$spin);
    }

    public function IsWinning(): bool
    {
        return $this->values[0] === $this->values[1] && $this->values[0] === $this->values[2];
    }

    public function printToClient()
    {
        $out = [];
        foreach ($this->values as $key => $val) {
            $out[$key] = self::Symbols[$val];
        }
        return $out;
    }
}
