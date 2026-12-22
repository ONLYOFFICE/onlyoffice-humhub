<?php

/**
 *  Copyright (c) Ascensio System SIA 2026. All rights reserved.
 *  http://www.onlyoffice.com
 */

namespace humhub\modules\onlyoffice\components;

use humhub\components\access\ControllerAccess;

class BackendAccess extends ControllerAccess
{
    /**
     * Stops maintenance mode from blocking ONLYOFFICE Docs on a document opened by an administrator
     * by letting the request pass without logging the administrator in.
     *
     * @inheritdoc
     */
    public function validateMaintenanceMode()
    {
        return parent::validateMaintenanceMode() || $this->owner->openedByAdmin;
    }
}
