<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $unit_price
 * @property integer $transfer_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property TransferHeader $transferHeader
 * @property Product $product
 */
class TransferDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_transfer_detail';
	}

	public function rules()
	{
		return array(
			array('transfer_header_id, product_id', 'required'),
			array('quantity, transfer_header_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, quantity, unit_price, transfer_header_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'transferHeader' => array(self::BELONGS_TO, 'TransferHeader', 'transfer_header_id'),
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'transfer_header_id' => 'Transfer Header',
			'product_id' => 'Product',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.transfer_header_id', $this->transfer_header_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
