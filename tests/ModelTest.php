<?php

/**
 * ModelTest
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

use Inane\Http\HttpStatus;
use Inane\View\Model\{
    HtmlModel,
    JsonModel,
    TextModel};
use PHPUnit\Framework\TestCase;
use ValueError;

/**
 * Covers model variables and options.
 */
final class ModelTest extends TestCase {
    /**
     * A new model has no variables, succeeds and uses the layout.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testDefaults(): void {
        $model = new HtmlModel();

        self::assertSame([], $model->variables);
        self::assertSame([], $model->headers);
        self::assertSame(200, $model->status);
        self::assertSame('', $model->template);
        self::assertTrue($model->useLayout);
        self::assertFalse(new TextModel()->useLayout);
    }

    /**
     * Each content model sets its content type.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testContentTypeHeaders(): void {
        self::assertSame(['content-type' => 'application/json'], new JsonModel()->headers);
        self::assertSame(['content-type' => 'text/plain; charset=UTF-8'], new TextModel()->headers);
    }

    /**
     * The status code and HTTP status stay in step.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testStatus(): void {
        $model = new HtmlModel(options: ['status' => 404]);

        self::assertSame(HttpStatus::NotFound, $model->httpStatus);
        self::assertSame(HttpStatus::NotFound->message(), $model->statusMessage);
        self::assertSame(201, $model->setOption('httpStatus', HttpStatus::from(201))->getOption('status'));
    }

    /**
     * An unknown status code is refused.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testUnknownStatus(): void {
        $this->expectException(ValueError::class);
        new HtmlModel(options: ['status' => 999]);
    }

    /**
     * Headers are merged with the existing ones.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testHeadersMerge(): void {
        $model = new JsonModel(options: ['headers' => ['X-Test' => 'one']]);

        self::assertSame(['content-type' => 'application/json', 'X-Test' => 'one'], $model->headers);
    }

    /**
     * Unknown options are ignored.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testUnknownOption(): void {
        $model = new HtmlModel(['name' => 'Ada'], ['variables' => 'changed', 'missing' => 1]);

        self::assertNull($model->getOption('variables'));
        self::assertNull($model->getOption('missing'));
        self::assertSame(['name' => 'Ada'], $model->variables);
    }

    /**
     * Options can be read together and copied to another model.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testOptions(): void {
        $options = new HtmlModel(options: ['template' => 'item', 'status' => 201])->getOptions();
        $copy = new HtmlModel(options: $options);

        self::assertSame('item', $copy->template);
        self::assertSame(201, $copy->status);
    }

    /**
     * A variable is read by name.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testVariable(): void {
        $model = new HtmlModel(['name' => 'Ada']);

        self::assertSame('Ada', $model->getVariable('name'));
        self::assertNull($model->getVariable('missing'));
    }

    /**
     * A variable of any type is returned as it is.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testVariableTypes(): void {
        $variables = ['int' => 0, 'float' => 1.5, 'bool' => false, 'list' => [1], 'object' => new \stdClass()];
        $model = new HtmlModel($variables);

        foreach($variables as $name => $value) self::assertSame($value, $model->getVariable($name));
    }
}
