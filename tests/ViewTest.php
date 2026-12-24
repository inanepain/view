<?php

/**
 * ViewTest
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

use Inane\View\Exception\RuntimeException;
use Inane\View\HtmlView;
use Inane\View\JsonView;
use Inane\View\Model\{
    AbstractModel,
    HtmlModel,
    JsonModel,
    TextModel};
use Inane\View\Renderer\PhpRenderer;
use Inane\View\TextView;
use Inane\View\ViewFactory;
use Inane\View\ViewManager;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * Covers the JSON and text views and view creation.
 */
final class ViewTest extends TestCase {
    /**
     * Nested views are encoded as part of the parent.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testNestedJson(): void {
        $view = new JsonView(['list' => [new JsonView(['id' => 1])]], 0);
        $view->nest('user', new JsonView(['name' => 'Ada']))->setData('status', 'ok');

        self::assertSame('{"list":[{"id":1}],"user":{"name":"Ada"},"status":"ok"}', $view->render());
    }

    /**
     * Values keep their type, including in nested views.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testJsonTypes(): void {
        $data = ['true' => true, 'false' => false, 'null' => null, 'int' => 1, 'float' => 1.5, 'code' => '007', 'exp' => '1e3'];
        $json = '{"true":true,"false":false,"null":null,"int":1,"float":1.5,"code":"007","exp":"1e3"}';
        $view = new JsonView($data, 0);

        self::assertSame($json, $view->render());
        self::assertSame('{"child":' . $json . '}', new JsonView(['child' => $view], 0)->render());
    }

    /**
     * Numeric strings are converted only when asked for.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testJsonNumericCheck(): void {
        self::assertSame('{"id":7}', new JsonView(['id' => '7'], JSON_NUMERIC_CHECK)->render());
    }

    /**
     * Variables are written as lines, with nested arrays indented.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testText(): void {
        $view = new TextView(['name' => 'Ada', 'skills' => ['main' => 'maths']]);

        self::assertSame(implode(PHP_EOL, ['name: Ada', 'skills:', '  main: maths']), $view->render());
    }

    /**
     * Booleans and null are written as words, other values as they are.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testTextTypes(): void {
        $view = new TextView(['true' => true, 'list' => ['false' => false, 'null' => null], 'zero' => 0, 'empty' => '']);

        self::assertSame(implode(PHP_EOL, ['true: true', 'list:', '  false: false', '  null: null', 'zero: 0', 'empty: ']), $view->render());
    }

    /**
     * Nested views are indented beneath their key.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testNestedText(): void {
        $user = new TextView(['name' => 'Ada']);
        $user->nest('skills', new TextView(['main' => 'maths', 'other' => 'logic']));
        $view = new TextView(['list' => ['first' => new TextView(['id' => 1])]]);
        $view->nest('user', $user)->setData('status', 'ok');

        self::assertSame(implode(PHP_EOL, [
            'list:',
            '  first:',
            '    id: 1',
            'user:',
            '  name: Ada',
            '  skills:',
            '    main: maths',
            '    other: logic',
            'status: ok',
        ]), $view->render());
    }

    /**
     * Another kind of view is indented in the same way.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testJsonWithinText(): void {
        $view = new TextView();
        $view->nest('data', new JsonView(['id' => 1]));

        self::assertSame('data:' . PHP_EOL . "  {\n      \"id\": 1\n  }", $view->render());
    }

    /**
     * The JSON and text views render the variables of their models.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testModelVariables(): void {
        self::assertSame('{"name":"Ada"}', new JsonView(new JsonModel(['name' => 'Ada']), 0)->render());
        self::assertSame('name: Ada', new TextView(new TextModel(['name' => 'Ada']))->render());
    }

    /**
     * Each model gets the view of its content type.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testViewForModel(): void {
        $manager = new ViewManager(new PhpRenderer(__DIR__ . '/templates'));

        foreach([
            [new HtmlModel(), HtmlView::class, 'text/html; charset=UTF-8'],
            [new JsonModel(), JsonView::class, 'application/json'],
            [new TextModel(), TextView::class, 'text/plain'],
        ] as [$model, $class, $contentType]) {
            $view = $manager->createView($model);

            self::assertInstanceOf($class, $view);
            self::assertSame($contentType, $view->contentType());
        }
    }

    /**
     * A model without a view is refused.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testUnknownModel(): void {
        $this->expectException(RuntimeException::class);
        ViewFactory::createForModel(new class extends AbstractModel {});
    }

    /**
     * A view is created by the name of its format.
     *
     * @param string $format Format name.
     * @param string $class  Expected view class.
     *
     * @return void
     *
     * @throws \Throwable
     */
    #[TestWith(['json', JsonView::class])]
    #[TestWith(['text', TextView::class])]
    public function testViewForFormat(string $format, string $class): void {
        self::assertInstanceOf($class, ViewFactory::createForFormat($format, ['a' => 1]));
        self::assertInstanceOf($class, ViewFactory::create($format));
    }

    /**
     * An HTML view takes a renderer and a model.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testHtmlForFormat(): void {
        $view = ViewFactory::create('html', new PhpRenderer(__DIR__ . '/templates'), new HtmlModel(['name' => 'Ada'], ['template' => 'item']));

        self::assertSame('[Ada]', $view->render());
    }

    /**
     * An unknown format is refused.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testUnknownFormat(): void {
        $this->expectException(RuntimeException::class);
        ViewFactory::create('xml');
    }

    /**
     * Data set on an HTML view overrides the model variables.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testHtmlData(): void {
        $view = new HtmlView(new PhpRenderer(__DIR__ . '/templates'), new HtmlModel(['name' => 'model'], ['template' => 'item']));

        self::assertSame('[data]', $view->setData('name', 'data')->render());
        self::assertSame('[partial]', $view->renderPartial('item', ['name' => 'partial']));
    }

    /**
     * Templates can escape values through the bound view.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEscape(): void {
        $renderer = new PhpRenderer(__DIR__ . '/templates');
        $view = new HtmlView($renderer, new HtmlModel(['name' => '<a href="x">\'</a>'], ['template' => 'escape']));

        self::assertSame('&lt;a href=&quot;x&quot;&gt;&#039;&lt;/a&gt;', $view->render());
    }

    /**
     * A rendered child is only available whilst rendering.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testChildOutsideRendering(): void {
        $this->expectException(RuntimeException::class);
        new HtmlView(new PhpRenderer(__DIR__ . '/templates'), new HtmlModel())->content;
    }

    /**
     * Only HTML views can be children of an HTML view.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testForeignChild(): void {
        $view = new HtmlView(new PhpRenderer(__DIR__ . '/templates'), new HtmlModel(options: ['template' => 'wrapper']));
        $view->addChild('content', new JsonView());

        $this->expectException(RuntimeException::class);
        $view->render();
    }
}
