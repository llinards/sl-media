<?php

namespace App\Livewire\Projects;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Projects')]
class Index extends Component
{
    /**
     * Move a project to a new place, counted from zero.
     */
    public function reorder(int $id, int $position): void
    {
        $ids = Project::ordered()->pluck('id')->reject(fn (int $other): bool => $other === $id)->values();

        $ids->splice(max(0, $position), 0, [Project::findOrFail($id)->id]);

        // Without timestamps, because search engines read them as the date the content changed.
        DB::transaction(fn () => Project::withoutTimestamps(
            fn () => $ids->each(fn (int $id, int $index) => Project::whereKey($id)->update(['position' => $index + 1])),
        ));
    }

    public function render(): View
    {
        return view('livewire.projects.index', [
            'projects' => Project::ordered()->get(),
        ]);
    }
}
