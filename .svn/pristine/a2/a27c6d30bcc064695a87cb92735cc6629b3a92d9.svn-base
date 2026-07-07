<?php

class DepositController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('depositReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $depositHeader = Search::bind(new DepositHeader('search'), isset($_GET['DepositHeader']) ? $_GET['DepositHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $number = (isset($_GET['Number'])) ? $_GET['Number'] : '';
        $accountId = (isset($_GET['AccountId'])) ? $_GET['AccountId'] : '';

        $depositSummary = new DepositSummary($depositHeader->search());
        $depositSummary->setupLoading();
        $depositSummary->setupPaging($pageSize, $currentPage);
        $depositSummary->setupSorting();
        $depositSummary->setupFilter($startDate, $endDate, $accountId);

        $this->render('summary', array(
            'depositHeader' => $depositHeader,
            'depositSummary' => $depositSummary,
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
            $grandTotal += $data->totalDeposit;

        return $grandTotal;
    }

}
