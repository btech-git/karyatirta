<?php

class Supplier extends SupplierBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchForPayablePurchase() {
        $criteria = new CDbCriteria;

        $criteria->join = 'JOIN ' . PurchaseInvoiceHeader::model()->tableName() . '  pih ON sih.supplier_id = t.id';
        $criteria->condition = "(purchaseInvoiceHeaders.grand_total - purchaseInvoiceHeaders.total_payment) > 0";

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.code', $this->code, true);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.company', $this->company, true);
        $criteria->compare('t.address', $this->address, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider(get_class($this), array(
            'criteria' => $criteria,
        ));
    }

    public function getAging1() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->purchaseInvoiceHeaders as $purchaseInvoiceHeader) {
            if ($purchaseInvoiceHeader->totalRemaining > 0 && $purchaseInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($purchaseInvoiceHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 0 && floor($diff) <= 30)
                    $amount += $purchaseInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

    public function getAging2() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->purchaseInvoiceHeaders as $purchaseInvoiceHeader) {
            if ($purchaseInvoiceHeader->totalRemaining > 0 && $purchaseInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($purchaseInvoiceHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 31 && floor($diff) <= 60)
                    $amount += $purchaseInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

    public function getAging3() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->purchaseInvoiceHeaders as $purchaseInvoiceHeader) {
            if ($purchaseInvoiceHeader->totalRemaining > 0 && $purchaseInvoiceHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($purchaseInvoiceHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 61)
                    $amount += $purchaseInvoiceHeader->totalRemaining;
            }
        }

        return $amount;
    }

	public function getTotalInvoiceByDate($startDate)
	{
		$amountTotal = 0.00;

        $purchaseHeaders = $this->getRelated('purchaseInvoiceHeaders', false, array(
            'condition' => "date <= :startDate AND is_inactive = 0",
            'params' => array(
                ':startDate' => $startDate,
            ),
		));

		if ($purchaseHeaders != null) {
			foreach ($purchaseHeaders as $purchaseHeader)
				$amountTotal += $purchaseHeader->totalRemaining;
		}
		
		return $amountTotal;
	}

	
	public function getTotalPaymentByDate($startDate)
	{
		$amountTotal = 0.00;

        $purchasePaymentHeaders = $this->getRelated('purchasePaymentHeaders', false, array(
            'condition' => "date <= :startDate",
            'params' => array(
                ':startDate' => $startDate,
            ),
		));

		if ($purchasePaymentHeaders != null) {
			foreach ($purchasePaymentHeaders as $purchasePaymentHeader)
				$amountTotal += $purchasePaymentHeader->totalPayment;
		}
		
		return $amountTotal;
	}
	
	public function getPurchasePayableByDate($startDate)
	{
		return $this->getTotalInvoiceByDate($startDate);
	}
}