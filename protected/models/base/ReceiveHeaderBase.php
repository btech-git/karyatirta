<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $supplier_delivery_number
 * @property string $note
 * @property integer $purchase_header_id
 * @property integer $admin_id
 * @property integer $warehouse_id
 * @property integer $is_inactive
 *
 * @property PurchaseInvoiceHeader[] $purchaseInvoiceHeaders
 * @property ReceiveDetail[] $receiveDetails
 * @property PurchaseHeader $purchaseHeader
 * @property Admin $admin
 * @property Warehouse $warehouse
 */
class ReceiveHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkt_receive_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, purchase_header_id, admin_id, warehouse_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, purchase_header_id, admin_id, warehouse_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('supplier_delivery_number', 'length', 'max'=>100),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, supplier_delivery_number, note, purchase_header_id, admin_id, warehouse_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseInvoiceHeaders' => array(self::HAS_MANY, 'PurchaseInvoiceHeader', 'receive_header_id'),
			'receiveDetails' => array(self::HAS_MANY, 'ReceiveDetail', 'receive_header_id'),
			'purchaseHeader' => array(self::BELONGS_TO, 'PurchaseHeader', 'purchase_header_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'warehouse' => array(self::BELONGS_TO, 'Warehouse', 'warehouse_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'supplier_delivery_number' => 'Supplier Delivery Number',
			'note' => 'Note',
			'purchase_header_id' => 'Purchase Header',
			'admin_id' => 'Admin',
			'warehouse_id' => 'Warehouse',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.supplier_delivery_number', $this->supplier_delivery_number, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.purchase_header_id', $this->purchase_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.warehouse_id', $this->warehouse_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
