<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $tax_invoice_constant
 * @property string $amount
 * @property string $bank_name
 * @property string $cheque_number
 * @property string $note
 * @property integer $customer_id
 * @property integer $payment_type_id
 * @property integer $account_id
 * @property integer $admin_id
 * @property integer $is_tax
 * @property integer $is_inactive
 *
 * @property Customer $customer
 * @property Account $account
 * @property Admin $admin
 * @property PaymentType $paymentType
 */
class SaleDownpaymentBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkt_sale_downpayment';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, tax_invoice_constant, customer_id, payment_type_id, account_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, customer_id, payment_type_id, account_id, admin_id, is_tax, is_inactive', 'numerical', 'integerOnly'=>true),
			array('tax_invoice_constant, cheque_number', 'length', 'max'=>20),
			array('amount', 'length', 'max'=>18),
			array('bank_name', 'length', 'max'=>255),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, tax_invoice_constant, amount, bank_name, cheque_number, note, customer_id, payment_type_id, account_id, admin_id, is_tax, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
			'account' => array(self::BELONGS_TO, 'Account', 'account_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'paymentType' => array(self::BELONGS_TO, 'PaymentType', 'payment_type_id'),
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
			'tax_invoice_constant' => 'Tax Invoice Constant',
			'amount' => 'Amount',
			'bank_name' => 'Bank Name',
			'cheque_number' => 'Cheque Number',
			'note' => 'Note',
			'customer_id' => 'Customer',
			'payment_type_id' => 'Payment Type',
			'account_id' => 'Account',
			'admin_id' => 'Admin',
			'is_tax' => 'Is Tax',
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
		$criteria->compare('t.tax_invoice_constant', $this->tax_invoice_constant, true);
		$criteria->compare('t.amount', $this->amount, true);
		$criteria->compare('t.bank_name', $this->bank_name, true);
		$criteria->compare('t.cheque_number', $this->cheque_number, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.payment_type_id', $this->payment_type_id);
		$criteria->compare('t.account_id', $this->account_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
