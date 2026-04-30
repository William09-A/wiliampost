<x-layouts::app.sidebar title="Etiquetas">
    <flux:main>
        <div class="flex justify-between items-center mb-6">
            <div>
                <flux:heading size="xl">Etiquetas</flux:heading>
                <flux:subheading>Gestiona las etiquetas de tus posts</flux:subheading>
            </div>
            
            <flux:button href="{{ route('admin.tags.create') }}" variant="primary" icon="plus">
                Nueva Etiqueta
            </flux:button>
        </div>

        @if (session('info'))
            <flux:card class="bg-green-50 border-green-200 mb-4 text-green-800">
                {{ session('info') }}
            </flux:card>
        @endif

        <flux:card>
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>ID</flux:table.column>
                    <flux:table.column>Nombre</flux:table.column>
                    <flux:table.column>Slug</flux:table.column>
                    <flux:table.column align="end">Acciones</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($tags as $tag)
                        <flux:table.row>
                            <flux:table.cell>{{ $tag->id }}</flux:table.cell>
                            <flux:table.cell font="medium">{{ $tag->name }}</flux:table.cell>
                            <flux:table.cell>{{ $tag->slug }}</flux:table.cell>
                            <flux:table.cell align="end">
                                <div class="flex justify-end gap-2">
                                    <flux:button href="{{ route('admin.tags.edit', $tag) }}" variant="ghost" size="sm" icon="pencil-square" />
                                    
                                    <flux:modal.trigger name="delete-tag-{{ $tag->id }}">
                                        <flux:button variant="ghost" size="sm" icon="trash" color="red" />
                                    </flux:modal.trigger>

                                    <flux:modal name="delete-tag-{{ $tag->id }}" class="max-w-md">
                                        <div class="space-y-6">
                                            <div>
                                                <flux:heading size="lg">¿Eliminar Etiqueta?</flux:heading>
                                                <flux:subheading>¿Estás seguro de que quieres eliminar "{{ $tag->name }}"? Esta acción no se puede deshacer.</flux:subheading>
                                            </div>
                                    
                                            <div class="flex gap-2 justify-end">
                                                <flux:modal.close>
                                                    <flux:button variant="ghost">Cancelar</flux:button>
                                                </flux:modal.close>
                                    
                                                <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <flux:button type="submit" variant="danger">Eliminar</flux:button>
                                                </form>
                                            </div>
                                        </div>
                                    </flux:modal>
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>

            <div class="mt-4">
                {{ $tags->links() }}
            </div>
        </flux:card>
    </flux:main>
</x-layouts::app.sidebar>
