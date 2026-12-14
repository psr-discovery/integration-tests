**Small applications built on the frameworks and libraries the [PSR Discovery](https://github.com/psr-discovery) suite supports, used to check that discovery works inside them.**

Each package of the suite has unit tests that build every implementation it knows, one at a time. This repository asks what those tests cannot: with Laravel 12 installed, or Symfony 7, or the Auth0 SDK, does `Discover` return a working object, and is it the one we expect?

-   [Requirements](#requirements)
-   [Usage](#usage)
-   [What a run checks](#what-a-run-checks)
-   [Scenarios](#scenarios)
-   [Testing a checkout](#testing-a-checkout)
-   [Writing a scenario](#writing-a-scenario)
-   [Keeping up with releases](#keeping-up-with-releases)
-   [Continuous integration](#continuous-integration)

## Requirements

-   PHP 8.2+
-   Composer 2.10+

The runner has no dependencies. `composer install` is only needed for php-cs-fixer.

## Usage

```bash
bin/integrate list                      # every scenario and the PHP versions it runs on
bin/integrate run                       # every scenario the current PHP can run
bin/integrate run laravel               # every version of one scenario
bin/integrate run laravel-12 symfony-7  # single versions
bin/integrate run 'laravel-1*'          # a pattern
bin/integrate run --jobs=4              # four at a time
composer integrate                      # run --jobs=4
bin/integrate outdated                  # releases the registries and the scenarios do not cover, and abandoned candidates
```

A run uses the PHP that started it, and reports a scenario whose range leaves that PHP out as not run. To cover another version, start the run with it: `mise exec php@8.4 -- bin/integrate run`.

The exit code is 0 when every scenario passed, 1 when one failed or none ran, and 2 for a mistake on the command line, such as a name that matches no scenario.

Each scenario is installed into `.work/<scenario>` and kept there, so a second run only updates it. Its `install.log` and `check.log` are beside its `composer.json`. A `composer update` that fails is run once more, because installs that run side by side can trip over each other in Composer's cache. A scenario that passed on the second attempt says so, and its `install.log` holds both attempts.

## What a run checks

For each scenario the runner writes a `composer.json` that requires the framework and `psr-discovery/all`, installs it, and then, inside that application:

1. calls every `Discover` method and compares the class of what it returns with the one the scenario expects, including the methods expected to return `null`;
2. compares the packages each plural method (`Discover::httpClients()` and the others) lists with the ones the scenario expects to be there;
3. builds every installed implementation the registries can build, not only the first one, checks it against its PSR interface and uses it: a cache keeps an item, a simple cache keeps a value, a clock tells the time, a container reports a missing entry, a dispatcher returns its event, each of the six factories creates its object, a logger takes a record, and an HTTP client posts a request to a local server that echoes it back;
4. runs the scenario's own application code, where it has some;
5. fails if a file of the suite raised a deprecation or a warning.

Composer plugins and scripts are off during the install, so no code from an installed package runs until the checks load it.

## Scenarios

| Scenario        | Versions           | What it installs                                                                                                   |
| --------------- | ------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `bare`          |                    | The suite and nothing else. Every method returns `null` and none throws.                                           |
| `laravel`       | 12, 13             | `laravel/framework`. Releases 7 to 11 are end-of-life and no longer covered.                                       |
| `symfony`       | 3 to 8             | `symfony/symfony` and `nyholm/psr7`.                                                                               |
| `cakephp`       | 4, 5               | `cakephp/cakephp`.                                                                                                 |
| `typo3`         | 11 to 14           | `typo3/cms-core`.                                                                                                  |
| `drupal`        | 9 to 12            | `drupal/core`.                                                                                                     |
| `silverstripe`  | 4, 5, 6            | `silverstripe/framework`.                                                                                          |
| `neos-flow`     | 7, 8, 9            | `neos/flow`.                                                                                                       |
| `joomla`        | 3, 4               | The Joomla Framework's application, DI and HTTP packages. The Joomla CMS is not on Packagist.                      |
| `wordpress`     | 6, 7               | WordPress core, whose bundled Requests library is reached through `art4/requests-psr18-adapter`. WordPress is not booted. |
| `slim`          | 3, 4               | `slim/slim`, and for 4 the PSR-7, container and logger packages its skeleton uses.                                 |
| `mezzio`        | 3                  | `mezzio/mezzio` with Diactoros and the Laminas service manager.                                                    |
| `spiral`        | 3                  | `spiral/framework` and its Nyholm bridge.                                                                          |
| `yii`           | 3                  | The packages the Yii 3 application template requires.                                                              |
| `tempest`       | 1, 2, 3, each at its newest and its first release | `tempest/framework`, which requires two of the registries itself. Boots Tempest, checks that its HTTP driver holds the discovered client and factories, sends requests through its HTTP client and builds a response with its mock client. |
| `tempest-http-client` | 1, 2, 3      | `tempest/http-client` without the framework, on the Symfony HTTP client and the Diactoros factories, with the same checks. |
| `tempest-all`   | 1, 2, 3            | `tempest/framework` next to the whole suite: what a Tempest application gets from every method. |
| `tempest-components` |               | `tempest/clock`, `tempest/log` and `tempest/container` without the framework, at the ends of the ranges the registries accept. |
| `auth0-php`     | 8, 9               | `auth0/auth0-php`, configured without an HTTP client or factories, and sending a request through the SDK: 8 on the Symfony HTTP client and `nyholm/psr7`, 9 on Guzzle. |
| `auth0-laravel` | Laravel 12, 13     | `auth0/login` in a Laravel application. Boots it and handles a request that uses the Auth0 guard.                  |
| `http-factory-guzzle` |              | The factories of `http-interop/http-factory-guzzle` on `guzzlehttp/psr7` 1, which has none of its own.             |
| `symfony-http-client` |              | `symfony/http-client` with `guzzlehttp/psr7` as the only PSR-17 library, so the client works only with the factories discovery hands it. |
| `mocks`         |                    | `psr-mock/http` next to Guzzle. The mock client and factories come first wherever they offer an implementation.    |
| `priority`      |                    | Several implementations of every interface at once, to hold which of them wins.                                    |
| `cache-ranges`  | php-cache 1, Stash 0.16, 0.17 | The oldest releases the two cache registries accept: `cache/array-adapter` and `cache/void-adapter` 1, which both build, and `tedivm/stash` 0.16 and 0.17. |
| `clock-ranges`  | Carbon 2, Lendable 3, Nexus 1, okvpn 1 | The releases the clock registry accepts and its own tests never install: `nesbot/carbon` 2, which advisories keep out of every other install, `lendable/clock` 3, `nexusphp/clock`, which needs PHP 8.3, and `okvpn/clock-lts`, which replaces `lcobucci/clock`. |
| `optimized`     |                    | Laravel 12 installed with `--no-dev --classmap-authoritative`, to hold discovery under an authoritative class map. |

Some versions run on part of the PHP range, because the framework or one of its dependencies does. `bin/integrate list` shows the range of each.

## Testing a checkout

A run installs the released packages from Packagist. To test code that is not released yet:

```bash
bin/integrate run --local                                    # every suite package checked out beside this repository
bin/integrate run --local=/path/to/checkouts                 # or in another directory
bin/integrate run --override=../http-client-implementations  # one package; repeat the option for more
```

A checkout is installed as version 1.999.0 through a Composer path repository, whatever branch or commit it is on. The packages that are not overridden still come from Packagist. Each scenario checks that the overridden packages it installed are that version and come from that directory.

## Writing a scenario

A scenario is a file in `scenarios/` that returns an array:

```php
return [
    'description' => 'Slim, with the packages its application skeleton asks for.',
    'versions' => [
        '3' => ['require' => ['slim/slim' => '^3.0']],
        '4' => [
            'require' => ['slim/slim' => '^4.0', 'php-di/php-di' => '^7.0'],
            'expect' => ['container' => 'DI\Container'],
            'listed' => ['containers' => ['php-di/php-di']],
        ],
    ],
];
```

| Key           | Meaning                                                                                                                                                                                                                              |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `description` | One sentence.                                                                                                                                                                                                                        |
| `require`     | The packages the application requires next to the suite. The first package a version requires is the framework that version stands for.                                                                                             |
| `versions`    | Versions of the scenario, each an array of these same keys. `require`, `replace`, `expect`, `listed` and `skip` are merged into the scenario's entry by entry; any other key replaces it. Version `12` of `laravel` runs as `laravel-12`. |
| `php`         | `[lowest, highest]`, or `[lowest, null]` while no PHP version is too new. The default is `['8.2', null]`.                                                                                                                             |
| `suite`       | `'all'`, the default, requires `psr-discovery/all`. A list such as `['http-client', 'http-factory']` requires nothing: it names the registries the framework brings itself, and the methods of the others are expected to throw.     |
| `expect`      | The class each `Discover` method returns. A method left out, or set to `null`, is expected to return `null`. `httpFactories` stands for the six PSR-17 methods.                                                                      |
| `listed`      | The packages each plural method has to list. It may list more. `httpFactories` stands for the six PSR-17 methods.                                                                                                                   |
| `skip`        | Package and reason, for an implementation that can be built but not used the way the checks use it.                                                                                                                                  |
| `replace`     | Composer `replace` entries for the application.                                                                                                                                                                                      |
| `composer`    | Extra options for `composer update`.                                                                                                                                                                                                 |
| `bootstrap`   | A file returning `static function (array $context): void`, run after the autoloader and before discovery.                                                                                                                            |
| `app`         | A file returning `static function (Checks $checks, array $context): void`, run after the checks above.                                                                                                                               |

`$context` holds `project`, the directory of the application, and `url`, the address of the local echo server. For `app` it also holds `instances`, what each `Discover` method returned.

To fill in `expect` and `listed`, run the new scenario with `--record`:

```bash
bin/integrate run slim --record
```

It prints what was discovered as scenario code and compares nothing. Read it before pasting it: from then on it is what the suite is held to.

## Keeping up with releases

A run tells you that what is covered still works. `bin/integrate outdated` tells you what is not covered. It installs the suite, asks Packagist for the newest stable release of every package the registries list and of the framework of every scenario, and reports:

-   a package whose newest release is outside the range the registry accepts;
-   a package a registry lists that is not on Packagist;
-   a package a registry lists that Packagist marks as abandoned;
-   a framework whose newest release no version of its scenario installs.

The exit code is 1 when it reports something. `--local` and `--override` compare the ranges of a checkout. A range that is narrow on purpose is named in `Outdated::ACCEPTED`, and a candidate that stays listed although it is abandoned in `Outdated::ABANDONED`. An entry in either list that is no longer needed is reported too.

## Continuous integration

`.github/workflows/integration.yml` runs every scenario on PHP 8.2 to 8.6. It runs:

-   every week against the released packages, because a new release of a framework can break discovery without any change here;
-   on pull requests and pushes in this repository, through `ci.yml`;
-   by hand, against the released packages or, with `repository` and `ref`, against a commit of one suite repository;
-   from a repository of the suite, to test a pull request there before it is released:

```yaml
  integration:
    name: "Integration"
    if: github.event_name == 'pull_request'
    uses: psr-discovery/integration-tests/.github/workflows/integration.yml@main
    with:
      repository: ${{ github.event.pull_request.head.repo.full_name }}
      ref: ${{ github.event.pull_request.head.sha }}
```

The workflow also takes `scenarios`, a list of scenarios or patterns, and `php`, a JSON list of PHP versions. `discovery`, `http-client-implementations` and `http-factory-implementations` are the three packages Tempest installs, and they use both inputs for a second job, which their `Required` check waits for:

```yaml
  tempest:
    name: "Tempest"
    uses: psr-discovery/integration-tests/.github/workflows/integration.yml@main
    with:
      repository: ${{ github.event.pull_request.head.repo.full_name || github.repository }}
      ref: ${{ github.event.pull_request.head.sha || github.sha }}
      scenarios: "tempest*"
      php: '["8.4", "8.5", "8.6"]'
```

`php` leaves out the versions no Tempest release installs on: a run in which nothing ran fails.

A failed job uploads its report and the logs of every scenario as an artifact.

`.github/workflows/outdated.yml` runs `bin/integrate outdated` every week.

GitHub disables a scheduled workflow after 60 days without activity in its repository, and it stays disabled when commits resume. The `Schedule` job of `integration.yml` fails when either scheduled workflow is not active, in this repository and in every repository that calls it. Enable one again with `gh workflow enable integration.yml -R psr-discovery/integration-tests`.

`ci.yml` also runs `bin/canary`, which removes a candidate from a copy of `http-client-implementations` and requires the runner to fail on it. A runner that cannot fail would pass everything.
