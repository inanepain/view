<?php

/**
 * TemplateResolverTest
 *
 * Inane Library
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.5
 *
 * @author   Philip Michael Raab <philip@cathedral.co.za>
 * @package  inanepain\view
 * @category view
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

namespace Inane\View\Tests;

use Inane\Stdlib\Exception\RuntimeException;
use Inane\View\TemplateResolver;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Covers template path lookup.
 */
final class TemplateResolverTest extends TestCase {
    /**
     * Working directory before the test.
     */
    private string $directory;

    /**
     * Static resolver properties before the test.
     *
     * @var array<string, mixed>
     */
    private array $state;

    /**
     * Works from the fixtures, which hold a views directory.
     *
     * @return void
     *
     * @throws \Throwable
     */
    protected function setUp(): void {
        $this->directory = getcwd();
        $this->state = new ReflectionClass(TemplateResolver::class)->getStaticProperties();
        chdir(__DIR__ . '/fixtures');
    }

    /**
     * Restores the directory and the resolver.
     *
     * @return void
     *
     * @throws \Throwable
     */
    protected function tearDown(): void {
        chdir($this->directory);
        $class = new ReflectionClass(TemplateResolver::class);
        foreach($this->state as $name => $value) $class->setStaticPropertyValue($name, $value);
    }

    /**
     * A plain name is a page and a prefix picks the directory.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testResolve(): void {
        self::assertSame('views/pages/one.phtml', TemplateResolver::resolve('one'));
        self::assertSame('views/layouts/main.phtml', TemplateResolver::resolve('layouts:main'));
        // The second lookup comes from the cache.
        self::assertSame('views/pages/one.phtml', TemplateResolver::resolve('one'));
    }

    /**
     * A prefix can be added.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testAddPath(): void {
        TemplateResolver::addPath('mail', 'layouts');

        self::assertSame('views/layouts/main.phtml', TemplateResolver::resolve('mail:main'));
    }

    /**
     * A missing template is reported.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testMissing(): void {
        $this->expectException(RuntimeException::class);
        TemplateResolver::resolve('missing');
    }
}
