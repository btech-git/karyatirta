<?php

class SaleChequeTransaction extends CComponent {

    public $header;

    public function __construct($header) {
        $this->header = $header;
    }
    
    public function generateCodeNumber($currentMonth, $currentYear) 
    {
        $saleCheque = SaleCheque::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($saleCheque !== null)
            $this->header->setCodeNumber($saleCheque->cn_ordinal, $saleCheque->cn_month, $saleCheque->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }
    
    public function validate() {
//        if (!$this->header->isNewRecord)
//            $this->header->setScenario("update");

        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');
//        $valid = $this->validateDetailsCount() && $valid;

//        if (count($this->details) > 0) {
//            foreach ($this->details as $detail) {
//                $valid = $detail->validate && $valid;
//            }
//        }
//        else
//            $valid = false;
                   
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
//        foreach ($this->details as $detail) {
//            if ($detail->quantity <= 0)
//                continue;
//            
//            if ($detail->isNewRecord)
//                $detail->sale_invoice_header_id = $this->header->id;
//            
//            $valid = $valid && $detail->save(false);
//       }
        return $valid;
   }
}
