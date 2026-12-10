# Requirements baseline

Checked against official sources on 2026-12-10.

- Moodle 5.3 is the current LTS; Moodle 4.5 LTS remains in security support.
- Moodle 5.3 requires 64-bit PHP 8.3+, sodium, `max_input_vars >= 5000`, and MariaDB 11.4+ (or another supported database at its required version).
- Moodle 4.5 supports PHP 8.1–8.3; the plugin source therefore avoids syntax and APIs requiring PHP 8.2+.
- Moodle 5.1+ places web-accessible code below `public/`; installation docs distinguish this from the 4.5 layout.
- Marketplace submissions must support a maintained Moodle release and provide accurate licence, descriptions, source, issue and documentation metadata.
- Formal prechecks include PHP lint, coding style, JavaScript, CSS, PHPDoc, upgrade savepoints, third-party metadata, Grunt where applicable, and Mustache.
- Plugins storing personal data must describe, export, and delete it through the Privacy API.

Official references:

- https://moodledev.io/general/releases
- https://moodledev.io/general/releases/5.3
- https://moodledev.io/general/releases/4.5
- https://moodledev.io/general/community/plugincontribution/codeprechecks
- https://moodledev.io/general/community/plugincontribution/checklist
- https://moodle.atlassian.net/wiki/external/ODRhYjAyNTY4NDVmNGJlNjljN2ViMzkwYzdmYmIwMGI
- https://moodledev.io/general/license
- https://moodledev.io/docs/4.5/apis/subsystems/privacy
- https://moodledev.io/docs/5.3/apis/plugintypes/mod
- https://docs.moodle.org/en/Installation_quick_guide
- https://github.com/ankitects/anki/blob/main/LICENSE

The legacy Plugins Directory checklist is used only as supplemental engineering guidance where the current Marketplace documentation does not replace it. The current guideline link was identified, but its public Confluence response did not expose readable content during this review; the authenticated submission form was not inspected. Actual form fields and current policies must be confirmed at submission time. Marketplace approval and commercial terms remain publisher responsibilities and cannot be inferred from local tests.
