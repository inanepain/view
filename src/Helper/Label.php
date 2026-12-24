<?php

/**
 * Label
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
 * Label element.
 *
 * @version $Version$
 */
class Label extends Element {
    /**
     * Creates the label of a form control.
     *
     * @param string               $id         Id of the labelled control.
     * @param string               $text       Label text.
     * @param array<string, mixed> $attributes Additional attributes.
     *
     * @return static
     */
    public static function forField(string $id, string $text, array $attributes = []): static {
        $label = new static();

        return $label
            ->labelStart($label->attributes(['for' => $id] + $attributes))
            ->contents($label->escape($text))
            ->labelEnd()
        ;
    }
}
