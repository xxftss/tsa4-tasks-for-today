# TSA4 requirements

| Requirement | Implementation |
| --- | --- |
| Full CRUD | TaskController and tasks views |
| Validation | Shared TaskRequest and field errors/old input |
| is_archived soft deletion | Boolean migration, active scope and archive update |
| Breeze auth | Official vendor Blade backend installed by tools/setup.php |
| Public Welcome, Task List, Profile, About | Public routes in web.php |
| Authenticated management | Auth middleware on every management endpoint |
| Mailable and Blade email | TaskCompleted and emails/task-completed |
| Email on status change | UpdateTask compares persisted status and invokes Mail facade |
| No repeat when already done | Re-read/row lock, plus repeated/stale update tests |
| Configured recipient and safe driver | TASK_COMPLETED_RECIPIENT and default log mail |
| Visible verification | Actual private log plus authenticated Notifications/history |
| Raw source and database source | Finished GitHub package, migrations and seeders |
| Setup/mail documentation and hosted copy | README, START_HERE and hosting guide |

Only TSA4 was attached. The earlier task foundation is reconstructed with three previously shown example tasks and the fields needed for this assessment. If separate TSA2/TSA3 instructions require extra records/fields, adjust them before submission.
