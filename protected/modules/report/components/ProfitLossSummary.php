<?php

class ProfitLossSummary extends CComponent {

    public static function getAccountList() {
        $accounts = array();

        //find sale
        $criteria = new CDbCriteria();
        $criteria->join = '
			JOIN ' . Account::model()->tableName() . ' accounts ON accounts.account_category_id = t.id
		';
        $criteria->compare('t.id', 26);
        $accounts['sale'] = AccountCategory::model()->find($criteria);

        //find purchase
        $criteria = new CDbCriteria();
        $criteria->join = '
			JOIN ' . Account::model()->tableName() . ' accounts ON accounts.account_category_id = t.id
		';

        $criteria->compare('t.id', 28);
        $accounts['purchase'] = AccountCategory::model()->find($criteria);

        //find expense
        $criteria = new CDbCriteria();
        $criteria->join = '
			JOIN ' . Account::model()->tableName() . ' accounts ON accounts.account_category_id = t.id
		';
        $criteria->compare('t.id', 29);
        $accounts['expenseOperational'] = AccountCategoryType::model()->find($criteria);

        //find expense
        $criteria = new CDbCriteria();
        $criteria->join = '
			JOIN ' . Account::model()->tableName() . ' accounts ON accounts.account_category_id = t.id
		';
        $criteria->compare('t.id', 30);
        $accounts['expenseSales'] = AccountCategoryType::model()->find($criteria);

        //find expense
        $criteria = new CDbCriteria();
        $criteria->join = '
			JOIN ' . Account::model()->tableName() . ' accounts ON accounts.account_category_id = t.id
		';
        $criteria->compare('t.id', 31);
        $accounts['expenseGeneral'] = AccountCategoryType::model()->find($criteria);

        //find other income
        $criteria = new CDbCriteria();
        $criteria->join = '
			JOIN ' . Account::model()->tableName() . ' accounts ON accounts.account_category_id = t.id
		';
        $criteria->compare('t.id', 32);
        $accounts['otherIncome'] = AccountCategory::model()->find($criteria);

        //find other expense
        $criteria = new CDbCriteria();
        $criteria->join = '
			JOIN ' . Account::model()->tableName() . ' accounts ON accounts.account_category_id = t.id
		';

        $criteria->compare('t.id', 33);
        $accounts['otherExpense'] = AccountCategory::model()->find($criteria);

        return $accounts;
    }

}
