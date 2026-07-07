<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $due_date
 * @property string $tax_invoice_number
 * @property string $supplier_invoice
 * @property string $downpayment_percentage
 * @property string $downpayment_value
 * @property string $note
 * @property string $grand_total
 * @property string $total_payment
 * @property integer $supplier_id
 * @property integer $receive_header_id
 * @property integer $admin_id
 * @property integer $admin_id_approval
 * @property integer $is_approved
 * @property integer $is_tax
 * @property integer $is_inactive
 * @property integer $tax_percentage
 *
 * @property PurchaseInvoiceDetail[] $purchaseInvoiceDetails
 * @property Supplier $supplier
 * @property ReceiveHeader $receiveHeader
 * @property Admin $admin
 * @property Admin $adminIdApproval
 * @property PurchasePaymentDetail[] $purchasePaymentDetails
 * @property SaleCheque[] $saleCheques
 */
class PurchaseInvoiceHeaderBase extends MonthlyTransactionActiveRecord {

    public function tableName() {
        return 'tblkt_purchase_invoice_header';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, date, supplier_id, receive_header_id, admin_id', 'required'),
            array('cn_ordinal, cn_month, cn_year, supplier_id, receive_header_id, admin_id, admin_id_approval, is_approved, is_tax, is_inactive, tax_percentage', 'numerical', 'integerOnly' => true),
            array('tax_invoice_number, supplier_invoice', 'length', 'max' => 60),
            array('downpayment_percentage, downpayment_value, grand_total, total_payment', 'length', 'max' => 18),
            array('due_date, note', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, date, due_date, tax_invoice_number, supplier_invoice, downpayment_percentage, downpayment_value, note, grand_total, total_payment, supplier_id, receive_header_id, admin_id, admin_id_approval, is_approved, is_tax, is_inactive, tax_percentage', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'purchaseInvoiceDetails' => array(self::HAS_MANY, 'PurchaseInvoiceDetail', 'purchase_invoice_header_id'),
            'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
            'receiveHeader' => array(self::BELONGS_TO, 'ReceiveHeader', 'receive_header_id'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'adminIdApproval' => array(self::BELONGS_TO, 'Admin', 'admin_id_approval'),
            'purchasePaymentDetails' => array(self::HAS_MANY, 'PurchasePaymentDetail', 'purchase_invoice_header_id'),
            'saleCheques' => array(self::HAS_MANY, 'SaleCheque', 'purchase_invoice_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'cn_ordinal' => 'Cn Ordinal',
            'cn_month' => 'Cn Month',
            'cn_year' => 'Cn Year',
            'date' => 'Date',
            'due_date' => 'Due Date',
            'tax_invoice_number' => 'Tax Invoice Number',
            'supplier_invoice' => 'Supplier Invoice',
            'downpayment_percentage' => 'Downpayment Percentage',
            'downpayment_value' => 'Downpayment Value',
            'note' => 'Note',
            'grand_total' => 'Grand Total',
            'total_payment' => 'Total Payment',
            'supplier_id' => 'Supplier',
            'receive_header_id' => 'Receive Header',
            'admin_id' => 'Admin',
            'admin_id_approval' => 'Admin Id Approval',
            'is_approved' => 'Is Approved',
            'is_tax' => 'Is Tax',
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
        $criteria->compare('t.due_date', $this->due_date, true);
        $criteria->compare('t.tax_invoice_number', $this->tax_invoice_number, true);
        $criteria->compare('t.supplier_invoice', $this->supplier_invoice, true);
        $criteria->compare('t.downpayment_percentage', $this->downpayment_percentage, true);
        $criteria->compare('t.downpayment_value', $this->downpayment_value, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.grand_total', $this->grand_total, true);
        $criteria->compare('t.total_payment', $this->total_payment, true);
        $criteria->compare('t.supplier_id', $this->supplier_id);
        $criteria->compare('t.receive_header_id', $this->receive_header_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.admin_id_approval', $this->admin_id_approval);
        $criteria->compare('t.is_approved', $this->is_approved);
        $criteria->compare('t.is_tax', $this->is_tax);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.tax_percentage', $this->tax_percentage);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

}
