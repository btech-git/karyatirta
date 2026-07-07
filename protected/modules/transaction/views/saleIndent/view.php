<?php
//$saleIndent as a SaleIndentHeader model

$this->breadcrumbs = array(
    'Penjualan Indent' => array('/transaction/saleIndent/create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Penjualan Indent View<?php //echo $this->id . '/' . $this->action->id;    ?></h1>
<?php if (Yii::app()->user->hasFlash('confirm')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('confirm'); ?>
    </div>
<?php endif; ?>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleIndent,
    'attributes' => array(
        array(
            'label' => 'Penjualan Indent #',
            'value' => $saleIndent->getCodeNumber(SaleIndentHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleIndent, 'date'))),
        ),
        array(
            'label' => 'Tanggal Kirim',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleIndent, 'date_delivery'))),
        ),
        array(
            'label' => 'Customer',
            'value' => $saleIndent->customer->company,
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($saleIndent, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'saleIndent-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'product.name: Nama Barang',
        'product.size: Size',
        'product.brand.name: Merk',
        array(
            'header' => 'Quantity',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "quantity")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Satuan',
            'value' => 'CHtml::encode(CHtml::value($data, "product.unit.name"))',
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 58%; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($saleIndent, 'totalQuantity')))); ?>
        </td>
        <td></td>
    </tr>
</table>

<br /><br />

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleIndent->id)); ?>
</div>