# Changelog

## 0.2.2 (2026-12-14)

### Features

* Export C# code samples, SERP records and LicenseeUpdate
* Add the SERP Canada record and the serp key dataset flag

## 0.2.1 (2026-12-11)

### Bug Fixes

* Unset Management Key, MissingApiKey and PHP setup guide fixes

## 0.2.0 (2026-12-08)

### Features

* Release as 0.2.0, the version the Symfony bundle and Laravel package require

## 0.1.6 (2026-12-04)

### Features

* Require PHP 8.3 (merge on or after 2026-12-31)

## 0.1.5 (2026-12-04)

### Bug Fixes

* Export the SDK audit spec fixes

## 0.1.4 (2026-12-03)

### Bug Fixes

* Regenerate from the spec, UK suggestion first in hits
* Throw MissingHttpClient, naming a client to install, when no HTTP client is found
* SDK audit 2026-12-02 PHP findings

## 0.1.3 (2026-11-30)

### Bug Fixes

* Read a number sent for a text field as text, and keep a fractional number sent for a whole-number field as sent
* Read a response without throwing when a field is missing, null or of another type

## 0.1.2 (2026-11-26)

### Features

* Take the licensee list starting_after as a string
* Emit the PHP endpoint pages and check the examples inventory
* Emit the PHP operation methods, Params and test enum from the model
* Emit the PHP response and type classes
* Emit the PHP test fixtures
* One shared fixture set per brand for every SDK
* Shared SDK groundwork: fixtures, reserved names, clash check, release-age floor

### Bug Fixes

* Make emit write the shared spec fixtures and gate them

## 0.1.1 (2026-11-23)

### Bug Fixes

* Publish valid Composer license metadata

## 0.1.0 (2026-11-23)

### Features

* Initial release
