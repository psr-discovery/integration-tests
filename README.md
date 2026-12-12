**Small applications built on the frameworks and libraries the [PSR Discovery](https://github.com/psr-discovery) suite supports, used to check that discovery works inside them.**

Each package of the suite has unit tests that build every implementation it knows, one at a time. This repository asks what those tests cannot: with Laravel 12 installed, or Symfony 7, or the Auth0 SDK, does `Discover` return a working object, and is it the one we expect?

-   [Requirements](#requirements)
-   [Usage](#usage)
-   [What a run checks](#what-a-run-checks)
-   [Scenarios](#scenarios)
-   [Testing a checkout](#testing-a-checkout)
-   [Writing a scenario](#writing-a-scenario)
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
```

A run uses the PHP that started it, and reports a scenario whose range leaves that PHP out as not run. To cover another version, start the run with it: `mise exec php@8.4 -- bin/integrate run`.

The exit code is 0 when every scenario passed, 1 when one failed or none ran, and 2 for a mistake on the command line.

Each scenario is installed into `.work/<scenario>` and kept there, so a second run only updates it. Its `install.log` and `check.log` are beside its `composer.json`.

## What a run checks

For each scenario the runner writes a `composer.json` that requires the framework and `psr-discovery/all`, installs it, and then, inside that application:

1. calls every `Discover` method and compares the class of what it returns with the one the scenario expects, including the methods expected to return `null`;
2. compares the packages each plural method (`Discover::httpClients()` and the others) lists with the ones the scenario expects to be there;
3. builds every installed implementation the registries can build, not only the first one, checks it against its PSR interface and uses it: a cache keeps an item, a container reports a missing entry, a dispatcher returns its event, each factory creates its object, a logger takes a record, and an HTTP client posts a request to a local server that echoes it back;
4. runs the scenario's own application code, where it has some;
5. fails if a file of the suite raised a deprecation.

Composer plugins and scripts are off during the install, so no code from an installed package runs until the checks load it.

## Scenarios

| Scenario        | Versions           | What it installs                                                                                                   |
| --------------- | ------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `bare`          |                    | The suite and nothing else. Every method returns `null` and none throws.                                           |
| `laravel`       | 7 to 13            | `laravel/framework`, with Guzzle where the application skeleton of that version required it.                       |
| `symfony`       | 3 to 8             | `symfony/symfony` and `nyholm/psr7`.                                                                               |
| `cakephp`       | 4, 5               | `cakephp/cakephp`.                                                                                                 |
| `typo3`         | 11 to 14           | `typo3/cms-core`.                                                                                                  |
| `drupal`        | 9, 10, 11          | `drupal/core`.                                                                                                     |
| `silverstripe`  | 4, 5, 6            | `silverstripe/framework`.                                                                                          |
| `neos-flow`     | 7, 8, 9            | `neos/flow`.                                                                                                       |
| `joomla`        | 3, 4               | The Joomla Framework's application, DI and HTTP packages. The Joomla CMS is not on Packagist.                      |
| `wordpress`     | 6, 7               | WordPress core, whose bundled Requests library is reached through `art4/requests-psr18-adapter`. WordPress is not booted. |
| `slim`          | 3, 4               | `slim/slim`, and for 4 the PSR-7, container and logger packages its skeleton uses.                                 |
| `mezzio`        | 3                  | `mezzio/mezzio` with Diactoros and the Laminas service manager.                                                    |
| `spiral`        | 3                  | `spiral/framework` and its Nyholm bridge.                                                                          |
| `tempest`       | 1, 2, 3            | `tempest/framework`, which requires two of the registries itself. Boots Tempest and sends a request through its HTTP client. |
| `auth0-php`     | 8, 9               | `auth0/auth0-php`, configured without an HTTP client or factories. Sends a request through the SDK.                |
| `auth0-laravel` | Laravel 11, 12, 13 | `auth0/login` in a Laravel application. Boots it and handles a request that uses the Auth0 guard.                  |
| `guzzle6`       |                    | Guzzle 6 behind `php-http/guzzle6-adapter`.                                                                        |
| `priority`      |                    | Several implementations of every interface at once, to hold the order they are tried in.                           |
| `optimized`     |                    | Laravel 12 installed with `--no-dev --classmap-authoritative`.                                                     |

Some versions run on part of the PHP range, because the framework or one of its dependencies does. `bin/integrate list` shows the range of each.

## Testing a checkout

A run installs the released packages from Packagist. To test code that is not released yet:

```bash
bin/integrate run --local                                    # every suite package checked out beside this repository
bin/integrate run --local=/path/to/checkouts                 # or in another directory
bin/integrate run --override=../http-client-implementations  # one package; repeat the option for more
```

A checkout is installed as version 1.999.0 through a Composer path repository, whatever branch or commit it is on. The packages that are not overridden still come from Packagist. Each scenario checks that the overridden packages it installed are that version.

## Writing a scenario

A scenario is a file in `scenarios/` that returns an array:

```php
return [
    'description' => 'Slim, with the packages its application skeleton asks for.',
    'versions' => [
        '3' => ['require' => ['slim/slim' => '^3.0'}},
        '4' => [
            'require' => ['slim/slim' => '^4.0', 'php-di/php-di' => '^7.0'],
            'expect' => ['container' => 'DI\Container'],
            'listed' => ['containers' => ['php-di/php-di'}},
        ],
    ],
];
```

| Key           | Meaning                                                                                                                                                                                                                              |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `description` | One sentence.                                                                                                                                                                                                                        |
| `require`     | The packages the application requires next to the suite.                                                                                                                                                                             |
| `versions`    | Versions of the scenario, each an array of these same keys. `require`, `replace`, `expect`, `listed` and `skip` are merged into the scenario's entry by entry; any other key replaces it. Version `12` of `laravel` runs as `laravel-12`. |
| `php`         | `[lowest, highest]`, or `[lowest, null]` while no PHP version is too new. The default is `['8.2', null]`.                                                                                                                             |
| `suite`       | `'all'`, the default, requires `psr-discovery/all`. A list such as `['http-client', 'http-factory']` requires nothing: it names the registries the framework brings itself, and the methods of the others are expected to throw.     |
| `expect`      | The class each `Discover` method returns. A method left out, or set to `null`, is expected to return `null`. `httpFactories` stands for the five PSR-17 methods.                                                                      |
| `listed`      | The packages each plural method has to list. It may list more. `httpFactories` stands for the five PSR-17 methods.                                                                                                                   |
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

## Continuous integration

`.github/workflows/integration.yml` runs every scenario on PHP 8.2 to 8.6. It runs:

-   every week against the released packages, because a new release of a framework can break discovery without any change here;
-   on pull requests and pushes in this repository, through `ci.yml`;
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

A failed job uploads its report and the logs of every scenario as an artifact.
