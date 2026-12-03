<?php
/**
 * Move content
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

/* @var $this View */

use humhub\components\View;
use humhub\helpers\Html;
use humhub\modules\moveContent\Module;
use humhub\widgets\bootstrap\Button;
use humhub\widgets\ContentCard;

/** @var Module $module */
$module = Yii::$app->getModule('move-content');
?>
<?php ContentCard::begin([
    'title' => $module->getName(),
    'description' => Html::encode($module->getDescription()),
]) ?>
    <div class="alert alert-info cuzy-free-module-info" role="alert">
        This module was created and is maintained by
        <a href="https://www.cuzy.app/"
           target="_blank">CUZY.app (view other modules)</a>.
        <br>
        It's free, but it's the result of a lot of design and maintenance work over time.
        <br>
        If it's useful to you, please consider
        <a href="https://www.cuzy.app/checkout/donate/"
           target="_blank">making a donation</a>
        or
        <a href="https://github.com/cuzy-app/move-content"
           target="_blank">participating in the code</a>.
        Thanks!
    </div>

    <div class="d-flex flex-column align-items-start gap-2">
        <?= Button::primary(Yii::t('MoveContentModule.base', 'Move content from one user to another'))
            ->link(['/move-content/user/content']) ?>
        <?= Button::primary(Yii::t('MoveContentModule.base', 'Move content and users from one space to another'))
            ->link(['/move-content/space/content']) ?>
        <?= Button::primary(Yii::t('MoveContentModule.base', 'Move users from one group to another'))
            ->link(['/move-content/user/group']) ?>
    </div>
<?php ContentCard::end() ?>
