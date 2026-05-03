@extends('layouts.app')

@section('title', __('references.title'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div>
            <h1 style="margin:0">{{ __('references.title') }}</h1>
            <p class="muted" style="margin:6px 0 0;font-size:13px">{{ __('references.index_hint') }}</p>
        </div>
        @can('reference_notes.create')
            <a class="btn" href="{{ route('reference-notes.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('references.field_title') }}</th>
                <th>{{ __('references.column_author') }}</th>
                <th>{{ __('references.column_created') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($notes as $note)
                <tr>
                    <td>{{ $note->id }}</td>
                    <td>{{ $note->title }}</td>
                    <td>{{ $note->author?->name ?? '—' }}</td>
                    <td>{{ $note->created_at?->format('Y-m-d H:i') ?? '—' }}</td>
                    <td class="row-actions">
                        @can('view', $note)
                            <a class="btn btn-secondary" href="{{ route('reference-notes.show', $note) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('downloadPdf', $note)
                            <a class="btn btn-secondary" href="{{ route('reference-notes.pdf', $note) }}">{{ __('references.pdf') }}</a>
                        @endcan
                        @can('update', $note)
                            <a class="btn" href="{{ route('reference-notes.edit', $note) }}">{{ __('messages.edit') }}</a>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="muted">{{ __('forms.common.none') }}</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="muted">{{ $notes->links() }}</div>
@endsection
