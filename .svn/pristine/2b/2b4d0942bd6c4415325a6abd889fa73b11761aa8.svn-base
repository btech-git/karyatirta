<?php

class TransferDetail extends TransferDetailBase
{
	public $is_memo = FALSE;
        public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getCurrentStock($warehouseId = null)
	{
		$sql = SqlViewGenerator::localStock();

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
			':product_id' => $this->product_id,
			':warehouse_id' => ($warehouseId !== null) ? $warehouseId : $this->transferHeader->warehouse_id_from,
		));

		return ($value === false) ? 0 : $value;
	}
	
	public function getTotal()
	{
		return $this->quantity * $this->unit_price;
	}

}