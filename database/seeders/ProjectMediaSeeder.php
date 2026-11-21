<?php

namespace Database\Seeders;

use App\Enums\RecordStatus;
use App\Models\Project;
use App\Models\ProjectMedia;
use Database\Seeders\Concerns\UpsertsSeed;
use Illuminate\Database\Seeder;

class ProjectMediaSeeder extends Seeder
{
    use UpsertsSeed;

    public function run(): void
    {
        $userId = $this->adminId();
        $projects = Project::query()
            ->where('slug', 'like', 'project-%')
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'title', 'sort_order']);

        foreach ($projects as $project) {
            $this->upsert(ProjectMedia::class, [
                'project_id' => $project->id,
                'file' => "projects/media/{$project->slug}.pdf",
            ], [
                'type' => 'document',
                'title' => 'اسناد '.$project->title,
                'sort_order' => $project->sort_order,
                'status' => RecordStatus::Active,
                'user_id' => $userId,
            ]);
        }

        ProjectMedia::query()
            ->whereNotIn('project_id', $projects->pluck('id'))
            ->delete();
    }
}
