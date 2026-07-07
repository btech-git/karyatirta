<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal_order
 * @property integer $cn_month_order
 * @property integer $cn_year_order
 * @property integer $cn_ordinal_payment
 * @property integer $cn_month_payment
 * @property integer $cn_year_payment
 * @property string $due_date_order
 * @property string $date_order
 * @property string $date_payment
 * @property string $amount_payment
 * @property string $grand_total_order
 * @property string $memo
 * @property integer $customer_id
 * @property integer $is_inactive
 *
 * @property Customer $customer
 */
class ReportReceivableBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_report_receivable';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal_order, cn_month_order, cn_year_order, cn_ordinal_payment, cn_month_payment, cn_year_payment, due_date_order, date_order, date_payment, customer_id', 'required'),
			array('cn_ordinal_order, cn_month_order, cn_year_order, cn_ordinal_payment, cn_month_payment, cn_year_payment, customer_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('amount_payment, grand_total_order', 'length', 'max'=>18),
			array('memo', 'length', 'max'=>100),
			// The following rule is used by search().
			array('id, cn_ordinal_order, cn_month_order, cn_year_order, cn_ordinal_payment, cn_month_payment, cn_year_payment, due_date_order, date_order, date_payment, amount_payment, grand_total_order, memo, customer_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal_order' => 'Cn Ordinal Order',
			'cn_month_order' => 'Cn Month Order',
			'cn_year_order' => 'Cn Year Order',
			'cn_ordinal_payment' => 'Cn Ordinal Payment',
			'cn_month_payment' => 'Cn Month Payment',
			'cn_year_payment' => 'Cn Year Payment',
			'due_date_order' => 'Due Date Order',
			'date_order' => 'Date Order',
			'date_payment' => 'Date Payment',
			'amount_payment' => 'Amount Payment',
			'grand_total_order' => 'Grand Total Order',
			'memo' => 'Memo',
			'customer_id' => 'Customer',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal_order', $this->cn_ordinal_order);
		$criteria->compare('t.cn_month_order', $this->cn_month_order);
		$criteria->compare('t.cn_year_order', $this->cn_year_order);
		$criteria->compare('t.cn_ordinal_payment', $this->cn_ordinal_payment);
		$criteria->compare('t.cn_month_payment', $this->cn_month_payment);
		$criteria->compare('t.cn_year_payment', $this->cn_year_payment);
		$criteria->compare('t.due_date_order', $this->due_date_order, true);
		$criteria->compare('t.date_order', $this->date_order, true);
		$criteria->compare('t.date_payment', $this->date_payment, true);
		$criteria->compare('t.amount_payment', $this->amount_payment, true);
		$criteria->compare('t.grand_total_order', $this->grand_total_order, true);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
