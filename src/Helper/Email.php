<?php

/**
 * Email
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

use function rawurlencode;
use function str_replace;

/**
 * Email address element: a mailto link.
 *
 * @version $Version$
 */
class Email extends Element {
    /**
     * Creates a link that mails an address.
     *
     * An empty address creates an empty element.
     *
     * @param string               $address    Email address.
     * @param string|null          $text       Link text, the address by default.
     * @param array<string, mixed> $attributes Additional attributes.
     *
     * @return static
     */
    public static function link(string $address, ?string $text = null, array $attributes = []): static {
        $email = new static();
        if ($address === '') return $email;

        // Encoded so the address cannot add a subject, body or other recipients.
        $href = 'mailto:' . str_replace('%40', '@', rawurlencode($address));

        return $email
            ->aStart($email->attributes(['href' => $href] + $attributes))
            ->contents($email->escape($text ?? $address))
            ->aEnd()
        ;
    }
}
