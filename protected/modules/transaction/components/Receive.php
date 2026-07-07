<?php

class Receive extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $receiveHeader = ReceiveHeader::model()->find(array(
            'order' => 'id DESC',
        ));

        if ($receiveHeader !== null)
            $this->header->setCodeNumber($receiveHeader->cn_ordinal, $receiveHeader->cn_month, $receiveHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetailByPurchase($id) {
        $sql = SqlViewGenerator::purchaseQuantityRemaining() . "
				WHERE p.purchase_header_id = :purchase_header_id
				HAVING quantity_purchased > 0
				ORDER BY p.id";

        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, array(':purchase_header_id' => $id));

        $this->details = array();

        foreach ($resultSet as $row) {
            $detail = new ReceiveDetail();
            $detail->purchase_detail_id = $row['purchase_detail_id'];
            $this->details[] = $detail;
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function validate() {
        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        $valid = $valid && $this->validateDetailsCount();
        $valid = $valid && $this->validateDetailsUnique();

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('quantity', 'purchase_detail_id');
                $valid = $valid && $detail->validate($fields);

                if ($detail->quantity > $detail->purchaseDetail->quantity) {
                    $valid = FALSE;
                    $this->header->addError('error', 'Quantity terima lebih besar dari quantity order');
                }
            }
        }
        else
            $valid = false;

        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

    public function validateDetailsUnique() {
        $valid = true;

        $detailsCount = count($this->details);
        for ($i = 0; $i < $detailsCount; $i++) {
            for ($j = $i; $j < $detailsCount; $j++) {
                if ($i === $j)
                    continue;

                if ($this->details[$i]->purchase_detail_id === $this->details[$j]->purchase_detail_id) {
                    $valid = false;
                    $this->header->addError('error', 'Purchase Detail tidak boleh sama.');
                    break;
                }
            }
        }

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
        $valid = $this->header->save(false);
//		$skip = 0;	//counter for skipping because zero quantity user input
        //delete previous inventory
        Inventory::model()->deleteAllByAttributes(array(
            'transaction_ordinal' => $this->header->cn_ordinal,
            'transaction_month' => $this->header->cn_month,
            'transaction_year' => $this->header->cn_year,
            'transaction_type' => 2,
        ));

//        AccountJournal::model()->deleteAllByAttributes(array(
//            'transaction_number' => $this->header->getCodeNumber(ReceiveHeader::CN_CONSTANT),
//            'transaction_type' => AccountingJournalHelper::RECEIVE,
//        ));

        foreach ($this->details as $detail) {
//			Cogs::model()->deleteAllByAttributes(array(
//				'product_color_size_id' => $detail->purchaseDetail->product_color_size_id,
//				'id_in' => $detail->id,
//				'id_out' => NULL,
//			));
            if ($detail->quantity <= 0)
                continue;

            if ($detail->isNewRecord) {
                $detail->receive_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            } else {
                if ((int) $detail->is_inactive === 1 && !$this->header->purchaseInvoiceDetails) {
                    $detail->delete();
                    continue;
                }
                else
                    $valid = $valid && $detail->save(false);
            }

//            $productColorSize = $detail->purchaseDetail->productColorSize;
//            $stock = $productColorSize->getInventoryStock();
//
//            $weightCogs = (($detail->quantity * $detail->purchaseDetail->unit_price * (1 - ($detail->purchaseDetail->purchaseHeader->discount / 100))) + ($stock * $productColorSize->weighted_cogs)) / ($detail->quantity + $stock);
//            $productColorSize->weighted_cogs = $weightCogs;
//
//            $valid = $valid && $productColorSize->save(true, array('weighted_cogs'));

            //add new inventory
            if ((int) $detail->is_inactive === 0) {
                $inventory = new Inventory();
                $inventory->transaction_ordinal = $this->header->cn_ordinal;
                $inventory->transaction_month = $this->header->cn_month;
                $inventory->transaction_year = $this->header->cn_year;
                $inventory->transaction_type = 2;
                $inventory->transaction_subject = $this->header->purchaseHeader->supplier->company;
                $inventory->product_id = $detail->purchaseDetail->product_id;
                $inventory->admin_id = $this->header->admin_id;
                $inventory->date = $this->header->date;
                $inventory->quantity_in = $detail->quantity;
                $inventory->price = $detail->purchaseDetail->unit_price;
                $inventory->warehouse_id = $this->header->warehouse_id;

                $valid = $valid && $inventory->save(false);
//
//                $accountingJournalDebit = AccountingJournalHelper::make(
//					'debit', 
//					$this->header->getCodeNumber(ReceiveHeader::CN_CONSTANT), 
//					AccountingJournalHelper::RECEIVE, 
//					$detail->purchaseDetail->productColorSize->productColor->product->productCategory->account_id, 
//					$detail->totalAfterDiscount, 
//					$this->header->purchaseHeader->supplier->company, 
//					$this->header->note, 
//					$this->header->date, 
//					$this->header->admin_id
//                );
//                $valid = $accountingJournalDebit->save() && $valid;

//                $cogs = new Cogs();
//                $cogs->quantity_in = $detail->quantity;
//                $cogs->quantity_out = 0;
//                $cogs->price = $detail->priceAfterDiscount;
//                $cogs->product_color_size_id = $detail->purchaseDetail->product_color_size_id;
//                $cogs->id_in = $detail->id;
//
//                $valid = $cogs->save(false) && $valid;
            }
        }

//        $accountingJournalCredit = AccountingJournalHelper::make(
//			'credit', 
//			$this->header->getCodeNumber(ReceiveHeader::CN_CONSTANT), 
//			AccountingJournalHelper::RECEIVE, 
//			31, 
//			$this->header->subTotalAfterDiscount, 
//			$this->header->purchaseHeader->supplier->company, 
//			$this->header->note, 
//			$this->header->date, 
//			$this->header->admin_id
//        );
//
//        $valid = $accountingJournalCredit->save() && $valid;

        return $valid;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;

            //delete inventory
            $valid = $valid && Inventory::model()->deleteAllByAttributes(array(
                        'transaction_ordinal' => $this->header->cn_ordinal,
                        'transaction_month' => $this->header->cn_month,
                        'transaction_year' => $this->header->cn_year,
                        'transaction_type' => 2,
                    ));

            foreach ($this->details as $detail)
                $valid = $valid && $detail->delete();

            $valid = $valid && $this->header->delete();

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

    public function getPurchaseHeaderNumber($receive) {
        $cnOrdinal = $receive->receiveDetails[0]->purchaseDetail->purchaseHeader->cn_ordinal;
        $cnMonth = $receive->receiveDetails[0]->purchaseDetail->purchaseHeader->cn_month;
        $cnYear = $receive->receiveDetails[0]->purchaseDetail->purchaseHeader->cn_year;

        $purchase = new PurchaseHeader();
        $purchase->setCodeNumber($cnOrdinal, $cnMonth, $cnYear);
        $purchaseNumber = $purchase->getCodeNumber(PurchaseHeader::CN_CONSTANT);

        return $purchaseNumber;
    }

    public function getSubTotalQuantity() {
        $total = 0.00;

        foreach ($this->details as $detail) { 
            if ($detail->is_inactive == 0)
                $total += $detail->quantity;
        }
        
        return $total;
    }

//	public function getTotalPurchasePrice()
//	{
//		$total = 0.00;
//		
//		foreach ($this->details as $detail)
//			$total += $detail->total;
//
//		return $total;
//	}
}
