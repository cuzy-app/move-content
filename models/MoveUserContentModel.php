<?php

/**
 * Move content
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

namespace humhub\modules\moveContent\models;

use humhub\modules\moveContent\jobs\MoveUserContentJob;
use humhub\modules\user\models\User;
use Yii;
use yii\base\Model;

class MoveUserContentModel extends Model
{
    /**
     * @var string|array|null User guid
     */
    public $sourceUserGuid;

    /**
     * @var string|array|null User guid
     */
    public $targetUserGuid;

    /**
     * @var bool
     */
    public $moveProfileContent = false;

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'sourceUserGuid' => Yii::t('MoveContentModule.base', 'Source user'),
            'targetUserGuid' => Yii::t('MoveContentModule.base', 'Target user'),
            'moveProfileContent' => Yii::t('MoveContentModule.base', 'Move user profile content'),
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sourceUserGuid', 'targetUserGuid'], 'required'],
            [['sourceUserGuid', 'targetUserGuid'], 'safe'],
            [['sourceUserGuid', 'targetUserGuid'], 'validateUser'],
            [['moveProfileContent'], 'boolean'],
        ];
    }

    public function validateUser($attribute): void
    {
        $guid = is_array($this->$attribute) ? reset($this->$attribute) : $this->$attribute;
        $user = User::findOne(['guid' => $guid]);
        // Only users whose admin permissions the current user holds (system admins included)
        $identity = Yii::$app->user->getIdentity();
        if ($user === null || $identity === null || !$identity->holdsAdminPermissionsOf($user)) {
            $this->addError($attribute, Yii::t('MoveContentModule.base', 'Invalid user'));
        }
    }

    public function beforeValidate()
    {
        if (is_array($this->sourceUserGuid)) {
            $this->sourceUserGuid = reset($this->sourceUserGuid);
        }
        if (is_array($this->targetUserGuid)) {
            $this->targetUserGuid = reset($this->targetUserGuid);
        }
        return parent::beforeValidate();
    }

    /**
     * @return bool
     */
    public function save()
    {
        Yii::$app->queue->push(new MoveUserContentJob([
            'sourceUserGuid' => $this->sourceUserGuid,
            'targetUserGuid' => $this->targetUserGuid,
            'moveProfileContent' => $this->moveProfileContent,
        ]));
        return true;
    }
}
