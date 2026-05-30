<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;
use yii\web\UploadedFile;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'logout', 'perfil', 'view-avatar'],
                'rules' => [
                    [
                        'actions' => ['index', 'logout', 'perfil', 'view-avatar'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!\Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(\Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        \Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(\Yii::$app->request->post()) && $model->contact(\Yii::$app->params['adminEmail'])) {
            \Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Action to display logged user profile and handle avatar uploads.
     */
    public function actionPerfil()
    {
        $userId = \Yii::$app->user->id;
        $model = User::findOne($userId);

        if ($model->load(\Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            if ($model->imageFile) {
                $uploadPath = \Yii::getAlias('@app/uploads/usuarios/');
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $filename = 'avatar_' . $model->id . '_' . md5(uniqid(microtime(), true)) . '.' . $model->imageFile->extension;
                
                // delete old avatar if exists
                if ($model->foto_perfil && file_exists($uploadPath . $model->foto_perfil)) {
                    @unlink($uploadPath . $model->foto_perfil);
                }

                $model->foto_perfil = $filename;

                if ($model->save()) {
                    $model->imageFile->saveAs($uploadPath . $filename);
                    \Yii::$app->session->setFlash('success', 'Perfil y avatar actualizados correctamente.');
                    return $this->refresh();
                }
            } else {
                if ($model->save()) {
                    \Yii::$app->session->setFlash('success', 'Perfil actualizado correctamente.');
                    return $this->refresh();
                }
            }
        }

        return $this->render('perfil', [
            'model' => $model,
        ]);
    }

    /**
     * Action to serve avatar images securely.
     */
    public function actionViewAvatar($id)
    {
        $model = User::findOne($id);
        if (!$model || !$model->foto_perfil) {
            throw new NotFoundHttpException('No avatar found.');
        }

        $uploadPath = \Yii::getAlias('@app/uploads/usuarios/');
        $filePath = $uploadPath . basename($model->foto_perfil);

        if (!file_exists($filePath)) {
            throw new NotFoundHttpException('The avatar file does not exist.');
        }

        $response = \Yii::$app->response;
        $response->format = \yii\web\Response::FORMAT_RAW;
        $response->headers->set('Content-Type', mime_content_type($filePath));
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Content-Disposition', 'inline; filename="' . basename($filePath) . '"');

        return file_get_contents($filePath);
    }
}
