<?php

class SaleOrderHeader extends SaleOrderHeaderBase {
    const CN_CONSTANT = 'INV';
    const CN_CONSTANT_DELIVERY = 'SJ';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getQuantityTotal() {
        $total = 0;
        
        foreach ($this->saleOrderDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->quantity;
        }

        return $total;
    }
    
    public function getSubTotal() {
        $total = 0.00;
        
        foreach ($this->saleOrderDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->total;
//                $total += $detail->memoTotal;
        }

        return $total;
    }

    public function getMemoSubTotal() {
        $total = 0.00;
        
        foreach ($this->saleOrderDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->memoTotal;
        }

        return $total;
    }  
    
    public function getDiscountAmount() {
        return $this->discount_percentage / 100 * self::getSubTotal();
    }

//    public function getTaxPercentage() {
//        return ((int) $this->is_tax === 1) ? 10 : 0;
//    }

    public function getMemoCalculatedTax() {
        return ($this->memoSubTotal - $this->discount_value - $this->downpayment_value) * ($this->tax_percentage / 100);
    }
    
    public function getMemoGrandTotal() {
        return $this->getMemoSubTotal() - $this->discount_value - $this->downpayment_value + $this->getMemoCalculatedTax() + $this->shipping_fee;         
//        return ($price % 100 === 0) ? $price : 100 * (intval($price / 100) + 1);
    }
    
    public function getCalculatedTax() {
        return ($this->subTotal - $this->discount_value - $this->downpayment_value) * ($this->taxPercentage / 100);
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->discount_value - $this->downpayment_value + $this->getCalculatedTax() + $this->shipping_fee;
    }
    
    public function getReportCalculatedTax() {
        return $this->subTotal * ($this->taxPercentage / 100);
    }
    
    public function getTotalAveragePurchasePrice() {
        $total = 0.00;
        
        foreach ($this->saleOrderDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->averagePrice;
        }

        return $total;
    }
    
    public function getProfitLoss() {
        return $this->grand_total - $this->totalAveragePurchasePrice;
    }

    public function getProfitLossNoDownpayment() {
        return $this->subTotal + $this->reportCalculatedTax + $this->shipping_fee - $this->totalAveragePurchasePrice;
    }

    public function searchWithPaging() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.reference', $this->reference, true);
        $criteria->compare('t.discount_percentage', $this->discount_percentage, true);
        $criteria->compare('t.discount_value', $this->discount_value, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.customer_id', $this->customer_id);
        $criteria->compare('t.admin_id', $this->admin_id);
        $criteria->compare('t.is_tax', $this->is_tax);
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

//    public function searchByDelivery() {
//        $criteria = new CDbCriteria;
//
//        $criteria->condition = 'EXISTS (
//            ' . SqlViewGenerator::saleQuantityRemaining() . '
//            WHERE t.id = s.sale_order_header_id
//            HAVING quantity_sold > 0
//        )';
//
//        $criteria->compare('cn_ordinal', $this->cn_ordinal);
//        $criteria->compare('cn_month', $this->cn_month);
//        $criteria->compare('cn_year', $this->cn_year);
//        $criteria->compare('date', $this->date, true);
//        $criteria->compare('customer_id', $this->customer_id);
//        $criteria->compare('note', $this->note);
//        $criteria->compare('t.is_inactive', 0); //select active purchase header
//
//        return new CActiveDataProvider($this, array(
//            'criteria' => $criteria,
//        ));
//    }

    public function getGrandTotalAfterDownpayment() {
        return $this->grand_total - $this->downpayment_value;
    }

    public function getTotalRemaining() {
        return $this->grand_total - $this->total_payment;
    }

    public function searchBySalePayment() {
        $criteria = new CDbCriteria;

        $criteria->condition = "(grand_total - total_payment) > 0 AND t.is_inactive = 0";
        
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);

        return new CActiveDataProvider(get_class($this), array(
            'criteria' => $criteria,
        ));
    }

    public function getTotalPayment() {
        $total = 0.00;

        foreach ($this->salePaymentDetails(array(
            'condition' => 'salePaymentDetails.is_inactive = 0'
        )) as $detail)
            $total += $detail->amount;

        return $total;
    }
    
    public function getOutstandingDays() {

        $date = date('Y-m-d');
        
        $time1 = strtotime($date);
        $time2 = strtotime($this->date);

        $diff = ($time1 / 86400) - ($time2/86400)  ;
                
        return floor($diff);
    }
    
	public function getRemainingReceivableByDate($endDate)
	{
        $sql = "SELECT COALESCE(SUM(d.amount), 0) AS total_payment
                FROM " . SalePaymentHeader::model()->tableName() . " h 
                INNER JOIN " . SalePaymentDetail::model()->tableName() . " d
                ON h.id = d.sale_payment_header_id
                WHERE h.date <= :end_date AND d.sale_order_header_id = :sale_order_header_id AND d.is_inactive = 0 AND h.is_inactive = 0";
        
        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
            ':end_date' => $endDate,
            ':sale_order_header_id' => $this->id,
        ));
		
		return $this->grand_total - $value;
	}

    public static function graphSale($customerId = null) {
        if (empty($customerId)) {
            $condition = "";
            $params = array();
        } else {
            $condition = "AND customer_id = :customer_id";
            $params = array(':customer_id' => $customerId);
        }
        
        $sql = "SELECT SUBSTRING(date, 1, 4) AS year, SUBSTRING(date, 6, 2) AS month, SUM(grand_total) AS grand_total
                FROM " . SaleOrderHeader::model()->tableName() . "
                WHERE is_inactive = 0 AND (SUBSTRING(CURRENT_DATE, 1, 4) - SUBSTRING(date, 1, 4)) * 12 + (SUBSTRING(CURRENT_DATE, 6, 2) - SUBSTRING(date, 6, 2)) <= 12
                {$condition}
                GROUP BY SUBSTRING(date, 1, 4), SUBSTRING(date, 6, 2)";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }

    public static function graphSaleDaily($year, $month) {
        $sql = "SELECT SUBSTRING(date, 9, 2) AS day, SUM(grand_total) AS grand_total
                FROM " . SaleOrderHeader::model()->tableName() . "
                WHERE is_inactive = 0 AND SUBSTRING(date, 1, 4) = :year AND SUBSTRING(date, 6, 2) = :month
                GROUP BY SUBSTRING(date, 1, 4), SUBSTRING(date, 6, 2), SUBSTRING(date, 9, 2)";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, array(':year' => $year, ':month' => $month));
        
        return $resultSet;
    }
}