<?php

class SiteController extends Controller
{
	/**
	 * Declares class-based actions.
	 */
	public function actions()
	{
		return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
			// page action renders "static" pages stored under 'protected/views/site/pages'
			// They can be accessed via: index.php?r=site/page&view=FileName
			'page'=>array(
				'class'=>'CViewAction',
			),
		);
	}

	/**
	 * This is the default 'index' action that is invoked
	 * when an action is not explicitly requested by users.
	 */
	public function actionIndex()
	{
		if (Yii::app()->user->isGuest)
			$this->redirect(array('login'));
        
        $customerId = isset($_POST['CustomerId']) ? $_POST['CustomerId'] : null;
        
        $resultSet = SaleOrderHeader::graphSale($customerId);
        
        $records = array();
        $year = intval(date('Y'));
        $month = intval(date('m'));
        for ($i = 0; $i < 12; $i++) {
            $records[$year][$month] = 0;
            $month--;
            if ($month <= 0) {
                $month += 12;
                $year--;
            }
        }
        foreach ($resultSet as $item) {
            $month = intval($item['month']);
            $year = intval($item['year']);
            if (isset($records[$year][$month])) {
                $records[$year][$month] = doubleval($item['grand_total']);
            }
        }
        
        $rows = array();
        foreach ($records as $y => $record) {
            foreach ($record as $m => $value) {
                $month = date("M", mktime(0, 0, 0, $m));
                $year = substr($y, 2);
                $rows[] = array($month . " " . $year, $value);
            }
        }
        
        $dataSale = array_merge(array(array('Monthly', 'Sales')), array_reverse($rows));

        $yearValueSale = isset($_POST['YearValueSale']) ? $_POST['YearValueSale'] : date('Y');
        $monthValueSale = isset($_POST['MonthValueSale']) ? $_POST['MonthValueSale'] : date('m');

        $resultSet = SaleOrderHeader::graphSaleDaily($yearValueSale, $monthValueSale);
        
        $records = array();
        $numberOfDays = cal_days_in_month(CAL_GREGORIAN, $monthValueSale, $yearValueSale);
        for ($i = 0; $i < $numberOfDays; $i++) {
            $records[$i + 1] = 0;
        }
        foreach ($resultSet as $item) {
            $day = intval($item['day']);
            if (isset($records[$day])) {
                $records[$day] = doubleval($item['grand_total']);
            }
        }
        
        $rows = array();
        foreach ($records as $day => $value) {
            $rows[] = array(strval($day), $value);
        }
        
        $dataSaleDaily = array_merge(array(array('Daily', 'Sales')), $rows);

        $supplierId = isset($_POST['SupplierId']) ? $_POST['SupplierId'] : null;
        $resultSetPurchase = PurchaseInvoiceHeader::graphPurchase($supplierId);
        
        $records = array();
        $year = date('Y');
        $month = date('m');
        for ($i = 0; $i < 12; $i++) {
            $records[$year][$month] = 0;
            $month--;
            if ($month <= 0) {
                $month += 12;
                $year--;
            }
        }
        
        foreach ($resultSetPurchase as $item) {
            $month = intval($item['month']);
            $year = intval($item['year']);
            if (isset($records[$year][$month])) {
                $records[$year][$month] = doubleval($item['grand_total']);
            }
        }
        
        $rows = array();
        foreach ($records as $y => $record) {
            foreach ($record as $m => $value) {
                $month = date("M", mktime(0, 0, 0, $m));
                $year = substr($y, 2);
                $rows[] = array($month . " " . $year, $value);
            }
        }
        
        $dataPurchase = array_merge(array(array('Monthly', 'Purchase')), array_reverse($rows));

        $yearValue = isset($_POST['YearValue']) ? $_POST['YearValue'] : date('Y');
        $resultSetProfitLoss = AccountJournal::graphProfitLoss($yearValue);
        
        $records = array();
        $year = ($yearValue === null) ? date('Y') : $yearValue;
        for ($i = 12; $i > 0; $i--) {
            $records[$year][$i] = 0;
        }
        
        foreach ($resultSetProfitLoss as $item) {
            $month = intval($item['month']);
            $year = intval($item['year']);
            if (isset($records[$year][$month])) {
                $records[$year][$month] = doubleval($item['net_profit_loss']);
            }
        }
        
        $rows = array();
        foreach ($records as $y => $record) {
            foreach ($record as $m => $value) {
                $month = date("M", mktime(0, 0, 0, $m));
                $year = substr($y, 2);
                $rows[] = array($month . " " . $year, $value);
            }
        }
        
        $dataProfitLoss = array_merge(array(array('Monthly', 'ProfitLoss')), array_reverse($rows));

		$this->render('index', array(
            'dataSale' => $dataSale,
            'customerId' => $customerId,
            'dataPurchase' => $dataPurchase,
            'supplierId' => $supplierId,
            'dataProfitLoss' => $dataProfitLoss,
            'yearValue' => $yearValue,
            'dataSaleDaily' => $dataSaleDaily,
            'yearValueSale' => $yearValueSale,
            'monthValueSale' => $monthValueSale,
        ));
	}

	/**
	 * This is the action to handle external exceptions.
	 */
	public function actionError()
	{
		if($error=Yii::app()->errorHandler->error)
		{
			if(Yii::app()->request->isAjaxRequest)
				echo $error['message'];
			else
				$this->render('error', $error);
		}
	}

	/**
	 * Displays the contact page
	 */
	public function actionContact()
	{
		$model=new ContactForm;
		if(isset($_POST['ContactForm']))
		{
			$model->attributes=$_POST['ContactForm'];
			if($model->validate())
			{
				$name='=?UTF-8?B?'.base64_encode($model->name).'?=';
				$subject='=?UTF-8?B?'.base64_encode($model->subject).'?=';
				$headers="From: $name <{$model->email}>\r\n".
					"Reply-To: {$model->email}\r\n".
					"MIME-Version: 1.0\r\n".
					"Content-type: text/plain; charset=UTF-8";

				mail(Yii::app()->params['adminEmail'],$subject,$model->body,$headers);
				Yii::app()->user->setFlash('contact','Thank you for contacting us. We will respond to you as soon as possible.');
				$this->refresh();
			}
		}
		$this->render('contact',array('model'=>$model));
	}

	/**
	 * Displays the login page
	 */
	public function actionLogin()
	{
		$model=new LoginForm;

		// if it is ajax validation request
		if(isset($_POST['ajax']) && $_POST['ajax']==='login-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}

		// collect user input data
		if(isset($_POST['LoginForm']))
		{
			$model->attributes=$_POST['LoginForm'];
			// validate user input and redirect to the previous page if valid
			if($model->validate() && $model->login())
				$this->redirect(Yii::app()->user->returnUrl);
		}
		// display the login form
		$this->render('login',array('model'=>$model));
	}

	/**
	 * Logs out the current user and redirect to homepage.
	 */
	public function actionLogout()
	{
		Yii::app()->user->logout();
		$this->redirect(Yii::app()->homeUrl);
	}
}