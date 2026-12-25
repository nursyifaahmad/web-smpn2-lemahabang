@php
    $extraAttributeBag = $getExtraAttributeBag();
    $fieldWrapperView = $getFieldWrapperView();
    $id = $getId();
    $isDisabled = $isDisabled();
    $livewireKey = $getLivewireKey();
    $key = $getKey();
    $statePath = $getStatePath();
@endphp

<x-dynamic-component :component="$fieldWrapperView" :field="$field" class="relative z-0">

    {{-- Fix z-index issues when TinyEditor is inside Repeater/Builder --}}
    <style>
        .fi-fo-repeater .tox-tinymce,
        .fi-fo-builder .tox-tinymce,
        [wire\:sortable] .tox-tinymce {
            z-index: 1 !important;
        }
        .fi-fo-repeater .tox-tinymce-aux,
        .fi-fo-builder .tox-tinymce-aux,
        [wire\:sortable] .tox-tinymce-aux {
            z-index: 9999 !important;
        }
        .fi-fo-repeater .tox .tox-toolbar,
        .fi-fo-builder .tox .tox-toolbar,
        [wire\:sortable] .tox .tox-toolbar {
            position: relative !important;
        }
        .fi-fo-repeater .tox .tox-editor-header,
        .fi-fo-builder .tox .tox-editor-header,
        [wire\:sortable] .tox .tox-editor-header {
            position: relative !important;
            z-index: auto !important;
        }
    </style>

    @php
        $textareaID = 'tiny-editor-' . str_replace(['.', '#', '$'], '-', $getId()) . '-' . rand();
    @endphp

    <div
        class="fi-fo-tinyeditor-container"
        wire:ignore
        x-data="{
            state: $wire.{{ $applyStateBindingModifiers("\$entangle('{$statePath}')", isOptimisticallyLive: false) }},
            initEditor() {
                if (typeof tinymce === 'undefined') {
                    setTimeout(() => this.initEditor(), 100);
                    return;
                }
                const existing = tinymce.get('{{ $textareaID }}');
                if (existing) {
                    existing.destroy();
                }
                tinymce.init({
                    selector: '#{{ $textareaID }}',
                    license_key: 'gpl',
                    language: 'id',
                    language_url: '{{ asset('vendor/tinymce/langs/id.js') }}',
                    promotion: false,
                    branding: false,
                    menubar: true,
                    min_height: 420,
                    height: 480,
                    plugins: 'accordion autoresize codesample directionality advlist autolink link image lists charmap preview anchor pagebreak searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media table emoticons help',
                    toolbar: 'undo redo removeformat | fontfamily fontsize font_size_formats styles | bold italic underline | rtl ltr | alignjustify alignright aligncenter alignleft | numlist bullist outdent indent accordion | forecolor backcolor | blockquote table hr | image link anchor media codesample emoticons | visualblocks preview wordcount fullscreen help',
                    font_size_formats: '8pt 10pt 12pt 14pt 16pt 18pt 24pt 36pt 48pt',
                    fontfamily: 'Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Georgia=georgia,palatino; Times New Roman=times new roman,times; Tahoma=tahoma,arial,helvetica; Verdana=verdana,geneva; Comic Sans MS=comic sans ms,sans-serif',
                    automatic_uploads: true,
                    relative_urls: false,
                    remove_script_host: true,
                    convert_urls: false,
                    images_upload_url: '{{ route('admin.upload-editor-image') }}',
                    image_advtab: true,
                    image_uploadtab: true,
                    file_picker_types: 'image',
                    file_picker_callback: (cb, value, meta) => {
                        const input = document.createElement('input');
                        input.setAttribute('type', 'file');
                        input.setAttribute('accept', 'image/*');
                        input.onchange = function () {
                            const file = this.files[0];
                            const formData = new FormData();
                            formData.append('file', file);
                            formData.append('_token', '{{ csrf_token() }}');

                            fetch('{{ route('admin.upload-editor-image') }}', {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.location) {
                                    cb(data.location, { title: file.name, alt: file.name });
                                } else {
                                    alert('Gagal mengunggah berkas gambar.');
                                }
                            })
                            .catch(err => {
                                alert('Error: ' + err.message);
                            });
                        };
                        input.click();
                    },
                    images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', '{{ route('admin.upload-editor-image') }}');
                        xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

                        xhr.upload.onprogress = (e) => {
                            progress(e.loaded / e.total * 100);
                        };

                        xhr.onload = () => {
                            if (xhr.status < 200 || xhr.status >= 300) {
                                reject('HTTP Error: ' + xhr.status);
                                return;
                            }
                            const json = JSON.parse(xhr.responseText);
                            if (!json || typeof json.location !== 'string') {
                                reject('Invalid response');
                                return;
                            }
                            resolve(json.location);
                        };

                        xhr.onerror = () => reject('Gagal mengunggah berkas.');

                        const formData = new FormData();
                        formData.append('file', blobInfo.blob(), blobInfo.filename());
                        formData.append('_token', '{{ csrf_token() }}');
                        xhr.send(formData);
                    }),
                    setup: (editor) => {
                        editor.on('init', () => {
                            if (this.state) {
                                editor.setContent(this.state);
                            }
                        });
                        editor.on('blur change keyup', () => {
                            this.state = editor.getContent();
                        });
                    }
                });
            }
        }"
        x-init="$nextTick(() => initEditor()); window.addEventListener('livewire:navigated', () => $nextTick(() => initEditor()));"
    >
        <x-filament::input.wrapper
            :valid="!$errors->has($statePath)"
            :attributes="\Filament\Support\prepare_inherited_attributes($extraAttributeBag)"
        >
            <div class="p-1">
                @if ($isDisabled)
                    <div x-html="state" class="prose dark:prose-invert block w-full max-w-none overflow-y-auto rounded-lg border border-gray-300 bg-white p-3 opacity-70 shadow-sm transition duration-75 dark:border-gray-600 dark:bg-gray-700 dark:text-white" style="min-height: 200px;">
                    </div>
                @else
                    <textarea id="{{ $textareaID }}" placeholder="{{ $getPlaceholder() }}" class="w-full border-0 focus:ring-0 text-gray-900 dark:text-white" style="min-height: 380px; width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px;"></textarea>
                @endif
            </div>
        </x-filament::input.wrapper>
    </div>

</x-dynamic-component>
