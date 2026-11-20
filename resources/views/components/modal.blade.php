@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl',
])

@php
    $maxWidthClass = match ($maxWidth) {
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        default => 'sm:max-w-2xl',
    };
@endphp

<dialog
    x-data="{
        show: @js($show),
        backdropDown: false,
        syncDialog(value) {
            const dialog = this.$refs.dialog;
            if (!dialog) return;

            if (value) {
                if (!dialog.open) {
                    dialog.showModal();
                    if ({{ $attributes->has('focusable') ? 'true' : 'false' }}) {
                        this.$nextTick(() => {
                            const target = dialog.querySelector('a[href], button:not([disabled]), input:not([type=hidden]):not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex=\'-1\'])');
                            target?.focus();
                        });
                    }
                }
            } else if (dialog.open) {
                dialog.close();
            }
        }
    }"
    x-ref="dialog"
    closedby="any"
    x-init="$watch('show', value => syncDialog(value)); if (show) { $nextTick(() => syncDialog(true)); }"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? (show = true, syncDialog(true)) : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? (show = false, syncDialog(false)) : null"
    x-on:close.stop="show = false"
    x-on:close="show = false"
    x-on:cancel.prevent="show = false"
    x-on:pointerdown="
        if ($event.target === $refs.dialog) {
            const r = $refs.dialog.getBoundingClientRect();
            backdropDown = $event.clientX < r.left || $event.clientX > r.right || $event.clientY < r.top || $event.clientY > r.bottom;
        } else {
            backdropDown = false;
        }
    "
    x-on:pointerup="
        if (!('closedBy' in HTMLDialogElement.prototype) && $event.target === $refs.dialog && backdropDown) {
            const r = $refs.dialog.getBoundingClientRect();
            if ($event.clientX < r.left || $event.clientX > r.right || $event.clientY < r.top || $event.clientY > r.bottom) {
                show = false;
            }
        }
        backdropDown = false;
    "
    class="m-auto w-full {{ $maxWidthClass }} max-w-[calc(100vw-2rem)] bg-transparent p-0 backdrop:bg-gray-900/60"
>
    <div class="bg-white rounded-lg overflow-hidden shadow-xl">
        {{ $slot }}
    </div>
</dialog>
