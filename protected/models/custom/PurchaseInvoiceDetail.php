<?php

class PurchaseInvoiceDetail extends PurchaseInvoiceDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getUnitPriceAfterDiscount() {
        return $this->unit_price * (1 - $this->discount / 100);
    }

    public function getTotal() {
        return $this->quantity * $this->getUnitPriceAfterDiscount();
    }

}