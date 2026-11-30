# Changelog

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
