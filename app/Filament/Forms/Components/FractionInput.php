<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;
use Illuminate\Support\Arr;

class FractionInput extends Field {
    protected string $view = 'filament.forms.components.fraction-input';

    protected string|Closure $numeratorAttribute = 'numerator';

    protected string|Closure $denominatorAttribute = 'denominator';

    protected function setUp(): void {
        parent::setUp();

        $this->afterStateHydrated(function (FractionInput $component): void {
            $state = $component->getState();

            if (is_array($state) && (array_key_exists('numerator', $state) || array_key_exists('denominator', $state))) {
                return;
            }

            $record = $component->getRecord();

            if ($record !== null) {
                $component->state([
                    'numerator' => $record->{$component->getNumeratorAttribute()},
                    'denominator' => $record->{$component->getDenominatorAttribute()},
                ]);

                return;
            }

            $component->state([
                'numerator' => data_get($component->getLivewire(), $component->getNumeratorStatePath()),
                'denominator' => data_get($component->getLivewire(), $component->getDenominatorStatePath()),
            ]);
        });

        $this->rule(function (FractionInput $component): Closure {
            return function (string $attribute, mixed $value, Closure $fail) use ($component): void {
                $numerator = is_array($value) ? ($value['numerator'] ?? null) : null;
                $denominator = is_array($value) ? ($value['denominator'] ?? null) : null;

                if (blank($numerator) && blank($denominator)) {
                    if ($component->isRequired()) {
                        $fail(__('validation.required', ['attribute' => $component->getValidationAttribute()]));
                    }

                    return;
                }

                if (blank($numerator) || blank($denominator)) {
                    $fail('Both the numerator and denominator are required.');

                    return;
                }

                if (filter_var($numerator, FILTER_VALIDATE_INT) === false || (int) $numerator < 1) {
                    $fail('The numerator must be an integer of at least 1.');

                    return;
                }

                if (! is_numeric($denominator) || (float) $denominator <= 0) {
                    $fail('The denominator must be a number greater than 0.');

                    return;
                }

                if (((int) $numerator / (float) $denominator) > 1) {
                    $fail('The drop rate must be less than or equal to 1.');
                }
            };
        });
    }

    public function numeratorAttribute(string|Closure $attribute): static {
        $this->numeratorAttribute = $attribute;

        return $this;
    }

    public function denominatorAttribute(string|Closure $attribute): static {
        $this->denominatorAttribute = $attribute;

        return $this;
    }

    public function getNumeratorAttribute(): string {
        return $this->evaluate($this->numeratorAttribute);
    }

    public function getDenominatorAttribute(): string {
        return $this->evaluate($this->denominatorAttribute);
    }

    public function getNumeratorStatePath(): string {
        return $this->getSiblingStatePath($this->getNumeratorAttribute());
    }

    public function getDenominatorStatePath(): string {
        return $this->getSiblingStatePath($this->getDenominatorAttribute());
    }

    /**
     * @param  array<string, mixed>  $state
     */
    public function dehydrateState(array &$state, bool $isDehydrated = true): void {
        if (! ($isDehydrated && $this->isDehydrated())) {
            parent::dehydrateState($state, $isDehydrated);

            return;
        }

        foreach ($this->getChildSchemas(withHidden: true) as $childSchema) {
            $childSchema->dehydrateState($state, $isDehydrated);
        }

        foreach ($this->getStateToDehydrate(Arr::get($state, $this->getStatePath())) as $key => $value) {
            Arr::set($state, $key, $value);
        }

        Arr::forget($state, $this->getStatePath());
    }

    /**
     * @return array<string, float|int|null>
     */
    public function getStateToDehydrate(mixed $state): array {
        $numerator = is_array($state) ? ($state['numerator'] ?? null) : null;
        $denominator = is_array($state) ? ($state['denominator'] ?? null) : null;

        return [
            $this->getNumeratorStatePath() => filled($numerator) ? (int) $numerator : null,
            $this->getDenominatorStatePath() => filled($denominator) ? (float) $denominator : null,
        ];
    }

    protected function getSiblingStatePath(string $attribute): string {
        $containerStatePath = $this->getContainer()->getStatePath();

        return filled($containerStatePath)
            ? "{$containerStatePath}.{$attribute}"
            : $attribute;
    }
}
