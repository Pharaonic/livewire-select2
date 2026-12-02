<?php

declare(strict_types=1);

use Illuminate\Support\ServiceProvider;
use Pharaonic\Livewire\Select2\Script;
use Pharaonic\Livewire\Select2\Select2ServiceProvider;

function translationsPath(): string
{
    return app('path.lang').'/vendor/select2';
}

it('ships English and Arabic messages with the same keys', function () {
    $english = require __DIR__.'/../../resources/lang/en/messages.php';
    $arabic = require __DIR__.'/../../resources/lang/ar/messages.php';

    expect(array_keys($arabic))->toBe(array_keys($english))
        ->and($english)->each->toBeString()->not->toBeEmpty()
        ->and($arabic)->each->toBeString()->not->toBeEmpty();
});

it('throws its messages in the current locale', function () {
    expect(fn () => Script::validate(['nonse' => 'x']))
        ->toThrow(InvalidArgumentException::class, 'Unknown @livewireSelect2Scripts option: nonse. The only option is "nonce".');

    app()->setLocale('ar');

    expect(fn () => Script::validate(['nonse' => 'x']))
        ->toThrow(InvalidArgumentException::class, 'خيار غير معروف في @livewireSelect2Scripts: nonse. الخيار الوحيد المتاح هو "nonce".');

    app()->setLocale('en');

    expect(fn () => Script::validate('nonce'))
        ->toThrow(InvalidArgumentException::class, 'The options of @livewireSelect2Scripts must be an array.');
});

it('lets the application override its messages', function () {
    $directory = translationsPath().'/en';

    if (! is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    file_put_contents($directory.'/messages.php', "<?php\n\nreturn ['nonce_not_string' => 'Custom nonce message.'];\n");

    try {
        expect(fn () => Script::validate(['nonce' => 123]))
            ->toThrow(InvalidArgumentException::class, 'Custom nonce message.');
    } finally {
        unlink($directory.'/messages.php');
        rmdir($directory);
        rmdir(dirname($directory));
        @rmdir(dirname($directory, 2));
        @rmdir(dirname($directory, 3));
    }
});

it('publishes the translations with the translation tags', function (string $tag) {
    expect(ServiceProvider::pathsToPublish(Select2ServiceProvider::class, $tag))
        ->toBe([realpath(__DIR__.'/../../src').'/../resources/lang' => translationsPath()]);
})->with(['pharaonic', 'pharaonic-translations', 'select2-translations']);
