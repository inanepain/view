<?php

/**
 * Button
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

namespace Inane\View\Helper;

/**
 * Button element.
 *
 * @version $Version$
 */
class Button extends Element {
    /**
     * Creates a submit button.
     *
     * @param string               $text       Button text.
     * @param array<string, mixed> $attributes Additional attributes.
     *
     * @return static
     */
    public static function submit(string $text, array $attributes = []): static {
        $button = new static();

        return $button
            ->buttonStart($button->attributes(['type' => 'submit'] + $attributes))
            ->contents($button->escape($text))
            ->buttonEnd()
        ;
    }
}
