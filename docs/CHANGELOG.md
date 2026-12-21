Changelog
=========

2.5.0 (Unreleased)
------------------
- Enh: Compatibility with HumHub 1.20 (content cards in the administration, Tabler module icon); HumHub 1.19 is no longer supported (use the 2.x versions)
- Enh: Moving the content of a user also moves the author of their helpdesk ticket replies
- Enh: Moving the content of a user also moves the shops they created (eCommerce 4.0)
- Fix: Reviewed French, German, Spanish, Portuguese, Brazilian Portuguese, Italian and Dutch translations (wrong meanings, HumHub terminology, consistent wording and form of address); Traditional Chinese is now actually in Traditional Chinese and Norwegian Nynorsk in Nynorsk (they were copies of Simplified Chinese and Bokmål)
- Enh: Transferring a user's files and records (comments, likes, orders, …) to another user runs one update per table, instead of loading every file of the platform and updating the records one by one
- Fix: Transferring a user's content failed with "Unknown column 'created_by'" when the SMS Verify module is installed (its verification table has no author column)
- Fix: Transferring a user's records failed when the target user had already liked or reacted to the same content or comment as the source user; the source user's duplicate like or reaction is now removed instead
- Enh: Automated code refactoring for HumHub 1.18 using Rector
- Chg: Delegated administrators only move the content of users whose admin rights they hold (humhub/humhub#8996)

2.4.1 (October 27, 2026)
-----------------------
- Fix: When moving content from a user to another, the contents commented or liked by the source user were moved to the top of the streams sorted by update date

2.4.0 (October 27, 2026)
-----------------------
- Enh: When moving a Space, replace the "Move users also" checkbox with "Move the Space content" and "Move the Space members" checkboxes, allowing to move the members only
- Fix: When moving content from a user to another, the author of content posted by other users in the source user profile was changed
- Fix: When moving content from a user to another, the author stored in the content record (e.g. the post) was not updated
- Fix: Users moved from one group to another were notified if the group notifies its users and the job was run by a logged-in user
- Enh: Add unit tests

2.3.1 (October 5, 2026)
-----------------------
- Fix: Minor cleanup of model validation rules.

2.3.0 (July 16, 2026)
--------------------
- Fix: Button text translations in configuration
- Fix: Compatibility with HumHub 1.19

2.2.1 (January 26, 2026)
--------------------
- Fix: ShowContent model namespace
- Fix: protected attributes naming in Jobs

2.2.0 (September 3, 2025)
--------------------
- Enh: Migration to Bootstrap 5 for HumHub 1.18

2.1.4 (March 19, 2025)
--------------------
- Enh: When moving content from a user to another, update the attached files ownership too 
- Enh: When moving content from a user to another, update other tables that are not content
- Enh: Add GitHub HumHub PHP workflows (tests & CS fixer)
- Fix: If a module is installed but not enabled, non-content active records can fail to be moved

2.1.3 (Sept 21, 2024)
--------------------
- Enh: Updated translations

2.1.2 (April 29, 2024)
--------------------
- Enh: When moving a content from a user to another, don't change the content update date (to keep the same stream order)

2.1.1 (April 5, 2024)
--------------------
- Chg: Repository URL from https://github.com/cuzy-app/humhub-modules-move-content to https://github.com/cuzy-app/move-content
- Fix: Compatibility with HumHub 1.16

2.1.0 (March 10, 2024)
--------------------
- Enh: Possibility to move Users from one Group to another

2.0.1 (March 3, 2024)
--------------------
- Enh: Move topics from the source to the target space and remove duplicates
- Fix: Wiki pages are added "Conflict with same page title:" to the title even if no conflict

2.0.0 (February 27, 2024)
--------------------
- Enh: Transfer content from a space to another (thanks [@JK742020](https://github.com/JK742020) for financing the development)
- Enh: Add [Reactions](https://marketplace.humhub.com/module/reaction) to the list of content addons to move

1.1.1 (November 22, 2023)
--------------------
- Fix #3: Crash when submitting the form allowing to select the users

1.1.0 (July 25, 2023)
--------------------
- Enh: Added config page (for admins)
- Chg: Job don't retry anymore if error, but adds the error message to the logging

1.0.2 (November 28, 2022)
--------------------

- Enh: Added likes to content addons movable
- Chg: Minimal HumHub version is now 1.13

1.0.1 (November 28, 2022)
--------------------

- Fix: Content Addons (such as comments) are moved in addition to the content

1.0 (November 21, 2022)
--------------------

- Enh: Initial commit
