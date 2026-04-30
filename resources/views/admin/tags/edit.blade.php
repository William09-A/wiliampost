<x-layouts::app.sidebar title="Editar Etiqueta">
    <flux:main>
        <div class="mb-6">
            <flux:heading size="xl">Editar Etiqueta: {{ $tag->name }}</flux:heading>
            <flux:subheading>Modifica la información de la etiqueta.</flux:subheading>
        </div>

        <flux:card>
            <form action="{{ route('admin.tags.update', $tag) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <flux:input 
                    label="Nombre de la etiqueta" 
                    name="name" 
                    id="name"
                    :value="old('name', $tag->name)"
                    required
                />
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input 
                    label="Slug (Automático)" 
                    name="slug" 
                    id="slug"
                    :value="old('slug', $tag->slug)"
                    icon="link"
                    readonly
                    class="bg-zinc-50 dark:bg-zinc-900"
                    required
                />
                @error('slug') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <div class="flex gap-2 justify-end">
                    <flux:button href="{{ route('admin.tags.index') }}" variant="ghost">
                        Cancelar
                    </flux:button>
                    
                    <flux:button type="submit" variant="primary">
                        Actualizar Etiqueta
                    </flux:button>
                </div>
            </form>
        </flux:card>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const nameInput = document.getElementById('name');
                const slugInput = document.getElementById('slug');

                nameInput.addEventListener('input', function() {
                    let title = nameInput.value;
                    let slug = title.toLowerCase()
                        .trim()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/[\s_-]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                    
                    slugInput.value = slug;
                });
            });
        </script>
    </flux:main>
</x-layouts::app.sidebar>
