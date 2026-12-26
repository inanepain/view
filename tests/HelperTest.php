<?php

/**
 * HelperTest
 *
 * Inane Library
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.6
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

use Inane\View\Helper\{
    Alert,
    Button,
    Email,
    Form,
    Input,
    Label};
use PHPUnit\Framework\TestCase;

/**
 * Covers the element helpers.
 */
final class HelperTest extends TestCase {
    /**
     * An alert uses the info theme by default and supports a dismiss button.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testAlert(): void {
        self::assertSame(
            '<div class="alert theme-info" role="alert">An alert!</div>',
            (string)Alert::message('An alert!'),
        );
        self::assertSame(
            '<div class="alert theme-warning mt-3" role="alert">Watch out!<button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button></div>',
            (string)Alert::message('Watch out!', 'warning', true, 'mt-3'),
        );
        self::assertSame(
            '<div class="alert theme-info" role="alert"></div>',
            (string)Alert::message('', classes: '   '),
        );
    }

    /**
     * Alert messages and class values are escaped.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testAlertEscaping(): void {
        self::assertSame(
            '<div class="alert theme-info &quot; onmouseover=&quot;x" role="alert">&quot;&gt;&lt;script&gt;</div>',
            (string)Alert::message('"><script>', classes: '" onmouseover="x'),
        );
    }

    /**
     * A form wraps its children.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testForm(): void {
        $html = (string)Form::post('/login', ['class' => 'login'])
            ->add(Label::forField('username', 'Username'), Input::text('username'), Button::submit('Log in'))
            ->close()
        ;

        self::assertSame(
            '<form method="post" action="/login" class="login">'
            . '<label for="username">Username</label>'
            . '<input type="text" name="username" value="" id="username" />'
            . '<button type="submit">Log in</button>'
            . '</form>',
            $html,
        );
    }

    /**
     * Values and text are escaped.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEscaping(): void {
        $bad = '"><script>';
        $escaped = '&quot;&gt;&lt;script&gt;';

        self::assertStringContainsString("value=\"$escaped\"", (string)Input::text('a', $bad));
        self::assertStringContainsString("value=\"$escaped\"", (string)Input::hidden('a', $bad));
        self::assertStringContainsString("action=\"$escaped\"", (string)Form::post($bad));
        self::assertSame("<label for=\"a\">$escaped</label>", (string)Label::forField('a', $bad));
        self::assertSame("<button type=\"submit\">$escaped</button>", (string)Button::submit($bad));
    }

    /**
     * An address becomes a mailto link.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEmail(): void {
        self::assertSame('<a href="mailto:ada@example.com">ada@example.com</a>', (string)Email::link('ada@example.com'));
        self::assertSame(
            '<a href="mailto:ada@example.com" class="email">Ada &amp; co</a>',
            (string)Email::link('ada@example.com', 'Ada & co', ['class' => 'email']),
        );
        self::assertSame('', (string)Email::link(''));
    }

    /**
     * An address cannot add mail headers or markup.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEmailEncoding(): void {
        self::assertSame(
            '<a href="mailto:a@b.com%3Fsubject%3D%22%3Ci%3E">a@b.com?subject=&quot;&lt;i&gt;</a>',
            (string)Email::link('a@b.com?subject="<i>'),
        );
    }

    /**
     * Boolean attributes are added or left out, and passwords are not filled.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testPassword(): void {
        $html = (string)Input::password('password', ['value' => 'secret', 'required' => true, 'autofocus' => false]);

        self::assertSame('<input type="password" name="password" required="required" id="password" />', $html);
    }
}
