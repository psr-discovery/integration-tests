# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

The integration tests of the [PSR Discovery](https://github.com/psr-discovery) suite. A scenario installs the suite next to a real framework or library, in a throwaway Composer project, and checks what `PsrDiscovery\Discover` returns there. The ten suite repositories each test their own code against one implementation at a time; this one tests the released (or checked-out) packages together, inside an application.

This is not a package. It is not on Packagist, has no releases and no CHANGELOG, and its branch is `main`. The suite's code lives in the sibling repositories; nothing here is required by them.

## Commands

```bash
bin/integrate list                 # scenarios, their PHP ranges and what they require
bin/integrate run                  # everything the current PHP can run
bin/integrate run laravel-12       # one version; also a scenario name or a pattern such as 'laravel-1*'
bin/integrate run --jobs=4         # in parallel (composer integrate does this)
bin/integrate run --local          # against the suite checkouts in the parent directory
bin/integrate run --override=DIR   # against one checkout; repeatable
bin/integrate run slim --record    # print what was discovered as scenario code, compare nothing
bin/integrate outdated             # newest releases the registries or the scenarios do not cover, and abandoned candidates
bin/canary COPY WORK               # prove the runner fails: COPY is a copy of http-client-implementations
composer install                   # only for php-cs-fixer
composer phpcs                     # dry run; composer phpcs:fix applies
```

- A run uses the PHP that started it. Covering 8.2 to 8.6 means five runs: `mise exec php@8.4 -- bin/integrate run --jobs=6`. `mise.toml` pins 8.2.
- Exit code 0 when all passed, 1 when one failed or nothing ran, 2 for a usage error: an unknown command or option, or a name that matches no scenario.
- Installs go to `.work/<id>/` (gitignored) and are reused. A failure leaves `install.log`, `check.log` and `server.log` there, with the generated `composer.json`.
- There is no unit test suite for the runner. After changing it, run the scenarios, then prove it can fail with `bin/canary`: it renames the `symfony/http-client` candidate in a copy of `http-client-implementations`, runs `symfony-http-client` against the copy, and requires exit code 1 and the line that names the missing client. CI runs it as the `Canary` job. It edits the registry file and puts it back, so give it a copy, not the sibling checkout.
- Needs Composer 2.10 or newer, for the `policy` config block.

## Architecture

Two processes, and no shared autoloader between them.

The runner (`bin/integrate`, `src/`) has no dependencies and no Composer autoloader: `bin/integrate` requires the eleven files of `src/` by hand. `Cli` parses the command, `Scenarios` turns `scenarios/*.php` into `Cell` objects (one per scenario version), and `Runner` takes each cell through `Project` (writes `composer.json`, runs `composer update`), `EchoServer` (a `php -S` server on a free local port that answers every request with a JSON description of it) and the check process. `--jobs` starts child `bin/integrate run <id> --quiet --report=<file>` processes and reads their reports back.

The check process is `runtime/check.php`, started with the application's directory. It loads the application's `vendor/autoload.php`, so everything in `runtime/` and `apps/` runs inside the application and can only rely on what that application installed, plus `src/Suite.php`, which it requires for the constants. It reads `check-input.json`, writes `check-output.json`, and the runner compares that output with the cell's expectations in `Result::failures()`. A check process that exits non-zero or writes no output fails the cell at the `check` stage.

What the check process does, in order: registers a handler that records deprecations and warnings raised from files of the suite, swallows other deprecations and leaves other warnings to PHP; verifies overridden packages are installed at `Suite::OVERRIDE_VERSION` and from the directory the runner was given; runs the cell's `bootstrap`; calls the thirteen `Discover` methods and their plural forms; builds every listed candidate that `candidates()` of the registry can build and runs `Exercises` on it; runs the cell's `app`.

Things that follow from this design:

- `expect` is exact: the class of what each method returns, and `null` for every method not named. A registry change that alters what an application gets fails here on purpose, and the scenario is then updated deliberately. `listed` is a lower bound, since frameworks add dependencies over time.
- A candidate can be listed and not built. `allCandidates()` in the registries includes implementations that need configuration (`symfony/cache`, `monolog/monolog`, `illuminate/log` and others). So Laravel discovering no logger and Symfony no cache is the suite's design, not a failure.
- Deprecations and warnings are attributed by file path, and a path-repository install is a symlink, so the handler compares against the real path of each installed suite package. A warning silenced with `@` is not recorded.
- A singular method is called inside a `try` and its plural form after it, so an exception from one is not reported as the other's. Nothing checks `singleton: true`: the unit tests of the core hold that, and it does not depend on the application.
- `Project` installs with `--no-plugins --no-scripts` and `allow-plugins: false`. Packages with custom installers (TYPO3, Drupal, WordPress core) land in `vendor/` and no framework scaffolding runs. `policy.advisories.block: false` is there because the old framework majors have known advisories and Composer would otherwise refuse them.
- `Runner` runs `composer update` a second time when the first attempt fails, unless it timed out. With `--jobs` the `composer update` processes share Composer's cache, and Composer's `Filesystem::ensureDirectoryExists()` checks `is_dir()` and then `file_exists()`: when another process creates the directory between the two calls, it throws `exists and is not a directory`. CI starts every job with an empty cache, so that is where it shows. A cell that needed the second attempt says so in its line and in the job summary, `install.log` holds both attempts, and an install that fails twice fails the cell. `outdated` installs one cell and does not retry.
- An override is a Composer path repository with `options.versions` set to 1.999.0. That version is stable and satisfies every `^1` constraint, and a path repository is canonical, so Packagist is not asked for that package. The git state of the checkout does not matter. Composer does not relink a path package whose version and reference are unchanged, and every override has the same version, so `options` also carries the directory with `reference: config`: the reference is then a hash that changes with the directory, and a work directory that last ran against another checkout is relinked. `symlink: true` keeps Composer from falling back to a copy.
- `bin/integrate outdated` installs the `bare` cell and runs `runtime/outdated.php` inside it. That script reads `allCandidates()` of every registry and, from the runner, the framework of every scenario version, which is the first package of the version's own `require`. It asks Packagist for each package once, and a candidate that Packagist marks as abandoned is a finding too. `Outdated::ACCEPTED` names the ranges that are narrow on purpose, as `owner: package`: `httpRequestFactory(): typo3/cms-core`, because from version 12 TYPO3's request factory needs a constructor argument and the registry stops at 11, and `cache-ranges: cache/array-adapter`, `cache-ranges: tedivm/stash`, `clock-ranges: lendable/clock` and `clock-ranges: nesbot/carbon`, because those scenarios install old releases only. An entry that no longer applies is reported, so the list cannot go stale. `Outdated::ABANDONED` names the abandoned candidates that stay listed, by package, and works the same way. It holds `laminas/laminas-log` and `php-http/guzzle6-adapter`: the registries dropped both in December 2026, and `outdated` reads the released registries, which list them until the next release of `log-implementations` and `http-client-implementations`. After those releases the two entries are reported as stale and come out.

## Scenarios

The README documents the scenario format. What is not obvious from the files:

- A cell's `php` range is where it installs and passes, found by running it. Leave the upper bound `null` unless a version is known to fail, so a new PHP version is picked up without touching every file. The bounds that exist, and why:
    - `cakephp-4`, `drupal-9` and `joomla-3` stop at PHP 8.3: they need `laminas/laminas-diactoros` 2 (Drupal 9 a fork of it), which does.
    - `laravel-13`, `drupal-11`, `joomla-4`, `silverstripe-6` and `clock-ranges-nexus-1` start at 8.3; `symfony-8` and every Tempest cell at 8.4; `drupal-12` and the Tempest 3 cells at 8.5.
    - `tempest-3`, `tempest-3-first` and `tempest-all-3` run on 8.5 only: `tempest/framework` 3 needs 8.5, and the `nette/php-generator` release it pins excludes 8.6. The components of Tempest 3 install on 8.6, so the `-3` cells of `tempest-http-client` and `tempest-components` have no upper bound.
    - `yii-3` stops at 8.5: `yiisoft/yii-runner-http`, `yiisoft/middleware-dispatcher` and others of its packages do.
    - `auth0-laravel-12` stops at 8.5: on 8.6 Laravel 12 throws on a deprecation in its session handlers as soon as the Auth0 guard opens the session. `laravel-12` itself does not boot the framework and passes there.
- `laravel` starts at 12. Releases 7 to 11 are end-of-life and were dropped from the registries in December 2026, and their cells left this repository first: CI here runs against the released packages, so a cell cannot expect the narrower range before the release, and the `Integration` job of the registry pull request fails while the cell exists.
- `slim-3` expects nothing to be discovered. It ships no PSR-17 factories the registries know, and that is its state, not a gap in the scenario.
- `neos-flow-7` expects the five factories of `neos/http-factories` that can be built without arguments, one class per method, and no server request factory, which that package is only listed for. Flow 7 installs `guzzlehttp/psr7` 1, which has no PSR-17 factory, so the last candidate of the registries is the only match. Flow 8 and 9 install the same package next to `guzzlehttp/psr7` 2 and get Guzzle's factory, which ranks first.
- `spiral` requires `spiral/nyholm-bridge` because `spiral/framework` does not resolve without a PSR-17 implementation.
- `silverstripe` has a bootstrap that pushes an empty config manifest; the Injector throws on any lookup without one.
- `wordpress-6` starts at WordPress 6.2, the first release that bundles Requests 2, which the adapter needs.
- `wordpress` replaces `rmccue/requests` so the adapter uses the copy WordPress bundles, and its bootstrap registers that copy's autoloader. WordPress itself is not booted.
- Tempest is the one framework that requires the suite itself. `tempest/http-client` requires the HTTP client and HTTP factory registries, and its `HttpClientDriverInitializer` passes `Discover::httpClient()`, `httpUriFactory()`, `httpRequestFactory()` and `httpStreamFactory()` to parameters that do not accept `null`, in every release from 1.0.0. Its `Testing\MockClient` calls `httpResponseFactory()` and `httpStreamFactory()`. Four scenarios hold that, and three of them share `apps/tempest.php`: the driver holds objects of the discovered classes, five requests with and without a body go through Tempest's client, and the mock client builds a response.
    - `tempest` sets `suite` to the two registries Tempest requires, so `psr-discovery/all` is not installed and the other six methods (cache, clock, container, event dispatcher, log, simple cache) are expected to throw `SupportPackageNotFoundException`. It installs the newest and the first release of each major.
    - `tempest-http-client` installs the component without the framework. The component requires no PSR-18 client, so on its own `Discover::httpClient()` returns `null` and Tempest fails with a `TypeError`. The cells add `symfony/http-client`, so Tempest's driver also runs on a client that is not Guzzle and on the Diactoros factories `tempest/http` brings.
    - `tempest-all` installs the framework next to the whole suite. `tempest/framework` replaces the components, so each plural method lists both names, and the clock is built by the candidate of `tempest/clock`, which matches first.
    - `tempest-components` installs `tempest/clock`, `tempest/log` and `tempest/container` on their own, at both ends of the ranges the registries accept. Tempest needs PHP 8.4, so no registry can require it for development, and these cells and `tempest-all` are the only place the builder of `tempest/clock` runs against the real classes.
    - `discovery`, `http-client-implementations` and `http-factory-implementations` run these four scenarios as a `Tempest` job that their `Required` check waits for. A change there that alters on purpose what these cells expect turns that job red, and the scenario can only follow once the change is released: such a change is merged past the check, deliberately.
- `priority` skips the use check for `cache/void-adapter`, which stores nothing by design. The skip is by package, so it covers the PSR-6 and the PSR-16 build of it.
- `mocks` skips the use check of the mock client, which answers from a queue and sends nothing. It installs Guzzle 7 or 8, whichever resolves: release 1.1 of the psr-mock packages accepts the `psr/http-message` 2 that the `guzzlehttp/psr7` 3 of Guzzle 8 requires.
- `symfony-http-client` must not gain `nyholm/psr7` or `php-http/discovery`. With either installed Symfony's client finds factories by itself, and the cell stops showing that the builder passed it the discovered ones.
- `auth0-php-8` runs the SDK on `symfony/http-client` with `nyholm/psr7`, and `auth0-php-9` on Guzzle 7 or 8, whichever resolves. The `auth0-laravel` cells keep SDK 8 on Guzzle.
- `http-factory-guzzle` requires `guzzlehttp/psr7` `^1.7`: next to release 2 or 3 the candidate of `guzzlehttp/psr7` ranks first, and the factories of `http-interop/http-factory-guzzle` are never returned. It is the only cell that builds those six classes. Until December 2026 it was `guzzle6` and installed Guzzle 6 behind `php-http/guzzle6-adapter`, which the registry dropped as abandoned.
- `typo3` 12 and later do not list `typo3/cms-core` as a request factory: the registry limits that candidate to version 11, whose constructor takes no arguments.
- `yii` requires what the `yiisoft/app` template requires, because Yii 3 has no framework package. `yiisoft/yii-http` comes first, so it is the package `outdated` follows. It discovers no logger: `yiisoft/log` is listed and not built, because a `Yiisoft\Log\Logger` built without arguments has no targets. The container is an empty `Yiisoft\Di\Container`, not the application's, as with every container the registries build.
- `cache-ranges` installs the four range terms of buildable cache candidates that nothing else installs: `^1.0` of `cache/array-adapter` and `cache/void-adapter`, and `^0.16` and `^0.17` of `tedivm/stash`. Those releases need `psr/cache` 1 or 2, and the dev install of `cache-implementations` resolves `psr/cache` 3 with the lowest versions as with the highest, so its tests build releases 2.0.0 and 3.0.0 of the adapters and 0.18.0 and 1.2.2 of Stash. `cache/apcu-adapter` `^1.0` is left out: its builder needs the APCu extension, and a listed candidate that cannot be built fails the cell. `simple-cache-implementations` builds the same adapters from the same classes and its dev install resolves the same releases, so the `php-cache-1` cell expects `simpleCache` next to `cache` and is the only place the `^1.0` term of that registry is built.
- `clock-ranges` installs the four range terms of buildable clock candidates that nothing else installs. `nesbot/carbon` `^2.69`: advisories cover every Carbon release up to 3.15.1, Composer refuses those everywhere else, and this repository turns that off, so the cell installs 2.73. The `laravel` 7 to 10 cells built that term until they were removed. `lendable/clock` `^3.0`: the dev install of `clock-implementations` resolves 2.2.0 with the lowest versions and a 4.x release with the highest. `okvpn/clock-lts` `^1.0`: it replaces `lcobucci/clock`, so it cannot be a dev dependency next to it. Composer reports a replaced package as installed, so in that cell the `lcobucci/clock` candidate matches first and builds the class the fork ships under the same name, and both packages are listed. `nexusphp/clock` `^1.0`: it needs PHP 8.3, so it cannot be a dev dependency of a registry whose suite runs on 8.2, and this cell is the only place its builder runs.
- The other clock term the registry's own suite never installs is built by framework cells. `symfony` 6, 7 and 8 install `symfony/symfony`, which replaces `symfony/clock`, so both are listed and the `symfony/clock` candidate is the one that matches.
- `laravel` installs Carbon 3 with the `symfony/clock` it requires and expects Carbon's clock, as `priority` does with four clocks installed: `nesbot/carbon` ranks above `symfony/clock` on purpose. `cakephp-5` gets the clock of `cakephp/chronos` 3, and `typo3` 12 and later the one of `symfony/clock`. `cakephp-4`, `symfony` 3 to 5 and `typo3-11` install releases older than the registry's ranges and expect none.

When adding a scenario: write `require`, run it with `--record` on the lowest and the highest PHP, read what it prints, and paste it. A framework that needs code before discovery works gets a `bootstrap` file in `apps/`; one that consumes the suite itself (Tempest, the Auth0 SDK) gets an `app` file that proves the framework ended up with the discovered object and can send a request with it.

## Continuous integration

- `.github/workflows/integration.yml` runs the scenarios on PHP 8.2 to 8.6, one job per PHP version with `--jobs=4`. Triggers: weekly schedule, manual dispatch (optional list of scenarios, and `repository` with `ref` to test one commit of a suite repository), and `workflow_call`. No step caches Composer's downloads: a cache saved by a pull request can be restored only by re-runs of that pull request, so it was almost never hit and filled the cache quota.
- Its `Schedule` job reads the state of `integration.yml` and `outdated.yml` in this repository and fails when one is not `active`. GitHub disables scheduled workflows after 60 days without repository activity and does not enable them again when commits resume; a disabled schedule cannot report itself, so the check runs on every pull request here and in the repositories that call the workflow. When the state cannot be read, the job warns and passes.
- `.github/workflows/outdated.yml` runs `bin/integrate outdated` weekly and on manual dispatch. A failure there means a registry range or a scenario has to follow a release, or that a candidate was abandoned.
- `.github/workflows/ci.yml` runs on pull requests and pushes to `main`: it calls `integration.yml`, runs `bin/canary` against a checkout of `http-client-implementations`, runs php-cs-fixer on PHP 8.2, `composer validate --strict` and `composer-normalize --dry-run`, and ends with the `Required` job the other repositories of the suite also have.
- Called with `repository` and `ref`, `integration.yml` checks out this repository's `main`, checks out that commit into `override/` and runs with `--override=override`. That is how a suite repository tests a pull request before release. The README has the caller job.
- `integration.yml` takes `scenarios` and `php`, a JSON list of PHP versions, to run a part of the matrix. The `Tempest` job of three suite repositories passes `tempest*` and PHP 8.4 to 8.6: no Tempest cell runs on 8.2 or 8.3, and a run in which nothing ran exits 1.
- Adding a PHP version means adding it to the default of the matrix in `integration.yml` and to the `php` list of the `Tempest` jobs. The scenarios follow by themselves unless one has to be capped.

## Conventions

php-cs-fixer formats `apps/`, `runtime/`, `scenarios/`, `src/` and `bin/integrate` with the suite's rules (`bin/canary` is a shell script): `declare(strict_types=1)`, `final` classes, Yoda comparisons, `! $x` spacing, static closures, trailing commas in multiline lists, class members sorted alphabetically within their visibility group. Run `composer phpcs:fix` instead of formatting by hand.

Commit subjects use `feat:`, `fix:`, `chore:` and `docs:`, as in the rest of the suite.
