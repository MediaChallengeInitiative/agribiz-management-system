@props([
    'name' => null,
    'value' => null,
    'placeholder' => null,
    'rows' => 4,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'maxlength' => null,
    'resizable' => true
])

@php
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
    $hasError = !empty($errorMessage);
    
    $classes = collect([
        'block w-full rounded-xl border-0 py-3 px-4',
        'text-slate-900 dark:text-slate-100',
        'shadow-sm ring-1 ring-inset transition-all duration-200',
        'focus:ring-2 focus:ring-offset-0',
        'bg-white dark:bg-slate-800',
        'placeholder:text-slate-400 dark:placeholder:text-slate-500',
        'disabled:bg-slate-50 dark:disabled:bg-slate-900/50',
        'disabled:text-slate-500 dark:disabled:text-slate-400',
        'disabled:ring-slate-200 dark:disabled:ring-slate-700',
        $hasError 
            ? 'ring-red-300 dark:ring-red-600 focus:ring-red-500 dark:focus:ring-red-400'
            : 'ring-slate-300 dark:ring-slate-600 focus:ring-indigo-500 dark:focus:ring-indigo-400',
        $resizable ? 'resize-y' : 'resize-none'
    ])->filter()->implode(' ');

    $fieldId = $name ? 'field-' . $name : 'field-' . uniqid();
@endphp

<div x-data="{
    content: '{{ $value ?? '' }}',
    maxLength: {{ $maxlength ?: 'null' }},
    get remainingChars() {
        return this.maxLength ? this.maxLength - this.content.length : null;
    },
    get isNearLimit() {
        return this.maxLength && this.remainingChars <= 50;
    },
    get isAtLimit() {
        return this.maxLength && this.remainingChars <= 0;
    }
}" class="relative">
    <textarea
        {{ $attributes->merge([
            'name' => $name,
            'id' => $fieldId,
            'class' => $classes,
            'rows' => $rows,
            'required' => $required,
            'disabled' => $disabled,
            'placeholder' => $placeholder,
            'maxlength' => $maxlength
        ]) }}
        x-model="content"
        @if($maxlength)
            @input="if(content.length > maxLength) content = content.slice(0, maxLength)"
        @endif
    >{{ $value ?? old($name) }}</textarea>

    @if($maxlength)
        <!-- Character counter -->
        <div class="flex justify-end mt-1.5">
            <span 
                x-text="`${content.length}{{ $maxlength ? '/' . $maxlength : '' }}`"
                class="text-xs transition-colors duration-200"
                :class="{
                    'text-red-500 dark:text-red-400': isAtLimit,
                    'text-amber-500 dark:text-amber-400': isNearLimit && !isAtLimit,
                    'text-slate-500 dark:text-slate-400': !isNearLimit
                }"
            ></span>
        </div>
    @endif

    <!-- Auto-resize functionality -->
    @if($resizable)
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('autoResize', () => ({
                    init() {
                        this.$nextTick(() => {
                            this.autoResize();
                            this.$watch('content', () => this.autoResize());
                        });
                    },
                    autoResize() {
                        const textarea = this.$refs.textarea;
                        if (textarea) {
                            textarea.style.height = 'auto';
                            textarea.style.height = textarea.scrollHeight + 'px';
                        }
                    }
                }));
            });
        </script>
    @endif
</div>