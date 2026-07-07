<?php

class SaleDownpayment extends SaleDownpaymentBase
{       
    const CN_CONSTANT = 'SDP';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getCalculatedTax() {
        return $this->amount * 10 / 100;
    }
}