<?php

class AccountJournal extends AccountJournalBase
{
    public $currentSaldo;
          
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public static function graphProfitLoss($year) {
        $sql = "SELECT year, month, SUM(amount) AS net_profit_loss
                FROM
                (
                    SELECT 
                        a.account_category_id,
                        SUBSTRING(date, 1, 4) AS year,
                        SUBSTRING(date, 6, 2) AS month,
                        COALESCE(SUM(credit - debit), 0) AS amount
                    FROM
                        tblkt_account_journal aj
                            INNER JOIN
                        tblkt_account a ON a.id = aj.account_id
                    WHERE
                        a.account_category_id = 26
                            AND SUBSTRING(date, 1, 4) = :year
                    GROUP BY a.account_category_id , SUBSTRING(date, 1, 4) , SUBSTRING(date, 6, 2)
                    UNION ALL
                    SELECT 
                        a.account_category_id,
                        SUBSTRING(date, 1, 4) AS year,
                        SUBSTRING(date, 6, 2) AS month,
                        COALESCE(SUM(credit - debit), 0) AS amount
                    FROM
                        tblkt_account_journal aj
                            INNER JOIN
                        tblkt_account a ON a.id = aj.account_id
                    WHERE
                        a.account_category_id = 28
                            AND SUBSTRING(date, 1, 4) = :year
                    GROUP BY a.account_category_id , SUBSTRING(date, 1, 4) , SUBSTRING(date, 6, 2)
                    UNION ALL
                    SELECT 
                        a.account_category_id,
                        SUBSTRING(date, 1, 4) AS year,
                        SUBSTRING(date, 6, 2) AS month,
                        COALESCE(SUM(credit - debit), 0) AS amount
                    FROM
                        tblkt_account_journal aj
                            INNER JOIN
                        tblkt_account a ON a.id = aj.account_id
                    WHERE
                        a.account_category_id = 29
                            AND SUBSTRING(date, 1, 4) = :year
                    GROUP BY a.account_category_id , SUBSTRING(date, 1, 4) , SUBSTRING(date, 6, 2)
                    UNION ALL
                    SELECT 
                        a.account_category_id,
                        SUBSTRING(date, 1, 4) AS year,
                        SUBSTRING(date, 6, 2) AS month,
                        COALESCE(SUM(credit - debit), 0) AS amount
                    FROM
                        tblkt_account_journal aj
                            INNER JOIN
                        tblkt_account a ON a.id = aj.account_id
                    WHERE
                        a.account_category_id = 30
                            AND SUBSTRING(date, 1, 4) = :year
                    GROUP BY a.account_category_id , SUBSTRING(date, 1, 4) , SUBSTRING(date, 6, 2)
                    UNION ALL
                    SELECT 
                        a.account_category_id,
                        SUBSTRING(date, 1, 4) AS year,
                        SUBSTRING(date, 6, 2) AS month,
                        COALESCE(SUM(credit - debit), 0) AS amount
                    FROM
                        tblkt_account_journal aj
                            INNER JOIN
                        tblkt_account a ON a.id = aj.account_id
                    WHERE
                        a.account_category_id = 31
                            AND SUBSTRING(date, 1, 4) = :year
                    GROUP BY a.account_category_id , SUBSTRING(date, 1, 4) , SUBSTRING(date, 6, 2)
                    UNION ALL
                    SELECT 
                        a.account_category_id,
                        SUBSTRING(date, 1, 4) AS year,
                        SUBSTRING(date, 6, 2) AS month,
                        COALESCE(SUM(credit - debit), 0) AS amount
                    FROM
                        tblkt_account_journal aj
                            INNER JOIN
                        tblkt_account a ON a.id = aj.account_id
                    WHERE
                        a.account_category_id = 32
                            AND SUBSTRING(date, 1, 4) = :year
                    GROUP BY a.account_category_id , SUBSTRING(date, 1, 4) , SUBSTRING(date, 6, 2)
                    UNION ALL
                    SELECT 
                        a.account_category_id,
                        SUBSTRING(date, 1, 4) AS year,
                        SUBSTRING(date, 6, 2) AS month,
                        COALESCE(SUM(credit - debit), 0) AS amount
                    FROM
                        tblkt_account_journal aj
                            INNER JOIN
                        tblkt_account a ON a.id = aj.account_id
                    WHERE
                        a.account_category_id = 33
                            AND SUBSTRING(date, 1, 4) = :year
                    GROUP BY a.account_category_id , SUBSTRING(date, 1, 4) , SUBSTRING(date, 6, 2)
                ) profit_loss
                GROUP BY year, month";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, array(':year' => $year));
        
        return $resultSet;
    }

}