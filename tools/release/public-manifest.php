<?php

declare(strict_types=1);

/**
 * Single source of truth for what enters public open-source repositories.
 *
 * Private development workspace (serixa-development) contains additional
 * internal notes, AI rules/skills, audits, validation fixtures, and
 * experimental/unapproved packages that must never be exported publicly.
 */
return [
    'public_root_files' => [
        '.editorconfig',
        '.gitattributes',
        '.gitignore',
        'CHANGELOG.md',
        'CODE_OF_CONDUCT.md',
        'CONTRIBUTING.md',
        'LICENSE',
        'README.md',
        'RELEASE_PROCESS.md',
        'SECURITY.md',
        'UPGRADE-2.0.md',
        'composer.json',
    ],

    'public_dirs' => [
        '.github',
        'framework',
        'packages/admin',
        'packages/auth-ui',
        'packages/calendar',
        'packages/charts',
        'packages/cli',
        'packages/devtools',
        'packages/forms',
        'packages/icons',
        'starters/admin',
        'starters/blog',
        'starters/crm',
        'website',
        'docs',
        'tools/css',
        'tools/release',
        'tools/scripts',
    ],

    'excluded_subpaths' => [
        '.git',
        '.phpunit.cache',
        '.php-cs-fixer.cache',
        '.wrangler',
        'vendor',
        'node_modules',
        'composer.lock',
        'docs/generated',
        'docs/knowledge',
        'docs/releases',
        'docs/dx-audit.md',
        'docs/framework-review.md',
        'docs/crm-framework-review.md',
        'docs/crm-starter-release-report.md',
        'docs/v1.0.0-production-audit.md',
        'docs/ecosystem-roadmap.md',
        'docs/RELEASE-CHECKLIST-v1.md',
        'website/build',
        'website/dist',
        'website/.wrangler',
        'starters/admin/build',
        'starters/blog/build',
        'starters/crm/build',
        'tools/css/node_modules',
    ],

    'forbidden_public_paths' => [
        '.agents',
        '.cursor',
        'AGENTS.md',
        'CLAUDE.md',
        'ROADMAP.md',
        'SERIXA_REPOSITORY_REVIEW.md',
        'SERIXA_PUBLIC_LAUNCH_REPORT.md',
        'SERIXA_POST_RELEASE_CHECKLIST.md',
        'validation',
        'playground',
        'docs/knowledge',
        'docs/releases',
        'docs/dx-audit.md',
        'docs/framework-review.md',
        'docs/crm-framework-review.md',
        'docs/crm-starter-release-report.md',
        'docs/v1.0.0-production-audit.md',
        'docs/ecosystem-roadmap.md',
        'docs/RELEASE-CHECKLIST-v1.md',
        'website/dist',
        'website/.wrangler',
        'starters/ecommerce',
        'starters/portfolio',
        'starters/docs',
        '.env',
        '.env.local',
    ],

    'approved_packages' => [
        'admin',
        'auth-ui',
        'calendar',
        'charts',
        'cli',
        'devtools',
        'forms',
        'icons',
    ],

    'approved_starters' => [
        'admin',
        'blog',
        'crm',
    ],
];
