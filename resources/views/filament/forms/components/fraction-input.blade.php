@php
    use Illuminate\View\ComponentAttributeBag;

    $statePath = $getStatePath();
    $numeratorStatePath = $statePath . '.numerator';
    $denominatorStatePath = $statePath . '.denominator';
    $isDisabled = $isDisabled();
    $isRequired = $isRequired() && (! $isDisabled);
    $stateBinding = $applyStateBindingModifiers('wire:model');
    $hasError = $errors->has($statePath)
        || $errors->has($numeratorStatePath)
        || $errors->has($denominatorStatePath);
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <x-filament::input.wrapper
        :disabled="$isDisabled"
        :valid="! $hasError"
        :attributes="
            \Filament\Support\prepare_inherited_attributes($getExtraAttributeBag())
                ->class(['fi-fo-fraction-input'])
        "
    >
        <div class="flex w-full items-center">
            <x-filament::input
                type="number"
                inputmode="numeric"
                step="1"
                min="1"
                :disabled="$isDisabled"
                :required="$isRequired"
                placeholder="1"
                :attributes="
                    (new ComponentAttributeBag([
                        $stateBinding => $numeratorStatePath,
                        'id' => $getId() . '-numerator',
                        'aria-label' => 'Numerator',
                        ...$getAccessibilityAttributes(),
                    ]))->class(['text-center'])
                "
            />

            <span
                class="fi-input-wrp-label select-none px-2 text-gray-500 dark:text-gray-400"
                aria-hidden="true"
            >
                /
            </span>

            <x-filament::input
                type="number"
                inputmode="decimal"
                step="any"
                min="0"
                :disabled="$isDisabled"
                :required="$isRequired"
                placeholder="150"
                :attributes="
                    (new ComponentAttributeBag([
                        $stateBinding => $denominatorStatePath,
                        'id' => $getId() . '-denominator',
                        'aria-label' => 'Denominator',
                        ...$getAccessibilityAttributes(),
                    ]))->class(['text-center'])
                "
            />
        </div>
    </x-filament::input.wrapper>
</x-dynamic-component>
