<?php

class TransferHeader extends TransferHeaderBase
{
	const CN_CONSTANT = 'TRF';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getSubTotal()
	{
		$total = 0.00;
		
		foreach ($this->transferDetails(array(
			'condition' => 'transferDetails.is_inactive = 0'
		)) as $detail)
			$total += $detail->total;
		
		return $total;
	}
        
        public function getQuantityTotal()
	{
		$total = 0;
		foreach ($this->transferDetails(array(
			'condition' => 'transferDetails.is_inactive = 0'
		)) as $transferDetail)
		{
			$total = $total + $transferDetail->quantity;
		}
		
		return $total;
	}
}