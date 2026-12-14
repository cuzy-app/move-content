# Browser tests

Run with the skill `humhub-browser-tests` (how to run them, setup, rules, emails, cleanup, report); this file holds
only what is specific to the "Move content and users" module.

Duration: about 15 minutes for the full run; about 5 minutes for the **quick run**, which is made of the tests marked `[quick]` and is enough after a core upgrade.

## Parameters

- `ADMIN` = `cuzyapp@proton.me`, member of the "Administrator" group
- `TEST1` = `test1.oven017@passinbox.com`, standard user — source user
- `TEST2` = `test2.drove652@passinbox.com`, standard user — target user

## Tests

**T1. Moving a user's content** [quick] — as `ADMIN`, Administration > Users > Move content (`HUMHUB/move-content/user/content`)
- Covers: files and records (comments, likes, reactions, orders…) are now moved with one update per table, and tables
  without an author column are skipped.
- Data: as `TEST1`, create a post `[TEST] move` with a file, comment a post of `TEST2`, like it and react to it (if the
  Reactions module is enabled). As `ADMIN`, move `TEST1`'s content to `TEST2`: the job finishes without error.
- Data: as `TEST2`, the post `[TEST] move`, its file, the comment, the like and the reaction now show `TEST2` as author,
  and the moved post keeps its place in the stream (it is not moved to the top).

**T2. Same like or reaction on both sides** — as `ADMIN`
- Covers: a move failed when the target user had already liked or reacted to the same content as the source user.
- Data: as `TEST1` and as `TEST2`, like the same post and react to it with the same emoji. Move `TEST1`'s content to
  `TEST2`: no error; the post shows one like and one reaction of `TEST2` (counts not doubled).

**T3. Move group users and space content** — as `ADMIN`, Administration > Users > Move group users, and a space's
"Move content"
- Display: both pages open, with their forms and hints, and refuse an empty form with a message under the fields.
