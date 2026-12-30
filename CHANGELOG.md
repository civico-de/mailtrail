# Changelog

0.1.0 shipped before the release workflow existed and was never tagged; its changes are listed
under 0.1.1.

## [Unreleased]

## [0.3.1] - 2026-12-30

### Changed

- The manual lives in `docs/handbook/`. CiviCRM shows it with handbook 0.5.0 or newer.

### Fixed

- Recipient lists accept quoted names and folded headers. Deleted activities no longer count toward reminder limits.

### Security

- Long subjects are shortened before recording an activity so that the full subject stays out of database truncation logs.

## [0.3.0] - 2026-11-14

### Changed

- Requires CiviCRM 6.16 or newer.

## [0.2.1] - 2026-11-06

### Added

- A handbook in English and German, shown inside CiviCRM by the handbook extension and published
  at https://civico-de.github.io/mailtrail/.

### Fixed

- A mail is recorded only when one of its To addresses belongs to the contact. Scheduled reminders
  sent to alternate recipients and the on-behalf-of duplicate alert are no longer recorded on the
  contact they are about.
- Copies of case activities are no longer recorded twice; core already creates their Email
  activity.
- Mails sent by workflow, such as contribution receipts, carry the workflow's default template in
  `mailtrail.template_id`, so `Recorder::sentSince()` finds them.

## [0.2.0] - 2026-11-06

### Changed

- Licensed under AGPL-3.0-or-later.

## [0.1.1] - 2026-10-30

### Added

- Records every mail CiviCRM sends to a contact as an Email activity with subject, plain-text body
  and the originating message template.

### Changed

- Requires PHP 8.2 or later; 0.1.0 required 8.3.
- Releases are cut by the shared release workflow and published as a GitHub release with the
  extension archive and its checksum.

[Unreleased]: https://github.com/civico-de/mailtrail/compare/v0.3.1...HEAD
[0.3.1]: https://github.com/civico-de/mailtrail/compare/v0.3.0...v0.3.1
[0.3.0]: https://github.com/civico-de/mailtrail/compare/v0.2.1...v0.3.0
[0.2.1]: https://github.com/civico-de/mailtrail/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/civico-de/mailtrail/compare/v0.1.1...v0.2.0
[0.1.1]: https://github.com/civico-de/mailtrail/releases/tag/v0.1.1
