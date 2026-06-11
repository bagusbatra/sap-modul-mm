<?php

namespace Tests;

use BspEngine\Session;
use PHPUnit\Framework\TestCase;

class SessionTest extends TestCase
{
    private Session $session;

    protected function setUp(): void
    {
        $_SESSION = [];
        $this->session = new Session();
    }

    public function testInitialStateIsNotLoggedIn(): void
    {
        $this->assertFalse($this->session->isLoggedIn());
    }

    public function testLoginSetsUname(): void
    {
        $this->session->login('mm_user');
        $this->assertTrue($this->session->isLoggedIn());
        $this->assertSame('MM_USER', $this->session->uname());
    }

    public function testLogoutClearsSession(): void
    {
        $this->session->login('mm_user');
        $this->assertTrue($this->session->isLoggedIn());

        $this->session->logout();
        $this->assertFalse($this->session->isLoggedIn());
    }

    public function testSystemFieldsHaveDefaults(): void
    {
        $this->assertSame('100', $this->session->mandt());
        $this->assertSame('B01', $this->session->sysid());
        $this->assertSame('EN', $this->session->langu());
    }

    public function testDataBag(): void
    {
        $this->session->set('matnr', 'R-1000');
        $this->assertTrue($this->session->has('matnr'));
        $this->assertSame('R-1000', $this->session->get('matnr'));

        $this->session->remove('matnr');
        $this->assertFalse($this->session->has('matnr'));
    }

    public function testDataBagAllAndClear(): void
    {
        $this->session->set('key1', 'val1');
        $this->session->set('key2', 'val2');

        $all = $this->session->all();
        $this->assertCount(2, $all);

        $this->session->clearData();
        $this->assertCount(0, $this->session->all());
    }

    public function testGetWithDefault(): void
    {
        $this->assertNull($this->session->get('nonexistent'));
        $this->assertSame('default', $this->session->get('nonexistent', 'default'));
    }

    public function testLoginSetsTimestamps(): void
    {
        $this->session->login('test_user');

        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}:\d{2}$/', $this->session->loginTime());
        $this->assertMatchesRegularExpression('/^\d{2}\.\d{2}\.\d{4}$/', $this->session->loginDate());
    }
}
