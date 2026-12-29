<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SEO;
use App\Models\ShortVideo;
use App\Models\Video;
use App\Support\ClipFile;
use Illuminate\Support\Collection;

/**
 * Public "Nos vidéos" page. Read only: it shows the free extracts
 * (short_videos) and a locked preview of the member videos per category.
 */
class CoursesController extends Controller
{
    public function index()
    {
        $seo = SEO::where('route_url', 'videos')->first();

        $all = Category::where('hidden', 0)->get(['id', 'parent_id', 'name', 'short_name', 'slug', 'description', 'picture', 'order', 'closed']);
        $childrenOf = $all->groupBy('parent_id');

        $videos = Video::where('available', 1)
            ->orderByDesc('new')->orderBy('order')->orderByDesc('id')
            ->get(['id', 'category_id', 'title', 'duration', 'image', 'vimeo_link']);
        $videosByCat = $videos->groupBy('category_id');

        $extracts = ShortVideo::where('available', 1)->orderBy('id')->get()->groupBy('category_id');

        $categories = $all->whereNull('parent_id')->sortBy('order')->values()
            ->map(function (Category $cat) use ($childrenOf, $videosByCat, $extracts) {
                $ids = $this->descendantIds($cat->id, $childrenOf);
                $members = $ids->flatMap(fn ($id) => $videosByCat->get($id, collect()))->values();
                $clips = $extracts->get($cat->id, collect())->map(fn ($clip) => self::describeClip($clip, $cat->name));

                return (object) [
                    'id'          => $cat->id,
                    'name'        => $cat->name,
                    'label'       => $cat->label(),
                    'description' => $cat->description,
                    'closed'      => (bool) $cat->closed,
                    'picture'     => $this->pictureUrl($cat->picture, $extracts->get($cat->id)?->first()?->thumbnail, $members->first()?->image),
                    'extracts'    => $clips,
                    'count'       => $members->count(),
                    'minutes'     => $members->sum(fn ($v) => $this->minutes($v->duration)),
                    'teasers'     => $members->take(8)->each(fn ($v) => $v->setAttribute('length', $this->minutes($v->duration) ? $v->duration : null)),
                ];
            })
            ->filter(fn ($c) => $c->count || $c->extracts->isNotEmpty())
            ->values();

        $totals = [
            'videos'     => $videos->count(),
            'categories' => $categories->count(),
            'hours'      => (int) round($videos->sum(fn ($v) => $this->minutes($v->duration)) / 60),
        ];

        $user = auth()->user();
        $isMember = $user && $user->hasAccess();

        return view('public.courses', compact('seo', 'categories', 'totals', 'isMember'));
    }

    private function descendantIds(int $id, Collection $childrenOf, int $depth = 0): Collection
    {
        $ids = collect([$id]);
        if ($depth > 6) {
            return $ids;
        }
        foreach ($childrenOf->get($id, collect()) as $child) {
            if ($child->id !== $id) {
                $ids = $ids->merge($this->descendantIds($child->id, $childrenOf, $depth + 1));
            }
        }

        return $ids->unique();
    }

    /** Title, coach, level, length and URLs for a free extract, read from its file name and its file. */
    public static function describeClip(ShortVideo $clip, string $category): object
    {
        // One spelling for accents, whatever the file system or the import used.
        $name = pathinfo((string) $clip->video, PATHINFO_FILENAME);
        $name = \Normalizer::normalize($name, \Normalizer::FORM_C) ?: $name;

        $coach = null;
        foreach (['Saïda', 'Cyrille'] as $who) {
            if (mb_stripos($name, $who) !== false) {
                $coach = $who;
            }
        }

        // "niveau essentiel" is shown as a badge, not repeated in the title.
        $level = preg_match('/\bniveau\s+(essentiel|débutant|intermédiaire|avancé)\b/iu', $name, $m)
            ? mb_convert_case($m[1], MB_CASE_TITLE)
            : null;

        $title = preg_replace([
            '/_\d+$/u', '/\b(saïda|cyrille)\b/iu', '/\b\d+\s?s\b/u', '/\bpour (site|catégorie)\b/iu',
            '/^(vidéo|video)( montage)?\s+/iu', '/\bniveau\s+(essentiel|débutant|intermédiaire|avancé)\b/iu', '/\s{2,}/u',
        ], ['', '', '', '', '', '', ' '], $name);
        $title = trim((string) $title, " -_");

        $poster = ClipFile::poster($clip->thumbnail);

        return (object) [
            'id'          => $clip->id,
            'title'       => $title !== '' ? mb_strtoupper(mb_substr($title, 0, 1)).mb_substr($title, 1) : $category,
            'coach'       => $coach,
            'level'       => $level,
            'duration'    => ClipFile::clock(ClipFile::seconds($clip->video)),
            'sound'       => (bool) $clip->son,
            'src'         => ClipFile::videoUrl($clip->video),
            'poster'      => $poster['src'] ?? null,
            'posterSmall' => $poster['small'] ?? null,
        ];
    }

    /** What the player window needs to know about an extract. */
    public static function playerData(object $clip): array
    {
        return array_intersect_key((array) $clip, array_flip(['title', 'coach', 'level', 'duration', 'src', 'poster', 'sound']));
    }

    /** First image that really exists on the public disk. */
    private function pictureUrl(?string ...$paths): ?string
    {
        foreach ($paths as $path) {
            if (ClipFile::find($path)) {
                return ClipFile::url($path);
            }
        }

        return null;
    }

    /** "20:00", "48:05 min", "12 min" → minutes; anything else counts as 0. */
    private function minutes(?string $duration): int
    {
        $duration = trim((string) $duration);
        if (preg_match('/^(\d{1,3}):(\d{2})(?::(\d{2}))?/', $duration, $m)) {
            $min = isset($m[3]) ? (int) $m[1] * 60 + (int) $m[2] : (int) $m[1] + ((int) $m[2] >= 30 ? 1 : 0);
        } elseif (preg_match('/^(\d{1,3})\s*min/i', $duration, $m)) {
            $min = (int) $m[1];
        } else {
            return 0;
        }

        return $min <= 240 ? $min : 0;
    }
}
