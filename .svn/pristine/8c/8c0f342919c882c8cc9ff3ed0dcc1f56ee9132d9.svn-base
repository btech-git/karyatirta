<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property integer $account_category_id
 * @property integer $is_inactive
 *
 * @property AccountCategory $accountCategory
 * @property AccountJournal[] $accountJournals
 * @property Customer[] $customers
 * @property DepositDetail[] $depositDetails
 * @property DepositHeader[] $depositHeaders
 * @property ExpenseDetail[] $expenseDetails
 * @property ExpenseHeader[] $expenseHeaders
 * @property JournalVoucherDetail[] $journalVoucherDetails
 * @property PurchasePaymentDetail[] $purchasePaymentDetails
 * @property SaleDownpayment[] $saleDownpayments
 * @property SalePaymentDetail[] $salePaymentDetails
 * @property Supplier[] $suppliers
 */
class AccountBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_account';
	}

	public function rules()
	{
		return array(
			array('code, name, account_category_id', 'required'),
			array('account_category_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code', 'length', 'max'=>10),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, code, name, account_category_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'accountCategory' => array(self::BELONGS_TO, 'AccountCategory', 'account_category_id'),
			'accountJournals' => array(self::HAS_MANY, 'AccountJournal', 'account_id'),
			'customers' => array(self::HAS_MANY, 'Customer', 'account_id_receivable'),
			'depositDetails' => array(self::HAS_MANY, 'DepositDetail', 'account_id'),
			'depositHeaders' => array(self::HAS_MANY, 'DepositHeader', 'account_id'),
			'expenseDetails' => array(self::HAS_MANY, 'ExpenseDetail', 'account_id'),
			'expenseHeaders' => array(self::HAS_MANY, 'ExpenseHeader', 'account_id'),
			'journalVoucherDetails' => array(self::HAS_MANY, 'JournalVoucherDetail', 'account_id'),
			'purchasePaymentDetails' => array(self::HAS_MANY, 'PurchasePaymentDetail', 'account_id'),
			'saleDownpayments' => array(self::HAS_MANY, 'SaleDownpayment', 'account_id'),
			'salePaymentDetails' => array(self::HAS_MANY, 'SalePaymentDetail', 'account_id'),
			'suppliers' => array(self::HAS_MANY, 'Supplier', 'account_id_payable'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'account_category_id' => 'Account Category',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.account_category_id', $this->account_category_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
