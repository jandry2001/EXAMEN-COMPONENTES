<?php

namespace app\controllers;

use Yii;
use app\models\Productos;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * ProductosController implements the CRUD actions for Productos model.
 */
class ProductosController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => \yii\filters\AccessControl::class,
                    'rules' => [
                        [
                            'actions' => ['index', 'view', 'create', 'view-image'],
                            'allow' => true,
                            'roles' => ['@'],
                        ],
                        [
                            'actions' => ['update', 'delete'],
                            'allow' => true,
                            'matchCallback' => function ($rule, $action) {
                                return !\Yii::$app->user->isGuest && \Yii::$app->user->identity->role === 'admin';
                            }
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Productos models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $search = \Yii::$app->request->get('search');
        $query = Productos::find();
        
        if (!empty($search)) {
            $query->andFilterWhere(['or',
                ['like', 'nombre_producto', $search],
                ['like', 'categoria', $search],
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Productos model.
     * @param int $id_producto Id Producto
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_producto)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_producto),
        ]);
    }

    /**
     * Creates a new Productos model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Productos();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                if ($model->imageFile) {
                    $uploadPath = \Yii::getAlias('@app/uploads/productos/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }
                    $filename = md5(uniqid(microtime(), true)) . '.' . $model->imageFile->extension;
                    $model->imagen = $filename;
                    
                    if ($model->validate() && $model->save()) {
                        $model->imageFile->saveAs($uploadPath . $filename);
                        return $this->redirect(['view', 'id_producto' => $model->id_producto]);
                    }
                } else {
                    if ($model->save()) {
                        return $this->redirect(['view', 'id_producto' => $model->id_producto]);
                    }
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Productos model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_producto Id Producto
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_producto)
    {
        $model = $this->findModel($id_producto);
        $oldImage = $model->imagen;

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                if ($model->imageFile) {
                    $uploadPath = \Yii::getAlias('@app/uploads/productos/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }
                    $filename = md5(uniqid(microtime(), true)) . '.' . $model->imageFile->extension;
                    $model->imagen = $filename;
                    
                    if ($model->validate() && $model->save()) {
                        $model->imageFile->saveAs($uploadPath . $filename);
                        if ($oldImage && file_exists($uploadPath . $oldImage)) {
                            @unlink($uploadPath . $oldImage);
                        }
                        return $this->redirect(['view', 'id_producto' => $model->id_producto]);
                    }
                } else {
                    $model->imagen = $oldImage; // preserve old image
                    if ($model->save()) {
                        return $this->redirect(['view', 'id_producto' => $model->id_producto]);
                    }
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Serves product image securely, preventing remote access to physical uploads directory.
     * @param int $id
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionViewImage($id)
    {
        $model = $this->findModel($id);
        if (!$model->imagen) {
            throw new NotFoundHttpException('No image available.');
        }

        $uploadPath = \Yii::getAlias('@app/uploads/productos/');
        $filePath = $uploadPath . basename($model->imagen);

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('The image file does not exist.');
        }

        $response = \Yii::$app->response;
        $response->format = \yii\web\Response::FORMAT_RAW;
        $response->headers->set('Content-Type', mime_content_type($filePath));
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Content-Disposition', 'inline; filename="' . basename($filePath) . '"');

        return file_get_contents($filePath);
    }

    /**
     * Deletes an existing Productos model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_producto Id Producto
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_producto)
    {
        $this->findModel($id_producto)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Productos model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_producto Id Producto
     * @return Productos the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_producto)
    {
        if (($model = Productos::findOne(['id_producto' => $id_producto])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
