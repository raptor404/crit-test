<?php

namespace Tests\Unit;

use App\Models\Spin;
use Tests\TestCase;

class SpinModelTest extends TestCase
{
    public function testIsWinningSets(){
        $model = app()->make(Spin::class,[[0,0,0]]);

        for($i=0; $i<4; $i++){
            $model->values = [$i,$i,$i];
            self::assertTrue($model->IsWinning());
        }

    }

    public function testPrintToClient(){
        $model = app()->make(Spin::class,[[0,0,0]]);

        for($i=0; $i<4; $i++){
            $model->values = [$i,$i,$i];
            self::assertEquals([$model::Symbols[$i], $model::Symbols[$i],$model::Symbols[$i]], $model->printToClient());
        }
    }
}
