@extends('layouts.admin')

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2">
                    <h3 class="content-header-title"> الاقسام الرئيسية </h3>
                    <div class="row breadcrumbs-top">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item active"> الطلبات
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- DOM - jQuery events table -->
                <section id="dom">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">الطلبات  </h4>
                                    <a class="heading-elements-toggle"><i
                                            class="la la-ellipsis-v font-medium-3"></i></a>
                                    <div class="heading-elements">
                                        <ul class="list-inline mb-0">
                                            <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                            <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                            <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                            <li><a data-action="close"><i class="ft-x"></i></a></li>
                                        </ul>
                                    </div>
                                </div>

                                @include('admin.includes.alerts.success')
                                @include('admin.includes.alerts.errors')

                                <div class="card-content collapse show">
                                    <div class="card-body card-dashboard">
                                        <table
                                            class="table display nowrap table-striped table-bordered scroll-horizontal">
                                            <thead class="">
                                            <tr>
                                                <th>اسم العميل </th>
                                                <th> رقم الطلب </th>
                                                <th>تاريخ الطلب</th>
                                                <th>حالة الطلب</th>
                                                <th>المبلغ</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                            </thead>
                                            <tbody>

                                            @isset($orders)

                                                @foreach($orders as $order)
                                                    <tr>
                                                        <td>{{$order->fname}}</td>
                                                        <td>{{$order->order_number}}</td>
                                                        <td>{{$order->date}}</td>
                                                        <td>
                                                            <input type="hidden" name="id" class="order_id" value="{{$order->id}}">
                                                            <select class="form-control order_status"  name="status" style="width:110px">
                                                            <option value="pending" {{$order->status == 'pending'? 'selected':''}}>إنتظار</option>
                                                            <option value="finished" {{$order->status == 'finished'? 'selected':''}}>تم التسليم</option>
                                                        </select> 
                                                           </td>
                                                        <td>{{$order->total_order_price}}</td>
                                                        <td>
                                                            <div class="btn-group" role="group"
                                                                 aria-label="Basic example">
                                                                <a href="{{route('order.invoice',$order->id)}}"
                                                                   class="btn btn-outline-primary btn-min-width box-shadow-3 mr-1 mb-1">الفاتوة</a>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            @endisset


                                            </tbody>
                                        </table>
                                        <div class="justify-content-center d-flex">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
@section('script')

    <script>

        $('.order_status').change(function(){
            var id = $('.order_id').val();
            // alert(id);

            var url ='{{route('order.status',":id")}}';
            $.ajax({
                url:url.replace(':id',id) ,
                type: "get",
                data:{
                    status :$(this).val()
                },

                success: function(response){
                    // alert(response.data);
                }

            });
        });
    </script>
    @stop
