<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use App\Support\SiteEditor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Saves what an admin edits in place on the public pages. Uploads only add new files. */
class SiteContentController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(SiteEditor::canEdit(), 403);

            return $next($request);
        });
    }

    public function save(Request $request): JsonResponse
    {
        $data = $request->validate([
            'texts'          => ['array', 'max:200'],
            'texts.*'        => ['nullable', 'string', 'max:20000'],
            'images'         => ['array', 'max:50'],
            'images.*'       => ['nullable', 'string', 'max:255'],
            'reset'          => ['array', 'max:200'],
            'reset.*'        => ['string', 'max:150'],
        ]);

        $saved = 0;
        foreach ($data['texts'] ?? [] as $key => $html) {
            $this->assertKey($key);
            $this->store($key, 'text', SiteEditor::clean((string) $html));
            $saved++;
        }
        foreach ($data['images'] ?? [] as $key => $path) {
            $this->assertKey($key);
            abort_unless(str_starts_with((string) $path, 'site-content/') && Storage::disk('public')->exists($path), 422);
            $this->store($key, 'image', $path);
            $saved++;
        }
        foreach ($data['reset'] ?? [] as $key) {
            $this->assertKey($key);
            // Back to the page's built-in text or image (uploaded files are kept).
            SiteContent::where('key', $key)->get()->each->delete();
            $saved++;
        }

        return response()->json(['ok' => true, 'saved' => $saved]);
    }

    public function upload(Request $request): JsonResponse
    {
        $request->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192']]);

        $path = $request->file('image')->store('site-content/'.now()->format('Y-m'), 'public');

        return response()->json(['path' => $path, 'url' => asset('storage/'.$path)]);
    }

    private function store(string $key, string $type, ?string $value): void
    {
        $row = SiteContent::firstOrNew(['key' => $key]);
        if ($row->exists && $row->value === $value) {
            return;
        }
        $row->previous_value = $row->value;
        $row->fill(['type' => $type, 'value' => $value, 'updated_by' => auth()->id()])->save();
    }

    private function assertKey(string $key): void
    {
        abort_unless(preg_match('/^[a-z0-9_.\-]{1,150}$/', $key), 422);
    }
}
