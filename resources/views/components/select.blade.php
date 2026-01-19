@props([
    'name' => null,
    'value' => null,
    'placeholder' => 'Select an option...',
    'options' => [],
    'error' => null,
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'searchable' => false
])

@php
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
    $hasError = !empty($errorMessage);
    
    $classes = collect([
        'block w-full rounded-xl border-0 py-3 px-4 pr-10',
        'text-slate-900 dark:text-slate-100',
        'shadow-sm ring-1 ring-inset transition-all duration-200',
        'focus:ring-2 focus:ring-offset-0',
        'bg-white dark:bg-slate-800',
        'disabled:bg-slate-50 dark:disabled:bg-slate-900/50',
        'disabled:text-slate-500 dark:disabled:text-slate-400',
        'disabled:ring-slate-200 dark:disabled:ring-slate-700',
        $hasError 
            ? 'ring-red-300 dark:ring-red-600 focus:ring-red-500 dark:focus:ring-red-400'
            : 'ring-slate-300 dark:ring-slate-600 focus:ring-indigo-500 dark:focus:ring-indigo-400'
    ])->filter()->implode(' ');

    $fieldId = $name ? 'field-' . $name : 'field-' . uniqid();
@endphp

@if($searchable)
    <!-- Searchable Select (Custom Dropdown) -->
    <div x-data="{
        open: false,
        search: '',
        selected: @js($value),
        selectedText: '',
        options: @js($options),
        filteredOptions() {
            if (!this.search) return this.options;
            return this.options.filter(option => 
                option.label.toLowerCase().includes(this.search.toLowerCase())
            );
        },
        selectOption(option) {
            this.selected = option.value;
            this.selectedText = option.label;
            this.search = '';
            this.open = false;
            this.$refs.hiddenInput.value = option.value;
            this.$refs.hiddenInput.dispatchEvent(new Event('change'));
        },
        init() {
            const selectedOption = this.options.find(option => option.value == this.selected);
            this.selectedText = selectedOption ? selectedOption.label : '';
        }
    }" class="relative">
        <button
            type="button"
            @click="open = !open"
            class="{{ $classes }} text-left cursor-pointer flex items-center justify-between"
            :class="{ 'ring-indigo-500 dark:ring-indigo-400': open }"
            {{ $disabled ? 'disabled' : '' }}
        >
            <span x-text="selectedText || '{{ $placeholder }}'" 
                  :class="!selectedText ? 'text-slate-400 dark:text-slate-500' : ''"
            ></span>
            <i class="fas fa-chevron-down h-4 w-4 text-slate-400 transition-transform duration-200"
               :class="{ 'rotate-180': open }"></i>
        </button>

        <input
            type="hidden"
            name="{{ $name }}"
            x-ref="hiddenInput"
            :value="selected"
            {{ $required ? 'required' : '' }}
        >

        <div
            x-show="open"
            @click.outside="open = false; search = ''"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            style="display: none;"
            class="absolute z-20 mt-2 w-full rounded-xl bg-white dark:bg-slate-800 shadow-lg ring-1 ring-slate-900/5 dark:ring-slate-100/5 max-h-64 overflow-hidden"
        >
            <!-- Search input -->
            <div class="p-2 border-b border-slate-100 dark:border-slate-700">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-slate-400"></i>
                    <input
                        type="text"
                        x-model="search"
                        class="w-full pl-9 pr-3 py-2 text-sm bg-slate-50 dark:bg-slate-700 border-0 rounded-lg focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-400 text-slate-900 dark:text-slate-100 placeholder:text-slate-400"
                        placeholder="Search options..."
                        @click.stop
                    >
                </div>
            </div>

            <!-- Options list -->
            <div class="py-2 max-h-48 overflow-y-auto">
                <template x-for="option in filteredOptions()" :key="option.value">
                    <button
                        type="button"
                        @click="selectOption(option)"
                        class="w-full px-4 py-2.5 text-left text-sm hover:bg-slate-50 dark:hover:bg-slate-700 flex items-center justify-between transition-colors duration-150"
                        :class="{
                            'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300': selected == option.value,
                            'text-slate-900 dark:text-slate-100': selected != option.value
                        }"
                    >
                        <span x-text="option.label"></span>
                        <i x-show="selected == option.value" class="fas fa-check h-4 w-4 text-indigo-500 dark:text-indigo-400"></i>
                    </button>
                </template>
                <div x-show="filteredOptions().length === 0" class="px-4 py-3 text-sm text-slate-500 dark:text-slate-400 text-center">
                    No options found
                </div>
            </div>
        </div>
    </div>
@else
    <!-- Standard Select -->
    <select
        {{ $attributes->merge([
            'name' => $name,
            'id' => $fieldId,
            'class' => $classes,
            'required' => $required,
            'disabled' => $disabled,
            'multiple' => $multiple
        ]) }}
    >
        @unless($multiple || $required)
            <option value="">{{ $placeholder }}</option>
        @endunless
        
        @foreach($options as $option)
            @if(is_array($option))
                <option 
                    value="{{ $option['value'] }}" 
                    {{ $value == $option['value'] ? 'selected' : '' }}
                    {{ isset($option['disabled']) && $option['disabled'] ? 'disabled' : '' }}
                >
                    {{ $option['label'] }}
                </option>
            @else
                <option value="{{ $option }}" {{ $value == $option ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endif
        @endforeach
    </select>
@endif