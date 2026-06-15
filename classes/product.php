<?php
class Product
{
    public string $id;
    public string $name;
    public string $category;
    public float $price;
    public int $instock;

    public static function findAll(): array
    {
        $conn = Database::start();
        $result = $conn->query("SELECT * FROM products");
        $products = [];

        while ($row = $result->fetch_assoc()) {
            $product = new Product();
            $product->id = $row['product_id'];
            $product->name = $row['product_name'];
            $product->category = $row['product_category'];
            $product->price = $row['product_price'];
            $product->instock = $row['product_instock'];
            $products[] = $product;
        }

        return $products;
    }

    public static function find(int $id): ?Product
    {
        $conn = Database::start();
        $id = mysqli_real_escape_string($conn, $id);
        $query = "SELECT * FROM products WHERE product_id = '$id'";
        $result = $conn->query($query);

        if ($row = $result->fetch_assoc()) {
            $product = new Product();
            $product->id = $row['product_id'];
            $product->name = $row['product_name'];
            $product->category = $row['product_category'];
            $product->price = $row['product_price'];
            $product->instock = $row['product_instock'];
            return $product;
        }

        return null;
    }

    public function add(): void
    {
        $conn = Database::start();

        $name = mysqli_real_escape_string($conn, $this->name);
        $category = $this->category !== null ? "'" . mysqli_real_escape_string($conn, $this->category) . "'" : "NULL";
        $price = $this->price;
        $instock = $this->instock;

        $sql = "
            INSERT INTO products (product_name, product_category, product_price, product_instock)
            VALUES ('$name', $category, $price, $instock)
        ";

        $conn->query($sql);
        $conn->close();
    }

    public function update(): void
    {
        $conn = Database::start();

        $id = mysqli_real_escape_string($conn, $this->id);
        $name = mysqli_real_escape_string($conn, $this->name);
        $category = mysqli_real_escape_string($conn, $this->category);
        $price = floatval($this->price);
        $instock = intval($this->instock);

        $sql = "
        UPDATE products SET
            product_name = '$name',
            product_category = '$category',
            product_price = $price,
            product_instock = $instock
        WHERE product_id = '$id'
    ";

        $conn->query($sql);
        $conn->close();
    }

    public function delete(): void
    {
        $conn = Database::start();
        $id = mysqli_real_escape_string($conn, $this->id);
        $sql = "DELETE FROM products WHERE product_id = '$id'";
        $conn->query($sql);
        $conn->close();
    }
}
