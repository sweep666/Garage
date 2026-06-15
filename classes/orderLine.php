<?php

class OrderLine
{
    public string $id;
    public string $order_id;
    public string $product_id;
    public int $quantity;

    public static function findByOrderId(int $orderId): array
    {
        $conn = Database::start();
        $orderId = mysqli_real_escape_string($conn, $orderId);
        $query = "SELECT * FROM order_lines WHERE order_line_order_id = '$orderId'";
        $result = $conn->query($query);

        $orderLines = [];
        while ($row = $result->fetch_assoc()) {
            $line = new OrderLine();
            $line->id = $row['order_line_id'];
            $line->order_id = $row['order_line_order_id'];
            $line->product_id = $row['order_line_product_id'];
            $line->quantity = (int)$row['order_line_quantity'];
            $orderLines[] = $line;
        }
        $conn->close();
        return $orderLines;
    }
}
