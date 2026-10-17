<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
 // ->use(RefreshDatabase::class)
    ->in('Feature', 'Browser');

pest()->browser()->timeout(15_000);

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Set Filament resource form state through Livewire (used for non-native selects).
 *
 * @param  array<string, mixed>  $data
 */
function setFilamentFormState(mixed $page, array $data): mixed {
    $payload = json_encode($data, JSON_THROW_ON_ERROR);

    return $page->script(<<<JS
        (() => {
            const component = [...document.querySelectorAll('[wire\\\\:id]')]
                .map((el) => window.Livewire.find(el.getAttribute('wire:id')))
                .find((candidate) => {
                    if (! candidate || typeof candidate.get !== 'function') {
                        return false;
                    }

                    const data = candidate.get('data');

                    return data !== null
                        && typeof data === 'object'
                        && ! Array.isArray(data)
                        && Object.prototype.hasOwnProperty.call(data, 'name');
                });

            if (! component) {
                throw new Error('No Filament page Livewire component with form state was found.');
            }

            const data = {$payload};

            Object.entries(data).forEach(([key, value]) => {
                component.set('data.' + key, value);
            });

            return true;
        })()
    JS);
}
