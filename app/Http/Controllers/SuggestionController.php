<?php

namespace App\Http\Controllers;

use App\Enums\SuggestionStatus;
use App\Http\Requests\SuggestionUpdateValidation;
use App\Models\Suggestion;
use Illuminate\Http\RedirectResponse;
use App\Support\SubmissionSearch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuggestionController extends Controller
{
    public function index(Request $request): View
    {
        $suggestions = Suggestion::query()
            ->with('district')
            ->when($request->filled('name'), function ($query) use ($request) {
                SubmissionSearch::apply($query, $request->string('name')->toString());
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('suggestions.index', compact('suggestions'));
    }

    public function update(SuggestionUpdateValidation $request, Suggestion $suggestion): RedirectResponse
    {
        $suggestion->update([
            'status' => SuggestionStatus::from($request->validated('status')),
        ]);

        return redirect()
            ->back()
            ->with('success', __('suggestions.status_updated'));
    }

    public function downloadImage(Suggestion $suggestion): StreamedResponse
    {
        abort_unless($suggestion->image && Storage::disk('public')->exists($suggestion->image), 404);

        return Storage::disk('public')->download($suggestion->image, basename($suggestion->image));
    }
}
