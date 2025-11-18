<?php

namespace App\Services;

use App\Models\Spin;
use Illuminate\Http\Request;

class CreditService
{
    protected const weights = [
        0 => 10, // cherry (10 credits reward)
        1 => 20, // lemon (20 credits reward)
        2 => 30, // orange (30 credits reward)
        3 => 40, // watermelon (40 credits reward)
    ];

    /**
     * returns the sum of the spin's weight in credit with the current credit value
     * @param Spin $spin
     * @param int $currentAmount
     * @return int
     */
    public function addSpin(Request $request, Spin $spin, int $currentAmount): int
    {
        //TODO in future check if we are supposed to deduct before we add the value of the spin?
        $newTotal = $spin->IsWinning() ? (self::weights[$spin->values[0]] + $currentAmount) : $currentAmount -1;
        $request->session()->put('credits', $newTotal);

        return  $newTotal;
    }

    /**
     * if credits isn't set in session, set to 10 in session and return the value
     * @param Request $request
     * @return int
     */
    public function getCurrentCredit(Request $request): int
    {
        $value = $request->session()->get('credits', null);

        if ($value === null) {
            $request->session()->put('credits', 10);
            $value = 10;
        }

        return $value;
    }

    /**
     * sends the credits in the session to the user's account and flushes the session
     * @param Request $request
     * @param int $value
     */
    public function cashOut(Request $request, int $value){
        //send credits to the user's account here, doesn't specify in the document

        $request->session()->flush();
        $request->session()->regenerate();
    }
}
