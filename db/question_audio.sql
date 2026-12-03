-- Sample lessons from a question: one row per narrated segment (intro, question part, hint, solution step, final answer...).
-- Each segment is produced separately (e.g. a HeyGen video), so a correction re-produces only that segment.
-- NOT in the DROP list of schema.sql: rebuilding the content (install.php?force=1) keeps the recordings.
-- No foreign key to questions, because the content tables are dropped and rebuilt on reinstall (question ids stay the same).
-- Created by install.php and, on a site installed before it, by user_tables() in inc/auth.php.

CREATE TABLE IF NOT EXISTS question_audio (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_id       INT UNSIGNED NOT NULL,                 -- questions.id (old code: questions.legacy_id)
  segment_type      ENUM('intro','question_part','hint','solution_step','final_answer','theory','summary','other') NOT NULL DEFAULT 'other',
  segment_ref_id    INT UNSIGNED NULL,                     -- id in question_parts / hints / solution_steps / theory_items
  seq               SMALLINT UNSIGNED NOT NULL DEFAULT 1,  -- playing order within the lesson
  lang              CHAR(2)      NOT NULL DEFAULT 'he',    -- content language: he / en / ar
  spoken_text       MEDIUMTEXT   NOT NULL,                 -- text as read aloud (formulas in words)
  subtitle_text     MEDIUMTEXT   NULL,                     -- on-screen caption, if different
  text_hash         CHAR(64)     NULL,                     -- SHA-256 of spoken_text when produced (if it differs, re-produce)
  engine            VARCHAR(100) NOT NULL,                 -- software that produced it: HeyGen, ElevenLabs, Azure TTS...
  engine_model      VARCHAR(100) NULL,
  voice_name        VARCHAR(100) NOT NULL,
  voice_id          VARCHAR(150) NULL,                     -- voice id in the software (HeyGen voice_id)
  voice_locale      VARCHAR(10)  NOT NULL DEFAULT 'he-IL', -- voice language and accent: he-IL, ar-SA, ar-EG, en-US...
  voice_gender      ENUM('female','male','other') NULL,
  presenter_name    VARCHAR(100) NULL,                     -- presenter (avatar) shown in the video
  presenter_id      VARCHAR(150) NULL,                     -- HeyGen avatar_id
  presenter_look_id VARCHAR(150) NULL,                     -- HeyGen look
  presenter_type    ENUM('stock','digital_twin','photo','none') NULL,
  background        VARCHAR(255) NULL,
  prompt            MEDIUMTEXT   NULL,                     -- prompt given to the software
  settings_json     TEXT         NULL,                     -- speed, pitch, etc. (JSON)
  external_job_id   VARCHAR(150) NULL,                     -- job / video id at the provider
  cost              DECIMAL(10,4) NULL,                    -- cost or credits used
  audio_file        VARCHAR(255) NULL,                     -- e.g. media/audio/q642/he_003.mp3
  audio_format      VARCHAR(10)  NULL,
  video_file        VARCHAR(255) NULL,                     -- e.g. media/video/q642/he_003.mp4
  duration_ms       INT UNSIGNED NULL,
  file_size         INT UNSIGNED NULL,
  version           SMALLINT UNSIGNED NOT NULL DEFAULT 1,  -- a new production of the same segment = new version
  status            ENUM('draft','generated','approved','rejected') NOT NULL DEFAULT 'draft',
  is_active         TINYINT(1)   NOT NULL DEFAULT 1,       -- the version played on the site
  is_reviewed       TINYINT(1)   NOT NULL DEFAULT 0,
  review_notes      TEXT         NULL,
  created_by        INT UNSIGNED NULL,                     -- users.id
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_qa_segment_version (question_id, lang, seq, version),
  KEY ix_qa_question (question_id, lang, is_active),
  KEY ix_qa_status (status),
  CONSTRAINT fk_qa_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
