<?php
$this->breadcrumbs = array(
    'Deposit' => array('/transaction/deposit/create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $deposit,
    'attributes' => array(
        array(
            'label' => 'Pembayaran #',
            'value' => $deposit->getCodeNumber(DepositHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $deposit->date),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($deposit, 'note')),
        ),
        array(
            'label' => 'Akun',
            'value' => CHtml::encode(CHtml::value($account, 'name')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'expense-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'account.name: Akun',
        'description: Deskripsi',
        array(
            'header' => 'Jumlah',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "amount")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>
<table>
    <tr style="background-color: aquamarine">
        <td colspan="1" style="text-align: right; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', ceil($deposit->totalDeposit))); ?>
        </td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>


    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $deposit->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $deposit->id), array('target' => '_blank')); ?>
</div>