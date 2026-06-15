<?php
class Order
{
    public string $id;
    public string $customer_id;
    public string $date;
    public bool $paid;

    public static function findAll(): array
    {
        $conn = Database::start();
        $result = $conn->query("SELECT * FROM orders");
        $orders = [];

        while ($row = $result->fetch_assoc()) {
            $order = new Order();
            $order->id = $row['order_id'];
            $order->customer_id = $row['order_customer_id'];
            $order->date = $row['order_date'];
            $order->paid = (bool)$row['order_paid'];
            $orders[] = $order;
        }

        $conn->close();
        return $orders;
    }
    public static function find(int $id): ?Order
    {
        $conn = Database::start();
        $id = mysqli_real_escape_string($conn, $id);
        $query = "SELECT * FROM orders WHERE order_id = '$id'";
        $result = $conn->query($query);
        if ($row = $result->fetch_assoc()) {
            $order = new Order();
            $order->id = $row['order_id'];
            $order->customer_id = $row['order_customer_id'];
            $order->date = $row['order_date'];
            $order->paid = (bool)$row['order_paid'];
            $conn->close();
            return $order;
        }
        $conn->close();
        return null;
    }
}
