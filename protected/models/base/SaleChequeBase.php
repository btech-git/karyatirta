<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $due_date
 * @property string $date_approval
 * @property string $bank_name
 * @property string $cheque_number
 * @property string $amount
 * @property string $note
 * @property integer $purchase_invoice_header_id
 * @property integer $admin_id
 * @property integer $admin_id_approval
 * @property integer $is_inactive
 *
 * @property PurchaseInvoiceHeader $purchaseInvoiceHeader
 * @property Admin $admin
 * @property Admin $adminIdApproval
 */
class SaleChequeBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkt_sale_cheque';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, due_date, bank_name, cheque_number, purchase_invoice_header_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, purchase_invoice_header_id, admin_id, admin_id_approval, is_inactive', 'numerical', 'integerOnly'=>true),
			array('bank_name', 'length', 'max'=>100),
			array('cheque_number', 'length', 'max'=>20),
			array('amount', 'length', 'max'=>18),
			array('date_approval, note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, due_date, date_approval, bank_name, cheque_number, amount, note, purchase_invoice_header_id, admin_id, admin_id_approval, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseInvoiceHeader' => array(self::BELONGS_TO, 'PurchaseInvoiceHeader', 'purchase_invoice_header_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'adminIdApproval' => array(self::BELONGS_TO, 'Admin', 'admin_id_approval'),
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
			'due_date' => 'Due Date',
			'date_approval' => 'Date Approval',
			'bank_name' => 'Bank Name',
			'cheque_number' => 'Cheque Number',
			'amount' => 'Amount',
			'note' => 'Note',
			'purchase_invoice_header_id' => 'Purchase Invoice Header',
			'admin_id' => 'Admin',
			'admin_id_approval' => 'Admin Id Approval',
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
		$criteria->compare('t.due_date', $this->due_date, true);
		$criteria->compare('t.date_approval', $this->date_approval, true);
		$criteria->compare('t.bank_name', $this->bank_name, true);
		$criteria->compare('t.cheque_number', $this->cheque_number, true);
		$criteria->compare('t.amount', $this->amount, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.purchase_invoice_header_id', $this->purchase_invoice_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.admin_id_approval', $this->admin_id_approval);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
