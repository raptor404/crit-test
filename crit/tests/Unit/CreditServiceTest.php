<?php
namespace Tests\Unit;

use App\Models\Spin;
use App\Services\CreditService;
use Illuminate\Http\Request;

use Illuminate\Session\Middleware\StartSession;
use Tests\TestCase;

class CreditServiceTest extends TestCase
{

    public function testWinningSpinWeightCalc()
    {

        $spinModel = new Spin([0, 0, 0]);
        $creditService = app()->make(CreditService::class);

        $request = Request::create('/spin');
        $middleware = app()->make(StartSession::class);

        //TODO if this was a real assignment, I would want to figure out what the correct  method for getting a response is from symfony
        $response = \Symfony\Component\HttpFoundation\Response::create('/');
        //TODO in future check if we are supposed to deduct before we add the value of the spin?
        $middleware->handle($request, function ($req) use ($spinModel, $creditService, $response){
            $total = $creditService->addSpin($req, $spinModel, 10 );
            self::assertEquals(20, $total);
            self::assertEquals(20, $req->session()->get('credits'));

            $spinModel = new Spin([1, 1, 1]);
            $total = $creditService->addSpin($req, $spinModel, 10 );
            self::assertEquals(30, $total);
            self::assertEquals(30, $req->session()->get('credits'));

            $spinModel = new Spin([2, 2, 2]);
            $total = $creditService->addSpin($req, $spinModel, 10 );
            self::assertEquals(40, $total);
             self::assertEquals(40, $req->session()->get('credits'));


            $spinModel = new Spin([3, 3, 3]);
            $total = $creditService->addSpin($req, $spinModel, 10 );
            self::assertEquals(50, $total);
            self::assertEquals(50, $req->session()->get('credits'));

            return $response;
        });
    }

    public function testSpinCosts1()
    {

        $spinModel = new Spin([0, 1, 2]);
        $creditService = app()->make(CreditService::class);

        $request = Request::create('/spin');
        $middleware = app()->make(StartSession::class);

        //TODO if this was a real assignment, I would want to figure out what the correct  method for getting a response is from symfony
        $response = \Symfony\Component\HttpFoundation\Response::create('/');

        $middleware->handle($request, function ($req) use ($spinModel, $creditService, $response){
            $total = $creditService->addSpin($req, $spinModel, 10 );
            self::assertEquals(9, $total);
            self::assertEquals(9, $req->session()->get('credits'));

            return $response;
        });
    }

    public function testStartingCredit()
    {
        $creditService = app()->make(CreditService::class);

        $request = Request::create('/spin');
        $middleware = app()->make(StartSession::class);

        //TODO if this was a real assignment, I would want to figure out what the correct  method for getting a response is from symfony
        $response = \Symfony\Component\HttpFoundation\Response::create('/');

        $middleware->handle($request, function ($req) use ($creditService, $response){
            $total = $creditService->getCurrentCredit($req);
            self::assertEquals(10, $total);

            $total = $creditService->getCurrentCredit($req);
            self::assertEquals(10, $total);
            return $response;
        });
    }


}
