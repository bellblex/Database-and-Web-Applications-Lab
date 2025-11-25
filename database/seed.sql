DROP SCHEMA IF EXISTS lbaw25136 CASCADE;
CREATE SCHEMA lbaw25136;
SET search_path TO lbaw25136;

-----------------------------------------
-- Types
-----------------------------------------
CREATE TYPE roles AS ENUM ('normal', 'coordinator');
CREATE TYPE task_effort AS ENUM ('High', 'Medium','Low');
CREATE TYPE task_status AS ENUM ('Untouched', 'InProgress','Done');
CREATE TYPE task_priority AS ENUM ('Urgent','High', 'Medium','Low');

-----------------------------------------
--  Tables
-----------------------------------------

CREATE TABLE users (
   user_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
   email TEXT NOT NULL UNIQUE,
   username TEXT NOT NULL,
   password TEXT NOT NULL,
   created_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(created_at <= CURRENT_DATE)
);

CREATE TABLE regular_user (
   user_id INT PRIMARY KEY,
   profile_pic TEXT,
   notification_id INT
);

CREATE TABLE notification (
    notification_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    title varchar(80) NOT NULL,
    message_ varchar(250) NOT NULL,
    created_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(created_at <= CURRENT_DATE),
    is_read BOOLEAN DEFAULT FALSE NOT NULL,
    receiver_id INT
);

CREATE TABLE invitation_notification (
    notification_id INT PRIMARY KEY
);

CREATE TABLE accepted_invitation_notification (
    notification_id INT PRIMARY KEY
);

CREATE TABLE sent_invitation_notification (
    notification_id INT PRIMARY KEY
);

CREATE TABLE project (
    project_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name varchar(80) NOT NULL,
    description varchar(256) NOT NULL,
    is_archived BOOL NOT NULL DEFAULT FALSE,
    created_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(created_at <= CURRENT_DATE),
    notification_id INT
);

CREATE TABLE task_group (
    task_group_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name varchar(80) NOT NULL,
    description varchar(256),
    label varchar(80)
);

CREATE TABLE task_list (
    task_list_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name varchar(80) NOT NULL,
    description varchar(256),
    task_group_id INT
);

CREATE TABLE task_notification (
    notification_id INT PRIMARY KEY
);

CREATE TABLE complete_notification (
    notification_id INT PRIMARY KEY
);

CREATE TABLE task (
    task_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name varchar(80) NOT NULL,
    description varchar(256) NOT NULL,
    status task_status NOT NULL DEFAULT 'Untouched',
    priority task_priority NOT NULL DEFAULT 'Low',
    effort task_effort NOT NULL DEFAULT 'Low',
    nr_comment INT NOT NULL DEFAULT 0 CHECK(nr_comment >= 0),
    created_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(created_at <= CURRENT_DATE),
    completed_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(created_at <= completed_at),
    due_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(created_at <= due_at),
    project_id INT,
    task_list_id INT,
    task_responsible_id INT,
    assignee_id INT,
    notification_id INT
);

CREATE TABLE thread (
    thread_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    message_ varchar(512) NOT NULL,
    likes INT NOT NULL DEFAULT 0 CHECK(likes >= 0),
    created_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(created_at <= CURRENT_DATE),
    task_id INT,
    user_id INT
);

CREATE TABLE commentary (
    comment_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    message_ varchar(512) NOT NULL,
    created_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(created_at <= CURRENT_DATE),
    thread_id INT,
    user_id INT,
    taskId_id INT
);

CREATE TABLE tag (
    tag_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name varchar(50) NOT NULL
);

CREATE TABLE has_tags (
    tag_id INT,
    project_id INT,
    PRIMARY KEY (tag_id, project_id)
);

CREATE TABLE assigned_notification (
    notification_id INT PRIMARY KEY,
    task_id INT
);

CREATE TABLE coordinate_change_notification (
    notification_id INT PRIMARY KEY,
    project_id INT
);

CREATE TABLE comment_notification (
    notification_id INT PRIMARY KEY
);

CREATE TABLE comment_received_notification (
    notification_id INT PRIMARY KEY,
    thread_id INT
);

CREATE TABLE user_tag_notification (
    notification_id INT PRIMARY KEY,
    comment_id INT
);

CREATE TABLE like_notification (
    notification_id INT PRIMARY KEY
);

CREATE TABLE admins (
   user_id INT PRIMARY KEY
);

CREATE TABLE related_to (
   user_id INT,
   project_id INT,
   user_role roles NOT NULL DEFAULT 'normal',
   is_favorite BOOL NOT NULL DEFAULT FALSE,
   PRIMARY KEY(user_id, project_id)
);

CREATE TABLE like_thread (
    user_id INT,
    thread_id INT,
    liked_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(liked_at <= CURRENT_DATE),
    notification_id INT,
    PRIMARY KEY (user_id, thread_id)
);

CREATE TABLE block_user (
    block_user_id SERIAL PRIMARY KEY,
    reason varchar(250) NOT NULL,
    blocked_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(blocked_at <= CURRENT_DATE),
    unblocked_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(unblocked_at <= CURRENT_DATE AND blocked_at <= unblocked_at),
    admin_id INT,
    user_id INT
);

CREATE TABLE suspend_project (
    suspend_project_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    reason varchar(250) NOT NULL,
    suspended_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(suspended_at <= CURRENT_DATE),
    unsuspended_at DATE NOT NULL DEFAULT CURRENT_DATE CHECK(unsuspended_at <= CURRENT_DATE AND suspended_at <= unsuspended_at),
    admin_id INT,
    project_id INT
);

CREATE TABLE invitation (
    invitation_id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    sender_id INT,
    receiver_id INT,
    project_id INT,
    is_accepted BOOL NOT NULL DEFAULT FALSE,
    CONSTRAINT ck_invitation CHECK(sender_id <> receiver_id)
);

ALTER TABLE regular_user
ADD FOREIGN KEY (user_id) REFERENCES users(user_id),
ADD FOREIGN KEY (notification_id) REFERENCES accepted_invitation_notification(notification_id);

ALTER TABLE notification
ADD FOREIGN KEY (receiver_id) REFERENCES regular_user(user_id);

ALTER TABLE invitation_notification
ADD FOREIGN KEY (notification_id) REFERENCES notification(notification_id) ON DELETE CASCADE;

ALTER TABLE accepted_invitation_notification
ADD FOREIGN KEY (notification_id) REFERENCES invitation_notification(notification_id) ON DELETE CASCADE;

ALTER TABLE sent_invitation_notification
ADD FOREIGN KEY (notification_id) REFERENCES invitation_notification(notification_id) ON DELETE CASCADE;

ALTER TABLE project
ADD FOREIGN KEY (notification_id) REFERENCES sent_invitation_notification(notification_id);

ALTER TABLE task_list
ADD FOREIGN KEY (task_group_id) REFERENCES task_group(task_group_id);

ALTER TABLE task_notification
ADD FOREIGN KEY (notification_id) REFERENCES notification(notification_id) ON DELETE CASCADE;

ALTER TABLE complete_notification
ADD FOREIGN KEY (notification_id) REFERENCES task_notification(notification_id) ON DELETE CASCADE;

ALTER TABLE task
ADD FOREIGN KEY (project_id) REFERENCES project(project_id),
ADD FOREIGN KEY (task_list_id) REFERENCES task_list(task_list_id),
ADD FOREIGN KEY (task_responsible_id) REFERENCES regular_user(user_id),
ADD FOREIGN KEY (assignee_id) REFERENCES regular_user(user_id),
ADD FOREIGN KEY (notification_id) REFERENCES complete_notification(notification_id);

ALTER TABLE thread
ADD FOREIGN KEY (task_id) REFERENCES task(task_id),
ADD FOREIGN KEY (user_id) REFERENCES regular_user(user_id);

ALTER TABLE commentary
ADD FOREIGN KEY (thread_id) REFERENCES thread(thread_id),
ADD FOREIGN KEY (user_id) REFERENCES regular_user(user_id),
ADD FOREIGN KEY (taskId_id) REFERENCES regular_user(user_id);

ALTER TABLE has_tags
ADD FOREIGN KEY (tag_id) REFERENCES tag(tag_id),
ADD FOREIGN KEY (project_id) REFERENCES project(project_id);

ALTER TABLE assigned_notification
ADD FOREIGN KEY (notification_id) REFERENCES task_notification(notification_id) ON DELETE CASCADE,
ADD FOREIGN KEY (task_id) REFERENCES task(task_id) ON DELETE CASCADE;

ALTER TABLE coordinate_change_notification
ADD FOREIGN KEY (notification_id) REFERENCES notification(notification_id) ON DELETE CASCADE,
ADD FOREIGN KEY (project_id) REFERENCES project(project_id) ON DELETE CASCADE;

ALTER TABLE comment_notification
ADD FOREIGN KEY (notification_id) REFERENCES task_notification(notification_id) ON DELETE CASCADE;

ALTER TABLE comment_received_notification
ADD FOREIGN KEY (notification_id) REFERENCES comment_notification(notification_id) ON DELETE CASCADE,
ADD FOREIGN KEY (thread_id) REFERENCES thread(thread_id) ON DELETE CASCADE;

ALTER TABLE user_tag_notification
ADD FOREIGN KEY (notification_id) REFERENCES comment_notification(notification_id) ON DELETE CASCADE,
ADD FOREIGN KEY (comment_id) REFERENCES commentary(comment_id) ON DELETE CASCADE;

ALTER TABLE like_notification
ADD FOREIGN KEY (notification_id) REFERENCES comment_notification(notification_id) ON DELETE CASCADE;

ALTER TABLE admins
ADD FOREIGN KEY (user_id) REFERENCES users(user_id);

ALTER TABLE related_to
ADD FOREIGN KEY (user_id) REFERENCES regular_user(user_id),
ADD FOREIGN KEY (project_id) REFERENCES project(project_id);

ALTER TABLE like_thread
ADD FOREIGN KEY (user_id) REFERENCES regular_user(user_id),
ADD FOREIGN KEY (thread_id) REFERENCES thread(thread_id),
ADD FOREIGN KEY (notification_id) REFERENCES like_notification(notification_id);

ALTER TABLE block_user
ADD FOREIGN KEY (admin_id) REFERENCES admins(user_id),
ADD FOREIGN KEY (user_id) REFERENCES regular_user(user_id);

ALTER TABLE suspend_project
ADD FOREIGN KEY (admin_id) REFERENCES admins(user_id),
ADD FOREIGN KEY (project_id) REFERENCES project(project_id);

ALTER TABLE invitation
ADD FOREIGN KEY (sender_id) REFERENCES regular_user(user_id),
ADD FOREIGN KEY (receiver_id) REFERENCES regular_user(user_id),
ADD FOREIGN KEY (project_id) REFERENCES project(project_id);

-----------------------------------------
--  INDEXES
-----------------------------------------

CREATE INDEX idx_task_project ON task(project_id);
CLUSTER task USING idx_task_project;

CREATE INDEX idx_task_status_priority ON task(status, priority);

CREATE INDEX idx_task_due_at ON task(due_at);

CREATE INDEX idx_thread_created_at ON thread(created_at);

CREATE INDEX idx_commentary_thread ON commentary(thread_id);
CLUSTER commentary USING idx_commentary_thread;

CREATE INDEX idx_notification_unread_date ON notification(is_read, created_at);

CREATE INDEX idx_hastags_tag ON has_tags(tag_id);

CREATE INDEX idx_tasklist_group ON task_list(task_group_id);

CREATE INDEX idx_users_created_at ON users(created_at);

CREATE INDEX idx_likethread_thread ON like_thread(thread_id);


-----------------------------------------
--  TRIGGERS
-----------------------------------------

-- TRIGGER01 — Set task.completed_at when status becomes 'Done'
CREATE OR REPLACE FUNCTION trg_task_completed_at() RETURNS trigger AS $$
BEGIN
  IF NEW.status = 'Done' AND (OLD.status IS DISTINCT FROM 'Done') THEN
    NEW.completed_at := CURRENT_DATE;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_completed_at
BEFORE UPDATE ON task
FOR EACH ROW
EXECUTE FUNCTION trg_task_completed_at();


-- TRIGGER02 — Prevent duplicate likes per user and thread
CREATE OR REPLACE FUNCTION trg_prevent_duplicate_like() RETURNS trigger AS $$
BEGIN
  IF EXISTS (
    SELECT 1 FROM like_thread
    WHERE user_id = NEW.user_id AND thread_id = NEW.thread_id
  ) THEN
    RAISE EXCEPTION 'User cannot like the same thread twice';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER prevent_duplicate_like
BEFORE INSERT ON like_thread
FOR EACH ROW
EXECUTE FUNCTION trg_prevent_duplicate_like();


-- TRIGGER03 — Sync thread.likes on like insert/delete
CREATE OR REPLACE FUNCTION trg_thread_likes() RETURNS trigger AS $$
BEGIN
  IF TG_OP = 'INSERT' THEN
    UPDATE thread SET likes = likes + 1 WHERE thread_id = NEW.thread_id;
  ELSIF TG_OP = 'DELETE' THEN
    UPDATE thread SET likes = likes - 1 WHERE thread_id = OLD.thread_id;
  END IF;
  RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER thread_likes_inc
AFTER INSERT ON like_thread
FOR EACH ROW
EXECUTE FUNCTION trg_thread_likes();

CREATE TRIGGER thread_likes_dec
AFTER DELETE ON like_thread
FOR EACH ROW
EXECUTE FUNCTION trg_thread_likes();


-- TRIGGER04 — commentary.updated_at when message_ changes
ALTER TABLE commentary ADD COLUMN IF NOT EXISTS updated_at DATE;

CREATE OR REPLACE FUNCTION trg_commentary_updated_at() RETURNS trigger AS $$
BEGIN
  IF NEW.message_ IS DISTINCT FROM OLD.message_ THEN
    NEW.updated_at := CURRENT_DATE;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER commentary_updated_at
BEFORE UPDATE ON commentary
FOR EACH ROW
EXECUTE FUNCTION trg_commentary_updated_at();


-- TRIGGER05 — Project FTS maintenance
ALTER TABLE project ADD COLUMN IF NOT EXISTS tsvectors tsvector;

CREATE OR REPLACE FUNCTION trg_project_search_update() RETURNS trigger AS $$
BEGIN
  NEW.tsvectors :=
    setweight(to_tsvector('portuguese', coalesce(NEW.name, '')), 'A') ||
    setweight(to_tsvector('portuguese', coalesce(NEW.description, '')), 'B');
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER project_search_update
BEFORE INSERT OR UPDATE ON project
FOR EACH ROW
EXECUTE FUNCTION trg_project_search_update();


-- TRIGGER06 — Thread FTS maintenance
ALTER TABLE thread ADD COLUMN IF NOT EXISTS tsvectors tsvector;

CREATE OR REPLACE FUNCTION trg_thread_search_update() RETURNS trigger AS $$
BEGIN
  NEW.tsvectors := setweight(to_tsvector('portuguese', coalesce(NEW.message_, '')), 'A');
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER thread_search_update
BEFORE INSERT OR UPDATE ON thread
FOR EACH ROW
EXECUTE FUNCTION trg_thread_search_update();


-- TRIGGER07 — Commentary FTS maintenance
ALTER TABLE commentary ADD COLUMN IF NOT EXISTS tsvectors tsvector;

CREATE OR REPLACE FUNCTION trg_commentary_search_update() RETURNS trigger AS $$
BEGIN
  NEW.tsvectors := setweight(to_tsvector('portuguese', coalesce(NEW.message_, '')), 'A');
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER commentary_search_update
BEFORE INSERT OR UPDATE ON commentary
FOR EACH ROW
EXECUTE FUNCTION trg_commentary_search_update();


-- TRIGGER08 — On suspend_project insert, create notification
CREATE OR REPLACE FUNCTION trg_notify_suspend_project() RETURNS trigger AS $$
BEGIN
  INSERT INTO notification (title, message_, created_at, is_read)
  VALUES ('Project Suspended', 'Reason: ' || NEW.reason, CURRENT_DATE, FALSE);
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER notify_suspend_project
AFTER INSERT ON suspend_project
FOR EACH ROW
EXECUTE FUNCTION trg_notify_suspend_project();


-- TRIGGER09 — Normalize tag names to lowercase
CREATE OR REPLACE FUNCTION trg_tag_lower() RETURNS trigger AS $$
BEGIN
  NEW.name := lower(NEW.name);
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tag_lower
BEFORE INSERT OR UPDATE ON tag
FOR EACH ROW
EXECUTE FUNCTION trg_tag_lower();


-- TRIGGER10 — Default profile picture for regular_user
CREATE OR REPLACE FUNCTION trg_regular_user_default_pic() RETURNS trigger AS $$
BEGIN
  IF NEW.profile_pic IS NULL OR NEW.profile_pic = '' THEN
    NEW.profile_pic := 'default_profile.png';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER regular_user_default_pic
BEFORE INSERT ON regular_user
FOR EACH ROW
EXECUTE FUNCTION trg_regular_user_default_pic();


-- TRIGGER11 — Prevent self-block in block_user
CREATE OR REPLACE FUNCTION trg_block_self() RETURNS trigger AS $$
BEGIN
    IF NEW.admin_id = NEW.user_id THEN
    RAISE EXCEPTION 'An admin/user cannot block themselves';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER block_self_chk
BEFORE INSERT OR UPDATE ON block_user
FOR EACH ROW
EXECUTE FUNCTION trg_block_self();


-- TRIGGER12 — Cascade delete thread (comments and likes)
CREATE OR REPLACE FUNCTION trg_cascade_delete_thread() RETURNS trigger AS $$
BEGIN
  DELETE FROM commentary WHERE thread_id = OLD.thread_id;
  DELETE FROM like_thread WHERE thread_id = OLD.thread_id;
  RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER cascade_delete_thread
BEFORE DELETE ON thread
FOR EACH ROW
EXECUTE FUNCTION trg_cascade_delete_thread();
-----------------------------------------
-- Transactions
-----------------------------------------



-- Procedures converted from TRAN blocks
CREATE OR REPLACE PROCEDURE proc_tran01(p_message TEXT, p_thread_id INT, p_user_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

WITH ins AS (
  INSERT INTO commentary (message_, thread_id, user_id, created_at)
  VALUES (p_message, p_thread_id, p_user_id, CURRENT_DATE)
  RETURNING commentary_id, thread_id
)
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT
  'New Comment',
  'A new comment was added to your thread',
  CURRENT_DATE,
  FALSE,
  t.user_id
FROM ins
JOIN thread t ON t.thread_id = ins.thread_id;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran02(p_name TEXT, p_description TEXT, p_project_id INT, p_assignee_id INT, p_task_list_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

WITH t AS (
  INSERT INTO task (name, description, project_id, assignee_id, task_list_id, created_at)
  VALUES (p_name, p_description, p_project_id, p_assignee_id, p_task_list_id, CURRENT_DATE)
  RETURNING task_id, name, assignee_id
)
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT
  'Task Assigned',
  'You were assigned the task: ' || t.name,
  CURRENT_DATE,
  FALSE,
  t.assignee_id
FROM t;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran03(p_task_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

WITH u AS (
  UPDATE task
  SET status = 'Done', completed_at = CURRENT_DATE
  WHERE task_id = p_task_id
  RETURNING task_id, name, assignee_id
)
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT
  'Task Completed',
  'Task completed: ' || name,
  CURRENT_DATE,
  FALSE,
  assignee_id
FROM u;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran04(p_name TEXT, p_description TEXT, p_owner_user_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

WITH p AS (
  INSERT INTO project (name, description, created_at)
  VALUES (p_name, p_description, CURRENT_DATE)
  RETURNING project_id
), g AS (
  -- task_group has no created_at in schema
  INSERT INTO task_group (name, description, label)
  VALUES ('General','Default group','general')
  RETURNING task_group_id
), tl AS (
  INSERT INTO task_list (name, description, task_group_id)
  SELECT 'Backlog','Default backlog', g.task_group_id FROM g
  RETURNING task_list_id
)
-- Associate owner with project using related_to
INSERT INTO related_to (user_id, project_id, user_role, is_favorite)
SELECT p_owner_user_id, p.project_id, 'coordinator', TRUE FROM p;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran05(p_message TEXT, p_task_id INT, p_user_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

INSERT INTO thread (message_, likes, created_at, task_id, user_id)
VALUES (p_message, 0, CURRENT_DATE, p_task_id, p_user_id);


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran06(p_user_id INT, p_thread_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

INSERT INTO like_thread (user_id, thread_id, liked_at)
VALUES (p_user_id, p_thread_id, CURRENT_DATE);

UPDATE thread
SET likes = likes + 1
WHERE thread_id = p_thread_id;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran07(p_tag TEXT, p_project_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

WITH ins AS (
  INSERT INTO tag (name)
  SELECT lower(p_tag)
  WHERE NOT EXISTS (SELECT 1 FROM tag WHERE name = lower(p_tag))
  RETURNING tag_id
), tid AS (
  SELECT tag_id FROM ins
  UNION ALL
  SELECT tag_id FROM tag WHERE name = lower(p_tag)
)
INSERT INTO has_tags (tag_id, project_id)
SELECT tag_id, p_project_id FROM tid
ON CONFLICT DO NOTHING;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran08(p_admin_id INT, p_user_to_block_id INT, p_reason TEXT)
LANGUAGE plpgsql
AS $$
BEGIN

INSERT INTO block_user (reason, admin_id, user_id, blocked_at, unblocked_at)
VALUES (p_reason, p_admin_id, p_user_to_block_id, CURRENT_DATE, CURRENT_DATE); -- unblocked_at = CURRENT_DATE by schema default check; adjust if necessary

-- Remove pending invitations (use invitation table)
DELETE FROM invitation
WHERE sender_id = p_admin_id AND receiver_id = p_user_to_block_id;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran09(p_project_id INT, p_admin_id INT, p_reason TEXT)
LANGUAGE plpgsql
AS $$
BEGIN

INSERT INTO suspend_project (reason, suspended_at, unsuspended_at, admin_id, project_id)
VALUES (p_reason, CURRENT_DATE, CURRENT_DATE, p_admin_id, p_project_id);

-- Notify the coordinators of the project (if any), otherwise leave receiver_id NULL
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT
  'Project Suspended',
  'Project suspended: ' || p.name,
  CURRENT_DATE,
  FALSE,
  r.user_id
FROM project p
LEFT JOIN related_to r ON r.project_id = p.project_id AND r.user_role = 'coordinator'
WHERE p.project_id = p_project_id;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran10(p_task_id INT, p_new_assignee_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

WITH old AS (
  SELECT assignee_id, name FROM task WHERE task_id = p_task_id FOR UPDATE
), upd AS (
  UPDATE task
  SET assignee_id = p_new_assignee_id
  WHERE task_id = p_task_id
  RETURNING name, assignee_id
)
-- Notify new assignee
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT 'Task Reassigned',
       'You have been assigned task: ' || upd.name,
       CURRENT_DATE,
       FALSE,
       p_new_assignee_id
FROM upd;

-- Notify old assignee (if any)
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT 'Task Unassigned',
       'You were unassigned from: ' || old.name,
       CURRENT_DATE,
       FALSE,
       old.assignee_id
FROM old
WHERE old.assignee_id IS NOT NULL;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran11(p_message TEXT, p_thread_id INT, p_user_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

WITH ins AS (
  INSERT INTO commentary (message_, thread_id, user_id, created_at)
  VALUES (p_message, p_thread_id, p_user_id, CURRENT_DATE)
  RETURNING commentary_id, thread_id
)
-- notify the thread owner (same approach as TRAN01)
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT
  'Reply',
  'Someone replied in your thread',
  CURRENT_DATE,
  FALSE,
  t.user_id
FROM ins
JOIN thread t ON t.thread_id = ins.thread_id;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran12(p_task_id INT, p_status task_status)
LANGUAGE plpgsql
AS $$
BEGIN

WITH u AS (
  UPDATE task
  SET status = p_status
  WHERE task_id = p_task_id
  RETURNING task_id, name, status, assignee_id
)
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT
  'Task Completed',
  'Task completed: ' || name,
  CURRENT_DATE,
  FALSE,
  assignee_id
FROM u
WHERE status = 'Done';


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran13(p_project_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

DELETE FROM task WHERE project_id = p_project_id;
DELETE FROM has_tags WHERE project_id = p_project_id;

-- remove notifications that mention the project name in message_ (best-effort)
DELETE FROM notification
WHERE message_ LIKE '%' || (SELECT name FROM project WHERE project_id = p_project_id) || '%';

DELETE FROM suspend_project WHERE project_id = p_project_id;
DELETE FROM related_to WHERE project_id = p_project_id;
DELETE FROM project WHERE project_id = p_project_id;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran14(p_user_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

UPDATE commentary SET message_ = '[deleted]' WHERE user_id = p_user_id;
UPDATE thread SET message_ = '[removed]' WHERE user_id = p_user_id;
DELETE FROM like_thread WHERE user_id = p_user_id;

-- delete notifications that explicitly mention the username (best-effort)
DELETE FROM notification
WHERE message_ LIKE '%' || (SELECT username FROM users WHERE user_id = p_user_id) || '%';

DELETE FROM related_to WHERE user_id = p_user_id;
DELETE FROM regular_user WHERE user_id = p_user_id;
DELETE FROM users WHERE user_id = p_user_id;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran15(p_tag TEXT, p_project_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

WITH t AS (
  INSERT INTO tag (name)
  SELECT lower(p_tag)
  WHERE NOT EXISTS (SELECT 1 FROM tag WHERE name = lower(p_tag))
  RETURNING tag_id
), tid AS (
  SELECT tag_id FROM t
  UNION ALL
  SELECT tag_id FROM tag WHERE name = lower(p_tag)
), pt AS (
  INSERT INTO has_tags (tag_id, project_id)
  SELECT tag_id, p_project_id FROM tid
  ON CONFLICT DO NOTHING
  RETURNING tag_id
), used AS (
  SELECT tag_id FROM pt
  UNION ALL
  SELECT tag_id FROM tid
)
-- notify ONE coordinator or leave receiver NULL if none
INSERT INTO notification (title, message_, created_at, is_read, receiver_id)
SELECT
  'New Project Tag',
  'A project used tag: ' || (SELECT name FROM tag WHERE tag_id = used.tag_id),
  CURRENT_DATE,
  FALSE,
  (SELECT user_id FROM related_to WHERE project_id = p_project_id AND user_role = 'coordinator' LIMIT 1)
FROM used
LIMIT 1;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran16(p_invitation_id INT, p_invited_user_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

UPDATE invitation
SET is_accepted = TRUE
WHERE invitation_id = p_invitation_id AND receiver_id = p_invited_user_id;

-- add relation to project (user becomes normal member)
INSERT INTO related_to (user_id, project_id, user_role, is_favorite)
SELECT receiver_id, project_id, 'normal', FALSE
FROM invitation
WHERE invitation_id = p_invitation_id;


END;
$$;


CREATE OR REPLACE PROCEDURE proc_tran17(p_user_id INT, p_project_id INT)
LANGUAGE plpgsql
AS $$
BEGIN

DELETE FROM related_to
WHERE user_id = p_user_id AND project_id = p_project_id;

-- Delete pending invitations (invitation table)
DELETE FROM invitation
WHERE receiver_id = p_user_id AND project_id = p_project_id AND is_accepted = FALSE;

END;
$$;
-- populate.sql
-- Reseta e popula dados de exemplo para o esquema `teste`
-- Testado para evitar colisões com triggers e FKs do script original.

SET search_path TO lbaw25136;

BEGIN;

-- 1) Limpeza completa (e reset aos IDs)
TRUNCATE TABLE
  like_thread,
  user_tag_notification,
  comment_received_notification,
  like_notification,
  comment_notification,
  assigned_notification,
  complete_notification,
  task_notification,
  coordinate_change_notification,
  sent_invitation_notification,
  accepted_invitation_notification,
  invitation_notification,
  notification,
  commentary,
  thread,
  task,
  task_list,
  task_group,
  has_tags,
  tag,
  suspend_project,
  block_user,
  related_to,
  admins,
  invitation,
  project,
  regular_user,
  users
RESTART IDENTITY CASCADE;

-- 2) Utilizadores base
INSERT INTO users (email, username, password, created_at) VALUES
  ('alice@example.com', 'alice', '$2y$12$LE2e1OOAlzO5ykFMDpn3X.Z4G0N89myuniCg8uhGrSXchH0Ysodku', CURRENT_DATE),
  ('bruno@example.com', 'bruno', '$2y$12$LE2e1OOAlzO5ykFMDpn3X.Z4G0N89myuniCg8uhGrSXchH0Ysodku', CURRENT_DATE),
  ('carla@example.com', 'carla', '$2y$12$LE2e1OOAlzO5ykFMDpn3X.Z4G0N89myuniCg8uhGrSXchH0Ysodku', CURRENT_DATE);

-- 3) Perfis regulares (deixa notification_id a NULL para simplificar)
INSERT INTO regular_user (user_id, profile_pic, notification_id) VALUES
  (1, 'alice.png', NULL),
  (2, NULL,        NULL), -- trigger regular_user_default_pic irá aplicar default se configurado
  (3, 'carla.jpg', NULL);

-- 4) Admins
INSERT INTO admins (user_id) VALUES (1);

-- 5) Projetos
INSERT INTO project (name, description, is_archived, created_at, notification_id) VALUES
  ('Orion',  'Internal task manager revamp', FALSE, CURRENT_DATE, NULL),
  ('Apollo', 'Mobile companion app',         FALSE, CURRENT_DATE, NULL);

-- 6) Grupos de tarefas e listas
INSERT INTO task_group (name, description, label) VALUES
  ('General', 'Grupo por omissão', 'general');

INSERT INTO task_list (name, description, task_group_id) VALUES
  ('Backlog', 'Itens por fazer', 1),
  ('Sprint',  'Em curso',        1);

-- 7) Relações utilizador-projeto
INSERT INTO related_to (user_id, project_id, user_role, is_favorite) VALUES
  (1, 1, 'coordinator', TRUE),
  (2, 1, 'normal',      FALSE),
  (3, 2, 'coordinator', TRUE);

-- 8) Etiquetas
INSERT INTO tag (name) VALUES ('backend'), ('frontend'), ('mobile'), ('urgent');

INSERT INTO has_tags (tag_id, project_id) VALUES
  (1, 1), (2, 1), (3, 2);

-- 9) Convites
INSERT INTO invitation (sender_id, receiver_id, project_id, is_accepted) VALUES
  (1, 2, 1, TRUE),
  (3, 2, 2, FALSE);

-- 10) Tarefas (usar enums conforme definidos: task_status, task_priority, task_effort)
INSERT INTO task
  (name, description, status, priority, effort, nr_comment, created_at, completed_at, due_at,
   project_id, task_list_id, task_responsible_id, assignee_id, notification_id)
VALUES
  ('Design DB indexes', 'Rever e otimizar índices', 'InProgress', 'High',   'Medium', 0,
    CURRENT_DATE, CURRENT_DATE, CURRENT_DATE, 1, 2, 1, 2, NULL),
  ('Implement login',   'OAuth2 com PKCE',         'Untouched',  'Urgent', 'High',   0,
    CURRENT_DATE, CURRENT_DATE, CURRENT_DATE, 1, 1, 1, 2, NULL),
  ('React shell',       'Navegação e layout',      'InProgress', 'Medium', 'Medium', 0,
    CURRENT_DATE, CURRENT_DATE, CURRENT_DATE, 2, 2, 3, 3, NULL),
  ('CI pipeline',       'Tests & coverage',        'Done',       'Low',    'Low',    0,
    CURRENT_DATE, CURRENT_DATE, CURRENT_DATE, 2, 1, 3, 3, NULL);

-- 11) Threads e comentários
INSERT INTO thread (message_, likes, created_at, task_id, user_id) VALUES
  ('Analisar EXPLAIN plans.', 0, CURRENT_DATE, 1, 1),
  ('Precisamos de social login?', 0, CURRENT_DATE, 2, 2),
  ('Header apertado em mobile.', 0, CURRENT_DATE, 3, 3);

INSERT INTO commentary (message_, created_at, thread_id, user_id, taskId_id) VALUES
  ('Vou comparar B-tree vs GIN.', CURRENT_DATE, 1, 2, 1),
  ('Sim, Google + Apple.',        CURRENT_DATE, 2, 1, 2),
  ('Experimentar grelha 12 col.', CURRENT_DATE, 3, 2, 3);

-- 12) Likes (1 like válido para acionar triggers de contagem)
INSERT INTO like_thread (user_id, thread_id, liked_at, notification_id) VALUES
  (2, 1, CURRENT_DATE, NULL);

COMMIT;

-- Fim
