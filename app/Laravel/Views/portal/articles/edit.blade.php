@extends('portal._layouts.main')

@section('content')
    <div class="container py-4 py-md-5" style="max-width: 1040px;">
        <div class="mb-4">
            <p class="text-uppercase text-primary fw-semibold small mb-1" style="letter-spacing: 0.05em;">
                Content Management
            </p>
            <h1 class="h3 fw-bold text-dark mb-1">Edit Article</h1>
            <p class="text-secondary mb-0">Update your article details and content.</p>
        </div>

        <div class="card shadow-sm border-0">
            <form action="{{ route('portal.articles.update', $article->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Title</label>
                        <input id="name" name="name" value="{{ old('name', $article->name) }}"
                            class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Article content</label>
                        <textarea id="description" name="description" rows="8"
                            class="form-control article-editor @error('description') is-invalid @enderror">{{ old('description', $article->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="description-error" class="invalid-feedback">Article content is required.</div>
                    </div>
                    @if ($article->filename && $article->directory)
                        <div class="mb-3">
                            <img src="{{ rtrim($article->directory, '/') . '/thumbnails/' . $article->filename }}"
                                alt="{{ $article->name }}" class="rounded object-fit-cover" width="160" height="120">
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="image" class="form-label fw-semibold">Replace image (optional)</label>
                        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png"
                            class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('portal.articles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('page-scripts')
    <script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
    <script>
        const articleEditorToolbar = [
            'heading', '|', 'bold', 'italic', 'underline', '|',
            'bulletedList', 'numberedList', 'link', '|',
            'fontColor', 'fontBackgroundColor', '|', 'undo', 'redo'
        ];
        const articleEditorHeading = {
            options: [
                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
            ]
        };

        document.querySelectorAll('.article-editor').forEach(textarea => {
            const form = textarea.closest('form');
            const feedback = document.getElementById(`${textarea.id}-error`);
            let submitAttempted = false;

            ClassicEditor.create(textarea, {
                toolbar: articleEditorToolbar,
                heading: articleEditorHeading
            }).then(editor => {
                const syncArticleContent = () => {
                    textarea.value = editor.getData();
                    if (submitAttempted) {
                        const content = textarea.value.replace(/<[^>]*>/g, '').replace(/&nbsp;|&#160;/gi, ' ').trim();
                        feedback.classList.toggle('d-block', content.length === 0);
                    }
                };

                editor.model.document.on('change:data', syncArticleContent);
                form.addEventListener('submit', event => {
                    syncArticleContent();
                    submitAttempted = true;
                    if (!textarea.value.replace(/<[^>]*>/g, '').replace(/&nbsp;|&#160;/gi, ' ').trim()) {
                        event.preventDefault();
                        feedback.classList.add('d-block');
                        editor.editing.view.focus();
                    }
                });
            }).catch(error => console.error(error));
        });
    </script>
@endsection
