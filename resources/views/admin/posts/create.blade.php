@push('head')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <style>
        .dark .ql-editor { color: #e4e4e7; }
        .ql-editor { font-size: 1.1rem; line-height: 1.6; }
        .ql-snow { border: none !important; }
    </style>
@endpush

<x-layouts::app.sidebar title="Crear Nuevo Post">
    <flux:main>
        <div class="mb-6">
            <flux:heading size="xl" level="1">Crear Nuevo Post</flux:heading>
            <flux:subheading>Completa todos los campos requeridos para el blog.</flux:subheading>
        </div>

        <flux:card>
            <form action="{{ route('admin.posts.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                @csrf
                
                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input label="Título" name="title" :value="old('title')" required />
                    <flux:input label="Slug" name="slug" :value="old('slug')" required />
                </div>

                {{-- Excerpt es 'required' en tu controlador, así que debe ir visible o con valor --}}
                <flux:textarea label="Resumen (Excerpt)" name="excerpt" :value="old('excerpt')" rows="2" required />

                <div x-data="{ imageSrc: null }" class="space-y-4">
                    <flux:text variant="subtle" class="uppercase text-[10px] font-bold tracking-wider">Imagen del Post</flux:text>
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
                        <div id="image-preview-container" x-show="imageSrc" style="display: none;" class="w-full md:w-48 h-32 rounded-lg border border-zinc-200 dark:border-zinc-700 overflow-hidden bg-zinc-50 dark:bg-zinc-900">
                            <img :src="imageSrc" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 w-full">
                            <flux:input type="file" name="img_path" id="img_input" accept="image/*" @change="
                                if ($event.target.files.length) {
                                    let reader = new FileReader();
                                    reader.onload = (e) => { 
                                        imageSrc = e.target.result; 
                                        $flux.modal('image-confirm-modal').show();
                                    };
                                    reader.readAsDataURL($event.target.files[0]);
                                }
                            " />
                            <flux:text variant="subtle" size="xs" class="mt-2 text-zinc-500">Sube una imagen para tu publicación. Máximo 2MB.</flux:text>
                        </div>
                    </div>

                    <!-- Modal de confirmación -->
                    <flux:modal name="image-confirm-modal" class="max-w-xl">
                        <flux:heading size="lg">Confirmar Imagen</flux:heading>
                        <flux:subheading>¿Deseas utilizar esta imagen para el post?</flux:subheading>
                        
                        <div class="mt-4 rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700">
                            <img :src="imageSrc" class="w-full h-auto max-h-96 object-cover">
                        </div>

                        <div class="flex justify-end gap-2 mt-6">
                            <flux:button variant="ghost" @click="$flux.modal('image-confirm-modal').close(); document.getElementById('img_input').value = ''; imageSrc = null;">
                                Elegir otra
                            </flux:button>
                            <flux:button variant="primary" @click="$flux.modal('image-confirm-modal').close();">
                                Confirmar esta imagen
                            </flux:button>
                        </div>
                    </flux:modal>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-zinc-800 dark:text-white">Contenido del Post</label>
                    <div id="editor" class="bg-white text-zinc-800" style="height: 300px;">{!! old('content') !!}</div>
                    <input type="hidden" name="content" id="content" value="{{ old('content') }}">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <flux:select label="Categoría" name="category_id">
                        <option value="" disabled selected>Selecciona una categoría</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </flux:select>

                    <flux:input type="datetime-local" label="Fecha de Publicación" name="published_at" :value="old('published_at')" />

                    <div class="flex items-center md:pt-8">
                        {{-- Laravel recibirá 0 si no se marca, o 1 si se marca --}}
                        <input type="hidden" name="is_published" value="0">
                        <flux:checkbox label="¿Publicar inmediatamente?" name="is_published" value="1" :checked="old('is_published')" />
                    </div>
                </div>

                <div class="space-y-2">
                    <flux:label>Etiquetas (Selecciona una o varias)</flux:label>
                    <div class="flex flex-wrap gap-4 bg-zinc-50 dark:bg-zinc-900 p-4 rounded-lg border border-zinc-200 dark:border-zinc-700">
                        @foreach($tags as $tag)
                            <flux:checkbox label="{{ $tag->name }}" name="tags[]" value="{{ $tag->id }}" :checked="collect(old('tags'))->contains($tag->id)" />
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-2 justify-end">
                    <flux:button as="a" :href="route('admin.posts.index')" variant="ghost" wire:navigate>
                        Cancelar
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        Guardar Post
                    </flux:button>
                </div>
            </form>
        </flux:card>
    </flux:main>

    @push('scripts')
    <script>
        function initQuill() {
            const editorContainer = document.querySelector('#editor');
            const contentInput = document.querySelector('#content');
            
            if (editorContainer && !editorContainer.classList.contains('ql-container')) {
                if (typeof Quill === 'undefined') {
                    setTimeout(initQuill, 100);
                    return;
                }

                const quill = new Quill('#editor', {
                    theme: 'snow'
                });

                const form = editorContainer.closest('form');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        contentInput.value = quill.root.innerHTML;
                    });
                }
            }
        }

        document.addEventListener('livewire:navigated', initQuill);
        document.addEventListener('DOMContentLoaded', initQuill);
        setTimeout(initQuill, 100);
        setTimeout(initQuill, 500);

        const titleInput = document.querySelector('input[name="title"]');
        if (titleInput) {
            titleInput.addEventListener('input', function() {
                let slug = this.value.toLowerCase()
                    .replace(/[^\w ]+/g, '')
                    .replace(/ +/g, '-');
                const slugInput = document.querySelector('input[name="slug"]');
                if (slugInput) slugInput.value = slug;
            });
        }
    </script>
    @endpush
</x-layouts::app.sidebar>