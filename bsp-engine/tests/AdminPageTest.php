<?php

namespace Tests;

use BspEngine\Pages\AdminPage;
use BspEngine\Session;
use BspEngine\MessageManager;
use PHPUnit\Framework\TestCase;

class AdminPageTest extends TestCase
{
    private AdminPage $page;

    protected function setUp(): void
    {
        $_SESSION = [];
        $session = new Session();
        $messages = new MessageManager();
        $this->page = new AdminPage($session, $messages, ['entity' => 't_codes'], 'GET', 'admin');
    }

    public function testOnLayoutReturnsEntity(): void
    {
        $refl = new \ReflectionMethod($this->page, 'onInitialization');
        $refl->setAccessible(true);
        $refl->invoke($this->page);

        $layout = $this->page->onLayout();
        $this->assertArrayHasKey('entity', $layout);
        $this->assertSame('t_codes', $layout['entity']);
        $this->assertArrayHasKey('items', $layout);
        $this->assertArrayHasKey('messages', $layout);
        $this->assertArrayHasKey('editItem', $layout);
        $this->assertArrayHasKey('deleteItem', $layout);
    }

    public function testNewActionReturnsEmptyRow(): void
    {
        $session = new Session();
        $messages = new MessageManager();
        $page = new AdminPage($session, $messages, ['entity' => 't_codes', 'action' => 'new'], 'GET', 'admin');

        $refl = new \ReflectionMethod($page, 'onInitialization');
        $refl->setAccessible(true);
        $refl->invoke($page);

        $layout = $page->onLayout();
        $this->assertNotNull($layout['editItem']);
        $this->assertSame('', $layout['editItem']['code']);
        $this->assertSame('MM', $layout['editItem']['module']);
    }

    public function testSapTableEntity(): void
    {
        $session = new Session();
        $messages = new MessageManager();
        $page = new AdminPage($session, $messages, ['entity' => 'sap_tables'], 'GET', 'admin');

        $refl = new \ReflectionMethod($page, 'onInitialization');
        $refl->setAccessible(true);
        $refl->invoke($page);

        $layout = $page->onLayout();
        $this->assertSame('sap_tables', $layout['entity']);
    }
}
