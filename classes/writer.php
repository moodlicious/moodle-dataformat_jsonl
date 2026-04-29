<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace dataformat_jsonl;

use core\dataformat\base;
use core_text;
use JsonException;

/**
 * JSON Lines format writer.
 *
 * @package   dataformat_jsonl
 * @copyright 2026 Felix Yeung
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class writer extends base {
    /**
     * Mime type.
     *
     * This should be updated to application/jsonl once it is added as a standard.
     * See {@link https://github.com/wardi/jsonlines/issues/19}
     *
     * @var string
     */
    public $mimetype = 'application/x-ndjson';

    /** @var string $extension */
    public $extension = '.jsonl';

    /** @var string[] $columns */
    protected $columns = [];

    /** @var int */
    private static int $jsonencodeflags =
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES;

    /**
     * {@inheritDoc}
     */
    public function start_sheet($columns) {
        $this->columns = array_map(
            fn($column) => core_text::strtolower(clean_param($column, PARAM_ALPHANUMEXT)),
            $columns,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function write_record($record, $rownum) {
        $record = array_combine($this->columns, (array) $record);
        try {
            echo json_encode($this->format_record($record), self::$jsonencodeflags);
        } catch (JsonException $th) {
            echo 'null';
        }
        echo "\n";
    }
}
