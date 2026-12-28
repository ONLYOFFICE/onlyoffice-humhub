<?php

/**
 *  Copyright (c) Ascensio System SIA 2026. All rights reserved.
 *  http://www.onlyoffice.com
 */

use humhub\helpers\Html;
use humhub\modules\file\models\File;
use humhub\modules\onlyoffice\assets\Assets;
use humhub\widgets\modal\Modal;

/* @var File $file */
/* @var string $newName */
/* @var array $options */

Assets::register($this);
?>

<?php Modal::beginDialog([
    'title' => Yii::t('OnlyofficeModule.base', '<strong>Convert</strong> document'),
    'footer' => Html::a(
        Yii::t('OnlyofficeModule.base', 'Close'),
        '#',
        [
            'class' => 'btn btn btn-light',
            'data-ui-loader' => '',
            'data-action-click' => 'close',
            'data-modal-close' => '',
            'data-ui-widget' => 'onlyoffice.Convert',
        ],
    ),
    'closeButton' => [
        'data-action-click' => 'close',
        'data-ui-widget' => 'onlyoffice.Convert',
    ],
]) ?>

    <?= Html::beginTag('div', $options) ?>

        <span>
            <?= Yii::t(
                'OnlyofficeModule.base',
                'Converting <strong>{oldFileName}</strong> to <strong>{newFileName}</strong>..',
                ['oldFileName' => Html::encode($file->file_name), 'newFileName' => Html::encode($newName)],
            ); ?>
        </span>
        <br/>
        <span id="oConvertMessage"></span>

    <?= Html::endTag('div'); ?>

<?php Modal::endDialog() ?>
