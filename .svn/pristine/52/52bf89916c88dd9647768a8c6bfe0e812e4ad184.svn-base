<?php

class SaleIndentHeader extends SaleIndentHeaderBase {
    const CN_CONSTANT = 'SID';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->saleIndentDetails as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->total;

        return $total;
    }

    public function getTotalQuantity() {
        $total = 0.00;

        foreach ($this->saleIndentDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->quantity;
        }

        return $total;
    }

    public function getGrandTotal() {
        return $this->getSubTotal();
    }

}