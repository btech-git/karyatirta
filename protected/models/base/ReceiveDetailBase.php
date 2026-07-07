<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property integer $purchase_detail_id
 * @property integer $receive_header_id
 * @property integer $is_inactive
 *
 * @property PurchaseInvoiceDetail[] $purchaseInvoiceDetails
 * @property PurchaseDetail $purchaseDetail
 * @property ReceiveHeader $receiveHeader
 */
class ReceiveDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_receive_detail';
	}

	public function rules()
	{
		return array(
			array('purchase_detail_id, receive_header_id', 'required'),
			array('quantity, purchase_detail_id, receive_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, quantity, purchase_detail_id, receive_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseInvoiceDetails' => array(self::HAS_MANY, 'PurchaseInvoiceDetail', 'receive_detail_id'),
			'purchaseDetail' => array(self::BELONGS_TO, 'PurchaseDetail', 'purchase_detail_id'),
			'receiveHeader' => array(self::BELONGS_TO, 'ReceiveHeader', 'receive_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'purchase_detail_id' => 'Purchase Detail',
			'receive_header_id' => 'Receive Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.purchase_detail_id', $this->purchase_detail_id);
		$criteria->compare('t.receive_header_id', $this->receive_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
