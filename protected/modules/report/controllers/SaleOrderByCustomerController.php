<?php

class SaleOrderByCustomerController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('saleInvoiceReport')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
		ini_set('memory_limit', '1024M');
        
        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $customerIds = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : array();

        $saleOrderByCustomerSummary = new SaleOrderByCustomerSummary($customer->search());
        $saleOrderByCustomerSummary->setupLoading();
        $saleOrderByCustomerSummary->setupPaging($pageSize, $currentPage);
        $saleOrderByCustomerSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerIds' => array_keys($customerIds),
        );
        $saleOrderByCustomerSummary->setupFilter($filters);

        if (isset($_GET['SaveExcel']))
            $this->saveToExcel($saleOrderByCustomerSummary, $saleOrderByCustomerSummary->dataProvider, array('startDate' => $startDate, 'endDate' => $endDate));

        $this->render('summary', array(
            'customer' => $customer,
            'saleOrderByCustomerSummary' => $saleOrderByCustomerSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerIds' => $customerIds,
        ));
    }
    
    protected function saveToExcel($saleOrderByItemSummary, $dataProvider, array $options = array()) {
        $startDate = (empty($options['startDate'])) ? date('Y-m-d') : $options['startDate'];
        $endDate = (empty($options['endDate'])) ? date('Y-m-d') : $options['endDate'];
        
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('PT. Karya Tirta Perkasa');
        $documentProperties->setTitle('Laporan Penjualan Barang Berdasarkan Customer');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Penjualan Berdasarkan Customer');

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

        $worksheet->mergeCells('A1:L1');
        $worksheet->mergeCells('A2:L2');
        $worksheet->mergeCells('A3:L3');

        $worksheet->getStyle('A1:L6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:L6')->getFont()->setBold(true);


        $worksheet->setCellValue('A1', '');
        $worksheet->setCellValue('A2', 'Laporan Penjualan Barang Berdasarkan Customer');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

        $worksheet->getStyle('A5:L5')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Pelanggan');
        $worksheet->setCellValue('B5', 'Nama Barang');
        $worksheet->setCellValue('C5', 'Ukuran');
        $worksheet->setCellValue('D5', 'Brand');
        $worksheet->setCellValue('E5', 'Kategori');
        $worksheet->setCellValue('F5', 'Faktur #');
        $worksheet->setCellValue('G5', 'Tanggal');
        $worksheet->setCellValue('H5', 'Quantity');
        $worksheet->setCellValue('I5', 'Harga');
        $worksheet->setCellValue('J5', 'Disc (%)');
        $worksheet->setCellValue('K5', 'PPn');
        $worksheet->setCellValue('L5', 'Total');

        $worksheet->getStyle('A6:L6')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 7;
        $totalQuantitySummary = 0.00;
        $totalSalesSummary = 0.00;
        foreach ($dataProvider->data as $header) {
            $worksheet->getStyle("A{$counter}:L{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

            $totalQuantitySales = 0;
            $grandTotalSales = 0.00;
            foreach ($header->saleOrderHeaders as $saleOrder) {
                foreach ($saleOrder->saleOrderDetails as $detail) {

                    $quantity = CHtml::value($detail, 'quantity');
                    $totalSales = CHtml::value($detail, 'reportTotalAfterTax');
                    
                    $worksheet->setCellValue("A{$counter}", CHtml::encode(CHtml::value($header, 'company')));
                    $worksheet->setCellValue("B{$counter}", CHtml::value($detail, 'product.name'));
                    $worksheet->setCellValue("C{$counter}", CHtml::value($detail, 'product.size'));
                    $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($detail, 'product.brand.name')));
                    $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($detail, 'product.productCategory.name')));
                    $worksheet->setCellValue("F{$counter}", ($saleOrder != NULL) ? CHtml::encode($saleOrder->getCodeNumber(SaleOrderHeader::CN_CONSTANT)) : 'N/A');
                    $worksheet->setCellValue("G{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleOrder, 'date')))));
                    $worksheet->getStyle("G{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                    $worksheet->setCellValue("H{$counter}", CHtml::encode($quantity));
                    $worksheet->setCellValue("I{$counter}", CHtml::encode(CHtml::value($detail, 'unit_price')));
                    $worksheet->setCellValue("J{$counter}", CHtml::encode(CHtml::value($detail, 'discount')));
                    $worksheet->setCellValue("K{$counter}", CHtml::encode(CHtml::value($detail, 'ppn')));
                    $worksheet->setCellValue("L{$counter}", CHtml::encode($totalSales));

                    $totalQuantitySales += $quantity;
                    $grandTotalSales += $totalSales;

                    $counter++;
                }
            }

            $totalQuantitySummary += $totalQuantitySales;
            $totalSalesSummary +=$grandTotalSales;
        }
        
        $worksheet->getStyle("G{$counter}:K{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $worksheet->getStyle("A{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->getStyle("A{$counter}:K{$counter}")->getFont()->setBold(true);
        $worksheet->mergeCells("A{$counter}:F{$counter}");
        $worksheet->setCellValue("A{$counter}", 'Total Summary');
        $worksheet->setCellValue("H{$counter}", CHtml::encode($totalQuantitySummary));
        $worksheet->setCellValue("L{$counter}", CHtml::encode($totalSalesSummary));
        
        header('Content-Type: application/xlsx');
        header('Content-Disposition: attachment;filename="Laporan Penjualan Per Customer.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}

