# Document validation

Validate uploaded documents against the rules configured for their tenant.

## Run

Requires PHP 8.3 or later and Composer. Run from the repository root:

```sh
composer install
composer test
php examples/validate.php
```

`tenant-a` accepts the draft but rejects blank content. `tenant-b` rejects the same draft because it contains a prohibited word and lacks an author. `tenant-c` rejects it because it exceeds the 16-byte limit.

## Design notes

The rule provider selects rules by tenant ID. To add a check, implement `ValidationRule` and add it to the relevant tenant's configuration. The validator runs all selected rules so callers can see every error at once. An unknown tenant or an empty rule set is a configuration error, not a document rejection.

The size limit counts content bytes. A required metadata key can have a `null` value. The prohibited-word rule matches whole words regardless of case.
