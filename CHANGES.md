# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v2.0.5]
### Added
- Popup warning upon pushing translation button to acknowledge Deepl data protection seeting (Pro = sandbox, free = used for training model)
### Fixed
- translatefiles role attached to edditing teacher by default !

## [v2.0.3]
### Changed
- Bumped DeepL-php to v2.0
- Bumped PhpSpreasheet to 1.30.9 (EOS)
- Pluginfile URL resolution has a single home in `local\services\utils`:
- New `utils::pluginfile_url_itemid()` is the one rule for whether a pluginfile URL includes the itemid.
- `utils::resolve_pluginfiles()` is now a single rewrite based on `get_context_info()`.
- `utils::get_context_info()` takes a fourth parameter, `$column`, and always returns `context`, `contextid`, `component`, `filearea` and `itemid`. 
- Question data also gets `questionid` and `previewcontextid`. 
- removed duplicated link to open duplicated files.


### Added
- Deepler File menu entry in activities
- Question files embedded in translatable fields are now served:
- File-area maps in `utils`:
  - `MODULE_SUBTABLE_FILEAREAS`: book chapters, forum posts, glossary entries, lesson pages and answers, quiz feedback.
  - `MODULE_MAINTABLE_FILEAREAS`: `assign.activity` → `activityattachment`.
  - `QUESTION_ROW_FILEAREAS`: `question`, `question_answers`, `question_hints`, `qtype_match_subquestions`, `qtype_kprime_rows`, `qtype_mtf_rows`, `qtype_formulas_answers`.
  - `QUESTION_COMBINED_FEEDBACKS`.
  - `MODULE_SUBTABLE_ITEMID_COLUMNS`, for sub-tables whose files are stored per parent record (`wiki_pages` → `subwikiid`).

### Fixed
- bug with multilanguer for rephrase and when translating a rephrased text.
- Wiki page images: `wiki_pages.cachedcontent` is now looked up in `mod_wiki/attachments` with the subwiki id as itemid.
- Module intro images: URLs no longer contain `/intro/0/`, which core read as a folder and answered with a 404.
- Course section images: the file area is now `section`, not the column name `summary`, and the URL keeps the section id.
- Main activity records (e.g. `mod_page` content) used the cmid as itemid. They now use 0, which is how core stores them.
- Module sub-tables: the component was built from the table name (e.g. `mod_book_chapters`). It now comes from the course module (e.g. `mod_book`), with the right file area per 
  table.
- Questions: the context was the quiz cmid passed as a context id, and the component was `qtype_question`. Files are now looked up in the question bank category context.
- Combined feedback (`correctfeedback`, `partiallycorrectfeedback`, `incorrectfeedback`) is looked up under component `question` with the question id as itemid, which is where core saves it.
- Per-row question areas use the right file area and the row id: `qtype_match/subquestion`, kprime and mtf `optiontext` and `feedbacktext`, and the formulas part areas.
- `assign.activity` files are looked up in `activityattachment`.
- Workshop instructions and conclusion URLs no longer carry an itemid that `workshop_pluginfile()` does not expect.

## [v2.0.2]
### Fixed
- Files translation
  - activity duplication only for files and folders. 
  - row duplication fixed. 
  - only allowed formats are now listed.

## [v2.0.1]
### Fixed 
- quizzes questions subcategories was searching for 'path' while there are non parent id is enough.

### Added
- DB composites indexes in Deepler table.
- Observer: event attributes nullable checks.

## [v2.0.0 - 2026-11-12]
### Added
- Document and file translation via DeepL Document API (`docx`, `pptx`, `xlsx`, `pdf`, `htm/html`, `txt`, `jpeg`, `png`...).
- Dedicated "Deepler: Files" page listing translatable course files grouped by section and activity.
- Automatic activity duplication with translated files, translated activity names/intros, and language access restrictions (`availability_language`).
- Course-level file translation support with language suffix storage.
- New capability `local/deepler:translatefiles` and admin configuration settings for file translation toggle and maximum file size.
- Launch links from activities.
- Field level translation settings.
- Text correction ( keeping the writer's style )
- Automatic tour guide installation for both translator and files pages.


### Changed
- Source target selection and mlang storing behaviour see "MultilangV2 tag storing behaviour when source and target lang are selected" in the README
- Advanced settings layout improved.
- Using DeepL API's V3 languages detection (allowing Dynamic language listing).

## [1.9.9.9]
### Added
- Improved adherence to MDS 
- Navigation deep links to translate specific course sections, activities, and resources

## [1.9.9.8]
### Added
- 5.3 compatibilty preparing for dark mode

## [1.9.9.7]
### Added
- inline image tokenisation (t-meyer PR)
- better bash for dev runs
- Marketplace new autorelease.
### Fixed
- Additional fields would break UI in some case like database activity.
- Error in JS with "hidden from student" fields.
- Random questions with new databank did not fetch
- Non default (tiny editor regression from 1.7) (Plain text and Marklar should work again)
- Regression from 1.9.9.3: DeepL languages exposing only regional variants as target (EN-GB, EN-US, PT-BR, PT-PT) were
  filtered out when Moodle has the root language pack installed (en, pt). English speaking users could then neither
  improve their English texts nor translate to English. Variants are now only added for the languages DeepL provides
  no plain code for, so FR does not bring FR-FR and FR-CA along, nor DE its DE-DE and DE-CH.
- Maintainability

## [1.9.9.3]
### Fixed
- issue#117

## [1.9.9.2]
### Fixed
- issue#113
### Added
- Config based engine to parse additional custom activities and questions fields not in core.

## [1.9.8.8]
### Fixed
- Fixing error when installing Moodle's via cli with the plugin.

## [1.9.8.7]
### Added
- Workaround to Allow "beta languages". DeepL API https://developers.deepl.com/api-reference/languages/retrieve-supported-languages does not (yet) return the full language
  list that it supports https://developers.deepl.com/docs/getting-started/supported-languages ... Those missing languages are now added hardcoded in the plugin.

## [1.9.8.6]
### Fixed
- Random question scan. throwing SQL error when allow subcategories. Now also considering the filters and removing duplicates when multiple random pointing to the same pool.

## [1.9.8.5]
### Fixed
- Normalizing classes for text filters
- Sonar cloud complains with vendors and duplicated compiled AMD
- Grunt and github actions for 5.1

## [1.9.8.1]
### Fixed
- Regressions for Moodle<404
- Bullets indicators did not change colors with sub activities like book pages 

## [1.9.7]
### Fixed
- Improved template caching.
- Map to token when calling DeepL.
- Passed the Adaptable Theme adding workaraounds for XMLHttpRequest overridings.
- Fixed regression with gloassaries uploader.
- Some JS loops consumed too much.

### Added
- Layout improvements.
- Section and activity filter/selector.
  - By default the plugin loads the settings only now.
  - User can then choose to load either a section or ALL SECTIONS.
- Db max size warning on limited fields.

## [1.9.6]
### Fixed
- Fixed token manager additional attributes dropdown not filtering mlangs.

### Added 
- more testcases.


## [1.9.5]
### Fixed
- wrong url for token deletion in token mapping section.

## [1.9.3]
### Fixed
- $CFG->dirroot null in course.php


## [1.9.2]
### Fixed
- admin_setting_deeplapikey_configtext sonarqube correction yield error at install and phpunit...


## [1.9.1]
### Fixed
- Typos and undeclred gloabl in classes/lib


## [1.9.0]
### Added
- Glossary management.
  - User can upload and share own glossaries.
  - Admin can fetch DeepL's glossaries (from your DeepL'a API account) and edit glossaries' visibilty scope.

### Fixed
- Some advanced settings were not correctly sent with translation to DeepL (like the correct Glossary_id... see ![](https://github.com/DeepLcom/deepl-php/issues/68)).

## [1.8.5]
### Deprecated
- php 8.1 and Moodle 401 (due to dependencies of DeepL libs)

### Added
- Ready for Moodle 5 and BS5

## [1.8.2]
### Added
- **Lesson** mod type was missing.
- **URL** external url cannot be multilang. Removed from translatable fields but left it to help translators getting the context.
- **Wiki** page title are now displayed but not translatable as it would break the links.
- Added API **multiple token mapping**. An additional admin page is there for you to create a rule to map a user's Moodle user attribute (including custom profiles) to one of your 
  DeepL api key. 
- Added non core questions:
  - qtype_calculatedmulti
  - qtype_calculatedsimple
  - qtype_ddwtos
  - qtype_formulas
  - qtype_fileresponse
  - qtype_kprime
  - qtype_mtf
  - qtype_multichoiceset
  - qtype_pmatch
  - ... more to come
- Prepared a new YAML definition so you could grab you custom mods and qtypes db field to be scanned (next release)

### Fixed
- Session modules were scanned twice.
- Less DB calls for field discovery.

## [1.7.3]
### Added
- Non core Kprime qtype.

### Fixed
- silly cmid jam in book and wiki parsing.
- tiny preload, only only loads after text is retrieved from Deepl, as it would not inject translation into the loaded tiny.

## [1.7.2]
### Added
- Breadcrumb's subs limit. (issue #73)


## [1.7.1]
### Fixed
- Sections' id generated from header text for breadcrumb could break the html.
- TinyMCE slowing down the pages on initial load. Now it will be loaded only if the user wants to modify the translation. If TinyMCE is your prefered editor the plugin will initiate the page with a simple editable div. Only should you need to modify the recieved translation from
  DeepL, the plugin will load a basic TinyMCE for you to do so upon clicking inside the field.

### Added.
- TinyMCE load on demand.

## [1.7] 2025-05-21
### Fixed
- Book chapter title wrong db field.
### Added 
- source text iFrame toggler.

## [1.6.9.2] 2025-05-08
### Fixed
- Exception upon saving settings in cookies with a free account.

## [1.6.9] 2025-05-05
### Fixed
- Fixed qmatch throwing exceptions.
- Added attibutes to **try** reducing tinyMCE frantic http calls.

## [1.6.8] 2025-04-30
### Fixed
- migration db order...

## [1.6.7] 2025-04-30

### Added 
- Different color code for rephrase statuses.
- Updated readme with new features.

### Fixed
- Increase t_lang field size from 2 to 16 char to include sub languages formats.

## [1.6.5] 2025-04-29

### Fixed
- Bad string conception for the 'Show "Hidden from students" ' string.
- Translation status not correctly updated.

## [1.6.4] 2025-04-29

### Fixed
- Exception with plugin without 'purpose' field (issue #63).


## [1.6.2] 2025-04-29

### Added
- Added doc for save to specific lang when Moodle instance have sub-langs installed.

### Fixed
- Exception with plugin without 'purpose' field (issue #67).

## [1.6.1] 2025-04-28

### Added
- Added support for @DeepL rephrasing (text improvement) API.
- Added all advanced setting stored in Cookies.
- mlang tags listed when hovering the toggle lang button.

### Fixed
- Exception with multilang filter in moodle < 4.5

## [1.5.1] 2025-04-01

### Changed
- Massive PHP refactoring for reduced db calls, better flexibility for future features. PHP mess detector close to 0.
- Moving maturity to BETA.
- Removed the 'allow sub langs to be mapped...' setting as did not make sense anymore with DeepL's new source/target.
- Improved UI
  - Better Section > Module > Field nesting and display.
  - Edit in place Button is now at item (section, module, question) level rather than field level.
  - Improved icon and field names translations (Moodle's _strings_) capture. 

- ## Added
- Section > Module > Sub breadcrumbs.
- Improved error capture.

### Fixed
- Language Strings UI should all display except for the ones with increment (like question's 'hints')

### Todo
- Check the "enhancement" list https://github.com/brunobaudry/moodle-local_deepler/issues
- Fetch PLUGINFILES links to display questions' images.
- Improve user doc.
- Add dev doc.


## [1.3.4] 2025-03-05

### Added
- Glossary ids are now saved in cookies (for 1 month) by course and source-target language pairs. As reported with issue #56.
- More activity filed captured.

### Changed
- No more Deepl api calls are made directly from js, only through Moodle's external api now. The plugin in now only connect to Deepl's api using http POST method. More secured as 
  the Deepl token was exposed in with GET calls. Plus it will be deprecated ads of friday 
  14th 2025 by Deepl.
- JS code refactored in modules for more readability and flexibility.
- UI changes:
  - Now you cannot select the main source language. Change Moodle's to set the main source lang.
  - Improved error reporting.

### Fixed
- Issues when checking the activity contexts (fed by the tab id instead of the cmid) issue #54.
- Improved capture of Tiny instances.

### Todo
- Check the "enhancement" list https://github.com/brunobaudry/moodle-local_deepler/issues
- Language Strings UI for all filed names 

## [1.2.7] 2025-02-03

### Fixed
- Duplicate const definition in webservice (issue #53)

## [1.2.6] 2025-01-31

### Fixed
- Side effect with last error correction...

## [1.2.5] 2025-01-03

### Fixed
- Bad error catching when listing the questions slots.

## [1.2.4] 2024-12-20

### Fixed
- External update_translation.php was not working on errors.

## [1.2.3] 2024-12-18

### Fixed
- JS require caching issues ?

## [1.2.2] 2024-12-16

### Added

- Removed the 'Use pro or free admin setting', as the php DeepL lib does it.
- If the user has capability show the link in course even if incorrectly set in admin, but with message to instruct admin to do so.

### Fixed

- Display distinct error page for translator when key API not set.
- Fixed Observers not caught.
- Fixed section with no activties arry was not set triggering an exception.
- Fixed access to private cminfo id.

## [1.2.0] 2024-12-05

### Added

- Added TOC to the README.md

### Fixed

- The JS displayed a dummy error upon saving to DB, though everything was saved correctly.

## [1.1.4] 2024-11-30

### Fixed

- Error message display when field is too long for DB
- Capability would not allow course level override

## [1.1.3] 2024-11-29

### Fixed

- Typos in strings

## [1.1.0] 2024-11-28

### Added

- Core quizzes questions.
- Improved layout.
- Minimal db field scan is now as admin setting.
- Pre escape setting.
- Improved DB calls by
    - removing field retrieving before saving as this would also overwrite the changes made in editors (if any)
    - Grouping ajax calls when batch saving.

### Fixed

- Edit in place links for book pages and other subs.
- Advanced settings are now updated upon changes therefore correctly passed to deepl.
- Prevent to click the status icon or to batch save if the status is something else than "Save".

### Todo

- Get all the subfields string correct.
- See the backlog in the [issues](https://github.com/brunobaudry/moodle-local_deepler/issues)

## [1.0.2.5] 2024-11-13

### Added

- Wiki subpages
- run_test (phpunit test includes now the init)

### Fixed

- Some subfield name captures
- Sub pages edit links for Books and Wiki

## [1.0.2.4] 2024-11-12

### Fixed

- Test
- Moodle CI futur proofed by Luca.

## [1.0.2.3] 2024-11-12

### Fixed

- Fixed php test with dynamic affectation in lang_helper.
- Fixed and improved code (for php test with the field name catcher).

## [1.0.2.2] 2024-11-12

### Added

- French strings
- Field strings
- Improved error message when db field reach its max

### Fixed

- Security constraints were preventing from course and section access.

## [1.0.2] 2024-11-01

### Added

- LaTeX syntax escaping including :
    - Admin default.
    - Enabler at page level.

### Fixed

- Complex text (with code and mixed quotes) were breaking the HTML attributes.

### Todo see issue list

## [1.0.1] 2024-07-09

### Added

- Admin settings to allow sub languages codes to be treated as their main

### Fixed

- minor bugs

### Todo

- Mustache the page header.
- More tests.
- Add glossary interface.
- Add user mapping to API key.
- Refactor API with ©Deepl PHP libs.
- Insert usage control (per user).
- Purge vendor's library of duplicates from Moodle's core vendor.
- Recurvise subcontent parsing (wikis ...)

## [1.0.0] 2024-05-07

### Added

- UI display of activity icons and blocks

### Improvements

- Add modal waiting UI when saving huge courses with multiple activities.
- Don't show the menu entry at all if no API key is present.

### Fixed

- Topics (Section) names are overidden when they hold a non blank summary.
- Sub pages activities/resoures was not listed.

### Todo

- Mustache the page header.
- More tests.
- Add glossary interface.
- Add user mapping to API key.
- Refactor API with ©Deepl PHP libs.
- Insert usage control (per user).
- Purge vendor's library of duplicates from Moodle's core vendor.
- Recurvise subcontent parsing (wikis ...)

## [0.9.9] 2024-04-16

### Added

- Row selection and main buttons made sticky.
    - Added floating "Save all" button.
- Word and char calc is now in JS to be reset upon filtering.
- Character count is compared to your ©Deepl's account limt allowed for the API key.
- Source and target languages, available in your Moodle instance, are compared to ©Deepl's API available languages.
- Tour guide (to be installed in your Moodle instance for user training).
- Different source selector. For content already in mixed languages.

### Removed

- Word and char count in php.

### Improvements

- Simplified bootstraps.

### Todo

- Mustache the page header.
- More tests.
- Add glossary interface.
- Add user mapping to API key.
- Refactor API with ©Deepl PHP libs.
- Insert usage control (per user).
- Purage vendor's library of duplicates from Moodle's core vendor.

## [0.9.5] - 2024-01-22

### Fork

https://github.com/jamfire/moodle-local_deepler

### Added

- Source lang can be any of the avaiblable lang.
- deepl api advanced setting.
    - Formality, Glossary id, tags handling (HTML/XML, Non splitting/Splitting/Tags to ignore), context
- Image display in preview
    - also highlights alt text when non loaded image tags in editors (@@PLUGINFILE@@).
- User preferred editors can now be plaintext, Atto, Tiny and Marklar.
- Course activities are now ordered as per course layout and grouped by modules/sections.

### Removed

Auto translation is removed. Hence, when calling the ©Deepl API, transaltion must be reviewed before storing it into DB.

### Improvements

- Several UI improvements
    - Update status
    - Api call stages
- Test coverage
- Rewrote JS code to ES2005

### Todo

- Abstract translation API calls to use other providers
- rewrite module templating with mustache for better flexibility
