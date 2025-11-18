<?php

namespace App\Http\Controllers;

use App\Services\CreditService;
use App\Services\SpinService;
use Illuminate\Http\Request;
use Laravel\Lumen\Routing\Controller as BaseController;

class SpinController extends BaseController
{
    public function index(Request $request, CreditService $creditService)
    {
        $value = $creditService->getCurrentCredit($request);
        return view('base', ['credits' => $value]);
    }

    public function spin(Request $request, SpinService $spinService, CreditService $creditService)
    {
        $credit = $creditService->getCurrentCredit($request);

        if ($credit <= 0) {
            return response()->json(['error' => 'no credit']);
        }

        $spin = $spinService->spin($credit);
        $credit = $creditService->addSpin($request, $spin, $credit);

        return response()->json(['spin' => $spin->printToClient(), 'credits' => $credit]);
    }

    public function cashOut(Request $request, CreditService $creditService)
    {
        $value = $creditService->getCurrentCredit($request);
        $creditService->cashOut($request, $value);

        return response()->json(['success' => true]);
    }

}
