# Suggested screenshots

The handout requires a raw-source GitHub link and a live hosted link. This is a suggested supporting checklist, not a teacher-specified screenshot count. Use Windows+Shift+S → Paint → Ctrl+V → Save as PNG. Keep browser URLs visible and save evidence outside the source project.

| Capture | Evidence |
| --- | --- |
| 01 Tools | PHP and Composer versions |
| 02 Setup | Official Breeze setup and successful migrations |
| 03 Tests | Passing feature-test summary |
| 04 Public pages | Task list, public Profile and About while logged out |
| 05 Guest restriction | Login after trying /tasks/create |
| 06 Validation | Empty title error and retained description |
| 07 Create | Newly created pending task |
| 08 Edit | Saved fields already populated |
| 09 Completion | Pending-to-done success |
| 10 Email | Notifications entry and rendered View email |
| 11 No repeat | Same notification count after saving done again |
| 12 Private log | Only the task-completed message, excluding reset links/tokens |
| 13 Archive | Task disappears; optional database-viewer proof of is_archived=1 |
| 14 GitHub | Raw source folders, generated auth source and composer.lock |
| 15 Hosted | Real domain and successful task/email workflow |

Automated tests also verify the archived row still exists. An approved SQLite viewer can inspect database/database.sqlite with `SELECT id,title,status,is_archived FROM tasks;`. Never screenshot .env, credentials or password-reset links.
