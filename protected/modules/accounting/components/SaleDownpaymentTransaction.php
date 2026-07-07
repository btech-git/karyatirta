<?php

class SaleDownpaymentTransaction extends CComponent {

    public $header;

    public function __construct($header) {
        $this->header = $header;
    }
    
    public function generateCodeNumber($currentMonth, $currentYear) 
    {
        $saleDownpayment = SaleDownpayment::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($saleDownpayment !== null)
            $this->header->setCodeNumber($saleDownpayment->cn_ordinal, $saleDownpayment->cn_month, $saleDownpayment->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }
    
    public function validate() {

        $valid = $this->header->validate();
        
        if (!$valid)
            $this->header->addError('error', 'Header Error');
                   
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
            'transaction_number' => $this->header->getCodeNumber(SaleDownpayment::CN_CONSTANT),
            'transaction_type' => AccountingJournalHelper::SALE_DOWNPAYMENT,
        ));

		$taxNumber = TaxNumber::model()->find();
        $this->header->tax_invoice_constant = $taxNumber->code_number;
        $valid = $this->header->save(false);
        
        $accountingJournalDebit = AccountingJournalHelper::make(
            'debit', 
            $this->header->getCodeNumber(SaleDownpayment::CN_CONSTANT), 
            $this->header->date,
            AccountingJournalHelper::SALE_DOWNPAYMENT,
//            $customer->account_id_receivable, 
            $this->header->amount, 
            $customer->company, 
            $this->header->note,
            $this->header->admin_id
        );
        
        $valid = $accountingJournalDebit->save(false) && $valid;

        $accountingJournalCredit = AccountingJournalHelper::make(
            'credit', 
            $this->header->getCodeNumber(SaleDownpayment::CN_CONSTANT),  
            $this->header->date, 
            AccountingJournalHelper::SALE_DOWNPAYMENT, 
//            119, 
            $this->header->amount,
            $customer->company, 
            $this->header->note,
            $this->header->admin_id
        );
        
        $valid = $accountingJournalCredit->save(false) && $valid;

        return $valid;
   }
}
