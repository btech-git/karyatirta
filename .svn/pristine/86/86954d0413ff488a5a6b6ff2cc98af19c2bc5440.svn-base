<?php

class SaleOrder extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $saleOrderHeader = SaleOrderHeader::model()->find(array(
            'order' => 'cn_month DESC, cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
		));

        if ($saleOrderHeader !== null)
            $this->header->setCodeNumber($saleOrderHeader->cn_ordinal, $saleOrderHeader->cn_month, $saleOrderHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {
        $product = Product::model()->findByPk($id);

        if ($product) {
//            $exist = false;
//            foreach ($this->details as $i => $detail) {
//                if ($product->id === $detail->product_id) {
//                    $exist = true;
//                    break;
//                }
//            }
//            if (!$exist) {

            $saleOrderDetail = new SaleOrderDetail();
            $saleOrderDetail->product_id = $product->id;
            $saleOrderDetail->product_name = $product->name;
            $saleOrderDetail->unit_price = $product->selling_price;
            $this->details[] = $saleOrderDetail;

//            }
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function validate() {
//        if (!$this->header->isNewRecord)
//            $this->header->setScenario("update");

        $valid = $this->header->validate();
        $valid = $this->validateDetailsCount() && $valid;

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('unit_price');
                $valid = $detail->validate($fields) && $valid;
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
        Inventory::model()->deleteAllByAttributes(array(
            'transaction_ordinal' => $this->header->cn_ordinal,
            'transaction_month' => $this->header->cn_month,
            'transaction_year' => $this->header->cn_year,
            'transaction_type' => 1,
        ));

        AccountJournal::model()->deleteAllByAttributes(array(
            'transaction_number' => $this->header->getCodeNumber(SaleOrderHeader::CN_CONSTANT),
            'transaction_type' => AccountingJournalHelper::SALE_ORDER,
        ));

        $taxNumber = TaxNumber::model()->find();

        $this->header->tax_invoice_constant = $taxNumber->code_number;
        $this->header->tax_percentage = $this->getTaxPercentage();
        $this->header->discount_value = $this->getCalculatedDiscount();
        $this->header->grand_total = $this->getGrandTotal();

        $valid = $this->header->save(false);

        $customer =  $this->header->customer;

        foreach ($this->details as $detail) {
            if ($detail->quantity <= 0)
                continue;

            if ($detail->isNewRecord) 
                $detail->sale_order_header_id = $this->header->id;
                
            $detail->average_purchase_price = $detail->product->averagePurchasePrice;
            $valid = $detail->save(false) && $valid;
			
            if (!$detail->is_inactive) {
                $inventory = new Inventory();
                $inventory->transaction_ordinal = $this->header->cn_ordinal;
                $inventory->transaction_month = $this->header->cn_month;
                $inventory->transaction_year = $this->header->cn_year;
                $inventory->transaction_type = 1;
                $inventory->transaction_subject = $this->header->customer->company;
                $inventory->product_id = $detail->product_id;
                $inventory->admin_id = $this->header->admin_id;
                $inventory->date = $this->header->date;
                $inventory->quantity_out = $detail->quantity;
                $inventory->price = $detail->product->averagePurchasePrice;
                $inventory->warehouse_id = 1;

                $valid = $valid && $inventory->save(false);
                
                $accountingJournalDebitCogs = AccountingJournalHelper::make(
                    'debit', 
                    $this->header->getCodeNumber(SaleOrderHeader::CN_CONSTANT), 
                    $this->header->date,
                    AccountingJournalHelper::SALE_ORDER, 
                    133, 
                    $detail->average_purchase_price * $detail->quantity, 
                    "COGS " . $detail->product->name . " " . $detail->product->size, 
                    $this->header->note,
                    $this->header->admin_id
                );

                $valid = $accountingJournalDebitCogs->save(false) && $valid;
//
                $accountingJournalCreditInventory = AccountingJournalHelper::make(
                    'credit', 
                    $this->header->getCodeNumber(SaleOrderHeader::CN_CONSTANT), 
                    $this->header->date,
                    AccountingJournalHelper::SALE_ORDER, 
                    75, 
                    $detail->average_purchase_price * $detail->quantity, 
                    "Inventory " . $detail->product->name . " " . $detail->product->size, 
                    $this->header->note,
                    $this->header->admin_id
                );

                $valid = $accountingJournalCreditInventory->save(false) && $valid;
            }
        }

        $accountingJournalDebitReceivable = AccountingJournalHelper::make(
            'debit', 
            $this->header->getCodeNumber(SaleOrderHeader::CN_CONSTANT), 
            $this->header->date,
            AccountingJournalHelper::SALE_ORDER,
            $customer->account_id_receivable, 
            $this->header->grand_total, 
            $customer->company, 
            $this->header->note,
            $this->header->admin_id
        );
        
        $valid = $accountingJournalDebitReceivable->save(false) && $valid;

        $accountingJournalCreditSales = AccountingJournalHelper::make(
            'credit', 
            $this->header->getCodeNumber(SaleOrderHeader::CN_CONSTANT),  
            $this->header->date, 
            AccountingJournalHelper::SALE_ORDER, 
            119, 
            $this->header->grand_total,
            $customer->company, 
            $this->header->note,
            $this->header->admin_id
        );
        
        $valid = $accountingJournalCreditSales->save(false) && $valid;

        return $valid;
    }

    public function getSubTotal() {
        $total = 0.00;
        
        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->memoTotal;
        }
        
        return $total;
    }

    public function getQuantityTotal() {
        $total = 0;
        
        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->quantity;
        }

        return $total;
    }

    public function getCalculatedDiscount() {
        return $this->getSubTotal() * $this->header->discount_percentage / 100;
    }

    public function getTaxPercentage() {
        return ((int) $this->header->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->getSubTotal() - $this->header->discount_value - $this->header->downpayment_value) * ($this->getTaxPercentage() / 100);
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->header->discount_value - $this->header->downpayment_value + $this->header->shipping_fee + $this->getCalculatedTax();
    }

}
