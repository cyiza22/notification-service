<!DOCTYPE html>
<html>
<head>
    <title>Order Delivered</title>
</head>
<body>
    <h1>Your order has been delivered!</h1>
    <p>Hi {{ $data['user_name'] }},</p>
    <p>Your order <strong>{{ $data['order_number'] }}</strong> has been delivered successfully.</p>
</body>
</html>