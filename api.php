<?php
// config.php - Database Configuration
class Database {
    private $host = "127.0.0.1";
    private $db_name = "db_printcore";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8mb4");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// ============================================
// api/auth/login.php - User Authentication
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->password)) {
    $query = "SELECT user_id, username, password_hash, role, email FROM users WHERE username = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":username", $data->username);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if(password_verify($data->password, $row['password_hash'])) {
            session_start();
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            
            http_response_code(200);
            echo json_encode(array(
                "message" => "Login successful",
                "user" => array(
                    "user_id" => $row['user_id'],
                    "username" => $row['username'],
                    "role" => $row['role']
                )
            ));
        } else {
            http_response_code(401);
            echo json_encode(array("message" => "Invalid password"));
        }
    } else {
        http_response_code(401);
        echo json_encode(array("message" => "User not found"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data"));
}
?>

// ============================================
// api/products/read.php - Get All Products
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          ORDER BY p.name";

$stmt = $db->prepare($query);
$stmt->execute();

$products_arr = array();
$products_arr["records"] = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $product_item = array(
        "product_id" => $row['product_id'],
        "name" => $row['name'],
        "sku" => $row['sku'],
        "description" => $row['description'],
        "price" => $row['price'],
        "stock_price" => $row['stock_price'],
        "category_id" => $row['category_id'],
        "category_name" => $row['category_name']
    );
    array_push($products_arr["records"], $product_item);
}

http_response_code(200);
echo json_encode($products_arr);
?>

// ============================================
// api/products/create.php - Add New Product
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->name) && !empty($data->sku) && !empty($data->price)) {
    $query = "INSERT INTO products (name, sku, description, price, stock_price, category_id) 
              VALUES (:name, :sku, :description, :price, :stock_price, :category_id)";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(":name", $data->name);
    $stmt->bindParam(":sku", $data->sku);
    $stmt->bindParam(":description", $data->description);
    $stmt->bindParam(":price", $data->price);
    $stmt->bindParam(":stock_price", $data->stock_price);
    $stmt->bindParam(":category_id", $data->category_id);
    
    if($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array("message" => "Product created successfully", "product_id" => $db->lastInsertId()));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create product"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data"));
}
?>

// ============================================
// api/sales/create.php - Create New Sale
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->items) && count($data->items) > 0) {
    try {
        $db->beginTransaction();
        
        // Calculate total
        $total_amount = 0;
        foreach($data->items as $item) {
            $total_amount += $item->price * $item->quantity;
        }
        
        // Insert into sales table
        $query = "INSERT INTO sales (customer_id, user_id, total_amount, payment_method, status) 
                  VALUES (:customer_id, :user_id, :total_amount, :payment_method, 'completed')";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":customer_id", $data->customer_id);
        $stmt->bindParam(":user_id", $data->user_id);
        $stmt->bindParam(":total_amount", $total_amount);
        $stmt->bindParam(":payment_method", $data->payment_method);
        $stmt->execute();
        
        $order_id = $db->lastInsertId();
        
        // Insert into orders table
        $query = "INSERT INTO orders (order_id, customer_id, status) 
                  VALUES (:order_id, :customer_id, 'completed')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":order_id", $order_id);
        $stmt->bindParam(":customer_id", $data->customer_id);
        $stmt->execute();
        
        // Insert order items and update stock
        foreach($data->items as $item) {
            // Insert order item
            $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                      VALUES (:order_id, :product_id, :quantity, :price)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":order_id", $order_id);
            $stmt->bindParam(":product_id", $item->product_id);
            $stmt->bindParam(":quantity", $item->quantity);
            $stmt->bindParam(":price", $item->price);
            $stmt->execute();
            
            // Record stock out
            $query = "INSERT INTO stock_out (product_id, qty_out) VALUES (:product_id, :qty_out)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":product_id", $item->product_id);
            $stmt->bindParam(":qty_out", $item->quantity);
            $stmt->execute();
        }
        
        // Add loyalty points if customer exists
        if(!empty($data->customer_id)) {
            $points_earned = floor($total_amount);
            $query = "INSERT INTO loyalty_txn_earned (customer_id, points_earned) 
                      VALUES (:customer_id, :points_earned)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":customer_id", $data->customer_id);
            $stmt->bindParam(":points_earned", $points_earned);
            $stmt->execute();
        }
        
        $db->commit();
        
        http_response_code(201);
        echo json_encode(array(
            "message" => "Sale created successfully",
            "order_id" => $order_id,
            "total_amount" => $total_amount,
            "points_earned" => isset($points_earned) ? $points_earned : 0
        ));
        
    } catch(Exception $e) {
        $db->rollBack();
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create sale: " . $e->getMessage()));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Cart is empty"));
}
?>

// ============================================
// api/customers/read.php - Get All Customers
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT c.*, u.username,
          (SELECT COALESCE(SUM(points_earned), 0) FROM loyalty_txn_earned WHERE customer_id = c.customer_id) -
          (SELECT COALESCE(SUM(points_redeemed), 0) FROM loyalty_txn_redeemed WHERE customer_id = c.customer_id) as points_balance
          FROM customers c
          LEFT JOIN users u ON c.user_id = u.user_id
          ORDER BY c.created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute();

$customers_arr = array();
$customers_arr["records"] = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $customer_item = array(
        "customer_id" => $row['customer_id'],
        "user_id" => $row['user_id'],
        "username" => $row['username'],
        "email" => $row['email'],
        "phone" => $row['phone'],
        "address" => $row['address'],
        "points_balance" => $row['points_balance'],
        "created_at" => $row['created_at']
    );
    array_push($customers_arr["records"], $customer_item);
}

http_response_code(200);
echo json_encode($customers_arr);
?>

// ============================================
// api/customers/create.php - Add New Customer
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->email) && !empty($data->user_id)) {
    $query = "INSERT INTO customers (user_id, email, phone, address) 
              VALUES (:user_id, :email, :phone, :address)";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(":user_id", $data->user_id);
    $stmt->bindParam(":email", $data->email);
    $stmt->bindParam(":phone", $data->phone);
    $stmt->bindParam(":address", $data->address);
    
    if($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array("message" => "Customer created successfully", "customer_id" => $db->lastInsertId()));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create customer"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data"));
}
?>

// ============================================
// api/loyalty/earn.php - Add Loyalty Points
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->customer_id) && !empty($data->points_earned)) {
    $query = "INSERT INTO loyalty_txn_earned (customer_id, points_earned) 
              VALUES (:customer_id, :points_earned)";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(":customer_id", $data->customer_id);
    $stmt->bindParam(":points_earned", $data->points_earned);
    
    if($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array("message" => "Points added successfully"));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to add points"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data"));
}
?>

// ============================================
// api/loyalty/redeem.php - Redeem Loyalty Points
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->customer_id) && !empty($data->points_redeemed)) {
    // Check current balance
    $query = "SELECT 
              (SELECT COALESCE(SUM(points_earned), 0) FROM loyalty_txn_earned WHERE customer_id = :customer_id) -
              (SELECT COALESCE(SUM(points_redeemed), 0) FROM loyalty_txn_redeemed WHERE customer_id = :customer_id) as balance";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":customer_id", $data->customer_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($row['balance'] >= $data->points_redeemed) {
        $query = "INSERT INTO loyalty_txn_redeemed (customer_id, points_redeemed) 
                  VALUES (:customer_id, :points_redeemed)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":customer_id", $data->customer_id);
        $stmt->bindParam(":points_redeemed", $data->points_redeemed);
        
        if($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array(
                "message" => "Points redeemed successfully",
                "new_balance" => $row['balance'] - $data->points_redeemed
            ));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to redeem points"));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Insufficient points balance"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data"));
}
?>

// ============================================
// api/stock/add.php - Add Stock (Stock In)
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->product_id) && !empty($data->qty_in)) {
    $query = "INSERT INTO stock_in (product_id, qty_in) VALUES (:product_id, :qty_in)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":product_id", $data->product_id);
    $stmt->bindParam(":qty_in", $data->qty_in);
    
    if($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array("message" => "Stock added successfully"));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to add stock"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data"));
}
?>

// ============================================
// api/stock/current.php - Get Current Stock Levels
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT 
          p.product_id,
          p.name,
          p.sku,
          COALESCE(SUM(si.qty_in), 0) as total_in,
          COALESCE(SUM(so.qty_out), 0) as total_out,
          (COALESCE(SUM(si.qty_in), 0) - COALESCE(SUM(so.qty_out), 0)) as current_stock
          FROM products p
          LEFT JOIN stock_in si ON p.product_id = si.product_id
          LEFT JOIN stock_out so ON p.product_id = so.product_id
          GROUP BY p.product_id, p.name, p.sku
          ORDER BY p.name";

$stmt = $db->prepare($query);
$stmt->execute();

$stock_arr = array();
$stock_arr["records"] = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $stock_item = array(
        "product_id" => $row['product_id'],
        "name" => $row['name'],
        "sku" => $row['sku'],
        "total_in" => $row['total_in'],
        "total_out" => $row['total_out'],
        "current_stock" => $row['current_stock']
    );
    array_push($stock_arr["records"], $stock_item);
}

http_response_code(200);
echo json_encode($stock_arr);
?>

// ============================================
// api/dashboard/stats.php - Get Dashboard Statistics
// ============================================
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config.php';

$database = new Database();
$db = $database->getConnection();

$stats = array();

// Today's sales
$query = "SELECT COALESCE(SUM(total_amount), 0) as today_sales 
          FROM sales 
          WHERE DATE(order_date) = CURDATE()";
$stmt = $db->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$stats['today_sales'] = $row['today_sales'];

// Total products
$query = "SELECT COUNT(*) as total_products FROM products";
$stmt = $db->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$stats['total_products'] = $row['total_products'];

// Active customers
$query = "SELECT COUNT(*) as active_customers FROM customers";
$stmt = $db->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$stats['active_customers'] = $row['active_customers'];

// Total points earned
$query = "SELECT COALESCE(SUM(points_earned), 0) as total_earned FROM loyalty_txn_earned";
$stmt = $db->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$stats['total_points_earned'] = $row['total_earned'];

// Total points redeemed
$query = "SELECT COALESCE(SUM(points_redeemed), 0) as total_redeemed FROM loyalty_txn_redeemed";
$stmt = $db->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$stats['total_points_redeemed'] = $row['total_redeemed'];

// Recent sales (last 10)
$query = "SELECT s.order_id, s.total_amount, s.order_date, s.status, 
          c.email as customer_email
          FROM sales s
          LEFT JOIN customers c ON s.customer_id = c.customer_id
          ORDER BY s.order_date DESC
          LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_sales = array();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    array_push($recent_sales, $row);
}
$stats['recent_sales'] = $recent_sales;

http_response_code(200);
echo json_encode($stats);
?>