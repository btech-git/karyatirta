<?php /* @var $this Controller */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="language" content="en" />

	<!-- blueprint CSS framework -->
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection" />
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print" />
	<!--[if lt IE 8]>
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/ie.css" media="screen, projection" />
	<![endif]-->

	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css" />
	<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css" />

	<title><?php echo CHtml::encode($this->pageTitle); ?></title>
</head>

<body>

<div class="container" id="page">

	<div id="header">
        <div id="logo"><?php echo CHtml::encode(Yii::app()->name); ?></div>
    </div><!-- header -->

	<div id="mainmenu">
		<?php $this->widget('zii.widgets.CMenu',array(
			'items'=>array(
				array('label'=>'Dashboard', 'url'=>array('/site/index'), 'visible'=>Yii::app()->user->checkAccess('master')),
				array('label'=>'Master', 'url'=>array('/site/page', 'view'=>'master'), 'visible'=>Yii::app()->user->checkAccess('master')),
                array('label'=>'User Account', 'url'=>array('/admin/admin/admin'), 'visible'=>Yii::app()->user->checkAccess('administrator')),
                array('label'=>'Transaction', 'url'=>array('/site/page', 'view'=>'transaction'), 
                    'visible'=> Yii::app()->user->checkAccess('purchaseCreate') 
                            || Yii::app()->user->checkAccess('receiveCreate') 
                            || Yii::app()->user->checkAccess('adjustmentCreate') 
                            || Yii::app()->user->checkAccess('transferCreate') 
                            || Yii::app()->user->checkAccess('deliveryCreate') 
                            || Yii::app()->user->checkAccess('saleInvoiceCreate') 
                            || Yii::app()->user->checkAccess('saleIndentCreate') 
                ),
				array('label'=>'Accounting', 'url'=>array('/site/page', 'view'=>'accounting'),
                    'visible' => Yii::app()->user->checkAccess('accounting')
                            || Yii::app()->user->checkAccess('depositCreate') 
                            || Yii::app()->user->checkAccess('expenseCreate') 
                            || Yii::app()->user->checkAccess('journalVoucherCreate') 
                            || Yii::app()->user->checkAccess('purchaseInvoiceCreate') 
                            || Yii::app()->user->checkAccess('purchasePaymentCreate') 
                            || Yii::app()->user->checkAccess('saleInvoiceCreate') 
                            || Yii::app()->user->checkAccess('salePaymentCreate')
                ),
				array('label'=>'Management', 'url'=>array('/site/page', 'view'=>'management'),
                    'visible' => Yii::app()->user->checkAccess('purchaseEdit')
                            || Yii::app()->user->checkAccess('receiveEdit') 
                            || Yii::app()->user->checkAccess('transferCreate') 
                            || Yii::app()->user->checkAccess('adjustmentCreate') 
                            || Yii::app()->user->checkAccess('purchaseInvoiceEdit') 
                            || Yii::app()->user->checkAccess('purchasePaymentEdit') 
                            || Yii::app()->user->checkAccess('saleInvoiceEdit') 
                            || Yii::app()->user->checkAccess('salePaymentEdit')
                            || Yii::app()->user->checkAccess('expenseEdit') 
                            || Yii::app()->user->checkAccess('depositEdit') 
                            || Yii::app()->user->checkAccess('journalVoucherCreate')
                ),
                array('label'=>'Report', 'url'=>array('/site/page', 'view'=>'report'),
                    'visible' => Yii::app()->user->checkAccess('purchaseInvoiceReport')
                            || Yii::app()->user->checkAccess('saleInvoiceReport') 
                            || Yii::app()->user->checkAccess('saleIndentReport') 
                            || Yii::app()->user->checkAccess('stockCheckReport') 
                            || Yii::app()->user->checkAccess('expenseReport') 
                            || Yii::app()->user->checkAccess('depositReport') 
                            || Yii::app()->user->checkAccess('journalVoucherReport')
                            || Yii::app()->user->checkAccess('purchasePaymentReport') 
                            || Yii::app()->user->checkAccess('salePaymentReport')
                ),
				array('label'=>'Login', 'url'=>array('/site/login'), 'visible'=>Yii::app()->user->isGuest),
				array('label'=>'Logout ('.Yii::app()->user->name.')', 'url'=>array('/site/logout'), 'visible'=>!Yii::app()->user->isGuest, 'itemOptions'=>array('style'=>'float: right'))
			),
		)); ?>
	</div><!-- mainmenu -->
	<?php if(isset($this->breadcrumbs)):?>
		<?php $this->widget('zii.widgets.CBreadcrumbs', array(
			'links'=>$this->breadcrumbs,
		)); ?><!-- breadcrumbs -->
	<?php endif?>

	<?php echo $content; ?>

	<div class="clear"></div>

	<div id="footer">
        Copyright &copy; <?php echo date('Y'); ?> by PT. Karya Tirta Perkasa.
        All Rights Reserved.<br/>
        Powered by <?php echo CHtml::link('BloomingTech', 'http://www.bloomingtech.com'); ?>
    </div><!-- footer -->

</div><!-- page -->

</body>
    
    <script type="text/javascript">
        $(document).on("keypress", ".TabOnEnter" , function(e)
        {
            //Only do something when the user presses enter
            if( e.keyCode ==  13 )
            {
                var nextElement = $('[tabindex="' + (this.tabIndex+1)  + '"]');
                console.log( this , nextElement ); 
                if(nextElement.length )
                    nextElement.focus()
                else
                    $('[tabindex="1"]').focus();  
            }   
        });

        $(document).on("keypress", ".TabOnEnterHeader" , function(e)
        {
            //Only do something when the user presses enter
            if( e.keyCode ==  13 )
            {
                var nextElement = $('[tabindexHeader="' + (this.tabIndex+1)  + '"]');
                console.log( this , nextElement ); 
            if(nextElement.length )
                nextElement.focus()
            else
                $('[tabindexHeader="1"]').focus();  
            }   
        });


        function stopRKey(evt) {
            var evt = (evt) ? evt : ((event) ? event : null);
            var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
            if ((evt.keyCode == 13) && (node.type=="text"))  {return false;}
        }

        document.onkeydown = stopRKey;

        $(document).keydown(function(e) {
            var nodeName = e.target.nodeName.toLowerCase();

            if (e.which === 8) {
                if ((nodeName === 'input' && e.target.type === 'text') ||(nodeName === 'input' && e.target.type === 'password') ||
                    nodeName === 'textarea' || nodeName === 'password') {
                    // do nothing
                } else {
                    e.preventDefault();
                }
            }
        });

    </script>
</html>
