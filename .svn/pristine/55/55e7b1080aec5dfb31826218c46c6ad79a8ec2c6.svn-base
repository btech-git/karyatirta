<?php

class Product extends ProductBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchForPopUp() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.code', $this->code, true);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.size', $this->size, true);
        $criteria->compare('t.selling_price', $this->selling_price, true);
        $criteria->compare('t.product_category_id', $this->product_category_id);
        $criteria->compare('t.unit_id', $this->unit_id);
        $criteria->compare('t.brand_id', $this->brand_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
    }

    public function searchForSaleOrderByItem($startDate, $endDate) {
        $criteria = new CDbCriteria();
        $criteria->addCondition(
            'EXISTS (
                SELECT sd.product_id
                FROM ' . SaleOrderDetail::model()->tableName() . ' sd
                JOIN ' . SaleOrderHeader::model()->tableName() . ' sh ON sd.sale_order_header_id = sh.id 
                WHERE t.id = sd.product_id AND sh.date BETWEEN :startDate AND :endDate AND sd.is_inactive = 0
                GROUP BY sd.product_id
            )'
        );

        $criteria->params = array(
            ':startDate' => $startDate,
            ':endDate' => $endDate
        );

        return new CActiveDataProvider(new Product(), array(
            'criteria' => $criteria
        ));
    }

//    public function searchForPurchaseByItem($startDate, $endDate) {
//        $criteria = new CDbCriteria();
//        $criteria->addCondition(
//            'EXISTS (
//                SELECT sd.product_id
//                FROM ' . PurchaseDetail::model()->tableName() . ' sd
//                JOIN ' . PurchaseHeader::model()->tableName() . ' sh ON sd.purchase_header_id = sh.id 
//                WHERE t.id = sd.product_id AND sh.date BETWEEN :startDate AND :endDate
//                GROUP BY sd.product_id)'
//        );
//
//        $criteria->params = array(
//            ':startDate' => $startDate,
//            ':endDate' => $endDate
//        );
//
//        return new CActiveDataProvider(new Product(), array(
//            'criteria' => $criteria
//        ));
//    }

    public function searchForReport() {
        $criteria = new CDbCriteria;

        $criteria->condition = "t.id IN 
        (
            SELECT product_id
            FROM " . Inventory::model()->tableName() . "
            WHERE product_id = t.id
            HAVING SUM( quantity_in - quantity_out ) <> 0
        )
        AND t.is_inactive = 0 ";

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.code', $this->code, true);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.size', $this->size, true);
        $criteria->compare('t.selling_price', $this->selling_price, true);
        $criteria->compare('t.product_category_id', $this->product_category_id);
        $criteria->compare('t.unit_id', $this->unit_id);
        $criteria->compare('t.brand_id', $this->brand_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'pagination' => array(
                'pageSize' => 50,
            ),
            'criteria' => $criteria,
        ));
    }

    public function getInventoryStock($warehouseIdPost = null) {
        $sql = SqlGenerator::inventoryStock();
        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(':product_id' => $this->id));

        return ($value === false) ? 0 : $value;
    }

    public function getInventoryStockValue($warehouseIdPost = null) {
        $sql = SqlGenerator::inventoryStockValue();
        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(':product_id' => $this->id));

        return ($value === false) ? 0 : $value;
    }

    public function getAveragePurchasePrice() {
        $sql = "SELECT COALESCE(SUM(unit_price * quantity * (1 - discount / 100) * 1.1) / SUM(quantity), 0) AS average_price
                FROM " . PurchaseDetail::model()->tableName() . " 
                WHERE product_id = :product_id";
        
        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(':product_id' => $this->id));

        return ($value === false) ? 0 : $value;
    }
    
}