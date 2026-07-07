<?php

class SaleOrderSummaryController extends Controller {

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
        $saleOrder = Search::bind(new SaleOrderHeader('search'), isset($_GET['SaleOrderHeader']) ? $_GET['SaleOrderHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $customerName = (isset($_GET['CustomerName'])) ? $_GET['CustomerName'] : '';
        $employeeName = (isset($_GET['EmployeeName'])) ? $_GET['EmployeeName'] : '';
        $customerId = (isset($_POST['CustomerId'])) ? $_POST['CustomerId'] : '';

        $saleOrderSummary = new SaleOrderSummary($saleOrder->search());
        $saleOrderSummary->setupLoading();
        $saleOrderSummary->setupPaging($pageSize, $currentPage);
        $saleOrderSummary->setupSorting();
        $filters = array(
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerName' => $customerName,
            'employeeName' => $employeeName,
        );
        $saleOrderSummary->setupFilter($filters);
        
        count($saleOrderSummary->dataProvider->data);

        if (isset($_GET['SaveExcel']))
            $this->saveToExcel($saleOrderSummary, $saleOrderSummary->dataProvider, array('startDate' => $startDate, 'endDate' => $endDate));

        $this->render('summary', array(
            'saleOrder' => $saleOrder,
            'saleOrderSummary' => $saleOrderSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerName' => $customerName,
            'employeeName' => $employeeName,
			'customerId' => $customerId
		));
    }
    
    protected function saveToExcel($saleOrderSummary, $dataProvider, array $options = array()) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Karya Tirta Perkasa');
        $documentProperties->setTitle('Laporan Penjualan (Summary)');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Penjualan (Summary)');

        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);
        $worksheet->getColumnDimension('F')->setAutoSize(true);
        $worksheet->getColumnDimension('G')->setAutoSize(true);
        $worksheet->getColumnDimension('H')->setAutoSize(true);
        $worksheet->getColumnDimension('I')->setAutoSize(true);

        $worksheet->mergeCells('A1:I1');
        $worksheet->mergeCells('A2:I2');
        $worksheet->mergeCells('A3:I3');

        $worksheet->getStyle('A1:I5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:I5')->getFont()->setBold(true);


        $worksheet->setCellValue('A1', 'Laporan Penjualan (Summary)');
        $worksheet->setCellValue('A2', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

        $worksheet->getStyle('A5:I5')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Penjualan #');
        $worksheet->setCellValue('B5', 'Tanggal');
        $worksheet->setCellValue('C5', 'Customer');
        $worksheet->setCellValue('D5', 'PO Customer');
        $worksheet->setCellValue('E5', 'Grand Total');
        $worksheet->setCellValue('F5', 'HPP');
        $worksheet->setCellValue('G5', 'Laba/Rugi');
        $worksheet->setCellValue('H5', 'DP');
        $worksheet->setCellValue('I5', 'P/L');

        $worksheet->getStyle('A5:I5')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 6;

        $grandTotal = 0; 
        $totalAveragePrice = 0; 
        $totalProfitLoss = 0;
        $totalDownpayment = 0;
        $totalProfitLossNoDownpayment = 0;

        foreach ($dataProvider->data as $header) {
            $totalSales = CHtml::value($header, 'grand_total');
            $averagePrice = CHtml::value($header, 'totalAveragePurchasePrice'); 
            $profitLoss = CHtml::value($header, 'profitLoss'); 
            $downpayment = CHtml::value($header, 'downpayment_value');
            $profitLossNoDownpayment = CHtml::value($header, 'profitLossNoDownpayment'); 
            
            $worksheet->getStyle("A{$counter}:D{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle("E{$counter}:I{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

            $worksheet->setCellValue("A{$counter}", CHtml::encode($header->getCodeNumber(SaleOrderHeader::CN_CONSTANT)));
            $worksheet->setCellValue("B{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
            $worksheet->setCellValue("C{$counter}", CHtml::encode(CHtml::value($header, 'customer.company')));
            $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'reference')));
            $worksheet->setCellValue("E{$counter}", CHtml::encode($totalSales));
            $worksheet->setCellValue("F{$counter}", CHtml::encode($averagePrice));
            $worksheet->setCellValue("G{$counter}", CHtml::encode($profitLoss));
            $worksheet->setCellValue("H{$counter}", CHtml::encode($downpayment));
            $worksheet->setCellValue("I{$counter}", CHtml::encode($profitLossNoDownpayment));

            $grandTotal += $totalSales; 
            $totalAveragePrice += $averagePrice;
            $totalProfitLoss += $profitLoss;
            $totalDownpayment += $downpayment;
            $totalProfitLossNoDownpayment += $profitLossNoDownpayment;  

            $counter++;
        }

        $worksheet->getStyle("E{$counter}:I{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $worksheet->getStyle("E{$counter}:I{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->getStyle("E{$counter}:I{$counter}")->getFont()->setBold(true);
        $worksheet->setCellValue("D{$counter}", 'Total');
        $worksheet->setCellValue("E{$counter}", $grandTotal);
        $worksheet->setCellValue("F{$counter}", $totalAveragePrice);
        $worksheet->setCellValue("G{$counter}", $totalProfitLoss);
        $worksheet->setCellValue("H{$counter}", $totalDownpayment);
        $worksheet->setCellValue("I{$counter}", $totalProfitLossNoDownpayment);
        $counter++;

        header('Content-Type: application/xlsx');
        header('Content-Disposition: attachment;filename="Laporan Penjualan (Summary).xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}

