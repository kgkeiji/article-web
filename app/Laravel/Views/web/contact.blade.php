@extends('web._layouts.main')

@section('content')
    <div class="container contact-page">
        <header class="page-header">
            <p class="eyebrow">Contact</p>
            <h1 class="page-title">Get in touch</h1>
            <p class="page-lead">
                Have a question, suggestion, or something worth sharing? We'd love to hear from you.
            </p>
        </header>

        @if (session('notification-status') === 'success')
            <div class="alert alert-success mb-4" role="status">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <span>{{ session('notification-msg') }}</span>
            </div>
        @elseif (session('notification-status'))
            <div class="alert alert-danger mb-4" role="alert">
                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                <span>{{ session('notification-msg') }}</span>
            </div>
        @endif

        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5">
                <div class="contact-aside">
                    <h2>{{ $contactSections->get('conversation')?->title ?? "Let's start a conversation." }}</h2>
                    <div class="prose mb-4">
                        {!! $contactSections->get('conversation')?->content ??
                            "Whether you have feedback about our articles, need assistance, or simply want to connect, feel free to send us a message. We're always happy to hear from our readers." !!}
                    </div>

                    <div class="mb-4">
                        <h3>{{ $contactSections->get('help')?->title ?? 'What can we help you with?' }}</h3>
                        <div class="prose">
                            {!! $contactSections->get('help')?->content ??
                                '<ul><li>Article inquiries and suggestions</li><li>Feedback and recommendations</li><li>Technical support and assistance</li><li>General questions and collaborations</li></ul>' !!}
                        </div>
                    </div>

                    <div class="contact-note">
                        {!! $contactSections->get('closing')?->content ??
                            'Your thoughts matter. Every message helps us make TheArticle a better place for readers and creators.' !!}
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form-card">
                    <h2>Send us a message</h2>
                    <p class="contact-form-intro">
                        Share a little detail below and we'll point your message to the right place.
                    </p>
                    <p class="contact-required-note">
                        Fields marked <span class="required-mark" aria-hidden="true">*</span> are required.
                    </p>

                    <form action="{{ route('web.contact') }}" method="POST" class="row g-3" novalidate>
                        @csrf

                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label">
                                Full name
                                <span class="required-mark" aria-hidden="true">*</span>
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" placeholder="Enter your name" autocomplete="name"
                                value="{{ old('name') }}" aria-required="true"
                                @error('name') aria-describedby="name-error" aria-invalid="true" @enderror>
                            @error('name')
                                <div class="invalid-feedback" id="name-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">
                                Email address
                                <span class="required-mark" aria-hidden="true">*</span>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" placeholder="name@example.com" autocomplete="email"
                                value="{{ old('email') }}" aria-required="true"
                                @error('email') aria-describedby="email-error" aria-invalid="true" @enderror>
                            @error('email')
                                <div class="invalid-feedback" id="email-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="subject" class="form-label">
                                Subject
                                <span class="required-mark" aria-hidden="true">*</span>
                            </label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror"
                                id="subject" name="subject" placeholder="What is your message about?"
                                value="{{ old('subject') }}" aria-required="true"
                                @error('subject') aria-describedby="subject-error" aria-invalid="true" @enderror>
                            @error('subject')
                                <div class="invalid-feedback" id="subject-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="message" class="form-label">
                                Your message
                                <span class="required-mark" aria-hidden="true">*</span>
                            </label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message"
                                name="message" rows="6" placeholder="Write your message here..."
                                aria-required="true"
                                @error('message') aria-describedby="message-error" aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback" id="message-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                Send message
                                <i class="bi bi-send" aria-hidden="true"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
