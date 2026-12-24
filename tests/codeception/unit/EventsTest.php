<?php

/**
 * Move content
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

namespace humhub\modules\moveContent\tests\codeception\unit;

use humhub\modules\admin\permissions\ManageSpaces;
use humhub\modules\admin\permissions\ManageUsers;
use humhub\modules\admin\widgets\SpaceMenu;
use humhub\modules\admin\widgets\UserMenu;
use tests\codeception\_support\HumHubDbTestCase;

/**
 * The menu entries lead to the controllers: each one is shown to the users the controller lets in.
 * One user per test, as `Yii::$app->user->can()` keeps the permissions of the first user.
 */
class EventsTest extends HumHubDbTestCase
{
    private const USER_CONTENT_URL = ['/move-content/user/content'];
    private const USER_GROUP_URL = ['/move-content/user/group'];
    private const SPACE_CONTENT_URL = ['/move-content/space/content'];

    public function testAdminSeesAllEntries(): void
    {
        $this->becomeUser('Admin');

        $userMenu = new UserMenu();
        $this->assertNotNull($userMenu->getEntryByUrl(self::USER_CONTENT_URL));
        $this->assertNotNull($userMenu->getEntryByUrl(self::USER_GROUP_URL));
        $this->assertNotNull((new SpaceMenu())->getEntryByUrl(self::SPACE_CONTENT_URL));
    }

    public function testSpaceEntryIsShownToSpaceManagersOnly(): void
    {
        // User1 (group "Users") can manage spaces, not users
        static::setGroupPermission(2, new ManageSpaces());
        $this->becomeUser('User1');

        $this->assertNotNull((new SpaceMenu())->getEntryByUrl(self::SPACE_CONTENT_URL));
        $userMenu = new UserMenu();
        $this->assertNull($userMenu->getEntryByUrl(self::USER_CONTENT_URL));
        $this->assertNull($userMenu->getEntryByUrl(self::USER_GROUP_URL));
    }

    public function testUserEntriesAreShownToUserManagersOnly(): void
    {
        // User1 (group "Users") can manage users, not spaces
        static::setGroupPermission(2, new ManageUsers());
        $this->becomeUser('User1');

        $userMenu = new UserMenu();
        $this->assertNotNull($userMenu->getEntryByUrl(self::USER_CONTENT_URL));
        $this->assertNotNull($userMenu->getEntryByUrl(self::USER_GROUP_URL));
        $this->assertNull((new SpaceMenu())->getEntryByUrl(self::SPACE_CONTENT_URL));
    }
}
