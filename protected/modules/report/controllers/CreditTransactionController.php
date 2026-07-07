<?php

class CreditTransactionController extends Controller
{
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

	public function actionSummary()
	{
        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $customerName = (isset($_GET['CustomerName'])) ? $_GET['CustomerName'] : '';

        $creditTransactionSummary = new CreditTransactionSummary($customer->search());
        $creditTransactionSummary->setupLoading();
        $creditTransactionSummary->setupPaging($pageSize, $currentPage);
        $creditTransactionSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerName' => $customerName,
        );
        $creditTransactionSummary->setupFilter($filters);

		$this->render('summary', array(
            'creditTransactionSummary' => $creditTransactionSummary,
            'customer' => $customer,
            'startDate' => $startDate,
			'endDate' => $endDate,
			'currentSort' => $currentSort,
            'customerName' => $customerName,
		));
	}
}