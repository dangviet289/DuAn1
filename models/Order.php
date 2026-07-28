<?php

class Order
{
    public static function getAll()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM orders ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
