<?php

namespace Tests;

use BspEngine\Router;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    private array $registry;
    private Router $router;

    protected function setUp(): void
    {
        $this->registry = [
            'home' => ['class' => 'App\\Page\\Home', 'file' => '/pages/home.php', 'auth' => true],
            'login' => ['class' => 'App\\Page\\Login', 'file' => '/pages/login.php', 'auth' => false],
            'not-found' => ['class' => 'App\\Page\\NotFound', 'file' => '/pages/not-found.php', 'auth' => false],
        ];
        $this->router = new Router($this->registry);
    }

    public function testResolveExistingPage(): void
    {
        [$id, $entry] = $this->router->resolve('home');
        $this->assertSame('home', $id);
        $this->assertSame($this->registry['home'], $entry);
    }

    public function testResolveIsCaseInsensitive(): void
    {
        [$id, $entry] = $this->router->resolve('HOME');
        $this->assertSame('home', $id);
    }

    public function testResolveReturnsNotFoundForUnknown(): void
    {
        [$id, $entry] = $this->router->resolve('nonexistent');
        $this->assertSame('not-found', $id);
        $this->assertSame($this->registry['not-found'], $entry);
    }

    public function testResolveEmptyStringReturnsHome(): void
    {
        [$id, $entry] = $this->router->resolve('');
        $this->assertSame('home', $id);
    }
}
