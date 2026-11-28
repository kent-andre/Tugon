<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concern;
use App\Support\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * "Fixed in Alejal" on the home page. Officials pick a resolved report, write one
 * short public line and can add a photo of the fix. Only these three things are
 * public; the resident's description, name and own photo never are.
 */
class StoryController extends Controller
{
    public function update(Request $request, string $code)
    {
        $concern = Concern::where('tracking_code', $code)->firstOrFail();

        $data = $request->validate([
            'story_public' => ['required', 'boolean'],
            'story_note' => ['nullable', 'string', 'max:160'],
            'story_photo' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $public = (bool) $data['story_public'];
        if ($public && $concern->status !== 'resolved') {
            return response()->json(['message' => 'Only resolved reports can be shown on the home page.'], 422);
        }

        if ($request->boolean('remove_photo') || $request->hasFile('story_photo')) {
            if ($concern->story_photo_path) {
                Storage::disk('public')->delete($concern->story_photo_path);
            }
            $concern->story_photo_path = null;
        }
        if ($request->hasFile('story_photo')) {
            $concern->story_photo_path = $request->file('story_photo')->store('stories', 'public');
        }

        $wasPublic = (bool) $concern->story_public;
        $concern->story_public = $public;
        $concern->story_note = trim((string) ($data['story_note'] ?? '')) ?: null;
        $photoChanged = $concern->isDirty('story_photo_path');
        $noteChanged = $concern->isDirty('story_note');
        $concern->save();

        if ($public !== $wasPublic) {
            AuditLog::record(($public ? 'Showed' : 'Removed')." concern {$code} ".($public ? 'on' : 'from').' the home page', 'Concerns');
        } elseif ($public && ($noteChanged || $photoChanged)) {
            AuditLog::record("Edited the home page story for concern {$code}", 'Concerns');
        }

        return response()->json(['ok' => true, 'story' => [
            'public' => $concern->story_public,
            'note' => $concern->story_note ?? '',
            'photo' => $concern->story_photo_path ? Storage::disk('public')->url($concern->story_photo_path) : '',
        ]]);
    }
}
