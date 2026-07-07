<?php

class SaleOrderController extends Controller {

    public function filters() {
        return array(
//            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('saleOrderCreate') || Yii::app()->user->checkAccess('saleOrderEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'create') {
            if (!(Yii::app()->user->checkAccess('saleOrderCreate')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'update' || $filterChain->action->id === 'admin') {
            if (!Yii::app()->user->checkAccess('saleOrderEdit'))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete') {
            if (!(Yii::app()->user->checkAccess('deleteTransaction')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $saleOrder = $this->instantiate(null);
        $saleOrder->header->admin_id = Yii::app()->user->id;

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();

        if (isset($_POST['Submit'])) {
            $this->loadState($saleOrder);

//			$saleOrder->generateCodeNumber(Yii::app()->dateFormatter->format('M', strtotime($saleOrder->header->date)), Yii::app()->dateFormatter->format('yy', strtotime($saleOrder->header->date)));
            $saleOrder->header->cn_month = date('n', strtotime($saleOrder->header->date));
            $saleOrder->header->cn_year = date('y', strtotime($saleOrder->header->date));
            $customer = Customer::model()->findByPk($saleOrder->header->customer_id);
            $saleOrder->header->employee_id_salesman = $customer->employee_id;

            if ($saleOrder->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleOrder->header->id));
        }

        $this->render('create', array(
            'saleOrder' => $saleOrder,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $saleOrder = $this->instantiate($id);
        $saleOrder->header->admin_id = Yii::app()->user->id;

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();

        if (isset($_POST['Submit'])) {
            $this->loadState($saleOrder);

            $saleOrder->header->employee_id_salesman = $saleOrder->header->customer->employee_id;
//            $saleOrder->header->cn_month = Yii::app()->dateFormatter->format('M', strtotime($saleOrder->header->date));

            if ($saleOrder->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleOrder->header->id));
        }

        $this->render('update', array(
            'saleOrder' => $saleOrder,
            'product' => $product,
            'productDataProvider' => $productDataProvider,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionView($id) {
        $saleOrder = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('sale_order_header_id', $saleOrder->id);
        $criteria->compare('is_inactive', 0);

        $count = count($saleOrder->saleOrderDetails);
        $detailsDataProvider = new CActiveDataProvider('SaleOrderDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => $count,
            ),
        ));

        $count = count($saleOrder->salePaymentDetails);
        $paymentDetailsDataProvider = new CActiveDataProvider('SalePaymentDetail', array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => $count,
            ),
        ));

        $this->render('view', array(
            'saleOrder' => $saleOrder,
            'detailsDataProvider' => $detailsDataProvider,
            'paymentDetailsDataProvider' => $paymentDetailsDataProvider,
        ));
    }

    public function actionMemoDelivery($id) {
        $this->layout = '//layouts/memo';
        $saleOrder = $this->loadModel($id);
        
        $saleOrderDetails = SaleOrderDetail::model()->findAllByAttributes(array(
            'sale_order_header_id' => $id
        ), array(
                'condition' => 'is_inactive = 0'
        ));

        $this->render('memoDelivery', array(
            'saleOrder' => $saleOrder,
            'saleOrderDetails' => $saleOrderDetails,
        ));
    }

    public function actionMemoInvoice($id) {
        $this->layout = '//layouts/memo';
        $saleOrder = $this->loadModel($id);

        $saleOrderDetails = SaleOrderDetail::model()->findAllByAttributes(array(
            'sale_order_header_id' => $id
        ), array(
            'condition' => 'is_inactive = 0'
        ));

        $this->render('memoInvoice', array(
            'saleOrder' => $saleOrder,
            'saleOrderDetails' => $saleOrderDetails,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {

            $saleOrder = $this->loadModel($id);
            if ($saleOrder !== null) {
                Inventory::model()->deleteAllByAttributes(array(
                    'transaction_ordinal' => $saleOrder->cn_ordinal,
                    'transaction_month' => $saleOrder->cn_month,
                    'transaction_year' => $saleOrder->cn_year,
                    'transaction_type' => 1,
                ));

                AccountJournal::model()->deleteAllByAttributes(array(
                    'transaction_number' => $saleOrder->getCodeNumber(SaleOrderHeader::CN_CONSTANT),
                    'transaction_type' => AccountingJournalHelper::SALE_ORDER,
                ));
                
                $saleOrder->is_inactive = !$saleOrder->is_inactive;
                $saleOrder->update(array('is_inactive'));

                foreach ($saleOrder->saleOrderDetails as $saleOrderDetail) {
                    $saleOrderDetail->is_inactive = ActiveRecord::INACTIVE;
                    $saleOrderDetail->update(array('is_inactive'));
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
        $saleOrder = Search::bind(new SaleOrderHeader('search'), isset($_GET['SaleOrderHeader']) ? $_GET['SaleOrderHeader'] : array());
        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleOrder->resetScope()->searchWithPaging();
        $dataProvider->criteria->with = array(
            'customer:resetScope');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        if (!empty($customerCompany))
            $dataProvider->criteria->compare('customer.company', $customerCompany, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $this->render('admin', array(
            'saleOrder' => $saleOrder,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionAdminExcel() {
        $saleOrder = Search::bind(new SaleOrderHeader('search'), isset($_GET['SaleOrderHeader']) ? $_GET['SaleOrderHeader'] : array());
        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';

        if (isset($_GET['pageSize'])) {
            Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
            unset($_GET['pageSize']);
        }

        $dataProvider = $saleOrder->resetScope()->searchWithPaging();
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

        if (!empty($customerCompany))
            $dataProvider->criteria->compare('customer.company', $customerCompany, TRUE);

        $dataProvider->criteria->compare('t.is_inactive', 0);

        $arr = array();
        if (isset($_GET['SaveExcel'])) {
            if (isset($_GET['selectedIds'])) {
                foreach ($_GET['selectedIds'] as $id) {
                    $saleOrder = $this->loadModel($id);
                    array_push($arr, $saleOrder->attributes);
                }
            }
        }

        if ($arr) {
            if (isset($_GET['SaveExcel']))
                $this->saveToExcelAdmin($arr);
        }

        $this->render('adminExcel', array(
            'saleOrder' => $saleOrder,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);
            $this->loadState($saleOrder);

            if (isset($_POST['selectedIds'])) {
                $ids = array();
                $ids = $_POST['selectedIds'];

                foreach ($ids as $id) {
                    $saleOrder->addDetail($id);
                }
            }
            else if (isset($_POST['ProductId']))
                $saleOrder->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'saleOrder' => $saleOrder,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);
            $this->loadState($saleOrder);

            $saleOrder->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleOrder' => $saleOrder,
            ));
        }
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['saleOrderHeader']['customer_id'])) ? $_POST['saleOrderHeader']['customer_id'] : '';
            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_salesman' => CHtml::value($customer, 'employee.name'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTaxTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);
            $this->loadState($saleOrder);

            $taxPercentage = CHtml::encode($saleOrder->getTaxPercentage());
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getCalculatedTax()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getGrandTotal()));

            echo CJSON::encode(array(
                'taxPercentage' => $taxPercentage,
                'taxValue' => $taxValue,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {

            $saleOrder = $this->instantiate($id);
            $this->loadState($saleOrder);

            $saleOrder->header->grand_total = $saleOrder->getGrandTotal();

            $amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleOrder->details[$index], 'unit_price')));
            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleOrder->details[$index], 'total')));
            $subTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->subTotal));
            $quantityTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleOrder->quantityTotal));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getCalculatedTax()));

            if ($saleOrder->header->discount_value > 0)
                $saleOrder->header->discount_percentage = $saleOrder->header->discount_value / $saleOrder->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($saleOrder->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $saleOrder->header->id)),
                    'success' => 'function(data) {
                        $("#discountValue").html(data.discountValue);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));

            echo CJSON::encode(array(
                'total' => $total,
                'subTotal' => $subTotal,
                'quantityTotal' => $quantityTotal,
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountPercentage' => $discountPercentage,
                'amount' => $amount,
            ));
        }
    }

    public function actionAjaxJsonGrandTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);
            $this->loadState($saleOrder);

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
            ));
        }
    }

    public function actionAjaxJsonDiscountValue($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);
            $this->loadState($saleOrder);

            $saleOrder->header->discount_value = $saleOrder->getSubTotal() * $saleOrder->header->discount_percentage / 100;

            $discountValue = CHtml::activeTextField($saleOrder->header, "discount_value", array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDiscountPercentage', array('id' => $saleOrder->header->id)),
                    'success' => 'function(data) {
                        $("#discountPercentage").html(data.discountPercentage);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));

            $saleOrder->header->grand_total = $saleOrder->getGrandTotal();

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountValue' => $discountValue,
            ));
        }
    }

    public function actionAjaxJsonDiscountPercentage($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleOrder = $this->instantiate($id);
            $this->loadState($saleOrder);

            $saleOrder->header->discount_percentage = $saleOrder->header->discount_value / $saleOrder->getSubTotal() * 100;

            $discountPercentage = CHtml::activeTextField($saleOrder->header, "discount_percentage", array('size' => 1, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonDiscountValue', array('id' => $saleOrder->header->id)),
                    'success' => 'function(data) {
                        $("#discountValue").html(data.discountValue);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                    }',
                )),
            ));

            $saleOrder->header->grand_total = $saleOrder->getGrandTotal();

            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getGrandTotal()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->getCalculatedTax()));

            echo CJSON::encode(array(
                'grandTotal' => $grandTotal,
                'taxValue' => $taxValue,
                'discountPercentage' => $discountPercentage,
            ));
        }
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->grandTotal;

        return $grandTotal;
    }

    protected function saveToExcelAdmin($arr_category) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT. Karya Tirta Prima');
        $documentProperties->setTitle('Faktur Pajak Penjualan');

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
            $saleOrder = SaleOrderHeader::model()->findByPk($header['id']);

            $worksheet->setCellValue("A{$counter}", 'FK');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("B{$counter}", '01', PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("C{$counter}", '0');

            $invoiceOrdinal = sprintf('%05d', $saleOrder->cn_ordinal);
            $invoiceNumber = str_replace('.', '', $saleOrder->tax_invoice_constant . $invoiceOrdinal);
            $invoiceNumber = str_replace('-', '', $invoiceNumber);
            $invoiceNumber = substr($invoiceNumber, 3);

            $worksheet->setCellValueExplicit("D{$counter}", $invoiceNumber, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("E{$counter}", Yii::app()->dateFormatter->format("MM", strtotime($saleOrder['date'])));
            $worksheet->setCellValue("F{$counter}", Yii::app()->dateFormatter->format("yyyy", strtotime($saleOrder['date'])));
            $worksheet->setCellValue("G{$counter}", Yii::app()->dateFormatter->format("dd/MM/yyyy", strtotime($saleOrder['date'])));

            $worksheet->getStyle("H{$counter}")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

            $npwp = str_replace('.', '', CHtml::value($saleOrder, 'customer.tax_number'));
            $npwp = str_replace('-', '', $npwp);

            $worksheet->setCellValueExplicit("H{$counter}", $npwp, PHPExcel_Cell_DataType::TYPE_STRING);
            $worksheet->setCellValue("I{$counter}", strtoupper(CHtml::value($saleOrder, 'customer.company')));
            $worksheet->setCellValue("J{$counter}", strtoupper(CHtml::value($saleOrder, 'customer.address')));
            $worksheet->setCellValue("K{$counter}", floor(CHtml::encode(CHtml::value($saleOrder, 'memoSubTotal'))));
            $worksheet->setCellValue("L{$counter}", round(CHtml::encode(CHtml::value($saleOrder, 'memoCalculatedTax'))));
            $worksheet->setCellValue("M{$counter}", '0');
            $worksheet->setCellValue("N{$counter}", '0');
            $worksheet->setCellValue("O{$counter}", '0');
            $worksheet->setCellValue("P{$counter}", '0');
            $worksheet->setCellValue("Q{$counter}", '0');
            $worksheet->setCellValue("R{$counter}", '0');
            $worksheet->setCellValue("S{$counter}", '0');

            $counter++;

            $nomor = 1;
            foreach ($saleOrder->saleOrderDetails as $i => $detail) {
                if ($detail->is_inactive == 0) {
                    $worksheet->setCellValue("A{$counter}", 'OF');
                    $worksheet->setCellValue("B{$counter}", CHtml::value($detail, 'product.code'));

                    $worksheet->getStyle("C{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                    $worksheet->setCellValue("C{$counter}", CHtml::value($detail, 'product_name') . " - " . CHtml::value($detail, 'product.size'));

                    $worksheet->setCellValue("D{$counter}", floor(CHtml::encode(CHtml::value($detail, 'memoUnitPrice'))));
                    $worksheet->setCellValue("E{$counter}", floor(CHtml::encode(CHtml::value($detail, 'quantity'))));
                    $worksheet->setCellValue("F{$counter}", floor(CHtml::encode(CHtml::value($detail, 'memoTotal'))));
                    $worksheet->getStyle("G{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                    $worksheet->setCellValue("G{$counter}", '0');
                    $worksheet->setCellValue("H{$counter}", floor(CHtml::encode(CHtml::value($detail, 'memoTotal'))));
                    $worksheet->setCellValue("I{$counter}", round(CHtml::encode(CHtml::value($detail, 'memoPpn'))));
                    $worksheet->setCellValue("J{$counter}", CHtml::encode(0));
                    $worksheet->setCellValue("K{$counter}", CHtml::encode(0));

                    $counter++;
                }
            }
        }

        header('Content-Disposition: attachment;filename="Faktur Pajak.csv"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

    public function instantiate($id) {
        if (empty($id)) {
            $saleOrder = new SaleOrder(new SaleOrderHeader(), array());
        } else {
            $saleOrderHeader = $this->loadModel($id);
            $saleOrder = new SaleOrder($saleOrderHeader, $saleOrderHeader->saleOrderDetails);
        }

        return $saleOrder;
    }

    public function loadModel($id) {
        $model = SaleOrderHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    public function loadState($saleOrder) {
        if (isset($_POST['SaleOrderHeader'])) {
            $saleOrder->header->attributes = $_POST['SaleOrderHeader'];
        }
        if (isset($_POST['SaleOrderDetail'])) {
            foreach ($_POST['SaleOrderDetail'] as $i => $item) {
                if (isset($saleOrder->details[$i]))
                    $saleOrder->details[$i]->attributes = $item;
                else {
                    $detail = new SaleOrderDetail();
                    $detail->attributes = $item;
                    $saleOrder->details[] = $detail;
                }
            }
            if (count($_POST['SaleOrderDetail']) < count($saleOrder->details))
                array_splice($saleOrder->details, $i + 1);
        }
        else
            $saleOrder->details = array();
    }

}
