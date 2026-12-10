# Recallify validation report

**Validation date:** 2026-12-10
**Release:** `0.1.0-beta` (`2026121000`)
**Scope:** Local engineering validation only; no Marketplace submission, approval, certification, production SLA, or legal opinion.

## Environments

| Environment | Moodle | PHP | Database | Site |
|---|---|---|---|---|
| Current LTS | 5.3.2, build 20261207 | 8.4.28 | MariaDB 11.4.14 | `http://127.0.0.1:8080` |
| Database integration | 5.3.2, build 20261207 | 8.4.28 | MySQL 8.4.13 | Isolated PHPUnit environment |
| Database integration | 5.3.2, build 20261207 | 8.4.28 | PostgreSQL 17.12 | Isolated PHPUnit environment |
| Supported LTS | 4.5.16+, build 20261203 | 8.3.37 | MariaDB 11.4.14 | `http://127.0.0.1:8081` |

Both browser-test sites ran locally with separate Moodle and PHPUnit databases. Demonstration data included a course, one main activity, five original cards, a teacher, and two learners. The MySQL and PostgreSQL runs used fresh, isolated Moodle PHPUnit installations; their raw logs are retained outside the distribution package in `validation/phpunit53-mysql.txt` and `validation/phpunit53-pgsql.txt`.

## Automated results

| Check | Result |
|---|---|
| Moodle 5.3 PHPUnit 11.5.56, MariaDB | **Passed: 26 tests, 80,090 assertions** |
| Moodle 5.3 PHPUnit 11.5.56, MySQL | **Passed: 26 tests, 80,090 assertions** |
| Moodle 5.3 PHPUnit 11.5.56, PostgreSQL | **Passed: 26 tests, 80,090 assertions** |
| Moodle 4.5 PHPUnit 9.6.34, MariaDB | **Passed: 26 tests, 80,090 assertions** |
| Moodle 5.3 Behat 3.32.0, Chrome 158.0.8127.108, ChromeDriver 158.0.8127.107 | **Passed: 2 scenarios, 42 steps** |
| PHP syntax | **Passed: 39 PHP files**, no syntax errors |
| Moodle Coding Style, PHPCS 4.0.4 | **Passed**, exit code 0 |
| Moodle Plugin CI structure validation | **Passed**: required files, callbacks, language strings, capabilities, tables, and Behat tags found |
| CSS and Gherkin through Moodle Grunt | **Passed** after CSS corrections; one CSS file linted without errors |
| Mustache and HTML through the official Moodle linter | **Passed for all four templates**, each reported `Mustache rendered html succesfully` |
| Upgrade savepoints | **Passed**: one upgrade block, ordered versions, and matching savepoint |
| PHP Mess Detector through Moodle Plugin CI | No remaining complexity or unused-code findings; **one intentional long-class-name warning** described below |

The final Mustache run used the official linter directly because the Plugin CI wrapper's Windows temporary-file cleanup failed after execution. The final direct run completed successfully without those wrapper cleanup errors. The savepoint checker was likewise invoked directly after the wrapper performed the correct check but failed to delete its read-only temporary copy.

`restore_recallify_activity_structure_step` exceeds PHPMD's generic 40-character class-name recommendation. The name is required by Moodle's restore callback convention and is retained deliberately; no runtime defect was identified.

## Automated coverage

The suite covers scheduler boundaries, invalid values, long-horizon scheduling, card CRUD, queue isolation, daily limits, due-time enforcement, session ownership, idempotency, activity deletion, privacy discovery/export/deletion, backup/restore identifier remapping, learner-report name fields and metrics, and output filtering.

The output-safety test confirms that a `<script>` element, `onerror` attribute, and `alert(` payload in authored prompt HTML do not reach rendered study HTML.

Two Behat features specify teacher card authoring and a learner reveal/rate/finish journey. Both were executed with `@javascript` in headless Chrome against the isolated Moodle 5.3 acceptance-test site. The final run passed **2 scenarios and 42 steps** in 1 minute 14.13 seconds. Initial runs exposed a Behat context-loading guard, a missing `TableNode` import, and an edit-form course-module ID overwrite; these defects were corrected before the passing run. The raw final output is retained outside the distribution package as `validation/behat53.txt`.

## Manual browser validation

### Moodle 5.3

- Teacher created, searched, edited, cancelled, and confirmed deletion of cards. A missing `formslib.php` include found during the first create attempt was fixed and the journey was rerun successfully.
- Learner saw only study controls, with the answer concealed until reveal and four interval-bearing rating buttons.
- A Good answer was persisted. Repeating UUID `73559997-f85d-4eca-80ac-a617a1524d05` returned the idempotent success path; database verification showed one history row and one session counter.
- At a 375-pixel viewport, `innerWidth`, document width, and body width were all 375 pixels and rating controls remained within the viewport.
- Learner requests to management, card editing, and reports were denied. Start/finish by GET or without a sesskey were blocked.
- The second learner could not open the first learner's session.
- Teacher reports showed aggregate learner data without card answers.
- During Marketplace screenshot preparation, developer debugging exposed missing optional name fields in the learner-report query. The query was corrected to use Moodle's `core_user\fields` API, a regression test was added, both full PHPUnit suites passed, and the corrected report was captured successfully.

### Moodle 4.5

- A learner started a session, revealed an answer, selected Easy, and finished; `Session finished.` was observed.

The development sites used `DEBUG_DEVELOPER`, so some denied requests returned HTTP 500 exception pages. This is development error rendering, not evidence of an authorization bypass. Production debugging recommendations remain mandatory.

**Pending usability check:** a physical keyboard Enter-key test could not be completed because the automation panel became hidden/frozen. Keyboard-only navigation and screen-reader behaviour therefore remain unverified; no formal accessibility approval is claimed.

## Read-path microbenchmark

Fixture per environment: **400 cards, 100 users, 40,000 states, and 120,000 review logs**. Each operation had five warmups followed by 25 measured iterations. Values below are milliseconds; query counts are per run.

| Operation | Moodle | Median | p95 | Maximum | Queries |
|---|---:|---:|---:|---:|---:|
| Next card | 5.3 | 18.384 | 20.977 | 21.940 | 3 |
| Student dashboard | 5.3 | 7.567 | 10.166 | 10.704 | 13 |
| Teacher report page 1 | 5.3 | 210.530 | 218.143 | 219.471 | 2 |
| Teacher report page 2 | 5.3 | 213.539 | 233.112 | 297.241 | 2 |
| Next card | 4.5 | 18.093 | 19.482 | 21.823 | 3 |
| Student dashboard | 4.5 | 6.802 | 8.694 | 9.149 | 13 |
| Teacher report page 1 | 4.5 | 227.639 | 251.623 | 290.295 | 2 |
| Teacher report page 2 | 4.5 | 225.669 | 238.047 | 240.075 | 2 |

Peak process memory reported by the fixture was 10 MB on Moodle 5.3 and 8 MB on Moodle 4.5. These are local read-path microbenchmarks, **not** production SLAs, full-page measurements, write/concurrency tests, or capacity guarantees.

## Database and environment limitations

- Automated integration tests, including transaction and record-locking paths, passed on MariaDB, MySQL and PostgreSQL. No production concurrency or lock-contention test was performed; SQL Server remains unverified.
- An initial attempt with PostgreSQL 16.16 was rejected by Moodle 5.3.2's own environment check, which requires PostgreSQL 17 or later. The runtime was replaced with PostgreSQL 17.12 before the passing test run; this was not a plugin failure.
- No multi-browser device lab, screen-reader audit, independent penetration test, or production load test was performed.
- The local PHP error log contained existing core LTI/OAuth2 `openssl_pkey_export()` warnings, including `mod/lti/upgradelib.php:52` and `oauth2/setup.php:57`; no Recallify path was found in those warnings.
- Development tool deprecations and Windows cleanup/path issues were environment/tooling limitations, not counted as plugin test passes.

## Marketplace screenshots

Four original PNG captures were produced in isolated headless Chrome at 1440 × 1000 pixels: card management, revealed study session, learner dashboard and teacher report. Each image was visually reviewed. The initial teacher-report capture exposed the name-field defect described above and was replaced after correction; it is not included in the package. Final images contain only fictional users, original demonstration cards and invalid example email addresses, with no credentials or session tokens.

The originals remain in `docs/screenshots`. Four Marketplace derivatives were cropped to the already reviewed functional areas, resized to 480 pixels wide with Lanczos resampling and visually verified after generation. They are stored separately in `docs/screenshots/marketplace`; the originals were not overwritten.

## Distribution package verification

- Both distribution ZIPs contain one root directory, `recallify`, and no Moodle core, runtime, development tool, credential, or environment script. The full GitHub package includes `lang/en` and `lang/pt_br`; the Marketplace package includes `lang/en` only.
- ZIP CRC verification passed and every extracted file matched the selected source files by SHA-256. Final file counts, sizes and checksums are recorded in each package's adjacent manifest and `.sha256` file.
- The extracted full and Marketplace packages passed Moodle Plugin CI structure validation.
- The extracted directory was installed at `public/mod/recallify` on Moodle 5.3 and `mod/recallify` on Moodle 4.5. Both CLI upgrade checks completed successfully and reported that no further upgrade was required because the same release was already installed.
- The final SHA-256 and byte size are supplied alongside the ZIP in `package-manifest.json` and the `.sha256` file; a checksum is intentionally not embedded in the package it identifies.

## Intellectual-property review

Application code, templates, styles, icon, examples, tests, and documentation were authored for this project. No third-party runtime dependency is bundled. Anki was used only as a reference for publicly described capabilities and licence metadata; no source, translation, protocol, visual asset, or scheduling compatibility was copied or claimed. See `docs/LEGAL.md`.

This review reduces provenance risk but does not guarantee absence of all third-party claims and does not replace legal advice. Marketplace and commercial terms must be rechecked by the publisher before submission.
