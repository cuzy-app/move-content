<?php
/**
 * Move content
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

use humhub\modules\moveContent\models\MoveSpaceContentModel;
use humhub\modules\space\widgets\SpacePickerField;
use humhub\widgets\form\ActiveForm;
use humhub\components\View;
use humhub\widgets\bootstrap\Button;
use humhub\widgets\ContentCard;

/**
 * @var $this View
 * @var $model MoveSpaceContentModel
 * @var $title string
 */
?>

<?php ContentCard::begin(['title' => $title]) ?>

    <?php $form = ActiveForm::begin(); ?>
    <?= SpacePickerField::widget([
        'model' => $model,
        'form' => $form,
        'attribute' => 'sourceSpaceGuid',
        'maxSelection' => 1,
    ]) ?>
    <?= SpacePickerField::widget([
        'model' => $model,
        'form' => $form,
        'attribute' => 'targetSpaceGuid',
        'maxSelection' => 1,
    ]) ?>
    <?= $form->field($model, 'moveContent')->checkbox() ?>
    <?= $form->field($model, 'moveMembers')->checkbox() ?>

    <?= Button::save()->submit() ?>
    <?php ActiveForm::end(); ?>
<?php ContentCard::end() ?>
