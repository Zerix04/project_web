<?php
include ROOT_PATH . '/config/database.php';
include ROOT_PATH . '/models/User.php';
include ROOT_PATH . '/models/Product.php';
include ROOT_PATH . '/models/Category.php';
include ROOT_PATH . '/models/Order.php';
include ROOT_PATH . '/models/Promo.php';
include ROOT_PATH . '/models/Notification.php';

class AdminController {
    private $db;
    private $user;
    private $product;
    private $category;
    private $order;
    private $promo;
    private $notification;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
        $this->product = new Product($this->db);
        $this->category = new Category($this->db);
        $this->order = new Order($this->db);
        $this->promo = new Promo($this->db);
        $this->notification = new Notification($this->db);
    }

 public function login($email, $password) {
    $result = $this->user->login($email, $password);
    if ($result) {
        echo "Login berhasil: " . print_r($result, true);
        $_SESSION['user_id'] = $result['id'];
        $_SESSION['role'] = 'admin';
        header("Location:index.php?page=admin/dashboard");
    } else {
        echo "Login gagal. Email: $email, Password: $password. Hash input: " . md5($password) . ". Cek DB.";
    }



}

    public function dashboard() {

    include ROOT_PATH . '/views/admin/dashboard.php';
}

    public function manageCategories() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->category->name = $_POST['name'];
            $this->category->description = $_POST['description'];
            $this->category->create();
        }
        $stmt = $this->category->readAll();
        include './views/admin/manage_categories.php';
    }

    public function manageProducts() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Handle product creation
            if (isset($_POST['name']) && isset($_POST['price'])) {
                $this->product->name = $_POST['name'];
                $this->product->description = $_POST['description'];
                $this->product->price = $_POST['price'];
                $this->product->stock = $_POST['stock'];
                $this->product->category_id = $_POST['category_id'];
                $this->product->image = $_POST['image'];
                $this->product->create();
            }

            if (isset($_POST['update_stock']) && isset($_POST['product_id']) && isset($_POST['new_stock'])) {
                $this->product->updateStock($_POST['product_id'], $_POST['new_stock']);
            }
        }
        $stmt = $this->product->readAll();
        include './views/admin/manage_products.php';
    }

    public function manageOrders() {
        if (isset($_POST['update_status'])) {
            $this->order->updateStatus($_POST['order_id'], $_POST['status']);
            $this->notification->create($_POST['user_id'], "Order status updated to " . $_POST['status'], 'order');
        }
        $stmt = $this->order->readAll();
        include './views/admin/manage_orders.php';
    }

    public function reports() {
        $query = "SELECT SUM(total) as total_sales FROM orders WHERE status = 'delivered'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $total_sales = $result['total_sales'];
        include './views/admin/reports.php';
    }
}
?>