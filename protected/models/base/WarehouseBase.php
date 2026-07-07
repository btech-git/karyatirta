<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $is_inactive
 *
 * @property AdjustmentHeader[] $adjustmentHeaders
 * @property DeliveryHeader[] $deliveryHeaders
 * @property Inventory[] $inventories
 * @property ReceiveHeader[] $receiveHeaders
 * @property TransferHeader[] $transferHeaders
 * @property TransferHeader[] $transferHeaders1
 */
class WarehouseBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_warehouse';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'adjustmentHeaders' => array(self::HAS_MANY, 'AdjustmentHeader', 'warehouse_id'),
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'warehouse_id'),
			'inventories' => array(self::HAS_MANY, 'Inventory', 'warehouse_id'),
			'receiveHeaders' => array(self::HAS_MANY, 'ReceiveHeader', 'warehouse_id'),
			'transferHeaders' => array(self::HAS_MANY, 'TransferHeader', 'warehouse_id_from'),
			'transferHeaders1' => array(self::HAS_MANY, 'TransferHeader', 'warehouse_id_to'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
