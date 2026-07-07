<?php

class PurchasePayment extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $purchasePaymentHeader = PurchasePaymentHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
                ));

        if ($purchasePaymentHeader !== null)
            $this->header->setCodeNumber($purchasePaymentHeader->cn_ordinal, $purchasePaymentHeader->cn_month, $purchasePaymentHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {
        $purchaseInvoiceHeader = PurchaseInvoiceHeader::model()->findByPk($id);

        if ($purchaseInvoiceHeader !== null) {
            $exist = false;
            foreach ($this->details as $i => $detail) {
                if ($purchaseInvoiceHeader->id === $detail->purchase_invoice_header_id) {
                    $exist = true;
                    break;
                }
            }

            if (!$exist) {
                $detail = new PurchasePaymentDetail();
                $detail->purchase_invoice_header_id = $purchaseInvoiceHeader->id;
                $this->details[] = $detail;
            }
        }
    }

    public function resetDetail() {
        $this->details = array();
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function validate() {
        $this->header->cn_month = date('n', strtotime($this->header->date));
        $this->header->cn_year = date('y', strtotime($this->header->date));

        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        $valid = $valid && $this->validateDetailsCount();
        if (!$valid)
            $this->header->addError('error', 'Details Count Error');

        $valid = $valid && $this->validateDetailsUnique();
        if (!$valid)
            $this->header->addError('error', 'Details Unique Error');

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('memo', 'purchase_invoice_header_id');
                $valid = $valid && $detail->validate($fields);
            }
        } else {
            $valid = false;
            $this->header->addError('error', 'Details Error');
        }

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

                if ($this->details[$i]->purchase_invoice_header_id === $this->details[$j]->purchase_invoice_header_id) {
                    $valid = false;
                    $this->header->addError('error', 'Purchase Invoice tidak boleh sama.');
                    break;
                }
            }
        }

        return $valid;
    }

    public function flush() {
        
        ReportPayable::model()->deleteAllByAttributes(array(
            'cn_ordinal_payment' => $this->header->cn_ordinal,
            'cn_month_payment' => $this->header->cn_month,
            'cn_year_payment' => $this->header->cn_year,
        ));

        AccountJournal::model()->deleteAllByAttributes(array(
            'transaction_number' => $this->header->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT),
            'transaction_type' => AccountingJournalHelper::PURCHASE_PAYMENT,
        ));

        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            
            $purchaseInvoiceHeader = $detail->purchaseInvoiceHeader(array('scopes' => 'resetScope'));

            if ($detail->isNewRecord) {
                $detail->purchase_payment_header_id = $this->header->id;
            } else {
                if ($detail->is_inactive == 1)
                    $detail->delete();
            }

            $valid = $valid && $detail->save(false);
            
            $purchaseInvoiceHeader->total_payment = $purchaseInvoiceHeader->totalPayment;
            $valid = $purchaseInvoiceHeader->update(array('total_payment')) && $valid;
            
            if (!$detail->is_inactive) {
                $reportPayable = new ReportPayable();
                $reportPayable->cn_ordinal_payment = $this->header->cn_ordinal;
                $reportPayable->cn_month_payment = $this->header->cn_month;
                $reportPayable->cn_year_payment = $this->header->cn_year;
                $reportPayable->cn_ordinal_invoice = $detail->purchaseInvoiceHeader->cn_ordinal;
                $reportPayable->cn_month_invoice = $detail->purchaseInvoiceHeader->cn_month;
                $reportPayable->cn_year_invoice = $detail->purchaseInvoiceHeader->cn_year;
                $reportPayable->date_payment = $this->header->date;
                $reportPayable->date_invoice = $detail->purchaseInvoiceHeader->date;
                $reportPayable->due_date_invoice = $detail->purchaseInvoiceHeader->due_date;
                $reportPayable->amount_payment = $detail->amount;
                $reportPayable->grand_total_invoice = $detail->purchaseInvoiceHeader->grand_total;
                $reportPayable->memo = $detail->memo;
                $reportPayable->supplier_id = $this->header->supplier_id;

                $valid = $valid && $reportPayable->save(false);
                
                $accountingJournalCredit = AccountingJournalHelper::make(
                    'credit', 
                    $this->header->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT),
                    $this->header->date,  
                    AccountingJournalHelper::PURCHASE_PAYMENT, 
                    $detail->account_id, 
                    $detail->amount, 
                    $this->header->supplier->company, 
                    $detail->memo, 
                    $this->header->admin_id
                );
                $valid = $accountingJournalCredit->save(false) && $valid;

            }
        }
        
        $accountingJournalDebit = AccountingJournalHelper::make(
            'debit', 
            $this->header->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT),
            $this->header->date,  
            AccountingJournalHelper::PURCHASE_PAYMENT, 
            $this->header->supplier->account_id_payable,
            $this->header->totalPayment, 
            $this->header->supplier->company, 
            $this->header->note, 
            $this->header->admin_id
        );
        $valid = $accountingJournalDebit->save(false) && $valid;
                
        return $valid;
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate();
            if ($valid) {
                $valid = $valid && $this->flush();
                if ($valid)
                    $dbTransaction->commit();
                else {
                    $this->header->addError('error', 'Flush Error');
                    $dbTransaction->rollback();
                    $valid = false;
                }
            } else {
                $this->header->addError('error', 'Validate Error');
                $dbTransaction->rollback();
                $valid = false;
            }
        } catch (Exception $e) {
            $this->header->addError('error', $e->getMessage());
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function getTotalInvoice() {
        $total = 0.00;

        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->purchaseInvoiceHeader->totalRemaining;
        }

        return $total;
    }

    public function getTotalPayment() {
        $total = 0.00;

        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->amount;
        }

        return $total;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;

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

}
