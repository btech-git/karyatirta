<?php

class ReceiveHeader extends ReceiveHeaderBase
{
    
        const CN_CONSTANT = 'RCV';
        
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getSubTotalQuantity()
	{
		$total = 0.00;
		
		foreach ($this->receiveDetails as $detail)
			$total += $detail->quantity;

		return $total;
	}
}