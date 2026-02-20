<?php

namespace Fixtures\Models;

class OrderStatus {
    const PENDING = 'PENDING';
    const CONFIRMED = 'CONFIRMED';
    const DELIVERED = 'DELIVERED';
}

class OrderItem {
    private $product_id;
    private $quantity;
    private $price;

    public function __construct($product_id, $quantity, $price) {
        $this->product_id = $product_id;
        $this->quantity = $quantity;
        $this->price = $price;
    }

    public function getSubtotal() {
        return $this->price * $this->quantity;
    }
}

class Order {
    private $id;
    private $items = array();
    private $status;
    private $created_at;

    public function __construct($id) {
        $this->id = $id;
        $this->status = OrderStatus::PENDING;
        $this->created_at = date('Y-m-d H:i:s');
    }

    public function addItem(OrderItem $item) {
        array_push($this->items, $item);
    }

    public function calculateTotal() {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getSubtotal();
        }
        return $total;
    }

    public function getId() {
        return $this->id;
    }
}
?>
