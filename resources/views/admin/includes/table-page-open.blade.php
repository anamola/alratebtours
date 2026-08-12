@php
    $pageTitle = $pageTitle ?? 'القائمة';
    $createUrl = $createUrl ?? null;
    $createLabel = $createLabel ?? 'إضافة جديد';
    $breadcrumb = $breadcrumb ?? null;
@endphp
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-8 col-12 mb-2">
                <h3 class="content-header-title">{{ $pageTitle }}</h3>
                @if($breadcrumb)
                    <div class="row breadcrumbs-top">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">الرئيسية</a></li>
                                <li class="breadcrumb-item active">{{ $breadcrumb }}</li>
                            </ol>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="content-body">
            <section id="dom">
                <div class="row">
                    <div class="col-12">
                        <div class="card admin-table-card">
                            <div class="card-header">
                                <h4><i class="la la-list"></i> {{ $pageTitle }}</h4>
                                @if($createUrl)
                                    <a href="{{ $createUrl }}" class="btn btn-add">
                                        <i class="la la-plus"></i> {{ $createLabel }}
                                    </a>
                                @endif
                            </div>
                            <div class="card-content collapse show">
                                <div class="card-body card-dashboard">
                                    @include('admin.includes.alerts.success')
                                    @include('admin.includes.alerts.errors')
                                    @if(isset($beforeTable))
                                        {!! $beforeTable !!}
                                    @endif
