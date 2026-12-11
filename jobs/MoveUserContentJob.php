<?php

/**
 * Move content
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

namespace humhub\modules\moveContent\jobs;

use humhub\modules\activity\models\Activity;
use humhub\modules\analytics\models\AnalyticsReportedContent;
use humhub\modules\categoryGroup\models\CategoryGroup;
use humhub\modules\cfiles\models\File;
use humhub\modules\cfiles\models\Folder;
use humhub\modules\classifiedSpace\models\ClassifiedSpaceCategory;
use humhub\modules\comment\models\Comment;
use humhub\modules\content\components\ContentActiveRecord;
use humhub\modules\content\models\Content;
use humhub\modules\ecommerce\models\Discount;
use humhub\modules\ecommerce\models\Guest;
use humhub\modules\ecommerce\models\Item;
use humhub\modules\ecommerce\models\purchasables\PrivateContent;
use humhub\modules\ecommerce\models\Stripe;
use humhub\modules\ecommerce\models\Subscription;
use humhub\modules\ecommerce\models\Transaction;
use humhub\modules\ecommerce\models\Shop;
use humhub\modules\ecommerce\models\Vendor;
use humhub\modules\eventsManager\models\EventSpeaker;
use humhub\modules\helloasso\models\HelloassoForm;
use humhub\modules\helloasso\models\HelloassoItem;
use humhub\modules\helloasso\models\HelloassoPayer;
use humhub\modules\helpdesk\models\Tag;
use humhub\modules\helpdesk\models\TicketNote;
use humhub\modules\helpdesk\models\TicketReply;
use humhub\modules\like\models\Like;
use humhub\modules\lms\models\Announcement;
use humhub\modules\lms\models\Course;
use humhub\modules\mass_notification\models\MassNotification;
use humhub\modules\nextcloud\models\NextcloudActivity;
use humhub\modules\nextcloud\models\NextcloudShareApiLog;
use humhub\modules\polls\models\PollAnswer;
use humhub\modules\polls\models\PollAnswerUser;
use humhub\modules\questions\models\QuestionAnswer;
use humhub\modules\queue\LongRunningActiveJob;
use humhub\modules\reaction\models\Reaction;
use humhub\modules\reportcontent\models\ReportContent;
use humhub\modules\show_content\models\ShowContent;
use humhub\modules\sMSVerify\models\SmsVerification;
use humhub\modules\sMSVerify\models\SmsVerifyChallenge;
use humhub\modules\sMSVerify\models\SmsVerifySendLog;
use humhub\modules\spacesMap\models\SpacesMap;
use humhub\modules\survey\models\Answer;
use humhub\modules\survey\models\Field;
use humhub\modules\user\models\Group;
use humhub\modules\user\models\GroupUser;
use humhub\modules\user\models\Invite;
use humhub\modules\user\models\ProfileField;
use humhub\modules\user\models\ProfileFieldCategory;
use humhub\modules\user\models\User;
use humhub\modules\userCleanup\models\UserCleanup;
use humhub\modules\virusScanner\models\VirusFile;
use Yii;
use yii\db\IntegrityException;

class MoveUserContentJob extends LongRunningActiveJob
{
    /**
     * @var string User guid
     */
    public $sourceUserGuid;
    /**
     * @var string User guid
     */
    public $targetUserGuid;
    public bool $moveProfileContent = false;
    /**
     * @var Content
     */
    protected $content;
    /**
     * @var ContentActiveRecord
     */
    protected $model;
    protected int $nbContentMoved = 0;
    protected array $errors = [];

    /**
     * Models extending `ActiveRecord` and having `created_by` column
     * because it must be updated after moving
    */
    protected const NON_CONTENT_CLASSES = [
        Group::class,
        GroupUser::class,
        Invite::class,
        ProfileField::class,
        ProfileFieldCategory::class,
        PollAnswer::class,
        PollAnswerUser::class,
        QuestionAnswer::class,
        ReportContent::class,
        VirusFile::class,
        AnalyticsReportedContent::class,
        CategoryGroup::class,
        ClassifiedSpaceCategory::class,
        Discount::class,
        Guest::class,
        Item::class,
        PrivateContent::class,
        Stripe::class,
        Subscription::class,
        Transaction::class,
        Shop::class, // eCommerce 4.0: the storefronts (the vendors are their legal entities)
        Vendor::class,
        HelloassoForm::class,
        HelloassoItem::class,
        HelloassoPayer::class,
        MassNotification::class,
        ShowContent::class,
        Field::class,
        UserCleanup::class,
        SpacesMap::class,
        NextcloudShareApiLog::class,
        NextcloudActivity::class,
        Announcement::class,
        Course::class,
        Tag::class,
        TicketNote::class,
        TicketReply::class,
        SmsVerification::class,
        SmsVerifyChallenge::class,
        SmsVerifySendLog::class,

        // Content Active Records
        Like::class,
        Comment::class,
        Answer::class,
        Reaction::class,
        EventSpeaker::class,
    ];

    /**
     * @inheritdoc
     */
    public function run()
    {
        $sourceUser = User::findOne(['guid' => $this->sourceUserGuid]);
        $targetUser = User::findOne(['guid' => $this->targetUserGuid]);

        if (!$sourceUser || !$targetUser) {
            return;
        }

        $this->moveContent($sourceUser, $targetUser);
        $this->moveNonContentActiveRecords($sourceUser, $targetUser);
        $this->moveFiles($sourceUser, $targetUser);
    }

    /**
     * @param User $sourceUser
     * @param User $targetUser
     * @return void
     */
    protected function moveContent(User $sourceUser, User $targetUser)
    {
        $contentQuery = Content::find()
            ->where(['created_by' => $sourceUser->id])
            ->orWhere(['contentcontainer_id' => $sourceUser->contentcontainer_id]);

        /** @var Content $content */
        foreach ($contentQuery->each(500) as $content) {

            // Get and check Content and Model
            $this->content = $content;
            $this->model = $this->content->getModel();
            if (
                !$this->model
                || $this->model instanceof Activity
            ) {
                continue;
            }

            // Change creator (content created by other users in the source user profile keeps its creator)
            if ($this->content->created_by === $sourceUser->id) {
                $this->content->created_by = $targetUser->id;
                if ($this->content->updateAttributes(['created_by'])) { // Don't replace with ->save() to avoid updated_at and stream_sort_date to be updated
                    $this->nbContentMoved++;

                    if ($this->model->hasAttribute('created_by')) {
                        $this->model->updateAttributes(['created_by' => $targetUser->id]);
                    }
                }
            }

            // The content is in the user profile
            if (
                $this->content->container instanceof User
                && $this->moveProfileContent
                && !$this->model instanceof File
                && !$this->model instanceof Folder
                && $this->content->container->moduleManager->isEnabled($this->model->getModuleId())
            ) {
                // Move to new user container
                try {
                    $this->content->move($targetUser, true);
                } catch (\Throwable $e) {
                    $this->errors[] = 'Error while moving content ID ' . $this->content->id . ': ' . $e->getMessage();
                }
            }
        }

        // Log result
        Yii::warning($this->nbContentMoved . ' contents of user "' . $sourceUser->username . '" have been transferred to user "' . $targetUser->username . '"', 'move-content');
        if ($this->errors) {
            Yii::error('Errors while transferring content from user "' . $sourceUser->username . '" to user "' . $targetUser->username . '": ' . implode(' | ', $this->errors), 'move-content');
        }
    }

    /**
     * @param User $sourceUser
     * @param User $targetUser
     * @return void
     */
    protected function moveNonContentActiveRecords(User $sourceUser, User $targetUser)
    {
        $nbRecordsMoved = 0;
        $errors = [];

        foreach (static::NON_CONTENT_CLASSES as $class) {
            if (
                !class_exists($class)
                || !method_exists($class, 'tableName')
                || !Yii::$app->db->getTableSchema($class::tableName()) // In case the module is installed, but disabled
                || !Yii::$app->db->getTableSchema($class::tableName())->getColumn('created_by') // E.g. sms_verify has no created_by column
            ) {
                continue;
            }
            // One UPDATE per class instead of one per record. Don't replace with ->save() to avoid side effects
            // such as comments and likes updating the content stream_sort_date
            try {
                $nbRecordsMoved += $class::updateAll(['created_by' => $targetUser->id], ['created_by' => $sourceUser->id]);
            } catch (IntegrityException) {
                // A unique key includes created_by (e.g. a like or reaction the target user already made on the same
                // content): move the records one by one, and drop the source user's copy of each duplicate
                foreach ($class::find()->where(['created_by' => $sourceUser->id])->each(1000) as $record) {
                    try {
                        $nbRecordsMoved += $record->updateAttributes(['created_by' => $targetUser->id]);
                    } catch (IntegrityException) {
                        try {
                            $record->delete();
                        } catch (\Throwable $e) {
                            $errors[] = $class . ' #' . implode('-', (array)$record->getPrimaryKey()) . ': ' . $e->getMessage();
                        }
                    }
                }
            }
        }

        // Log result
        Yii::warning($nbRecordsMoved . ' records of user "' . $sourceUser->username . '" have been transferred to user "' . $targetUser->username . '"', 'move-content');
        if ($errors) {
            Yii::error('Errors while transferring records from user "' . $sourceUser->username . '" to user "' . $targetUser->username . '": ' . implode(' | ', $errors), 'move-content');
        }
    }

    private function moveFiles(User $sourceUser, User $targetUser)
    {
        // One UPDATE filtered by the author, instead of loading every file of the platform and filtering in PHP
        $nbFilesMoved = \humhub\modules\file\models\File::updateAll(
            ['created_by' => $targetUser->id],
            ['created_by' => $sourceUser->id],
        );

        // Log result
        Yii::warning($nbFilesMoved . ' files have been transferred to user "' . $targetUser->username . '"', 'move-content');
    }

    /**
     * @inheritDoc
     */
    public function canRetry($attempt, $error)
    {
        $errorMessage = $error ? $error->getMessage() : '';
        Yii::error('Error with user content moving job: ' . $errorMessage, 'move-content');
        return false;
    }
}
