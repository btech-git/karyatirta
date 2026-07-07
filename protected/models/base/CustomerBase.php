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
 * @property integer $employee_id
 * @property integer $account_id_receivable
 *
 * @property Employee $employee
 * @property Account $accountIdReceivable
 * @property ReportReceivable[] $reportReceivables
 * @property SaleDownpayment[] $saleDownpayments
 * @property SaleInvoiceHeader[] $saleInvoiceHeaders
 * @property SaleOrderHeader[] $saleOrderHeaders
 * @property SalePaymentHeader[] $salePaymentHeaders
 */
class CustomerBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_customer';
	}

	public function rules()
	{
		return array(
			array('company, account_id_receivable, employee', 'required'),
			array('email', 'email'),
			array('is_inactive, account_id_receivable, employee', 'numerical', 'integerOnly'=>true),
			array('code, name, company, email, tax_number', 'length', 'max'=>60),
			array('phone, fax', 'length', 'max'=>20),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, code, name, company, address, phone, fax, email, tax_number, note, is_inactive, account_id_receivable, employee', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'employee' => array(self::BELONGS_TO, 'Employee', 'employee_id'),
			'accountIdReceivable' => array(self::BELONGS_TO, 'Account', 'account_id_receivable'),
			'reportReceivables' => array(self::HAS_MANY, 'ReportReceivable', 'customer_id'),
			'saleDownpayments' => array(self::HAS_MANY, 'SaleDownpayment', 'customer_id'),
			'saleInvoiceHeaders' => array(self::HAS_MANY, 'SaleInvoiceHeader', 'customer_id'),
			'saleOrderHeaders' => array(self::HAS_MANY, 'SaleOrderHeader', 'customer_id'),
			'salePaymentHeaders' => array(self::HAS_MANY, 'SalePaymentHeader', 'customer_id'),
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
			'account_id_receivable' => 'Account Id Receivable',
            'employee_id' => 'Employee',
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
		$criteria->compare('t.account_id_receivable', $this->account_id_receivable);
		$criteria->compare('t.employee_id', $this->employee_id);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
