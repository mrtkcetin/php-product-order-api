<?php
require_once "dbc.php";
header("Content-Type: application/json; charset=utf-8");

try {
    $method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case "GET":
            $result = mysqli_query($dbc, "SELECT * FROM products");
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
            
            $name = $input["name"] ?? "";
            $price = $input["price"] ?? 0;
            $stock = $input["stock"] ?? 0;

            if (empty(trim($name))) {
                http_response_code(400);
                echo json_encode(["error" => "Product Name Missing"]);
                exit;
            }

            if (!is_numeric($price) || $price < 0 || !is_numeric($stock) || $stock < 0) {
                http_response_code(400);
                echo json_encode(["error" => "Unexpected Integer Value(s)"]);
                exit;
            }

            $stmt = mysqli_prepare($dbc, "INSERT INTO products (name, price, stock) VALUES (?, ?, ?)");

            if (!$stmt) {
                http_response_code(500);
                echo json_encode(["error" => "An unexpected error occurred"]);
                exit;
            }

            mysqli_stmt_bind_param($stmt, "sdi", $name, $price, $stock);
            $stmtc = mysqli_stmt_execute($stmt);

            if (!$stmtc) {
                http_response_code(500);
                echo json_encode(["error" => "An unexpected error occurred"]);
                exit;
            }

            $newid = mysqli_insert_id($dbc);

            mysqli_stmt_close($stmt);
            http_response_code(201);
            echo json_encode(["success" => "Product added successfully", "id" => $newid]);
            exit;

        case "PUT":
            $input = json_decode(file_get_contents('php://input'), true);

            if (!is_array($input)) {
                http_response_code(400);
                echo json_encode(["error" => "Invalid Body"]);
                exit;
            }
            
            $product_id = $input["product_id"] ?? 0;
            $product_name = $input["name"] ?? "";
            $product_price = $input["price"];
            $product_stock = $input["stock"];

            if (!empty($product_price) || !empty($product_stock)) {
                if (!is_numeric($product_id) || $product_id < 0) {
                    http_response_code(400);
                    echo json_encode(["error" => "Unexpected Product ID"]);
                    exit;
                }
            }

            if (!is_numeric($product_price) || $product_price < 0 || !is_numeric($product_stock) || $product_stock < 0) {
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

            if (empty(trim($product_name))) $product_name = $name;
            if (empty($product_price)) $product_price = $price;
            if (empty($product_stock)) $product_stock = $stock;

            $stmt = mysqli_prepare($dbc, "UPDATE products SET name = ?, price = ?, stock = ? WHERE id = ?");

            if (!$stmt) {
                http_response_code(500);
                echo json_encode(["error" => "An unexpected error occurred"]);
                exit;
            }

            mysqli_stmt_bind_param($stmt, "sdii", $product_name, $product_price, $product_stock, $id);
            $stmtc = mysqli_stmt_execute($stmt);

            if (!$stmtc) {
                http_response_code(500);
                echo json_encode(["error" => "An unexpected error occurred"]);
                exit;
            }

            mysqli_stmt_close($stmt);
            http_response_code(200);
            echo json_encode(["success" => "Product updated successfully"]);
            exit;

        case "DELETE":
            $product_id = $_GET["product_id"] ?? 0;

            if (!is_numeric($product_id) || $product_id < 0) {
                http_response_code(400);
                echo json_encode(["error" => "Unexpected Product ID"]);
                exit;
            }

            // önce silinecek ürünü bul doğrula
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

            try {
                $stmt = mysqli_prepare($dbc, "DELETE FROM products WHERE id = ?");

                if (!$stmt) {
                    http_response_code(500);
                    echo json_encode(["error" => "An unexpected error occurred"]);
                    exit;
                }

                mysqli_stmt_bind_param($stmt, "i", $id);
                $stmtc = mysqli_stmt_execute($stmt);

                if (!$stmtc) {
                    http_response_code(500);
                    echo json_encode(["error" => "An unexpected error occurred"]);
                    exit;
                }
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() === 1451) {
                    http_response_code(409);
                    echo json_encode(["error" => "Cant delete because this product has active order(s)"]);
                    exit;
                }
                throw $e;
            }

            mysqli_stmt_close($stmt);
            http_response_code(200);
            echo json_encode(["success" => "Product deleted successfully"]);
            exit;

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