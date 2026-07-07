<?php
    Yii::app()->clientScript->registerScriptFile('https://www.gstatic.com/charts/loader.js');
    Yii::app()->clientScript->registerScript('chart', "
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var saledata = google.visualization.arrayToDataTable(" . CJSON::encode($dataSale) . ");

            var sale_options = {
              fontSize: 13,
              backgroundColor: 'transparent',
              legend: {position:'right'},
              chartArea: {width: 775, height: 425},
              title: 'Monthly Sales',
              hAxis: {title: 'Month', titleTextStyle: {color: '#333'}},
              vAxis: {title: 'Sales', minValue: 0, count: 12, gridlines: { count: 10 }}
            };

            var salechart = new google.visualization.ColumnChart(document.getElementById('sale_chart_div'));
            salechart.draw(saledata, sale_options);
            
            var saledailydata = google.visualization.arrayToDataTable(" . CJSON::encode($dataSaleDaily) . ");

            var sale_daily_options = {
              fontSize: 11,
              backgroundColor: 'transparent',
              legend: {position:'right'},
              chartArea: {width: 775, height: 425},
              title: 'Daily Sales',
              hAxis: {title: 'Day', titleTextStyle: {color: '#333'}},
              vAxis: {title: 'Sales', minValue: 0, count: 12, gridlines: { count: 10 }}
            };

            var saledailychart = new google.visualization.ColumnChart(document.getElementById('sale_daily_chart_div'));
            saledailychart.draw(saledailydata, sale_daily_options);
            
            var profitlossdata = google.visualization.arrayToDataTable(" . CJSON::encode($dataProfitLoss) . ");

            var profitloss_options = {
              fontSize: 13,
              backgroundColor: 'transparent',
              legend: {position:'right'},
              chartArea: {width: 775, height: 425},
              title: 'Monthly Profit Loss',
              hAxis: {title: 'Month', titleTextStyle: {color: '#333'}},
              vAxis: {title: 'Profit Loss', minValue: 0, count: 12, gridlines: { count: 10 }}
            };

            var profitlosschart = new google.visualization.ColumnChart(document.getElementById('profitloss_chart_div'));
            profitlosschart.draw(profitlossdata, profitloss_options);
            
            var purchasedata = google.visualization.arrayToDataTable(" . CJSON::encode($dataPurchase) . ");

            var purchase_options = {
              fontSize: 13,
              backgroundColor: 'transparent',
              legend: {position:'right'},
              chartArea: {width: 775, height: 425},
              title: 'Monthly Purchase',
              hAxis: {title: 'Month', titleTextStyle: {color: '#333'}},
              vAxis: {title: 'Purchase', minValue: 0, count: 12, gridlines: { count: 10 }}
            };

            var purchasechart = new google.visualization.ColumnChart(document.getElementById('purchase_chart_div'));
            purchasechart.draw(purchasedata, purchase_options);
            
        }
    ", 2);
?>

<?php
/* @var $this SiteController */

$this->pageTitle=Yii::app()->name;
?>

<h1>Welcome to <i><?php echo CHtml::encode(Yii::app()->name); ?></i></h1>

<?php echo CHtml::beginForm(); ?>
    <div style="text-align: center">
        <span style="font-weight: bold">Customer: </span>
        <?php echo CHtml::dropDownList('CustomerId', $customerId, CHtml::listData(Customer::model()->findAll(), 'id', 'company'), array('empty' => '-- All Customer --')); ?>
        <?php echo CHtml::submitButton('Update'); ?>
    </div>
<?php echo CHtml::endForm(); ?>

<div class="completed-left" id="sale_chart_div" style="width: 100%; height: 600px;"></div>

<hr />

<?php echo CHtml::beginForm(); ?>
    <div style="text-align: center">
        <span style="font-weight: bold">Bulan: </span>
        <?php $monthRangeString = '01,02,03,04,05,06,07,08,09,10,11,12'; ?>
        <?php $monthRange = explode(',', $monthRangeString); ?>
        <?php echo CHtml::dropDownList('MonthValueSale', $monthValueSale, array_combine($monthRange, $monthRange)); ?>
        <span style="font-weight: bold">Tahun: </span>
        <?php $yearNow = intval(date('Y')); ?>
        <?php $yearRange = range($yearNow, $yearNow - 4); ?>
        <?php echo CHtml::dropDownList('YearValueSale', $yearValueSale, array_combine($yearRange, $yearRange)); ?>
        <?php echo CHtml::submitButton('Update'); ?>
    </div>
<?php echo CHtml::endForm(); ?>

<div class="completed-left" id="sale_daily_chart_div" style="width: 100%; height: 600px;"></div>

<hr />

<?php echo CHtml::beginForm(); ?>
    <div style="text-align: center">
        <span style="font-weight: bold">Tahun: </span>
        <?php $yearNow = intval(date('Y')); ?>
        <?php $yearRange = range($yearNow, $yearNow - 4); ?>
        <?php echo CHtml::dropDownList('YearValue', $yearValue, array_combine($yearRange, $yearRange)); ?>
        <?php echo CHtml::submitButton('Update'); ?>
    </div>
<?php echo CHtml::endForm(); ?>

<div class="completed-left" id="profitloss_chart_div" style="width: 100%; height: 600px;"></div>

<hr />

<?php echo CHtml::beginForm(); ?>
    <div style="text-align: center">
        <span style="font-weight: bold">Supplier: </span>
        <?php echo CHtml::dropDownList('SupplierId', $supplierId, CHtml::listData(Supplier::model()->findAll(), 'id', 'company'), array('empty' => '-- All Supplier --')); ?>
        <?php echo CHtml::submitButton('Update'); ?>
    </div>
<?php echo CHtml::endForm(); ?>

<div class="completed-left" id="purchase_chart_div" style="width: 100%; height: 600px;"></div>

<hr />
