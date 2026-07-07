<?php
$this->pageTitle = Yii::app()->name . ' - Master';
$this->breadcrumbs = array(
    'Karya Tirta',
);
?>
<h1>Halaman Master</h1>

<div class="form">
    <?php if (Yii::app()->user->checkAccess('master')): ?>        
        <fieldset>
            <legend>Data Master</legend>
            <ul style="display: table-cell; width: 800px">
                <li style="width: 50%"><?php echo CHtml::link('Account', array('/admin/account/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Account Category', array('/admin/accountCategory/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Brand', array('/admin/brand/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Product', array('/admin/product/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Customer', array('/admin/customer/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Salesman', array('/admin/employee/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Supplier', array('/admin/supplier/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Unit', array('/admin/unit/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Payment Type', array('/admin/paymentType/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Product Category', array('/admin/productCategory/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Tax Number', array('/admin/taxNumber/admin')); ?></li>
                <br class="clear" />
                <li style="width: 50%"><?php echo CHtml::link('Warehouse', array('/admin/warehouse/admin')); ?></li>
                <br class="clear" />
            </ul>
        </fieldset>
    <?php endif; ?>
</div>