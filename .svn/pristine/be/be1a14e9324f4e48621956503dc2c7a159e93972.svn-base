<?php

class PurchaseInvoice extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $purchaseInvoiceHeader = PurchaseInvoiceHeader::model()->find(array(
            'order' => 'cn_month DESC, cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($purchaseInvoiceHeader !== null)
            $this->header->setCodeNumber($purchaseInvoiceHeader->cn_ordinal, $purchaseInvoiceHeader->cn_month, $purchaseInvoiceHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetails($id) {
        $receiveHeader = ReceiveHeader::model()->findByPk($id);

        if ($receiveHeader) {
            foreach ($receiveHeader->receiveDetails as $detail) {
                $purchaseInvoiceDetail = new PurchaseInvoiceDetail();
                $purchaseInvoiceDetail->receive_detail_id = $detail->id;
                $purchaseInvoiceDetail->quantity = $detail->quantity;
                $purchaseInvoiceDetail->unit_price = $detail->purchaseDetail->unit_price;
                $purchaseInvoiceDetail->discount = $detail->purchaseDetail->discount;
                $this->details[] = $purchaseInvoiceDetail;
            }
        }
    }

    public function validate() {
        if (!$this->header->isNewRecord)
            $this->header->setScenario("update");

        $valid = $this->header->validate();
        $valid = $this->validateDetailsCount() && $valid;

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('receive_detail_id');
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

        AccountJournal::model()->deleteAllByAttributes(array(
            'transaction_number' => $this->header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
            'transaction_type' => AccountingJournalHelper::PURCHASE_INVOICE,
        ));

        $this->header->grand_total = $this->getGrandTotal();
        $this->header->tax_percentage = $this->getTaxPercentage();

        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
           
            if ($detail->isNewRecord)
                $detail->purchase_invoice_header_id = $this->header->id;

            $valid = $detail->save(false) && $valid;

        }

        $accountingJournalDebit = AccountingJournalHelper::make(
            'debit', 
            $this->header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
            $this->header->date,  
            AccountingJournalHelper::PURCHASE_INVOICE, 
            126, 
            $this->header->grand_total, 
            $this->header->supplier->company, 
            $this->header->note, 
            $this->header->admin_id
        );
        $valid = $accountingJournalDebit->save(false) && $valid;
                
        $accountingJournalCredit = AccountingJournalHelper::make(
            'credit', 
            $this->header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
            $this->header->date,  
            AccountingJournalHelper::PURCHASE_INVOICE, 
            $this->header->supplier->account_id_payable, 
            $this->header->grand_total, 
            $this->header->supplier->company, 
            $this->header->note, 
            $this->header->admin_id
        );
        $valid = $accountingJournalCredit->save(false) && $valid;
              
        $accountingJournalDebit = AccountingJournalHelper::make(
            'debit', 
            $this->header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
            $this->header->date,  
            AccountingJournalHelper::PURCHASE_INVOICE, 
            75, 
            $this->header->grand_total, 
            $this->header->supplier->company, 
            $this->header->note, 
            $this->header->admin_id
        );
        $valid = $accountingJournalDebit->save(false) && $valid;
                
        $accountingJournalCredit = AccountingJournalHelper::make(
            'credit', 
            $this->header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
            $this->header->date,  
            AccountingJournalHelper::PURCHASE_INVOICE, 
            126, 
            $this->header->grand_total, 
            $this->header->supplier->company, 
            $this->header->note, 
            $this->header->admin_id
        );
        $valid = $accountingJournalCredit->save(false) && $valid;
                
        return $valid;
    }

    public function getSubTotal() {
        $total = 0.00;
        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->total;
        }

        return $total;
    }

    public function getTaxPercentage() {
        return ((int) $this->header->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->getSubTotal() -  $this->header->receiveHeader->purchaseHeader->discountAmount) * ($this->getTaxPercentage() / 100);
    }

    public function getGrandTotal() {
        return $this->getSubTotal() -  $this->header->receiveHeader->purchaseHeader->discountAmount + $this->getCalculatedTax();
    }
}
