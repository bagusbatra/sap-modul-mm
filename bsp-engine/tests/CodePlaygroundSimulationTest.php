<?php

namespace Tests;

use BspEngine\Pages\CodePlaygroundPage;
use BspEngine\Session;
use BspEngine\MessageManager;
use PHPUnit\Framework\TestCase;

class CodePlaygroundSimulationTest extends TestCase
{
    private CodePlaygroundPage $page;

    protected function setUp(): void
    {
        $_SESSION = [];
        $session = new Session();
        $messages = new MessageManager();
        $this->page = new CodePlaygroundPage($session, $messages, ['action' => 'sample', 'sample' => 'release_strategy'], 'GET', 'code-playground');
    }

    private function runSample(string $sampleKey): array
    {
        $session = new Session();
        $messages = new MessageManager();
        $page = new CodePlaygroundPage($session, $messages, ['action' => 'sample', 'sample' => $sampleKey], 'GET', 'code-playground');
        $refl = new \ReflectionMethod($page, 'onInitialization');
        $refl->setAccessible(true);
        $refl->invoke($page);
        return $page->onLayout();
    }

    public function testReleaseStrategyNoArrayWarning(): void
    {
        $layout = $this->runSample('release_strategy');
        $this->assertArrayHasKey('output', $layout);
        $this->assertNotEmpty($layout['output']);
        $allText = array_column($layout['output'], 'text');
        $combined = implode("\n", $allText);
        $this->assertStringNotContainsString('Array', $combined);
    }

    public function testSelectEbanNoArrayWarning(): void
    {
        $layout = $this->runSample('select_eban');
        $this->assertArrayHasKey('output', $layout);
        $allText = array_column($layout['output'], 'text');
        $combined = implode("\n", $allText);
        $this->assertStringNotContainsString('Array', $combined);
    }

    public function testCallBapiPoNoArrayWarning(): void
    {
        $layout = $this->runSample('call_bapi_po');
        $this->assertArrayHasKey('output', $layout);
        $allText = array_column($layout['output'], 'text');
        $combined = implode("\n", $allText);
        $this->assertStringNotContainsString('Array', $combined);
    }

    public function testSelectEkpoNoArrayWarning(): void
    {
        $layout = $this->runSample('select_ekpo');
        $this->assertArrayHasKey('output', $layout);
        $allText = array_column($layout['output'], 'text');
        $combined = implode("\n", $allText);
        $this->assertStringNotContainsString('Array', $combined);
    }
}
