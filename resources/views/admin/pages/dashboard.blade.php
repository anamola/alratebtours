@extends('layouts.admin')
@section('title', 'لوحة التحكم')

@section('content')
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12 mb-2">
                <h3 class="content-header-title">لوحة التحكم — الراتب للسياحة</h3>
            </div>
        </div>
        <div class="content-body">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12">
                    <div class="card pull-up">
                        <div class="card-content">
                            <div class="card-body">
                                <div class="media d-flex">
                                    <div class="media-body text-left">
                                        <h3 class="primary">{{ $stats['packages'] }}</h3>
                                        <span>الباقات السياحية</span>
                                    </div>
                                    <div class="align-self-center"><i class="la la-suitcase primary font-large-2 float-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-12">
                    <div class="card pull-up">
                        <div class="card-content">
                            <div class="card-body">
                                <div class="media d-flex">
                                    <div class="media-body text-left">
                                        <h3 class="success">{{ $stats['categories'] }}</h3>
                                        <span>فئات الباقات</span>
                                    </div>
                                    <div class="align-self-center"><i class="la la-folder success font-large-2 float-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-12">
                    <div class="card pull-up">
                        <div class="card-content">
                            <div class="card-body">
                                <div class="media d-flex">
                                    <div class="media-body text-left">
                                        <h3 class="info">{{ $stats['trip_types'] }}</h3>
                                        <span>أنواع الرحلات</span>
                                    </div>
                                    <div class="align-self-center"><i class="la la-plane info font-large-2 float-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-12">
                    <div class="card pull-up">
                        <div class="card-content">
                            <div class="card-body">
                                <div class="media d-flex">
                                    <div class="media-body text-left">
                                        <h3 class="warning">{{ $stats['messages'] }}</h3>
                                        <span>رسائل جديدة</span>
                                    </div>
                                    <div class="align-self-center"><i class="la la-envelope warning font-large-2 float-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header"><h4 class="card-title">آخر الباقات</h4></div>
                        <div class="card-content">
                            <div class="card-body">
                                <table class="table table-striped table-bordered admin-datatable nowrap" data-no-sort="0,1">
                                    <thead><tr><th>الباقة</th><th>السعر</th></tr></thead>
                                    <tbody>
                                    @forelse($latestPackages as $pkg)
                                        <tr>
                                            <td><a href="{{ route('admin.packages.edit', $pkg->id) }}">{{ $pkg->title_ar }}</a></td>
                                            <td>{{ $pkg->price_from ? number_format($pkg->price_from) . ' ' . $pkg->currency : '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2">لا توجد باقات</td></tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header"><h4 class="card-title">آخر الرسائل</h4></div>
                        <div class="card-content">
                            <div class="card-body">
                                <table class="table table-striped table-bordered admin-datatable nowrap" data-no-sort="0,1">
                                    <thead><tr><th>الاسم</th><th>التاريخ</th></tr></thead>
                                    <tbody>
                                    @forelse($latestMessages as $msg)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.messages.show', $msg->id) }}">
                                                    {{ $msg->name }}
                                                    @if(!$msg->is_read) <span class="badge badge-warning">جديد</span> @endif
                                                </a>
                                            </td>
                                            <td>{{ $msg->created_at->format('Y-m-d') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2">لا توجد رسائل</td></tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
