<?php

class PurchaseHeader extends PurchaseHeaderBase {
    const CN_CONSTANT = 'PRC';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->purchaseDetails(array(
            'condition' => 'purchaseDetails.is_inactive = 0'
        )) as $purchaseDetail)
            $total += $purchaseDetail->total;

        return $total;
    }

    public function getSubTotalQuantity() {
        $total = 0;

        foreach ($this->purchaseDetails(array(
            'condition' => 'purchaseDetails.is_inactive = 0'
        )) as $purchaseDetail)
            $total += $purchaseDetail->quantity;

        return $total;
    }

    public function getDiscountAmount() {
        return $this->discount_percentage / 100 * self::getSubTotal();
    }

//    public function getTaxPercentage() {
//        return ((int) $this->is_tax === 1) ? 10 : 0;
//    }

    public function getCalculatedTax() {
        return ($this->subTotal - $this->discountAmount) * ($this->tax_percentage / 100);
    }

    public function getGrandTotal() {
        return $this->subTotal - $this->discount_value + $this->calculatedTax;
    }

    public function getPurchaseQuantityTotal() {
        $total = 0;
        foreach ($this->purchaseDetails(array(
            'condition' => 'purchaseDetails.is_inactive = 0'
        )) as $purchaseDetail) {
            $total += $purchaseDetail->quantity;
        }

        return $total;
    }

    public function searchForPurchaseInvoice() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition("t.id NOT IN (
			SELECT purchase_header_id 
            FROM " . PurchaseInvoiceHeader::model()->tableName() . "
		)");
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }

    public function searchWithPaging() {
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

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
            ),
            'sort' => array(
                'defaultOrder' => 't.id DESC',
            ),
        ));
    }

    public function searchByReceive() {
        $criteria = new CDbCriteria;

        $criteria->condition = 'EXISTS (
			' . SqlViewGenerator::purchaseQuantityRemaining() . '
			WHERE t.id = p.purchase_header_id AND t.is_approved = 1
			HAVING quantity_purchased > 0
		)';

        $criteria->compare('cn_ordinal', $this->cn_ordinal);
        $criteria->compare('cn_month', $this->cn_month);
        $criteria->compare('cn_year', $this->cn_year);
        $criteria->compare('date', $this->date, true);
        $criteria->compare('supplier_id', $this->supplier_id);
        $criteria->compare('note', $this->note);
        $criteria->compare('t.is_inactive', 0); //select active purchase header

        $sort = new CSort;
        $sort->defaultOrder = 'supplier.company';

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => $sort
        ));
    }

}