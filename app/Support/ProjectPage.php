<?php

namespace App\Support;

use App\Models\HomeItem;
use App\Models\Project;
use App\Models\SiteContent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** One shape for both kinds of project, so they share the same page. */
class ProjectPage
{
    public static function fromHighlight(HomeItem $item): array
    {
        return self::shared($item) + [
            'eyebrow' => $item->tag ?: $item->category,
            'summary' => $item->summary,
            'caption' => $item->image_caption,
            'details' => self::html($item->details),
            'metric' => $item->metric,
            'metric_label' => $item->metric_label,
            'impact' => $item->impact,
            'quote' => $item->quote,
            'quote_author' => $item->quote_author,
            'facts' => self::facts(['project_client_label' => $item->client, 'project_category_label' => $item->category, 'project_period_label' => $item->period, 'project_location_label' => $item->location]),
            'back' => url('/#projects'),
            'related' => HomeItem::ofType('project')->published()->whereKeyNot($item->id)->get()
                ->sortByDesc(fn (HomeItem $other) => $other->category === $item->category)
                ->take(SiteContent::number('project_related_count'))
                ->map(fn (HomeItem $other) => ['title' => $other->title, 'label' => $other->category, 'image' => Photo::url($other->image), 'url' => route('project.highlight', $other->slug)])->values(),
        ];
    }

    public static function fromArchive(Project $project): array
    {
        $years = collect([$project->start_date, $project->end_date])->filter()->map(fn ($date) => Carbon::parse($date)->year)->unique()->sort()->implode('–');
        $details = self::html($project->description);

        return self::shared($project) + [
            'eyebrow' => $project->category,
            'summary' => Str::words(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $details))))), 32, '…'),
            'caption' => null,
            'details' => $details,
            'metric' => null,
            'metric_label' => null,
            'impact' => null,
            'quote' => null,
            'quote_author' => null,
            'facts' => self::facts(['project_client_label' => $project->client, 'project_amount_label' => $project->amount_funded, 'project_dates_label' => $years, 'project_location_label' => $project->location, 'project_category_label' => $project->category]),
            'back' => route('projects'),
            'related' => Project::where('status', 'published')->whereKeyNot($project->id)->whereNotNull('slug')->orderBy('sort_order')->orderBy('id')
                ->take(SiteContent::number('project_related_count'))->get()
                ->map(fn (Project $other) => ['title' => $other->title, 'label' => $other->category, 'image' => Photo::url($other->image), 'url' => route('project', $other->slug)]),
        ];
    }

    private static function shared(HomeItem|Project $record): array
    {
        return [
            'title' => $record->title,
            'image' => Photo::url($record->image, 1600),
            'challenge' => $record->challenge,
            'approach' => $record->approach,
            'results' => self::results($record->results),
            'gallery' => $record->galleryPhotos()->where('status', 'published')->get()
                ->map(fn ($photo) => ['small' => Photo::url($photo->image), 'large' => Photo::url($photo->image, 1600), 'caption' => $photo->caption])
                ->filter(fn (array $photo) => $photo['small'])->values(),
        ];
    }

    /** "Figure | Meaning" lines; a line without a bar is a plain sentence. */
    private static function results(?string $text): array
    {
        $lines = array_filter(array_map('trim', preg_split('/\R/', (string) $text)));

        return array_values(array_map(fn (string $line) => str_contains($line, '|') ? array_map('trim', explode('|', $line, 2)) : [null, $line], $lines));
    }

    private static function facts(array $values): array
    {
        $facts = [];
        foreach ($values as $key => $value) {
            if (filled($value) && filled($label = rtrim(SiteContent::text($key), " :\u{A0}"))) {
                $facts[$label] = $value;
            }
        }

        return $facts;
    }

    private static function html(?string $html): string
    {
        $html = trim((string) $html);

        return in_array(strtolower(trim(strip_tags($html))), ['', 'null'], true) && ! str_contains($html, '<img') ? '' : $html;
    }
}
