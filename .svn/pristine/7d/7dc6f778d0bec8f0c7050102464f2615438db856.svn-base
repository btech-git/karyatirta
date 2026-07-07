<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $date_created
 * @property string $note
 * @property integer $customer_id
 * @property integer $account_id
 * @property integer $payment_type_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property SalePaymentDetail[] $salePaymentDetails
 * @property Account $account
 * @property Customer $customer
 * @property PaymentType $paymentType
 * @property Admin $admin
 */
class SalePaymentHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkt_sale_payment_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, customer_id, account_id, payment_type_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, customer_id, account_id, payment_type_id, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('date_created, note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, date_created, note, customer_id, account_id, payment_type_id, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'salePaymentDetails' => array(self::HAS_MANY, 'SalePaymentDetail', 'sale_payment_header_id'),
			'account' => array(self::BELONGS_TO, 'Account', 'account_id'),
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
			'paymentType' => array(self::BELONGS_TO, 'PaymentType', 'payment_type_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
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
			'date_created' => 'Date Created',
			'note' => 'Note',
			'customer_id' => 'Customer',
			'account_id' => 'Account',
			'payment_type_id' => 'Payment Type',
			'admin_id' => 'Admin',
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
		$criteria->compare('t.date_created', $this->date_created, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.account_id', $this->account_id);
		$criteria->compare('t.payment_type_id', $this->payment_type_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
