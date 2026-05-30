<?php

namespace app\controllers;

use app\models\DetallePedido;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * DetallePedidoController implements the CRUD actions for DetallePedido model.
 */
class DetallePedidoController extends Controller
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
                            'actions' => ['index', 'view', 'create'],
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
     * Lists all DetallePedido models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $search = \Yii::$app->request->get('search');
        $query = DetallePedido::find()->joinWith(['productosIdProducto', 'pedidosIdPedido.clientesIdCliente']);

        if (!empty($search)) {
            $query->andFilterWhere(['or',
                ['like', 'detalle_pedido.id_detalle', $search],
                ['like', 'detalle_pedido.pedidos_id_pedido', $search],
                ['like', 'productos.nombre_producto', $search],
                ['like', 'clientes.nombre', $search],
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
     * Displays a single DetallePedido model.
     * @param int $id_detalle Id Detalle
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_detalle)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_detalle),
        ]);
    }

    /**
     * Creates a new DetallePedido model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new DetallePedido();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_detalle' => $model->id_detalle]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing DetallePedido model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_detalle Id Detalle
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_detalle)
    {
        $model = $this->findModel($id_detalle);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_detalle' => $model->id_detalle]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing DetallePedido model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_detalle Id Detalle
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_detalle)
    {
        $this->findModel($id_detalle)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the DetallePedido model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_detalle Id Detalle
     * @return DetallePedido the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_detalle)
    {
        if (($model = DetallePedido::findOne(['id_detalle' => $id_detalle])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
