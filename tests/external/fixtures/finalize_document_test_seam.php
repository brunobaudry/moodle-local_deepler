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

/**
 * Document finalization fixture.
 *
 * @package    local_deepler
 * @copyright  2026 Bruno Baudry
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_deepler\external;

use DeepL\DeepLClient;

/**
 * Finalization test seam using the local DeepL client substitute.
 */
class finalize_document_test_seam extends finalize_document {
    /**
     * Return a local DeepL client substitute without connecting to the API.
     *
     * @param string $version Plugin version.
     * @return DeepLClient|null
     */
    public static function setdeeplapikey(string $version): DeepLClient|null {
        return new finalize_document_test_client('test-auth-key');
    }
}
