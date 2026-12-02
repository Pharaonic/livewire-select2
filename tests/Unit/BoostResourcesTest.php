<?php

declare(strict_types=1);

const BOOST_ROOT = __DIR__.'/../../resources/boost';

it('ships a guideline that names the package and the skill', function () {
    $guideline = (string) file_get_contents(BOOST_ROOT.'/guidelines/core.blade.php');

    expect($guideline)->toContain('pharaonic/livewire-select2')
        ->and($guideline)->toContain('select2-development')
        ->and(substr_count($guideline, '@verbatim'))->toBe(substr_count($guideline, '@endverbatim'))
        ->and(substr_count($guideline, '<code-snippet'))->toBe(substr_count($guideline, '@verbatim'));
});

it('ships skills whose frontmatter matches their folder', function () {
    $skills = glob(BOOST_ROOT.'/skills/*/SKILL.md') ?: [];

    expect($skills)->not->toBe([]);

    foreach ($skills as $path) {
        $contents = (string) file_get_contents($path);

        expect(preg_match('/\A---\n(.*?)\n---\n/s', $contents, $match))->toBe(1);

        $fields = [];

        foreach (explode("\n", $match[1]) as $line) {
            if (preg_match('/^([a-z]+):\s*(.+)$/', $line, $field) === 1) {
                $fields[$field[1]] = $field[2];
            }
        }

        expect($fields['name'] ?? null)->toBe(basename(dirname($path)))
            ->and(trim($fields['description'] ?? ''))->not->toBe('');
    }
});

it('keeps the Boost resources in the Composer archive', function () {
    $attributes = (string) file_get_contents(__DIR__.'/../../.gitattributes');

    expect($attributes)->not->toMatch('#^/?resources(/boost)?\s+export-ignore#m');
});
