<?php

namespace Tests;

use BspEngine\MessageManager;
use PHPUnit\Framework\TestCase;

class MessageManagerTest extends TestCase
{
    private MessageManager $mm;

    protected function setUp(): void
    {
        $_SESSION = [];
        $this->mm = new MessageManager();
    }

    public function testInitiallyNoMessages(): void
    {
        $this->assertFalse($this->mm->hasMessages());
        $this->assertSame([], $this->mm->pullAll());
    }

    public function testAddSuccess(): void
    {
        $this->mm->addSuccess('Data berhasil disimpan');
        $this->assertTrue($this->mm->hasMessages());
        $this->assertFalse($this->mm->hasError());

        $msgs = $this->mm->pullAll();
        $this->assertCount(1, $msgs);
        $this->assertSame('S', $msgs[0]['type']);
        $this->assertSame('Data berhasil disimpan', $msgs[0]['text']);
    }

    public function testAddError(): void
    {
        $this->mm->addError('Data tidak ditemukan');
        $this->assertTrue($this->mm->hasError());

        $msgs = $this->mm->pullAll();
        $this->assertCount(1, $msgs);
        $this->assertSame('E', $msgs[0]['type']);
    }

    public function testAddWarning(): void
    {
        $this->mm->addWarning('Periksa kembali input');
        $msgs = $this->mm->pullAll();
        $this->assertSame('W', $msgs[0]['type']);
    }

    public function testAddInfo(): void
    {
        $this->mm->addInfo('Silakan tunggu');
        $msgs = $this->mm->pullAll();
        $this->assertSame('I', $msgs[0]['type']);
    }

    public function testWithIdAndNumber(): void
    {
        $this->mm->addSuccess('Berhasil', 'M001', '001');
        $msgs = $this->mm->pullAll();
        $this->assertSame('M001', $msgs[0]['id']);
        $this->assertSame('001', $msgs[0]['number']);
    }

    public function testPullAllIsOneShot(): void
    {
        $this->mm->addError('Error 1');
        $this->mm->addError('Error 2');

        $this->assertCount(2, $this->mm->pullAll());
        $this->assertFalse($this->mm->hasMessages());
        $this->assertCount(0, $this->mm->pullAll());
    }

    public function testHasErrorWhenOnlySuccess(): void
    {
        $this->mm->addSuccess('OK');
        $this->assertFalse($this->mm->hasError());
    }
}
