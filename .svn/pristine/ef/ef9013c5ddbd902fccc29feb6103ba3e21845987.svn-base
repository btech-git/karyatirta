<?php

class SaleOrderDetail extends SaleOrderDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getUnitPriceAfterDiscount() {
        return $this->unit_price / 1.1 * (1 - $this->discount / 100);
    }

    public function getTotal() {
        return $this->quantity * $this->unitPriceAfterDiscount;
    }
    
    public function getTotalBeforeDiscount() {
        return $this->quantity * ($this->unit_price / 1.1);
    }
    
    public function getPpn() {
        if ($this->saleOrderHeader->is_tax)
            return $this->getTotal() * 10 / 100;
        else
            return 0;
    }
    
    public function getAveragePrice()
    {
        return $this->quantity * $this->average_purchase_price;
    }
    
//    public function getMemoUnitPriceAfterDiscount() {
//        $price = $this->memoUnitPrice * (1 - $this->discount / 100);
//        
//        return ($price % 100 === 0) ? $price : 100 * (intval($price / 100) + 1);
//    }
    
    public function getMemoUnitPrice() {
        $price = $this->unit_price / 1.1 * (1 - $this->discount / 100);        
        
        return ($price % 100 === 0) ? $price : 100 * (intval($price / 100) + 1);
    }    
    
    public function getMemoTotal() {
//        $total = ;
        return  $this->quantity * $this->memoUnitPrice;
    }  
    
    public function getMemoPpn() {
        return $this->getMemoTotal() * 10 / 100;
    }  

    public function getReportTotalAfterTax() {
        return $this->ppn + $this->total;
    }    
}