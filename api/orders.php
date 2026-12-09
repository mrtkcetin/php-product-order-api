<?php
require_once "dbc.php";
header("Content-Type: application/json; charset=utf-8");

try {
    $method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case "GET":
            $result = mysqli_query($dbc, "SELECT * FROM orders");
            $result = mysqli_fetch_all($result, MYSQLI_ASSOC);
            http_response_code(200);
            echo json_encode($result);
            exit;

        case "POST":
            $input = json_decode(file_get_contents('php://input'), true);

            if (!is_array($input)) {
                http_response_code(400);
                echo json_encode(["error" => "Invalid Body"]);
                exit;
            }
            
            $product_id = $input["product_id"] ?? 0;
            $quantity = $input["quantity"] ?? 0;

            if (!is_numeric($product_id) || $product_id < 0 || !is_numeric($quantity) || $quantity <= 0) {
                http_response_code(400);
                echo json_encode(["error" => "Unexpected Integer Value(s)"]);
                exit;
            }

            $stmt = mysqli_prepare($dbc, "SELECT * FROM products WHERE id = ?");

            if (!$stmt) {
                http_response_code(500);
                echo json_encode(["error" => "An unexpected error occurred"]);
                exit;
            }

            mysqli_stmt_bind_param($stmt, "i", $product_id);
            $stmtc = mysqli_stmt_execute($stmt);

            if (!$stmtc) {
                http_response_code(500);
                echo json_encode(["error" => "An unexpected error occurred"]);
                mysqli_stmt_close($stmt);
                exit;
            }

            mysqli_stmt_bind_result($stmt, $id, $name, $price, $stock);
            $found = mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if (!$found) {
                http_response_code(404);
                echo json_encode(["error" => "Product Not Found"]);
                exit;
            }

            if ($quantity > $stock) {
                http_response_code(400);
                echo json_encode(["error" => "There is no enough stock"]);
                exit;
            }

            mysqli_begin_transaction($dbc);

            try {
                // stok düşümü için update statement başlangıcı
                $stmt = mysqli_prepare($dbc, "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

                // statement sorun yaşarsa her şeyi iptal et 500 ile hata mesajı çevir
                if (!$stmt) {
                    mysqli_rollback($dbc);
                    http_response_code(500);
                    echo json_encode(["error" => "An unexpected error occurred"]);
                    exit;
                }

                // statement için değer atamaları
                mysqli_stmt_bind_param($stmt, "iii", $quantity, $id, $quantity);
                mysqli_stmt_execute($stmt);

                // stok gerçekten düşüldü mü kontrol et aksiyse (0) her şeyi iptal et 400 ile hata mesajı çevir
                if (mysqli_stmt_affected_rows($stmt) === 0) {
                    mysqli_rollback($dbc);
                    http_response_code(400);
                    echo json_encode(["error" => "There is no enough stock"]);
                    mysqli_stmt_close($stmt);
                    exit;
                }

                mysqli_stmt_close($stmt); // stok düşümü statement sonu

                $totalPrice = $quantity * $price;

                // sipariş oluşturma statement başlangıcı
                $stmt = mysqli_prepare($dbc, "INSERT INTO orders (product_id, quantity, total_price) VALUES (?, ?, ?)");
                
                // statement sorun yaşarsa her şeyi iptal et 500 ile hata mesajı çevir
                if (!$stmt) {
                    mysqli_rollback($dbc);
                    http_response_code(500);
                    echo json_encode(["error" => "An unexpected error occurred"]);
                    exit;
                }

                // statement için değer atamaları
                mysqli_stmt_bind_param($stmt, "iid", $id, $quantity, $totalPrice);
                mysqli_stmt_execute($stmt);

                // son insert işleminin idsini çek
                $newid = mysqli_insert_id($dbc);

                // şimdiye kadar sorun yaşanmadı ise işlemleri gerçekleştir
                mysqli_commit($dbc);

                // finalde 201 onay ve doğrulama, id ve totalprice mesajı gönder 
                http_response_code(201);
                echo json_encode(["success" => "Order created", "id" => $newid, "totalprice" => $totalPrice]);
                mysqli_stmt_close($stmt);
                exit;
            } catch (mysqli_sql_exception $exception) {
                mysqli_rollback($dbc);

                throw $exception;
            }

        default:
            http_response_code(405);
            echo json_encode(["error" => "Invalid request method"]);
            exit;
    }
} catch (\Throwable $th) {
    http_response_code(500);
    echo json_encode(["error" => "Server Error"]);
    exit;
}
?>