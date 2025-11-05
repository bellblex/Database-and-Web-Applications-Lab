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
  ('alice@example.com', 'alice', 'hashed_pw_alice', CURRENT_DATE),
  ('bruno@example.com', 'bruno', 'hashed_pw_bruno', CURRENT_DATE),
  ('carla@example.com', 'carla', 'hashed_pw_carla', CURRENT_DATE);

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
