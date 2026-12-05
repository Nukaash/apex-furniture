<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Apex Custom Furniture & Commercial Interiors')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="background-color: #f3f1ed;">

<div class="container min-vh-100 d-flex flex-column justify-content-center align-items-center py-4">
    <div class="w-100" style="max-width: 430px;">

        {{-- Custom Brand Header (Inline SVG Architectural Logo) --}}
        <div class="d-flex align-items-center justify-content-center gap-3 mb-4">
            <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://w3.org">
                <rect width="42" height="42" rx="8" fill="#1c1917"/>
                <path d="M21 9L32 29H27.2L21 17.5L14.8 29H10L21 9Z" fill="#d97706"/>
                <rect x="14" y="25" width="14" height="3" fill="#f5f5f4"/>
            </svg>
            <div>
                <div class="fw-bold fs-5 text-dark lh-1" style="letter-spacing: -0.02em;">APEX INTERIORS</div>
                <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.08em;">Custom Furniture &amp; Fit-Outs</small>
            </div>
        </div>

        {{-- Main Auth Card with Subtle Brass Top Accent --}}
        <div class="card border-0 shadow-sm overflow-hidden" style="border-top: 4px solid #9a6b32 !important;">
            <div class="card-body p-4 p-sm-5 bg-white">
                @yield('content')
            </div>
        </div>

        <div class="text-center text-muted small mt-3">
            &copy; {{ date('Y') }} Apex Custom Furniture &amp; Commercial Interiors Ltd · Kampala
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script></body>
</html>
