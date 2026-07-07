<?php

class ExpenseController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('expenseCreate') || Yii::app()->user->checkAccess('expenseEdit')))
                $this->redirect(array('/site/login'));
        }
		if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('expenseCreate'))
                $this->redirect(array('/site/login'));
        }
		if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('expenseEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = ExpenseHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($expense) {
        if (isset($_POST['ExpenseHeader'])) {
            $expense->header->attributes = $_POST['ExpenseHeader'];
        }
        if (isset($_POST['ExpenseDetail'])) {
            foreach ($_POST['ExpenseDetail'] as $i => $item) {
                if (isset($expense->details[$i]))
                    $expense->details[$i]->attributes = $item;
                else {
                    $detail = new ExpenseDetail();
                    $detail->attributes = $item;
                    $expense->details[] = $detail;
                }
            }
            if (count($_POST['ExpenseDetail']) < count($expense->details))
                array_splice($expense->details, $i + 1);
        }
        else
            $expense->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $expense = new Expense(new ExpenseHeader(), array());
        else {
            $expenseHeader = $this->loadModel($id);
            $expense = new Expense($expenseHeader, $expenseHeader->expenseDetails);
        }

        return $expense;
    }

    public function actionCreate() {
        $expense = $this->instantiate(null);
        $expense->header->admin_id =  Yii::app()->user->id;

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->searchWithPaging();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        if (isset($_POST['Submit'])) {
            $this->loadState($expense);
            $expense->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($expense->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($expense->header->date)));

            if ($expense->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $expense->header->id));
        }

        $this->render('create', array(
            'expense' => $expense,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider,
        ));
    }

    public function actionView($id) {
        $expense = $this->loadModel($id);

        $account = $expense->account(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('expense_header_id', $expense->id);
        $detailsDataProvider = new CActiveDataProvider('ExpenseDetail', array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => count($expense->expenseDetails),
                    ),
                ));

        $this->render('view', array(
            'expense' => $expense,
            'account' => $account,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $expense = $this->loadModel($id);

        $account = $expense->account(array('scopes' => 'resetScope'));

        $this->render('memo', array(
            'expense' => $expense,
            'account' => $account
        ));
    }

    public function actionAdmin() {
        $expense = Search::bind(new ExpenseHeader('search'), isset($_GET['ExpenseHeader']) ? $_GET['ExpenseHeader'] : array());

        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $expense->resetScope()->searchWithPaging();

        $dataProvider->criteria->with = array(
            'account:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.date DESC';

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'expense' => $expense,
            'dataProvider' => $dataProvider,
            'date' => $date,
        ));
    }

    public function actionUpdate($id) {
        $expense = $this->instantiate($id);

        $expense->header->admin_id = Yii::app()->user->id;
        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->searchWithPaging();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        $details = array();
        foreach ($expense->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $expense->details = $details;

        if (isset($_POST['Submit'])) {

            $this->loadState($expense);
//            $expense->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($expense->header->date));
//            $expense->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($expense->header->date));
            
            if ($expense->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $expense->header->id));
        }

        $this->render('update', array(
            'expense' => $expense,
            'account' => $account,
            'customer' => $customer,
            'accountDataProvider' => $accountDataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $expenseHeader = ExpenseHeader::model()->resetScope()->findByPk($id);
            if ($expenseHeader !== null) {
                
                AccountJournal::model()->deleteAllByAttributes(array(
                    'transaction_number' => $expenseHeader->getCodeNumber(ExpenseHeader::CN_CONSTANT),
                    'transaction_type' => AccountingJournalHelper::EXPENSE,
                ));

                $expenseHeader->is_inactive = !$expenseHeader->is_inactive;
                $expenseHeader->update(array('is_inactive'));

                foreach ($expenseHeader->expenseDetails as $expenseDetail) {
                    $expenseDetail->is_inactive = ActiveRecord::INACTIVE;
                    $expenseDetail->update(array('is_inactive'));
                }
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);
            $this->loadState($expense);

            $accountId = isset($_POST['AccountId']) ? $_POST['AccountId'] : '';

            if (!empty($accountId))
                $expense->addDetail($accountId);

            $this->renderPartial('_detail', array(
                'expense' => $expense,
            ));
        }
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['ExpenseHeader']['customer_id'])) ? $_POST['ExpenseHeader']['customer_id'] : '';

            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_address' => CHtml::value($customer, 'address'),
                'customer_city' => CHtml::value($customer, 'city'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);
            $this->loadState($expense);

            $expense->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'expense' => $expense,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);
            $this->loadState($expense);

            $object = array(
                'amount' => Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($expense->details[$index], 'amount')),
                'total' => Yii::app()->numberFormatter->format('#,##0.00', $expense->total),
            );

            echo CJSON::encode($object);
        }
    }

}