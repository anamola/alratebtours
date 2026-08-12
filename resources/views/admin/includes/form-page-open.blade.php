@php
    $pageTitle = $pageTitle ?? 'النموذج';
    $backUrl = $backUrl ?? null;
    $backLabel = $backLabel ?? 'رجوع للكل';
    $breadcrumb = $breadcrumb ?? null;
@endphp
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row align-items-center">
            <div class="content-header-left col-md-8 col-12 mb-2">
                <h3 class="content-header-title mb-1">{{ $pageTitle }}</h3>
                @if($breadcrumb)
                    <div class="row breadcrumbs-top">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">الرئيسية</a></li>
                                @if($backUrl)
                                    <li class="breadcrumb-item"><a href="{{ $backUrl }}">{{ $breadcrumb }}</a></li>
                                @else
                                    <li class="breadcrumb-item active">{{ $breadcrumb }}</li>
                                @endif
                                <li class="breadcrumb-item active">{{ $pageTitle }}</li>
                            </ol>
                        </div>
                    </div>
                @endif
            </div>
            @if($backUrl)
                <div class="content-header-right col-md-4 col-12 text-md-left text-right mb-2">
                    <a href="{{ $backUrl }}" class="btn btn-outline-secondary">
                        <i class="la la-arrow-right"></i> {{ $backLabel }}
                    </a>
                </div>
            @endif
        </div>
        <div class="content-body">
            @include('admin.includes.alerts.success')
            @include('admin.includes.alerts.errors')
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
