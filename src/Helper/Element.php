<?php

/**
 * Element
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

use function htmlspecialchars;

use const ENT_QUOTES;
use const ENT_SUBSTITUTE;

/**
 * Base for helpers of a specific element, escaping what HtmlBuilder writes as is.
 *
 * @version $Version$
 */
abstract class Element extends HtmlBuilder {
    /**
     * Escapes text for element contents or an attribute value.
     *
     * @param string $value Raw text.
     *
     * @return string
     */
    protected function escape(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Prepares attributes for HtmlBuilder.
     *
     * True adds a boolean attribute, false and null leave the attribute out.
     *
     * @param array<string, mixed> $attributes Raw attribute values.
     *
     * @return array<string, mixed>
     */
    protected function attributes(array $attributes): array {
        $prepared = [];

        foreach($attributes as $name => $value) {
            if ($value === null || $value === false) continue;

            // HtmlBuilder escapes styles itself.
            $prepared[$name] = match (true) {
                $name === 'style', $name === 'styleSelector' => $value,
                $value === true => $name,
                default => $this->escape((string)$value),
            };
        }

        return $prepared;
    }
}
