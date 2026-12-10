@extends('backoffice._layouts.main')

@section('content')
    <main class="app-main py-4 py-md-5">
        <div class="app-page-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <p class="app-page-eyebrow">
                    Website Management
                </p>
                <h1 class="app-page-title">Manage About Page Content</h1>
                <p class="app-page-description">Manage the titles and content displayed on your About page.</p>
            </div>
        </div>

        <form action="{{ route('backoffice.cms.about.create') }}" method="POST">
            @csrf

            @foreach ($sections as $section => $details)
                @php
                    $titleSection = isset($details['title_section'])
                        ? $aboutSections->get($details['title_section'])
                        : null;

                    $contentSection = $aboutSections->get($details['content_section']);

                    $hasError = $errors->has('title.' . $section) || $errors->has('answer.' . $section);

                    $collapseId = 'section-' . $section;
                @endphp

                <div class="card shadow-sm border-0 mb-3">

                    {{-- Section Header --}}
                    <div class="card-header bg-white p-0">
                        <button
                            class="btn btn-link text-decoration-none text-dark w-100 p-3 d-flex align-items-center justify-content-between text-start {{ $hasError ? '' : 'collapsed' }}"
                            type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                            aria-expanded="{{ $hasError ? 'true' : 'false' }}" aria-controls="{{ $collapseId }}"
                            style="box-shadow: none;">

                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                                    style="width: 46px; height: 46px; flex-shrink: 0;">
                                    <i class="bi {{ $details['icon'] }} fs-4"></i>
                                </div>

                                <div>
                                    <h5 class="fw-semibold mb-1">
                                        {{ $details['label'] }}
                                    </h5>
                                    <p class="text-muted small mb-0">
                                        {{ $details['description'] }}
                                    </p>

                                    @if ($hasError)
                                        <span class="text-danger small fw-semibold">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            Please check the required fields.
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <i class="bi bi-chevron-down text-secondary collapse-icon"></i>
                        </button>
                    </div>

                    {{-- Collapsible Form --}}
                    <div id="{{ $collapseId }}" class="collapse {{ $hasError ? 'show' : '' }}">

                        <div class="card-body p-4">

                            @if (isset($details['title_section']))
                                <div class="mb-4">
                                    <label for="title-{{ $section }}" class="form-label fw-semibold">
                                        Section Title
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" required minlength="3" maxlength="255"
                                        class="form-control form-control-lg @error('title.' . $section) is-invalid @enderror"
                                        name="title[{{ $section }}]" id="title-{{ $section }}"
                                        placeholder="Enter {{ strtolower($details['label']) }} title"
                                        value="{{ old('title.' . $section, $titleSection->title ?? $details['title']) }}"
                                        maxlength="255">

                                    @error('title.' . $section)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif

                            <div>
                                <label for="answer-{{ $section }}" class="form-label fw-semibold">
                                    Section Content
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea class="form-control editor @error('answer.' . $section) is-invalid @enderror"
                                    name="answer[{{ $section }}]" id="answer-{{ $section }}" rows="6"
                                    placeholder="Write your {{ strtolower($details['label']) }} content here...">{{ old('answer.' . $section, $contentSection->content ?? $details['content']) }}</textarea>

                                @error('answer.' . $section)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('backoffice.dashboard') }}" class="btn btn-outline-secondary px-4 py-2">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2">
                    <i class="bi bi-check-circle me-2"></i>
                    Save Changes
                </button>
            </div>
        </form>
    </main>
@endsection

@section('page-styles')
    <style>
        .collapse-icon {
            transition: transform 0.25s ease;
        }

        button[aria-expanded="true"] .collapse-icon {
            transform: rotate(180deg);
        }
    </style>
@endsection

@section('page-scripts')
    <script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>

    <script>
        document.querySelectorAll('.editor').forEach(editor => {
            ClassicEditor.create(editor, {
                toolbar: [
                    'heading', '|',
                    'bold', 'italic', 'underline', '|',
                    'bulletedList', 'numberedList', 'link', '|',
                    'fontColor', 'fontBackgroundColor', '|',
                    'undo', 'redo'
                ],
                heading: {
                    options: [{
                            model: 'paragraph',
                            title: 'Paragraph',
                            class: 'ck-heading_paragraph'
                        },
                        {
                            model: 'heading1',
                            view: 'h1',
                            title: 'Heading 1',
                            class: 'ck-heading_heading1'
                        },
                        {
                            model: 'heading2',
                            view: 'h2',
                            title: 'Heading 2',
                            class: 'ck-heading_heading2'
                        },
                        {
                            model: 'heading3',
                            view: 'h3',
                            title: 'Heading 3',
                            class: 'ck-heading_heading3'
                        }
                    ]
                }
            }).catch(error => console.error(error));
        });
    </script>
@endsection
