@props([
    'name' => null,
    'accept' => null,
    'multiple' => false,
    'maxSize' => '10MB',
    'label' => 'Choose files',
    'description' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'preview' => true,
    'dragDrop' => true
])

@php
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
    $hasError = !empty($errorMessage);
    $fieldId = $name ? 'field-' . $name : 'field-' . uniqid();
@endphp

<div 
    x-data="{
        files: [],
        dragOver: false,
        handleFiles(fileList) {
            this.files = Array.from(fileList);
            if (this.$refs.input) {
                this.$refs.input.files = fileList;
            }
        },
        removeFile(index) {
            this.files.splice(index, 1);
            // Update input files (this is tricky with FileList, so we'll use a different approach in real implementation)
        },
        formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },
        getFileIcon(filename) {
            const ext = filename.split('.').pop().toLowerCase();
            const icons = {
                'pdf': 'fas fa-file-pdf text-red-500',
                'doc': 'fas fa-file-word text-blue-500',
                'docx': 'fas fa-file-word text-blue-500',
                'xls': 'fas fa-file-excel text-green-500',
                'xlsx': 'fas fa-file-excel text-green-500',
                'jpg': 'fas fa-file-image text-purple-500',
                'jpeg': 'fas fa-file-image text-purple-500',
                'png': 'fas fa-file-image text-purple-500',
                'gif': 'fas fa-file-image text-purple-500',
                'zip': 'fas fa-file-archive text-amber-500',
                'rar': 'fas fa-file-archive text-amber-500'
            };
            return icons[ext] || 'fas fa-file text-slate-500';
        }
    }"
    {{ $attributes->merge(['class' => 'w-full']) }}
>
    @if($dragDrop)
        <!-- Drag & Drop Area -->
        <div
            @dragover.prevent="dragOver = true"
            @dragleave.prevent="dragOver = false"
            @drop.prevent="dragOver = false; handleFiles($event.dataTransfer.files)"
            class="relative border-2 border-dashed rounded-2xl p-6 transition-colors duration-200"
            :class="dragOver 
                ? 'border-indigo-400 dark:border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20' 
                : '{{ $hasError ? 'border-red-300 dark:border-red-600' : 'border-slate-300 dark:border-slate-600' }} hover:border-indigo-400 dark:hover:border-indigo-500'"
        >
            <input
                type="file"
                id="{{ $fieldId }}"
                name="{{ $name }}"
                {{ $accept ? 'accept=' . $accept : '' }}
                {{ $multiple ? 'multiple' : '' }}
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                x-ref="input"
                @change="handleFiles($event.target.files)"
                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer {{ $disabled ? 'cursor-not-allowed' : '' }}"
            >
            
            <div class="text-center">
                <div class="mx-auto h-12 w-12 rounded-xl {{ $dragOver ? 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400' : 'bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-500' }} flex items-center justify-center transition-colors duration-200">
                    <i class="fas fa-cloud-upload-alt text-xl"></i>
                </div>
                
                <div class="mt-4">
                    <label for="{{ $fieldId }}" class="cursor-pointer">
                        <span class="mt-2 block text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {{ $label }}
                        </span>
                        <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">
                            or drag and drop
                        </span>
                    </label>
                </div>
                
                @if($description)
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                        {{ $description }}
                    </p>
                @endif
                
                <p class="mt-1 text-xs text-slate-400 dark:text-slate-500">
                    {{ $accept ? 'Accepted: ' . $accept : 'All file types' }} • Max size: {{ $maxSize }}
                </p>
            </div>
        </div>
    @else
        <!-- Standard File Input -->
        <label for="{{ $fieldId }}" class="block">
            <div class="flex items-center justify-center w-full h-32 border-2 border-dashed {{ $hasError ? 'border-red-300 dark:border-red-600' : 'border-slate-300 dark:border-slate-600' }} rounded-2xl cursor-pointer hover:border-indigo-400 dark:hover:border-indigo-500 transition-colors duration-200">
                <div class="space-y-2 text-center">
                    <i class="fas fa-upload text-2xl text-slate-400 dark:text-slate-500"></i>
                    <div class="text-sm">
                        <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $label }}</span>
                    </div>
                    @if($description)
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $description }}</p>
                    @endif
                </div>
            </div>
            
            <input
                type="file"
                id="{{ $fieldId }}"
                name="{{ $name }}"
                {{ $accept ? 'accept=' . $accept : '' }}
                {{ $multiple ? 'multiple' : '' }}
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                x-ref="input"
                @change="handleFiles($event.target.files)"
                class="sr-only"
            >
        </label>
    @endif

    <!-- File Preview -->
    @if($preview)
        <div x-show="files.length > 0" class="mt-4 space-y-2">
            <h4 class="text-sm font-medium text-slate-900 dark:text-slate-100">Selected Files</h4>
            <div class="space-y-2">
                <template x-for="(file, index) in files" :key="index">
                    <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-800 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <i :class="getFileIcon(file.name)" class="text-lg"></i>
                            <div>
                                <p class="text-sm font-medium text-slate-900 dark:text-slate-100" x-text="file.name"></p>
                                <p class="text-xs text-slate-500 dark:text-slate-400" x-text="formatFileSize(file.size)"></p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="removeFile(index)"
                            class="text-slate-400 hover:text-red-500 dark:hover:text-red-400 transition-colors duration-200"
                        >
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    @endif

    @if($hasError)
        <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
            <i class="fas fa-exclamation-circle mr-1.5"></i>
            {{ $errorMessage }}
        </p>
    @endif
</div>