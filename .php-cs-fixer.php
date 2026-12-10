<?php

// The one PHP code style of the monorepo, as eslint.config.js is for the
// frontends. Every PHP project's format and format-fix tasks
// (.moon/tasks/php.yml) check their own share of these files, and the editor
// formats with it on save (.vscode/settings.json), all through
// .moon/scripts/php-cs-fixer.sh. Never override the rules on the command line.
//
// The finder takes every PHP file of the PHP projects, as the editor formats
// any file it saves: what CI checks is what the editor writes.
//
// What is left out is listed here rather than read from .gitignore
// (ignoreVCSIgnored): Symfony's Finder only reads the root .gitignore when .git
// is a directory, which it is in CI but not in a git worktree, and the root
// .gitignore ignores public/*, where the APIs' index.php is tracked.
$finder = (new PhpCsFixer\Finder())
    ->in([
        __DIR__.'/libs/php',
        __DIR__.'/projects/*/api',
    ])
    // Matched by name at any depth, as vendor/ is by default: the APIs' QA
    // tools and their vendor/, Symfony's cache, and the PHP SDKs' generated/
    // (libs/php/<api>-api-sdk), which JanePHP rewrites as a whole. Never add
    // `packages` here, it would also drop config/packages/.
    ->exclude(['generated', 'tools', 'var'])
    // Relative to each directory above: an API's packages/, a copy of libs/php
    // (copy-packages), and its secrets vault (secrets:set), where the prod
    // decryption key lives.
    ->notPath(['#^packages/#', '#^config/secrets/#']);

// Risky rules run only when named below: allowing them adds none of @Symfony:risky.
return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@Symfony' => true,
        // PHPUnit's static methods (assertions, createStub()) are called with self::, the
        // others with $this->. `newest` follows the APIs' PHPUnit (13), where the matchers
        // (once(), never()…) are instance methods, which the default target (10.0) would
        // still turn into self::.
        'php_unit_test_case_static_method_calls' => ['call_type' => 'self', 'target' => 'newest'],
    ])
    ->setFinder($finder)
    ->setParallelConfig(PhpCsFixer\Runner\Parallel\ParallelConfigFactory::detect());
