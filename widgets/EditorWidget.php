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

namespace humhub\modules\onlyoffice\widgets;

use humhub\helpers\Html;
use humhub\modules\content\models\Content;
use humhub\modules\content\models\ContentContainer;
use humhub\modules\content\permissions\ManageContent;
use humhub\modules\file\libs\FileHelper;
use humhub\modules\file\models\File;
use humhub\modules\onlyoffice\Module;
use humhub\modules\user\models\User;
use humhub\widgets\JsWidget;
use Yii;
use yii\helpers\Url;
use yii\web\HttpException;

/**
 * Description of EditorWidget
 *
 * @author Luke
 */
class EditorWidget extends JsWidget
{
    /**
     * @var File the file
     */
    public $file;

    /**
     * @var string mode (edit or view)
     */
    public $mode;

    /**
     * @var string restrict mode
     */
    public $restrict;

    /**
     * @inheritdoc
     */
    public $jsWidget = 'onlyoffice.Editor';

    /**
     * @inheritdoc
     */
    public $init = true;

    public $anchor;

    /**
     * @var string|null the secret of the share link the file was opened with
     */
    public $shareSecret;

    /**
     * @var bool open the editor in a new tab
     */
    public $openInNewTab;

    /**
     * @inheritdoc
     */
    protected $documentType = null;

    /**
     * @inheritdoc
     */
    public function init()
    {
        $module = Yii::$app->getModule('onlyoffice');
        $this->documentType = $module->getDocumentType($this->file);
        if ($this->documentType === null) {
            throw new HttpException('400', 'Requested file type is not supported!');
        }

        parent::init();
    }

    /**
     * @inheritdoc
     */
    public function getData()
    {
        $module = Yii::$app->getModule('onlyoffice');

        $api = [
            'sendNotifyUrl' => Url::to(['/onlyoffice/api/send-notify']),
            'makeAnchorUrl' => Url::to(['/onlyoffice/api/make-anchor']),
            'saveasUrl' => Url::to(['/onlyoffice/api/saveas'])
        ];

        if (
            !Yii::$app->user->isGuest
            && !empty($this->file->object_model)
            && (empty($this->shareSecret) || $this->file->canView())
        ) {
            $api['usersForMentionsUrl'] = Url::to(['/onlyoffice/api/users-for-mentions']);
            if (!empty($this->shareSecret)) {
                $api['share'] = $this->shareSecret;
            }
        }

        $owner = User::findOne($this->file->created_by);
        $containerRecord = ContentContainer::findOne(['id' => $owner->contentcontainer_id]);
        $container = $containerRecord->getPolymorphicRelation();

        $canRename = $container->can(ManageContent::class);
        if ($canRename) {
            $api['renameUrl'] = Url::to(['/onlyoffice/api/rename']);
        }

        $infoMsg = null;
        if ($module->isDemoServerEnabled()) {
            $infoMsg = Yii::t(
                'OnlyofficeModule.base',
                'This is a public test server, please do not use it for private sensitive data. ' .
                    'The server will be available during a 30-day period.'
            );
        }

        return [
            'config' => $this->getConfig(),
            'edit-mode' => $this->mode,
            'file-info-url' => Url::to(['/onlyoffice/open/get-info', 'guid' => $this->file->guid]),
            'module-configured' => (empty($module->getServerUrl()) ? '0' : '1'),
            'api' => $api,
            'info-msg' => $infoMsg,
            'title' => $this->openInNewTab ? $this->file->file_name : null,
            'can-share' => $this->canShare()
        ];
    }

    private function canShare(): bool
    {
        return $this->mode === Module::OPEN_MODE_EDIT
            && !Yii::$app->user->isGuest
            && $this->file->canDelete();
    }

    /**
     * @inheritdoc
     */
    public function getAttributes()
    {
        return [
            'style' => 'height:100%;border-radius: 8px 8px 0px 0px;background-color:#F4F4F4'
        ];
    }

    /**
     * @inheritdoc
     */
    public function run()
    {
        return $this->render('editor', [
                    'documentType' => $this->documentType,
                    'file' => $this->file,
                    'mode' => $this->mode,
                    'options' => $this->getOptions(),
                    'openInNewTab' => $this->openInNewTab,
                    'canShare' => $this->canShare(),
        ]);
    }

    protected function getConfig()
    {
        /* @var Module $module */
        $module = Yii::$app->getModule('onlyoffice');
        $user = Yii::$app->user->getIdentity();
        $userGuid = null;
        if (isset($user->guid)) {
            $userGuid = $user->guid;
        }
        $key = $module->generateDocumentKey($this->file);

        $grantedMode = Module::OPEN_MODE_VIEW;
        if ($this->mode == Module::OPEN_MODE_EDIT) {
            $grantedMode = empty($this->restrict) ? Module::OPEN_MODE_EDIT : Module::OPEN_RESTRICT_FILL;
        }
        $docHash = $module->generateHash($key, $userGuid, false, $grantedMode);

        $url = Url::to(['/onlyoffice/backend/download', 'doc' => $docHash], true);
        $callbackUrl = Url::to(['/onlyoffice/backend/track', 'doc' => $docHash], true);
        $gobackUrl = null;
        if (!empty($this->file->content_id)) {
            $content = Content::findOne($this->file->content_id);
            if ($content !== null && $content->canView()) {
                $gobackUrl = Url::to($content->getUrl(), true);
            }
        }
        if (!empty($module->getStorageUrl())) {
            $url = $module->getStorageUrl() . Url::to(['/onlyoffice/backend/download', 'doc' => $docHash], false);
            $callbackUrl = $module->getStorageUrl() . Url::to(['/onlyoffice/backend/track', 'doc' => $docHash], false);
        }

        $config = [
            'type' => 'desktop',
            'documentType' => $this->documentType,
            'document' => [
                'title' => Html::encode($this->file->file_name),
                'url' => $url,
                'fileType' => Html::encode(strtolower(FileHelper::getExtension($this->file))),
                'key' => $key,
                'info' => [
                    'author' => Html::encode($this->file->createdBy->displayName),
                    'created' => Html::encode(Yii::$app->formatter->asDatetime($this->file->created_at, 'short')),
                ],
                'permissions' => [
                    'edit' => $this->mode == Module::OPEN_MODE_EDIT && empty($this->restrict),
                    'fillForms' => $this->restrict == Module::OPEN_RESTRICT_FILL
                ]
            ],
            'editorConfig' => [
                'actionLink' => $this->anchor,
                'mode' => $this->mode,
                'lang' => ($user) && !empty($user->language) ? $user->language : Yii::$app->language,
                'callbackUrl' => $callbackUrl,
                'user' => [
                    'id' => ($user) ? Html::encode($user->guid) : '',
                    'name' => ($user) ? Html::encode($user->displayName) : 'Anonymous User',
                ],
                'customization' => [
                    'forcesave' => $module->getForceSave(),
                    'chat' => $module->getChat(),
                    'compactHeader' => $module->getCompactHeader(),
                    'feedback' => $module->getFeedback(),
                    'help' => $module->getHelp(),
                    'compactToolbar' => $module->getCompactToolbar(),
                ]
            ]
        ];

        if ($module->isMobileUserAgent()) {
            $config['type'] = 'mobile';
        }

        $openInNewTab = $module->shouldOpenInNewTab();

        if ($openInNewTab && $this->canShare()) {
            $config['document']['info']['sharingSettings'] = [[
                'permissions' => 'Full Access',
                'user' => 'Me',
            ]];
        }

        if ($openInNewTab && $gobackUrl) {
            $config['editorConfig']['customization']['goback'] = [
                'text' => Yii::t('OnlyofficeModule.base', 'Open file location'),
                'url' => $gobackUrl,
            ];
        }

        if ($module->isJwtEnabled()) {
            $config['token'] = $module->jwtEncode($config);
        }

        return $config;
    }
}
