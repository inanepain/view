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

namespace Inane\View;

use Inane\Stdlib\Json;
use Inane\View\Model\JsonModel;
use Stringable;

use function array_map;
use function is_array;

/**
 * Renders data as JSON.
 *
 * Supports nested views by rendering them first and decoding their JSON
 * representation back into arrays to be composed into the parent structure.
 *
 * @version $Version$
 */
class JsonView extends View {
    /**
     * HTTP content type produced by this view.
     *
     * @var string
     */
    protected string $contentType = 'application/json';

    /**
     * JSON encoding options flags.
     */
    private int $options;

    public function __construct(array|JsonModel $data = [], int $options = JSON_PRETTY_PRINT) {
        parent::__construct($data instanceof JsonModel ? $data->variables : $data);
        $this->options = $options;
    }

    /**
     * Encodes the data, keeping the type of each value.
     *
     * @return string JSON.
     *
     * @throws \Inane\Stdlib\Exception\JsonException If a nested view cannot be decoded.
     */
    public function render(): string {
        // Process nested views
        $processedData = $this->processData($this->data);

        // Numeric strings stay strings unless the flags include JSON_NUMERIC_CHECK.
        return Json::encode($processedData, ['numeric' => false, 'flags' => $this->options]);
    }

    /**
     * Replaces nested views with their decoded data and stringable objects with strings.
     *
     * @param mixed $data Value to prepare.
     *
     * @return mixed Prepared value.
     *
     * @throws \Inane\Stdlib\Exception\JsonException If a nested view cannot be decoded.
     */
    private function processData(mixed $data): mixed {
        return match (true) {
            is_array($data) => array_map($this->processData(...), $data),
            $data instanceof View => Json::decode($data->render()),
            $data instanceof Stringable => (string)$data,
            default => $data,
        };
    }
}
