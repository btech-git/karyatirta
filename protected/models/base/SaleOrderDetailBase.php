<?php

/**
 * @property integer $id
 * @property string $product_name
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property string $average_purchase_price
 * @property integer $sale_order_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property DeliveryDetail[] $deliveryDetails
 * @property SaleOrderHeader $saleOrderHeader
 * @property Product $product
 */
class SaleOrderDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_sale_order_detail';
	}

	public function rules()
	{
		return array(
			array('product_name, sale_order_header_id, product_id', 'required'),
			array('quantity, sale_order_header_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('product_name', 'length', 'max'=>255),
			array('unit_price, average_purchase_price', 'length', 'max'=>18),
			array('discount', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, product_name, quantity, unit_price, discount, average_purchase_price, sale_order_header_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'deliveryDetails' => array(self::HAS_MANY, 'DeliveryDetail', 'sale_order_detail_id'),
			'saleOrderHeader' => array(self::BELONGS_TO, 'SaleOrderHeader', 'sale_order_header_id'),
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'product_name' => 'Product Name',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'discount' => 'Discount',
			'average_purchase_price' => 'Average Purchase Price',
			'sale_order_header_id' => 'Sale Order Header',
			'product_id' => 'Product',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.product_name', $this->product_name, true);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.average_purchase_price', $this->average_purchase_price, true);
		$criteria->compare('t.sale_order_header_id', $this->sale_order_header_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
