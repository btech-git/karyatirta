<?php

class PurchaseInvoiceController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('purchaseInvoiceCreate') || Yii::app()->user->checkAccess('purchaseInvoiceEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('purchaseInvoiceCreate')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('purchaseInvoiceEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

     public function actionReceiveHeaderList() {
        $receiveHeader = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : '');
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseCnOrdinal = isset($_GET['PurchaseCnOrdinal']) ? $_GET['PurchaseCnOrdinal'] : '';
        $purchaseCnMonth = isset($_GET['PurchaseCnMonth']) ? $_GET['PurchaseCnMonth'] : '';
        $purchaseCnYear = isset($_GET['PurchaseCnYear']) ? $_GET['PurchaseCnYear'] : '';
        
        $receiveHeaderDataProvider = $receiveHeader->search();
        $receiveHeaderDataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT receive_header_id
                FROM " . PurchaseInvoiceHeader::model()->tableName() . "
            )
            AND t.is_inactive = 0"
        );

        $receiveHeaderDataProvider->criteria->order = 't.id DESC';

        $this->render('receiveHeaderList', array(
            'receiveHeader' => $receiveHeader,
            'receiveHeaderDataProvider' => $receiveHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
            'purchaseCnOrdinal' => $purchaseCnOrdinal,
            'purchaseCnMonth' => $purchaseCnMonth,
            'purchaseCnYear' => $purchaseCnYear,
        ));
    }

    public function actionCreate($receiveHeaderId) {
        $purchaseInvoice = $this->instantiate(null);
        $receiveHeader = ReceiveHeader::model()->findByPk($receiveHeaderId);
        
        $purchaseInvoice->header->receive_header_id = $receiveHeaderId;
        $purchaseInvoice->header->supplier_id = $receiveHeader->purchaseHeader->supplier_id;
        $purchaseInvoice->header->admin_id =  Yii::app()->user->id;
        $purchaseInvoice->header->is_tax = $receiveHeader->purchaseHeader->is_tax;
        $purchaseInvoice->header->is_approved = 1;
        $purchaseInvoice->header->admin_id_approval =  Yii::app()->user->id;
//        $purchaseInvoice->header->date_approval = date('Y-m-d');
        
        $purchaseInvoice->addDetails($receiveHeaderId);

        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($purchaseInvoice->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($purchaseInvoice->header->date)));
            
            $purchaseInvoice->header->cn_month = date('n', strtotime($purchaseInvoice->header->date));
            $purchaseInvoice->header->cn_year = date('y', strtotime($purchaseInvoice->header->date));

//            $purchaseInvoice->header->date_created = date('Y-m-d');
            if ($purchaseInvoice->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $purchaseInvoice->header->id));
        }

        $this->render('create', array(
            'purchaseInvoice' => $purchaseInvoice,
        ));
    }

    public function actionUpdate($id) {
        $purchaseInvoice = $this->instantiate($id);
        $purchaseInvoice->header->admin_id = Yii::app()->user->id;

        $details = array();
        foreach ($purchaseInvoice->details as $detail) {
            if ($detail->is_inactive == 0)
                $details[] = $detail;
        }
        $purchaseInvoice->details = $details;

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();
        $productDataProvider->criteria->order = 't.name ASC, t.size ASC';

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseInvoice);
//            $purchaseInvoice->header->cn_year = Yii::app()->dateFormatter->format('yy', strtotime($purchaseInvoice->header->date));
//            $purchaseInvoice->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($purchaseInvoice->header->date));

            if ($purchaseInvoice->save(Yii::app()->db)) 
                $this->redirect(array('view', 'id' => $purchaseInvoice->header->id));
        }

        $this->render('update', array(
            'purchaseInvoice' => $purchaseInvoice,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
        ));
    }

    public function actionView($id) {
        $purchaseInvoice = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_invoice_header_id', $purchaseInvoice->id);
        $criteria->compare('is_inactive', 0);
        $count = count($purchaseInvoice->purchaseInvoiceDetails);
        $detailsDataProvider = new CActiveDataProvider('PurchaseInvoiceDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => $count,
            ),
        ));

//        if (isset($_POST['Submit'])) {
//            $purchaseInvoice->is_approved = 1;
//            $purchaseInvoice->admin_id_approval = Yii::app()->user->id;
//            $purchaseInvoice->date_approval = date('Y-m-d');
//            if ($purchaseInvoice->save(true, array('is_approved', 'admin_id_approval', 'date_approval')))
//                Yii::app()->user->setFlash('confirm', 'Your Invoice has been confirmed!!!');
//            else
//                Yii::app()->user->setFlash('confirm', 'Invoice failed to confirmed!!!');
//
//            $this->refresh();
//        }

        $this->render('view', array(
            'purchaseInvoice' => $purchaseInvoice,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->layout = '//layouts/memo';

        $purchaseInvoice = $this->loadModel($id);

        $this->render('memo', array(
            'purchaseInvoice' => $purchaseInvoice,
        ));
    }

    public function actionMemoDelivery($id) {
        $this->layout = '//layouts/memo';

        $saleInvoice = $this->loadModel($id);

        $saleInvoice->is_delivery_printed = 1;
        $saleInvoice->update(array('is_delivery_printed'));

        $this->render('memoDelivery', array(
            'saleInvoice' => $saleInvoice,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $purchaseInvoice = $this->loadModel($id);

            AccountJournal::model()->deleteAllByAttributes(array(
                'transaction_number' => $purchaseInvoice->header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
                'transaction_type' => AccountingJournalHelper::PURCHASE_INVOICE,
            ));

            if ($purchaseInvoice !== null && $purchaseInvoice->purchasePaymentDetails == null && $purchaseInvoice->purchasePaymentDetails == null) {
                $purchaseInvoice->is_inactive = !$purchaseInvoice->is_inactive;
                $purchaseInvoice->update(array('is_inactive'));

                foreach ($purchaseInvoice->purchaseInvoiceDetails as $purchaseInvoiceDetail) {
                    $purchaseInvoiceDetail->is_inactive = ActiveRecord::INACTIVE;
                    $purchaseInvoiceDetail->update(array('is_inactive'));
                }

                Yii::app()->user->setFlash('message', 'SUCCESS this transaction');
            } else {
                Yii::app()->user->setFlash('message', 'Cannot DELETE this transaction');
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAdmin() {
        $purchaseInvoice = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());
        $supplierCompany = (isset($_GET['SupplierCompany'])) ? $_GET['SupplierCompany'] : '';
        $adminId = (isset($_GET['AdminId'])) ? $_GET['AdminId'] : '';
        $adminIdApproval = (isset($_GET['AdminIdApproval'])) ? $_GET['AdminIdApproval'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        $purchaseCnOrdinal = isset($_GET['PurchaseCnOrdinal']) ? $_GET['PurchaseCnOrdinal'] : '';
        $purchaseCnMonth = isset($_GET['PurchaseCnMonth']) ? $_GET['PurchaseCnMonth'] : '';
        $purchaseCnYear = isset($_GET['PurchaseCnYear']) ? $_GET['PurchaseCnYear'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $purchaseInvoice->resetScope()->searchWithPaging();
        $dataProvider->criteria->with = array(
            'supplier:resetScope',
            'receiveHeader' => array(
                'with' => array(
                    'purchaseHeader'
                ),
            ),
        );

        $dataProvider->criteria->compare('purchaseHeader.cn_ordinal', $purchaseCnOrdinal);
        $dataProvider->criteria->compare('purchaseHeader.cn_month', $purchaseCnMonth);
        $dataProvider->criteria->compare('purchaseHeader.cn_year', $purchaseCnYear);
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.is_approved';

        if (!empty($supplierCompany))
            $dataProvider->criteria->compare('supplier.company', $supplierCompany, TRUE);

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.admin_id', $adminId);
        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'purchaseInvoice' => $purchaseInvoice,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
            'adminId' => $adminId,
            'adminIdApproval' => $adminIdApproval,
            'date' => $date,
            'purchaseCnOrdinal' => $purchaseCnOrdinal,
            'purchaseCnMonth' => $purchaseCnMonth,
            'purchaseCnYear' => $purchaseCnYear,
        ));
    }

    public function actionAdminExcel() {
        $saleInvoice = Search::bind(new SaleInvoiceHeader('search'), isset($_GET['SaleInvoiceHeader']) ? $_GET['SaleInvoiceHeader'] : array());
        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';
        $adminId = (isset($_GET['AdminId'])) ? $_GET['AdminId'] : '';
        $adminIdApproval = (isset($_GET['AdminIdApproval'])) ? $_GET['AdminIdApproval'] : '';
        $date = (isset($_GET['Date'])) ? $_GET['Date'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleInvoice->resetScope()->searchWithPaging();
        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.is_approved';

        if (!empty($customerCompany))
            $dataProvider->criteria->compare('customer.company', $customerCompany, TRUE);

        if (!empty($date))
            $dataProvider->criteria->compare('t.date', $date, TRUE);

        $dataProvider->criteria->compare('t.admin_id', $adminId);
        $dataProvider->criteria->compare('t.is_inactive', 0);
        $dataProvider->criteria->compare('t.is_approved', 1);

        $arr = array();
        if (isset($_GET['SaveExcel'])) {
            if (isset($_GET['selectedIds'])) {
                foreach ($_GET['selectedIds'] as $id) {
                    $saleInvoice = $this->loadModel($id);
                    array_push($arr, $saleInvoice->attributes);
                }
            }
        }

        if ($arr) {
            if (isset($_GET['SaveExcel']))
                $this->saveToExcelAdmin($arr);
        }

        $this->render('adminExcel', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'adminId' => $adminId,
            'adminIdApproval' => $adminIdApproval,
            'date' => $date,
        ));
    }

    public function actionPrintList() {
        $saleInvoice = Search::bind(new SaleInvoiceHeader('search'), isset($_GET['SaleInvoiceHeader']) ? $_GET['SaleInvoiceHeader'] : array());

        $customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';

        $dataProvider = $saleInvoice->search();

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('printList', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerId' => $customerId,
        ));
    }

    public function actionAjaxHtmlAddSale($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            if (isset($_POST['SaleInvoiceHeader']['sale_header_id']))
                $saleInvoice->addSale($_POST['SaleInvoiceHeader']['sale_header_id']);

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            if (isset($_POST['ProductId']))
                $saleInvoice->addDetail($_POST['ProductId']);

            $count = count($saleInvoice->details);

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
            ));
        }
    }

    public function actionAjaxHtmlReturnData($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            if (isset($_POST['SaleInvoiceHeader']['sale_header_id']))
                $saleHeader = SaleHeader::model()->findByPk($_POST['SaleInvoiceHeader']['sale_header_id']);

            $object = array(
                'sale_code_number' => $saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT),
                'customer_company' => $saleHeader->customer->company,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['SaleInvoiceHeader']['customer_id'])) ? $_POST['SaleInvoiceHeader']['customer_id'] : '';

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

    public function actionAjaxJsonTaxTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $taxPercentage = CHtml::encode($purchaseInvoice->getTaxPercentage());
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->getCalculatedTax()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->getGrandTotal()));

            echo CJSON::encode(array(
                
                'taxPercentage' => $taxPercentage,
                'taxValue' => $taxValue,
                'grandTotal' => $grandTotal,
               
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {

            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleInvoice->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->subTotal));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));

            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));


            if ($saleInvoice->header->discount_value > 0)
                $saleInvoice->header->discount_percentage = $saleInvoice->header->discount_value / $saleInvoice->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($saleInvoice->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $saleInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#discountValue").html(data.discountValue);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));

            if ($saleInvoice->header->downpayment_percentage > 0)
                $saleInvoice->header->downpayment_value = $saleInvoice->getGrandTotal() * $saleInvoice->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($saleInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $saleInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#downPaymentPercentage").html(data.downPaymentPercentage);
                    }',
                )),
            ));

            echo CJSON::encode(array(
                'total' => $total,
                'subTotal' => $subTotal,
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountPercentage' => $discountPercentage,
                'downPaymentValue' => $downPaymentValue,
            ));
        }
    }

    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
            ));
        }
    }

    public function actionAjaxJsonDiscountValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->header->discount_value = $saleInvoice->getSubTotal() * $saleInvoice->header->discount_percentage / 100;

            $discountValue = CHtml::activeTextField($saleInvoice->header, "discount_value", array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDiscountPercentage', array('id' => $saleInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#discountPercentage").html(data.discountPercentage);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountValue' => $discountValue,
            ));
        }
    }

    public function actionAjaxJsonDiscountPercentage($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);
            $this->loadState($saleInvoice);

            $saleInvoice->header->discount_percentage = $saleInvoice->header->discount_value / $saleInvoice->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($saleInvoice->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $saleInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#discountValue").html(data.discountValue);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleInvoice->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountPercentage' => $discountPercentage,
            ));
        }
    }

    public function actionAjaxJsonDownPaymentValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->header->downpayment_value = $purchaseInvoice->getGrandTotal() * $purchaseInvoice->header->downpayment_percentage / 100;

            $downPaymentValue = CHtml::activeTextField($purchaseInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $purchaseInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#downPaymentPecentage").html(data.downPaymentPecentage);
                    }',
            )),
                    ));
            echo CJSON::encode(array(
                'downPaymentValue' => $downPaymentValue,
            ));
        }
    }

    public function actionAjaxJsonDownPaymentPercentage($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $purchaseInvoice->header->downpayment_percentage = $purchaseInvoice->header->downpayment_value / $purchaseInvoice->getGrandTotal() * 100;

            $downPaymentPercentage = CHtml::activeTextField($purchaseInvoice->header, "downpayment_percentage", array('size' => 1, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDownPayemtnValue', array('id' => $purchaseInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#downPaymentValue").html(data.downPaymentValue);
                    }',
                )),
            ));

            echo CJSON::encode(array(
                'downPaymentPercentage' => $downPaymentPercentage,
            ));
        }
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->grandTotal;

        return $grandTotal;
    }

    public function instantiate($id) {
        if (empty($id)) {
            $purchaseInvoice = new PurchaseInvoice(new PurchaseInvoiceHeader(), array());
        } else {
            $purchaseInvoiceHeader = $this->loadModel($id);
            $purchaseInvoice = new PurchaseInvoice($purchaseInvoiceHeader, $purchaseInvoiceHeader->purchaseInvoiceDetails);
        }

        return $purchaseInvoice;
    }

    public function loadModel($id) {
        $model = PurchaseInvoiceHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    public function loadState($purchaseInvoice) {
        if (isset($_POST['PurchaseInvoiceHeader'])) {
            $purchaseInvoice->header->attributes = $_POST['PurchaseInvoiceHeader'];
        }
        if (isset($_POST['PurchaseInvoiceDetail'])) {
            foreach ($_POST['PurchaseInvoiceDetail'] as $i => $item) {
                if (isset($purchaseInvoice->details[$i]))
                    $purchaseInvoice->details[$i]->attributes = $item;
                else {
                    $detail = new PurchaseInvoiceDetail();
                    $detail->attributes = $item;
                    $purchaseInvoice->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseInvoiceDetail']) < count($purchaseInvoice->details))
                array_splice($purchaseInvoice->details, $i + 1);
        }
        else
            $purchaseInvoice->details = array();
    }

    protected function saveToExcelAdmin($arr_category) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT. Fivalco Indonesia');
        $documentProperties->setTitle('Faktur Penjualan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Faktur Pajak');

        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);
        $worksheet->getColumnDimension('F')->setAutoSize(true);
        $worksheet->getColumnDimension('G')->setAutoSize(true);
        $worksheet->getColumnDimension('H')->setAutoSize(true);
        $worksheet->getColumnDimension('I')->setAutoSize(true);
        $worksheet->getColumnDimension('J')->setAutoSize(true);
        $worksheet->getColumnDimension('K')->setAutoSize(true);
        $worksheet->getColumnDimension('L')->setAutoSize(true);
        $worksheet->getColumnDimension('M')->setAutoSize(true);
        $worksheet->getColumnDimension('N')->setAutoSize(true);
        $worksheet->getColumnDimension('P')->setAutoSize(true);
        $worksheet->getColumnDimension('Q')->setAutoSize(true);
        $worksheet->getColumnDimension('R')->setAutoSize(true);
        $worksheet->getColumnDimension('S')->setAutoSize(true);

        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:S3')->getFont()->setBold(true);

        $worksheet->setCellValue('A1', 'FK');
        $worksheet->setCellValue('B1', 'KD_JENIS_TRANSAKSI');
        $worksheet->setCellValue('C1', 'FG_PENGGANTI');
        $worksheet->setCellValue('D1', 'NOMOR_FAKTUR');
        $worksheet->setCellValue('E1', 'MASA_PAJAK');
        $worksheet->setCellValue('F1', 'TAHUN PAJAK');
        $worksheet->setCellValue('G1', 'TANGGAL_FAKTUR');
        $worksheet->setCellValue('H1', 'NPWP');
        $worksheet->setCellValue('I1', 'NAMA');
        $worksheet->setCellValue('J1', 'ALAMAT_LENGKAP');
        $worksheet->setCellValue('K1', 'JUMLAH_DPP');
        $worksheet->setCellValue('L1', 'JUMLAH_PPN');
        $worksheet->setCellValue('M1', 'JUMLAH PPNBM');
        $worksheet->setCellValue('N1', 'ID_KETERANGAN_TAMBAHAN');
        $worksheet->setCellValue('O1', 'FG_UANG_MUKA');
        $worksheet->setCellValue('P1', 'UANG_MUKA_DPP');
        $worksheet->setCellValue('Q1', 'UANG_MUKA_PPN');
        $worksheet->setCellValue('R1', 'UANG_MUKA_PPNBM');
        $worksheet->setCellValue('S1', 'REFERENSI');

        $worksheet->setCellValue('A2', 'LT');
        $worksheet->setCellValue('B2', 'NPWP');
        $worksheet->setCellValue('C2', 'NAMA');
        $worksheet->setCellValue('D2', 'JALAN');
        $worksheet->setCellValue('E2', 'BLOK');
        $worksheet->setCellValue('F2', 'NOMOR');
        $worksheet->setCellValue('G2', 'RT');
        $worksheet->setCellValue('H2', 'RW');
        $worksheet->setCellValue('I2', 'KECAMATAN');
        $worksheet->setCellValue('J2', 'KELURAHAN');
        $worksheet->setCellValue('K2', 'KABUPATEN');
        $worksheet->setCellValue('L2', 'PROPINSI');
        $worksheet->setCellValue('M2', 'KODE_POS');
        $worksheet->setCellValue('N2', 'NOMOR_TELEPON');

        $worksheet->setCellValue('A3', 'OF');
        $worksheet->setCellValue('B3', 'KODE_OBJEK');
        $worksheet->setCellValue('C3', 'NAMA');
        $worksheet->setCellValue('D3', 'HARGA_SATUAN');
        $worksheet->setCellValue('E3', 'JUMLAH_BARANG');
        $worksheet->setCellValue('F3', 'HARGA_TOTAL');
        $worksheet->setCellValue('G3', 'DISKON');
        $worksheet->setCellValue('H3', 'DPP');
        $worksheet->setCellValue('I3', 'PPN');
        $worksheet->setCellValue('J3', 'TARIF_PPNBM');
        $worksheet->setCellValue('K3', 'PPNBM');

        $counter = 4;
        foreach ($arr_category as $i => $header) {
            $saleInvoice = SaleInvoiceHeader::model()->findByPk($header['id']);

            $worksheet->setCellValue("A{$counter}", 'FK');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("B{$counter}", '01', PHPExcel_Cell_DataType::TYPE_STRING);
            //$worksheet->setCellValue("B{$counter}", '01');
            $worksheet->setCellValue("C{$counter}", '0');

            $invoiceNumber = str_replace('.', '', $saleInvoice->tax_invoice_constant . $saleInvoice->cn_ordinal);
            $invoiceNumber = str_replace('-', '', $invoiceNumber);
            $invoiceNumber = substr($invoiceNumber, 3);

            $worksheet->setCellValueExplicit("D{$counter}", $invoiceNumber, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("E{$counter}", Yii::app()->dateFormatter->format("MM", strtotime($saleInvoice['date'])));
            $worksheet->setCellValue("F{$counter}", Yii::app()->dateFormatter->format("yyyy", strtotime($saleInvoice['date'])));
            $worksheet->setCellValue("G{$counter}", Yii::app()->dateFormatter->format("dd/MM/yyyy", strtotime($saleInvoice['date'])));

            $worksheet->getStyle("H{$counter}")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

            $npwp = str_replace('.', '', CHtml::value($saleInvoice, 'customer.tax_number'));
            $npwp = str_replace('-', '', $npwp);

            $worksheet->setCellValueExplicit("H{$counter}", $npwp, PHPExcel_Cell_DataType::TYPE_STRING);
            // $worksheet->setCellValue("H{$counter}", CHtml::value($saleInvoice, 'deliveryHeader.customer.npwpText'));
            $worksheet->setCellValue("I{$counter}", strtoupper(CHtml::value($saleInvoice, 'customer.company')));
            $worksheet->setCellValue("J{$counter}", strtoupper(CHtml::value($saleInvoice, 'customer.address')));
//            $objPHPExcel->getActiveSheet()->getStyle("K{$counter}")->getNumberFormat()->setFormatCode('#,##0');
            $worksheet->setCellValue("K{$counter}", floor(CHtml::encode(CHtml::value($saleInvoice, 'subTotal'))));
//            $objPHPExcel->getActiveSheet()->getStyle("L{$counter}")->getNumberFormat()->setFormatCode('#,##0');
            $worksheet->setCellValue("L{$counter}", floor(CHtml::encode(CHtml::value($saleInvoice, 'calculatedTax'))));
            $worksheet->setCellValue("M{$counter}", '0');
            $worksheet->setCellValue("N{$counter}", '0');
            $worksheet->setCellValue("O{$counter}", '0');
            $worksheet->setCellValue("P{$counter}", '0');
            $worksheet->setCellValue("Q{$counter}", '0');
            $worksheet->setCellValue("R{$counter}", '0');
            $worksheet->setCellValue("S{$counter}", '0');

            $counter++;

            $nomor = 1;
            foreach ($saleInvoice->saleInvoiceDetails as $i => $detail) {
                $worksheet->setCellValue("A{$counter}", 'OF');
                $worksheet->setCellValue("B{$counter}", CHtml::value($detail, 'product.code'));

                $worksheet->getStyle("C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                $worksheet->setCellValue("C{$counter}", CHtml::value($detail, 'product_name') . " - " . CHtml::value($detail, 'product.size'));

//                $objPHPExcel->getActiveSheet()->getStyle("D{$counter}")->getNumberFormat()->setFormatCode('#,##0');
                $worksheet->setCellValue("D{$counter}", floor(CHtml::encode(CHtml::value($detail, 'unit_price'))));
//                $objPHPExcel->getActiveSheet()->getStyle("E{$counter}")->getNumberFormat()->setFormatCode('#,##0');
                $worksheet->setCellValue("E{$counter}", floor(CHtml::encode(CHtml::value($detail, 'quantity'))));
//                $objPHPExcel->getActiveSheet()->getStyle("F{$counter}")->getNumberFormat()->setFormatCode('#,##0');
                $worksheet->setCellValue("F{$counter}", floor(CHtml::encode(CHtml::value($detail, 'totalBeforeDiscount'))));
//                $objPHPExcel->getActiveSheet()->getStyle("G{$counter}")->getNumberFormat()->setFormatCode('#,##0');
                $worksheet->getStyle("G{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                $worksheet->setCellValue("G{$counter}", floor(CHtml::encode(CHtml::value($detail, 'discount'))));
//                $objPHPExcel->getActiveSheet()->getStyle("H{$counter}")->getNumberFormat()->setFormatCode('#,##0');
                $worksheet->setCellValue("H{$counter}", floor(CHtml::encode(CHtml::value($detail, 'total'))));
//                $objPHPExcel->getActiveSheet()->getStyle("I{$counter}")->getNumberFormat()->setFormatCode('#,##0');
                $worksheet->setCellValue("I{$counter}", floor(CHtml::encode(CHtml::value($detail, 'ppn'))));
                $worksheet->setCellValue("J{$counter}", CHtml::encode(0));
                $worksheet->setCellValue("K{$counter}", CHtml::encode(0));

                $counter++;
            }

//			$counter++;
        }

//		header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Faktur Pajak.csv"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}
