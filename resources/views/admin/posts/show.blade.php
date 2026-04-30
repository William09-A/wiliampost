<x-layouts::app.sidebar title="Ver Post">
    <!-- Include Quill Snow CSS to properly render formatted text if needed -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    <style>
        .dark .ql-editor { color: #e4e4e7; }
        .ql-editor { font-size: 1.1rem; line-height: 1.6; }
        .ql-snow { border: none !important; }
    </style>
    
    <flux:main>
        <div class="mb-6 flex items-center justify-between">
            <div>
                <flux:heading size="xl" level="1">{{ $post->title }}</flux:heading>
                <flux:subheading>
                    <div class="flex items-center gap-2 mt-1">
                        <flux:badge :color="$post->is_published ? 'green' : 'zinc'" size="sm">
                            {{ $post->is_published ? 'Publicado' : 'Borrador' }}
                        </flux:badge>
                        <span class="text-zinc-500">|</span>
                        <span>{{ $post->category->name ?? 'Sin categoría' }}</span>
                        <span class="text-zinc-500">|</span>
                        <span>Por {{ $post->user->name ?? 'Anónimo' }}</span>
                    </div>
                </flux:subheading>
            </div>
            <div class="flex gap-2">
                <flux:button href="{{ route('admin.posts.index') }}" variant="ghost" icon="arrow-left" wire:navigate>
                    Volver
                </flux:button>
                <flux:button href="{{ route('admin.posts.edit', $post) }}" variant="primary" icon="pencil-square" wire:navigate>
                    Editar
                </flux:button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <flux:card>
                    <div class="space-y-6">
                        @if($post->img_path)
                            <div class="rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700">
                                <img src="{{ asset('storage/' . $post->img_path) }}" alt="{{ $post->title }}" class="w-full h-auto object-cover max-h-96" onerror="this.src='https://placehold.co/800x400?text=No+Image'">
                            </div>
                        @endif

                        <div>
                            <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100 mb-2">Resumen (Excerpt)</h3>
                            <p class="text-zinc-600 dark:text-zinc-400 italic">"{{ $post->excerpt }}"</p>
                        </div>
                        
                        <hr class="border-zinc-200 dark:border-zinc-700">

                        <div>
                            <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100 mb-4">Contenido del Post</h3>
                            <div class="ql-snow">
                                <div class="ql-editor" style="padding: 0;">
                                    {!! $post->content !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </flux:card>
            </div>

            <div class="space-y-6">
                <flux:card>
                    <flux:heading size="lg" class="mb-4">Información Adicional</flux:heading>
                    
                    <div class="space-y-4">
                        <div>
                            <flux:text variant="subtle" class="uppercase text-[10px] font-bold tracking-wider">Slug</flux:text>
                            <flux:text class="block mt-1 font-mono text-xs">{{ $post->slug }}</flux:text>
                        </div>

                        <div>
                            <flux:text variant="subtle" class="uppercase text-[10px] font-bold tracking-wider">Fecha de creación</flux:text>
                            <flux:text class="block mt-1">{{ $post->created_at->format('d/m/Y H:i') }}</flux:text>
                        </div>

                        <div>
                            <flux:text variant="subtle" class="uppercase text-[10px] font-bold tracking-wider">Última edición</flux:text>
                            <flux:text class="block mt-1">{{ $post->updated_at->format('d/m/Y H:i') }}</flux:text>
                        </div>

                        <div>
                            <flux:text variant="subtle" class="uppercase text-[10px] font-bold tracking-wider">Fecha de publicación</flux:text>
                            <flux:text class="block mt-1">{{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : 'No programada' }}</flux:text>
                        </div>

                        <div>
                            <flux:text variant="subtle" class="uppercase text-[10px] font-bold tracking-wider">ID del Post</flux:text>
                            <flux:text class="block mt-1">#{{ $post->id }}</flux:text>
                        </div>
                    </div>
                </flux:card>
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
