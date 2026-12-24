<?php

/**
 * HtmlBuilderTest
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

use Inane\View\Helper\HtmlBuilder;
use Inane\View\Helper\Input;
use PHPUnit\Framework\TestCase;

/**
 * Covers the fluent HTML builder.
 */
final class HtmlBuilderTest extends TestCase {
    /**
     * Method names become elements and contents are written as given.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testElements(): void {
        $html = HtmlBuilder::create()
            ->divStart(['class' => 'note'])
            ->h1Start()->contents('<em>Title</em>')->h1End()
            ->br()
            ->divEnd()
        ;

        self::assertSame('<div class="note"><h1><em>Title</em></h1><br /></div>', (string)$html);
        self::assertSame((string)$html, $html->render());
    }

    /**
     * A style string or array becomes an escaped attribute.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testInlineStyle(): void {
        self::assertSame('<p style="color:red"></p>', (string)HtmlBuilder::create()->pStart(['style' => 'color:red'])->pEnd());
        self::assertSame(
            '<p id="a" style="color:red;width:10%"></p>',
            (string)HtmlBuilder::create()->pStart(['id' => 'a', 'style' => ['color' => ' red ', 'width:10%']])->pEnd(),
        );
        self::assertStringContainsString('style="a:&quot;b&quot;"', (string)Input::text('a', '', ['style' => 'a:"b"']));
    }

    /**
     * Styles with a selector are collected before the closing body tag.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testFooterStylesheet(): void {
        $html = HtmlBuilder::create()
            ->bodyStart()
            ->divStart(['styleSelector' => '.a', 'style' => 'color:red'])->divEnd()
            ->bodyEnd()
        ;

        self::assertSame('<body><div ></div><style>.a{ color:red }</style></body>', (string)$html);
    }

    /**
     * Styles can be collected in the head instead.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testHeadStylesheet(): void {
        $html = HtmlBuilder::create('head')
            ->headStart()->headEnd()
            ->bodyStart()
            ->pStart(['styleSelector' => 'p', 'style' => ['margin' => '0']])->pEnd()
            ->bodyEnd()
        ;

        self::assertSame('<head><style>p{ margin:0 }</style></head><body><p ></p></body>', (string)$html);
    }
}
