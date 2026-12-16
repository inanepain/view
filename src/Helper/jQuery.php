<?php

/**
 * JQuery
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

use function implode;
use function is_callable;

/**
 * A fluent builder for jQuery call chains rendered as JavaScript.
 *
 * @version $Version$
 */
class jQuery {
    /**
     * @var string Selector expression passed to jQuery().
     */
    private string $selector;

    /**
     * @var array<int, array{0: string, 1: array}> Queued method calls: name and arguments.
     */
    private array $methodsList = [];

    /**
     * @param string $selector Selector expression.
     */
    public function __construct(string $selector) {
        $this->selector = $selector;
    }

    /**
     * Render the queued calls as a JavaScript statement.
     *
     * @return string
     */
    public function output(): string {
        $output = 'jQuery(' . $this->selector . ')';
        foreach($this->methodsList as $currMethod) {
            // Arguments for this call.
            $parameters = $currMethod[1];
            $paramsList = [];
            foreach($parameters as $param) {
                // Callables become inline JS functions; everything else a quoted string.
                if (is_callable($param)) {
                    $paramFunc = 'function(){';
                    $paramFunc .= $param();
                    $paramFunc .= '}';
                    $paramsList[] = $paramFunc;
                } else {
                    $paramsList[] = "'" . $param . "'";
                }
            }
            $params = implode(',', $paramsList);

            $output .= '.' . $currMethod[0] . '(' . $params . ')';
        }
        $output .= ';';

        return $output;
    }

    /**
     * Queue a jQuery method call.
     *
     * @param string $name      Method name.
     * @param array  $arguments Method arguments.
     *
     * @return jQuery
     */
    public function __call(string $name, array $arguments): jQuery {
        $this->methodsList[] = [
            $name,
            $arguments,
        ];

        return $this;
    }
}
