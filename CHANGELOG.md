# Changelog

All notable changes to `mailspy` will be documented in this file.

## 0.7.0 - 2026-12-15

### What's Changed

* Add `queue` and `queue_connection` config options so MailSpy's queued logging work (the job that saves senders, recipients, content and tags, and `LogSentEmailListener`) can run on a queue of your choosing. Both default to `null`, which keeps the current behavior. Set them with `MAILSPY_QUEUE` / `MAILSPY_QUEUE_CONNECTION`, or add the keys to a previously published `config/mailspy.php`.

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.6.0...0.7.0

## 0.6.0 - 2026-01-19

### What's Changed

* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot\[bot\] in https://github.com/modernmcguire/mailspy/pull/9
* Bump aglipanci/laravel-pint-action from 2.4 to 2.6 by @dependabot\[bot\] in https://github.com/modernmcguire/mailspy/pull/11
* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot\[bot\] in https://github.com/modernmcguire/mailspy/pull/15

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.5.0...0.6.0

## 0.5.0 - 2025-02-25

Add ability to compress email contents

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.4.1...0.5.0

## 0.4.1 - 2025-02-25

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.4.0...0.4.1

## 0.4.0 - 2025-02-25

### What's Changed

* Added ability to set database connection for email models
* Bump dependabot/fetch-metadata from 1.6.0 to 2.2.0 by @dependabot in https://github.com/modernmcguire/mailspy/pull/6
* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/modernmcguire/mailspy/pull/8

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.3.0...0.4.0

## 0.3.0 - 2025-01-28

This release now logs cc and bcc addresses as well.

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.2.2...0.3.0

## 0.2.2 - 2024-04-16

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.3.1 to 2.4 by @dependabot in https://github.com/modernmcguire/mailspy/pull/4

### New Contributors

* @dependabot made their first contribution in https://github.com/modernmcguire/mailspy/pull/4

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.2.1...0.2.2

## 0.2.1 - 2024-04-11

### What's Changed

* Feature/tags by @braceyourself in https://github.com/modernmcguire/mailspy/pull/3

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.2.0...0.2.1

## 0.2.0 - 2024-04-10

### What's Changed

* Add tags feature by @braceyourself in https://github.com/modernmcguire/mailspy/pull/2

### New Contributors

* @braceyourself made their first contribution in https://github.com/modernmcguire/mailspy/pull/2

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.1.3...0.2.0

## 0.1.3 - 2024-02-29

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.1.2...0.1.3

## 0.1.2 - 2024-02-29

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.1.1...0.1.2

## 0.1.1 - 2024-02-29

**Full Changelog**: https://github.com/modernmcguire/mailspy/compare/0.1.0...0.1.1

## 0.1.0 - 2024-02-29

**Full Changelog**: https://github.com/modernmcguire/mailspy/commits/0.1.0
