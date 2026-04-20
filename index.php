<?php
header("Content-Type: application/json");

// sample data (temporary, no database yet)
$products = [
    ["id" => 1, "product" => "Laptop", "price" => 50000],
    ["id" => 2, "product" => "Phone", "price" => 20000]
];

$method = $_SERVER['REQUEST_METHOD'];

// GET → retrieve products
if ($method === 'GET') {
    echo json_encode($products);
}

// POST → create product
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    // simple validation
    if (!isset($data['product']) || !isset($data['price'])) {
        echo json_encode(["message" => "Invalid input"]);
        exit;
    }

    // simulate storing data
    $newProduct = [
        "id" => count($products) + 1,
        "product" => $data['product'],
        "price" => $data['price']
    ];

    echo json_encode([
        "message" => "Product created",
        "data" => $newProduct
    ]);
}

// PUT → update product (basic demo)
elseif ($method === 'PUT') {
    echo json_encode(["message" => "Update logic here"]);
}

// DELETE → delete product (basic demo)
elseif ($method === 'DELETE') {
    echo json_encode(["message" => "Delete logic here"]);
}

// invalid method
else {
    echo json_encode(["message" => "Method not allowed"]);
}