@props(['variant' => 'mark', 'alt' => null])

@php
    $wordmark = $variant === 'wordmark';
@endphp

<img src="{{ asset($wordmark ? 'images/logo-exams-wordmark.png' : 'images/logo-exams-mark.png') }}"
     width="{{ $wordmark ? 943 : 212 }}" height="{{ $wordmark ? 244 : 232 }}"
     alt="{{ $alt ?? 'LabSchool.gr Exams' }}"
     {{ $attributes->class('exams-logo') }}>
