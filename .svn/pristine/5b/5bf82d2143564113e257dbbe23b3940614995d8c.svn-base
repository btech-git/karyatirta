<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal_invoice
 * @property integer $cn_month_invoice
 * @property integer $cn_year_invoice
 * @property integer $cn_ordinal_payment
 * @property integer $cn_month_payment
 * @property integer $cn_year_payment
 * @property string $due_date_invoice
 * @property string $date_invoice
 * @property string $date_payment
 * @property string $amount_payment
 * @property string $grand_total_invoice
 * @property string $memo
 * @property integer $supplier_id
 * @property integer $is_inactive
 *
 * @property Supplier $supplier
 */
class ReportPayableBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_report_payable';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal_invoice, cn_month_invoice, cn_year_invoice, cn_ordinal_payment, cn_month_payment, cn_year_payment, due_date_invoice, date_invoice, date_payment, supplier_id', 'required'),
			array('cn_ordinal_invoice, cn_month_invoice, cn_year_invoice, cn_ordinal_payment, cn_month_payment, cn_year_payment, supplier_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('amount_payment, grand_total_invoice', 'length', 'max'=>18),
			array('memo', 'length', 'max'=>100),
			// The following rule is used by search().
			array('id, cn_ordinal_invoice, cn_month_invoice, cn_year_invoice, cn_ordinal_payment, cn_month_payment, cn_year_payment, due_date_invoice, date_invoice, date_payment, amount_payment, grand_total_invoice, memo, supplier_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal_invoice' => 'Cn Ordinal Invoice',
			'cn_month_invoice' => 'Cn Month Invoice',
			'cn_year_invoice' => 'Cn Year Invoice',
			'cn_ordinal_payment' => 'Cn Ordinal Payment',
			'cn_month_payment' => 'Cn Month Payment',
			'cn_year_payment' => 'Cn Year Payment',
			'due_date_invoice' => 'Due Date Invoice',
			'date_invoice' => 'Date Invoice',
			'date_payment' => 'Date Payment',
			'amount_payment' => 'Amount Payment',
			'grand_total_invoice' => 'Grand Total Invoice',
			'memo' => 'Memo',
			'supplier_id' => 'Supplier',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal_invoice', $this->cn_ordinal_invoice);
		$criteria->compare('t.cn_month_invoice', $this->cn_month_invoice);
		$criteria->compare('t.cn_year_invoice', $this->cn_year_invoice);
		$criteria->compare('t.cn_ordinal_payment', $this->cn_ordinal_payment);
		$criteria->compare('t.cn_month_payment', $this->cn_month_payment);
		$criteria->compare('t.cn_year_payment', $this->cn_year_payment);
		$criteria->compare('t.due_date_invoice', $this->due_date_invoice, true);
		$criteria->compare('t.date_invoice', $this->date_invoice, true);
		$criteria->compare('t.date_payment', $this->date_payment, true);
		$criteria->compare('t.amount_payment', $this->amount_payment, true);
		$criteria->compare('t.grand_total_invoice', $this->grand_total_invoice, true);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
