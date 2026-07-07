<?php

class SqlGenerator extends CComponent {

    public static function bankBook() {
        $sql = "SELECT dc.date, a.name AS account, dc.debit, dc.credit, dc.detail_account_id, dc.note
                FROM
                (
                    " . SqlViewGenerator::balance() . "
                ) dc
                INNER JOIN " . Account::model()->tableName() . " a ON a.id = dc.detail_account_id OR a.id = dc.account_id
                WHERE dc.date BETWEEN :start_date AND :end_date AND dc.is_inactive = 0 AND a.is_inactive = 0 AND a.id = :account_id
                ORDER BY date ASC, account ASC";

        return $sql;
    }
    
	public static function profitLoss()
	{
		$sql = "SELECT sale.amount AS sale_amount, purchase.amount AS purchase_amount, 
				sale.amount - purchase.amount AS gross_profit_loss, 
				expense_operational.amount AS expense_operational_amount,
                expense_sales.amount AS expense_sales_amount,
                expense_general.amount AS expense_general_amount,
                other_income.amount AS other_income_amount, 
                other_expense.amount AS other_expense_amount, 
				sale.amount - purchase.amount - expense_operational.amount - expense_sales.amount - expense_general.amount - other_expense.amount + other_income.amount AS net_profit_loss 
				FROM
				(
					SELECT COALESCE(SUM(credit - debit), 0) as amount 
					FROM ". AccountJournal::model()->tableName() ." aj 
					INNER JOIN " . Account::model()->tableName() ." a ON a.id = aj.account_id 
					WHERE a.account_category_id = 26 
				) sale
				CROSS JOIN
				(
					SELECT COALESCE(SUM(debit - credit), 0) as amount 
					FROM ". AccountJournal::model()->tableName() ." aj 
					INNER JOIN " . Account::model()->tableName() ." a ON a.id = aj.account_id 
					WHERE a.account_category_id = 28
				) purchase
				CROSS JOIN
				(
					SELECT COALESCE(SUM(credit - debit), 0) as amount 
					FROM ". AccountJournal::model()->tableName() ." aj 
					INNER JOIN " . Account::model()->tableName() ." a ON a.id = aj.account_id 
					WHERE a.account_category_id = 29
				) expense_operational
				CROSS JOIN
				(
					SELECT COALESCE(SUM(credit - debit), 0) as amount 
					FROM ". AccountJournal::model()->tableName() ." aj 
					INNER JOIN " . Account::model()->tableName() ." a ON a.id = aj.account_id 
					WHERE a.account_category_id = 30
				) expense_sales
				CROSS JOIN
				(
					SELECT COALESCE(SUM(credit - debit), 0) as amount 
					FROM ". AccountJournal::model()->tableName() ." aj 
					INNER JOIN " . Account::model()->tableName() ." a ON a.id = aj.account_id 
					WHERE a.account_category_id = 31
				) expense_general
				CROSS JOIN
				(
					SELECT COALESCE(SUM(debit - credit), 0) as amount 
					FROM ". AccountJournal::model()->tableName() ." aj 
					INNER JOIN " . Account::model()->tableName() ." a ON a.id = aj.account_id 
					WHERE a.account_category_id = 32
				) other_income
				CROSS JOIN
				(
					SELECT COALESCE(SUM(credit - debit), 0) as amount 
					FROM ". AccountJournal::model()->tableName() ." aj 
					INNER JOIN " . Account::model()->tableName() ." a ON a.id = aj.account_id 
					WHERE a.account_category_id = 33
				) other_expense
                ";
		
		return $sql;
	}
    
    public static function inventoryStock() {
        $sql = "SELECT COALESCE(SUM(quantity_in - quantity_out), 0) AS stock
                FROM " . Inventory::model()->tableName() . " 
                WHERE product_id = :product_id";

        return $sql;
    }

    public static function inventoryStockValue() {
        $sql = "SELECT COALESCE(SUM((quantity_in - quantity_out) * price), 0) AS stock
                FROM " . Inventory::model()->tableName() . " 
                WHERE product_id = :product_id";

        return $sql;
    }

    public static function localStock() {
        $sql = "SELECT COALESCE(SUM(quantity_in - quantity_out), 0) 
                FROM " . Inventory::model()->tableName() . " 
                WHERE product_id = :product_id AND warehouse_id = :warehouse_id";

        return $sql;
    }

    public static function beginningBalanceLedger() {
        $sql = "SELECT (SUM(ja.debit) - SUM(ja.credit)) AS beginning_balance 
                FROM " . AccountJournal::model()->tableName() . " ja
                INNER JOIN " . Account::model()->tableName() . " a ON a.id = ja.account_id
                WHERE a.id = :account_id AND ja.date < :start_date";

        return $sql;
    }

    public static function endBalanceLedger() {
        $sql = "SELECT (SUM(ja.debit) - SUM(ja.credit)) AS beginning_balance 
                FROM " . AccountJournal::model()->tableName() . " ja
                INNER JOIN " . Account::model()->tableName() . " a ON a.id = ja.account_id
                WHERE a.id = :account_id AND ja.date <= :end_date";

        return $sql;
    }

    public static function endDebitLedger() {
        $sql = "SELECT SUM(ja.debit) AS beginning_debit 
                FROM " . AccountJournal::model()->tableName() . " ja
                INNER JOIN " . Account::model()->tableName() . " a ON a.id = ja.account_id
                WHERE a.id = :account_id AND ja.date BETWEEN :start_date AND :end_date";

        return $sql;
    }

    public static function endCreditLedger() {
        $sql = "SELECT SUM(ja.credit) AS beginning_debit 
                FROM " . AccountJournal::model()->tableName() . " ja
                INNER JOIN " . Account::model()->tableName() . " a ON a.id = ja.account_id
                WHERE a.id = :account_id AND ja.date BETWEEN :start_date AND :end_date";

        return $sql;
    }
}
