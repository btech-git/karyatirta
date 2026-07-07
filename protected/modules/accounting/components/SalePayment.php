<?php

class SalePayment extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $salePaymentHeader = SalePaymentHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
                ));

        if ($salePaymentHeader !== null)
            $this->header->setCodeNumber($salePaymentHeader->cn_ordinal, $salePaymentHeader->cn_month, $salePaymentHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {
        $saleOrderHeader = SaleOrderHeader::model()->findByPk($id);

        if ($saleOrderHeader !== null) {
            $exist = false;
            foreach ($this->details as $i => $detail) {
                if ($saleOrderHeader->id === $detail->sale_order_header_id) {
                    $exist = true;
                    break;
                }
            }

            if (!$exist) {
                $detail = new SalePaymentDetail();
                $detail->sale_order_header_id = $saleOrderHeader->id;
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
//        $this->header->cn_month = date('n', strtotime($this->header->date));
//        $this->header->cn_year = date('y', strtotime($this->header->date));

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
                $fields = array('memo', 'sale_order_header_id', 'payment_type_id');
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

                if ($this->details[$i]->sale_order_header_id === $this->details[$j]->sale_order_header_id) {
                    $valid = false;
                    $this->header->addError('error', 'Sale Invoice tidak boleh sama.');
                    break;
                }
            }
        }
        return $valid;
    }

    public function flush() {
        
        AccountJournal::model()->deleteAllByAttributes(array(
            'transaction_number' => $this->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
            'transaction_type' => AccountingJournalHelper::SALE_PAYMENT,
        ));

        ReportReceivable::model()->deleteAllByAttributes(array(
            'cn_ordinal_payment' => $this->header->cn_ordinal,
            'cn_month_payment' => $this->header->cn_month,
            'cn_year_payment' => $this->header->cn_year,
        ));

        $valid = $this->header->save(false);
        
        foreach ($this->details as $detail) {

            $saleOrderHeader = $detail->saleOrderHeader(array('scopes' => 'resetScope'));

            if ($detail->isNewRecord) {
                $detail->sale_payment_header_id = $this->header->id;
            } else {
                if ($detail->is_inactive == 1)
                    $detail->delete();
            }
            
            $valid = $valid && $detail->save(false);

            $saleOrderHeader->total_payment = $saleOrderHeader->totalPayment;
            $valid = $saleOrderHeader->update(array('total_payment')) && $valid;
            
            if (!$detail->is_inactive) {
                $reportReceivable = new ReportReceivable();
                $reportReceivable->cn_ordinal_payment = $this->header->cn_ordinal;
                $reportReceivable->cn_month_payment = $this->header->cn_month;
                $reportReceivable->cn_year_payment = $this->header->cn_year;
                $reportReceivable->cn_ordinal_order = $detail->saleOrderHeader->cn_ordinal;
                $reportReceivable->cn_month_order = $detail->saleOrderHeader->cn_month;
                $reportReceivable->cn_year_order = $detail->saleOrderHeader->cn_year;
                $reportReceivable->date_payment = $this->header->date;
                $reportReceivable->date_order = $detail->saleOrderHeader->date;
                $reportReceivable->due_date_order = $detail->saleOrderHeader->due_date;
                $reportReceivable->amount_payment = $detail->amount;
                $reportReceivable->grand_total_order = $detail->saleOrderHeader->grand_total;
                $reportReceivable->memo = $detail->memo;
                $reportReceivable->customer_id = $this->header->customer_id;

                $valid = $valid && $reportReceivable->save(false);
                
            }
        }

        $accountingJournalDebit = AccountingJournalHelper::make(
            'debit', 
            $this->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
            $this->header->date,  
            AccountingJournalHelper::SALE_PAYMENT, 
            $this->header->account_id, 
            $this->header->totalPayment, 
            $this->header->customer->company, 
            $this->header->note, 
            $this->header->admin_id
        );
        $valid = $accountingJournalDebit->save(false) && $valid;

        $accountingJournalCredit = AccountingJournalHelper::make(
            'credit', 
            $this->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
            $this->header->date,  
            AccountingJournalHelper::SALE_PAYMENT, 
            $this->header->customer->account_id_receivable,
            $this->header->totalPayment, 
            $this->header->customer->company, 
            $this->header->note, 
            $this->header->admin_id
        );
        $valid = $accountingJournalCredit->save(false) && $valid;
                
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

    public function getTotalInvoice() {
        $total = 0.00;

        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->saleOrderHeader->grand_total;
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

}
