<?php

class ExpenseController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('expenseReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }
	
    public function actionSummary() {
        $expenseHeader = Search::bind(new ExpenseHeader('search'), isset($_GET['ExpenseHeader']) ? $_GET['ExpenseHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $number = (isset($_GET['Number'])) ? $_GET['Number'] : '';
        $accountId = (isset($_GET['AccountId'])) ? $_GET['AccountId'] : '';

        $expenseSummary = new ExpenseSummary($expenseHeader->search());
        $expenseSummary->setupLoading();
        $expenseSummary->setupPaging($pageSize, $currentPage);
        $expenseSummary->setupSorting();
        $expenseSummary->setupFilter($startDate, $endDate, $accountId);

        $this->render('summary', array(
            'expenseHeader' => $expenseHeader,
            'expenseSummary' => $expenseSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'number' => $number,
            'accountId' => $accountId
        ));
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->totalExpense;

        return $grandTotal;
    }

}
