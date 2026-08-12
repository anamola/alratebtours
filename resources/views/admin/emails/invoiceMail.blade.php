<!DOCTYPE html>
<html>
<head>
    <title>فاتورة العميل</title>
</head>
<body>
<h1>{{$order->fname}}فاتوره باسم:</h1>
<p>تاريخ الفاتوره  {{$order->date}}</p>
<a href="{{route('order.invoice',$order->id)}}">إذهب إلي الطلب</a>

</body>
</html>