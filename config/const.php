<?php
return [
    "paginate" => 10, 
    "role_customer" => 0,
    "role_admin" => 1,
    "order_status" => [
        "Ordered",
        "Delivery",
        "Done",
        "Reject",
    ],
    "convert_order_status" => [
        "Ordered" => 0,
        "Delivery" => 1,
        "Done" => 2,
        "Reject" => 3,
    ]
];
?>