<?php

namespace App\Services;

use App\Models\Spin;
use Illuminate\Support\Facades\Log;

class SpinService
{
    public $currentSpin;
    public $spin;

    public function __construct(Spin $spin)
    {
        $this->spin = $spin;
    }

    /**
     * Takes a credit amount and performs a spin operation to return an array containing the wheel positions
     * @param int $currentCreditAmount
     * @return Spin
     */
    public function spin(int $currentCreditAmount): Spin
    {
        if ($currentCreditAmount > 40 && $currentCreditAmount < 60) {
            $this->weightedSpin(30);
        } else if ($currentCreditAmount > 60) {
            $this->weightedSpin(60);
        } else {
            $this->fairSpin();
        }

        return $this->currentSpin;
    }

    protected function fairSpin(): void
    {
        $this->currentSpin = $this->spin->newInstance(
            [
                random_int(0, 3),
                random_int(0, 3),
                random_int(0, 3)
            ]
        );
    }

    protected function weightedSpin(int $weight): void
    {
        $this->fairSpin();

        if ($this->currentSpin->IsWinning() && $this->shouldReRollSpin($weight)) {
            $this->fairSpin();
        }

    }

    protected function shouldReRollSpin($weight): bool
    {
        return random_int(1, 10) < $weight;
    }

}
