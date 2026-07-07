<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $date_created
 * @property string $date_approval
 * @property string $discount_percentage
 * @property string $discount_value
 * @property string $note
 * @property integer $supplier_id
 * @property integer $admin_id
 * @property integer $admin_id_approval
 * @property integer $is_tax
 * @property integer $is_approved
 * @property integer $is_inactive
 * @property integer $tax_percentage
 *
 * @property PurchaseDetail[] $purchaseDetails
 * @property Supplier $supplier
 * @property Admin $admin
 * @property Admin $adminIdApproval
 * @property ReceiveHeader[] $receiveHeaders
 */
class PurchaseHeaderBase extends MonthlyTransactionActiveRecord {

    public function tableName() {
        return 'tblkt_purchase_header';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, date, supplier_id, admin_id', 'required'),
            array('cn_ordinal, cn_month, cn_year, supplier_id, admin_id, admin_id_approval, is_tax, is_approved, is_inactive, tax_percentage', 'numerical', 'integerOnly' => true),
            array('discount_percentage, discount_value', 'length', 'max' => 18),
            array('date_created, date_approval, note', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, date, date_created, date_approval, discount_percentage, discount_value, note, supplier_id, admin_id, admin_id_approval, is_tax, is_approved, is_inactive, tax_percentage', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'purchaseDetails' => array(self::HAS_MANY, 'PurchaseDetail', 'purchase_header_id'),
            'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'adminIdApproval' => array(self::BELONGS_TO, 'Admin', 'admin_id_approval'),
            'receiveHeaders' => array(self::HAS_MANY, 'ReceiveHeader', 'purchase_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'cn_ordinal' => 'Cn Ordinal',
            'cn_month' => 'Cn Month',
            'cn_year' => 'Cn Year',
            'date' => 'Date',
            'date_created' => 'Date Created',
            'date_approval' => 'Date Approval',
            'discount_percentage' => 'Discount Percentage',
            'discount_value' => 'Discount Value',
            'note' => 'Note',
            'supplier_id' => 'Supplier',
            'admin_id' => 'Admin',
            'admin_id_approval' => 'Admin Id Approval',
            'is_tax' => 'Is Tax',
            'is_approved' => 'Is Approved',
            'is_inactive' => 'Is Inactive',
            'tax_percentage' => 'Tax Percentage',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.date_created', $this->date_created, true);
        $criteria->compare('t.date_approval', $this->date_approval, true);
        $criteria->compare('t.discount_percentage', $this->discount_percentage, true);
        $criteria->compare('t.discount_value', $this->discount_value, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.supplier_id', $this->supplier_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.admin_id_approval', $this->admin_id_approval);
        $criteria->compare('t.is_tax', $this->is_tax);
        $criteria->compare('t.is_approved', $this->is_approved);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.tax_percentage', $this->tax_percentage);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

}
