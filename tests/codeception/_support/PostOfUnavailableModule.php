<?php

/**
 * Move content
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

namespace humhub\modules\moveContent\tests\codeception\_support;

use humhub\modules\post\models\Post;

/**
 * A post whose module cannot be enabled on any space (no such module)
 */
class PostOfUnavailableModule extends Post
{
    public $moduleId = 'move-content-test-unavailable-module';
}
