<?php
class SaleIndentController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('saleIndentCreate') || Yii::app()->user->checkAccess('saleIndentEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin' || $filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }
//---------------------------------------------------------------------------------------------------------------------
    public function actionCreate() {
        $saleIndent = $this->instantiate(null);
        $saleIndent->header->admin_id =  Yii::app()->user->id;

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        if (isset($_POST['Submit'])) {
            $this->loadState($saleIndent);
            $saleIndent->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($saleIndent->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($saleIndent->header->date)));
//            $purchaseContract->header->date_created = date('Y-m-d');
            
            if ($saleIndent->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $saleIndent->header->id));
        }

        $this->render('create', array(
            'saleIndent' => $saleIndent,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
        ));
    }
//-----------------------------------------------------------------------------------------------------------------------------------------
    public function actionUpdate($id) {
        $saleIndent = $this->instantiate($id);

        //update filter if one of product, color or category is selected

        $day = Yii::app()->dateFormatter->format('dd', strtotime($saleIndent->header->date));
        $month = Yii::app()->dateFormatter->format('MM', strtotime($saleIndent->header->date));
        $year = Yii::app()->dateFormatter->format('y', strtotime($saleIndent->header->date));

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        $details = array();
        foreach($saleIndent->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $saleIndent->details = $details;

        if (isset($_POST['Submit'])) {

            $this->loadState($saleIndent);
            $saleIndent->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($saleIndent->header->date));
            $saleIndent->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($saleIndent->header->date));

            if ($saleIndent->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleIndent->header->id));
        }

        $this->render('update', array(
            'saleIndent' => $saleIndent,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
        ));
    }
//-----------------------------------------------------------------------------------------------------------------------------------------------------
    public function actionView($id) {
        $saleIndent = $this->loadModel($id);

        $customer = $saleIndent->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_indent_header_id', $saleIndent->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('SaleIndentDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => count($saleIndent->saleIndentDetails),
            ),
        ));

        $this->render('view', array(
            'saleIndent' => $saleIndent,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }
//-----------------------------------------------------------------------------------------------------------------------------------------
    public function actionAdmin() {
        $saleIndent = Search::bind(new SaleIndentHeader('search'), isset($_GET['SaleIndentHeader']) ? $_GET['SaleIndentHeader'] : array());

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleIndent->resetScope()->search();
        $dataProvider->criteria->with = array('customer:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        if (!empty($customerCompany)) {
            $dataProvider->criteria->with = array('customer:resetScope');
            $dataProvider->criteria->compare('customer.company', $customerCompany);
        }

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'saleIndent' => $saleIndent,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

//            if ($model->header->saleIndentReturnHeaders != NULL) {
//                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
//            } else {

                $model->header->is_inactive = ActiveRecord::INACTIVE;
                $model->header->update(array('is_inactive'));

                foreach ($model->details as $detail) {
                    $detail->is_inactive = ActiveRecord::INACTIVE;
                    $detail->update(array('is_inactive'));
                }
//            }
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['SaleIndentHeader']['customer_id'])) ? $_POST['SaleIndentHeader']['customer_id'] : '';

            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_address' => CHtml::value($customer, 'address'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleIndent = $this->instantiate($id);

            $this->loadState($saleIndent);

            $totalQuantity = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleIndent->totalQuantity));

            echo CJSON::encode(array(
                'totalQuantity' => $totalQuantity,
            ));
        }
    }


    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleIndent = $this->instantiate($id);

            $this->loadState($saleIndent);

            if (isset($_POST['selectedIds'])) {
                $ids = array();
                $ids = $_POST['selectedIds'];

                foreach ($ids as $id) {
                    $saleIndent->addDetail($id);
                }
            }
            else if (isset($_POST['ProductId']))
                $saleIndent->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'saleIndent' => $saleIndent,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleIndent = $this->instantiate($id);

            $this->loadState($saleIndent);

            $saleIndent->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleIndent' => $saleIndent,
            ));
        }
    }

    public function actionAjaxHtmlUpdateProducts($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleIndent = $this->instantiate($id);

            $this->loadState($saleIndent);

            $this->renderPartial('_detail', array(
                'saleIndent' => $saleIndent,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $saleIndent = new SaleIndent(new SaleIndentHeader(), array());
        else {
            $saleIndentHeader = $this->loadModel($id);
            $saleIndent = new SaleIndent($saleIndentHeader, $saleIndentHeader->saleIndentDetails);
        }

        return $saleIndent;
    }

    public function loadModel($id) {
        $model = SaleIndentHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($saleIndent) {
        if (isset($_POST['SaleIndentHeader'])) {
            $saleIndent->header->attributes = $_POST['SaleIndentHeader'];
        }
        if (isset($_POST['SaleIndentDetail'])) {
            foreach ($_POST['SaleIndentDetail'] as $i => $item) {
                if (isset($saleIndent->details[$i]))
                    $saleIndent->details[$i]->attributes = $item;
                else {
                    $detail = new SaleIndentDetail();
                    $detail->attributes = $item;
                    $saleIndent->details[] = $detail;
                }
            }
            if (count($_POST['SaleIndentDetail']) < count($saleIndent->details))
                array_splice($saleIndent->details, $i + 1);
        }
        else
            $saleIndent->details = array();
    }    
}
