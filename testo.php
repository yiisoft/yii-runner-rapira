<?php

declare(strict_types=1);

use Testo\Application\Config\ApplicationConfig;
use Testo\Application\Config\Plugin\SuitePlugins;
use Testo\Application\Config\SuiteConfig;
use Rapira\Sdk\Testing\Testo\RunRapiraPlugin;

$projectRoot = __DIR__;
$isWindows = \DIRECTORY_SEPARATOR === '\\';
$appDirectory = $projectRoot . '/tests/Acceptance/App';
// Keep bundled PHP libraries and binaries from different Rapira releases separate.
$rapiraVersion = '0.11';
$rapiraBinary = $projectRoot . "/runtime/bin/$rapiraVersion/rapira" . ($isWindows ? '.exe' : '');

return new ApplicationConfig(
    src: ['src'],
    suites: [
        new SuiteConfig(name: 'Unit', location: ['tests/Unit']),
        new SuiteConfig(name: 'Feature', location: ['tests/Feature']),
        new SuiteConfig(
            name: 'Acceptance',
            location: ['tests/Acceptance'],
            plugins: SuitePlugins::with(
                new RunRapiraPlugin(
                    binary: $rapiraBinary,
                    version: "^$rapiraVersion",
                    workingDirectory: $appDirectory,
                ),
            ),
        ),
    ],
);
