<?php

class CreditSaleController extends Controller {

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

    public function actionSummary() {
        set_time_limit(0);
		ini_set('memory_limit', '1024M');
        
        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

//        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $customerName = (isset($_GET['CustomerName'])) ? $_GET['CustomerName'] : '';

        $creditSaleSummary = new CreditSaleSummary($customer->searchForCreditSale());
        $creditSaleSummary->setupLoading();
        $creditSaleSummary->setupPaging($pageSize, $currentPage);
        $creditSaleSummary->setupSorting();
        $filters = array(
//            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerName' => $customerName,
        );
        $creditSaleSummary->setupFilter($filters);

        if (isset($_GET['SaveExcel']))
            $this->saveToExcel($creditSaleSummary, $creditSaleSummary->dataProvider, array('endDate' => $endDate));

        $this->render('summary', array(
            'customer' => $customer,
            'creditSaleSummary' => $creditSaleSummary,
//            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'customerName' => $customerName,
        ));
    }

    protected function saveToExcel($saleOrderSummary, $dataProvider, array $options = array()) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Karya Tirta Perkasa');
        $documentProperties->setTitle('Laporan Piutang Penjualan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Piutang Penjualan');

        $worksheet->getColumnDimension('A')->setAutoSize(true);
        $worksheet->getColumnDimension('B')->setAutoSize(true);
        $worksheet->getColumnDimension('C')->setAutoSize(true);
        $worksheet->getColumnDimension('D')->setAutoSize(true);
        $worksheet->getColumnDimension('E')->setAutoSize(true);
        $worksheet->getColumnDimension('F')->setAutoSize(true);
        $worksheet->getColumnDimension('G')->setAutoSize(true);
        $worksheet->getColumnDimension('H')->setAutoSize(true);

        $worksheet->mergeCells('A1:H1');
        $worksheet->mergeCells('A2:H2');
        $worksheet->mergeCells('A3:H3');

        $worksheet->getStyle('A1:H5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:H5')->getFont()->setBold(true);


        $worksheet->setCellValue('A1', 'Laporan Piutang Penjualan');
        $worksheet->setCellValue('A2', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

        $worksheet->getStyle('A5:H5')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Customer');
        $worksheet->setCellValue('B5', 'Tanggal');
        $worksheet->setCellValue('C5', 'Jatuh Tempo');
        $worksheet->setCellValue('D5', 'Faktur #');
        $worksheet->setCellValue('E5', 'Jumlah');
        $worksheet->setCellValue('F5', 'Pelunasan');
        $worksheet->setCellValue('G5', 'Sisa');
        $worksheet->setCellValue('H5', 'Lama');

        $worksheet->getStyle('A5:H5')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 6;

        $totalRemaining = 0.00;

        foreach ($dataProvider->data as $header) {            
            $saleOrderHeaders = $header->saleOrderHeaders;
            usort($saleOrderHeaders, function($a, $b) {
                return strtotime($a['date']) - strtotime($b['date']);
            });
            
            foreach ($saleOrderHeaders as $saleOrderHeader){
                $remaining = CHtml::value($saleOrderHeader, 'totalRemaining');
            
                $worksheet->getStyle("A{$counter}:D{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                $worksheet->getStyle("E{$counter}:H{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

                $worksheet->setCellValue("A{$counter}", CHtml::encode(CHtml::value($header, 'company')));
                $worksheet->setCellValue("B{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($saleOrderHeader->date))));
                $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($saleOrderHeader->due_date))));
                $worksheet->setCellValue("D{$counter}", CHtml::encode($saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)));
                $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($saleOrderHeader, 'grand_total')));
                $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($saleOrderHeader, 'total_payment')));
                $worksheet->setCellValue("G{$counter}", CHtml::encode($remaining));
                $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($saleOrderHeader, 'outstandingDays')));

                $totalRemaining += $remaining; 

                $counter++;
            }
        }

        $worksheet->getStyle("E{$counter}:H{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $worksheet->getStyle("E{$counter}:H{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->getStyle("E{$counter}:H{$counter}")->getFont()->setBold(true);
        $worksheet->setCellValue("D{$counter}", 'Total');
        $worksheet->setCellValue("G{$counter}", $totalRemaining);
        $counter++;

        header('Content-Type: application/xlsx');
        header('Content-Disposition: attachment;filename="Laporan Penjualan (Summary).xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}

