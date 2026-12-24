<?php

/**
 * Form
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

use Stringable;

/**
 * Form element.
 *
 * @version $Version$
 */
class Form extends Element {
    /**
     * Opens a form submitted with POST.
     *
     * @param string               $action     Target URL.
     * @param array<string, mixed> $attributes Additional attributes.
     *
     * @return static
     */
    public static function post(string $action, array $attributes = []): static {
        $form = new static();

        return $form->formStart($form->attributes(['method' => 'post', 'action' => $action] + $attributes));
    }

    /**
     * Adds rendered children to the form.
     *
     * @param Stringable ...$children Elements, which escape their own values.
     *
     * @return static
     */
    public function add(Stringable ...$children): static {
        foreach($children as $child) $this->contents((string)$child);

        return $this;
    }

    /**
     * Closes the form.
     *
     * @return static
     */
    public function close(): static {
        return $this->formEnd();
    }
}
