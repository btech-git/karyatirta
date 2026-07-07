<?php

class Adjustment extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $adjustmentHeader = AdjustmentHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($adjustmentHeader !== null)
            $this->header->setCodeNumber($adjustmentHeader->cn_ordinal, $adjustmentHeader->cn_month, $adjustmentHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {
        $product = Product::model()->findByPk($id);

        if ($product !== null) {
            $exist = false;
            foreach ($this->details as $i => $detail) {
                if ($product->id === $detail->product_id) {
                    $exist = true;
                    break;
                }
            }

            if ($exist)
                $this->details[$i]->quantity_adjustment++;
            else {
                $detail = new AdjustmentDetail();
                $detail->product_id = $product->id;
                $this->details[] = $detail;
            }
        }
    }

    public function removeProductAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function updateProducts() {
        foreach ($this->details as $detail)
            $detail->quantity_current = $detail->getCurrentStock($this->header->warehouse_id);
    }

    public function validate() {
        $headerValidate = PurchaseHeader::model()->findByAttributes(array('cn_ordinal' => $this->header->cn_ordinal));
        if ($headerValidate && $headerValidate->id != $this->header->id)
            $valid = FALSE;
        else
            $valid = TRUE;

        $valid = $this->header->validate() && $valid;

        if (!$valid)
            $this->header->addError('error', 'Header Error');

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('quantity_current', 'quantity_adjustment', 'product_id');
                $valid = $detail->validate($fields);
            }
        }
        else
            $valid = false;

        return $valid;
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && $this->flush();
            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function flush() {
//        AccountJournal::model()->deleteAllByAttributes(array(
//            'transaction_number' => $this->header->getCodeNumber(AdjustmentHeader::CN_CONSTANT),
//            'transaction_type' => AccountingJournalHelper::SALE_RETURN,
//        ));
        Inventory::model()->deleteAllByAttributes(array(
            'transaction_ordinal' => $this->header->cn_ordinal,
            'transaction_month' => $this->header->cn_month,
            'transaction_year' => $this->header->cn_year,
            'transaction_type' => 5,
        ));

        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
//			if($detail->quantity_adjustment <= 0) continue;

            if ($detail->isNewRecord)
                $detail->adjustment_header_id = $this->header->id;

            $valid = $valid && $detail->save(false);

            $quantityDifference = $detail->quantity_adjustment - $detail->quantity_current;
            $quantityDifferencePositive = $quantityDifference * -1;
            $cogsAmount = 0;

//            if ($quantityDifference < 0) {
//                $this->currentDetail = $detail;
//                $valid = $this->processCogs($quantityDifferencePositive) && $valid;
//            } else {
//                $cogsTransaction = Cogs::model()->find(array(
//                    'condition' => 'product_color_size_id = :product_color_size_id AND quantity_in > 0 AND (id_out IS NOT NULL)',
//                    'params' => array(':product_color_size_id' => $detail->product_color_size_id),
//                    'order' => 'id DESC',
//                        ));
//
//                $newCogs = new Cogs();
//                $newCogs->price = $cogsTransaction->price;
//                $newCogs->quantity_out = 0;
//                $newCogs->quantity_in = $quantityDifference;
//                $newCogs->product_color_size_id = $detail->product_color_size_id;
//                $newCogs->id_in = $detail->id;
//
//                $valid = $newCogs->save() && $valid;
//            }


            $inventory = new Inventory();
            $inventory->transaction_ordinal = $this->header->cn_ordinal;
            $inventory->transaction_month = $this->header->cn_month;
            $inventory->transaction_year = $this->header->cn_year;
            $inventory->transaction_type = 5;
            $inventory->transaction_subject = 'adjustment';
            $inventory->product_id = $detail->product_id;
            $inventory->admin_id = $this->header->admin_id;
            $inventory->date = $this->header->date;
            $inventory->quantity_in = $quantityDifference;
            $inventory->price = $detail->product->averagePurchasePrice;
            $inventory->warehouse_id = $this->header->warehouse_id;

            $valid = $valid && $inventory->save(false);

            $totalJournal = 0;
//            if ($quantityDifference < 0) {
//                $allCogs = Cogs::model()->findAllByAttributes(array('id_out' => $detail->id));
//                foreach ($allCogs as $cogs)
//                    $totalJournal += $cogs->price * $cogs->quantity_out;
//            } else {
//                $allCogs = Cogs::model()->findAllByAttributes(array('id_in' => $detail->id));
//                foreach ($allCogs as $cogs)
//                    $totalJournal += $cogs->price * $cogs->quantity_out;
//            }
//            $accountingJournalDebit = AccountingJournalHelper::make(
//                            'debit', $this->header->getCodeNumber(AdjustmentHeader::CN_CONSTANT), AccountingJournalHelper::ADJUSTMENT_STOK, $detail->productColorSize->productColor->product->productCategory->account_id, $totalJournal, 'ADJUSTMENT INVENTORY', $this->header->note, $this->header->date, $this->header->admin_id
//            );
//
//            $valid = $accountingJournalDebit->save() && $valid;
//
//            $accountingJournalCredit = AccountingJournalHelper::make(
//                            'credit', $this->header->getCodeNumber(AdjustmentHeader::CN_CONSTANT), AccountingJournalHelper::ADJUSTMENT_STOK, $detail->productColorSize->productColor->product->productCategory->account_id_cogs, $totalJournal, 'ADJUSTMENT COGS', $this->header->note, $this->header->date, $this->header->admin_id
//            );
//
//            $valid = $accountingJournalCredit->save() && $valid;
        }

        return $valid;
    }

//    public function saveCogs($cogsTransaction, $quantityReceive, $quantitySale) {
//        $valid = true;
//
//        $cogs = new Cogs();
//        $cogs->quantity_in = $quantityReceive;
//        $cogs->quantity_out = $quantitySale;
//        $cogs->price = $cogsTransaction->price;
//        $cogs->product_color_size_id = $this->currentDetail->product_color_size_id;
//        $cogs->id_out = $this->currentDetail->id;
//        $cogs->id_in = $cogsTransaction->id_in;
//
//        $valid = $cogs->save(false) && $valid;
//
//        return $valid;
//    }
//    
    public function getSubTotalQuantity() {
        $total = 0.00;

        foreach ($this->details as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->quantity_adjustment;

        return $total;
    }

}
