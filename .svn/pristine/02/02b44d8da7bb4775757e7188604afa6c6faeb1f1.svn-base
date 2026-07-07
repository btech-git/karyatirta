<?php

class PayablePurchaseByDateController extends Controller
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
        $suppliers = Supplier::model()->findAll(array('order' => 'company ASC'));
        
		$startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
		$pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
		$currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
		$currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

		$this->render('summary', array(
            'suppliers' => $suppliers,
			'startDate' => $startDate,
			'currentSort' => $currentSort,
		));
	}
}

