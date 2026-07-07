<?php

/**
 * @property integer $id
 * @property string $amount
 * @property string $memo
 * @property integer $sale_payment_header_id
 * @property integer $sale_order_header_id
 * @property integer $is_inactive
 *
 * @property SalePaymentHeader $salePaymentHeader
 * @property SaleOrderHeader $saleOrderHeader
 */
class SalePaymentDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_sale_payment_detail';
	}

	public function rules()
	{
		return array(
			array('sale_payment_header_id, sale_order_header_id', 'required'),
			array('sale_payment_header_id, sale_order_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('amount', 'length', 'max'=>18),
			array('memo', 'length', 'max'=>100),
			// The following rule is used by search().
			array('id, amount, memo, sale_payment_header_id, sale_order_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'salePaymentHeader' => array(self::BELONGS_TO, 'SalePaymentHeader', 'sale_payment_header_id'),
			'saleOrderHeader' => array(self::BELONGS_TO, 'SaleOrderHeader', 'sale_order_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'amount' => 'Amount',
			'memo' => 'Memo',
			'sale_payment_header_id' => 'Sale Payment Header',
			'sale_order_header_id' => 'Sale Order Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.amount', $this->amount, true);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.sale_payment_header_id', $this->sale_payment_header_id);
		$criteria->compare('t.sale_order_header_id', $this->sale_order_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
