<?php

class ProfitLossController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('accounting')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
//        $accounts = ProfitLossSummary::getAccountList();

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        
        $sql = "SELECT 
                    a.account_category_id AS id,
                    ac.name AS name,
                    SUBSTRING(date, 1, 4) AS year,
                    SUBSTRING(date, 6, 2) AS month,
                    COALESCE(SUM(credit - debit), 0) as amount
                FROM
                    tblkt_account_journal aj
                INNER JOIN
                    tblkt_account a ON a.id = aj.account_id
                INNER JOIN
                    tblkt_account_category ac ON ac.id = a.account_category_id
                WHERE
                    (ac.id = 26
                        OR ac.id = 28
                        OR ac.id = 29
                        OR ac.id = 30
                        OR ac.id = 31
                        OR ac.id = 32
                        OR ac.id = 33)
                        AND date BETWEEN :startDate AND :endDate
                GROUP BY ac.id
                ORDER BY id ASC";
        
        $params= array(
            ':startDate' => $startDate,
            ':endDate' => $endDate
        );

        $rows = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        $this->render('summary', array(
            'rows' => $rows,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }
}
