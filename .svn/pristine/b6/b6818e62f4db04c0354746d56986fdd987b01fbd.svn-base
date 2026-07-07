<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	$("#StartDate").val("' . $startDate . '");
	$("#EndDate").val("' . $endDate . '");
	$("#PageSize").val("' . $saleOrderByItemSummary->dataProvider->pagination->pageSize . '");
	$("#CurrentPage").val("' . ($saleOrderByItemSummary->dataProvider->pagination->getCurrentPage(false) + 1) . '");
	$("#CurrentSort").val("' . $currentSort . '");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>

<div class="hide">
    <div class="form" style="text-align: center">

        <?php echo CHtml::beginForm(array(''), 'get'); ?>
        <div class="row">
            <?php echo CHtml::label('Product', ''); ?>
        </div>
        
        <div class="row">
            Name
            <?php echo CHtml::textField('ProductName', $productName, array('size' => 10)); ?> 
            Size
            <?php echo CHtml::textField('ProductSize', $productSize, array('size' => 10)); ?>  
            Merk
            <?php echo CHtml::dropDownlist('ProductBrandId', $productBrandId, CHtml::listData(Brand::model()->findAll(), 'id', 'name'), array('empty' => '-- Nama Merk --')); ?>   
            Category
            <?php echo CHtml::dropDownlist('ProductCategoryId', $productCategoryId, CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'), array('empty' => '-- Nama Category --')); ?>               
        </div>
<!--        <div class="row">
            Jumlah per Halaman
            <?php //echo CHtml::textField('PageSize', '', array('size' => 3)); ?>

            Halaman saat ini
            <?php //echo CHtml::textField('page', '', array('size' => 3, 'id' => 'CurrentPage')); ?>
        </div>-->

        <div class="row">
            Tanggal Mulai
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'StartDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); ?>

            Sampai
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'EndDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); ?>
        </div>

        <div class="row">
            <?php echo CHtml::hiddenField('sort', '', array('id' => 'CurrentSort')); ?>
        </div>

        <div class="row button">
            <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;')); ?>
            <?php echo CHtml::resetButton('Clear'); ?>
        </div>

        <div class="row button">
            <?php echo CHtml::submitButton('Save to Excel', array('name' => 'SaveExcel')); ?>
        </div>

        <?php echo CHtml::endForm(); ?>

    </div>

    <hr />

    <div class="right"><?php //echo ReportHelper::summaryText($saleOrderByItemSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right"><?php echo ReportHelper::sortText($saleOrderByItemSummary->dataProvider->sort, array('Name')); ?></div>
    <div class="clear"></div>
</div>

<div>
    <?php $this->renderPartial('_summary', array('saleOrderByItemSummary' => $saleOrderByItemSummary, 'startDate' => $startDate, 'endDate' => $endDate)); ?>
</div>

<div class="hide">
    <div class="right">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $saleOrderByItemSummary->dataProvider->pagination->itemCount,
            'pageSize' => $saleOrderByItemSummary->dataProvider->pagination->pageSize,
            'currentPage' => $saleOrderByItemSummary->dataProvider->pagination->getCurrentPage(false),
        )); ?>
    </div>
    <div class="clear"></div>
</div>