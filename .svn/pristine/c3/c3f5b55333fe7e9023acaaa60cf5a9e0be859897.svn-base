<?php

class DepositController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('depositCreate') || Yii::app()->user->checkAccess('depositEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('depositCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('depositEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = DepositHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($deposit) {
        if (isset($_POST['DepositHeader'])) {
            $deposit->header->attributes = $_POST['DepositHeader'];
        }
        if (isset($_POST['DepositDetail'])) {
            foreach ($_POST['DepositDetail'] as $i => $item) {
                if (isset($deposit->details[$i]))
                    $deposit->details[$i]->attributes = $item;
                else {
                    $detail = new DepositDetail();
                    $detail->attributes = $item;
                    $deposit->details[] = $detail;
                }
            }
            if (count($_POST['DepositDetail']) < count($deposit->details))
                array_splice($deposit->details, $i + 1);
        }
        else
            $deposit->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $deposit = new Deposit(new DepositHeader(), array());
        else {
            $depositHeader = $this->loadModel($id);
            $deposit = new Deposit($depositHeader, $depositHeader->depositDetails);
        }

        return $deposit;
    }

    public function actionCreate() {
        $deposit = $this->instantiate(null);
        $deposit->header->admin_id =  Yii::app()->user->id;

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->searchWithPaging();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        if (isset($_POST['Submit'])) {
            $this->loadState($deposit);
            $deposit->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($deposit->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($deposit->header->date)));

            if ($deposit->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $deposit->header->id));
            }
        }

        $this->render('create', array(
            'deposit' => $deposit,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider,
        ));
    }

    public function actionView($id) {
        $deposit = $this->loadModel($id);

        $account = $deposit->account(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('deposit_header_id', $deposit->id);
        $detailsDataProvider = new CActiveDataProvider('DepositDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($deposit->depositDetails),
            ),
        ));

        $this->render('view', array(
            'deposit' => $deposit,
            'account' => $account,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $deposit = $this->loadModel($id);

        $account = $deposit->account(array('scopes' => 'resetScope'));

        $this->render('memo', array(
            'deposit' => $deposit,
            'account' => $account,
        ));
    }

    public function actionAdmin() {
        $deposit = Search::bind(new DepositHeader('search'), isset($_GET['DepositHeader']) ? $_GET['DepositHeader'] : array());

        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';
        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $deposit->resetScope()->searchWithPaging();

        $dataProvider->criteria->with = array(
            'account:resetScope',
        );

        $dataProvider->criteria->order = 't.date DESC';

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'deposit' => $deposit,
            'dataProvider' => $dataProvider,
            'date' => $date,
        ));
    }

    public function actionUpdate($id) {
        $deposit = $this->instantiate($id);

        $deposit->header->admin_id =  Yii::app()->user->id;

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->searchWithPaging();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        $details = array();
        foreach ($deposit->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $deposit->details = $details;

        if (isset($_POST['Submit']) || isset($_POST['Review'])) {

            $this->loadState($deposit);
            $deposit->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($deposit->header->date));
            $deposit->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($deposit->header->date));

            if ($deposit->save(Yii::app()->db)) {
                if (isset($_POST['Submit'])) {
                    Yii::app()->session['DepositMemoAllowed'] = true;
                    $this->redirect(array('create'));
                } else if (isset($_POST['Review'])) {
                    Yii::app()->session['DepositMemoAllowed'] = true;
                    $this->redirect(array('view', 'id' => $deposit->header->id));
                }
            }
        }
        if (isset($_POST['Cancel'])) {
            $this->redirect(array('admin'));
        }

        $this->render('update', array(
            'deposit' => $deposit,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $depositHeader = $this->loadModel($id);
            if ($depositHeader !== null) {
                
                AccountJournal::model()->deleteAllByAttributes(array(
                    'transaction_number' => $depositHeader->getCodeNumber(DepositHeader::CN_CONSTANT),
                    'transaction_type' => AccountingJournalHelper::DEPOSIT,
                ));

                $depositHeader->is_inactive = !$depositHeader->is_inactive;
                $depositHeader->update(array('is_inactive'));

                foreach ($depositHeader->depositDetails as $depositDetail) {
                    $depositDetail->is_inactive = ActiveRecord::INACTIVE;
                    $depositDetail->update(array('is_inactive'));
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
            $deposit = $this->instantiate($id);
            $this->loadState($deposit);

            $accountId = isset($_POST['AccountId']) ? $_POST['AccountId'] : '';
            if (!empty($accountId))
                $deposit->addDetail($accountId);

            $this->renderPartial('_detail', array(
                'deposit' => $deposit,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $deposit = $this->instantiate($id);
            $this->loadState($deposit);

            $deposit->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'deposit' => $deposit,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $deposit = $this->instantiate($id);
            $this->loadState($deposit);

            $object = array(
                'amount' => Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($deposit->details[$index], 'amount')),
                'total' => Yii::app()->numberFormatter->format('#,##0.00', $deposit->total),
            );

            echo CJSON::encode($object);
        }
    }

}