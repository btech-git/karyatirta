<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $company
 * @property string $address
 * @property string $phone
 * @property string $fax
 * @property string $email
 * @property string $tax_number
 * @property string $note
 * @property integer $is_inactive
 * @property integer $account_id_payable
 *
 * @property PurchaseHeader[] $purchaseHeaders
 * @property PurchaseInvoiceHeader[] $purchaseInvoiceHeaders
 * @property PurchasePaymentHeader[] $purchasePaymentHeaders
 * @property ReportPayable[] $reportPayables
 * @property Account $accountIdPayable
 */
class SupplierBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_supplier';
	}

	public function rules()
	{
		return array(
			array('company, account_id_payable', 'required'),
			array('email', 'email'),
			array('is_inactive, account_id_payable', 'numerical', 'integerOnly'=>true),
			array('code, name, company, email, tax_number', 'length', 'max'=>60),
			array('phone, fax', 'length', 'max'=>20),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, code, name, company, address, phone, fax, email, tax_number, note, is_inactive, account_id_payable', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseHeaders' => array(self::HAS_MANY, 'PurchaseHeader', 'supplier_id'),
			'purchaseInvoiceHeaders' => array(self::HAS_MANY, 'PurchaseInvoiceHeader', 'supplier_id'),
			'purchasePaymentHeaders' => array(self::HAS_MANY, 'PurchasePaymentHeader', 'supplier_id'),
			'reportPayables' => array(self::HAS_MANY, 'ReportPayable', 'supplier_id'),
			'accountIdPayable' => array(self::BELONGS_TO, 'Account', 'account_id_payable'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'company' => 'Company',
			'address' => 'Address',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'email' => 'Email',
			'tax_number' => 'Tax Number',
			'note' => 'Note',
			'is_inactive' => 'Is Inactive',
			'account_id_payable' => 'Account Id Payable',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.company', $this->company, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.fax', $this->fax, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.tax_number', $this->tax_number, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);
		$criteria->compare('t.account_id_payable', $this->account_id_payable);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
