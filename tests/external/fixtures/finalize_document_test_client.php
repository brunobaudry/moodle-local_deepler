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
 * DeepL client fixture for document finalization tests.
 *
 * @package    local_deepler
 * @copyright  2026 Bruno Baudry
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_deepler\external;

use DeepL\DeepLClient;
use DeepL\DeepLException;
use DeepL\DocumentHandle;

/**
 * Test DeepL client that simulates document downloads without network requests.
 */
class finalize_document_test_client extends DeepLClient {
    /** @var string Simulated download outcome. */
    public static string $downloadbehavior = 'success';

    /** @var string|null Path used for the last simulated download. */
    public static ?string $lasttemppath = null;

    /**
     * Simulate downloading a translated document.
     *
     * @param DocumentHandle $handle Document handle.
     * @param string $outputfile Output file path.
     */
    public function translate_document_download(DocumentHandle $handle, string $outputfile): void {
        self::$lasttemppath = $outputfile;
        file_put_contents($outputfile, 'Translated PDF');

        if (self::$downloadbehavior === 'deeplfailure') {
            throw new DeepLException('Simulated download failure');
        }
        if (self::$downloadbehavior === 'exception') {
            throw new \RuntimeException('Simulated download exception');
        }
    }
}
