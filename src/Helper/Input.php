<?php

/**
 * Input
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
 * Input element.
 *
 * The id of an input defaults to its name.
 *
 * @version $Version$
 */
class Input extends Element {
    /**
     * Creates a text input.
     *
     * @param string               $name       Field name.
     * @param string               $value      Field value.
     * @param array<string, mixed> $attributes Additional attributes.
     *
     * @return static
     */
    public static function text(string $name, string $value = '', array $attributes = []): static {
        return static::make(['type' => 'text', 'name' => $name, 'value' => $value] + $attributes + ['id' => $name]);
    }

    /**
     * Creates a password input, which is never pre-filled.
     *
     * @param string               $name       Field name.
     * @param array<string, mixed> $attributes Additional attributes.
     *
     * @return static
     */
    public static function password(string $name, array $attributes = []): static {
        unset($attributes['value']);

        return static::make(['type' => 'password', 'name' => $name] + $attributes + ['id' => $name]);
    }

    /**
     * Creates a hidden input.
     *
     * @param string $name  Field name.
     * @param string $value Field value.
     *
     * @return static
     */
    public static function hidden(string $name, string $value): static {
        return static::make(['type' => 'hidden', 'name' => $name, 'value' => $value]);
    }

    /**
     * Creates an input from raw attributes.
     *
     * @param array<string, mixed> $attributes Raw attribute values.
     *
     * @return static
     */
    protected static function make(array $attributes): static {
        $input = new static();

        return $input->input($input->attributes($attributes));
    }
}
