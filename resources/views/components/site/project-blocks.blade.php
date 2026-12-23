@props([
    'projects',
    'heading' => 'h2',
])

{{-- The first block is full width and the rest go in pairs. The last one is full width when it has no partner. --}}
<div {{ $attributes->class('grid wide:grid-cols-2') }}>
    @foreach ($projects as $project)
        <x-site.project-block
            :$project
            :$heading
            :wide="$loop->first || ($loop->last && $loop->even)"
            :side="$loop->even ? 'left' : 'right'"
        />
    @endforeach
</div>
