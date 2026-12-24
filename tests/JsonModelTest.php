<?php

/**
 * JsonModelTest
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

use Inane\View\Model\JsonModel;
use Inane\View\ViewManager;
use PHPUnit\Framework\TestCase;

/**
 * Covers the encoding flags of JSON models.
 */
final class JsonModelTest extends TestCase {
    /**
     * A JSON model is pretty printed unless told otherwise.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testDefaultFlags(): void {
        $model = new JsonModel(['a' => 1]);

        self::assertSame(JSON_PRETTY_PRINT, $model->flags);
        self::assertSame("{\n    \"a\": 1\n}", new ViewManager()->render($model));
    }

    /**
     * The flags option reaches the view.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testFlagsOption(): void {
        self::assertSame('{"a":1}', new ViewManager()->render(new JsonModel(['a' => 1], ['flags' => 0])));
        self::assertSame('{"a":1}', new ViewManager()->render(new JsonModel(['a' => 1])->setOption('flags', 0)));
    }
}
