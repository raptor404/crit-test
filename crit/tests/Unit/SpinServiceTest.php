<?php

namespace Tests\Unit;

use App\Models\Spin;
use App\Services\SpinService;
use Tests\TestCase;
use function PHPUnit\Framework\assertEquals;

class SpinServiceTest extends TestCase
{
    public function testSpinWithCreditsBetween40And60()
    {
        $spinModel = new Spin([0, 0, 0]);

        $mock = $this->getMockBuilder(SpinService::class)
            ->onlyMethods(['weightedSpin'])
            ->setConstructorArgs([$spinModel])
            ->enableProxyingToOriginalMethods()
            ->getMock();

        $mock->expects(self::once())
            ->method('weightedSpin')
            ->with(30);
        $mock->currentSpin = $spinModel;

        $mock->spin(45);
    }

    public function testSpinAbove60()
    {
        $spinModel = new Spin([0, 0, 0]);

        $mock = $this->getMockBuilder(SpinService::class)
            ->onlyMethods(['weightedSpin'])
            ->setConstructorArgs([$spinModel])
            ->enableProxyingToOriginalMethods()
            ->getMock();

        $mock->expects(self::once())
            ->method('weightedSpin')
            ->with(60);

        $mock->currentSpin = $spinModel;

        $mock->spin(61);
    }

    public function testSpinsFairBelow40()
    {
        $spinModel = new Spin([0, 0, 0]);

        $mock = $this->getMockBuilder(SpinService::class)
            ->onlyMethods(['fairSpin'])
            ->setConstructorArgs([$spinModel])
            ->enableProxyingToOriginalMethods()
            ->getMock();

        $mock->expects(self::once())
            ->method('fairSpin');
        $mock->currentSpin = $spinModel;

        $mock->spin(20);
    }

    public function testShouldTestForReRoll()
    {
        $spinModelMock = $this->getMockBuilder(Spin::class)
            ->onlyMethods(['IsWinning'])
            ->setConstructorArgs([[0, 0, 0]])
            ->enableProxyingToOriginalMethods()
            ->getMock();

        $spinModelMock->expects(self::atLeastOnce())
            ->method('IsWinning')
            ->willReturn(true);

        $mock = $this->getMockBuilder(SpinService::class)
            ->onlyMethods(['fairSpin', 'shouldReRollSpin'])
            ->setConstructorArgs([$spinModelMock])
            ->enableProxyingToOriginalMethods()
            ->getMock();

        $mock->expects(self::atLeastOnce())
            ->method('fairSpin');

        $mock->currentSpin = $spinModelMock;
        $mock->expects(self::once())
            ->method('shouldReRollSpin');


        $mock->spin(61);
    }

    public function testSpinResultFormatAndValues()
    {
        $spinModel = new Spin([0, 0, 0]);
        $spinService = app()->make(SpinService::class, [$spinModel]);

        $result = $spinService->spin(20);

        self::assertTrue(is_array($result->values));

        self::assertTrue(in_array($result->values[0], [0,1,2,3]));
        self::assertTrue(in_array($result->values[1], [0,1,2,3]));
        self::assertTrue(in_array($result->values[2], [0,1,2,3]));

        self::assertEquals(count($result->values), 3);


    }

}
