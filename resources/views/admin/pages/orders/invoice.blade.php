@extends('layouts.invice')
@section('content')
    {{--<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">--}}
    {{--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <style>
        /*/#invoice{/*/
        /*/padding: 30px;/*/

        /*/}/*/

        .invoice {
            position: relative;
            background-color: #FFF;
            min-height: 680px;
            padding: 15px
        }

        .invoice .header {
            padding: 10px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #3989c6;
            background:#eeee !important;
            height: 185px;
        }

        .invoice .company-details {
            text-align: right
        }

        .invoice .company-details .name {
            margin-top: 0;
            margin-bottom: 0
        }

        .invoice .contacts {
            margin-bottom: 20px
        }

        .invoice .invoice-to {
            text-align: right;
        }

        .invoice .invoice-to .to {
            margin-top: 0;
            margin-bottom: 0;
            display: inline-block;

        }

        .invoice .invoice-details {
            text-align: right
        }

        .invoice .invoice-details .invoice-id {
            margin-top: 0;
            color: #3989c6
        }

        .invoice main {
            padding-bottom: 50px
        }

        .invoice main .thanks {
            margin-top: -100px;
            font-size: 2em;
            margin-bottom: 50px;
            text-align: right;
        }

        .invoice main .notices {
            padding-left: 6px;
            text-align: right;
            border-left: 6px solid #3989c6
        }

        .invoice main .notices .notice {
            font-size: 1.2em
        }

        .invoice table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 20px;
            direction: rtl;
        }

        .invoice table td,.invoice table th {
            padding: 15px;
            background: #eee;
            border-bottom: 1px solid #fff
        }

        .invoice table th {
            white-space: nowrap;
            font-weight: 400;
            font-size: 16px
        }

        .invoice table td h3 {
            margin: 0;
            font-weight: 400;
            color: #3989c6;
            font-size: 1.2em
        }

        .invoice table .qty,.invoice table .total,.invoice table .unit {
            text-align: right;
            font-size: 1.2em
        }

        .invoice table .no {
            color: #fff;
            font-size: 1.6em;
            background: #3989c6
        }

        .invoice table .unit {
            background: #ddd
        }

        .invoice table .total {
            background: #3989c6;
            color: #fff
        }

        .invoice table tbody tr:last-child td {
            border: none
        }

        .invoice table tfoot td {
            background: 0 0;
            border-bottom: none;
            white-space: nowrap;
            text-align: right;
            padding: 10px 20px;
            font-size: 1.2em;
            border-top: 1px solid #aaa
        }

        .invoice table tfoot tr:first-child td {
            border-top: none
        }

        .invoice table tfoot tr:last-child td {
            color: #3989c6;
            font-size: 1.4em;
            border-top: 1px solid #3989c6
        }

        .invoice table tfoot tr td:first-child {
            border: none
        }

        .invoice footer {
            width: 100%;
            text-align: center;
            color: #777;
            border-top: 1px solid #aaa;
            padding: 8px 0
        }

        @media print {
            .invoice {
                font-size: 11px!important;
                overflow: hidden!important
            }

            .invoice footer {
                position: absolute;
                bottom: 10px;
                page-break-after: always
            }

            .invoice>div:last-child {
                page-break-before: always
            }
        }

        @media print
        {
            .no-print, .no-print *
            {
                display: none !important;
            }
            #invoice{
                width: 700px !important;}
        }
    </style>
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row no-print">
                <div class="content-header-left col-md-6 col-12 mb-2">
                    <h3 class="content-header-title"> الاقسام الرئيسية </h3>
                    <div class="row breadcrumbs-top">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item active"> <a href="{{route('admin.orders')}}">الطلبات</a>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div id="invoice" style="width: 100%">
                <div class="toolbar hidden-print no-print">
                    <div class="text-right">
                        <button id="printInvoice" class="btn btn-info"><i class="fa fa-print"></i> Print</button>
                    </div>
                    <hr>
                </div>
                <br>
                <br>
                <br>
                <div class="invoice overflow-auto">

                    <div class="container header">

                        <div class="row" style="height: 100%;" >

                            <div class="col-5 company-details " style="margin-right: 20px">

                                <h2 class="name">
                                    {{$order->governorate->governorate_name_ar}}
                                </h2>
                                <h5>{{$order->street}} - {{$order->city->city_name_ar}}</h5>
                                <h5>{{$order->phone}}</h5>
                                <h5>{{$order->email}}</h5>

                            </div>

                            <div class="col-4">
                                <img  style="  width: 119px;   margin: 12px 92px;  " src="{{ asset('front/rateb/newlogo1.png') }}"  />
                            </div>

                        </div>
                    </div>
                    <div class="container-fluid">
                        <main>
                            <div class="row contacts">
                                <div class="col invoice-to">
                                    <div class="text-gray-light" style="display: inline-block;">فاتوره باسم:</div>
                                    <h2 class="to">{{$order->fname}}</h2>
                                    <br>
                                    <div class="text-gray-light" style="display: inline-block;"> البريد الالكتروني:</div>

                                    <h2 class="email"><a href="mailto:john@example.com">{{$order->user->email}}</a></h2>

                                </div>
                                <div class="col invoice-details">
                                    <h1 class="invoice-id">تاريخ الفاتوره  {{$order->date}}</h1>
                                    {{--                            <div class="date">Date of Invoice: 01/10/2018</div>--}}
                                    {{--                            <div class="date">Due Date: 30/10/2018</div>--}}
                                </div>
                            </div>
                            <table border="0" cellspacing="0" cellpadding="0">
                                <thead>
                                <tr>
                                    <th class="text-center">صورة النتج</th>
                                    <th class="text-center">اسم المنتج</th>
                                    <th class="text-center">السعر</th>
                                    <th class="text-center">الكميه</th>
                                    <th class="text-center">الاجمالي</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($orderProducts as $orderProduct)
                                    @php $price =$orderProduct->product->price_after_discount?$orderProduct->product->price_after_discount :$orderProduct->product->price_before_discount

                                    @endphp

                                    <tr>
                                        <td> <img style="width: 150px; height: 100px;" src="{{$orderProduct->product->ImagePath}}" width="150"></td>
                                        <td class="text-center"><h3>
                                                {{$orderProduct->product->title_ar}}
                                            </h3>
                                        </td>
                                        <td class="unit">{{$price}}</td>
                                        <td class="qty">{{$orderProduct->quantity}}</td>
                                        <td class="total">  جنية{{$price*$orderProduct->quantity}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="2"></td>
                                    <td colspan="2">المجموع</td>
                                    <td>   جنية{{$orderProduct->order->total_order_price}}</td>
                                </tr>
                                {{--<tr>--}}
                                {{--<td colspan="2"></td>--}}
                                {{--<td colspan="2">TAX 25%</td>--}}
                                {{--<td>$1,300.00</td>--}}
                                {{--</tr>--}}
                                <tr>
                                    <td colspan="2"></td>
                                    <td colspan="2">الاجمالي</td>
                                    <td>   جنية{{$orderProduct->order->total_order_price}}</td>
                                </tr>
                                </tfoot>
                            </table>
                            <div class="thanks">شكر لك!</div>
                            <div class="notices">
                                <div>ملاحظه:</div>
                                <div class="notice">سيتم الغاء الفاتوره بعد 30 يوم من الدفع</div>
                            </div>
                        </main>
                    </div>
                    <footer>
                        تعتبر هذا الفاتوره غير صالحه بدون توقيع                </footer>
                </div>
                <!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
                <div></div>
            </div>
            <script>
                $('#printInvoice').click(function(){
                    Popup($('.invoice')[0].outerHTML);
                    function Popup(data)
                    {
                        window.print();
                        return true;
                    }
                });
            </script>
        </div>
    </div>

@stop
