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
 * Local Course Translator Strings.
 *
 * @package    local_deepler
 * @copyright  2022 Kaleb Heitzman <kaleb@jamfire.io>
 * @copyright  2024 Bruno Baudry <bruno.baudry@bfh.ch>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @see        https://docs.moodle.org/dev/String_API
 */

defined('MOODLE_INTERNAL') || die();

$string['additionalconf'] = 'Additional field configuration (JSON)';
$string['additionalconf_desc'] = 'Define extra database tables and fields available for translation, in JSON format.
Changes take effect immediately for all users without server filesystem access.
Leave empty to fall back to the bundled <code>additional_conf.json</code> file. See detailed documentation under <a href="https://github.com/brunobaudry/moodle-local_deepler#additional-field-configuration-advanced-json" traget="_blank">Additional field configuration (JSON)</a>';
$string['additionalconf_err_plugnotfound'] = 'Plugin not found : "{$a}"';
$string['additionalconf_err_tablenotfound'] = '{$a->plugin}:: Table not found : "{$a->name}"';
$string['additionalconf_parseerror'] = 'Invalid JSON syntax line {$a->line} : {$a->message}';
$string['additionalconf_schema_fields'] = 'Invalid structure: "fields" in table "{$a}" must be an object.';
$string['additionalconf_schema_plugin'] = 'Invalid structure: "{$a}" must map to an object of table definitions.';
$string['additionalconf_schema_root'] = 'Invalid structure: the top-level value must be a JSON object.';
$string['additionalconf_schema_table'] = 'Invalid structure: table "{$a}" must be an object.';
$string['additionalconf_warning'] = '<em>{$a} yielded some issues:</em>';
$string['additionalconf_warning_unknown_field_table'] = '{$a->plugin}:: {$a->fields} do not exists in table definition <strong>{$a->name}</strong>';
$string['additionalconf_warning_unknown_table_atributes'] = '{$a->plugin}:: There should only be <strong>{$a->fields}</strong> under the field definition <strong>{$a->name}</strong>, you gave : <em>{$a->unknown}</em>';
$string['additionalconf_warning_unknown_table_keys'] = '{$a->plugin}:: There should only be <strong>{$a->fields}</strong> under the table definition <strong>{$a->name}</strong>, you gave : <em>{$a->unknown}</em>';
$string['allowbeta'] = 'Allow beta languages.';
$string['allowbeta_desc'] = 'Tick this if you want to use what DeepL used to call "beta languages"
(marked with a star in their [supported languages](https://developers.deepl.com/docs/getting-started/supported-languages) page).
Those languages are not listed as available languages by
[DeepL API](https://developers.deepl.com/api-reference/languages/retrieve-resources).';
$string['allowfallbackkey'] = 'Allow fallback key.';
$string['allowfallbackkey_desc'] =
        'Tick this if you want to allow users with no matching attributes to the mapped tokens, to use a default one.
        This has no effect if the API key isn\'t set or no are additional tokens are mapped to users\' attributes.';
$string['apikeytitle'] = 'API Key for DeepL Translate';
$string['apikeytitle_desc'] = 'Copy your API key from DeepL to use machine translation.';
$string['ariatargetblank'] = '(opens in new tab)';
$string['autodetect_sourcelang'] = 'Auto-detect source language';
$string['autodetect_sourcelang_desc'] = 'Automatically detect the source language of content falling back to {mlang other} by sending a short text excerpt to DeepL. Note: This consumes character quota.';
$string['backtothetop'] = 'Back to the top';
$string['badsettings'] = 'The DeepL setting seems to be incomplete, probably missing the API key.
Check with your Moodle admin.';
$string['breadcrumblength'] = 'Max length of breadcrumb\'s sub';
$string['breadcrumblength_desc'] =
        'Set it to limit the size of the breadcrumb\'s subs. Set it to zero should you want no limiting.';
$string['canttranslate'] = 'Cannot translate \'{$a}\' to \'{$a}\', please select a different target language';
$string['canttranslatesame'] = 'Both languages are the same:';
$string['contextdeepl'] = 'Course context (Carefully read <a href="https://developers.deepl.com/docs/learning-how-tos/examples-and-guides/how-to-use-context-parameter" traget="_blank">How to Use</a>)';
$string['contextdeepl_placeholder'] =
        'Tell the translator (DeepL) about the context, to help it translate in a more contextual way...';
$string['cookieduration'] = 'Advanced setting storage duration';
$string['cookieduration_desc'] =
        'The advanced settings are saved (in a cookie) on a per course and language pair. Set duration value in days here.';
$string['correcttext'] = 'Correct grammar and spelling';
$string['customsettings'] = 'Custom translation settings';
$string['customsettingsactive'] = 'Custom settings active for this field';
$string['deeplapidoc'] = 'see detail on deepl\'s documentation';
$string['deeplapidoctitle'] = 'DeepL\'s API settings';
$string['deeplapiexception'] = 'DeepL\'s API returned an error';
$string['deepler:edittranslations'] = 'Edit course translations in DeepL Translator';
$string['deepler:translatefiles'] = 'Translate files in DeepL Translator';
$string['doselecttarget'] = 'Please select a target language.';
$string['editbutton'] = 'Edit source in place';
$string['errordbpartial'] = '{$a} of the fields NOT saved in the database. Check manually in place';
$string['errordbtitle'] = 'Database error';
$string['errortoolong'] = '(could be that the text is too long for the field... Check manually in place)';
$string['fieldmaxlengtha'] = '{$a} characters';
$string['fieldmaxlengthb'] = '(max {$a})';
$string['fieldnottranslatable'] = 'Not translatable (set in "Additional field configuration" in admin)';
$string['filemaxbytes'] = 'Maximum file size for translation (bytes)';
$string['filemaxbytes_desc'] = 'The maximum file size in bytes allowed to be sent to DeepL for document translation (default: 10485760 = 10 MB).';
$string['files:activityname'] = 'Activity';
$string['files:billedchars'] = 'Billed chars: {$a}';
$string['files:billingminimum'] = 'DeepL applies a minimum billing of 50,000 characters for this file type.';
$string['files:billingminimumbadge'] = '50k char min';
$string['files:billingminimuminfo'] = 'Note: DeepL document translation applies a minimum billing threshold (50,000 characters) for certain file types (e.g. pdf, docx, pptx, xlsx).';
$string['files:courselevel'] = 'Course level files';
$string['files:customsettings'] = 'Custom settings';
$string['files:done'] = 'Done';
$string['files:downloading'] = 'Downloading';
$string['files:duplicating'] = 'Duplicating';
$string['files:empty'] = 'No translatable files found in this course.';
$string['files:error'] = 'Error';
$string['files:existingtranslation'] = 'Already translated to: {$a}';
$string['files:filename'] = 'File name';
$string['files:filesize'] = 'Size';
$string['files:globalsourcelang'] = 'Global source language';
$string['files:globaltargetlang'] = 'Global target language';
$string['files:justnow'] = 'Just now';
$string['files:menu'] = 'DeepLer Files';
$string['files:minification'] = 'Enable document minification';
$string['files:minification_desc'] = 'Reduces document size if supported by DeepL';
$string['files:missingavailabilitywarning'] = 'Language restriction plugin (availability_language) is not installed or enabled. The duplicate was created without language restriction.';
$string['files:notranslations'] = 'No translations yet';
$string['files:openactivity'] = 'Open duplicate';
$string['files:queued'] = 'Queued';
$string['files:reason_extension'] = 'Unsupported file format ({$a})';
$string['files:reason_filesize'] = 'File exceeds maximum size limit ({$a})';
$string['files:retry'] = 'Retry';
$string['files:selectall'] = 'Select all';
$string['files:selecttargets'] = 'Target language';
$string['files:settingsmodal_title'] = 'File translation settings';
$string['files:sourcelang'] = 'Source';
$string['files:status'] = 'Status';
$string['files:tablecaption'] = 'Found files for {$a}';
$string['files:title'] = 'Deepler file translation';
$string['files:translated'] = 'Translated files';
$string['files:translateselected'] = 'Translate selected';
$string['files:translating'] = 'Translating';
$string['files:translations'] = 'Translations ({$a})';
$string['files:unknown'] = 'Unknown';
$string['files:unsupported'] = 'Unsupported';
$string['files:uploading'] = 'Uploading';
$string['files:viewfile'] = 'View file';
$string['filetranslation'] = 'Enable file translation';
$string['filetranslation_desc'] = 'Allow users with the translatefiles capability to translate uploaded course documents and files with DeepL.';
$string['filters'] = 'Filters';
$string['formality'] = 'Formality';
$string['formalitydefault'] = 'default';
$string['formalityless'] = 'less';
$string['formalitymore'] = 'more';
$string['formalitypreferless'] = 'prefer less';
$string['formalityprefermore'] = 'prefer more';
$string['glossary:actions'] = 'Actions';
$string['glossary:deepl:link'] = 'DeepL API documentation';
$string['glossary:delete:deeplissue:body'] = 'Could not delete the glossary: {$a}';
$string['glossary:delete:deeplissue:title'] = 'DeepL issue';
$string['glossary:delete:failed:body'] = 'Failed to delete the glossary: {$a}';
$string['glossary:delete:failed:title'] = 'Deletion failed';
$string['glossary:delete:idmissing:body'] = 'Failed to delete the glossary: {$a}';
$string['glossary:delete:idmissing:title'] = 'Missing ID';
$string['glossary:delete:invalidsesskey:body'] = 'Failed to delete the glossary: {$a}';
$string['glossary:delete:invalidsesskey:title'] = 'Invalid session key';
$string['glossary:delete:success:body'] = '{$a} has been removed!';
$string['glossary:delete:success:title'] = 'Deletion successful';
$string['glossary:id'] = 'Glossary id';
$string['glossary:lastused'] = 'Last time it was used';
$string['glossary:listempty'] =
        'There are no glossaries available with for language pair. Go to "DeepLer glossaries" in your user preferences to upload some.';
$string['glossary:manage:title'] = 'DeepLer glossaries';
$string['glossary:name'] = 'Name';
$string['glossary:nbentries'] = 'Entries';
$string['glossary:neverused'] = 'Never';
$string['glossary:notselected'] = 'No Glossary selected';
$string['glossary:pool'] = 'Pool';
$string['glossary:pool:admin'] = 'Admin owned';
$string['glossary:pool:title'] = 'Pool\'s glossaries';
$string['glossary:private:title'] = 'Private glossaries';
$string['glossary:public:title'] = 'Public glossaries';
$string['glossary:select'] = 'Select a glossary';
$string['glossary:selectplaceholder'] = 'Enter a glossary name';
$string['glossary:sourcelang'] = 'Source';
$string['glossary:targetlang'] = 'Target';
$string['glossary:upload'] = 'Upload';
$string['glossary:upload:btn'] = 'Create glossary';
$string['glossary:upload:deeplissue:body'] = 'Could not upload the glossary because: {$a}';
$string['glossary:upload:deeplissue:title'] = 'DeepL issue';
$string['glossary:upload:failed:body'] = 'Failed to upload the glossary because: {$a}';
$string['glossary:upload:failed:title'] = 'Upload error';
$string['glossary:upload:file:supported'] = 'Supported file types: CSV, TSV, XLSX, XLS, ODS';
$string['glossary:upload:fileerror:body'] = 'Failed to upload the glossary because: no file found';
$string['glossary:upload:fileerror:title'] = 'File error';
$string['glossary:upload:filetypeunsupported:body'] = 'Unsupported file type';
$string['glossary:upload:filetypeunsupported:title'] = '${a} is not valid. Please upload CSV, TSV, XLSX, XLS, or ODS.';
$string['glossary:upload:helpmodal:col1'] = "##### FR > ES (file naming conventions)

**File: 'litérature\_fr-es.csv**'

belle      , hermosa

delicieux  , exquisito

mouse      , mouse

##### ES > FR (using headers)
**File: 'litérature-es-fr.csv**'

ES   , FR

hermosa   , belle

exquisito , delicieux

mouse     , mouse  ";
$string['glossary:upload:helpmodal:col2'] = "##### File naming convention examples :

**Expl OK**

*   私の用語集**_en-ja.xls**
*   Tech\_jargon**\_FR-ES.CSV**
*   myGlossary**-**en-fr.csv (ok only if it has EN FR header row)

**Expl NOT OK (when not using the headers)**

*   myGlossary**-**en-fr.csv (here it will search for langs in the header row)
*   Tech\_jargon\_**FRA-SPA**.ods (3 letter codes, but will not search for the header row)
*   myHistoricalGlo_fr-es.**txt** (unsupported extension)
";
$string['glossary:upload:helpmodal:intro'] = "#### Rules

Bidirectional (v3) glossaries are not yet allowed.

The spreadsheet must contain a single sheet with two columns and either (1):

- Valid 2-letter code column headers (expl EN and JA) in upper or lowercase letters.
- Valid file name following the conventions below.

##### File naming conventions:

1.  Rename the GLOSSARYNAME\_SOURCE-TARGET.EXTENSION
2.  Name it meaningfully but not too long (for a nice display in tables).
3.  No header in the csv file.
4.  SOURCE and TARGET in the file name must be 2 character language code.

(1)_The file naming has precedence over headers.
So if you want to use the header way but add the lang pairs in the file name,
 make sure the name has no suffixe like \_SOURCE-TARGET, avoid using a '\_' folowed by a '-'.
 Do something like GLOSSARYNAME-SOURCE-TARGET.EXTENSION for example._
";
$string['glossary:upload:helpmodal:title'] = 'Upload a simple Source|Target 2 columns spreadsheet';
$string['glossary:upload:invalidsesskey:body'] = 'Failed to upload the glossary because: {$a}';
$string['glossary:upload:invalidsesskey:title'] = 'Invalid session key';
$string['glossary:upload:langpair:notresolved:body'] = 'Neither in the file title, nor in the headers.';
$string['glossary:upload:langpair:notresolved:title'] = 'Could not resolve the source-target language pair';
$string['glossary:upload:sourcenotsupported:body'] = '{$a} is not a supported source language';
$string['glossary:upload:sourcenotsupported:title'] = 'DeepL: not supported source language';
$string['glossary:upload:success:body'] = '{$a} has been uploaded!';
$string['glossary:upload:success:title'] = 'Upload successful';
$string['glossary:upload:targetnotsupported:body'] = '{$a} is not a supported target language';
$string['glossary:upload:targetnotsupported:title'] = 'DeepL: not supported target language';
$string['glossary:upload:unknownerror:body'] = 'Failed to upload the glossary because: {$a}, please check the instructions.';
$string['glossary:upload:unknownerror:title'] = 'Incorrect suffix';
$string['glossary:visibility'] = 'Visibility';
$string['glossary:visibility:pool'] = 'Pool';
$string['glossary:visibility:private'] = 'Private';
$string['glossary:visibility:public'] = 'Public';
$string['hideiframes'] = 'Render embed iframes in source text.';
$string['hideiframesadmin'] = 'Select this if you want rendering embed iframes be the default.';
$string['hideiframesadmin_desc'] =
        'Sometimes iframes can overlap the user interface, or alter the browser\'s performances.';
$string['ignoretags'] = 'Tags to ignore';
$string['latexeascape'] = 'Escape LaTeX (do not send $$LaTeXFormulas$$ to translation)';
$string['latexescapeadmin'] = 'Default value Escape LaTeX
(in the courses translation page "Advanced Settings")';
$string['latexescapeadmin_desc'] = 'If enabled, the plugin will set "escape LaTeX formulas" to true in the course translation form (advanced settings).
Disable it here if your organisation rarely uses LaTeX formulas in the courses to slightly improve DeepLer\'s performances.';
$string['missingmainapikey'] = 'First add a default API key to use this feature';
$string['modeltpreferqualityoptimized'] = 'prefer quality optimized';
$string['modeltype'] = 'Model';
$string['modeltypelatencyoptimized'] = 'latency optimized';
$string['modeltypequalityoptimized'] = 'quality optimized';
$string['module:select:label'] = 'Select activities';
$string['moduleall'] = 'ALL ACTIVITIES';
$string['needsupdate'] = 'Needs update';
$string['neverrephrased'] = 'This text was never improved';
$string['nevertranslated'] = 'No \'{$a}\' translation yet';
$string['nodeeplpapi'] =
        '<abbr title="sadly">:-(</abbr> Cannot connect to DeepL API. <br/>Check with your admin. Looks like there is a network issue.';
$string['nonsplittingtags'] = 'Non splitting tags';
$string['notsupportedsource'] = 'The source language you are in is not supported by DeepL.';
$string['onomatopoeia'] = 'Ouch !!!';
$string['othersettingstitle'] = 'Other settings';
$string['outlinedetection'] = 'XML Outline detection';
$string['pluginname'] = 'DeepLer Translator';
$string['pluginversion'] = 'Current version';
$string['preescape'] = 'Escape PRE html tag ';
$string['preescapeadmin'] = 'Escape PRE html tag ';
$string['preescapeadmin_desc'] = 'If enabled, &lt;pre&gt;...&lt;/pre&gt; content will not be sent to translation';
$string['preserveformatting'] = 'Preserve formatting';
$string['privacy:metadata'] = 'The DeepLer plugin does not store any personal data.';
$string['privacyconfirmation:continuefree'] = 'I understand, continue';
$string['privacyconfirmation:continuepro'] = 'I confirm, continue';
$string['privacyconfirmation:dontremind'] = 'Don\'t remind me again for this.';
$string['privacyconfirmation:free'] = 'You are about to send selected content to DeepL API Free. DeepL\'s free-service terms state that content submitted to those services may be processed temporarily to train and improve its neural networks. API Free has separate API terms; check which terms apply to your account before proceeding. Do not send personal or confidential content. <a href="https://www.deepl.com/en/terms-of-use" target="_blank" rel="noopener noreferrer">Free Services terms</a> · <a href="https://www.deepl.com/en/pro-license" target="_blank" rel="noopener noreferrer">API terms</a>.';
$string['privacyconfirmation:pro'] = 'You are about to send selected content to DeepL API Pro. DeepL API Pro content is not used to train DeepL models, but the selected content will still be sent from Moodle to DeepL. Confirm you have reviewed and acknowledged the <a href="https://deepl.safebase.us/" target="_blank" rel="noopener noreferrer">DeepL Trust Center</a> and that this data is approved for this environment.';
$string['privacyconfirmation:title'] = 'Before sending content to DeepL';
$string['rephraseinfos'] =
        'Text improvement is beta and currently supported for the following target languages: <strong>{$a}</strong>.';
$string['rephraseoptionsinfos'] =
        'The options for tone or writing style only  supported for <strong>de</strong>, <strong>en-GB</strong>, <strong>en-US</strong>. Using "default" as value behaves the same as not sending a tone nor a writing style.';
$string['rephrasetitle'] = '{$a}Rephrase settings';
$string['resettodefaults'] = 'Reset to Global Defaults';
$string['rowsettingstitle'] = 'Options for: {$a}';
$string['saveall'] = 'Save&nbsp;all';
$string['saveallexplain'] = 'Batch save to database all selected translations.';
$string['saveallmodalbody'] = '<div class="spinner-border text-primary" role="status"><span class="sr-only">Saving...</span>\n</div>
<p>Please wait ...<br/>When all fields are saved in the database,<br/>I will automatically close</p>
<p>If you are impatient, and want to close this window,
<br/>make sure all selected translation\'s statuses are <i class="fa-solid fa-database" aria-hidden="true"></i></p>';
$string['saveallmodaltitle'] = 'Saving translations to the database';
$string['scannedfieldsize'] = 'Minimum textfield size';
$string['scannedfieldsize_desc'] = 'Small text field are often limited in the database. The text content grows quite fast
 (plus the mlang tags) at each translation steps.
 After translation, if the text is too big, the DB will through an error. Size this here based on your main language properties and
 the number on languages your Moodle supports';
$string['section:select:label'] = 'Select sections';
$string['sectionall'] = 'ALL SECTIONS';
    $string['seesetting'] = 'Advanced settings';
$string['selectall'] = 'All';
$string['selectindividualfield'] = 'Select this field';
$string['selecttargetlanguage'] = 'Target';
$string['showhiddenforstudents'] = 'Show "{$a}"';
$string['sourcelang'] = 'Source';
$string['sourceselect_detected_diff'] = 'Detected source language ({$a}) differs from selected default.';
$string['sourceselect_disabled_hint'] = 'Source language matches existing multilang tag.';
$string['sourceselect_label'] = 'Source language';
$string['specialsourcetext'] = 'Use a different source than "{$a}"';
$string['splitsentences'] = 'Split sentences?';
$string['splitsentences0'] = 'no splitting at all';
$string['splitsentences1'] = 'splits on punctuation and on newlines';
$string['splitsentencesnonewlines'] = 'splits on punctuation only, ignoring newlines';
$string['splittingtags'] = 'Splitting tags';
$string['statusfailed'] = 'Failed';
$string['statussaved'] = 'Saved';
$string['statussuccess'] = 'Succeeded';
$string['statustosave'] = 'Save this';
$string['statustotranslate'] = 'Ready to translate';
$string['statuswait'] = 'Not selected';
$string['tabtranslate'] = 'Translation';
$string['taghandling'] = 'Handle tags as : ';
$string['tagsplaceholder'] = 'List all tags (separate tag with comma &quot;,&quot;)';
$string['targetcompatibleexplain'] = 'Chose a target language to save in the {mlang xx}.';
$string['tokenactions'] = 'Actions';
$string['tokenadd'] = 'Add token map';
$string['tokenadminpagedescription'] =
        'Select a user attribute, give it a filter (you can use *,% or _ wildcards) and match that to a token.';
$string['tokenattribute'] = 'User Attribute';
$string['tokenerror_invaliduuid'] = 'Invalid token format';
$string['tokenerror_noattribute'] = 'You must select an attribute to filter.';
$string['tokenerror_nofilter'] = 'You must ad a value to filter.';
$string['tokenfiltervalue'] = 'Add a filter value';
$string['tokengobacktosettings'] = 'Manage DeepLer\'s settings';
$string['tokengototokenmanager'] = 'Manage DeepL\'s tokens';
$string['tokenmanager'] = 'DeepLer Token manager';
$string['tokenmanager_desc'] =
        'Here you can map your DeepL api keys to user\'s attributes in order to create pools of translators. This can be useful should you need to measure and control consumption for each API key.';
$string['tokensettings'] = 'API Token Settings';
$string['tokentoken'] = 'Token';
$string['tokentokenmanager_addnew'] = 'Add a new token filter';
$string['tokentokenmanager_mappings'] = 'Token table';
$string['tokenvaluefilter'] = 'Value Filter';
$string['toneconfident'] = 'Confident tone';
$string['tonediplomatic'] = 'Diplomatic tone';
$string['toneenthusiastic'] = 'Enthusiastic tone';
$string['tonefriendly'] = 'Friendly tone';
$string['toneorstyle'] = 'Changes the tone or writing style of your improvements:';
$string['tour_advancedsettings00'] =
        'Click the advanced settings button to see how you can fine tune the DeepL’s behaviour.<br/>Click now to get a guided tour of the features.';
$string['tour_advancedsettings00title'] = 'DeepL’s advanced settings';
$string['tour_advancedsettings01formality'] = '<p>Sets whether the translated text should lean towards formal or informal language.
This feature currently only works for target languages <em>DE</em> (<strong>German</strong>), <em>FR</em> (<strong>French</strong>), <em>IT</em>
(<strong>Italian</strong>), <em>ES</em> (Spanish), <em>NL</em> (Dutch), <em>PL</em> (Polish), <em>PT-BR</em> and <em>PT-PT</em> (Portuguese),
<em>JA</em> (Japanese), and <em>RU</em> (Russian).
Learn more about the plain\/polite feature for Japanese <a href="https://support.deepl.com/hc/en-us/articles/6306700061852-About-the-plain-polite-feature-in-Japanese" traget="_blank" aria-label="About formality: plain and polite tones in Japanese">About formality</a>.
Setting this parameter with a target language that does not support formality will fail, unless one of the&nbsp;
<em>prefer_...</em> options are used. Possible options are:</p>
<ul><li><em>default</em> (default)</li>
<li><em>more</em> - for a more formal language</li>
<li><em>less</em> - for a more informal language</li>
<li><em>prefer more</em> - for a more formal language if available, otherwise fallback to default formality</li>
<li><em>prefer less</em> - for a more informal language if available, otherwise fallback to default formality</li></ul>';
$string['tour_advancedsettings01formalitytitle'] = 'Formality management';
$string['tour_advancedsettings02split'] = '<p>Sets whether the translation engine should first split the input into sentences.
When <em>splits on punctuation and on newlines</em>, the engine splits on punctuation and on newlines.</p>
<p>When <em>splits on punctuation only, ignoring newlines</em>, the engine splits on punctuation only, ignoring newlines.</p>';
$string['tour_advancedsettings02splittitle'] = 'Manage how sentences are split by line';
$string['tour_advancedsettings03formating'] = '<p>Sets whether the translation engine should respect the original formatting,
even if it would usually correct some aspects.</p>
<p>The formatting aspects affected by this setting include:</p>
<ul><li>Punctuation at the beginning and end of the sentence</li><li>Upper/lower case at the beginning of the sentence</li></ul>';
$string['tour_advancedsettings03formatingtitle'] = 'Manage formating';
$string['tour_advancedsettings04glossary'] = '<p>Specify the glossary to use for the translation.</p>
<p>(Glossaries have to be uploaded via the DeepL API. This is <em>not available</em> yet with this plugin. See with your IT).</p>';
$string['tour_advancedsettings04glossarytitle'] = 'Glossary';
$string['tour_advancedsettings05context'] = '<p>This additional context can potentially improve translation quality when translating short,
low-context source texts.</p><p>The <em>context</em> parameter is an <strong>alpha feature</strong>.</p>
<p>So try to add some context if you feel the translated results could be improved, but you should not rely on it.</p>';
$string['tour_advancedsettings05contexttitle'] =
        'Contextual information that can influence a translation but is not translated itself.';
$string['tour_advancedsettings06tag'] = '<p>Sets which kind of tags should be handled.</p>
<p>By default, the translation engine does not take tags into account.</p>
<p>By setting the <em>tag handling</em> parameter to either <em>xml</em> or <em>html</em>,
the API will process the markup input by extracting the text out of the structure, splitting it into individual sentences,
translating them, and placing them back into the respective markup structure.</p>';
$string['tour_advancedsettings06tagtitle'] = 'Tag handling';
$string['tour_advancedsettings07outline'] = '<p>The automatic detection of the XML structure won’t yield best results in all XML files.
You can disable this automatic mechanism altogether by setting the <em>outline detection</em> parameter to <em>unchecked</em>
and selecting the tags that should be considered structure tags. This will split sentences using the <em>splitting tags</em> parameter.</p>';
$string['tour_advancedsettings07outlinetitle'] = 'How outline is detected in XML';
$string['tour_advancedsettings08skiptag'] = '<p>Comma-separated list of XML or HTML tags that indicate text not to be translated.</p>
<p>To ensure that elements in the original text are not altered in translation (e.g. trademarks or product names).</p>
<p>Expl: adding "x" in the list :</p><p>Request:Please open the page &lt;x&gt;Settings&lt;/x&gt; to <em>configure your system.</em></p>
<p>Response:Bitte öffnen Sie die Seite &lt;x&gt;Settings&lt;/x&gt; um Ihr <em>System zu konfigurieren.</em></p>
<p>In HTML you can also use the <code><strong>translate="no"</strong></code> attribute :</p>
<p><code>  &lt;body&gt;</code><br /><code>    &lt;h1&gt;My First Heading&lt;/h1&gt;</code><br /><code>    &lt;p
<strong>translate="no"</strong>&gt;This will not be translated.&lt;/p&gt;</code><br /><code>  &lt;/body&gt;</code></p>';
$string['tour_advancedsettings08skiptagtitle'] =
        'Skip translating certain tags’ content.';
$string['tour_advancedsettings09splittag'] = '<p>Comma-separated list of XML or HTML tags which never split sentences.</p>';
$string['tour_advancedsettings09splittagtitle'] =
        'Tags that should not be considered to split the sentences.';
$string['tour_advancedsettings101other'] =
        '<p>Here you tell the plugin to avoid translating LaTeX strings ($$...$$) and or PRE HTML Tags.</p>';
$string['tour_advancedsettings101othertitle'] =
        'Enabling LaTeX and/or PRE tag escaping';
$string['tour_advancedsettings10splittag'] = '<p>Comma-separated list of XML or HTML tags which always cause splits.</p>';
$string['tour_advancedsettings10splittagtitle'] =
        'Tag that will split the text into sentences.';
$string['tour_advancedsettings11sourcelang'] = '<p>The source lang is the language in which the course was written.
It is best practice to keep the same language throughout the whole course.</p>';
$string['tour_advancedsettings11sourcelangtitle'] =
        'Source lang';
$string['tour_advancedsettings12targetlang'] = '<p>The target language is the one you will ask DeepL to return.</p>
<p>Obviuosly if you select the same language as the source the translation button is deactivated.</p>';
$string['tour_advancedsettings12targetlangtitle'] =
        'Target language';
$string['tour_advancedsettings13filters'] = '<p>These filter show/hide the textual content found in the course.</p>
<p><strong>Up to date:</strong><br />These are the content that are already translated and that no change were made in the source.</p>
<p>They will appear with the <span class="badge badge-pill badge-success"> </span> indicator. </p>
<p><strong>Needs update:</strong><br />
<p>These are the textual contents that were never translated or that were modified after being translated.</p>
<p>They appear with the <span class="badge badge-pill badge-danger"> </span> indicator when they were never translated. </p>
<p>They appear with the <span class="badge badge-pill badge-warning"> </span>
indicator when they were already translated but the source text change since.</p>';
$string['tour_advancedsettings13filterstitle'] =
        'Translation status filters';
$string['tour_advancedsettings14filters'] = '<p>Clicking here selects all visible content to be sent for translation.</p>';
$string['tour_advancedsettings14filterstitle'] =
        'Select All';
$string['tour_advancedsettings15filters'] =
        '<p>Real time status of the planned and the actual consumption of DeepL’s service (for the current month).</p>';
$string['tour_advancedsettings15filterstitle'] =
        'DeepL API consumption status';
$string['tour_advancedsettings16sendtodeepl'] =
        '<p>Clinkg this button will send all selected texts to DeepL and feed it in the editors.</p>
<p>At least one selection is needed to ctivate it.</p>';
$string['tour_advancedsettings16sendtodeepltitle'] =
        'Send to DeepL';
$string['tour_advancedsettings17statusbullet'] =
        '<p>This indicates the translation status with 3 color code.</p>
<p><span class="badge badge-pill badge-danger"> </span> This text was never translated.</p>
<p><span class="badge badge-pill badge-warning"> </span> This text was translated but there was a change made in the database since.</p>
<p><span class="badge badge-pill badge-success"> </span> This text was already translated and up to date.</p>
<p><span class="badge badge-pill badge-dark"> </span> Cannot get the translation status since <em>source</em> and <em>target</em> lang are the same.</p>';
$string['tour_advancedsettings17statusbullettitle'] =
        'Translation status bullet icon.';
$string['tour_advancedsettings18selection'] =
        '<p>To send a content to DeepL to be translated, you would need to tick that checkbox.</p>';
$string['tour_advancedsettings18selectiontitle'] =
        'Selection checkbox';
$string['tour_advancedsettings19editsource'] =
        '<p><span class="p-1 btn btn-sm btn-outline-info"><i class="fa-solid fa-pencil"> </i>
</span> Clicking on the pencil will jump to the editor in the Moodle course.</p>
<p>Should you have revisions of the source, or want to make any change, as you cannot change the source from here.</p>';
$string['tour_advancedsettings19editsourcetitle'] =
        'Edit source in place.';
$string['tour_advancedsettings20togglemultilang'] =
        '<p>When translations {mlang} tags are present, this button appears.</p>
<p><i class="fa-solid fa-language"></i></p>
<p>Click on it to toggle the content and see what was already translated. If the current selected source language is found in the
MLANG tags then this is displayed in red to alert you that the tag will be overriden.</p>';
$string['tour_advancedsettings20togglemultilangtitle'] =
        'Toggle mutlilang content.';
$string['tour_advancedsettings21rowsettings'] =
    'You can set a distinct options for each field.';
$string['tour_advancedsettings21rowsettingstitle'] =
    'Field individual settings';
$string['tour_advancedsettings21secondsource'] =
        'You can choose a secondary source for specific content. <br/>If there is yet no OTHER lang tag, it will save the source in its language plus OTHER.';
$string['tour_advancedsettings21secondsourcetitle'] =
        'Secondary source language.';
$string['tour_advancedsettings22process'] =
        '<p>When a text content is not selected and no translation was requested. <i class="fa-solid fa-ellipsis-h"></i> is shown.</p>
<p><i class="fa-solid fa-hourglass-start"></i> is displayed when you selected it and it is waiting for you to press the "Translate" button to send it to DeepL.</p>
<p><i class="fa-solid fa-floppy-o"></i> will display after the text was fed back in the adjacent text editor.<br />
You can review the translated content, make some changes then press the icon to actually save it in the database. <br /></p><p>
<em>Note</em> that you can also save to the database in batch by clicking on the save all floating button below. <br />
Should you want to save all tranlsated text but leave some to review later, you can uncheck it on the left so that it will be skiped when saving all.</p>
<p>Once a text is saved this icon will display <i class="fa-solid fa-database"></i></p>';
$string['tour_advancedsettings22processtitle'] =
        'Translation process indicator (far right)';
$string['tour_advancedsettings23saveall'] =
        '<p>When translations are retrieved from DeepL, they are not automatically saved to the database.</p>
<p>This to ensure the basics of translation, that a review is made before being stored and automatically dispatched to the public.</p>
<p>So you can either save them one by one or by clicking on the save all button.</p>
<p>If there are some translations that you do not want save in the batch, just unselect them before clicking "save all"</p>';
$string['tour_advancedsettings23savealltitle'] =
        'Save all translations to database.';
$string['tour_files00'] = '<p>Welcome to the <strong>Course Files Translation</strong> tool.</p><p>This page allows you to translate files attached to course resources (such as Folder and Resource activities) directly with DeepL while preserving format and creating translated variants.</p>';
$string['tour_files00title'] = 'Course Files Translation';
$string['tour_files01billing'] = '<p>DeepL charges a <strong>minimum character count per document</strong> (e.g. 50,000 characters for API translation).</p><p>Keep this in mind when translating smaller documents to optimize your API usage and costs.</p>';
$string['tour_files01billingtitle'] = 'Billing & minimum characters notice';
$string['tour_files02globalsettings'] = '<p>Configure global translation settings and source/target languages for this page.</p><p>You can also access the glossary manager, formality settings, and advanced options.</p>';
$string['tour_files02globalsettingstitle'] = 'Global settings & options';
$string['tour_files03globalsource'] = '<p>Select the <strong>source language</strong> of the original documents.</p><p>You can choose automatic detection or specify the language manually.</p>';
$string['tour_files03globalsourcetitle'] = 'Source language';
$string['tour_files04globaltarget'] = '<p>Select the <strong>target language</strong> into which you want your files translated.</p>';
$string['tour_files04globaltargettitle'] = 'Target language';
$string['tour_files05selectall'] = '<p>Toggle this checkbox to select or deselect all translatable files across all sections.</p>';
$string['tour_files05selectalltitle'] = 'Select all files';
$string['tour_files06translate'] = '<p>Click this to start translating all selected files to the chosen target language.</p><p>Progress indicators will appear for each document being processed.</p>';
$string['tour_files06translatestitle'] = 'Translate selected files';
$string['tour_files07sections'] = '<p>Course content is grouped by course sections and activities. Expand or collapse sections to view attached files and their details.</p>';
$string['tour_files07sectionstitle'] = 'Course sections & activities';
$string['tour_files08rowselect'] = '<p>Use individual checkboxes to include or exclude specific files from batch translation.</p>';
$string['tour_files08rowselecttitle'] = 'File selection';
$string['tour_files09rowsettings'] = '<p>Click the gear icon to customize translation options (such as custom glossary, formality, or source language) specifically for this file.</p>';
$string['tour_files09rowsettingstitle'] = 'File custom settings';
$string['tour_files10status'] = '<p>Shows the current translation status for the selected target language: not translated, in progress, succeeded, or failed.</p>';
$string['tour_files10statustitle'] = 'File translation status';
$string['translate:activity'] = 'Translate activity';
$string['translate:course'] = 'Translate course';
$string['translate:modal:body'] = 'It might take a little while, if you have a lot of content.';
$string['translate:modal:title'] = 'Called DeepL';
$string['translate:section'] = 'Translate section';
$string['translatebutton'] = 'Translate &rarr; {$a}';
$string['translateexplain'] = 'Translate all selected rows to {$a}';
$string['translationdisabled'] = 'Translation is disabled because this is used as a link in database';
$string['uptodate'] = 'Up to date';
$string['viewsource'] = 'Check multilingual content.';
$string['viewsourcedisabled'] = 'No multilingual content yet.';
$string['warningsource'] =
        'Watch out ! The current source language &quot;{$a}&quot; is already as a multilang tag along side with the fallback tag &quot;OTHER&quot;. Note that both will be merge as the &quot;OTHER&quot; multilang tag.';
$string['wordcountsentence'] =
        'Total <span id="local_deepler__wc">0</span> words, <span id="local_deepler__wosc">0</span> characters (<span id="local_deepler__wsc">0</span> chars including spaces). DeepL\'s&nbsp;usage&nbsp;= <span id="local_deepler__used">0</span>/<span id="local_deepler__max">0</span>';
$string['writingstyleacademic'] = 'Academic writing style';
$string['writingstylebusiness'] = 'Business writing style';
$string['writingstylecasual'] = 'Casual writing style';
$string['writingstylesimple'] = 'Simple writing style';
