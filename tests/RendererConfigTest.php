<?php

/**
 * RendererConfigTest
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

use ArrayObject;
use Inane\View\Exception\RuntimeException;
use Inane\View\Renderer\PhpRenderer;
use Inane\View\Renderer\StringRenderer;
use PHPUnit\Framework\TestCase;

/**
 * Covers renderer configuration and lookup failures.
 */
final class RendererConfigTest extends TestCase {
    /**
     * Directories can be added, and one level of subdirectories is searched.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testTemplateStack(): void {
        $renderer = new PhpRenderer(__DIR__ . '/fixtures/views');

        self::assertSame('page one', trim($renderer->render('one')));

        $renderer->addTemplateStack(__DIR__ . '/templates');

        self::assertSame([__DIR__ . '/fixtures/views', __DIR__ . '/templates'], $renderer->getTemplateStack());
        self::assertSame('[added]', $renderer->render('item', ['name' => 'added']));
        self::assertSame('page one', trim($renderer->render('one')));
    }

    /**
     * Page templates take precedence over legacy template matches across the stack.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testPageTemplatePriority(): void {
        $renderer = new PhpRenderer([__DIR__ . '/fixtures/views', __DIR__ . '/templates']);

        self::assertSame('preferred page', trim($renderer->render('priority')));
    }

    /**
     * Explicit template categories are resolved without being redirected to pages.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testExplicitTemplateCategories(): void {
        $renderer = new PhpRenderer(__DIR__ . '/fixtures/views');

        self::assertSame('layout', trim($renderer->render('layouts/main')));
        self::assertSame('page one', trim($renderer->render('pages/one')));
    }

    /**
     * The template extension can be changed.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testExtensions(): void {
        $renderer = new PhpRenderer(__DIR__ . '/fixtures');

        self::assertSame(['.phtml'], $renderer->getTemplateExtensions());
        self::assertSame('page plain', trim($renderer->setTemplateExtensions(['.php'])->render('plain')));
    }

    /**
     * A missing file is reported.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testMissingFile(): void {
        $this->expectException(RuntimeException::class);
        PhpRenderer::renderTemplate(__DIR__ . '/templates/missing.phtml');
    }

    /**
     * An internal object is bound without taking its scope.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testInternalObject(): void {
        $renderer = new PhpRenderer(__DIR__ . '/templates');

        self::assertSame('[internal]', $renderer->render('item', ['name' => 'internal'], new ArrayObject()));
    }

    /**
     * String templates can be added after construction.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testStringStack(): void {
        $renderer = new StringRenderer()->addTemplate('a', 'A')->addTemplates(['b' => 'B']);

        self::assertSame(['a' => 'A', 'b' => 'B'], $renderer->getTemplateStack());
        self::assertSame('B', $renderer->render('b', useStack: true));
    }

    /**
     * A stacked template must be a string.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testNonStringTemplate(): void {
        $this->expectException(RuntimeException::class);
        new StringRenderer(['a' => 1])->renderPartial('a');
    }

    /**
     * An empty string template is refused.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEmptyTemplate(): void {
        $this->expectException(RuntimeException::class);
        StringRenderer::renderTemplate('');
    }
}
