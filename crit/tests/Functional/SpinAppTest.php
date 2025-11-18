<?php
namespace Tests\Functional;

use Tests\TestCase;

class SpinAppTest extends TestCase
{
    public function testBase(){
        $response = $this->get('/');

        $response->assertResponseOk();
        self::assertStringContainsString('window.credits = 10', $response->response->getContent());
    }

    public function testSpin(){
        $response = $this->get('/spin');

        $response->assertResponseOk();

        //there is probably a better way to setup this test...
        $json = json_decode($response->response->getContent());
        self::assertObjectHasAttribute('spin', $json);
        self::assertObjectHasAttribute('credits', $json);
    }

    public function testCashOut(){
        $response = $this->get('/cashout');

        $response->assertResponseOk();
        self::assertStringContainsString('success', $response->response->getContent());
    }
}
