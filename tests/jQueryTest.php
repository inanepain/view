<?php

/**
 * jQueryTest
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

use Inane\View\Helper\jQuery;
use PHPUnit\Framework\TestCase;

/**
 * Covers the jQuery call chain builder.
 */
final class jQueryTest extends TestCase {
    /**
     * Calls are chained with quoted arguments.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testChain(): void {
        $query = new jQuery("'#panel'")->find('p')->css('color', 'blue')->hide();

        self::assertSame("jQuery('#panel').find('p').css('color','blue').hide();", $query->output());
    }

    /**
     * A callable provides the body of a function.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testCallback(): void {
        $query = new jQuery('document')->ready(static fn(): string => 'start();');

        self::assertSame('jQuery(document).ready(function(){start();});', $query->output());
    }
}
