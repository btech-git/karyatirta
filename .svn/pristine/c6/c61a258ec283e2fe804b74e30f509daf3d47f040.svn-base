<?php

class AdminController extends CrudController
{
	public $layout = '//layouts/column2';

	public function filters() {
            return array(
                'access',
            );
        }

        public function filterAccess($filterChain) {
            if ($filterChain->action->id === 'view'
                    || $filterChain->action->id === 'create'
                    || $filterChain->action->id === 'update'
                    || $filterChain->action->id === 'admin'
                    || $filterChain->action->id === 'memo') {
                if (!(Yii::app()->user->checkAccess('master') ))
                    $this->redirect(array('/site/login'));
            }
            if ($filterChain->action->id === 'delete') {
                if (!(Yii::app()->user->checkAccess('administrator')))
                    $this->redirect(array('/site/login'));
            }

            $filterChain->run();
        }

	public function actionView($id)
	{
		$this->render('view', array(
			'model'=>$this->loadModel($id),
		));
	}

	public function actionCreate() {
            $model = new Admin;

            if (isset($_POST['Admin'])) {
                $model->attributes = $_POST['Admin'];
                $model->beforeSave();
                if ($model->save())
                    $this->redirect(array('view', 'id' => $model->id));
            }

            $this->render('create', array(
                'model' => $model,
            ));
        }

	public function actionUpdate($id) {
            $model = $this->loadModel($id);

            if (isset($_POST['Admin'])) {
                $model->attributes = $_POST['Admin'];
                $model->beforeSave();
                if ($model->save())
                    $this->redirect(array('view', 'id' => $model->id));
            }

            $this->render('update', array(
                'model' => $model,
            ));
        }

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$this->loadModel($id)->delete();

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

    public function actionPassword($id) {
        $admin = $this->loadModel($id);
        $admin->scenario = 'changePassword';

        if (isset($_POST['Admin'])) {
            $admin->attributes = $_POST['Admin'];

            $validateFields = array('current_password', 'new_password', 'confirm_password');
            $updateFields = array('password', 'salt');

            if ($admin->validate($validateFields) && $admin->update($updateFields))
                $this->redirect(array('view', 'id' => $admin->id));
        }

        $this->render('password', array(
            'admin' => $admin,
        ));
    }

	public function actionAdmin()
	{
		$model = Search::bind(new Admin('search'), isset($_GET['Admin']) ? $_GET['Admin'] : array());
                if (isset($_GET['pageSize'])) {
                    Yii::app()->user->setState('pageSize', (int) $_GET['pageSize']);
                    unset($_GET['pageSize']);
                }
                $dataProvider = $model->resetScope()->searchWithPaging();

                $this->render('admin', array(
                    'model' => $model,
                    'dataProvider' => $dataProvider,
                ));
	}

	public function loadModel($id)
	{
		$model = Admin::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
