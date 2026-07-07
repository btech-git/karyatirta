<?php

class SalePaymentController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('salePaymentCreate') || Yii::app()->user->checkAccess('salePaymentEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!Yii::app()->user->checkAccess('salePaymentCreate'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('salePaymentEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function loadModel($id) {
        $model = SalePaymentHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($salePayment) {
        if (isset($_POST['SalePaymentHeader']))
            $salePayment->header->attributes = $_POST['SalePaymentHeader'];

        if (isset($_POST['SalePaymentDetail'])) {
            foreach ($_POST['SalePaymentDetail'] as $i => $item) {
                if (isset($salePayment->details[$i]))
                    $salePayment->details[$i]->attributes = $item;
                else {
                    $detail = new SalePaymentDetail();
                    $detail->attributes = $item;
                    $salePayment->details[] = $detail;
                }
            }
            if (count($_POST['SalePaymentDetail']) < count($salePayment->details))
                array_splice($salePayment->details, $i + 1);
        }
        else
            $salePayment->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $salePayment = new SalePayment(new SalePaymentHeader(), array());
        else {
            $salePaymentHeader = $this->loadModel($id);
            $salePayment = new SalePayment($salePaymentHeader, $salePaymentHeader->salePaymentDetails);
        }

        return $salePayment;
    }

    public function actionCreate() {
        $salePayment = $this->instantiate(null);
        $salePayment->header->admin_id = Yii::app()->user->id;

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();
        $customerDataProvider->sort->defaultOrder = 't.company';

        $saleOrder = Search::bind(new SaleOrderHeader('search'), isset($_GET['SaleOrderHeader']) ? $_GET['SaleOrderHeader'] : array());

        $customerId = isset($_GET['SalePaymentHeader']['customer_id']) ? $_GET['SalePaymentHeader']['customer_id'] : '';
        $saleOrderDataProvider = $saleOrder->searchBySalePayment();
        $saleOrderDataProvider->pagination->pageSize = 20;

        if (!empty($customerId)) {
            $saleOrderDataProvider->criteria->addCondition("customer_id = :customer_id");
            $saleOrderDataProvider->criteria->params[':customer_id'] = $customerId;
        }

        if (isset($_POST['Submit'])) {
            $this->loadState($salePayment);
            $salePayment->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($salePayment->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($salePayment->header->date)));
            $salePayment->header->date_created = date('Y-m-d');

            if ($salePayment->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $salePayment->header->id));
        }

        $this->render('create', array(
            'salePayment' => $salePayment,
            'saleOrder' => $saleOrder,
            'customer' => $customer,
            'saleOrderDataProvider' => $saleOrderDataProvider,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionView($id) {
        $salePayment = $this->loadModel($id);
        $customer = $salePayment->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_payment_header_id', $salePayment->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('SalePaymentDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($salePayment->salePaymentDetails),
            ),
        ));

        $this->render('view', array(
            'salePayment' => $salePayment,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';
        $salePayment = $this->loadModel($id);

        $this->render('memo', array(
            'salePayment' => $salePayment,
        ));
    }

    public function actionAdmin() {
        $salePayment = Search::bind(new SalePaymentHeader('search'), isset($_GET['SalePaymentHeader']) ? $_GET['SalePaymentHeader'] : array());

        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $salePayment->resetScope()->searchWithPaging();

        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );

        if (!empty($customerCompany))
            $dataProvider->criteria->compare('customer.company', $customerCompany, TRUE);

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        //filter by date
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'customerCompanyName' => 'customer.company'
        );

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'salePayment' => $salePayment,
            'dataProvider' => $dataProvider,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerCompany' => $customerCompany,
            'date' => $date,
        ));
    }

    public function actionUpdate($id) {
        $salePayment = $this->instantiate($id);

        $saleOrder = Search::bind(new SaleOrderHeader('search'), isset($_GET['SaleOrderHeader']) ? $_GET['SaleOrderHeader'] : array());

        $saleOrderDataProvider = $saleOrder->searchBySalePayment();
        $saleOrderDataProvider->pagination->pageSize = 20;

        if (isset($_POST['Submit'])) {

            $this->loadState($salePayment);
//            $salePayment->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($salePayment->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($salePayment->header->date)));

            if ($salePayment->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $salePayment->header->id));
        }

        $this->render('update', array(
            'salePayment' => $salePayment,
            'saleOrder' => $saleOrder,
            'saleOrderDataProvider' => $saleOrderDataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            AccountJournal::model()->deleteAllByAttributes(array(
                'transaction_number' => $this->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
                'transaction_type' => AccountingJournalHelper::SALE_PAYMENT,
            ));

            ReportReceivable::model()->deleteAllByAttributes(array(
                'cn_ordinal_payment' => $this->header->cn_ordinal,
                'cn_month_payment' => $this->header->cn_month,
                'cn_year_payment' => $this->header->cn_year,
            ));

            if ($model->delete(Yii::app()->db))
                Yii::app()->user->setFlash('message', 'Delete Successful.');
            else
                Yii::app()->user->setFlash('message', 'Delete Failed.');

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $salePayment = $this->instantiate($id);
            $this->loadState($salePayment);

            $salePaymentCustomer = $salePayment->header->customer(array('scopes' => 'resetScope'));

            $object = array(
                'customer_id' => $salePaymentCustomer->company,
                'customer_name' => $salePaymentCustomer->name,
                'customer_address' => $salePaymentCustomer->address,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $salePayment = $this->instantiate($id);
            $this->loadState($salePayment);

            $amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment->details[$index], 'amount')));
            $totalPayment = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment, 'totalPayment')));

            echo CJSON::encode(array(
                'amount' => $amount,
                'totalPayment' => $totalPayment,
            ));
        }
    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $salePayment = $this->instantiate($id);
            $this->loadState($salePayment);

            if (isset($_POST['SalePaymentHeader']['customer_id']))
                $salePayment->resetDetail($_POST['SalePaymentHeader']['customer_id']);

            $this->renderPartial('_detail', array(
                'salePayment' => $salePayment,
            ));
        }
    }

    public function actionAjaxHtmlAddSaleInvoice($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $salePayment = $this->instantiate($id);
            $this->loadState($salePayment);

            if (isset($_POST['SaleOrderId']))
                $salePayment->addDetail($_POST['SaleOrderId']);

            $this->renderPartial('_detail', array(
                'salePayment' => $salePayment,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $salePayment = $this->instantiate($id);
            $this->loadState($salePayment);

            array_splice($salePayment->details, $index, 1);

            $this->renderPartial('_detail', array(
                'salePayment' => $salePayment,
            ));
        }
    }

    public function actionAjaxHtmlAddInvoices($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $salePayment = $this->instantiate($id);
            $this->loadState($salePayment);

            if (isset($_POST['selectedIds'])) {
                $invoices = array();
                $invoices = $_POST['selectedIds'];

                foreach ($invoices as $id) {
                    $salePayment->addDetail($id);
                }
            }

            $this->renderPartial('_detail', array(
                'salePayment' => $salePayment
            ));
        }
    }

}
