<?php

namespace Tests;

use BspEngine\Navigation;
use PHPUnit\Framework\TestCase;

class NavigationTest extends TestCase
{
    private array $tree;
    private Navigation $nav;

    protected function setUp(): void
    {
        $this->tree = [
            ['id' => 'home', 'title' => 'Home', 'icon' => '🏠', 'page' => 'home'],
            [
                'id' => 'folder1',
                'title' => 'Folder 1',
                'icon' => '📁',
                'children' => [
                    ['id' => 'page1', 'title' => 'Page 1', 'icon' => '📄', 'page' => 'page1'],
                    ['id' => 'page2', 'title' => 'Page 2', 'icon' => '📄', 'page' => 'page2'],
                ],
            ],
            [
                'id' => 'folder2',
                'title' => 'Folder 2',
                'icon' => '📁',
                'children' => [
                    [
                        'id' => 'subfolder',
                        'title' => 'Sub',
                        'icon' => '📂',
                        'children' => [
                            ['id' => 'deep_page', 'title' => 'Deep', 'icon' => '📄', 'page' => 'deep'],
                        ],
                    ],
                ],
            ],
        ];
        $this->nav = new Navigation($this->tree);
    }

    public function testGetTreeReturnsOriginal(): void
    {
        $this->assertCount(3, $this->nav->getTree());
        $this->assertSame($this->tree, $this->nav->getTree());
    }

    public function testFindPathRootLevel(): void
    {
        $path = $this->nav->findPath('home');
        $this->assertNotNull($path);
        $this->assertCount(1, $path);
        $this->assertSame('home', $path[0]['id']);
    }

    public function testFindPathOneLevelDeep(): void
    {
        $path = $this->nav->findPath('page1');
        $this->assertNotNull($path);
        $this->assertCount(2, $path);
        $this->assertSame('folder1', $path[0]['id']);
        $this->assertSame('page1', $path[1]['id']);
    }

    public function testFindPathTwoLevelsDeep(): void
    {
        $path = $this->nav->findPath('deep');
        $this->assertNotNull($path);
        $this->assertCount(3, $path);
        $this->assertSame('folder2', $path[0]['id']);
        $this->assertSame('subfolder', $path[1]['id']);
        $this->assertSame('deep_page', $path[2]['id']);
    }

    public function testFindPathReturnsNullForUnknown(): void
    {
        $this->assertNull($this->nav->findPath('nonexistent'));
    }

    public function testFindNodeReturnsLeaf(): void
    {
        $node = $this->nav->findNode('page2');
        $this->assertNotNull($node);
        $this->assertSame('page2', $node['id']);
        $this->assertSame('page2', $node['page']);
    }

    public function testFindNodeReturnsNullForUnknown(): void
    {
        $this->assertNull($this->nav->findNode('unknown'));
    }
}
