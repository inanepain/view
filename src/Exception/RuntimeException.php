<?php

/**
 * Inane: View
 *
 * View layer with models for the most common content types.
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.5
 *
 * @author Philip Michael Raab<philip@cathedral.co.za>
 * @package inanepain\view
 * @category view
 *
 * @license UNLICENSE
 * @license https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Inane\View\Exception;

use Inane\Stdlib\Exception\RuntimeException as InaneRuntimeException;

/**
 * RuntimeException
 *
 * @version $Version$
 */
class RuntimeException extends InaneRuntimeException {
    protected $code = 700;
}
