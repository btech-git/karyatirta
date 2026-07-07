<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $tax_invoice_constant
 * @property string $reference
 * @property string $note
 * @property string $note_internal
 * @property string $downpayment_percentage
 * @property string $downpayment_value
 * @property string $discount_percentage
 * @property string $discount_value
 * @property string $shipping_fee
 * @property string $grand_total
 * @property string $total_payment
 * @property integer $customer_id
 * @property integer $employee_id_salesman
 * @property integer $admin_id
 * @property integer $is_tax
 * @property integer $is_inactive
 * @property string $due_date
 * @property integer $tax_percentage
 *
 * @property SaleOrderDetail[] $saleOrderDetails
 * @property EmployeeIdSalesman $employeeIdSalesman
 * @property Customer $customer
 * @property Admin $admin
 * @property SalePaymentDetail[] $salePaymentDetails
 */
class SaleOrderHeaderBase extends MonthlyTransactionActiveRecord {

    public function tableName() {
        return 'tblkt_sale_order_header';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, date, customer_id, admin_id, due_date, employee_id_salesman', 'required'),
            array('cn_ordinal, cn_month, cn_year, customer_id, admin_id, is_tax, is_inactive, employee_id_salesman, tax_percentage', 'numerical', 'integerOnly' => true),
            array('tax_invoice_constant', 'length', 'max' => 60),
            array('reference', 'length', 'max' => 255),
            array('downpayment_percentage, discount_percentage', 'length', 'max' => 10),
            array('downpayment_value, discount_value, shipping_fee, grand_total, total_payment', 'length', 'max' => 18),
            array('note, note_internal', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, date, tax_invoice_constant, reference, note, note_internal, downpayment_percentage, downpayment_value, discount_percentage, discount_value, shipping_fee, grand_total, total_payment, customer_id, admin_id, is_tax, is_inactive, due_date, employee_id_salesman, tax_percentage', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'saleOrderDetails' => array(self::HAS_MANY, 'SaleOrderDetail', 'sale_order_header_id'),
            'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
            'employeeIdSalesman' => array(self::BELONGS_TO, 'Employee', 'employee_id_salesman'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'salePaymentDetails' => array(self::HAS_MANY, 'SalePaymentDetail', 'sale_order_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'cn_ordinal' => 'Cn Ordinal',
            'cn_month' => 'Cn Month',
            'cn_year' => 'Cn Year',
            'date' => 'Date',
            'tax_invoice_constant' => 'Tax Invoice Constant',
            'reference' => 'Reference',
            'note' => 'Note',
            'note_internal' => 'Note Internal',
            'downpayment_percentage' => 'Downpayment Percentage',
            'downpayment_value' => 'Downpayment Value',
            'discount_percentage' => 'Discount Percentage',
            'discount_value' => 'Discount Value',
            'shipping_fee' => 'Shipping Fee',
            'grand_total' => 'Grand Total',
            'total_payment' => 'Total Payment',
            'customer_id' => 'Customer',
            'admin_id' => 'Admin',
            'is_tax' => 'Is Tax',
            'is_inactive' => 'Is Inactive',
            'due_date' => 'Due Date',
            'employee_id_salesman' => 'Salesman',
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
        $criteria->compare('t.tax_invoice_constant', $this->tax_invoice_constant, true);
        $criteria->compare('t.reference', $this->reference, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.note_internal', $this->note_internal, true);
        $criteria->compare('t.downpayment_percentage', $this->downpayment_percentage, true);
        $criteria->compare('t.downpayment_value', $this->downpayment_value, true);
        $criteria->compare('t.discount_percentage', $this->discount_percentage, true);
        $criteria->compare('t.discount_value', $this->discount_value, true);
        $criteria->compare('t.shipping_fee', $this->shipping_fee, true);
        $criteria->compare('t.grand_total', $this->grand_total, true);
        $criteria->compare('t.total_payment', $this->total_payment, true);
        $criteria->compare('t.customer_id', $this->customer_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_tax', $this->is_tax);
        $criteria->compare('t.is_inactive', $this->is_inactive);
        $criteria->compare('t.due_date', $this->due_date, true);
        $criteria->compare('t.employee_id_salesman', $this->employee_id_salesman);
        $criteria->compare('t.tax_percentage', $this->tax_percentage);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

}
