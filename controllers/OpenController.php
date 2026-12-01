<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) 2017 HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

/**
 *  Copyright (c) Ascensio System SIA 2026. All rights reserved.
 *  http://www.onlyoffice.com
 */

namespace humhub\modules\onlyoffice\controllers;

use Yii;
use yii\web\HttpException;
use yii\helpers\Json;
use yii\helpers\Url;
use humhub\modules\file\libs\FileHelper;
use humhub\modules\onlyoffice\components\BaseFileController;
use humhub\modules\notification\models\Notification;

class OpenController extends BaseFileController
{
    /**
     * @inheritdoc
     * Allow access to this controller without any authentication (guest access)
     */
    public $access = \humhub\components\access\ControllerAccess::class;
    public $anchor;
    public $actionDataUrl;

    /**
     * Opens the document in modal
     *
     * @return string
     * @throws HttpException
     */
    public function actionIndex()
    {
        // $url = Yii::$app->request->url;
        if (isset($_GET['anchor'])) {
            $this->actionDataUrl = $_GET['anchor'];
            $this->anchor = json_decode(urldecode($this->actionDataUrl), true);
        }

        if (!empty($_GET['seen']) && !empty($_GET['notify'])) {
            $notification = Notification::findOne(['id' => $_GET['notify'], 'user_id' => Yii::$app->user->id]);
            $baseNotification = $notification !== null ? $notification->getBaseModel() : null;
            if ($baseNotification !== null) {
                $baseNotification->markAsSeen();
            }
        }

        $openInNewTab = Yii::$app->getModule('onlyoffice')->shouldOpenInNewTab();

        if ($openInNewTab && Yii::$app->request->isPjax) {
            // Notification links are followed via pjax, reload as a full page to get the fullscreen editor
            $url = Url::current(['seen' => null, 'notify' => null, '_pjax' => null, '_' => null]);
            $this->getView()->registerJs('window.location.replace(' . Json::htmlEncode($url) . ');');
            return $this->renderAjaxContent('');
        }

        // Pjax requests (e.g. a link posted in a stream entry) are ajax too, but must not get the modal fragment
        $isModalRequest = Yii::$app->request->isAjax && !Yii::$app->request->isPjax;

        if (!$openInNewTab && (!$isModalRequest || isset($_GET['notify']))) {
            return $this->redirectToModal();
        }

        $serverApiUrl = Yii::$app->getModule('onlyoffice')->getServerApiUrl();
        $module = Yii::$app->getModule('onlyoffice');
        $key = $module->generateDocumentKey($this->file);
        $serverApiUrl .= '?shardkey=' . $key;

        $params = [
            'file' => $this->file,
            'mode' => $this->mode,
            'restrict' => $this->restrict,
            'anchor' => $this->anchor,
            'shareSecret' => $this->shareSecret,
            'serverApiUrl' => $serverApiUrl,
            'openInNewTab' => $openInNewTab,
        ];

        if ($openInNewTab) {
            $this->getView()->setPageTitle($this->file->file_name);
            return $this->render('index', $params);
        }

        return $this->renderAjax('index', $params);
    }

    /**
     * Returns file informations
     *
     * @return type
     * @throws HttpException
     */
    public function actionGetInfo()
    {
        return $this->asJson(['file' => FileHelper::getFileInfos($this->file)]);
    }

    /**
     * If not opened in ajax mode - redirect to the correct page and open modal
     *
     * @return type
     * @throws HttpException
     */
    protected function redirectToModal()
    {
        $url = $this->determineContentFileUrl();
        if ($url === null) {
            throw new HttpException(400, 'Invalid request. Could not find file content url!');
        }

        if ($this->shareSecret) {
            $openUrl = Url::to([
                '/onlyoffice/open',
                'share' => $this->shareSecret
            ]);
        } elseif ($this->anchor) {
            $openUrl = Url::to([
                '/onlyoffice/open',
                'guid' => $this->file->guid,
                'mode' => $this->mode,
                'anchor' => $this->actionDataUrl
            ]);
        } else {
            $openUrl = Url::to([
                '/onlyoffice/open',
                'guid' => $this->file->guid,
                'mode' => $this->mode
            ]);
        }

        $jsCode = 'var modalOO = humhub.require("ui.modal"); modalOO.get("onlyoffice-modal").load("' . $openUrl . '");';
        Yii::$app->session->setFlash('executeJavascript', $jsCode);

        return $this->redirect($url);
    }
}
