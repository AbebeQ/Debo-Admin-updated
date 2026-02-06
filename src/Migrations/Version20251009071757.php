<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251009071757 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE address_group (id INT AUTO_INCREMENT NOT NULL, leader_id INT NOT NULL, name LONGTEXT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', indexer LONGTEXT DEFAULT NULL, INDEX IDX_5A6533E573154ED4 (leader_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE address_group_user (address_group_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_DC5405A7DB27C6 (address_group_id), INDEX IDX_DC5405A7A76ED395 (user_id), PRIMARY KEY(address_group_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_keys (id INT AUTO_INCREMENT NOT NULL, client_id LONGTEXT NOT NULL, client_secret LONGTEXT NOT NULL, created_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE caller_id (id INT AUTO_INCREMENT NOT NULL, room_id INT NOT NULL, user_id INT NOT NULL, caller_session_id INT DEFAULT NULL, caller_id LONGTEXT NOT NULL, created_at DATETIME NOT NULL, INDEX IDX_A5626C5254177093 (room_id), INDEX IDX_A5626C52A76ED395 (user_id), UNIQUE INDEX UNIQ_A5626C526D04C84F (caller_session_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE caller_room (id INT AUTO_INCREMENT NOT NULL, room_id INT NOT NULL, caller_id LONGTEXT NOT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_D77BF0CA54177093 (room_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE caller_session (id INT AUTO_INCREMENT NOT NULL, lobby_waiting_user_id INT DEFAULT NULL, session_id LONGTEXT NOT NULL, created_at DATETIME NOT NULL, auth_ok TINYINT(1) NOT NULL, caller_id LONGTEXT DEFAULT NULL, show_name LONGTEXT DEFAULT NULL, caller_id_verified TINYINT(1) NOT NULL, force_finish TINYINT(1) DEFAULT NULL, message_uid VARCHAR(255) DEFAULT NULL, message_text VARCHAR(3000) DEFAULT NULL, UNIQUE INDEX UNIQ_AD413A3FB03FB6FB (lobby_waiting_user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE callout_session (id INT AUTO_INCREMENT NOT NULL, room_id INT NOT NULL, user_id INT NOT NULL, invited_from_id INT NOT NULL, created_at DATETIME NOT NULL, uid LONGTEXT NOT NULL, state INT NOT NULL, left_retries INT NOT NULL, INDEX IDX_937E553554177093 (room_id), INDEX IDX_937E5535A76ED395 (user_id), INDEX IDX_937E55351A2DA7F0 (invited_from_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE cron_job (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(191) NOT NULL, command VARCHAR(1024) NOT NULL, schedule VARCHAR(191) NOT NULL, description VARCHAR(191) NOT NULL, enabled TINYINT(1) NOT NULL, UNIQUE INDEX un_name (name), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE cron_report (id INT AUTO_INCREMENT NOT NULL, job_id INT DEFAULT NULL, run_at DATETIME NOT NULL, run_time DOUBLE PRECISION NOT NULL, exit_code INT NOT NULL, output LONGTEXT NOT NULL, error LONGTEXT NOT NULL, INDEX IDX_B6C6A7F5BE04EA9 (job_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE deputy (id INT AUTO_INCREMENT NOT NULL, deputy_id INT NOT NULL, manager_id INT NOT NULL, is_from_ldap TINYINT(1) DEFAULT NULL, created_at DATETIME NOT NULL, INDEX IDX_28FA6B9F4B6F93BB (deputy_id), INDEX IDX_28FA6B9F783E3463 (manager_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE documents (id INT AUTO_INCREMENT NOT NULL, document_file_name VARCHAR(255) DEFAULT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE fos_user (id INT AUTO_INCREMENT NOT NULL, my_own_room_server_id INT DEFAULT NULL, profile_picture_id INT DEFAULT NULL, email LONGTEXT NOT NULL, keycloak_id LONGTEXT DEFAULT NULL, created_at DATETIME DEFAULT NULL, username LONGTEXT DEFAULT NULL, last_login DATETIME DEFAULT NULL, first_name LONGTEXT DEFAULT NULL, last_name LONGTEXT DEFAULT NULL, register_id LONGTEXT DEFAULT NULL, keycloakGroup LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', uid LONGTEXT DEFAULT NULL, own_room_uid LONGTEXT DEFAULT NULL, time_zone VARCHAR(255) DEFAULT NULL, spezial_properties LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', indexer LONGTEXT DEFAULT NULL, second_email LONGTEXT DEFAULT NULL, updated_at DATETIME DEFAULT NULL, online_status INT DEFAULT NULL, accept_terms_and_conditions TINYINT(1) DEFAULT NULL, INDEX IDX_957A64796341294B (my_own_room_server_id), UNIQUE INDEX UNIQ_957A6479292E8AE2 (profile_picture_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user_user (user_source INT NOT NULL, user_target INT NOT NULL, INDEX IDX_F7129A803AD8644E (user_source), INDEX IDX_F7129A80233D34C1 (user_target), PRIMARY KEY(user_source, user_target)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user_rooms (user_id INT NOT NULL, rooms_id INT NOT NULL, INDEX IDX_9E63E1CEA76ED395 (user_id), INDEX IDX_9E63E1CE8E2368AB (rooms_id), PRIMARY KEY(user_id, rooms_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE addressbook_favorites (user_source INT NOT NULL, user_target INT NOT NULL, INDEX IDX_D3FE5EA53AD8644E (user_source), INDEX IDX_D3FE5EA5233D34C1 (user_target), PRIMARY KEY(user_source, user_target)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE keycloak_groups_to_servers (id INT AUTO_INCREMENT NOT NULL, server_id INT NOT NULL, keycloak_group LONGTEXT NOT NULL, INDEX IDX_A15849ED1844E6B7 (server_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE ldap_user_properties (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, ldap_host LONGTEXT NOT NULL, ldap_dn LONGTEXT NOT NULL, rdn LONGTEXT DEFAULT NULL, ldap_number LONGTEXT NOT NULL, UNIQUE INDEX UNIQ_ACEA2AF5A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE license (id INT AUTO_INCREMENT NOT NULL, license_key LONGTEXT NOT NULL, license LONGTEXT NOT NULL, valid_until DATETIME NOT NULL, url LONGTEXT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE lobby_waitung_user (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, room_id INT NOT NULL, caller_session_id INT DEFAULT NULL, created_at DATETIME NOT NULL, uid LONGTEXT NOT NULL, type VARCHAR(5) NOT NULL, show_name LONGTEXT NOT NULL, close_browser TINYINT(1) DEFAULT NULL, websocket_ready TINYINT(1) DEFAULT NULL, INDEX IDX_6ABDB21AA76ED395 (user_id), INDEX IDX_6ABDB21A54177093 (room_id), UNIQUE INDEX UNIQ_6ABDB21A6D04C84F (caller_session_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE log (id INT AUTO_INCREMENT NOT NULL, room_id INT DEFAULT NULL, user_id INT DEFAULT NULL, created_at DATETIME NOT NULL, user_name LONGTEXT NOT NULL, message LONGTEXT NOT NULL, INDEX IDX_8F3F68C554177093 (room_id), INDEX IDX_8F3F68C5A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE notification (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, title LONGTEXT NOT NULL, text LONGTEXT NOT NULL, created_at DATETIME NOT NULL, url LONGTEXT DEFAULT NULL, INDEX IDX_BF5476CAA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE predefined_lobby_messages (id INT AUTO_INCREMENT NOT NULL, text LONGTEXT NOT NULL, priority INT NOT NULL, active TINYINT(1) DEFAULT NULL, created_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `repeat` (id INT AUTO_INCREMENT NOT NULL, prototyp_id INT DEFAULT NULL, repetation INT DEFAULT NULL, repeat_until DATETIME DEFAULT NULL, weekday LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\', weeks INT DEFAULT NULL, months INT DEFAULT NULL, days INT DEFAULT NULL, repeat_type INT NOT NULL, repeater_days INT DEFAULT NULL, repeater_weeks INT DEFAULT NULL, repeat_montly INT DEFAULT NULL, repeat_yearly INT DEFAULT NULL, start_date DATETIME NOT NULL, repat_month_relativ_number INT DEFAULT NULL, repat_month_relativ_weekday INT DEFAULT NULL, repeat_yearly_relative_number INT DEFAULT NULL, repeat_yearly_relative_month INT DEFAULT NULL, repeat_yearly_relative_weekday INT DEFAULT NULL, repeat_monthly_relative_how_often INT DEFAULT NULL, repeat_yearly_relative_how_often INT DEFAULT NULL, uid LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_A857B3C027692A7E (prototyp_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE repeat_user (repeat_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_3949A129CD096AF4 (repeat_id), INDEX IDX_3949A129A76ED395 (user_id), PRIMARY KEY(repeat_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE room_status (id INT AUTO_INCREMENT NOT NULL, room_id INT DEFAULT NULL, created TINYINT(1) NOT NULL, room_created_at DATETIME DEFAULT NULL, destroyed TINYINT(1) DEFAULT NULL, destroyed_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, debo_room_id LONGTEXT NOT NULL, INDEX IDX_3A4EA3DD54177093 (room_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE room_status_participant (id INT AUTO_INCREMENT NOT NULL, room_status_id INT NOT NULL, entered_room_at DATETIME NOT NULL, left_room_at DATETIME DEFAULT NULL, in_room TINYINT(1) NOT NULL, participant_id LONGTEXT NOT NULL, participant_name LONGTEXT NOT NULL, dominant_speaker_time INT DEFAULT NULL, INDEX IDX_18C24CFBF75EE0D4 (room_status_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE rooms (id INT AUTO_INCREMENT NOT NULL, server_id INT NOT NULL, moderator_id INT DEFAULT NULL, repeater_id INT DEFAULT NULL, tag_id INT DEFAULT NULL, creator_id INT DEFAULT NULL, name LONGTEXT NOT NULL, start DATETIME DEFAULT NULL, enddate DATETIME DEFAULT NULL, uid LONGTEXT NOT NULL, duration DOUBLE PRECISION NOT NULL, sequence INT NOT NULL, uid_real LONGTEXT DEFAULT NULL, only_registered_users TINYINT(1) NOT NULL, agenda LONGTEXT DEFAULT NULL, dissallow_screenshare_global TINYINT(1) DEFAULT NULL, dissallow_private_message TINYINT(1) DEFAULT NULL, public TINYINT(1) DEFAULT NULL, show_room_on_joinpage TINYINT(1) DEFAULT NULL, uid_participant LONGTEXT DEFAULT NULL, uid_moderator LONGTEXT DEFAULT NULL, max_participants INT DEFAULT NULL, schedule_meeting TINYINT(1) DEFAULT NULL, waitinglist TINYINT(1) DEFAULT NULL, repeater_removed TINYINT(1) DEFAULT NULL, persistant_room TINYINT(1) DEFAULT NULL, slug LONGTEXT DEFAULT NULL, total_open_rooms TINYINT(1) DEFAULT NULL, total_open_rooms_open_time INT DEFAULT NULL, time_zone VARCHAR(255) DEFAULT NULL, start_utc DATETIME DEFAULT NULL, end_date_utc DATETIME DEFAULT NULL, lobby TINYINT(1) DEFAULT NULL, start_timestamp INT DEFAULT NULL, end_timestamp INT DEFAULT NULL, host_url LONGTEXT DEFAULT NULL, secondary_name LONGTEXT DEFAULT NULL, allow_maybe_option TINYINT(1) NOT NULL, max_user INT DEFAULT NULL, INDEX IDX_7CA11A961844E6B7 (server_id), INDEX IDX_7CA11A96D0AFA354 (moderator_id), INDEX IDX_7CA11A9626397C6E (repeater_id), INDEX IDX_7CA11A96BAD26311 (tag_id), INDEX IDX_7CA11A9661220EA6 (creator_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE rooms_user (rooms_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_EA64C2B48E2368AB (rooms_id), INDEX IDX_EA64C2B4A76ED395 (user_id), PRIMARY KEY(rooms_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE prototype_users (rooms_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_EE6833D58E2368AB (rooms_id), INDEX IDX_EE6833D5A76ED395 (user_id), PRIMARY KEY(rooms_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE scheduling (id INT AUTO_INCREMENT NOT NULL, room_id INT NOT NULL, uid LONGTEXT NOT NULL, description LONGTEXT DEFAULT NULL, completed_email_sent TINYINT(1) DEFAULT NULL, INDEX IDX_FD931BF554177093 (room_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE scheduling_time (id INT AUTO_INCREMENT NOT NULL, scheduling_id INT NOT NULL, created_from_id INT DEFAULT NULL, time DATETIME NOT NULL, INDEX IDX_6B3A7EB4157E7D92 (scheduling_id), INDEX IDX_6B3A7EB43EA4CB4D (created_from_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE scheduling_time_user (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, schedule_time_id INT NOT NULL, accept INT DEFAULT NULL, INDEX IDX_11E40D03A76ED395 (user_id), INDEX IDX_11E40D03D380F18A (schedule_time_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE server (id INT AUTO_INCREMENT NOT NULL, administrator_id INT DEFAULT NULL, server_background_image_id INT DEFAULT NULL, url LONGTEXT NOT NULL, app_id LONGTEXT DEFAULT NULL, app_secret LONGTEXT DEFAULT NULL, logo_url LONGTEXT DEFAULT NULL, smtp_host LONGTEXT DEFAULT NULL, smtp_port INT DEFAULT NULL, smtp_password LONGTEXT DEFAULT NULL, smtp_username LONGTEXT DEFAULT NULL, smtp_encryption LONGTEXT DEFAULT NULL, smtp_email LONGTEXT DEFAULT NULL, smtp_sender_name LONGTEXT DEFAULT NULL, slug LONGTEXT NOT NULL, privacy_policy LONGTEXT DEFAULT NULL, license_key LONGTEXT DEFAULT NULL, api_key LONGTEXT DEFAULT NULL, static_background_color VARCHAR(7) DEFAULT NULL, show_static_background_color TINYINT(1) DEFAULT NULL, feature_enable_by_jwt TINYINT(1) DEFAULT NULL, server_email_header LONGTEXT DEFAULT NULL, server_email_body LONGTEXT DEFAULT NULL, jwt_moderator_position INT NOT NULL, server_name LONGTEXT NOT NULL, cors_header TINYINT(1) DEFAULT NULL, updated_at DATETIME DEFAULT NULL, jigasi_api_url LONGTEXT DEFAULT NULL, jigasi_number_url LONGTEXT DEFAULT NULL, jigasi_prosody_domain LONGTEXT DEFAULT NULL, star_url LONGTEXT DEFAULT NULL, star_server_id INT DEFAULT NULL, disallow_firefox TINYINT(1) DEFAULT NULL, enforce_e2e TINYINT(1) DEFAULT NULL, allow_ip LONGTEXT DEFAULT NULL, dynamic_branding_url VARCHAR(255) DEFAULT NULL, debo_event_sync_url VARCHAR(255) DEFAULT NULL, disable_filmstripe TINYINT(1) DEFAULT NULL, disable_etherpad TINYINT(1) DEFAULT NULL, disable_whiteboard TINYINT(1) DEFAULT NULL, disable_chat TINYINT(1) DEFAULT NULL, prefix_room_uid_with_hash TINYINT(1) DEFAULT NULL, INDEX IDX_5A6DD5F64B09E92C (administrator_id), UNIQUE INDEX UNIQ_5A6DD5F62C3C2138 (server_background_image_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE server_user (server_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_613A7A91844E6B7 (server_id), INDEX IDX_613A7A9A76ED395 (user_id), PRIMARY KEY(server_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE server_tag (server_id INT NOT NULL, tag_id INT NOT NULL, INDEX IDX_3D40BDD91844E6B7 (server_id), INDEX IDX_3D40BDD9BAD26311 (tag_id), PRIMARY KEY(server_id, tag_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE star (id INT AUTO_INCREMENT NOT NULL, server_id INT NOT NULL, star INT NOT NULL, comment LONGTEXT DEFAULT NULL, created_at DATETIME DEFAULT NULL, browser LONGTEXT DEFAULT NULL, os LONGTEXT DEFAULT NULL, INDEX IDX_C9DB5A141844E6B7 (server_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE subscriber (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, room_id INT NOT NULL, uid LONGTEXT NOT NULL, INDEX IDX_AD005B69A76ED395 (user_id), INDEX IDX_AD005B6954177093 (room_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tag (id INT AUTO_INCREMENT NOT NULL, title LONGTEXT NOT NULL, disabled TINYINT(1) NOT NULL, priority INT DEFAULT NULL, color LONGTEXT DEFAULT NULL, background_color LONGTEXT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE userRoomsAttributes (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, room_id INT NOT NULL, share_display TINYINT(1) DEFAULT NULL, moderator TINYINT(1) DEFAULT NULL, private_message TINYINT(1) DEFAULT NULL, lobby_moderator TINYINT(1) DEFAULT NULL, INDEX IDX_F98B4CE4A76ED395 (user_id), INDEX IDX_F98B4CE454177093 (room_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE waitinglist (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, room_id INT NOT NULL, created_at DATETIME NOT NULL, INDEX IDX_382FDA02A76ED395 (user_id), INDEX IDX_382FDA0254177093 (room_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE address_group ADD CONSTRAINT FK_5A6533E573154ED4 FOREIGN KEY (leader_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE address_group_user ADD CONSTRAINT FK_DC5405A7DB27C6 FOREIGN KEY (address_group_id) REFERENCES address_group (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE address_group_user ADD CONSTRAINT FK_DC5405A7A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE caller_id ADD CONSTRAINT FK_A5626C5254177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE caller_id ADD CONSTRAINT FK_A5626C52A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE caller_id ADD CONSTRAINT FK_A5626C526D04C84F FOREIGN KEY (caller_session_id) REFERENCES caller_session (id)');
        $this->addSql('ALTER TABLE caller_room ADD CONSTRAINT FK_D77BF0CA54177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE caller_session ADD CONSTRAINT FK_AD413A3FB03FB6FB FOREIGN KEY (lobby_waiting_user_id) REFERENCES lobby_waitung_user (id)');
        $this->addSql('ALTER TABLE callout_session ADD CONSTRAINT FK_937E553554177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE callout_session ADD CONSTRAINT FK_937E5535A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE callout_session ADD CONSTRAINT FK_937E55351A2DA7F0 FOREIGN KEY (invited_from_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE cron_report ADD CONSTRAINT FK_B6C6A7F5BE04EA9 FOREIGN KEY (job_id) REFERENCES cron_job (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE deputy ADD CONSTRAINT FK_28FA6B9F4B6F93BB FOREIGN KEY (deputy_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE deputy ADD CONSTRAINT FK_28FA6B9F783E3463 FOREIGN KEY (manager_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE fos_user ADD CONSTRAINT FK_957A64796341294B FOREIGN KEY (my_own_room_server_id) REFERENCES server (id)');
        $this->addSql('ALTER TABLE fos_user ADD CONSTRAINT FK_957A6479292E8AE2 FOREIGN KEY (profile_picture_id) REFERENCES documents (id)');
        $this->addSql('ALTER TABLE user_user ADD CONSTRAINT FK_F7129A803AD8644E FOREIGN KEY (user_source) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_user ADD CONSTRAINT FK_F7129A80233D34C1 FOREIGN KEY (user_target) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_rooms ADD CONSTRAINT FK_9E63E1CEA76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_rooms ADD CONSTRAINT FK_9E63E1CE8E2368AB FOREIGN KEY (rooms_id) REFERENCES rooms (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE addressbook_favorites ADD CONSTRAINT FK_D3FE5EA53AD8644E FOREIGN KEY (user_source) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE addressbook_favorites ADD CONSTRAINT FK_D3FE5EA5233D34C1 FOREIGN KEY (user_target) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE keycloak_groups_to_servers ADD CONSTRAINT FK_A15849ED1844E6B7 FOREIGN KEY (server_id) REFERENCES server (id)');
        $this->addSql('ALTER TABLE ldap_user_properties ADD CONSTRAINT FK_ACEA2AF5A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE lobby_waitung_user ADD CONSTRAINT FK_6ABDB21AA76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE lobby_waitung_user ADD CONSTRAINT FK_6ABDB21A54177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE lobby_waitung_user ADD CONSTRAINT FK_6ABDB21A6D04C84F FOREIGN KEY (caller_session_id) REFERENCES caller_session (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE log ADD CONSTRAINT FK_8F3F68C554177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE log ADD CONSTRAINT FK_8F3F68C5A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CAA76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE `repeat` ADD CONSTRAINT FK_A857B3C027692A7E FOREIGN KEY (prototyp_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE repeat_user ADD CONSTRAINT FK_3949A129CD096AF4 FOREIGN KEY (repeat_id) REFERENCES `repeat` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE repeat_user ADD CONSTRAINT FK_3949A129A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE room_status ADD CONSTRAINT FK_3A4EA3DD54177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE room_status_participant ADD CONSTRAINT FK_18C24CFBF75EE0D4 FOREIGN KEY (room_status_id) REFERENCES room_status (id)');
        $this->addSql('ALTER TABLE rooms ADD CONSTRAINT FK_7CA11A961844E6B7 FOREIGN KEY (server_id) REFERENCES server (id)');
        $this->addSql('ALTER TABLE rooms ADD CONSTRAINT FK_7CA11A96D0AFA354 FOREIGN KEY (moderator_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE rooms ADD CONSTRAINT FK_7CA11A9626397C6E FOREIGN KEY (repeater_id) REFERENCES `repeat` (id)');
        $this->addSql('ALTER TABLE rooms ADD CONSTRAINT FK_7CA11A96BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id)');
        $this->addSql('ALTER TABLE rooms ADD CONSTRAINT FK_7CA11A9661220EA6 FOREIGN KEY (creator_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE rooms_user ADD CONSTRAINT FK_EA64C2B48E2368AB FOREIGN KEY (rooms_id) REFERENCES rooms (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE rooms_user ADD CONSTRAINT FK_EA64C2B4A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE prototype_users ADD CONSTRAINT FK_EE6833D58E2368AB FOREIGN KEY (rooms_id) REFERENCES rooms (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE prototype_users ADD CONSTRAINT FK_EE6833D5A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE scheduling ADD CONSTRAINT FK_FD931BF554177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE scheduling_time ADD CONSTRAINT FK_6B3A7EB4157E7D92 FOREIGN KEY (scheduling_id) REFERENCES scheduling (id)');
        $this->addSql('ALTER TABLE scheduling_time ADD CONSTRAINT FK_6B3A7EB43EA4CB4D FOREIGN KEY (created_from_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE scheduling_time_user ADD CONSTRAINT FK_11E40D03A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE scheduling_time_user ADD CONSTRAINT FK_11E40D03D380F18A FOREIGN KEY (schedule_time_id) REFERENCES scheduling_time (id)');
        $this->addSql('ALTER TABLE server ADD CONSTRAINT FK_5A6DD5F64B09E92C FOREIGN KEY (administrator_id) REFERENCES fos_user (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE server ADD CONSTRAINT FK_5A6DD5F62C3C2138 FOREIGN KEY (server_background_image_id) REFERENCES documents (id)');
        $this->addSql('ALTER TABLE server_user ADD CONSTRAINT FK_613A7A91844E6B7 FOREIGN KEY (server_id) REFERENCES server (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE server_user ADD CONSTRAINT FK_613A7A9A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE server_tag ADD CONSTRAINT FK_3D40BDD91844E6B7 FOREIGN KEY (server_id) REFERENCES server (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE server_tag ADD CONSTRAINT FK_3D40BDD9BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE star ADD CONSTRAINT FK_C9DB5A141844E6B7 FOREIGN KEY (server_id) REFERENCES server (id)');
        $this->addSql('ALTER TABLE subscriber ADD CONSTRAINT FK_AD005B69A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE subscriber ADD CONSTRAINT FK_AD005B6954177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('ALTER TABLE userRoomsAttributes ADD CONSTRAINT FK_F98B4CE4A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE userRoomsAttributes ADD CONSTRAINT FK_F98B4CE454177093 FOREIGN KEY (room_id) REFERENCES rooms (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE waitinglist ADD CONSTRAINT FK_382FDA02A76ED395 FOREIGN KEY (user_id) REFERENCES fos_user (id)');
        $this->addSql('ALTER TABLE waitinglist ADD CONSTRAINT FK_382FDA0254177093 FOREIGN KEY (room_id) REFERENCES rooms (id)');
        $this->addSql('DROP TABLE student');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE student (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, age INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE address_group DROP FOREIGN KEY FK_5A6533E573154ED4');
        $this->addSql('ALTER TABLE address_group_user DROP FOREIGN KEY FK_DC5405A7DB27C6');
        $this->addSql('ALTER TABLE address_group_user DROP FOREIGN KEY FK_DC5405A7A76ED395');
        $this->addSql('ALTER TABLE caller_id DROP FOREIGN KEY FK_A5626C5254177093');
        $this->addSql('ALTER TABLE caller_id DROP FOREIGN KEY FK_A5626C52A76ED395');
        $this->addSql('ALTER TABLE caller_id DROP FOREIGN KEY FK_A5626C526D04C84F');
        $this->addSql('ALTER TABLE caller_room DROP FOREIGN KEY FK_D77BF0CA54177093');
        $this->addSql('ALTER TABLE caller_session DROP FOREIGN KEY FK_AD413A3FB03FB6FB');
        $this->addSql('ALTER TABLE callout_session DROP FOREIGN KEY FK_937E553554177093');
        $this->addSql('ALTER TABLE callout_session DROP FOREIGN KEY FK_937E5535A76ED395');
        $this->addSql('ALTER TABLE callout_session DROP FOREIGN KEY FK_937E55351A2DA7F0');
        $this->addSql('ALTER TABLE cron_report DROP FOREIGN KEY FK_B6C6A7F5BE04EA9');
        $this->addSql('ALTER TABLE deputy DROP FOREIGN KEY FK_28FA6B9F4B6F93BB');
        $this->addSql('ALTER TABLE deputy DROP FOREIGN KEY FK_28FA6B9F783E3463');
        $this->addSql('ALTER TABLE fos_user DROP FOREIGN KEY FK_957A64796341294B');
        $this->addSql('ALTER TABLE fos_user DROP FOREIGN KEY FK_957A6479292E8AE2');
        $this->addSql('ALTER TABLE user_user DROP FOREIGN KEY FK_F7129A803AD8644E');
        $this->addSql('ALTER TABLE user_user DROP FOREIGN KEY FK_F7129A80233D34C1');
        $this->addSql('ALTER TABLE user_rooms DROP FOREIGN KEY FK_9E63E1CEA76ED395');
        $this->addSql('ALTER TABLE user_rooms DROP FOREIGN KEY FK_9E63E1CE8E2368AB');
        $this->addSql('ALTER TABLE addressbook_favorites DROP FOREIGN KEY FK_D3FE5EA53AD8644E');
        $this->addSql('ALTER TABLE addressbook_favorites DROP FOREIGN KEY FK_D3FE5EA5233D34C1');
        $this->addSql('ALTER TABLE keycloak_groups_to_servers DROP FOREIGN KEY FK_A15849ED1844E6B7');
        $this->addSql('ALTER TABLE ldap_user_properties DROP FOREIGN KEY FK_ACEA2AF5A76ED395');
        $this->addSql('ALTER TABLE lobby_waitung_user DROP FOREIGN KEY FK_6ABDB21AA76ED395');
        $this->addSql('ALTER TABLE lobby_waitung_user DROP FOREIGN KEY FK_6ABDB21A54177093');
        $this->addSql('ALTER TABLE lobby_waitung_user DROP FOREIGN KEY FK_6ABDB21A6D04C84F');
        $this->addSql('ALTER TABLE log DROP FOREIGN KEY FK_8F3F68C554177093');
        $this->addSql('ALTER TABLE log DROP FOREIGN KEY FK_8F3F68C5A76ED395');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CAA76ED395');
        $this->addSql('ALTER TABLE `repeat` DROP FOREIGN KEY FK_A857B3C027692A7E');
        $this->addSql('ALTER TABLE repeat_user DROP FOREIGN KEY FK_3949A129CD096AF4');
        $this->addSql('ALTER TABLE repeat_user DROP FOREIGN KEY FK_3949A129A76ED395');
        $this->addSql('ALTER TABLE room_status DROP FOREIGN KEY FK_3A4EA3DD54177093');
        $this->addSql('ALTER TABLE room_status_participant DROP FOREIGN KEY FK_18C24CFBF75EE0D4');
        $this->addSql('ALTER TABLE rooms DROP FOREIGN KEY FK_7CA11A961844E6B7');
        $this->addSql('ALTER TABLE rooms DROP FOREIGN KEY FK_7CA11A96D0AFA354');
        $this->addSql('ALTER TABLE rooms DROP FOREIGN KEY FK_7CA11A9626397C6E');
        $this->addSql('ALTER TABLE rooms DROP FOREIGN KEY FK_7CA11A96BAD26311');
        $this->addSql('ALTER TABLE rooms DROP FOREIGN KEY FK_7CA11A9661220EA6');
        $this->addSql('ALTER TABLE rooms_user DROP FOREIGN KEY FK_EA64C2B48E2368AB');
        $this->addSql('ALTER TABLE rooms_user DROP FOREIGN KEY FK_EA64C2B4A76ED395');
        $this->addSql('ALTER TABLE prototype_users DROP FOREIGN KEY FK_EE6833D58E2368AB');
        $this->addSql('ALTER TABLE prototype_users DROP FOREIGN KEY FK_EE6833D5A76ED395');
        $this->addSql('ALTER TABLE scheduling DROP FOREIGN KEY FK_FD931BF554177093');
        $this->addSql('ALTER TABLE scheduling_time DROP FOREIGN KEY FK_6B3A7EB4157E7D92');
        $this->addSql('ALTER TABLE scheduling_time DROP FOREIGN KEY FK_6B3A7EB43EA4CB4D');
        $this->addSql('ALTER TABLE scheduling_time_user DROP FOREIGN KEY FK_11E40D03A76ED395');
        $this->addSql('ALTER TABLE scheduling_time_user DROP FOREIGN KEY FK_11E40D03D380F18A');
        $this->addSql('ALTER TABLE server DROP FOREIGN KEY FK_5A6DD5F64B09E92C');
        $this->addSql('ALTER TABLE server DROP FOREIGN KEY FK_5A6DD5F62C3C2138');
        $this->addSql('ALTER TABLE server_user DROP FOREIGN KEY FK_613A7A91844E6B7');
        $this->addSql('ALTER TABLE server_user DROP FOREIGN KEY FK_613A7A9A76ED395');
        $this->addSql('ALTER TABLE server_tag DROP FOREIGN KEY FK_3D40BDD91844E6B7');
        $this->addSql('ALTER TABLE server_tag DROP FOREIGN KEY FK_3D40BDD9BAD26311');
        $this->addSql('ALTER TABLE star DROP FOREIGN KEY FK_C9DB5A141844E6B7');
        $this->addSql('ALTER TABLE subscriber DROP FOREIGN KEY FK_AD005B69A76ED395');
        $this->addSql('ALTER TABLE subscriber DROP FOREIGN KEY FK_AD005B6954177093');
        $this->addSql('ALTER TABLE userRoomsAttributes DROP FOREIGN KEY FK_F98B4CE4A76ED395');
        $this->addSql('ALTER TABLE userRoomsAttributes DROP FOREIGN KEY FK_F98B4CE454177093');
        $this->addSql('ALTER TABLE waitinglist DROP FOREIGN KEY FK_382FDA02A76ED395');
        $this->addSql('ALTER TABLE waitinglist DROP FOREIGN KEY FK_382FDA0254177093');
        $this->addSql('DROP TABLE address_group');
        $this->addSql('DROP TABLE address_group_user');
        $this->addSql('DROP TABLE api_keys');
        $this->addSql('DROP TABLE caller_id');
        $this->addSql('DROP TABLE caller_room');
        $this->addSql('DROP TABLE caller_session');
        $this->addSql('DROP TABLE callout_session');
        $this->addSql('DROP TABLE cron_job');
        $this->addSql('DROP TABLE cron_report');
        $this->addSql('DROP TABLE deputy');
        $this->addSql('DROP TABLE documents');
        $this->addSql('DROP TABLE fos_user');
        $this->addSql('DROP TABLE user_user');
        $this->addSql('DROP TABLE user_rooms');
        $this->addSql('DROP TABLE addressbook_favorites');
        $this->addSql('DROP TABLE keycloak_groups_to_servers');
        $this->addSql('DROP TABLE ldap_user_properties');
        $this->addSql('DROP TABLE license');
        $this->addSql('DROP TABLE lobby_waitung_user');
        $this->addSql('DROP TABLE log');
        $this->addSql('DROP TABLE notification');
        $this->addSql('DROP TABLE predefined_lobby_messages');
        $this->addSql('DROP TABLE `repeat`');
        $this->addSql('DROP TABLE repeat_user');
        $this->addSql('DROP TABLE room_status');
        $this->addSql('DROP TABLE room_status_participant');
        $this->addSql('DROP TABLE rooms');
        $this->addSql('DROP TABLE rooms_user');
        $this->addSql('DROP TABLE prototype_users');
        $this->addSql('DROP TABLE scheduling');
        $this->addSql('DROP TABLE scheduling_time');
        $this->addSql('DROP TABLE scheduling_time_user');
        $this->addSql('DROP TABLE server');
        $this->addSql('DROP TABLE server_user');
        $this->addSql('DROP TABLE server_tag');
        $this->addSql('DROP TABLE star');
        $this->addSql('DROP TABLE subscriber');
        $this->addSql('DROP TABLE tag');
        $this->addSql('DROP TABLE userRoomsAttributes');
        $this->addSql('DROP TABLE waitinglist');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
