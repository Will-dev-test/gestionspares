@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
])

@php
$maxWidthClass = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth] ?? 'sm:max-w-2xl';
@endphp

<template x-teleport="body">
    <div
        x-data="{
            show: @js($show),
            modalName: @js($name),
            open(event) {
                const detail = event.detail;
                const target = typeof detail === 'string' ? detail : (detail?.name ?? detail);
                if (target === this.modalName) {
                    this.show = true;
                }
            },
            close(event) {
                const detail = event.detail;
                const target = typeof detail === 'string' ? detail : (detail?.name ?? detail);
                if (target === this.modalName) {
                    this.show = false;
                }
            },
            focusables() {
                let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])';
                return [...$el.querySelectorAll(selector)].filter(el => ! el.hasAttribute('disabled'));
            },
            firstFocusable() { return this.focusables()[0]; },
            lastFocusable() { return this.focusables().slice(-1)[0]; },
            nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable(); },
            prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable(); },
            nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1); },
            prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) -1; },
        }"
        x-init="$watch('show', value => {
            document.body.classList.toggle('overflow-hidden', value);
            if (value && {{ $attributes->has('focusable') ? 'true' : 'false' }}) {
                setTimeout(() => firstFocusable()?.focus(), 100);
            }
        })"
        x-on:open-modal.window="open($event)"
        x-on:close-modal.window="close($event)"
        x-on:close.stop="show = false"
        x-on:keydown.escape.window="show = false"
        x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
        x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
        x-show="show"
        x-cloak
        class="fixed inset-0 z-[200] overflow-y-auto px-4 py-6 sm:px-0"
        role="dialog"
        aria-modal="true"
    >
        <div
            x-show="show"
            class="fixed inset-0 bg-gray-500/75"
            x-transition.opacity
            @click="show = false"
        ></div>

        <div
            x-show="show"
            class="relative mx-auto w-full {{ $maxWidthClass }} bg-white rounded-lg shadow-xl overflow-hidden"
            x-transition
            @click.stop
        >
            {{ $slot }}
        </div>
    </div>
</template>
