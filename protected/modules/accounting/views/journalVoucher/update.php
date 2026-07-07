<?php
$this->breadcrumbs = array(
    'Journal Voucher' => array('admin'),
    'Create',
);
?>

<h1>Revisi Jurnal Umum</h1>

<?php echo $this->renderPartial('_form', array(
    'journalVoucher' => $journalVoucher,
    'account' => $account,
    'dataProvider' => $dataProvider,
)); ?>