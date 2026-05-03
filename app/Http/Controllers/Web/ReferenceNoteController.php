<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendReferenceNoteMailRequest;
use App\Http\Requests\StoreReferenceNoteRequest;
use App\Http\Requests\UpdateReferenceNoteRequest;
use App\Mail\ReferenceNoteMail;
use App\Models\ReferenceNote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ReferenceNoteController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(ReferenceNote::class, 'reference_note');
    }

    public function index(): View
    {
        $notes = ReferenceNote::query()
            ->with('author')
            ->orderByDesc('id')
            ->paginate(20);

        return view('reference_notes.index', compact('notes'));
    }

    public function create(): View
    {
        return view('reference_notes.create');
    }

    public function store(StoreReferenceNoteRequest $request): RedirectResponse
    {
        $note = ReferenceNote::query()->create([
            'user_id' => (int) $request->user()->id,
            'title' => null,
            'body' => $request->validated()['body'],
            'source' => $request->validated()['source'] ?? null,
        ]);

        return redirect()
            ->route('reference-notes.show', $note)
            ->with('status', __('messages.status_saved'));
    }

    public function show(ReferenceNote $referenceNote): View
    {
        $referenceNote->load('author');

        return view('reference_notes.show', compact('referenceNote'));
    }

    public function edit(ReferenceNote $referenceNote): View
    {
        return view('reference_notes.edit', compact('referenceNote'));
    }

    public function update(UpdateReferenceNoteRequest $request, ReferenceNote $referenceNote): RedirectResponse
    {
        $referenceNote->update($request->validated());

        return redirect()
            ->route('reference-notes.show', $referenceNote)
            ->with('status', __('messages.status_saved'));
    }

    public function destroy(ReferenceNote $referenceNote): RedirectResponse
    {
        return $this->deleteResourceAndRedirect(
            fn () => $referenceNote->delete(),
            'reference-notes.index',
        );
    }

    public function pdf(ReferenceNote $referenceNote): Response|RedirectResponse
    {
        $this->authorize('downloadPdf', $referenceNote);

        $referenceNote->load('author');

        try {
            $pdf = Pdf::loadView('reference_notes.pdf', ['note' => $referenceNote])
                ->setPaper('a4');

            return $pdf->download($referenceNote->pdfFileName());
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('reference-notes.show', $referenceNote)
                ->withErrors(['pdf' => __('references.pdf_failed')]);
        }
    }

    public function sendMail(SendReferenceNoteMailRequest $request, ReferenceNote $referenceNote): RedirectResponse
    {
        $this->authorize('sendMail', $referenceNote);

        $referenceNote->load('author');

        $validated = $request->validated();

        try {
            $binary = Pdf::loadView('reference_notes.pdf', ['note' => $referenceNote])
                ->setPaper('a4')
                ->output();
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['pdf' => __('references.pdf_failed')]);
        }

        Mail::to($validated['email'])->send(new ReferenceNoteMail(
            $referenceNote,
            $binary,
            $referenceNote->pdfFileName(),
            $validated['message'] ?? null,
        ));

        return back()->with('status', __('references.email_sent'));
    }
}
