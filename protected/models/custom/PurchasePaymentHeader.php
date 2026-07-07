<?php

class PurchasePaymentHeader extends PurchasePaymentHeaderBase {
    const CN_CONSTANT = 'PPAY';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotalInvoice() {
        $total = 0.00;

        foreach ($this->purchasePaymentDetails as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->purchaseInvoiceHeader->grandTotal;

        return $total;
    }

    public function getTotalPayment() {
        $total = 0.00;

        foreach ($this->purchasePaymentDetails as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->amount;

        return $total;
    }

}