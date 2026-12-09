@extends('layouts.quiz_guest')

@section('content')
<style>
:root {
    --quiz-bg: #edf3f7;
    --quiz-paper: rgba(255, 255, 255, 0.94);
    --quiz-ink: var(--exams-navy);
    --quiz-muted: #5e7389;
    --quiz-accent: var(--exams-primary);
    --quiz-accent-soft: rgba(var(--exams-primary-rgb), 0.12);
    --quiz-border: rgba(var(--exams-navy-rgb), 0.12);
    --quiz-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
}

body {
    min-height: 100vh;
    @if(isset($quiz) && $quiz->image)
        background-image: url('{{ asset('storage/' . $quiz->image) }}');
    @else
        background-image: url('{{ asset('storage/bg-quiz.jpg') }}');
    @endif
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(255, 255, 255, 0.68);
    z-index: 1;
}

.screen-shell {
    position: relative;
    z-index: 2;
    min-height: 100%;
    width: 100%;
    padding: clamp(1rem, 2vh, 2rem) 1rem;
}

.exam-card {
    width: 100%;
    max-width: 760px;
    border-radius: 1.1rem;
    border: 1px solid var(--quiz-border);
    background: rgba(255, 255, 255, 0.86);
    box-shadow: 0 20px 42px rgba(15, 23, 42, 0.15);
    backdrop-filter: blur(6px);
    overflow: hidden;
}

.exam-card__inner {
    padding: 1.85rem 2rem;
}

.hero-grid {
    display: grid;
    gap: 1.1rem;
    align-items: start;
}

.hero-media {
    display: block;
    overflow: hidden;
    border-radius: 1rem;
    border: 1px solid rgba(var(--exams-navy-rgb), 0.08);
    background: linear-gradient(160deg, rgba(var(--exams-primary-rgb), 0.08), rgba(255, 255, 255, 0.96));
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6);
}

.hero-media img {
    display: block;
    width: 100%;
    max-height: 190px;
    object-fit: cover;
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.45rem 0.85rem;
    border-radius: 999px;
    background: var(--quiz-accent-soft);
    color: var(--quiz-accent);
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.app-title {
    margin: 0.38rem 0 0;
    font-size: clamp(1.25rem, 1.05rem + 0.9vw, 1.55rem);
    font-weight: 700;
    color: var(--quiz-ink);
    line-height: 1.18;
}

.helper-line {
    margin: 0.45rem 0 0;
    color: var(--quiz-muted);
    font-size: 0.95rem;
}

.description-box,
.error-box {
    margin-top: 1rem;
    padding: 1rem;
    border-radius: 0.95rem;
    border: 1px solid rgba(var(--exams-navy-rgb), 0.08);
}

.description-box {
    background: rgba(255, 255, 255, 0.76);
    color: #31485d;
    white-space: pre-line;
}

.description-box__label {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    margin-bottom: 0.55rem;
    color: #29435a;
    font-weight: 700;
}

.error-box {
    background: rgba(220, 38, 38, 0.08);
    color: #991b1b;
    border-color: rgba(220, 38, 38, 0.14);
}

.pin-form {
    margin-top: 1.35rem;
}

.form-label {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    margin-bottom: 0.65rem;
    color: var(--quiz-ink);
    font-weight: 700;
}

.input-shell {
    border-radius: 1rem;
    border: 1px solid rgba(var(--exams-navy-rgb), 0.12);
    background: rgba(255, 255, 255, 0.9);
    overflow: hidden;
    box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
}

.input-shell .form-control,
.input-shell .btn {
    border: 0;
    min-height: 3rem;
}

.input-shell .form-control {
    background: transparent;
    color: var(--quiz-ink);
    letter-spacing: 0.22em;
    font-size: 1.05rem;
}

.input-shell .form-control::placeholder {
    letter-spacing: normal;
    color: #8a9aad;
}

.input-shell .btn {
    background: rgba(var(--exams-navy-rgb), 0.04);
    color: var(--quiz-muted);
}

.btn-start {
    width: 100%;
    margin-top: 1rem;
    border: 0;
    border-radius: 999px;
    padding: 0.82rem 1rem;
    background: linear-gradient(135deg, var(--exams-primary-deep), var(--exams-primary));
    color: #fff;
    font-weight: 700;
    box-shadow: 0 18px 30px rgba(var(--exams-primary-rgb), 0.22);
}

.btn-start:hover,
.btn-start:focus {
    color: #fff;
    filter: brightness(1.02);
}

.fade-in {
    opacity: 0;
    animation: riseIn 0.7s ease-out forwards;
}

@keyframes riseIn {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (min-width: 768px) {
    .hero-grid {
        grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
    }
}

@media (min-width: 768px) {
    .hero-grid--single {
        grid-template-columns: 1fr;
    }
}

@media (max-height: 820px) {
    .hero-media img {
        max-height: min(17dvh, 145px);
    }

    .hero-grid {
        gap: 0.95rem;
    }

    .description-box,
    .error-box {
        font-size: 0.92rem;
    }
}

@media (max-height: 720px) {
    .eyebrow {
        padding: 0.38rem 0.72rem;
        font-size: 0.72rem;
    }

    .helper-line,
    .description-box,
    .error-box {
        font-size: 0.88rem;
    }

    .input-shell .form-control,
    .input-shell .btn {
        min-height: 2.7rem;
    }
}

@media (max-width: 576px) {
    body {
        background-attachment: scroll;
    }

    .screen-shell {
        padding: 1rem 0.75rem;
    }

    .exam-card {
        border-radius: 1rem;
    }

    .exam-card__inner {
        padding: 1.3rem;
    }

    .app-title {
        font-size: 1.12rem;
    }
}

@media (prefers-reduced-motion: reduce) {
    .fade-in {
        opacity: 1;
        animation: none;
    }
}
</style>

@if(! empty($imageThemePartial))
    @include($imageThemePartial, ['templateScreen' => $templateScreen ?? 'student'])
@endif

<div class="overlay"></div>

<div class="container screen-shell d-flex justify-content-center align-items-center">
    <div class="exam-card" data-focus-on-load="student_code">
        <div class="exam-card__inner">
            <div class="hero-grid hero-grid--single">
                @if($quiz->image)
                    <div>
                        <div class="hero-media fade-in" style="animation-delay: 0.1s;">
                            <img src="{{ asset('storage/' . $quiz->image) }}" alt="{{ $quiz->title }}">
                        </div>
                    </div>
                @endif

                <div>
                    <div class="eyebrow fade-in" style="animation-delay: 0.14s;">
                        <x-application-logo alt="" />
                        <span>{{ __('join.app_title') }}</span>
                    </div>

                    <p class="helper-line fade-in" style="animation-delay: 0.24s;">
                        {{ __('join.for_quiz') }}
                    </p>

                    <h1 class="app-title fade-in" style="animation-delay: 0.34s;">
                        {{ $quiz->title }}
                    </h1>

                    @if($quiz->description)
                        <div class="description-box fade-in" style="animation-delay: 0.46s;">
                            <span class="description-box__label">
                                <i class="fas fa-info-circle"></i> {{ __('join.description_label') }}
                            </span>
                            <div>{{ $quiz->description }}</div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="error-box fade-in" style="animation-delay: 0.58s;">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('quiz.validate_student') }}"
                          method="POST"
                          class="pin-form fade-in"
                          style="animation-delay: 0.68s;">
                        @csrf

                        <div class="mb-3">
                            <label for="student_code" class="form-label">
                                <i class="fas fa-key me-1"></i> {{ __('join.student_code_label') }}
                            </label>
                            <div class="input-group input-shell">
                                <input type="password"
                                       name="student_code"
                                       id="student_code"
                                       required
                                       maxlength="4"
                                       class="form-control text-center"
                                       placeholder="{{ __('join.placeholder_code') }}">
                                <button class="btn" type="button" id="toggle-password" data-password-toggle data-password-toggle-target="student_code">
                                    <i class="fas fa-eye" id="toggle-icon" data-password-toggle-icon></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-start">
                            <i class="fas fa-rocket me-1"></i> {{ __('join.start_quiz') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Keep the student-code reveal toggle explicit for shared kiosk or classroom devices. --}}
@endsection
