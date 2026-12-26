<?php

/**
 * Alert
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

namespace Inane\View\Helper;

use function trim;

/**
 * Bootstrap alert element.
 *
 * @version $Version$
 */
class Alert extends Element {
    /**
     * Creates an alert.
     *
     * @param string $message   Alert message.
     * @param string $theme     Alert theme.
     * @param bool   $showClose Whether to include a close button.
     * @param string $classes   Additional CSS classes.
     *
     * @return static
     *
     * @throws \Throwable If the builder cannot be instantiated.
     */
    public static function message(string $message, string $theme = 'info', bool $showClose = false, string $classes = ''): static {
        $alert = new static();
        $classes = trim($classes);
        $class = 'alert theme-' . $theme . ($classes !== '' ? ' ' . $classes : '');

        $alert
            ->divStart($alert->attributes([
                'class' => $class,
                'role'  => 'alert',
            ]))
            ->contents($alert->escape($message))
        ;

        if ($showClose) {
            $alert
                ->buttonStart($alert->attributes([
                    'type'            => 'button',
                    'class'           => 'btn-close ms-auto',
                    'data-bs-dismiss' => 'alert',
                    'aria-label'      => 'Close',
                ]))
                ->buttonEnd()
            ;
        }

        return $alert->divEnd();
    }
}
