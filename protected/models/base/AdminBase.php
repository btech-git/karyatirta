<?php

/**
 * @property integer $id
 * @property string $username
 * @property string $password
 * @property string $salt
 * @property string $name
 * @property string $address
 * @property string $phone
 * @property string $email
 * @property string $note
 * @property integer $is_inactive
 *
 * @property AccountJournal[] $accountJournals
 * @property AdjustmentHeader[] $adjustmentHeaders
 * @property DeliveryHeader[] $deliveryHeaders
 * @property DepositHeader[] $depositHeaders
 * @property ExpenseHeader[] $expenseHeaders
 * @property Inventory[] $inventories
 * @property JournalVoucherHeader[] $journalVoucherHeaders
 * @property PurchaseHeader[] $purchaseHeaders
 * @property PurchaseHeader[] $purchaseHeaders1
 * @property PurchaseInvoiceHeader[] $purchaseInvoiceHeaders
 * @property PurchaseInvoiceHeader[] $purchaseInvoiceHeaders1
 * @property PurchasePaymentHeader[] $purchasePaymentHeaders
 * @property ReceiveHeader[] $receiveHeaders
 * @property SaleDownpayment[] $saleDownpayments
 * @property SaleInvoiceHeader[] $saleInvoiceHeaders
 * @property SaleInvoiceHeader[] $saleInvoiceHeaders1
 * @property SaleOrderHeader[] $saleOrderHeaders
 * @property SalePaymentHeader[] $salePaymentHeaders
 * @property TransferHeader[] $transferHeaders
 */
class AdminBase extends ActiveRecord
{
	public $current_password = '';
	public $new_password = '';
	public $confirm_password = '';
	public $roles = array();
        
	public function tableName()
	{
		return 'tblkt_admin';
	}

	public function rules()
	{
		return array(
			array('username, password, salt, name', 'required'),
			array('email', 'email'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('username, name, email', 'length', 'max'=>60),
			array('password', 'length', 'max'=>40),
			array('salt', 'length', 'max'=>32),
            
			//rules for password
			array('current_password, new_password, confirm_password', 'length', 'max' => 40),
			array('new_password, confirm_password', 'required', 'on' => 'insert, changePassword'),
			array('confirm_password', 'compare', 'compareAttribute' => 'new_password', 'on' => 'insert, changePassword'),
			array('current_password', 'required', 'on' => 'changePassword'),
			array('current_password', 'authenticatePassword', 'on' => 'changePassword'),

			array('phone', 'length', 'max'=>20),
			array('address, note, roles', 'safe'),
			// The following rule is used by search().
			array('id, username, password, salt, name, address, phone, email, note, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'accountJournals' => array(self::HAS_MANY, 'AccountJournal', 'admin_id'),
			'adjustmentHeaders' => array(self::HAS_MANY, 'AdjustmentHeader', 'admin_id'),
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'admin_id'),
			'depositHeaders' => array(self::HAS_MANY, 'DepositHeader', 'admin_id'),
			'expenseHeaders' => array(self::HAS_MANY, 'ExpenseHeader', 'admin_id'),
			'inventories' => array(self::HAS_MANY, 'Inventory', 'admin_id'),
			'journalVoucherHeaders' => array(self::HAS_MANY, 'JournalVoucherHeader', 'admin_id'),
			'purchaseHeaders' => array(self::HAS_MANY, 'PurchaseHeader', 'admin_id'),
			'purchaseHeaders1' => array(self::HAS_MANY, 'PurchaseHeader', 'admin_id_approval'),
			'purchaseInvoiceHeaders' => array(self::HAS_MANY, 'PurchaseInvoiceHeader', 'admin_id'),
			'purchaseInvoiceHeaders1' => array(self::HAS_MANY, 'PurchaseInvoiceHeader', 'admin_id_approval'),
			'purchasePaymentHeaders' => array(self::HAS_MANY, 'PurchasePaymentHeader', 'admin_id'),
			'receiveHeaders' => array(self::HAS_MANY, 'ReceiveHeader', 'admin_id'),
			'saleDownpayments' => array(self::HAS_MANY, 'SaleDownpayment', 'admin_id'),
			'saleInvoiceHeaders' => array(self::HAS_MANY, 'SaleInvoiceHeader', 'admin_id'),
			'saleInvoiceHeaders1' => array(self::HAS_MANY, 'SaleInvoiceHeader', 'admin_id_approval'),
			'saleOrderHeaders' => array(self::HAS_MANY, 'SaleOrderHeader', 'admin_id'),
			'salePaymentHeaders' => array(self::HAS_MANY, 'SalePaymentHeader', 'admin_id'),
			'transferHeaders' => array(self::HAS_MANY, 'TransferHeader', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'username' => 'Username',
			'password' => 'Password',
			'salt' => 'Salt',
			'name' => 'Name',
			'address' => 'Address',
			'phone' => 'Phone',
			'email' => 'Email',
			'note' => 'Note',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.username', $this->username, true);
		$criteria->compare('t.password', $this->password, true);
		$criteria->compare('t.salt', $this->salt, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
