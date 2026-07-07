<?php

class AdjustmentHeader extends AdjustmentHeaderBase
{
        const CN_CONSTANT = 'ADJ';
        
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getSubTotalQuantity() {
        $total = 0;

        foreach ($this->adjustmentDetails(array(
            'condition' => 'adjustmentDetails.is_inactive = 0'
        )) as $adjustmentDetail)
            $total += $adjustmentDetail->quantity_adjustment;

        return $total;
    }
}