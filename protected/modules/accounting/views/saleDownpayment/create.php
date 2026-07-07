<?php
$this->breadcrumbs = array(
	'saleDownpayment'=>array('admin'),
	'Create',
);
?>
	
<h1>Invoice DP</h1>

<?php echo $this->renderPartial('_form', array( 
    'saleDownpayment' => $saleDownpayment,
    'customer' => $customer,
    'customerDataProvider' => $customerDataProvider,
)); ?>