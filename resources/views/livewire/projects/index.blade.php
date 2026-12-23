<div class="mx-auto w-full max-w-4xl">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1">Projects</flux:heading>
            <flux:text class="mt-1">Drag a project to change its place on the site. The first one opens the homepage.</flux:text>
        </div>
        <flux:button :href="route('dashboard.projects.create')" variant="primary" icon="plus" wire:navigate>New project</flux:button>
    </div>

    @if ($projects->isEmpty())
        <flux:text class="mt-10">There are no projects yet.</flux:text>
    @else
        <ul wire:sort="reorder" class="mt-8 grid grid-cols-1 gap-2">
            @foreach ($projects as $project)
                <li
                    wire:key="{{ $project->id }}"
                    wire:sort:item="{{ $project->id }}"
                    class="relative flex items-center gap-4 rounded-xl border border-zinc-200 bg-white p-3 pr-5 hover:border-zinc-300 dark:border-zinc-700 dark:bg-zinc-900 dark:hover:border-zinc-600"
                >
                    <span wire:sort:handle class="relative z-10 cursor-grab touch-none p-2 text-zinc-400 active:cursor-grabbing" title="Drag to move">
                        <flux:icon.bars-2 variant="mini" />
                    </span>
                    <span class="block h-14 w-22 shrink-0 overflow-hidden rounded-md" style="background-color: {{ $project->color }}">
                        @if ($project->desktop_image)
                            <img src="{{ $project->imageUrl('desktop') }}" alt="" loading="lazy" class="w-full" />
                        @endif
                    </span>
                    <span class="flex min-w-0 flex-1 flex-col items-start gap-1 sm:flex-row sm:items-center sm:gap-4">
                        <span class="w-full min-w-0 sm:flex-1">
                            <a
                                href="{{ route('dashboard.projects.edit', $project) }}"
                                wire:navigate
                                class="block truncate font-medium text-zinc-800 after:absolute after:inset-0 dark:text-white"
                            >{{ $project->name }}</a>
                            <flux:text class="truncate max-sm:hidden">{{ $project->host() }}</flux:text>
                        </span>
                        @if ($project->is_published)
                            <flux:badge size="sm" color="green">Published</flux:badge>
                        @else
                            <flux:badge size="sm">Draft</flux:badge>
                        @endif
                    </span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
