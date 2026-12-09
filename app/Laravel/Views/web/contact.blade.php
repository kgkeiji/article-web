@extends('web._layouts.main')

@section('content')
    <main class="flex-fill d-flex align-items-center justify-content-center">
        <div class="container py-5">
            <div class="contact-card bg-light text-dark shadow rounded-4 p-4 p-md-5">

                <div class="text-center text-md-end mb-5">
                    <h1 class="display-4 fw-bold mb-3">Get in Touch</h1>
                    <div class="lead text-secondary mb-0">
                        Have a question, suggestion, or something worth sharing?<br>We'd love to hear from you.
                    </div>
                </div>

                <div class="row g-5">
                    @if (session('notification-status') === 'success')
                        <div class="col-12">
                            <div class="alert alert-success mb-0" role="status">
                                {{ session('notification-msg') }}
                            </div>
                        </div>
                    @elseif (session('notification-status'))
                        <div class="col-12">
                            <div class="alert alert-danger mb-0" role="alert">
                                {{ session('notification-msg') }}
                            </div>
                        </div>
                    @endif

                    <!-- Contact Information -->
                    <div class="col-12 col-md-5">
                        <h4 class="fw-bold mb-3">
                            {{ $contactSections->get('conversation')->title ?? "Let's start a conversation." }}</h4>

                        <div class="text-secondary mb-4">{!! $contactSections->get('conversation')->content ??
                            "Whether you have feedback about our articles, need assistance,\nor simply want to connect, feel free to send us a message.\nWe're always happy to hear from our readers." !!}</div>

                        <div class="contact-info mb-4">
                            <h6 class="fw-bold mb-2">
                                {{ $contactSections->get('help')->title ?? 'What can we help you with?' }}</h6>
                            <div class="text-secondary">{!! $contactSections->get('help')->content ??
                                '<ul><li>Article inquiries and suggestions</li><li>Feedback and recommendations</li><li>Technical support and assistance</li><li>General questions and collaborations</li></ul>' !!}</div>
                        </div>

                        <div class="border-start border-primary border-3 ps-3">
                            <div class="text-secondary mb-0">{!! $contactSections->get('closing')->content ??
                                'Your thoughts matter. Every message helps us make TheArticle a better place for readers and creators.' !!}</div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="col-12 col-md-7">
                        <form action="" method="POST" class="row g-3" novalidate>
                            @csrf

                            <div class="col-12 col-md-6">
                                <label for="name" class="form-label fw-semibold">
                                    Full Name
                                </label>
                                <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name"
                                    placeholder="Enter your name" autocomplete="name" value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address
                                </label>
                                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email"
                                    placeholder="name@example.com" autocomplete="email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="subject" class="form-label fw-semibold">
                                    Subject
                                </label>
                                <input type="text" class="form-control form-control-lg @error('subject') is-invalid @enderror" id="subject" name="subject"
                                    placeholder="What is your message about?" value="{{ old('subject') }}">
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label fw-semibold">
                                    Your Message
                                </label>
                                <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message"
                                    rows="6" placeholder="Write your message here...">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    Send Message
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-styles')
    <style>
        body {
            background: #FAFAFA;
        }

        .contact-card {
            max-width: 1100px;
            margin: 0 auto;
        }

        textarea.form-control {
            resize: vertical;
        }
    </style>
@endsection
