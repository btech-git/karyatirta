<?php

class Customer extends CustomerBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchForCreditSale() {
        $criteria = new CDbCriteria;

        $criteria->join = 'JOIN ' . SaleOrderHeader::model()->tableName() . '  sih ON sih.customer_id = t.id';
        $criteria->condition = "(saleOrderHeaders.grand_total - saleOrderHeaders.total_payment) > 0 AND saleOrderHeaders.is_inactive = 0";

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.code', $this->code, true);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.company', $this->company, true);
        $criteria->compare('t.address', $this->address, true);
        $criteria->compare('t.phone', $this->phone, true);
        $criteria->compare('t.fax', $this->fax, true);
        $criteria->compare('t.email', $this->email, true);
        $criteria->compare('t.tax_number', $this->tax_number, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider(get_class($this), array(
            'criteria' => $criteria,
        ));
    }

    public function getAging1() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->saleOrderHeaders as $saleOrderHeader) {
            if ($saleOrderHeader->totalRemaining > 0 && $saleOrderHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($saleOrderHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 0 && floor($diff) <= 30)
                    $amount += $saleOrderHeader->totalRemaining;
            }
        }

        return $amount;
    }

    public function getAging2() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->saleOrderHeaders as $saleOrderHeader) {
            if ($saleOrderHeader->totalRemaining > 0 && $saleOrderHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($saleOrderHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 31 && floor($diff) <= 60)
                    $amount += $saleOrderHeader->totalRemaining;
            }
        }

        return $amount;
    }

    public function getAging3() {
        $amount = 0.00;
        $date = date('Y-m-d');

        foreach ($this->saleOrderHeaders as $saleOrderHeader) {
            if ($saleOrderHeader->totalRemaining > 0 && $saleOrderHeader->is_inactive == 0) {
                $time1 = strtotime($date);
                $time2 = strtotime($saleOrderHeader->date);

                $diff = ($time1 / 3600 / 24) - ($time2 / 3600 / 24);
                if (floor($diff) >= 61)
                    $amount += $saleOrderHeader->totalRemaining;
            }
        }

        return $amount;
    }

	public function getTotalInvoiceByDate($endDate)
	{
		$amountTotal = 0.00;

        $saleOrderHeaders = $this->getRelated('saleOrderHeaders', false, array(
            'condition' => "date <= :startDate",
            'params' => array(
                ':startDate' => $endDate,
            ),
		));

		if ($saleOrderHeaders != null) {
			foreach ($saleOrderHeaders as $saleOrderHeader)
				$amountTotal += $saleOrderHeader->grand_total;
		}
		
		return $amountTotal;
	}

	public function getTotalPaymentByDate($endDate)
	{
		$amountTotal = 0.00;

        $salePaymentHeaders = $this->getRelated('salePaymentHeaders', false, array(
            'condition' => "date <= :startDate",
            'params' => array(
                ':startDate' => $endDate,
            ),
		));

		if ($salePaymentHeaders != null) {
			foreach ($salePaymentHeaders as $salePaymentHeader)
				$amountTotal += $salePaymentHeader->totalPayment;
		}
		
		return $amountTotal;
	}
	
	public function getSaleReceivablesByDate($endDate)
	{
		return $this->getTotalInvoiceByDate($endDate) - $this->getTotalPaymentByDate($endDate);
	}

}