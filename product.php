session_start();

$products = ["Laptop", "Phone", "Headset"];

if (isset($_GET['add'])) {
    $_SESSION['cart'][] = $_GET['add'];
}

foreach ($products as $product) {
    echo "$product 
    <a href='?add=$product'>Add to Cart</a><br>";
}