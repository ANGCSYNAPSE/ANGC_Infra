-- Nivara Grand database for Hostinger, exported 2026-10-30 10:53 from the local database.
-- Import into the EMPTY database you created in hPanel (phpMyAdmin > Import). It replaces every table.


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `error_msg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `module` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `record_id` int DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=423 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 15:27:27'),(2,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 15:40:51'),(3,2,'Updated own profile : broker@nivaragrand.com',NULL,'profile',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 15:44:43'),(4,NULL,'Verification for Test <testinvestor@example.com> Email Sent','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 3:29:36 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <testinvestor@example.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 15:59:35 +0530\r\nFrom: &quot;GSIPL Group&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: testinvestor@example.com\r\nSubject: =?UTF-8?Q?Verify=20Your=20Email=20Address?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0ab0f27bcd4.23780660@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','email',NULL,'::1','curl/8.21.0','2026-10-15 15:59:40'),(6,NULL,'Verification for Aman <aman4kvision@gmail.com> Email Sent','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 3:31:41 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:01:40 +0530\r\nFrom: &quot;GSIPL Group&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Verify=20Your=20Email=20Address?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0ab8ceb1222.15350595@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','email',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:01:45'),(7,4,'New user registered: aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:01:45'),(8,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:02:32'),(9,2,'User logged out : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:08:39'),(10,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:09:07'),(11,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 3:43:09 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:13:08 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0ae3c73b9f3.08713739@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:13:12'),(12,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:14:36',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:14:36'),(13,NULL,'CRON: Auto rank upgrade | User ID: 4 | Rank: 22 → 23 | via project 2 volume 91000',NULL,'cron',4,'CRON','CLI/Cron','2026-10-15 16:14:36'),(14,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 2 users | Upgraded: 1 | Finished: 2026-10-15 16:14:36',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:14:36'),(15,4,'RoI code \"ROI18\" applied | buyer user_id=4',NULL,'payment',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:32:00'),(16,4,'RoI code \"ROI18\" redeemed | buyer user_id=4 | payment_id=2',NULL,'payment',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:32:34'),(17,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:02:35 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:32:34 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b2ca7698a5.20338332@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:32:39'),(18,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:33:00',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:33:00'),(19,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 2 users | Upgraded: 0 | Finished: 2026-10-15 16:33:00',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:33:00'),(20,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:07:01 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:37:00 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b3d4235ec9.04302369@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:37:05'),(21,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:37:27',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:37:27'),(22,NULL,'CRON: Auto rank upgrade | User ID: 2 | Rank: 23 → 24 | via project 3 volume 1635900',NULL,'cron',2,'CRON','CLI/Cron','2026-10-15 16:37:27'),(23,NULL,'CRON: Auto rank upgrade | User ID: 4 | Rank: 23 → 24 | via project 3 volume 1635900',NULL,'cron',4,'CRON','CLI/Cron','2026-10-15 16:37:27'),(24,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 2 users | Upgraded: 2 | Finished: 2026-10-15 16:37:27',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:37:27'),(25,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:13:04 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:43:03 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a=20Grand?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b53f5e1915.49632099@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:43:07'),(26,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:43:29',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:43:29'),(27,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 2 users | Upgraded: 0 | Finished: 2026-10-15 16:43:29',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:43:29'),(28,NULL,'Verification for Aman <amangsipl@gmail.com> Email Sent','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:14:35 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <amangsipl@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:44:34 +0530\r\nFrom: &quot;GSIPL Group&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: amangsipl@gmail.com\r\nSubject: =?UTF-8?Q?Verify=20Your=20Email=20Address?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b59a763448.99648796@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','email',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:44:38'),(29,5,'New user registered: amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:44:38'),(30,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:45:07'),(31,5,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:18:37 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <amangsipl@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:48:36 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: amangsipl@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b68c780177.61686552@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:48:41'),(32,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:49:28',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:49:28'),(33,NULL,'CRON: Auto rank upgrade | User ID: 5 | Rank: 22 → 23 | via project 2 volume 91000',NULL,'cron',5,'CRON','CLI/Cron','2026-10-15 16:49:28'),(34,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 1 | Finished: 2026-10-15 16:49:28',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:49:28'),(35,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 5:24:41 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 17:54:40 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0c6085874c4.74126771@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 17:54:46'),(36,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 17:55:47',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 17:55:47'),(37,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-15 17:55:47',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 17:55:47'),(38,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 10:52:04'),(39,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 10:59:07'),(40,4,'Added bank account: Axis Bank',NULL,'userbank',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:00:34'),(41,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:00:58'),(42,4,'Updated own profile : aman4kvision@gmail.com',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:03:23'),(43,1,'Refund request enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:04:18'),(44,1,'Notification Email Sent to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 10:34:20 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Fri, 16 Oct 2026 11:04:18 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?=E2=9C=93=20Refund=20requests=20enabled=20on=20your=20account?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad1b75a6ca054.97218266@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:04:24'),(45,5,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 16, 2026 12:41:42 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <amangsipl@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Fri, 16 Oct 2026 13:11:40 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: amangsipl@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a=20Grand?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad1d534a47303.54118313@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 13:11:45'),(46,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-16 13:12:41',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-16 13:12:41'),(47,NULL,'CRON: Auto rank upgrade | User ID: 5 | Rank: 23 → 24 | via project 2 volume 2110500',NULL,'cron',5,'CRON','CLI/Cron','2026-10-16 13:12:41'),(48,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 1 | Finished: 2026-10-16 13:12:41',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-16 13:12:41'),(49,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 15:56:34'),(50,5,'User logged out : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:16:58'),(51,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:20:06'),(52,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:20:09'),(53,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:31:03'),(54,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:32:39'),(55,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:35:55'),(56,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/2.42304.0 Chrome/152.0.7977.149 Safari/537.36 MSIX','2026-10-16 16:38:29'),(57,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:40:08'),(58,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:55:21'),(59,4,'User logged out : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 17:12:10'),(60,NULL,'Failed login attempt for: aman4kvision@gmail.com',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 17:12:27'),(61,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 17:12:32'),(62,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-16 18:23:13'),(63,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-16 18:26:43'),(64,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-16 18:28:20'),(65,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-16 18:33:37'),(66,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 11:15:59'),(67,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 11:17:23'),(68,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 11:20:00'),(69,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 11:20:20'),(70,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 12:45:55'),(71,2,'Payment Acknowledgement Email Sent Successfully to Broker User','220 smtp.blkprvdr.com SMTP Server ready October 17, 2026 12:17:25 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <broker@nivaragrand.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Sat, 17 Oct 2026 12:47:24 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: broker@nivaragrand.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad32104cd6254.81020614@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 12:47:31'),(72,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-17 12:47:59',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-17 12:47:59'),(73,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-17 12:47:59',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-17 12:47:59'),(74,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 14:20:12'),(75,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 14:20:44'),(76,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 14:20:47'),(77,NULL,'Failed login attempt for: aman4kvision@gmail.com',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 17:42:04'),(78,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 17:42:10'),(79,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 10:54:00'),(80,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 10:54:16'),(81,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 10:54:19'),(82,1,'Pay-with-income capability enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:16:23'),(83,1,'Pay-with-income capability disabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:16:29'),(84,1,'Pay-with-income capability enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:16:43'),(85,1,'Pay-with-income capability disabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:18:48'),(86,1,'Pay-with-income capability enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:18:51'),(87,1,'Pay-with-income capability disabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:18:56'),(88,1,'Delayed payment schedule granted for user #4 on NG-A00004 — 3 monthly instalments for 1,904,000.00',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:20:32'),(89,1,'Delayed payment schedule revoked for user #4 on NG-A00004',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:20:47'),(90,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','curl/8.21.0','2026-10-19 11:21:14'),(91,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-19 11:21:14'),(92,1,'Pay-with-income capability enabled for user #2',NULL,'profile',2,'::1','curl/8.21.0','2026-10-19 11:21:15'),(93,1,'Pay-with-income capability disabled for user #2',NULL,'profile',2,'::1','curl/8.21.0','2026-10-19 11:21:15'),(94,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:08:58'),(95,1,'Pay-with-income capability enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:14:30'),(96,1,'Pay-with-income capability disabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:14:37'),(97,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:36:20'),(98,1,'Notification Email Sent to Broker User','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 1:08:36 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <broker@nivaragrand.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 13:38:35 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: broker@nivaragrand.com\r\nSubject: =?UTF-8?Q?Payments?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5d0035a8b82.97067260@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:38:41'),(99,1,'Notification Email Sent to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 1:08:42 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 13:38:41 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Payments?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5d009627344.01206273@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:38:45'),(100,1,'Notification Email Sent to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 1:08:47 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <amangsipl@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 13:38:45 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: amangsipl@gmail.com\r\nSubject: =?UTF-8?Q?Payments?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5d00de97337.46740317@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:38:50'),(101,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 2:22:58 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 14:52:56 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5e170e539e3.38891734@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 14:53:02'),(102,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-19 14:53:24',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:53:24'),(103,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-19 14:53:24',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:53:24'),(104,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 2:25:18 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 14:55:17 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5e1fd0a3046.01427633@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 14:55:21'),(105,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-19 14:55:39',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:55:39'),(106,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-19 14:55:39',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:55:39'),(107,2,'Payment Acknowledgement Email Sent Successfully to Broker User','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 2:26:16 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <broker@nivaragrand.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 14:56:15 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: broker@nivaragrand.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a=20Grand?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5e237768829.41567543@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 14:56:20'),(108,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-19 14:56:38',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:56:38'),(109,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-19 14:56:38',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:56:38'),(110,1,'User:  2. Rank Manually Updated to 25 Successfully',NULL,'profile',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 14:56:48'),(111,4,'User logged out : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 15:25:53'),(112,NULL,'Failed login attempt for: admin@staging.local',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 15:26:01'),(113,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 15:26:17'),(114,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:01:54'),(115,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:03:22'),(116,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:03:25'),(117,NULL,'Failed login attempt for: nobody@example.com',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/2.42304.2 Chrome/152.0.7977.149 Safari/537.36 MSIX','2026-10-21 12:08:13'),(118,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::ffff:192.168.1.49','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:27:02'),(119,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:41:11'),(120,5,'Added bank account: Capital Small Finance Bank',NULL,'userbank',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:44:14'),(127,NULL,'API failed login for: x@y.com',NULL,'api-auth',NULL,'::1','curl/8.21.0','2026-10-21 13:05:30'),(128,4,'User logged out : aman4kvision@gmail.com',NULL,'auth',4,'::1','curl/8.21.0','2026-10-21 13:05:44'),(134,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::ffff:192.168.1.49','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 13:13:16'),(139,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 13:28:10'),(142,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 16:54:54'),(143,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 16:58:17'),(144,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 16:58:20'),(151,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 09:59:58'),(152,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 10:00:02'),(153,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 10:00:40'),(158,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 10:25:24'),(162,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 21, 2026 11:13:57 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.206.59 (122.179.206.59))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.206.59 (122.179.206.59))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 22 Oct 2026 11:43:57 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad9a9a5a85f90.76381679@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 11:44:02'),(163,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-22 11:49:19',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 11:49:19'),(164,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-22 11:49:19',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 11:49:19'),(176,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.3 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-22 13:53:22'),(182,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.3 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-22 15:39:07'),(192,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 22, 2026 3:35:26 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (223.177.176.27 (223.177.176.27))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (223.177.176.27 (223.177.176.27))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 22 Oct 2026 16:05:26 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad9e6ee078c79.70460464@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 16:05:30'),(193,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-22 16:06:03',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 16:06:03'),(194,NULL,'CRON ABORTED: rank:auto-upgrade — no ranks found.','RankModel::findAll() returned empty result.','cron',NULL,'CRON','CLI/Cron','2026-10-22 16:06:03'),(197,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 22, 2026 3:45:37 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (223.177.176.27 (223.177.176.27))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (223.177.176.27 (223.177.176.27))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 22 Oct 2026 16:15:36 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad9e950131516.91266410@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 16:15:41'),(198,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-22 16:16:13',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 16:16:13'),(199,NULL,'CRON: Auto rank upgrade | User ID: 4 | Rank: 24 → 25 | via project 2 volume 9743000',NULL,'cron',4,'CRON','CLI/Cron','2026-10-22 16:16:13'),(200,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 1 | Finished: 2026-10-22 16:16:13',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 16:16:13'),(201,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 10:35:35'),(202,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 10:36:03'),(203,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 10:36:23'),(204,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 10:36:28'),(205,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 10:38:33'),(211,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 11:02:24'),(215,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 11:14:36'),(219,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 11:17:54'),(222,5,'User logged out : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 11:24:18'),(223,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 11:24:24'),(226,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 25, 2026 11:24:55 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 26 Oct 2026 11:54:55 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6adef237e3ddc1.65421771@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 11:55:02'),(227,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-26 11:58:24',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-26 11:58:24'),(228,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-26 11:58:24',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-26 11:58:24'),(229,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 12:02:49'),(231,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 12:10:07'),(233,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 14:29:59'),(234,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 15:31:09'),(236,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 15:39:43'),(253,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:36:05'),(254,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:41:58'),(255,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:42:01'),(256,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 26, 2026 10:13:08 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Tue, 27 Oct 2026 10:43:08 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae032e472fbf3.55281060@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:43:14'),(257,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 26, 2026 10:13:15 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Tue, 27 Oct 2026 10:43:15 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae032eb091cc3.67821298@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:43:19'),(258,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-27 10:44:39',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 10:44:39'),(259,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-27 10:44:39',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 10:44:39'),(260,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-27 10:44:49',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 10:44:49'),(261,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-27 10:44:49',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 10:44:49'),(262,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-27 10:49:37'),(276,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 12:09:39'),(277,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 12:11:10'),(289,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-27 14:58:19'),(300,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 27, 2026 3:21:16 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Tue, 27 Oct 2026 15:51:15 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae07b1b716509.69206914@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 15:51:21'),(301,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-27 15:51:48',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 15:51:48'),(302,NULL,'CRON: Auto rank upgrade | User ID: 2 | Rank: 25 → 26 | via project 2 volume 11048500',NULL,'cron',2,'CRON','CLI/Cron','2026-10-27 15:51:48'),(303,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 1 | Finished: 2026-10-27 15:51:48',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 15:51:48'),(305,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-27 17:20:38'),(309,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 17:28:53'),(310,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 17:28:58'),(311,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 11:42:36'),(312,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 12:48:57'),(313,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 12:49:00'),(314,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:01:05'),(316,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:04:23'),(318,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:07:46'),(320,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:10:48'),(322,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:25:46'),(326,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 28, 2026 1:26:36 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Wed, 28 Oct 2026 13:56:36 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae1b1bc12a768.30910388@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 13:56:41'),(327,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-28 13:57:09',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-28 13:57:09'),(328,NULL,'CRON: Auto rank upgrade | User ID: 4 | Rank: 25 → 26 | via project 2 volume 11377000',NULL,'cron',4,'CRON','CLI/Cron','2026-10-28 13:57:09'),(329,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 4 users | Upgraded: 1 | Finished: 2026-10-28 13:57:09',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-28 13:57:09'),(330,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/4.29.0 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:57:12'),(332,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 28, 2026 1:28:32 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Wed, 28 Oct 2026 13:58:31 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae1b22fb6f639.31689840@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 13:58:36'),(333,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-28 13:59:20',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-28 13:59:20'),(334,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-28 13:59:20',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-28 13:59:20'),(335,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/4.29.0 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 14:24:59'),(337,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/4.29.0 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 16:50:01'),(339,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 16:50:21'),(340,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 16:50:25'),(379,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-29 10:36:28'),(380,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-29 10:36:31'),(381,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-29 11:57:01'),(382,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/4.29.0 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-29 11:57:08'),(386,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/4.29.0 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-29 12:31:12'),(398,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-29 14:57:41'),(399,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 29, 2026 3:28:58 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 2.0.0 Ready to start TLS\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 2.1.0 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 2.1.5 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 2.0.0 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 2.0.0 Message received\r\n<br><pre>quit: 221 2.0.0 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 29 Oct 2026 15:58:56 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae31fe8f07872.85682882@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-29 15:59:04'),(400,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/4.29.0 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-30 11:31:52'),(401,NULL,'Failed login attempt for: admin@gspil.com',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/4.29.0 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-30 11:32:12'),(402,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 11:32:52'),(403,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 11:34:58'),(404,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 11:35:22'),(405,1,'Created company user (Accounts A — Verify Payment Details): account@nivaragrand.com',NULL,'users',127,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 11:37:58'),(406,127,'Admin logged in : account@nivaragrand.com',NULL,'auth',127,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 11:38:45'),(407,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 11:46:07'),(408,5,'User logged out : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 12:13:25'),(409,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 12:15:48'),(410,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 12:38:54'),(411,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 12:39:02'),(412,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 14:40:55'),(413,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 14:49:17'),(414,NULL,'Failed login attempt for: admin@nivaragrand.com0',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 14:49:22'),(415,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 14:49:28'),(416,127,'User logged out : account@nivaragrand.com',NULL,'auth',127,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 14:49:39'),(417,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 14:49:51'),(418,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 15:16:56'),(419,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 15:27:22'),(420,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 30, 2026 3:08:50 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 2.0.0 Ready to start TLS\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 2.1.0 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 2.1.5 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 2.0.0 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 2.0.0 Message received\r\n<br><pre>quit: 221 2.0.0 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Fri, 30 Oct 2026 15:38:49 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae46cb1a39ee1.66374586@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-30 15:38:55'),(421,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-30 15:39:29',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-30 15:39:29'),(422,NULL,'CRON ABORTED: rank:auto-upgrade — no ranks found.','RankModel::findAll() returned empty result.','cron',NULL,'CRON','CLI/Cron','2026-10-30 15:39:29');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `addon_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addon_users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `main_user_id` int unsigned NOT NULL COMMENT 'FK → users.id (primary account holder)',
  `sponsor_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT 'Copied from main user sponsor_id (ref_code of sponsor)',
  `relation` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. Spouse, Son, Daughter, Father, Mother, Brother, Sister, Other',
  `first_name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `last_name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `email` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `mobile` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `date_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other','') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `city` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `state` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `pincode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `country` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IN',
  `aadhar` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `pancard` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `picture` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `aadharfimage` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `aadharbimage` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `panimage` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `verified` tinyint(1) NOT NULL DEFAULT '0',
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Internal admin notes',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `kyc_status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_started',
  `aadhaar_verified` tinyint(1) NOT NULL DEFAULT '0',
  `pan_verified` tinyint(1) NOT NULL DEFAULT '0',
  `bank_verified` tinyint(1) NOT NULL DEFAULT '0',
  `kyc_verified_at` datetime DEFAULT NULL,
  `kyc_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `kyc_ref` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_addon_aadhar` (`aadhar`),
  UNIQUE KEY `uq_addon_email` (`email`),
  UNIQUE KEY `uq_addon_mobile` (`mobile`),
  UNIQUE KEY `uq_addon_pancard` (`pancard`),
  KEY `idx_main_user` (`main_user_id`),
  KEY `idx_sponsor` (`sponsor_id`),
  KEY `idx_verified` (`verified`),
  KEY `idx_aadhar` (`aadhar`),
  KEY `idx_pancard` (`pancard`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `addon_users` WRITE;
/*!40000 ALTER TABLE `addon_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `addon_users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `address_line1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IN',
  `pincode` int DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `api_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_clients` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `client_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `api_key` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_key` (`api_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `api_clients` WRITE;
/*!40000 ALTER TABLE `api_clients` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_clients` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `banks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_banks_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `banks` WRITE;
/*!40000 ALTER TABLE `banks` DISABLE KEYS */;
INSERT INTO `banks` VALUES (1,'State Bank of India',1,'2026-07-10 15:56:05'),(2,'Bank of Baroda',1,'2026-07-10 15:56:05'),(3,'Bank of India',1,'2026-07-10 15:56:05'),(4,'Bank of Maharashtra',1,'2026-07-10 15:56:05'),(5,'Canara Bank',1,'2026-07-10 15:56:05'),(6,'Central Bank of India',1,'2026-07-10 15:56:05'),(7,'Indian Bank',1,'2026-07-10 15:56:05'),(8,'Indian Overseas Bank',1,'2026-07-10 15:56:05'),(9,'Punjab & Sind Bank',1,'2026-07-10 15:56:05'),(10,'Punjab National Bank',1,'2026-07-10 15:56:05'),(11,'UCO Bank',1,'2026-07-10 15:56:05'),(12,'Union Bank of India',1,'2026-07-10 15:56:05'),(13,'Axis Bank',1,'2026-07-10 15:56:05'),(14,'Bandhan Bank',1,'2026-07-10 15:56:05'),(15,'CSB Bank',1,'2026-07-10 15:56:05'),(16,'City Union Bank',1,'2026-07-10 15:56:05'),(17,'DCB Bank',1,'2026-07-10 15:56:05'),(18,'Dhanlaxmi Bank',1,'2026-07-10 15:56:05'),(19,'Federal Bank',1,'2026-07-10 15:56:05'),(20,'HDFC Bank',1,'2026-07-10 15:56:05'),(21,'ICICI Bank',1,'2026-07-10 15:56:05'),(22,'IDBI Bank',1,'2026-07-10 15:56:05'),(23,'IDFC FIRST Bank',1,'2026-07-10 15:56:05'),(24,'IndusInd Bank',1,'2026-07-10 15:56:05'),(25,'Jammu & Kashmir Bank',1,'2026-07-10 15:56:05'),(26,'Karnataka Bank',1,'2026-07-10 15:56:05'),(27,'Karur Vysya Bank',1,'2026-07-10 15:56:05'),(28,'Kotak Mahindra Bank',1,'2026-07-10 15:56:05'),(29,'Nainital Bank',1,'2026-07-10 15:56:05'),(30,'RBL Bank',1,'2026-07-10 15:56:05'),(31,'South Indian Bank',1,'2026-07-10 15:56:05'),(32,'Tamilnad Mercantile Bank',1,'2026-07-10 15:56:05'),(33,'YES Bank',1,'2026-07-10 15:56:05'),(34,'AU Small Finance Bank',1,'2026-07-10 15:56:05'),(35,'Capital Small Finance Bank',1,'2026-07-10 15:56:05'),(36,'ESAF Small Finance Bank',1,'2026-07-10 15:56:05'),(37,'Equitas Small Finance Bank',1,'2026-07-10 15:56:05'),(38,'Fincare Small Finance Bank',1,'2026-07-10 15:56:05'),(39,'Jana Small Finance Bank',1,'2026-07-10 15:56:05'),(40,'North East Small Finance Bank',1,'2026-07-10 15:56:05'),(41,'Shivalik Small Finance Bank',1,'2026-07-10 15:56:05'),(42,'Suryoday Small Finance Bank',1,'2026-07-10 15:56:05'),(43,'Ujjivan Small Finance Bank',1,'2026-07-10 15:56:05'),(44,'Unity Small Finance Bank',1,'2026-07-10 15:56:05'),(45,'Utkarsh Small Finance Bank',1,'2026-07-10 15:56:05'),(46,'Airtel Payments Bank',1,'2026-07-10 15:56:05'),(47,'Fino Payments Bank',1,'2026-07-10 15:56:05'),(48,'India Post Payments Bank',1,'2026-07-10 15:56:05'),(49,'Jio Payments Bank',1,'2026-07-10 15:56:05'),(50,'NSDL Payments Bank',1,'2026-07-10 15:56:05'),(51,'Paytm Payments Bank',1,'2026-07-10 15:56:05');
/*!40000 ALTER TABLE `banks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `heading` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `link_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1=Active, 0=Inactive',
  `display_order` int NOT NULL DEFAULT '0' COMMENT 'For ordering banners',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cn_adjustments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cn_adjustments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `credit_note_id` int NOT NULL COMMENT 'FK to credit_notes.id',
  `payment_id` int NOT NULL COMMENT 'FK to payments.id (the payment it was used against)',
  `adjusted_amount` decimal(15,2) NOT NULL COMMENT 'Amount of the credit note used for this specific payment',
  `adjusted_date` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_cn_adj_cn` (`credit_note_id`),
  KEY `fk_cn_adj_pay` (`payment_id`),
  CONSTRAINT `fk_cn_adj_cn` FOREIGN KEY (`credit_note_id`) REFERENCES `credit_notes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cn_adj_pay` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cn_adjustments` WRITE;
/*!40000 ALTER TABLE `cn_adjustments` DISABLE KEYS */;
/*!40000 ALTER TABLE `cn_adjustments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `commission_liens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commission_liens` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Upline member under lien',
  `refund_id` int unsigned DEFAULT NULL COMMENT 'FK -> refunds.id',
  `reversal_id` int unsigned DEFAULT NULL COMMENT 'FK -> commission_reversals.id',
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `income_type` enum('direct','passup','lifetime','reward') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lien_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount the member owes back',
  `recovered_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Recovered so far from future commission',
  `status` enum('locked','open','cleared','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'open',
  `placed_date` datetime DEFAULT NULL,
  `cleared_date` datetime DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cl_user` (`user_id`),
  KEY `idx_cl_status` (`status`),
  KEY `idx_cl_refund` (`refund_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `commission_liens` WRITE;
/*!40000 ALTER TABLE `commission_liens` DISABLE KEYS */;
/*!40000 ALTER TABLE `commission_liens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `commission_reversals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commission_reversals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `refund_id` int unsigned DEFAULT NULL COMMENT 'FK -> refunds.id',
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Sale whose commission is being reversed',
  `income_id` int unsigned DEFAULT NULL COMMENT 'Original incomes.id that was reversed',
  `payment_id` int DEFAULT NULL COMMENT 'Source payment (0/NULL for lifetime)',
  `upline_user_id` int NOT NULL COMMENT 'Member who had received the commission',
  `source_user_id` int DEFAULT NULL COMMENT 'Buyer whose sale generated the commission',
  `income_type` enum('direct','passup','lifetime','reward') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `original_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Original commission amount',
  `recovered_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Clawed back from available (un-withdrawn) balance',
  `lien_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Already-withdrawn portion placed under lien',
  `status` enum('reversed','partial','lien') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'reversed' COMMENT 'reversed = fully recovered; partial = some lien; lien = fully under lien',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cr_refund` (`refund_id`),
  KEY `idx_cr_sale` (`sale_id`),
  KEY `idx_cr_user` (`upline_user_id`),
  KEY `idx_cr_income` (`income_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `commission_reversals` WRITE;
/*!40000 ALTER TABLE `commission_reversals` DISABLE KEYS */;
/*!40000 ALTER TABLE `commission_reversals` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `company_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_addresses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int unsigned NOT NULL DEFAULT '1',
  `branch_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Main Branch',
  `address_type` enum('Corporate Address','Registered Address','Sales Office') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `state` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `zip_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `company_addresses_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company_settings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `company_addresses` WRITE;
/*!40000 ALTER TABLE `company_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `company_addresses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `company_bank_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_bank_accounts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `bank_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `branch_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `account_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ifsc_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `company_bank_accounts` WRITE;
/*!40000 ALTER TABLE `company_bank_accounts` DISABLE KEYS */;
INSERT INTO `company_bank_accounts` VALUES (1,'PUNB ','Gurugram','00000000002132','PUNB000905',1,'2026-10-15 16:14:22','2026-10-15 16:14:22');
/*!40000 ALTER TABLE `company_bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `company_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cin_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gst_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `state_code` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'GSIPL home GST state code (place of supply reference)',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `company_settings` WRITE;
/*!40000 ALTER TABLE `company_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `company_settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int NOT NULL,
  `ref_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` enum('fixed','percent') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Fixed amount or percentage discount',
  `value` decimal(10,2) NOT NULL COMMENT 'Discount amount or percentage',
  `min_purchase` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Minimum cart total required to use coupon',
  `usage_limit` int NOT NULL DEFAULT '0' COMMENT 'Max number of times this coupon can be used (0 for unlimited)',
  `times_used` int NOT NULL DEFAULT '0',
  `expires_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=Active, 0=Inactive',
  `is_bulk` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = pre-generated broker pool coupon, unassigned until redeemed',
  `created_by_user_id` int NOT NULL DEFAULT '0' COMMENT 'User id who issued this credit note; 0 = admin-created, >0 = user-created',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `project_id` int DEFAULT NULL COMMENT 'NULL = redeemable against any project',
  `assigned_broker_id` int NOT NULL DEFAULT '0' COMMENT 'Broker (users.id) this bulk batch is issued to; 0 = anonymous pool',
  `assigned_ref_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT 'Owner broker ref_code; redemption gated to registrants whose sponsor_id matches',
  `assigned_at` datetime DEFAULT NULL COMMENT 'When the batch was assigned to the broker',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_is_bulk` (`is_bulk`),
  KEY `idx_created_by_user_id` (`created_by_user_id`),
  KEY `idx_assigned_broker_id` (`assigned_broker_id`),
  KEY `idx_coupons_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `credit_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `credit_notes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `note_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Unique identifier for the credit note',
  `broker_id` int NOT NULL COMMENT 'FK to users.id (the broker receiving the credit)',
  `admin_id` int NOT NULL COMMENT 'FK to users.id (the admin who issued the note)',
  `amount` decimal(15,2) NOT NULL,
  `issue_date` datetime NOT NULL,
  `validity_days` int NOT NULL DEFAULT '30',
  `expiry_date` datetime GENERATED ALWAYS AS ((`issue_date` + interval `validity_days` day)) STORED,
  `status` enum('unadjusted','partially_adjusted','fully_adjusted','expired','invalid') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'unadjusted',
  `adjusted_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `adjustment_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'JSON or text recording payments adjusted against',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `note_number` (`note_number`),
  KEY `fk_cn_broker_id` (`broker_id`),
  KEY `fk_cn_admin_id` (`admin_id`),
  CONSTRAINT `fk_cn_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_cn_broker` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `credit_notes` WRITE;
/*!40000 ALTER TABLE `credit_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `credit_notes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `device_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `device_token` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `platform` enum('android','ios','web') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'android',
  `device_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `app_version` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_seen_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dt_token` (`device_token`(191)),
  KEY `idx_dt_user` (`user_id`),
  KEY `idx_dt_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `device_tokens` WRITE;
/*!40000 ALTER TABLE `device_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `device_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `income_adjustments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `income_adjustments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Buyer whose income settles the payment',
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Pending sale being settled',
  `project_id` int NOT NULL DEFAULT '0',
  `payment_id` int DEFAULT NULL COMMENT 'The financed top-up payments.id created on approval',
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Income amount applied to the payment',
  `income_ids` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'JSON: [{id, amount}] of the income rows consumed',
  `status` enum('pending','approved','rejected','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `source` enum('user','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user' COMMENT 'user = self-requested; admin = admin-initiated',
  `requested_by` int DEFAULT NULL COMMENT 'users.id who created the request',
  `approved_by` int DEFAULT NULL COMMENT 'admin users.id who approved/rejected',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `requested_at` datetime DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ia_user` (`user_id`),
  KEY `idx_ia_sale` (`sale_id`),
  KEY `idx_ia_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `income_adjustments` WRITE;
/*!40000 ALTER TABLE `income_adjustments` DISABLE KEYS */;
/*!40000 ALTER TABLE `income_adjustments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `incomes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `incomes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL COMMENT 'The ID of the user who received the income',
  `payment_id` int NOT NULL,
  `project_id` int unsigned DEFAULT NULL COMMENT 'The ID of the project related to the income (optional)',
  `income_type` enum('direct','passup','lifetime','reward','company') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `income_details` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci COMMENT 'Details for specific income types, e.g., for "reward" income',
  `income_amount` decimal(10,2) NOT NULL COMMENT 'The amount of income earned, using DECIMAL for precision',
  `amount_withdrawn` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('available','onhold','withdrawn','part_payment','duplicate','returned') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'available' COMMENT 'The status of the income for withdrawal',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp of record creation',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Timestamp of last update',
  `commission_percent` decimal(5,2) DEFAULT NULL COMMENT 'effective rate applied to this row; NULL for reward/lifetime',
  `rank_id` int DEFAULT NULL COMMENT 'earner rank at the time this was earned',
  PRIMARY KEY (`id`),
  KEY `idx_incomes_rate` (`income_type`,`commission_percent`)
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `incomes` WRITE;
/*!40000 ALTER TABLE `incomes` DISABLE KEYS */;
INSERT INTO `incomes` VALUES (67,2,42,50,'direct','{\"payment_id\":\"42\",\"source_user_id\":\"4\",\"rank_differential\":\"7.00%\"}',6370.00,0.00,'available','2026-10-30 10:09:29','2026-10-30 10:09:29',7.00,26),(68,0,42,50,'company','{\"payment_id\":\"42\",\"source_user_id\":\"4\",\"company_rate\":\"8%\",\"reason\":\"chain below ceiling\"}',7280.00,0.00,'available','2026-10-30 10:09:29','2026-10-30 10:09:29',8.00,NULL);
/*!40000 ALTER TABLE `incomes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `kyc_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kyc_verifications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'user | addon | userbank',
  `entity_id` int NOT NULL,
  `check_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'aadhaar | pan | bank | gst',
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending' COMMENT 'pending | success | failed',
  `driver` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'mock | <provider>',
  `request_ref` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'provider request/txn id',
  `message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `response_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_by` int NOT NULL DEFAULT '0' COMMENT 'user id who triggered',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kyc_entity` (`entity_type`,`entity_id`),
  KEY `idx_kyc_check` (`check_type`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `kyc_verifications` WRITE;
/*!40000 ALTER TABLE `kyc_verifications` DISABLE KEYS */;
INSERT INTO `kyc_verifications` VALUES (1,'user',2,'pan','success','mock','MOCKPAN-6cef436799','PAN verified.','{\"pan\":\"DCFPA8080T\",\"registered_name\":\"Broker User\",\"provider\":\"mock\"}',2,'2026-10-15 15:44:39'),(2,'user',2,'aadhaar','pending','mock','MOCKAADHAAR-01688e1b922e','OTP sent to the Aadhaar-linked mobile. (Mock OTP: 123456)','{\"aadhaar_last4\":\"3214\",\"provider\":\"mock\"}',2,'2026-10-15 15:44:40'),(3,'user',2,'aadhaar','pending','mock','MOCKAADHAAR-360cc8a1afa8','OTP sent to the Aadhaar-linked mobile. (Mock OTP: 123456)','{\"aadhaar_last4\":\"3214\",\"provider\":\"mock\"}',1,'2026-10-15 15:49:57'),(4,'user',2,'aadhaar','success','mock','MOCKAADHAAR-360cc8a1afa8','Aadhaar verified.','{\"ref\":\"MOCKAADHAAR-360cc8a1afa8\",\"provider\":\"mock\",\"care_of\":\"S\\/O Test\"}',1,'2026-10-15 15:50:06'),(5,'userbank',1,'bank','success','mock','MOCKBANK-e251c1008c','Bank account verified.','{\"account_last4\":\"6342\",\"ifsc\":\"AIRP0000001 \",\"holder\":\"Aman Sharma\",\"provider\":\"mock\"}',1,'2026-10-16 11:01:25'),(6,'user',4,'pan','success','mock','MOCKPAN-4db2685ea0','PAN verified.','{\"pan\":\"DCFPA4080K\",\"registered_name\":\"Aman Sharma\",\"provider\":\"mock\"}',4,'2026-10-16 11:02:57'),(7,'user',4,'aadhaar','pending','mock','MOCKAADHAAR-881d68e15002','OTP sent to the Aadhaar-linked mobile. (Mock OTP: 123456)','{\"aadhaar_last4\":\"4587\",\"provider\":\"mock\"}',4,'2026-10-16 11:02:59'),(8,'user',4,'aadhaar','success','mock','MOCKAADHAAR-881d68e15002','Aadhaar verified.','{\"ref\":\"MOCKAADHAAR-881d68e15002\",\"provider\":\"mock\",\"care_of\":\"S\\/O Test\"}',4,'2026-10-16 11:03:08'),(9,'userbank',2,'bank','success','mock','MOCKBANK-8c9a4becab','Bank account verified.','{\"account_last4\":\"4678\",\"ifsc\":\"CSFB-1452145\",\"holder\":\"Aman Sharma\",\"provider\":\"mock\"}',1,'2026-10-21 12:45:04');
/*!40000 ALTER TABLE `kyc_verifications` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-09-01-000000','App\\Database\\Migrations\\CreateApplicationSchema','default','App',1792057605,1),(2,'2026-09-07-122000','App\\Database\\Migrations\\AddProjectPlotMapSchema','default','App',1792057612,2),(3,'2026-09-07-153500','App\\Database\\Migrations\\AddBanksReferenceTable','default','App',1792057612,2),(4,'2026-09-07-160000','App\\Database\\Migrations\\NormalizeHybridFarmingProjectText','default','App',1792057612,2),(5,'2026-09-25-170000','App\\Database\\Migrations\\AddUserArchiveFields','default','App',1792057612,2),(6,'2026-10-10-120000','App\\Database\\Migrations\\AddUserBankDisableStatus','default','App',1792057612,2),(7,'2026-10-10-130000','App\\Database\\Migrations\\AddPaymentInvoiceSentStatus','default','App',1792057612,2),(8,'2026-10-10-150000','App\\Database\\Migrations\\AddDuePaymentChannels','default','App',1792057612,2),(9,'2026-10-15-100000','App\\Database\\Migrations\\CompleteNivaraGrandSchema','default','App',1792057612,2),(10,'2026-10-19-100000','App\\Database\\Migrations\\AddCanPayWithIncomeToUsers','default','App',1792409291,3),(11,'2026-10-19-120000','App\\Database\\Migrations\\AddKhasraToProjectPlots','default','App',1792409291,3),(12,'2026-10-19-130000','App\\Database\\Migrations\\AddHousingProjectType','default','App',1792410584,4),(13,'2026-10-19-140000','App\\Database\\Migrations\\AddHouseTypes','default','App',1792411100,5),(14,'2026-10-22-120000','App\\Database\\Migrations\\AddBothProjectType','default','App',1792652680,6),(15,'2026-10-22-130000','App\\Database\\Migrations\\AddHousingMilestonesAndDetails','default','App',1792656189,7),(16,'2026-10-22-140000','App\\Database\\Migrations\\AddHouseConstructionSummary','default','App',1792656642,8),(17,'2026-10-22-140000','App\\Database\\Migrations\\AddHouseCostModes','default','App',1792656836,9),(18,'2026-10-22-150000','App\\Database\\Migrations\\WidenHouseRates','default','App',1792657428,10),(19,'2026-10-22-160000','App\\Database\\Migrations\\AddHouseConstructionGst','default','App',1792658106,11),(20,'2026-10-22-170000','App\\Database\\Migrations\\AddPlotChargesAndStages','default','App',1792663534,12),(21,'2026-10-26-100000','App\\Database\\Migrations\\AddRequestDedup','default','App',1792995321,13),(22,'2026-10-26-110000','App\\Database\\Migrations\\AddHouseTypeBySale','default','App',1792996328,14),(24,'2026-10-27-100000','App\\Database\\Migrations\\AddPaymentPlanKind','default','App',1793093875,15),(25,'2026-10-28-100000','App\\Database\\Migrations\\AddPaymentPlotNo','default','App',1793175630,16),(26,'2026-10-28-110000','App\\Database\\Migrations\\AddProjectPropertyTypes','default','App',1793186613,17),(27,'2026-10-29-100000','App\\Database\\Migrations\\AddProjectPriceSlabs','default','App',1793260909,18),(28,'2026-10-30-100000','App\\Database\\Migrations\\AddPlotSheetFields','default','App',1793343471,19);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
INSERT INTO `modules` VALUES (1,'dashboard','Dashboard','Access to the main dashboard.','2025-07-27 16:07:34','2025-07-27 16:07:34'),(2,'users','User Management','Manage user accounts and details.','2025-07-27 16:07:34','2025-07-27 16:07:34'),(3,'roles','Role Management','Manage system roles.','2025-07-27 16:07:34','2025-07-27 16:07:34'),(4,'permissions','Permissions Management','Manage role-based module permissions.','2025-07-27 16:07:34','2025-07-27 16:07:34'),(5,'activity_logs','Activity Logs','View system activity logs.','2025-07-27 17:12:05','2025-07-27 17:12:05'),(6,'profile','My Profile','Manage personal user profile.','2025-07-27 17:12:05','2025-07-27 17:12:05'),(7,'userbank','My Bank Accounts','Manage user bank account details.','2025-07-28 10:21:04','2025-07-28 10:21:04'),(8,'property-manage','Manage Property','Manage Property details.','2025-07-28 10:21:04','2025-07-28 10:21:04'),(9,'settings','Set System Settings','Set System Settings like Maintenance Mode, Email Server, SMS settings etc.','2025-07-28 10:21:04','2025-07-28 10:21:04'),(10,'payment-manage','Manage Payments','Manage Payments - Verify User purchse payemts, verify and release user bonus','2025-07-28 10:21:04','2026-07-10 15:56:05'),(11,'user_ranks','User Rank Management','Manage User Rank - Create / Upgrade user Rank','2025-07-28 10:21:04','2026-07-10 15:56:05'),(12,'withdrawal','Withdrawal Management','Manage User Withdrawals','2025-07-28 10:21:04','2025-07-28 10:21:04'),(13,'admin','Admin Tools',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(14,'banner-manage','Banner Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(15,'coupon-manage','Coupons & Credit Notes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(16,'credit_note','Credit Notes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(17,'income-manage','Income Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(18,'project-manage','Project Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(19,'project_ranks','Project Ranks',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(20,'ranks','Ranks & Rewards',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(21,'registry','Registry Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(22,'roi-manage','RoI Codes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(23,'sale-manage','Sales Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(24,'team-manage','Team Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(25,'network','Network Tree',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(26,'project-access','Project Access','Grant or revoke member access to individual projects.','2026-08-14 12:15:31','2026-08-14 12:15:31'),(27,'user-lists','Member Lists','Create and maintain reusable lists of members.','2026-08-14 12:15:31','2026-08-14 12:15:31');
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notification_sends`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_sends` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_type` enum('single','group','all') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_param` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `severity` enum('info','success','warning','danger') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `link` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `send_email` tinyint(1) NOT NULL DEFAULT '1',
  `recipient_count` int NOT NULL DEFAULT '0',
  `email_count` int NOT NULL DEFAULT '0',
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notification_sends` WRITE;
/*!40000 ALTER TABLE `notification_sends` DISABLE KEYS */;
INSERT INTO `notification_sends` VALUES (1,'Payments','sdfh sgjh sgjs sfh asdg adfh afh adfh','all','','info',NULL,1,3,3,1,'2026-10-19 13:38:50');
/*!40000 ALTER TABLE `notification_sends` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kind` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual_admin',
  `severity` enum('info','success','warning','danger') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `link` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dedup_key` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_by` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `project_id` int DEFAULT NULL COMMENT 'project this notice concerns; NULL = company-wide',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_dedup` (`user_id`,`dedup_key`),
  KEY `idx_user_unread` (`user_id`,`read_at`),
  KEY `idx_kind` (`kind`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_notifications_project` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=133 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,'New Investor registered','Test Investor has registered. Review their details in Users.','user_registered','info','/users/list','user-registered-3','2026-10-16 12:28:35',3,'2026-10-15 15:59:35',NULL),(2,1,'New User Registered','New user Test Investor (testinvestor@example.com) registered and is pending verification.','user_registration','info','http://localhost:8080/users/list',NULL,'2026-10-16 12:28:35',0,'2026-10-15 15:59:40',NULL),(3,1,'New Investor registered','Aman Sharma has registered. Review their details in Users.','user_registered','info','/users/list','user-registered-4','2026-10-16 12:28:35',4,'2026-10-15 16:01:40',NULL),(4,1,'New User Registered','New user Aman Sharma (aman4kvision@gmail.com) registered and is pending verification.','user_registration','info','http://localhost:8080/users/list',NULL,'2026-10-16 12:28:35',0,'2026-10-15 16:01:45',NULL),(28,1,'New Investor registered','Aman Sharma has registered. Review their details in Users.','user_registered','info','/users/list','user-registered-5','2026-10-16 12:28:35',5,'2026-10-15 16:44:34',NULL),(29,1,'New User Registered','New user Aman Sharma (amangsipl@gmail.com) registered and is pending verification.','user_registration','info','http://localhost:8080/users/list',NULL,'2026-10-16 12:28:35',0,'2026-10-15 16:44:38',NULL),(41,4,'Refund requests enabled','Refund requests are now enabled on your account. You can raise one from Purchase History against any completed purchase.','refund_enabled','success','/properties/purchasehistory','refund-enabled-4-2026-10-16','2026-10-16 11:10:29',1,'2026-10-16 11:04:18',NULL),(53,2,'Payments','sdfh sgjh sgjs sfh asdg adfh afh adfh','manual_admin','info',NULL,NULL,'2026-10-19 13:39:03',1,'2026-10-19 13:38:35',NULL),(54,4,'Payments','sdfh sgjh sgjs sfh asdg adfh afh adfh','manual_admin','info',NULL,NULL,'2026-10-19 13:39:16',1,'2026-10-19 13:38:35',NULL),(55,5,'Payments','sdfh sgjh sgjs sfh asdg adfh afh adfh','manual_admin','info',NULL,NULL,'2026-10-26 11:19:41',1,'2026-10-19 13:38:35',NULL),(71,2,'Rank upgraded — Leader','Congratulations! You have been upgraded to the Leader rank.','rank_upgraded','success','http://localhost:8080/dashboard',NULL,'2026-10-19 15:03:37',1,'2026-10-19 14:56:48',NULL),(72,4,'Withdrawal request submitted','Your withdrawal request of ₹126,630.00 has been submitted and is pending review.','withdrawal','info','http://localhost:8080/withdrawals/pending#wd-1','withdrawal:1:submitted','2026-10-22 10:27:07',0,'2026-10-22 10:26:53',NULL),(73,1,'New withdrawal request','Aman Sharma requested a withdrawal of ₹126,630.00. Please review it.','withdrawal','warning','http://localhost:8080/withdrawals/pending','withdrawal:1:submitted:staff:1','2026-10-27 17:23:04',0,'2026-10-22 10:26:53',NULL),(74,1,'Withdrawal awaiting completion','Aman Sharma\'s withdrawal of ₹126,630.00 was approved and is ready to be completed.','withdrawal','warning','http://localhost:8080/withdrawals/approved','withdrawal:1:approved:staff:1','2026-10-27 17:23:04',0,'2026-10-22 10:27:33',NULL),(75,4,'Withdrawal approved','Your withdrawal request of ₹126,630.00 was approved and is being processed.','withdrawal','success','http://localhost:8080/withdrawals/approved#wd-1','withdrawal:1:processing','2026-10-22 10:30:30',0,'2026-10-22 10:27:33',NULL),(76,4,'Withdrawal completed','Your withdrawal of ₹124,097.40 has been transferred successfully. Transaction ID: 1434534654636.','withdrawal','success','http://localhost:8080/withdrawals/completed#wd-1','withdrawal:1:completed','2026-10-22 11:22:05',0,'2026-10-22 11:17:08',NULL),(127,1,'New payment to verify — NG-A00001','Aman Sharma (5359808518009765) paid ₹91,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-42-staff',NULL,4,'2026-10-30 15:38:49',50),(128,127,'New payment to verify — NG-A00001','Aman Sharma (5359808518009765) paid ₹91,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-42-staff',NULL,4,'2026-10-30 15:38:49',50),(129,4,'Payment received — NG-A00001','We have recorded your payment of ₹91,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-42','payment-submitted-42','2026-10-30 15:39:51',0,'2026-10-30 15:38:49',50),(130,1,'Payment awaiting bank confirmation — NG-A00001','Aman Sharma (5359808518009765)\'s payment of ₹91,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-42-staff',NULL,1,'2026-10-30 15:39:10',50),(131,4,'Payment details verified — NG-A00001','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-42','payment-details-verified-42','2026-10-30 15:39:51',1,'2026-10-30 15:39:10',50),(132,4,'Payment verified — NG-A00001','Your payment of ₹91,000 has been verified and 108 units are now booked in your name. Your account is active.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-42','payment-verified-42','2026-10-30 15:39:51',1,'2026-10-30 15:39:29',50);
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payment_default_units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_default_units` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `project_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `units` int NOT NULL,
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Reserved',
  `reason` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Sale Reversal',
  `reverted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pdu_sale_id` (`sale_id`),
  KEY `idx_pdu_project_id` (`project_id`),
  KEY `idx_pdu_customer_id` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payment_default_units` WRITE;
/*!40000 ALTER TABLE `payment_default_units` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_default_units` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payment_penalties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_penalties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sale_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_user` int NOT NULL,
  `project_id` int DEFAULT NULL,
  `plan` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'plan at the time of accrual',
  `accrual_date` date NOT NULL COMMENT 'the day this charge is for',
  `base_amount` decimal(14,2) NOT NULL COMMENT 'overdue principal, TDS excluded',
  `rate_percent` decimal(5,2) NOT NULL DEFAULT '1.00',
  `penalty_amount` decimal(14,2) NOT NULL COMMENT 'base * rate for this one day',
  `days_overdue` int NOT NULL COMMENT 'days past the plan window on this date',
  `status` enum('outstanding','waived','paid') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'outstanding',
  `waived_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `waived_by` int DEFAULT NULL,
  `waived_at` datetime DEFAULT NULL,
  `waive_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `paid_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_sale_day` (`sale_id`,`accrual_date`),
  KEY `idx_pen_user` (`id_user`),
  KEY `idx_pen_status` (`status`),
  KEY `idx_pen_sale` (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='late-payment penalty ledger; one row per sale per overdue day';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payment_penalties` WRITE;
/*!40000 ALTER TABLE `payment_penalties` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_penalties` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payment_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_plans` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `code` varchar(16) COLLATE utf8mb4_general_ci NOT NULL,
  `kind` varchar(10) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'plot',
  `version` int unsigned NOT NULL DEFAULT '1',
  `label` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `terms` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `eligibility` longtext COLLATE utf8mb4_general_ci,
  `display_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `superseded_by` int unsigned DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payment_plan_version` (`project_id`,`kind`,`code`,`version`),
  KEY `idx_payment_plan_active` (`project_id`,`is_active`),
  CONSTRAINT `fk_payment_plan_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=110 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payment_plans` WRITE;
/*!40000 ALTER TABLE `payment_plans` DISABLE KEYS */;
INSERT INTO `payment_plans` VALUES (103,50,'full','plot',1,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"member_choice\",\"min\":91000,\"max\":\"total_payable\"},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14'),(104,50,'part','plot',1,'Part Payment',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',1,1,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14'),(105,50,'emi','plot',1,'Company Instalments',NULL,'{\"code\":\"emi\",\"label\":\"Company Instalments\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"series\",\"count\":12,\"every\":\"month\",\"first_offset_days\":30},\"interest\":{\"type\":\"flat_annual\",\"rate\":0.12},\"admin_fee\":{\"type\":\"bracket_or_percent\",\"per_unit_upto\":{\"qty\":3,\"amount\":3000},\"percent_above\":0.02},\"discount_rule\":\"on_balance\",\"roi_multiplier\":0.6667,\"overdue_window_days\":365}','{\"min_qty\":1,\"max_qty\":null}',2,1,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14'),(106,50,'90day','plot',1,'90 Days Plan',NULL,'{\"code\":\"90day\",\"label\":\"90 Days Plan\",\"down_payment\":{\"type\":\"fixed\",\"amount\":91000},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":45,\"share\":0.5},{\"offset_days\":90,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":90}','{\"min_qty\":10,\"max_qty\":null}',3,1,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14'),(107,50,'full','housing',1,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"member_choice\",\"min\":91000,\"max\":\"total_payable\"},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,NULL,NULL,'2026-10-30 14:05:50','2026-10-30 14:05:50'),(108,50,'milestone','housing',1,'Milestone Plan',NULL,'{\"down_payment\":{\"type\":\"fixed\",\"amount\":0},\"code\":\"milestone\",\"label\":\"Milestone Plan\",\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',1,1,NULL,NULL,'2026-10-30 14:05:50','2026-10-30 14:05:50'),(109,50,'milestone','plot',1,'Staged Plan',NULL,'{\"down_payment\":{\"type\":\"fixed\",\"amount\":0},\"code\":\"milestone\",\"label\":\"Staged Plan\",\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',99,1,NULL,NULL,'2026-10-30 16:20:26','2026-10-30 16:20:26');
/*!40000 ALTER TABLE `payment_plans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payment_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_schedules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `instalment_no` int NOT NULL,
  `due_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `granted_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ps_user_sale` (`user_id`,`sale_id`),
  KEY `idx_ps_sale` (`sale_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payment_schedules` WRITE;
/*!40000 ALTER TABLE `payment_schedules` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_schedules` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `project_id` int NOT NULL DEFAULT '0',
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `broker_investor` enum('Broker','Investor') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sold_units` int NOT NULL DEFAULT '0',
  `plot_no` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `payment_date` datetime NOT NULL,
  `amount_billed` decimal(12,2) NOT NULL,
  `tds_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tds_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `amount_paid` decimal(12,2) NOT NULL,
  `balance` decimal(12,2) NOT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `plan` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Payment plan key: part | 90day | emi',
  `payment_pic` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Uploaded payment receipt from bank or UPI App',
  `transaction_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sponsor_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('New','AVerified','Approved','Part','Rejected','Pending','Abandoned','Reversed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `registry_status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 = registry not done, 1 = done. Same across all rows of a sale_id.',
  `is_coupon` tinyint NOT NULL DEFAULT '0' COMMENT '0 = No Coupon | 1 = Coupon Applied',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `coupon_applied_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Total amount adjusted using credit notes for this payment',
  `coupon_adjusted_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tds_status` enum('Pending','Submitted','Paid') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `tds_challan_no` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tds_challan_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tds_receipt_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tds_payment_date` date DEFAULT NULL,
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `roi_code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `roi_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `roi_discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `verified_a_by` int unsigned DEFAULT NULL COMMENT 'users.id of the AccountsA staff who verified payment details (Stage A)',
  `verified_a_at` datetime DEFAULT NULL COMMENT 'When Stage A (details) verification happened',
  `verified_b_by` int unsigned DEFAULT NULL COMMENT 'users.id of the AccountsB staff who confirmed bank receipt (Stage B)',
  `verified_b_at` datetime DEFAULT NULL COMMENT 'When Stage B (bank receipt) final approval happened',
  `bank_account_id` int unsigned DEFAULT NULL COMMENT 'company_bank_accounts.id the payment was reconciled against at Stage B',
  `invoice_sent_at` datetime DEFAULT NULL COMMENT 'When the official payment invoice/receipt email was sent',
  `sourced_by` int DEFAULT NULL COMMENT 'Team agent who sourced this sale (company still earns)',
  `request_token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'one-time idempotency key from the purchase form; NULL for paths that do not mint one',
  `plan_id` int unsigned DEFAULT NULL,
  `plan_terms` longtext COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_payments_request_token` (`request_token`),
  KEY `idx_sale_id` (`sale_id`),
  KEY `idx_user_balance` (`id_user`,`balance`),
  KEY `idx_plan` (`plan`),
  KEY `idx_payments_sourced_by` (`sourced_by`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (42,4,50,'NG-A00001','Investor',108,'149','2026-10-30 15:38:20',1722600.00,1.00,17226.00,91000.00,1631600.00,'Payment Gateway','part','uploads/pg_auto_confirmed.png','pay_Tu564vHOvTaMQf','4563168757758503','Part',0,0,'RZP_SUCCESS|orderId=order_Tu55vlUlHAStnx|paymentId=pay_Tu564vHOvTaMQf|signature=2434f1e2449a6ce46ceae9ed5000845f9cb4176627b819451cc4383134da7b4c','2026-10-30 10:08:20','2026-10-30 10:09:29',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,'',0.00,0.00,1,'2026-10-30 15:39:10',1,'2026-10-30 15:39:24',1,'2026-10-30 15:39:29',NULL,'2f404298554ba48460271f6622d0f6c5',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-30T15:38:20+05:30\"}');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `permission_audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_audit_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL DEFAULT '0',
  `module` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `action` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `decision` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `hits` int NOT NULL DEFAULT '1',
  `last_route` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_user_id` int DEFAULT NULL,
  `first_seen` datetime DEFAULT NULL,
  `last_seen` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_combo` (`role_id`,`module`,`action`)
) ENGINE=InnoDB AUTO_INCREMENT=9274 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `permission_audit_log` WRITE;
/*!40000 ALTER TABLE `permission_audit_log` DISABLE KEYS */;
INSERT INTO `permission_audit_log` VALUES (1,3,'dashboard','view','allow',4596,'/dashboard/duestate',4,'2026-10-15 15:24:17','2026-10-30 15:46:09'),(2,1,'dashboard','view','allow',317,'/dashboard',1,'2026-10-15 15:27:28','2026-10-30 16:20:29'),(3,1,'project-manage','view','allow',968,'/projects/show/50',1,'2026-10-15 15:27:34','2026-10-30 16:19:49'),(4,1,'settings','view','allow',191,'/settings/paymentplans',1,'2026-10-15 15:27:50','2026-10-30 16:20:26'),(5,1,'userbank','view','allow',6,'/settings/companysettings',1,'2026-10-15 15:27:54','2026-10-15 16:14:22'),(7,1,'ranks','view','allow',38,'/ranks',1,'2026-10-15 15:28:15','2026-10-30 13:41:32'),(8,1,'users','view','allow',114,'/users',96,'2026-10-15 15:28:22','2026-10-28 13:26:25'),(19,1,'team-manage','view','allow',21,'/team/usertreview/2',1,'2026-10-15 15:31:40','2026-10-30 15:00:15'),(24,3,'profile','view','allow',132,'/profile',4,'2026-10-15 15:40:56','2026-10-27 12:49:45'),(28,3,'users','view','would_deny',9,'/users/updateUser',73,'2026-10-15 15:41:42','2026-10-27 12:06:36'),(33,3,'property-manage','view','allow',1325,'/properties/plotgrid/50',4,'2026-10-15 15:44:43','2026-10-30 15:54:17'),(40,1,'profile','view','allow',32,'/profile',1,'2026-10-15 15:45:06','2026-10-26 11:15:14'),(58,3,'team-manage','view','would_deny',97,'/team/teamtree',4,'2026-10-15 16:01:14','2026-10-30 14:52:29'),(59,3,'network','view','would_deny',26,'/api/network/tree/4',4,'2026-10-15 16:01:14','2026-10-30 14:52:30'),(101,3,'payment-manage','view','would_deny',92,'/payments/pay-now/NG-A00001',4,'2026-10-15 16:12:41','2026-10-30 15:40:02'),(105,1,'payment-manage','view','allow',240,'/payments/bankconfirm',1,'2026-10-15 16:13:20','2026-10-30 15:39:30'),(196,1,'roi-manage','view','allow',11,'/payments/roi-codes',69,'2026-10-15 16:28:36','2026-10-27 11:27:14'),(549,3,'userbank','view','allow',633,'/userbank',2,'2026-10-16 10:59:18','2026-10-30 15:00:53'),(551,3,'income-manage','view','would_deny',128,'/income/directincome',2,'2026-10-16 10:59:59','2026-10-27 17:26:36'),(1464,3,'withdrawal','view','allow',126,'/withdrawals/completed',4,'2026-10-16 18:19:58','2026-10-27 11:06:13'),(1635,1,'income-manage','view','allow',14,'/income/adminpassupincome',96,'2026-10-16 18:35:01','2026-10-28 13:26:25'),(1665,1,'project-access','view','allow',47,'/projects/access',1,'2026-10-17 11:20:51','2026-10-30 16:18:46'),(1684,1,'user-lists','view','allow',3,'/userlists',69,'2026-10-17 11:21:39','2026-10-27 11:33:27'),(1691,1,'property-manage','view','allow',16,'/properties/getplots/1/200',126,'2026-10-17 11:22:14','2026-10-29 13:36:08'),(1695,1,'network','view','allow',7,'/api/network/tree/2',1,'2026-10-17 11:22:42','2026-10-30 15:00:16'),(1699,1,'withdrawal','view','allow',45,'/withdrawals',96,'2026-10-17 11:23:28','2026-10-28 13:26:25'),(2179,1,'banner-manage','view','allow',5,'/banners',1,'2026-10-19 13:38:03','2026-10-30 11:36:34'),(2182,1,'coupon-manage','view','allow',9,'/coupons',69,'2026-10-19 13:38:10','2026-10-27 11:32:10'),(2183,1,'admin','view','allow',8,'/admin/notifications',1,'2026-10-19 13:38:13','2026-10-30 13:41:35'),(2388,0,'dashboard','view','would_deny',1,'/dashboard',NULL,'2026-10-21 12:07:51','2026-10-21 12:07:51'),(2570,3,'userbank','create','allow',3,'/api/v1/userbank',4,'2026-10-21 13:12:20','2026-10-21 13:15:50'),(2573,1,'roles','view','allow',1,'/roles',6,'2026-10-21 13:12:30','2026-10-21 13:12:30'),(2574,1,'permissions','view','allow',1,'/permissions',6,'2026-10-21 13:12:32','2026-10-21 13:12:32'),(2575,1,'activity_logs','view','allow',1,'/activity-logs',6,'2026-10-21 13:12:34','2026-10-21 13:12:34'),(7081,3,'settings','view','would_deny',3,'/settings/paymentplans/preview',85,'2026-10-27 15:42:37','2026-10-27 15:43:07'),(8609,5,'dashboard','view','would_deny',2,'/dashboard',127,'2026-10-30 11:38:45','2026-10-30 11:38:59'),(8610,5,'payment-manage','view','allow',5,'/payments/received',127,'2026-10-30 11:38:49','2026-10-30 11:38:58');
/*!40000 ALTER TABLE `permission_audit_log` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'mobile',
  `abilities` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '*',
  `access_token` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `refresh_token` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `access_expires_at` datetime DEFAULT NULL,
  `refresh_expires_at` datetime DEFAULT NULL,
  `last_used_at` datetime DEFAULT NULL,
  `last_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_agent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pat_access` (`access_token`),
  UNIQUE KEY `uq_pat_refresh` (`refresh_token`),
  KEY `idx_pat_user` (`user_id`),
  KEY `idx_pat_revoked` (`revoked`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (1,4,'dev-test','*','280188f9cc5ecce4ee9fb816bd9a9a8ddeaac408076257cbd5f778fd5dd36b2b','2b37a89f44c9d0acbecdc93ab3b95e4284a68024ec4b52d24605492f83662645','2026-10-22 13:05:41','2026-11-20 13:05:41','2026-10-21 13:05:44','127.0.0.1',NULL,1,'2026-10-21 13:05:41','2026-10-21 13:05:44'),(2,4,'dev-browser','*','3662f9e2399f4a2dc70f689b4ddc1b8be414c2ec6793e74988659a7a6dad0233','0a32f9a1969a0dd68d23154281f1a963c42d2a3d1ae60eb0e05503eb9ea23abd','2026-10-22 13:09:08','2026-11-20 13:09:08','2026-10-21 13:09:53','127.0.0.1',NULL,1,'2026-10-21 13:09:08','2026-10-21 13:09:08'),(3,4,'dev-test','*','b10961d120ed877c8f8aaaff1de5957aa7093d964174b73032ad94174e320819','a6ac87d1ba3cfb7301a5130f180921f13f3f2aa618d8090eb0f5e1889d994dbf','2026-10-22 13:12:20','2026-11-20 13:12:20','2026-10-21 13:12:20','127.0.0.1',NULL,1,'2026-10-21 13:12:20','2026-10-21 13:12:20'),(4,4,'web-member','*','bdd563840dcba814916766a062df915a571cd948f365622e40646773b6391cb6','9712bc4b5d7ff5695496a96fba3f2c0fb68c485c1865d6a7b0ee127cc0feffb8','2026-10-22 13:13:16','2026-11-20 13:13:16','2026-10-21 13:39:38','::ffff:192.168.1.49','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36',0,'2026-10-21 13:13:16','2026-10-21 13:13:16'),(5,4,'dev-browser','*','b5675b777bda352e132dab65a646b3f3132e51e57107f1938c6cb99b8368081b','acf4197654c70ce3036b9b5c1fa3d0497fd4cfe3bde4d7deb02317f043d59533','2026-10-22 13:14:59','2026-11-20 13:14:59','2026-10-21 13:16:16','127.0.0.1',NULL,1,'2026-10-21 13:14:59','2026-10-21 13:14:59'),(6,4,'dev-browser','*','4527f8355d9d0a6bc15c70b95f00428ee05f0865a5ab0b353277d98627289493','cf1f53dd3b2c0dff7d291a8fdadf045f4e9365b93a248576abda0ede69bb7a37','2026-10-22 13:22:02','2026-11-20 13:22:02','2026-10-21 13:39:11','127.0.0.1',NULL,0,'2026-10-21 13:22:02','2026-10-21 13:22:02');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `price_tiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `price_tiers` (
  `id` int NOT NULL,
  `project_id` int NOT NULL,
  `tier_start_unit` int NOT NULL,
  `tier_end_unit` int NOT NULL,
  `cost_per_unit` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `price_tiers` WRITE;
/*!40000 ALTER TABLE `price_tiers` DISABLE KEYS */;
/*!40000 ALTER TABLE `price_tiers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_house_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_house_types` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `name` varchar(120) NOT NULL,
  `size_value` decimal(10,2) NOT NULL,
  `plot_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `building_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `floor_plan` varchar(255) DEFAULT NULL,
  `description` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `unit_config` varchar(255) DEFAULT NULL,
  `construction_area` varchar(255) DEFAULT NULL,
  `plot_dimensions` varchar(60) DEFAULT NULL,
  `rental_units` int unsigned DEFAULT NULL,
  `rent_min` decimal(12,2) DEFAULT NULL,
  `rent_max` decimal(12,2) DEFAULT NULL,
  `roi_note` varchar(255) DEFAULT NULL,
  `construction_rate` decimal(14,4) DEFAULT NULL,
  `gst_extra` tinyint(1) NOT NULL DEFAULT '0',
  `includes_text` varchar(160) DEFAULT NULL,
  `plot_cost_mode` varchar(10) NOT NULL DEFAULT 'fixed',
  `plot_rate` decimal(14,4) DEFAULT NULL,
  `building_cost_mode` varchar(10) NOT NULL DEFAULT 'fixed',
  `construction_sqft` decimal(12,2) DEFAULT NULL,
  `cost_note` varchar(120) DEFAULT NULL,
  `construction_gst_percent` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pht_project` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_house_types` WRITE;
/*!40000 ALTER TABLE `project_house_types` DISABLE KEYS */;
INSERT INTO `project_house_types` VALUES (50,50,'8 RK',100.00,1595000.00,4609100.00,NULL,NULL,'2026-10-30 14:04:14',NULL,NULL,NULL,NULL,NULL,NULL,NULL,2100.0000,0,NULL,'rate',15950.0000,'per_sqft',1860.00,'Construction rate + 18% GST',18.00),(51,50,'8 RK',149.21,2379900.00,5828212.00,NULL,NULL,'2026-10-30 14:56:59',NULL,NULL,NULL,NULL,NULL,NULL,NULL,2100.0000,0,NULL,'rate',15950.0000,'per_sqft',2775.31,'Construction rate + GST',NULL);
/*!40000 ALTER TABLE `project_house_types` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_khasra_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_khasra_details` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `khasra_no` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `total_units` int NOT NULL,
  `units_sold` int DEFAULT '0',
  `units_available` int GENERATED ALWAYS AS ((`total_units` - `units_sold`)) STORED,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_project_khasra` (`project_id`),
  CONSTRAINT `fk_project_khasra` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_khasra_details` WRITE;
/*!40000 ALTER TABLE `project_khasra_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_khasra_details` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_maps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_maps` (
  `project_id` int unsigned NOT NULL,
  `view_x` decimal(10,2) NOT NULL DEFAULT '0.00',
  `view_y` decimal(10,2) NOT NULL DEFAULT '0.00',
  `view_w` decimal(10,2) NOT NULL,
  `view_h` decimal(10,2) NOT NULL,
  `ft_per_unit` decimal(10,6) NOT NULL DEFAULT '1.000000' COMMENT 'drawing scale: feet per map unit',
  `base_svg` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'roads + site boundary linework (SVG path data)',
  `source_note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_maps` WRITE;
/*!40000 ALTER TABLE `project_maps` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_maps` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_milestones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_milestones` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `kind` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'housing',
  `stage_no` int unsigned NOT NULL,
  `label` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `percent` decimal(6,3) NOT NULL,
  `due_days` int unsigned NOT NULL DEFAULT '0',
  `timeline_label` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pm_project` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_milestones` WRITE;
/*!40000 ALTER TABLE `project_milestones` DISABLE KEYS */;
INSERT INTO `project_milestones` VALUES (93,50,'plot',1,'Earnest payment',10.000,0,'Day 1'),(94,50,'plot',2,'Payment at 30 days',30.000,30,'Within 30 days'),(95,50,'plot',3,'Payment at 60 days',30.000,60,'Within 60 days'),(96,50,'plot',4,'Payment at 90 days',30.000,90,'Within 90 days');
/*!40000 ALTER TABLE `project_milestones` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_plots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_plots` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `plot_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `plot_kind` enum('plot','shop') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'plot',
  `block` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `khasra_no` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `house_type_id` int unsigned DEFAULT NULL,
  `house_type_by_sale` tinyint(1) NOT NULL DEFAULT '0',
  `size_value` decimal(10,2) NOT NULL COMMENT 'Plot size in the project unit (e.g. sq. yards)',
  `width_ft` decimal(8,2) DEFAULT NULL,
  `length_ft` decimal(8,2) DEFAULT NULL,
  `remark` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `size_is_provisional` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = size derived from the drawing, not an official schedule',
  `facing` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_front_type` enum('plot','road','park','boundary_wall','open_space','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_front_ref` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'neighbour plot_no, or a label',
  `side_front_width_ft` decimal(6,2) DEFAULT NULL COMMENT 'road width in feet',
  `side_rear_type` enum('plot','road','park','boundary_wall','open_space','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_rear_ref` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_rear_width_ft` decimal(6,2) DEFAULT NULL,
  `side_left_type` enum('plot','road','park','boundary_wall','open_space','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_left_ref` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_left_width_ft` decimal(6,2) DEFAULT NULL,
  `side_right_type` enum('plot','road','park','boundary_wall','open_space','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_right_ref` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_right_width_ft` decimal(6,2) DEFAULT NULL,
  `sides_source` enum('derived','manual','mixed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'derived = from traced geometry',
  `is_corner` tinyint(1) NOT NULL DEFAULT '0',
  `map_poly` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'SVG polygon points in map units',
  `map_label_x` decimal(10,2) DEFAULT NULL,
  `map_label_y` decimal(10,2) DEFAULT NULL,
  `status` enum('available','held','booked','sold') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'available',
  `release_phase_id` int unsigned DEFAULT NULL COMMENT 'NULL = withheld from sale',
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Sale that booked/sold this plot',
  `user_id` int DEFAULT NULL COMMENT 'Owner once sold',
  `held_until` datetime DEFAULT NULL COMMENT 'Soft-hold expiry during checkout',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `plc_type` varchar(8) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'none',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_project_plot` (`project_id`,`plot_no`),
  KEY `idx_plots_project_status` (`project_id`,`status`),
  KEY `idx_plots_phase` (`release_phase_id`),
  KEY `idx_plots_front_type` (`project_id`,`side_front_type`)
) ENGINE=InnoDB AUTO_INCREMENT=1379 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_plots` WRITE;
/*!40000 ALTER TABLE `project_plots` DISABLE KEYS */;
INSERT INTO `project_plots` VALUES (858,50,'1','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'East','road',NULL,30.00,'plot','16',NULL,'boundary_wall',NULL,NULL,'plot','2',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(859,50,'2','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'East','road',NULL,30.00,'plot','15',NULL,'plot','1',NULL,'plot','3',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(860,50,'3','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'East','road',NULL,30.00,'plot','14',NULL,'plot','2',NULL,'plot','4',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(861,50,'4','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'East','road',NULL,30.00,'plot','13',NULL,'plot','3',NULL,'plot','5',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(862,50,'5','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'East','road',NULL,30.00,'plot','12',NULL,'plot','4',NULL,'plot','6',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(863,50,'6','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'East','road',NULL,30.00,'plot','11',NULL,'plot','5',NULL,'plot','7',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(864,50,'7','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'East','road',NULL,30.00,'plot','10',NULL,'plot','6',NULL,'plot','8',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(865,50,'8','plot','1',NULL,NULL,0,149.21,24.41,55.00,'Registry',0,'East','road',NULL,30.00,'plot','9',NULL,'plot','7',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(866,50,'9','plot','1',NULL,NULL,0,149.21,24.41,55.00,'Registry',0,'West','road',NULL,30.00,'plot','8',NULL,'road',NULL,30.00,'plot','10',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(867,50,'10','plot','1',NULL,NULL,0,149.21,24.41,55.00,'Registry',0,'West','road',NULL,30.00,'plot','7',NULL,'plot','9',NULL,'plot','11',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(868,50,'11','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'West','road',NULL,30.00,'plot','6',NULL,'plot','10',NULL,'plot','12',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(869,50,'12','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'West','road',NULL,30.00,'plot','5',NULL,'plot','11',NULL,'plot','13',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(870,50,'13','plot','1',NULL,NULL,0,149.21,24.41,55.00,'Registry',0,'West','road',NULL,30.00,'plot','4',NULL,'plot','12',NULL,'plot','14',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(871,50,'14','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'West','road',NULL,30.00,'plot','3',NULL,'plot','13',NULL,'plot','15',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(872,50,'15','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'West','road',NULL,30.00,'plot','2',NULL,'plot','14',NULL,'plot','16',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(873,50,'16','plot','1',NULL,NULL,0,149.21,24.41,55.00,NULL,0,'West','road',NULL,30.00,'plot','1',NULL,'plot','15',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(874,50,'17','plot','2',NULL,NULL,0,142.12,23.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','34',NULL,'boundary_wall',NULL,NULL,'plot','18',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(875,50,'18','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','33',NULL,'plot','17',NULL,'plot','19',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(876,50,'19','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','32',NULL,'plot','18',NULL,'plot','20',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(877,50,'20','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','31',NULL,'plot','19',NULL,'plot','21',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(878,50,'21','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','30',NULL,'plot','20',NULL,'plot','22',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(879,50,'22','plot','2',NULL,NULL,0,142.12,23.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','29',NULL,'plot','21',NULL,'plot','23',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(880,50,'23','plot','2',NULL,NULL,0,142.12,23.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','28',NULL,'plot','22',NULL,'plot','24',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(881,50,'24','plot','2',NULL,NULL,0,142.12,23.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','27',NULL,'plot','23',NULL,'plot','25',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(882,50,'25','plot','2',NULL,NULL,0,142.12,23.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','26',NULL,'plot','24',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(883,50,'26','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','25',NULL,'road',NULL,30.00,'plot','27',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(884,50,'27','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','24',NULL,'plot','26',NULL,'plot','28',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(885,50,'28','plot','2',NULL,NULL,0,142.12,23.25,55.00,'Registry',0,'West','road',NULL,30.00,'plot','23',NULL,'plot','27',NULL,'plot','29',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(886,50,'29','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','22',NULL,'plot','28',NULL,'plot','30',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(887,50,'30','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','21',NULL,'plot','29',NULL,'plot','31',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(888,50,'31','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','20',NULL,'plot','30',NULL,'plot','32',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(889,50,'32','plot','2',NULL,NULL,0,142.12,23.25,55.00,'Registry',0,'West','road',NULL,30.00,'plot','19',NULL,'plot','31',NULL,'plot','33',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(890,50,'33','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','18',NULL,'plot','32',NULL,'plot','34',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(891,50,'34','plot','2',NULL,NULL,0,142.12,23.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','17',NULL,'plot','33',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(892,50,'35','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'East','road',NULL,30.00,'plot','48',NULL,'boundary_wall',NULL,NULL,'plot','36',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(893,50,'36','plot','3',NULL,NULL,0,188.46,30.83,55.00,'Registry',0,'East','road',NULL,30.00,'plot','47',NULL,'plot','35',NULL,'plot','37',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(894,50,'37','plot','3',NULL,NULL,0,188.46,30.83,55.00,'Registry',0,'East','road',NULL,30.00,'plot','46',NULL,'plot','36',NULL,'plot','38',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(895,50,'38','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'East','road',NULL,30.00,'plot','45',NULL,'plot','37',NULL,'plot','39',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(896,50,'39','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'East','road',NULL,30.00,'plot','44',NULL,'plot','38',NULL,'plot','40',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(897,50,'40','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'East','road',NULL,30.00,'plot','43',NULL,'plot','39',NULL,'plot','41',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(898,50,'41','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'East','road',NULL,30.00,'plot','42',NULL,'plot','40',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(899,50,'42','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'West','road',NULL,30.00,'plot','41',NULL,'road',NULL,30.00,'plot','43',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(900,50,'43','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'West','road',NULL,30.00,'plot','40',NULL,'plot','42',NULL,'plot','44',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(901,50,'44','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'West','road',NULL,30.00,'plot','39',NULL,'plot','43',NULL,'plot','45',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(902,50,'45','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'West','road',NULL,30.00,'plot','38',NULL,'plot','44',NULL,'plot','46',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(903,50,'46','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'West','road',NULL,30.00,'plot','37',NULL,'plot','45',NULL,'plot','47',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(904,50,'47','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'West','road',NULL,30.00,'plot','36',NULL,'plot','46',NULL,'plot','48',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(905,50,'48','plot','3',NULL,NULL,0,188.46,30.83,55.00,NULL,0,'West','road',NULL,30.00,'plot','35',NULL,'plot','47',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(906,50,'49','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','64',NULL,'boundary_wall',NULL,NULL,'plot','50',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(907,50,'50','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','63',NULL,'plot','49',NULL,'plot','51',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(908,50,'51','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','62',NULL,'plot','50',NULL,'plot','52',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(909,50,'52','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','61',NULL,'plot','51',NULL,'plot','53',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(910,50,'53','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','60',NULL,'plot','52',NULL,'plot','54',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(911,50,'54','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','59',NULL,'plot','53',NULL,'plot','55',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(912,50,'55','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','58',NULL,'plot','54',NULL,'plot','56',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(913,50,'56','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','57',NULL,'plot','55',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(914,50,'57','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','56',NULL,'road',NULL,30.00,'plot','58',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(915,50,'58','plot','4',NULL,NULL,0,166.57,27.25,55.00,'Registry',0,'West','road',NULL,30.00,'plot','55',NULL,'plot','57',NULL,'plot','59',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(916,50,'59','plot','4',NULL,NULL,0,166.57,27.25,55.00,'Registry',0,'West','road',NULL,30.00,'plot','54',NULL,'plot','58',NULL,'plot','60',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(917,50,'60','plot','4',NULL,NULL,0,166.57,27.25,55.00,'Registry',0,'West','road',NULL,30.00,'plot','53',NULL,'plot','59',NULL,'plot','61',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(918,50,'61','plot','4',NULL,NULL,0,166.57,27.25,55.00,'Registry',0,'West','road',NULL,30.00,'plot','52',NULL,'plot','60',NULL,'plot','62',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(919,50,'62','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','51',NULL,'plot','61',NULL,'plot','63',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(920,50,'63','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','50',NULL,'plot','62',NULL,'plot','64',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(921,50,'64','plot','4',NULL,NULL,0,166.57,27.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','49',NULL,'plot','63',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(922,50,'65','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','98',NULL,'boundary_wall',NULL,NULL,'plot','66',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(923,50,'66','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'East','road',NULL,30.00,'plot','97',NULL,'plot','65',NULL,'plot','67',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(924,50,'67','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','96',NULL,'plot','66',NULL,'plot','68',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(925,50,'68','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'East','road',NULL,30.00,'plot','95',NULL,'plot','67',NULL,'plot','69',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(926,50,'69','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','94',NULL,'plot','68',NULL,'plot','70',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(927,50,'70','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'East','road',NULL,30.00,'plot','93',NULL,'plot','69',NULL,'plot','71',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(928,50,'71','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'East','road',NULL,30.00,'plot','92',NULL,'plot','70',NULL,'plot','72',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(929,50,'72','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'East','road',NULL,30.00,'plot','91',NULL,'plot','71',NULL,'plot','73',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(930,50,'73','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'East','road',NULL,30.00,'plot','90',NULL,'plot','72',NULL,'plot','74',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(931,50,'74','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','89',NULL,'plot','73',NULL,'plot','75',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(932,50,'75','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','88',NULL,'plot','74',NULL,'plot','76',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(933,50,'76','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','87',NULL,'plot','75',NULL,'plot','77',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(934,50,'77','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','86',NULL,'plot','76',NULL,'plot','78',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(935,50,'78','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','85',NULL,'plot','77',NULL,'plot','79',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(936,50,'79','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'East','road',NULL,30.00,'plot','84',NULL,'plot','78',NULL,'plot','80',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(937,50,'80','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'East','road',NULL,30.00,'plot','83',NULL,'plot','79',NULL,'plot','81',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(938,50,'81','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'East','road',NULL,30.00,'plot','82',NULL,'plot','80',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(939,50,'82','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'West','road',NULL,30.00,'plot','81',NULL,'road',NULL,30.00,'plot','83',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(940,50,'83','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','80',NULL,'plot','82',NULL,'plot','84',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(941,50,'84','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','79',NULL,'plot','83',NULL,'plot','85',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(942,50,'85','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'West','road',NULL,30.00,'plot','78',NULL,'plot','84',NULL,'plot','86',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(943,50,'86','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'West','road',NULL,30.00,'plot','77',NULL,'plot','85',NULL,'plot','87',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(944,50,'87','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','76',NULL,'plot','86',NULL,'plot','88',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(945,50,'88','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','75',NULL,'plot','87',NULL,'plot','89',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(946,50,'89','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','74',NULL,'plot','88',NULL,'plot','90',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(947,50,'90','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','73',NULL,'plot','89',NULL,'plot','91',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(948,50,'91','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','72',NULL,'plot','90',NULL,'plot','92',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(949,50,'92','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','71',NULL,'plot','91',NULL,'plot','93',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(950,50,'93','plot','5',NULL,NULL,0,134.76,24.25,50.00,'Registry',0,'West','road',NULL,30.00,'plot','70',NULL,'plot','92',NULL,'plot','94',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(951,50,'94','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'West','road',NULL,30.00,'plot','69',NULL,'plot','93',NULL,'plot','95',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(952,50,'95','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'West','road',NULL,30.00,'plot','68',NULL,'plot','94',NULL,'plot','96',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(953,50,'96','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'West','road',NULL,30.00,'plot','67',NULL,'plot','95',NULL,'plot','97',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(954,50,'97','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'West','road',NULL,30.00,'plot','66',NULL,'plot','96',NULL,'plot','98',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(955,50,'98','plot','5',NULL,NULL,0,134.76,24.25,50.00,NULL,0,'West','road',NULL,30.00,'plot','65',NULL,'plot','97',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(956,50,'99','plot','6',NULL,NULL,0,123.83,22.29,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'boundary_wall',NULL,NULL,'plot','100',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(957,50,'100','plot','6',NULL,NULL,0,123.83,22.29,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','99',NULL,'plot','101',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(958,50,'101','plot','6',NULL,NULL,0,110.20,19.83,50.00,'Registry',0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','100',NULL,'plot','102',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(959,50,'102','plot','6',NULL,NULL,0,110.20,19.83,50.00,'Registry',0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','101',NULL,'plot','103',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(960,50,'103','plot','6',NULL,NULL,0,125.66,22.62,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','102',NULL,'plot','104',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(961,50,'104','plot','6',NULL,NULL,0,125.66,22.62,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','103',NULL,'plot','105',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(962,50,'105','plot','6',NULL,NULL,0,125.66,22.62,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','104',NULL,'plot','106',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(963,50,'106','plot','6',NULL,NULL,0,125.66,22.62,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','105',NULL,'plot','107',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(964,50,'107','plot','6',NULL,NULL,0,138.44,24.92,50.00,'Registry',0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','106',NULL,'plot','108',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(965,50,'108','plot','6',NULL,NULL,0,125.66,22.62,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','107',NULL,'plot','109',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(966,50,'109','plot','6',NULL,NULL,0,125.66,22.62,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','108',NULL,'plot','110',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(967,50,'110','plot','6',NULL,NULL,0,125.66,22.62,50.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','109',NULL,'plot','111',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(968,50,'111','plot','6',NULL,NULL,0,148.60,22.29,60.00,NULL,0,'East','road',NULL,30.00,'plot','113F',NULL,'plot','110',NULL,'plot','112',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(969,50,'112','plot','6',NULL,NULL,0,148.60,22.29,60.00,NULL,0,'East','road',NULL,30.00,'plot','113E',NULL,'plot','111',NULL,'plot','112A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(970,50,'112A','plot','6',NULL,NULL,0,122.22,22.00,50.00,NULL,0,'East','road',NULL,30.00,'plot','113D',NULL,'plot','112',NULL,'plot','112B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(971,50,'112B','plot','6',NULL,NULL,0,150.00,22.50,60.00,'Registry',0,'East','road',NULL,30.00,'plot','113C',NULL,'plot','112A',NULL,'plot','112C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(972,50,'112C','plot','6',NULL,NULL,0,195.00,29.25,60.00,NULL,0,'East','road',NULL,30.00,'plot','113B',NULL,'plot','112B',NULL,'plot','113',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(973,50,'113','plot','6',NULL,NULL,0,195.00,29.25,60.00,NULL,0,'East','road',NULL,30.00,'plot','113A',NULL,'plot','112C',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(974,50,'113A','plot','6',NULL,NULL,0,120.00,27.00,40.00,'Registry',0,'West','road',NULL,30.00,'plot','113',NULL,'road',NULL,30.00,'plot','113B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(975,50,'113B','plot','6',NULL,NULL,0,120.00,27.00,40.00,'Registry',0,'West','road',NULL,30.00,'plot','112C',NULL,'plot','113A',NULL,'plot','113C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(976,50,'113C','plot','6',NULL,NULL,0,120.00,27.00,40.00,'Registry',0,'West','road',NULL,30.00,'plot','112B',NULL,'plot','113B',NULL,'plot','113D',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(977,50,'113D','plot','6',NULL,NULL,0,122.22,22.00,50.00,'Registry',0,'West','road',NULL,30.00,'plot','112A',NULL,'plot','113C',NULL,'plot','113E',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(978,50,'113E','plot','6',NULL,NULL,0,140.00,31.50,40.00,NULL,0,'West','road',NULL,30.00,'plot','112',NULL,'plot','113D',NULL,'plot','113F',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(979,50,'113F','plot','6',NULL,NULL,0,112.22,25.25,40.00,'Registry',0,'West','road',NULL,30.00,'plot','111',NULL,'plot','113E',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(980,50,'114','plot','7',NULL,NULL,0,112.23,20.17,50.08,NULL,0,'East','road',NULL,30.00,'plot','127',NULL,'plot','115',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(981,50,'115','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'East','road',NULL,30.00,'plot','126',NULL,'plot','116',NULL,'plot','114',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(982,50,'116','plot','7',NULL,NULL,0,112.23,20.17,50.08,NULL,0,'East','road',NULL,30.00,'plot','125',NULL,'plot','117',NULL,'plot','115',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(983,50,'117','plot','7',NULL,NULL,0,112.23,20.17,50.08,NULL,0,'East','road',NULL,30.00,'plot','124',NULL,'plot','118',NULL,'plot','116',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(984,50,'118','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'East','road',NULL,30.00,'plot','123',NULL,'plot','119',NULL,'plot','117',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(985,50,'119','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'East','road',NULL,30.00,'plot','122',NULL,'plot','120',NULL,'plot','118',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(986,50,'120','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'East','road',NULL,30.00,'plot','121',NULL,'boundary_wall',NULL,NULL,'plot','119',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(987,50,'121','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'West','road',NULL,30.00,'plot','120',NULL,'plot','122',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(988,50,'122','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'West','road',NULL,30.00,'plot','119',NULL,'plot','123',NULL,'plot','121',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(989,50,'123','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'West','road',NULL,30.00,'plot','118',NULL,'plot','124',NULL,'plot','122',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(990,50,'124','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'West','road',NULL,30.00,'plot','117',NULL,'plot','125',NULL,'plot','123',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(991,50,'125','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'West','road',NULL,30.00,'plot','116',NULL,'plot','126',NULL,'plot','124',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(992,50,'126','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'West','road',NULL,30.00,'plot','115',NULL,'plot','127',NULL,'plot','125',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(993,50,'127','plot','7',NULL,NULL,0,133.08,23.91,50.08,'Registry',0,'West','road',NULL,30.00,'plot','114',NULL,'road',NULL,30.00,'plot','126',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(994,50,'128A','plot','8',NULL,NULL,0,110.40,22.08,45.00,'Registry',0,'East','road',NULL,30.00,'plot','141A',NULL,'plot','128',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(995,50,'128','plot','8',NULL,NULL,0,110.40,22.08,45.00,'Registry',0,'East','road',NULL,30.00,'plot','141',NULL,'plot','129',NULL,'plot','128A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(996,50,'129','plot','8',NULL,NULL,0,123.35,24.67,45.00,NULL,0,'East','road',NULL,30.00,'plot','140',NULL,'plot','130',NULL,'plot','128',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(997,50,'130','plot','8',NULL,NULL,0,110.40,22.08,45.00,'Registry',0,'East','road',NULL,30.00,'plot','139',NULL,'plot','131',NULL,'plot','129',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(998,50,'131','plot','8',NULL,NULL,0,110.40,22.08,45.00,'Registry',0,'East','road',NULL,30.00,'plot','138',NULL,'plot','132',NULL,'plot','130',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(999,50,'132','plot','8',NULL,NULL,0,110.40,22.08,45.00,'Registry',0,'East','road',NULL,30.00,'plot','137',NULL,'plot','133',NULL,'plot','131',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1000,50,'133','plot','8',NULL,NULL,0,102.50,20.50,45.00,'Registry',0,'East','road',NULL,30.00,'plot','136',NULL,'plot','134',NULL,'plot','132',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1001,50,'134','plot','8',NULL,NULL,0,102.50,20.50,45.00,'Registry',0,'East','road',NULL,30.00,'plot','135',NULL,'boundary_wall',NULL,NULL,'plot','133',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1002,50,'135','plot','8',NULL,NULL,0,102.50,20.50,45.00,'Registry',0,'West','road',NULL,30.00,'plot','134',NULL,'plot','136',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1003,50,'136','plot','8',NULL,NULL,0,102.50,20.50,45.00,NULL,0,'West','road',NULL,30.00,'plot','133',NULL,'plot','137',NULL,'plot','135',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1004,50,'137','plot','8',NULL,NULL,0,102.50,20.50,45.00,'Registry',0,'West','road',NULL,30.00,'plot','132',NULL,'plot','138',NULL,'plot','136',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1005,50,'138','plot','8',NULL,NULL,0,102.50,20.50,45.00,'Registry',0,'West','road',NULL,30.00,'plot','131',NULL,'plot','139',NULL,'plot','137',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1006,50,'139','plot','8',NULL,NULL,0,102.50,20.50,45.00,'Registry',0,'West','road',NULL,30.00,'plot','130',NULL,'plot','140',NULL,'plot','138',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1007,50,'140','plot','8',NULL,NULL,0,110.40,22.08,45.00,NULL,0,'West','road',NULL,30.00,'plot','129',NULL,'plot','141',NULL,'plot','139',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1008,50,'141','plot','8',NULL,NULL,0,128.75,25.75,45.00,NULL,0,'West','road',NULL,30.00,'plot','128',NULL,'plot','141A',NULL,'plot','140',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1009,50,'141A','plot','8',NULL,NULL,0,128.75,25.75,45.00,NULL,0,'West','road',NULL,30.00,'plot','128A',NULL,'road',NULL,30.00,'plot','141',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1010,50,'142A','plot','9',NULL,NULL,0,112.90,22.58,45.00,NULL,0,'East','road',NULL,30.00,'plot','159A',NULL,'plot','142',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1011,50,'142','plot','9',NULL,NULL,0,105.40,21.08,45.00,'Registry',0,'East','road',NULL,30.00,'plot','159',NULL,'plot','143',NULL,'plot','142A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1012,50,'143','plot','9',NULL,NULL,0,105.40,21.08,45.00,NULL,0,'East','road',NULL,30.00,'plot','158',NULL,'plot','144',NULL,'plot','142',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1013,50,'144','plot','9',NULL,NULL,0,120.40,24.08,45.00,'Full Payment',0,'East','road',NULL,30.00,'plot','157',NULL,'plot','145',NULL,'plot','143',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1014,50,'145','plot','9',NULL,NULL,0,120.40,24.08,45.00,'Full Payment',0,'East','road',NULL,30.00,'plot','156',NULL,'plot','146',NULL,'plot','144',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1015,50,'146','plot','9',NULL,NULL,0,120.40,24.08,45.00,'Registry',0,'East','road',NULL,30.00,'plot','155',NULL,'plot','147',NULL,'plot','145',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1016,50,'147','plot','9',NULL,NULL,0,109.15,21.83,45.00,'Registry',0,'East','road',NULL,30.00,'plot','154',NULL,'plot','148',NULL,'plot','146',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1017,50,'148','plot','9',NULL,NULL,0,109.15,21.83,45.00,NULL,0,'East','road',NULL,30.00,'plot','153',NULL,'boundary_wall',NULL,NULL,'plot','147',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1018,50,'149','plot','9',NULL,NULL,0,107.50,21.50,45.00,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','150',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'sold',43,'NG-A00001',4,NULL,'2026-10-30 14:04:14','2026-10-30 15:39:29','none'),(1019,50,'150','plot','9',NULL,NULL,0,107.50,21.50,45.00,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','151',NULL,'plot','149',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1020,50,'151','plot','9',NULL,NULL,0,112.90,22.58,45.00,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','152',NULL,'plot','150',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1021,50,'152','plot','9',NULL,NULL,0,112.90,22.58,45.00,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','153',NULL,'plot','151',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1022,50,'153','plot','9',NULL,NULL,0,118.35,23.67,45.00,'Registry 1',0,'West','road',NULL,30.00,'plot','148',NULL,'plot','154',NULL,'plot','152',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1023,50,'154','plot','9',NULL,NULL,0,112.90,22.58,45.00,'Registry 1',0,'West','road',NULL,30.00,'plot','147',NULL,'plot','155',NULL,'plot','153',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1024,50,'155','plot','9',NULL,NULL,0,118.35,23.67,45.00,'Registry 1',0,'West','road',NULL,30.00,'plot','146',NULL,'plot','156',NULL,'plot','154',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1025,50,'156','plot','9',NULL,NULL,0,112.90,22.58,45.00,NULL,0,'West','road',NULL,30.00,'plot','145',NULL,'plot','157',NULL,'plot','155',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1026,50,'157','plot','9',NULL,NULL,0,112.90,22.58,45.00,'Registry 1',0,'West','road',NULL,30.00,'plot','144',NULL,'plot','158',NULL,'plot','156',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1027,50,'158','plot','9',NULL,NULL,0,112.90,22.58,45.00,'Registry 1',0,'West','road',NULL,30.00,'plot','143',NULL,'plot','159',NULL,'plot','157',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1028,50,'159','plot','9',NULL,NULL,0,112.90,22.58,45.00,NULL,0,'West','road',NULL,30.00,'plot','142',NULL,'plot','159A',NULL,'plot','158',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1029,50,'159A','plot','9',NULL,NULL,0,112.90,22.58,45.00,NULL,0,'West','road',NULL,30.00,'plot','142A',NULL,'road',NULL,30.00,'plot','159',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1030,50,'160A','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','181A',NULL,'plot','160B',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1031,50,'160B','plot','10',NULL,NULL,0,97.15,19.43,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','181B',NULL,'plot','160C',NULL,'plot','160A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1032,50,'160C','plot','10',NULL,NULL,0,97.15,19.43,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','181C',NULL,'plot','160A',NULL,'plot','160B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1033,50,'160','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','181',NULL,'plot','160 1',NULL,'plot','160C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1034,50,'161','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','180',NULL,'plot','162',NULL,'plot','160',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1035,50,'162','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','179',NULL,'plot','163',NULL,'plot','161',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1036,50,'163','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','178',NULL,'plot','164',NULL,'plot','162',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1037,50,'164','plot','10',NULL,NULL,0,97.15,19.43,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','177',NULL,'plot','165',NULL,'plot','163',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1038,50,'165','plot','10',NULL,NULL,0,97.15,19.43,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','176',NULL,'plot','166',NULL,'plot','164',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1039,50,'166','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','175',NULL,'plot','167',NULL,'plot','165',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1040,50,'167','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','174',NULL,'plot','168',NULL,'plot','166',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1041,50,'168','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','173',NULL,'plot','169',NULL,'plot','167',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1042,50,'169','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','172',NULL,'plot','170',NULL,'plot','168',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1043,50,'170','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'East','road',NULL,30.00,'plot','171',NULL,'boundary_wall',NULL,NULL,'plot','169',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1044,50,'171','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','170',NULL,'plot','172',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1045,50,'172','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','169',NULL,'plot','173',NULL,'plot','171',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1046,50,'173','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','168',NULL,'plot','174',NULL,'plot','172',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1047,50,'174','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','167',NULL,'plot','175',NULL,'plot','173',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1048,50,'175','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','166',NULL,'plot','176',NULL,'plot','174',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1049,50,'176','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','165',NULL,'plot','177',NULL,'plot','175',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1050,50,'177','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','164',NULL,'plot','178',NULL,'plot','176',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1051,50,'178','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','163',NULL,'plot','179',NULL,'plot','177',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1052,50,'179','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','162',NULL,'plot','180',NULL,'plot','178',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1053,50,'180','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','161',NULL,'plot','181',NULL,'plot','179',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1054,50,'181','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','160',NULL,'plot','181C',NULL,'plot','180',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1055,50,'181C','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','160C',NULL,'plot','181B',NULL,'plot','181',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1056,50,'181B','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','160B',NULL,'plot','181A',NULL,'plot','181C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1057,50,'181A','plot','10',NULL,NULL,0,97.15,19.43,45.00,NULL,0,'West','road',NULL,30.00,'plot','160A',NULL,'road',NULL,30.00,'plot','181B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1058,50,'182A','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','203A',NULL,'plot','182B',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1059,50,'182B','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','203B',NULL,'plot','182C',NULL,'plot','182A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1060,50,'182C','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','203C',NULL,'plot','182',NULL,'plot','182B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1061,50,'182','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','203',NULL,'plot','183',NULL,'plot','182C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1062,50,'183','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','202',NULL,'plot','184',NULL,'plot','182',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1063,50,'184','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','201',NULL,'plot','185',NULL,'plot','183',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1064,50,'185','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','200',NULL,'plot','186',NULL,'plot','184',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1065,50,'186','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','199',NULL,'plot','187',NULL,'plot','185',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1066,50,'187','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','198',NULL,'plot','188',NULL,'plot','186',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1067,50,'188','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','197',NULL,'plot','189',NULL,'plot','187',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1068,50,'189','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','196',NULL,'plot','190',NULL,'plot','188',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1069,50,'190','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','195',NULL,'plot','191',NULL,'plot','189',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1070,50,'191','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','194',NULL,'plot','192',NULL,'plot','190',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1071,50,'192','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'plot','193',NULL,'boundary_wall',NULL,NULL,'plot','191',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1072,50,'193','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'West','road',NULL,30.00,'plot','192',NULL,'plot','194',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1073,50,'194','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'West','road',NULL,30.00,'plot','191',NULL,'plot','195',NULL,'plot','193',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1074,50,'195','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'West','road',NULL,30.00,'plot','190',NULL,'plot','196',NULL,'plot','194',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1075,50,'196','plot','11',NULL,NULL,0,97.50,19.50,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','189',NULL,'plot','197',NULL,'plot','195',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1076,50,'197','plot','11',NULL,NULL,0,97.50,19.50,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','188',NULL,'plot','198',NULL,'plot','196',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1077,50,'198','plot','11',NULL,NULL,0,97.50,19.50,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','187',NULL,'plot','199',NULL,'plot','197',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1078,50,'199','plot','11',NULL,NULL,0,97.50,19.50,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','186',NULL,'plot','200',NULL,'plot','198',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1079,50,'200','plot','11',NULL,NULL,0,97.50,19.50,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','185',NULL,'plot','201',NULL,'plot','199',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1080,50,'201','plot','11',NULL,NULL,0,97.50,19.50,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','184',NULL,'plot','202',NULL,'plot','200',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1081,50,'202','plot','11',NULL,NULL,0,97.50,19.50,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','183',NULL,'plot','203',NULL,'plot','201',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1082,50,'203','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'West','road',NULL,30.00,'plot','182',NULL,'plot','203C',NULL,'plot','202',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1083,50,'203C','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'West','road',NULL,30.00,'plot','182C',NULL,'plot','203B',NULL,'plot','203',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1084,50,'203B','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'West','road',NULL,30.00,'plot','182B',NULL,'plot','203A',NULL,'plot','203C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1085,50,'203A','plot','11',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'West','road',NULL,30.00,'plot','182A',NULL,'road',NULL,30.00,'plot','203B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1086,50,'204','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'boundary_wall',NULL,NULL,'plot','205',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1087,50,'205','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','204',NULL,'plot','206',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1088,50,'206','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','205',NULL,'plot','207',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1089,50,'207','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','206',NULL,'plot','208',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1090,50,'208','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','207',NULL,'plot','209',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1091,50,'209','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','208',NULL,'plot','210',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1092,50,'210','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','209',NULL,'plot','211',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1093,50,'211','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','210',NULL,'plot','212',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1094,50,'212','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','211',NULL,'plot','213',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1095,50,'213','plot','12',NULL,NULL,0,97.50,19.50,45.00,'Registry P C',0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','212',NULL,'plot','214',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1096,50,'214','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','213',NULL,'plot','214C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1097,50,'214C','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','214',NULL,'plot','214B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1098,50,'214B','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','214C',NULL,'plot','214A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1099,50,'214A','plot','12',NULL,NULL,0,97.50,19.50,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','214B',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1100,50,'215A','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'road',NULL,30.00,'plot','215',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1101,50,'215','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','215A',NULL,'plot','216',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1102,50,'216','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','215',NULL,'plot','217',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1103,50,'217','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','216',NULL,'plot','218',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1104,50,'218','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','217',NULL,'plot','219',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1105,50,'219','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','218',NULL,'plot','220',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1106,50,'220','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','219',NULL,'plot','221',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1107,50,'221','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','220',NULL,'plot','222',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1108,50,'222','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','221',NULL,'plot','223',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1109,50,'223','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','222',NULL,'plot','224',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1110,50,'224','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','223',NULL,'plot','225',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1111,50,'225','plot','13',NULL,NULL,0,100.43,20.08,45.00,NULL,0,'East','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','224',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1112,50,'226','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','247',NULL,'boundary_wall',NULL,NULL,'plot','227',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1113,50,'227','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','246',NULL,'plot','226',NULL,'plot','228',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1114,50,'228','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','245',NULL,'plot','227',NULL,'plot','229',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1115,50,'229','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','244',NULL,'plot','228',NULL,'plot','230',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1116,50,'230','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','243',NULL,'plot','229',NULL,'plot','231',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1117,50,'231','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','242',NULL,'plot','230',NULL,'plot','232',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1118,50,'232','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','241',NULL,'plot','231',NULL,'plot','233',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1119,50,'233','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','240',NULL,'plot','232',NULL,'plot','234',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1120,50,'234','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','239',NULL,'plot','233',NULL,'plot','235',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1121,50,'235','plot','14',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','238',NULL,'plot','234',NULL,'plot','236',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1122,50,'236','plot','14',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','237',NULL,'plot','235',NULL,'plot','236A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1123,50,'236A','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','237A',NULL,'plot','236',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1124,50,'237A','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','236A',NULL,'road',NULL,30.00,'plot','237',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1125,50,'237','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','236',NULL,'plot','237A',NULL,'plot','238',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1126,50,'238','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','235',NULL,'plot','237',NULL,'plot','239',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1127,50,'239','plot','14',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','234',NULL,'plot','238',NULL,'plot','240',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1128,50,'240','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','233',NULL,'plot','239',NULL,'plot','241',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1129,50,'241','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','232',NULL,'plot','240',NULL,'plot','242',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1130,50,'242','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','231',NULL,'plot','241',NULL,'plot','243',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1131,50,'243','plot','14',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','230',NULL,'plot','242',NULL,'plot','244',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1132,50,'244','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','229',NULL,'plot','243',NULL,'plot','245',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1133,50,'245','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','228',NULL,'plot','244',NULL,'plot','246',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1134,50,'246','plot','14',NULL,NULL,0,101.25,20.25,45.00,'Full Payment PC',0,'East','road',NULL,30.00,'plot','227',NULL,'plot','245',NULL,'plot','247',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1135,50,'247','plot','14',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','226',NULL,'plot','246',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1136,50,'248','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','269',NULL,'boundary_wall',NULL,NULL,'plot','249',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1137,50,'249','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','268',NULL,'plot','248',NULL,'plot','250',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1138,50,'250','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','267',NULL,'plot','249',NULL,'plot','251',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1139,50,'251','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','266',NULL,'plot','250',NULL,'plot','252',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1140,50,'252','plot','15',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','265',NULL,'plot','251',NULL,'plot','253',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1141,50,'253','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','264',NULL,'plot','252',NULL,'plot','254',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1142,50,'254','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','263',NULL,'plot','253',NULL,'plot','255',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1143,50,'255','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','262',NULL,'plot','254',NULL,'plot','256',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1144,50,'256','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','261',NULL,'plot','255',NULL,'plot','257',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1145,50,'257','plot','15',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'West','road',NULL,30.00,'plot','260',NULL,'plot','256',NULL,'plot','258',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1146,50,'258','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','259',NULL,'plot','257',NULL,'plot','258A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1147,50,'258A','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'West','road',NULL,30.00,'plot','259A',NULL,'plot','258',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1148,50,'259A','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','258A',NULL,'road',NULL,30.00,'plot','259',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1149,50,'259','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','258',NULL,'plot','259A',NULL,'plot','260',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1150,50,'260','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','257',NULL,'plot','259',NULL,'plot','261',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1151,50,'261','plot','15',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','256',NULL,'plot','260',NULL,'plot','262',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1152,50,'262','plot','15',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','255',NULL,'plot','261',NULL,'plot','263',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1153,50,'263','plot','15',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','254',NULL,'plot','262',NULL,'plot','264',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1154,50,'264','plot','15',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','253',NULL,'plot','263',NULL,'plot','265',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1155,50,'265','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','252',NULL,'plot','264',NULL,'plot','266',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1156,50,'266','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','251',NULL,'plot','265',NULL,'plot','267',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1157,50,'267','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','250',NULL,'plot','266',NULL,'plot','268',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1158,50,'268','plot','15',NULL,NULL,0,101.25,20.25,45.00,NULL,0,'East','road',NULL,30.00,'plot','249',NULL,'plot','267',NULL,'plot','269',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1159,50,'269','plot','15',NULL,NULL,0,101.25,20.25,45.00,'Registry P C',0,'East','road',NULL,30.00,'plot','248',NULL,'plot','268',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1160,50,'270','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','291',NULL,'boundary_wall',NULL,NULL,'plot','271',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1161,50,'271','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','290',NULL,'plot','270',NULL,'plot','272',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1162,50,'272','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','289',NULL,'plot','271',NULL,'plot','273',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1163,50,'273','plot','16',NULL,NULL,0,111.65,22.33,45.00,'Registry 12',0,'West','road',NULL,30.00,'plot','288',NULL,'plot','272',NULL,'plot','274',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1164,50,'274','plot','16',NULL,NULL,0,111.65,22.33,45.00,'Registry 12',0,'West','road',NULL,30.00,'plot','287',NULL,'plot','273',NULL,'plot','275',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1165,50,'275','plot','16',NULL,NULL,0,106.65,21.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','286',NULL,'plot','274',NULL,'plot','276',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1166,50,'276','plot','16',NULL,NULL,0,116.28,23.25,45.00,'Registry 12',0,'West','road',NULL,30.00,'plot','285',NULL,'plot','275',NULL,'plot','277',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1167,50,'277','plot','16',NULL,NULL,0,106.65,21.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','284',NULL,'plot','276',NULL,'plot','278',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1168,50,'278','plot','16',NULL,NULL,0,116.28,23.25,45.00,'Registry 12',0,'West','road',NULL,30.00,'plot','283',NULL,'plot','277',NULL,'plot','279',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1169,50,'279','plot','16',NULL,NULL,0,111.65,22.33,45.00,'Registry 12',0,'West','road',NULL,30.00,'plot','282',NULL,'plot','278',NULL,'plot','280',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1170,50,'280','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','281',NULL,'plot','279',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1171,50,'281','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','280',NULL,'road',NULL,30.00,'plot','282',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1172,50,'282','plot','16',NULL,NULL,0,111.65,22.33,45.00,'Registry',0,'East','road',NULL,30.00,'plot','279',NULL,'plot','281',NULL,'plot','283',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1173,50,'283','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','278',NULL,'plot','282',NULL,'plot','284',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1174,50,'284','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','277',NULL,'plot','283',NULL,'plot','285',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1175,50,'285','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','276',NULL,'plot','284',NULL,'plot','286',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1176,50,'286','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','275',NULL,'plot','285',NULL,'plot','287',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1177,50,'287','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','274',NULL,'plot','286',NULL,'plot','288',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1178,50,'288','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','273',NULL,'plot','287',NULL,'plot','289',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1179,50,'289','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','272',NULL,'plot','288',NULL,'plot','290',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1180,50,'290','plot','16',NULL,NULL,0,111.65,22.33,45.00,'Registry',0,'East','road',NULL,30.00,'plot','271',NULL,'plot','289',NULL,'plot','291',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1181,50,'291','plot','16',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'East','road',NULL,30.00,'plot','270',NULL,'plot','290',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1182,50,'292','plot','17',NULL,NULL,0,106.65,21.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','313',NULL,'boundary_wall',NULL,NULL,'plot','293',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1183,50,'293','plot','17',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','312',NULL,'plot','292',NULL,'plot','294',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1184,50,'294','plot','17',NULL,NULL,0,116.28,23.25,45.00,'Registry',0,'West','road',NULL,30.00,'plot','311',NULL,'plot','293',NULL,'plot','295',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1185,50,'295','plot','17',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','310',NULL,'plot','294',NULL,'plot','296',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1186,50,'296','plot','17',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','309',NULL,'plot','295',NULL,'plot','297',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1187,50,'297','plot','17',NULL,NULL,0,111.65,22.33,45.00,'Registry',0,'West','road',NULL,30.00,'plot','308',NULL,'plot','296',NULL,'plot','298',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1188,50,'298','plot','17',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','307',NULL,'plot','297',NULL,'plot','299',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1189,50,'299','plot','17',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','306',NULL,'plot','298',NULL,'plot','300',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1190,50,'300','plot','17',NULL,NULL,0,111.65,22.33,45.00,'Registry',0,'West','road',NULL,30.00,'plot','305',NULL,'plot','299',NULL,'plot','301',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1191,50,'301','plot','17',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','304',NULL,'plot','300',NULL,'plot','302',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1192,50,'302','plot','17',NULL,NULL,0,111.65,22.33,45.00,NULL,0,'West','road',NULL,30.00,'plot','303',NULL,'plot','301',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1193,50,'303','plot','17',NULL,NULL,0,119.09,22.33,48.00,NULL,0,'East','road',NULL,30.00,'plot','302',NULL,'road',NULL,30.00,'plot','304',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1194,50,'304','plot','17',NULL,NULL,0,120.23,22.33,48.46,NULL,0,'East','road',NULL,30.00,'plot','301',NULL,'plot','303',NULL,'plot','305',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1195,50,'305','plot','17',NULL,NULL,0,116.28,23.25,45.00,'Registry',0,'East','road',NULL,30.00,'plot','300',NULL,'plot','304',NULL,'plot','306',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1196,50,'306','plot','17',NULL,NULL,0,117.00,21.33,49.37,'Registry',0,'East','road',NULL,30.00,'plot','299',NULL,'plot','305',NULL,'plot','307',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1197,50,'307','plot','17',NULL,NULL,0,116.28,23.25,45.00,'Registry',0,'East','road',NULL,30.00,'plot','298',NULL,'plot','306',NULL,'plot','308',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1198,50,'308','plot','17',NULL,NULL,0,125.19,22.33,50.46,'Registry',0,'East','road',NULL,30.00,'plot','297',NULL,'plot','307',NULL,'plot','309',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1199,50,'309','plot','17',NULL,NULL,0,120.18,21.33,50.71,NULL,0,'East','road',NULL,30.00,'plot','296',NULL,'plot','308',NULL,'plot','310',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1200,50,'310','plot','17',NULL,NULL,0,126.95,22.33,51.17,NULL,0,'East','road',NULL,30.00,'plot','295',NULL,'plot','309',NULL,'plot','311',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1201,50,'311','plot','17',NULL,NULL,0,128.07,22.33,51.62,NULL,0,'East','road',NULL,30.00,'plot','294',NULL,'plot','310',NULL,'plot','312',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1202,50,'312','plot','17',NULL,NULL,0,129.20,22.33,52.08,NULL,0,'East','road',NULL,30.00,'plot','293',NULL,'plot','311',NULL,'plot','313',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1203,50,'313','plot','17',NULL,NULL,0,130.77,22.33,52.71,'Registry',0,'East','road',NULL,30.00,'plot','292',NULL,'plot','312',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1204,50,'314','plot','18',NULL,NULL,0,113.02,32.16,31.62,'Registry',0,'West','road',NULL,30.00,'plot','343',NULL,'boundary_wall',NULL,NULL,'plot','315',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1205,50,'315','plot','18',NULL,NULL,0,113.02,32.16,31.62,'Registry',0,'West','road',NULL,30.00,'plot','342',NULL,'plot','314',NULL,'plot','316',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1206,50,'316','plot','18',NULL,NULL,0,117.95,32.16,33.00,'Alok',0,'West','road',NULL,30.00,'plot','341',NULL,'plot','315',NULL,'plot','317',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1207,50,'317','plot','18',NULL,NULL,0,113.02,32.16,31.62,'Registry',0,'West','road',NULL,30.00,'plot','340',NULL,'plot','316',NULL,'plot','318',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1208,50,'318','plot','18',NULL,NULL,0,117.95,32.16,33.00,NULL,0,'West','road',NULL,30.00,'plot','339',NULL,'plot','317',NULL,'plot','319',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1209,50,'319','plot','18',NULL,NULL,0,117.95,32.16,33.00,NULL,0,'West','road',NULL,30.00,'plot','338',NULL,'plot','318',NULL,'plot','320',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1210,50,'320','plot','18',NULL,NULL,0,117.95,32.16,33.00,NULL,0,'West','road',NULL,30.00,'plot','337',NULL,'plot','319',NULL,'plot','321',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1211,50,'321','plot','18',NULL,NULL,0,113.02,32.16,31.62,'Registry',0,'West','road',NULL,30.00,'plot','336',NULL,'plot','320',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1212,50,'322','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'West','road',NULL,30.00,'plot','335',NULL,'road',NULL,30.00,'plot','323',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1213,50,'323','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'West','road',NULL,30.00,'plot','334',NULL,'plot','322',NULL,'plot','324',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1214,50,'324','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'West','road',NULL,30.00,'plot','333',NULL,'plot','323',NULL,'plot','325',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1215,50,'325','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'West','road',NULL,30.00,'plot','332',NULL,'plot','324',NULL,'plot','326',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1216,50,'326','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'West','road',NULL,30.00,'plot','331',NULL,'plot','325',NULL,'plot','327',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1217,50,'327','plot','19',NULL,NULL,0,105.43,30.00,31.62,'Registry',0,'West','road',NULL,30.00,'plot','330',NULL,'plot','326',NULL,'plot','328',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1218,50,'328','plot','19',NULL,NULL,0,105.43,30.00,31.62,'Registry',0,'West','road',NULL,30.00,'plot','329',NULL,'plot','327',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1219,50,'329','plot','19',NULL,NULL,0,194.16,30.00,58.25,NULL,0,'East','road',NULL,30.00,'plot','328',NULL,'road',NULL,30.00,'plot','330',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1220,50,'330','plot','19',NULL,NULL,0,194.16,30.00,58.25,NULL,0,'East','road',NULL,30.00,'plot','327',NULL,'plot','329',NULL,'plot','331',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1221,50,'331','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'East','road',NULL,30.00,'plot','326',NULL,'plot','330',NULL,'plot','332',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1222,50,'332','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'East','road',NULL,30.00,'plot','325',NULL,'plot','331',NULL,'plot','333',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1223,50,'333','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'East','road',NULL,30.00,'plot','324',NULL,'plot','332',NULL,'plot','334',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1224,50,'334','plot','19',NULL,NULL,0,150.00,30.00,45.00,NULL,0,'East','road',NULL,30.00,'plot','323',NULL,'plot','333',NULL,'plot','335',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1225,50,'335','plot','19',NULL,NULL,0,150.00,30.00,45.00,'Registry',0,'East','road',NULL,30.00,'plot','322',NULL,'plot','334',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1226,50,'336','plot','20',NULL,NULL,0,113.02,32.16,31.62,'Registry',0,'East','road',NULL,30.00,'plot','321',NULL,'road',NULL,30.00,'plot','337',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1227,50,'337','plot','20',NULL,NULL,0,113.02,32.16,31.62,'Registry',0,'East','road',NULL,30.00,'plot','320',NULL,'plot','336',NULL,'plot','338',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1228,50,'338','plot','20',NULL,NULL,0,105.68,30.08,31.62,'Registry',0,'East','road',NULL,30.00,'plot','319',NULL,'plot','337',NULL,'plot','339',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1229,50,'339','plot','20',NULL,NULL,0,105.68,30.08,31.62,'Registry',0,'East','road',NULL,30.00,'plot','318',NULL,'plot','338',NULL,'plot','340',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1230,50,'340','plot','20',NULL,NULL,0,125.58,34.24,33.00,NULL,0,'East','road',NULL,30.00,'plot','317',NULL,'plot','339',NULL,'plot','341',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1231,50,'341','plot','20',NULL,NULL,0,113.02,32.16,31.62,'Registry',0,'East','road',NULL,30.00,'plot','316',NULL,'plot','340',NULL,'plot','342',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1232,50,'342','plot','20',NULL,NULL,0,125.58,34.24,33.00,NULL,0,'East','road',NULL,30.00,'plot','315',NULL,'plot','341',NULL,'plot','343',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1233,50,'343','plot','20',NULL,NULL,0,113.02,32.16,31.62,'Registry',0,'East','road',NULL,30.00,'plot','314',NULL,'plot','342',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1234,50,'344','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','381',NULL,'boundary_wall',NULL,NULL,'plot','345',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1235,50,'345','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','380',NULL,'plot','344',NULL,'plot','346',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1236,50,'346','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','379',NULL,'plot','345',NULL,'plot','347',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1237,50,'347','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','378',NULL,'plot','346',NULL,'plot','348',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1238,50,'348','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','377',NULL,'plot','347',NULL,'plot','349',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1239,50,'349','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','376',NULL,'plot','348',NULL,'plot','350',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1240,50,'350','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','375',NULL,'plot','349',NULL,'plot','351',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1241,50,'351','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','374',NULL,'plot','350',NULL,'plot','352',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1242,50,'352','plot','21',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'West','road',NULL,30.00,'plot','373',NULL,'plot','351',NULL,'plot','353',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1243,50,'353','plot','21',NULL,NULL,0,136.55,24.58,50.00,'Registry',0,'West','road',NULL,30.00,'plot','372',NULL,'plot','352',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1244,50,'354','plot','22',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','371',NULL,'road',NULL,30.00,'plot','355',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1245,50,'355','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'West','road',NULL,30.00,'plot','370',NULL,'plot','354',NULL,'plot','356',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1246,50,'356','plot','22',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','369',NULL,'plot','355',NULL,'plot','357',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1247,50,'357','plot','22',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','368',NULL,'plot','356',NULL,'plot','358',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1248,50,'358','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'West','road',NULL,30.00,'plot','367',NULL,'plot','357',NULL,'plot','359',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1249,50,'359','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'West','road',NULL,30.00,'plot','366',NULL,'plot','358',NULL,'plot','360',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1250,50,'360','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'West','road',NULL,30.00,'plot','365',NULL,'plot','359',NULL,'plot','361',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1251,50,'361','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'West','road',NULL,30.00,'plot','364',NULL,'plot','360',NULL,'plot','362',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1252,50,'362','plot','22',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','363',NULL,'plot','361',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1253,50,'363','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','362',NULL,'road',NULL,30.00,'plot','364',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1254,50,'364','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','361',NULL,'plot','363',NULL,'plot','365',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1255,50,'365','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','360',NULL,'plot','364',NULL,'plot','366',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1256,50,'366','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','359',NULL,'plot','365',NULL,'plot','367',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1257,50,'367','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','358',NULL,'plot','366',NULL,'plot','368',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1258,50,'368','plot','22',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','357',NULL,'plot','367',NULL,'plot','369',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1259,50,'369','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','356',NULL,'plot','368',NULL,'plot','370',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1260,50,'370','plot','22',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','355',NULL,'plot','369',NULL,'plot','371',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1261,50,'371','plot','22',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','354',NULL,'plot','370',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1262,50,'372','plot','23',NULL,NULL,0,136.55,24.58,50.00,'Registry',0,'East','road',NULL,30.00,'plot','353',NULL,'road',NULL,30.00,'plot','373',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1263,50,'373','plot','23',NULL,NULL,0,136.55,24.58,50.00,'Registry',0,'East','road',NULL,30.00,'plot','352',NULL,'plot','372',NULL,'plot','374',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1264,50,'374','plot','23',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'East','road',NULL,30.00,'plot','351',NULL,'plot','373',NULL,'plot','375',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1265,50,'375','plot','23',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'East','road',NULL,30.00,'plot','350',NULL,'plot','374',NULL,'plot','376',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1266,50,'376','plot','23',NULL,NULL,0,136.55,24.58,50.00,'Registry',0,'East','road',NULL,30.00,'plot','349',NULL,'plot','375',NULL,'plot','377',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1267,50,'377','plot','23',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'East','road',NULL,30.00,'plot','348',NULL,'plot','376',NULL,'plot','378',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1268,50,'378','plot','23',NULL,NULL,0,136.55,24.58,50.00,'Registry',0,'East','road',NULL,30.00,'plot','347',NULL,'plot','377',NULL,'plot','379',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1269,50,'379','plot','23',NULL,NULL,0,136.55,24.58,50.00,'Registry',0,'East','road',NULL,30.00,'plot','346',NULL,'plot','378',NULL,'plot','380',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1270,50,'380','plot','23',NULL,NULL,0,136.55,24.58,50.00,NULL,0,'East','road',NULL,30.00,'plot','345',NULL,'plot','379',NULL,'plot','381',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1271,50,'381','plot','23',NULL,NULL,0,133.33,24.00,50.00,'Registry',0,'East','road',NULL,30.00,'plot','344',NULL,'plot','380',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1272,50,'382','plot','24',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','401',NULL,'boundary_wall',NULL,NULL,'plot','383',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1273,50,'383','plot','24',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','400',NULL,'plot','382',NULL,'plot','384',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1274,50,'384','plot','24',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','399',NULL,'plot','383',NULL,'plot','385',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1275,50,'385','plot','24',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','398',NULL,'plot','384',NULL,'plot','386',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1276,50,'386','plot','24',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'West','road',NULL,30.00,'plot','397',NULL,'plot','385',NULL,'plot','387',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1277,50,'387','plot','24',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'West','road',NULL,30.00,'plot','396',NULL,'plot','386',NULL,'plot','388',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1278,50,'388','plot','24',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','395',NULL,'plot','387',NULL,'plot','389',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1279,50,'389','plot','24',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','394',NULL,'plot','388',NULL,'plot','390',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1280,50,'390','plot','24',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','393',NULL,'plot','389',NULL,'plot','391',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1281,50,'391','plot','24',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392',NULL,'plot','390',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1282,50,'391-A','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392A',NULL,'road',NULL,30.00,'plot','391B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1283,50,'391-B','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392B',NULL,'plot','391A',NULL,'plot','391C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1284,50,'391-C','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392C',NULL,'plot','391B',NULL,'plot','391D',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1285,50,'391-D','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392D',NULL,'plot','391C',NULL,'plot','391E',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1286,50,'391-E','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392E',NULL,'plot','391D',NULL,'plot','391F',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1287,50,'391-F','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392F',NULL,'plot','391E',NULL,'plot','391G',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1288,50,'391-G','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392G',NULL,'plot','391F',NULL,'plot','391H',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1289,50,'391-H','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392H',NULL,'plot','391G',NULL,'plot','391I',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1290,50,'391-I','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'West','road',NULL,30.00,'plot','392I',NULL,'plot','391H',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1291,50,'392-A','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391A',NULL,'plot','392B',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1292,50,'392-B','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391B',NULL,'plot','392C',NULL,'plot','392A',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1293,50,'392-C','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391C',NULL,'plot','392D',NULL,'plot','392B',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1294,50,'392-D','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391D',NULL,'plot','392E',NULL,'plot','392C',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1295,50,'392-E','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391E',NULL,'plot','392F',NULL,'plot','392D',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1296,50,'392-F','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391F',NULL,'plot','392G',NULL,'plot','392E',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1297,50,'392-G','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391G',NULL,'plot','392H',NULL,'plot','392F',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1298,50,'392-H','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391H',NULL,'plot','392I',NULL,'plot','392G',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1299,50,'392-I','plot','25',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391I',NULL,'road',NULL,30.00,'plot','392H',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1300,50,'392','plot','26',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','391',NULL,'road',NULL,30.00,'plot','393',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1301,50,'393','plot','26',NULL,NULL,0,129.65,23.33,50.00,'Full Payment',0,'East','road',NULL,30.00,'plot','390',NULL,'plot','392',NULL,'plot','394',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1302,50,'394','plot','26',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','389',NULL,'plot','393',NULL,'plot','395',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1303,50,'395','plot','26',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','388',NULL,'plot','394',NULL,'plot','396',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1304,50,'396','plot','26',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','387',NULL,'plot','395',NULL,'plot','397',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1305,50,'397','plot','26',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','386',NULL,'plot','396',NULL,'plot','398',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1306,50,'398','plot','26',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','385',NULL,'plot','397',NULL,'plot','399',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1307,50,'399','plot','26',NULL,NULL,0,129.65,23.33,50.00,'Registry',0,'East','road',NULL,30.00,'plot','384',NULL,'plot','398',NULL,'plot','400',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1308,50,'400','plot','26',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','383',NULL,'plot','399',NULL,'plot','401',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1309,50,'401','plot','26',NULL,NULL,0,129.65,23.33,50.00,NULL,0,'East','road',NULL,30.00,'plot','382',NULL,'plot','400',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1310,50,'402','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','435',NULL,'boundary_wall',NULL,NULL,'plot','403',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1311,50,'403','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','434',NULL,'plot','402',NULL,'plot','404',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1312,50,'404','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','433',NULL,'plot','403',NULL,'plot','405',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1313,50,'405','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','432',NULL,'plot','404',NULL,'plot','406',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1314,50,'406','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','431',NULL,'plot','405',NULL,'plot','407',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1315,50,'407','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','430',NULL,'plot','406',NULL,'plot','408',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1316,50,'408','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','429',NULL,'plot','407',NULL,'plot','409',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1317,50,'409','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','428',NULL,'plot','408',NULL,'plot','410',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1318,50,'410','plot','27',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'West','road',NULL,30.00,'plot','427',NULL,'plot','409',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1319,50,'411','plot','28',NULL,NULL,0,160.46,26.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','426',NULL,'road',NULL,30.00,'plot','412',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1320,50,'412','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Registry',0,'West','road',NULL,30.00,'plot','425',NULL,'plot','411',NULL,'plot','413',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1321,50,'413','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Full Payment-1',0,'West','road',NULL,30.00,'plot','424',NULL,'plot','412',NULL,'plot','414',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1322,50,'414','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Full Payment-1',0,'West','road',NULL,30.00,'plot','423',NULL,'plot','413',NULL,'plot','415',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1323,50,'415','plot','28',NULL,NULL,0,160.46,26.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','422',NULL,'plot','414',NULL,'plot','416',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1324,50,'416','plot','28',NULL,NULL,0,160.46,26.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','421',NULL,'plot','415',NULL,'plot','417',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1325,50,'417','plot','28',NULL,NULL,0,160.46,26.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','420',NULL,'plot','416',NULL,'plot','418',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1326,50,'418','plot','28',NULL,NULL,0,160.46,26.25,55.00,NULL,0,'West','road',NULL,30.00,'plot','419',NULL,'plot','417',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1327,50,'419','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','418',NULL,'road',NULL,30.00,'plot','420',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1328,50,'420','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','417',NULL,'plot','419',NULL,'plot','421',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1329,50,'421','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','416',NULL,'plot','420',NULL,'plot','422',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1330,50,'422','plot','28',NULL,NULL,0,160.46,26.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','415',NULL,'plot','421',NULL,'plot','423',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1331,50,'423','plot','28',NULL,NULL,0,160.46,26.25,55.00,NULL,0,'East','road',NULL,30.00,'plot','414',NULL,'plot','422',NULL,'plot','424',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1332,50,'424','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','413',NULL,'plot','423',NULL,'plot','425',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1333,50,'425','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','412',NULL,'plot','424',NULL,'plot','426',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1334,50,'426','plot','28',NULL,NULL,0,160.46,26.25,55.00,'Registry',0,'East','road',NULL,30.00,'plot','411',NULL,'plot','425',NULL,'plot','427',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1335,50,'427','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'East','road',NULL,30.00,'plot','410',NULL,'road',NULL,30.00,'plot','428',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1336,50,'428','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'East','road',NULL,30.00,'plot','409',NULL,'plot','427',NULL,'plot','429',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1337,50,'429','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Lokesh Mangla',0,'East','road',NULL,30.00,'plot','408',NULL,'plot','428',NULL,'plot','430',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1338,50,'430','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'East','road',NULL,30.00,'plot','407',NULL,'plot','429',NULL,'plot','431',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1339,50,'431','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'East','road',NULL,30.00,'plot','406',NULL,'plot','430',NULL,'plot','432',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1340,50,'432','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'East','road',NULL,30.00,'plot','405',NULL,'plot','431',NULL,'plot','433',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1341,50,'433','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'East','road',NULL,30.00,'plot','404',NULL,'plot','432',NULL,'plot','434',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1342,50,'434','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'East','road',NULL,30.00,'plot','403',NULL,'plot','433',NULL,'plot','435',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1343,50,'435','plot','29',NULL,NULL,0,150.25,24.58,55.00,'Registry',0,'East','road',NULL,30.00,'plot','402',NULL,'plot','434',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1344,50,'436','plot','30',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'West','road',NULL,30.00,'plot','463',NULL,'boundary_wall',NULL,NULL,'plot','437',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1345,50,'437','plot','30',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'West','road',NULL,30.00,'plot','462',NULL,'plot','436',NULL,'plot','438',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1346,50,'438','plot','30',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'West','road',NULL,30.00,'plot','461',NULL,'plot','437',NULL,'plot','439',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1347,50,'439','plot','30',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'West','road',NULL,30.00,'plot','460',NULL,'plot','438',NULL,'plot','440',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1348,50,'440','plot','30',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'West','road',NULL,30.00,'plot','459',NULL,'plot','439',NULL,'plot','441',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1349,50,'441','plot','30',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'West','road',NULL,30.00,'plot','458',NULL,'plot','440',NULL,'plot','442',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1350,50,'442','plot','30',NULL,NULL,0,182.83,29.91,55.00,'Registry',0,'West','road',NULL,30.00,'plot','457',NULL,'plot','441',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1351,50,'443','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'West','road',NULL,30.00,'plot','456',NULL,'road',NULL,30.00,'plot','444',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1352,50,'444','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'West','road',NULL,30.00,'plot','455',NULL,'plot','443',NULL,'plot','445',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1353,50,'445','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'West','road',NULL,30.00,'plot','454',NULL,'plot','444',NULL,'plot','446',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1354,50,'446','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'West','road',NULL,30.00,'plot','453',NULL,'plot','445',NULL,'plot','447',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1355,50,'447','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'West','road',NULL,30.00,'plot','452',NULL,'plot','446',NULL,'plot','448',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1356,50,'448','plot','31',NULL,NULL,0,183.38,30.00,55.00,'Registry',0,'West','road',NULL,30.00,'plot','451',NULL,'plot','447',NULL,'plot','449',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1357,50,'449','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'West','road',NULL,30.00,'plot','450',NULL,'plot','448',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1358,50,'450','plot','31',NULL,NULL,0,183.38,30.00,55.00,'Registry',0,'East','road',NULL,30.00,'plot','449',NULL,'road',NULL,30.00,'plot','451',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1359,50,'451','plot','31',NULL,NULL,0,183.38,30.00,55.00,'Registry',0,'East','road',NULL,30.00,'plot','448',NULL,'plot','450',NULL,'plot','452',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1360,50,'452','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'East','road',NULL,30.00,'plot','447',NULL,'plot','451',NULL,'plot','453',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1361,50,'453','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'East','road',NULL,30.00,'plot','446',NULL,'plot','452',NULL,'plot','454',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1362,50,'454','plot','31',NULL,NULL,0,183.38,30.00,55.00,'Registry',0,'East','road',NULL,30.00,'plot','445',NULL,'plot','453',NULL,'plot','455',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1363,50,'455','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'East','road',NULL,30.00,'plot','444',NULL,'plot','454',NULL,'plot','456',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1364,50,'456','plot','31',NULL,NULL,0,183.38,30.00,55.00,NULL,0,'East','road',NULL,30.00,'plot','443',NULL,'plot','455',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1365,50,'457','plot','32',NULL,NULL,0,182.83,29.91,55.00,'Registry',0,'East','road',NULL,30.00,'plot','442',NULL,'road',NULL,30.00,'plot','458',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1366,50,'458','plot','32',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'East','road',NULL,30.00,'plot','441',NULL,'plot','457',NULL,'plot','459',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1367,50,'459','plot','32',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'East','road',NULL,30.00,'plot','440',NULL,'plot','458',NULL,'plot','460',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1368,50,'460','plot','32',NULL,NULL,0,182.83,29.91,55.00,'Full Payment-1',0,'East','road',NULL,30.00,'plot','439',NULL,'plot','459',NULL,'plot','461',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1369,50,'461','plot','32',NULL,NULL,0,182.83,29.91,55.00,'Full Payment-1',0,'East','road',NULL,30.00,'plot','438',NULL,'plot','460',NULL,'plot','462',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1370,50,'462','plot','32',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'East','road',NULL,30.00,'plot','437',NULL,'plot','461',NULL,'plot','463',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1371,50,'463','plot','32',NULL,NULL,0,182.83,29.91,55.00,NULL,0,'East','road',NULL,30.00,'plot','436',NULL,'plot','462',NULL,'boundary_wall',NULL,NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1372,50,'464','plot','33',NULL,NULL,0,124.57,29.12,38.50,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'road',NULL,30.00,'plot','465',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1373,50,'465','plot','33',NULL,NULL,0,125.12,29.12,38.67,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','464',NULL,'plot','466',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1374,50,'466','plot','33',NULL,NULL,0,124.31,29.12,38.42,'Registry',0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','465',NULL,'plot','467',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1375,50,'467','plot','33',NULL,NULL,0,127.80,29.12,39.50,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','466',NULL,'plot','468',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1376,50,'468','plot','33',NULL,NULL,0,126.57,29.12,39.12,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','467',NULL,'plot','469',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1377,50,'469','plot','33',NULL,NULL,0,127.00,29.12,39.25,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','468',NULL,'plot','470',NULL,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none'),(1378,50,'470','plot','33',NULL,NULL,0,127.55,29.12,39.42,NULL,0,'West','road',NULL,30.00,'boundary_wall',NULL,NULL,'plot','469',NULL,'road',NULL,30.00,'manual',0,NULL,NULL,NULL,'available',43,NULL,NULL,NULL,'2026-10-30 14:04:14','2026-10-30 14:04:14','none');
/*!40000 ALTER TABLE `project_plots` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_price_slabs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_price_slabs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `after_sqyd` decimal(12,2) NOT NULL,
  `change_per_sqyd` decimal(12,2) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_price_slabs` WRITE;
/*!40000 ALTER TABLE `project_price_slabs` DISABLE KEYS */;
INSERT INTO `project_price_slabs` VALUES (7,50,25374.00,5000.00,'2026-10-30 16:00:30','2026-10-30 16:00:30');
/*!40000 ALTER TABLE `project_price_slabs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_pricing_tiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_pricing_tiers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `tier_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `start_unit` int unsigned NOT NULL,
  `end_unit` int unsigned NOT NULL,
  `increase_value` decimal(7,4) NOT NULL,
  `increase_type` enum('percentage','amount') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'percentage',
  `increase_step` int unsigned DEFAULT '500',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_pricing_tiers` WRITE;
/*!40000 ALTER TABLE `project_pricing_tiers` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_pricing_tiers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_rank_values`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_rank_values` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `rank_id` int NOT NULL,
  `rank_value` decimal(5,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_project_rank_value` (`project_id`,`rank_id`),
  KEY `fk_project_rank_value_rank` (`rank_id`),
  CONSTRAINT `fk_project_rank_value_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `fk_project_rank_value_rank` FOREIGN KEY (`rank_id`) REFERENCES `ranks` (`rank_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_rank_values` WRITE;
/*!40000 ALTER TABLE `project_rank_values` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_rank_values` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_release_phases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_release_phases` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_open` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = plots in this phase are on sale',
  `notes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `opened_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_phase_name` (`project_id`,`name`),
  KEY `idx_phase_project` (`project_id`,`is_open`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_release_phases` WRITE;
/*!40000 ALTER TABLE `project_release_phases` DISABLE KEYS */;
INSERT INTO `project_release_phases` VALUES (43,50,'Open for sale',1,'Plots added to this project join this phase automatically','2026-10-30 14:04:14','2026-10-30 14:04:14','2026-10-30 14:04:14');
/*!40000 ALTER TABLE `project_release_phases` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_project_setting` (`project_id`,`key`),
  KEY `idx_project_settings_project` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='per-project overrides; absent row = inherit the company value';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_settings` WRITE;
/*!40000 ALTER TABLE `project_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_user_access`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_user_access` (
  `id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `user_id` int NOT NULL,
  `granted_by` int DEFAULT NULL COMMENT 'admin/company user who granted it',
  `granted_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `revoked_by` int DEFAULT NULL,
  `revoked_at` datetime DEFAULT NULL COMMENT 'NULL = access is live',
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_project_user` (`project_id`,`user_id`),
  KEY `idx_pua_user` (`user_id`),
  KEY `idx_pua_project` (`project_id`),
  KEY `idx_pua_live` (`project_id`,`revoked_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='per-member access to projects whose access_mode = selected';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_user_access` WRITE;
/*!40000 ALTER TABLE `project_user_access` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_user_access` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `is_processing_payment` tinyint(1) NOT NULL DEFAULT '0',
  `project_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `khasra_number` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `project_size_unit` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'e.g., Sq. Meters',
  `project_size` decimal(15,2) NOT NULL COMMENT 'Total project size in Sq. Meters',
  `total_units` int unsigned NOT NULL,
  `units_sold` int unsigned NOT NULL DEFAULT '0',
  `resale_units` int NOT NULL DEFAULT '0' COMMENT 'Units returned to inventory via refund or admin cancellation (non-payment), available for resale',
  `unit_base_price` decimal(15,2) NOT NULL,
  `min_withdrawal_value` int NOT NULL,
  `project_base_percent` float(4,2) NOT NULL,
  `price_increase_unit` enum('percentage','amount') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `price_increase_value` decimal(7,2) DEFAULT NULL,
  `price_increase_threshold` int unsigned NOT NULL COMMENT 'Increase after how many units are sold',
  `project_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `state` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pin_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `country` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'HTML description of the project',
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Google Maps URL or coordinates',
  `map` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT '3D map URL or embed code',
  `project_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin COMMENT 'Array of image URLs for the project',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `project_type` enum('unit','plot','housing','both') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'unit',
  `property_types` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('active','disabled','sold_out','completed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'active' COMMENT 'only active allows new purchases',
  `status_locked` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin set status by hand; auto sold-out sync must not change it',
  `status_note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'optional reason, shown to admins',
  `status_changed_at` datetime DEFAULT NULL,
  `list_unit_price` decimal(15,2) DEFAULT NULL COMMENT 'Pre-discount list price per unit/sq.yd; NULL = same as unit_base_price',
  `launch_discount_per_unit` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT 'Per-unit launch discount; effective = list - discount = unit_base_price',
  `access_mode` enum('all','selected') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'selected' COMMENT 'all = open to every member; selected = only project_user_access rows',
  `token_amount` decimal(15,2) DEFAULT NULL,
  `edc_per_sqyd` decimal(12,2) NOT NULL DEFAULT '0.00',
  `maintenance_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `maintenance_label` varchar(60) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `plc_single_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `plc_double_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `idx_projects_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (50,0,'Nivara Grand',NULL,'Sq. Yards',66950.82,66951,108,0,15950.00,500,0.00,'percentage',0.00,500,'Keshwana Rajput','Behror-Kotputl','Rajasthan','303108','India','Plots for sales ','https://maps.app.goo.gl/zdo9yAVg5SbeRiCu5','','[\"uploads\\/projects\\/1793349254_b86966051dcab9c131ff.png\"]','2026-10-30 14:04:14','2026-10-30 16:00:30','both','res_plot,com_plot,res_house,com_building','active',0,NULL,NULL,21000.00,5050.00,'all',NULL,100.00,20000.00,'2',10.00,15.00);
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `properties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `properties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `area_per_unit` decimal(10,2) NOT NULL,
  `unit_base_price` decimal(10,2) NOT NULL,
  `status` enum('available','on_hold','sold') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `properties` WRITE;
/*!40000 ALTER TABLE `properties` DISABLE KEYS */;
/*!40000 ALTER TABLE `properties` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `rank_upgrades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rank_upgrades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'The ID of the user who received the rank upgrade.',
  `previous_rank_id` int DEFAULT NULL COMMENT 'The ID of the user''s previous rank.',
  `new_rank_id` int NOT NULL COMMENT 'The ID of the new rank achieved.',
  `rewards` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reward_pic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '	 public/uploads/dummy-image-gray.png',
  `upgraded_by` int NOT NULL COMMENT 'User Id upgrading the user Rank. 1 (ADMIN) for all new regisrtations. Put NEW in comments column.\r\nUSER_ID for all other upgrades. If Auto Upgrade - put AUTO in comments.',
  `upgrade_mode` enum('Auto','Manual') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `comments` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `upgraded_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'The timestamp when the rank upgrade occurred.',
  PRIMARY KEY (`id`),
  KEY `fk_rank_upgrades_user_id` (`user_id`),
  KEY `fk_rank_upgrades_new_rank` (`new_rank_id`),
  KEY `fk_rank_upgrades_previous_rank` (`previous_rank_id`),
  CONSTRAINT `fk_rank_upgrades_new_rank` FOREIGN KEY (`new_rank_id`) REFERENCES `ranks` (`rank_id`),
  CONSTRAINT `fk_rank_upgrades_previous_rank` FOREIGN KEY (`previous_rank_id`) REFERENCES `ranks` (`rank_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Stores a historical record of user rank upgrades, with a link to rank details.';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `rank_upgrades` WRITE;
/*!40000 ALTER TABLE `rank_upgrades` DISABLE KEYS */;
INSERT INTO `rank_upgrades` VALUES (1,4,22,23,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png',4,'Auto','Auto upgrade on project 2 team volume: 91000','2026-10-15 10:44:36','2026-10-15 16:14:36'),(2,2,23,24,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png',2,'Auto','Auto upgrade on project 3 team volume: 1635900','2026-10-15 11:07:27','2026-10-15 16:37:27'),(3,4,23,24,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png',4,'Auto','Auto upgrade on project 3 team volume: 1635900','2026-10-15 11:07:27','2026-10-15 16:37:27'),(4,5,22,23,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png',5,'Auto','Auto upgrade on project 2 team volume: 91000','2026-10-15 11:19:28','2026-10-15 16:49:28'),(5,5,23,24,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png',5,'Auto','Auto upgrade on project 2 team volume: 2110500','2026-10-16 07:42:41','2026-10-16 13:12:41'),(6,2,24,25,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg',1,'Auto','Manual Rank Upgrade','2026-10-19 09:26:48','2026-10-22 16:16:13'),(7,2,24,46,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg',1,'Manual','Manual Rank Upgrade','2026-10-19 09:26:48','2026-10-19 14:56:48'),(8,4,24,25,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg',4,'Auto','Auto upgrade on project 2 team volume: 9743000','2026-10-22 10:46:13','2026-10-22 16:16:13'),(9,2,25,26,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg',2,'Auto','Auto upgrade on project 2 team volume: 11048500','2026-10-27 10:21:48','2026-10-27 15:51:48'),(10,4,25,26,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg',4,'Auto','Auto upgrade on project 2 team volume: 11377000','2026-10-28 08:27:09','2026-10-28 13:57:09');
/*!40000 ALTER TABLE `rank_upgrades` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ranks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ranks` (
  `rank_id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `rank_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `rank_value` float(4,2) NOT NULL,
  `rank_inr_value` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `award_in_inr` float DEFAULT '0',
  `weekleg_min_value` float DEFAULT '0',
  `rewards` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reward_pic` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`rank_id`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ranks` WRITE;
/*!40000 ALTER TABLE `ranks` DISABLE KEYS */;
INSERT INTO `ranks` VALUES (22,1,'starter',3.00,'0',0,0,'NA',NULL),(23,1,'User',4.00,'0',0,0,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png'),(24,1,'Consultant',5.00,'2100000',0,330000,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png'),(25,1,'Leader',6.00,'5500000',0,1650000,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg'),(26,1,'Team Leader',7.00,'11000000',0,3300000,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg'),(27,1,'Asst. Manager',7.50,'110000000',0,33000000,'NA','public/public/uploads/1757156505_c9930b23a77b46110cd0.jpg'),(28,1,'Manager',8.00,'275000000',0,82500000,'NA','public/public/uploads/1757926837_efdd08ec85575c1049d9.jpg'),(29,1,'General Manager',8.50,'550000000',0,165000000,'NA','public/public/uploads/1757156753_1aa7c63e2c403654c8c3.jpg'),(30,1,'Sr. General Manager',9.00,'1000000000',0,300000000,'NA','public/public/uploads/1757156213_51d836d221e8a10bbec2.jpg'),(31,1,'Vice President',9.50,'2500000000',0,750000000,'NA','public/public/uploads/1757926903_9118c967458cde48b7e2.jpg'),(32,1,'Sr. Vice President',10.00,'5000000000',0,1500000000,'NA','public/public/uploads/1757156181_4df7a159899a012e0645.jpg'),(33,1,'Ass. Executive Director Sales',10.50,'7500000000',0,2250000000,'NA','public/public/uploads/1757156168_7ce0a74a27db59a8b718.jpg'),(34,1,'Excutive Director Sales',11.00,'10000000000',0,3000000000,'NA',NULL),(35,1,'Sr. Excutive Director Sales',11.50,'15000000000',0,4500000000,'NA',NULL),(36,1,'Chief Executive Director Sales',12.00,'20000000000',0,6000000000,'NA',NULL),(37,1,'The Brokrs | Gold',12.50,'30000000000',0,9000000000,'NA',NULL),(38,1,'The Brokrs | Platinum',13.00,'40000000000',0,12000000000,'NA',NULL),(39,1,'The Brokrs | Diamond',13.50,'50000000000',0,15000000000,'NA',NULL),(40,1,'The Brokrs | Sapphire',14.00,'60000000000',0,18000000000,'NA',NULL),(41,1,'The Brokrs | Emerald',14.50,'75000000000',0,22500000000,'NA',NULL),(42,1,'The Brokrs | Crown',15.00,'100000000000',0,30000000000,'NA',NULL),(43,2,'starter',3.00,'0',0,0,'NA',NULL),(44,2,'User',4.00,'0',0,0,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png'),(45,2,'Consultant',5.00,'1100000',0,330000,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png'),(46,2,'Leader',6.00,'5500000',0,1650000,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg'),(47,2,'Team Leader',7.00,'11000000',0,3300000,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg'),(48,2,'Asst. Manager',7.50,'110000000',0,33000000,'NA','public/public/uploads/1757156505_c9930b23a77b46110cd0.jpg'),(49,2,'Manager',8.00,'275000000',0,82500000,'NA','public/public/uploads/1757926837_efdd08ec85575c1049d9.jpg'),(50,2,'General Manager',8.50,'550000000',0,165000000,'NA','public/public/uploads/1757156753_1aa7c63e2c403654c8c3.jpg'),(51,2,'Sr. General Manager',9.00,'1000000000',0,300000000,'NA','public/public/uploads/1757156213_51d836d221e8a10bbec2.jpg'),(52,2,'Vice President',9.50,'2500000000',0,750000000,'NA','public/public/uploads/1757926903_9118c967458cde48b7e2.jpg'),(53,2,'Sr. Vice President',10.00,'5000000000',0,1500000000,'NA','public/public/uploads/1757156181_4df7a159899a012e0645.jpg'),(54,2,'Ass. Executive Director Sales',10.50,'7500000000',0,2250000000,'NA','public/public/uploads/1757156168_7ce0a74a27db59a8b718.jpg'),(55,2,'Excutive Director Sales',11.00,'10000000000',0,3000000000,'NA',NULL),(56,2,'Sr. Excutive Director Sales',11.50,'15000000000',0,4500000000,'NA',NULL),(57,2,'Chief Executive Director Sales',12.00,'20000000000',0,6000000000,'NA',NULL),(58,2,'The Brokrs | Gold',12.50,'30000000000',0,9000000000,'NA',NULL),(59,2,'The Brokrs | Platinum',13.00,'40000000000',0,12000000000,'NA',NULL),(60,2,'The Brokrs | Diamond',13.50,'50000000000',0,15000000000,'NA',NULL),(61,2,'The Brokrs | Sapphire',14.00,'60000000000',0,18000000000,'NA',NULL),(62,2,'The Brokrs | Emerald',14.50,'75000000000',0,22500000000,'NA',NULL),(63,2,'The Brokrs | Crown',15.00,'100000000000',0,30000000000,'NA',NULL);
/*!40000 ALTER TABLE `ranks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `refund_pack_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `refund_pack_documents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `refund_code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `file_path` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `amount_paid` decimal(12,2) DEFAULT NULL,
  `admin_charges` decimal(12,2) DEFAULT NULL,
  `commission_lien` decimal(12,2) DEFAULT NULL,
  `amount_refundable` decimal(12,2) DEFAULT NULL,
  `generated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rpd_user_sale` (`user_id`,`sale_id`),
  KEY `idx_rpd_sale` (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `refund_pack_documents` WRITE;
/*!40000 ALTER TABLE `refund_pack_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `refund_pack_documents` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `refund_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `refund_payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `refund_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reference` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instrument_date` date DEFAULT NULL,
  `notes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `recorded_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rp_refund` (`refund_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `refund_payments` WRITE;
/*!40000 ALTER TABLE `refund_payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `refund_payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `refunds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `refunds` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `refund_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Human-readable id, e.g. GSIPL-RF-00001',
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Original sale being refunded',
  `user_id` int NOT NULL COMMENT 'Original owner being refunded',
  `project_id` int NOT NULL,
  `units` int NOT NULL DEFAULT '0' COMMENT 'Units being refunded / cancelled',
  `source` enum('refund','cancellation') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'refund' COMMENT 'refund = user requested; cancellation = admin cancelled for non-payment',
  `amount_paid` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Total verified amount the user paid for this sale',
  `commission_recovered` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Commission clawed back from the network',
  `admin_charges` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'units * refund_admin_cost_per_unit',
  `tds_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'TDS already deducted/deposited for the sale',
  `amount_refundable` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Computed amount due back to the user',
  `amount_refunded` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount actually paid back to the user',
  `user_dues` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Net amount still owed TO the user',
  `company_dues` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Net amount still recoverable BY the company',
  `status` enum('pending','processing','completed','rejected','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `transaction_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `proof` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Refund payment receipt / screenshot path',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `request_document` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'User-uploaded single PDF of supporting documents for the refund request',
  `courier_acknowledged` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = user acknowledged couriering hard copies to head office',
  `initiated_by` int DEFAULT NULL COMMENT 'Admin user id who initiated the refund',
  `processed_by` int DEFAULT NULL COMMENT 'Admin user id who completed the refund',
  `requested_at` datetime DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_refund_code` (`refund_code`),
  KEY `idx_refunds_sale` (`sale_id`),
  KEY `idx_refunds_user` (`user_id`),
  KEY `idx_refunds_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `refunds` WRITE;
/*!40000 ALTER TABLE `refunds` DISABLE KEYS */;
/*!40000 ALTER TABLE `refunds` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `registry_available_dates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registry_available_dates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `available_date` date NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `process_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Land Registry',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `time_slots` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `project_id` int DEFAULT NULL COMMENT 'project whose registry calendar this slot belongs to',
  PRIMARY KEY (`id`),
  UNIQUE KEY `available_date` (`available_date`),
  UNIQUE KEY `uq_registry_dates_project_date` (`project_id`,`available_date`),
  KEY `idx_registry_dates_project` (`project_id`,`available_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `registry_available_dates` WRITE;
/*!40000 ALTER TABLE `registry_available_dates` DISABLE KEYS */;
/*!40000 ALTER TABLE `registry_available_dates` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `registry_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registry_bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Pending' COMMENT 'Pending, Confirmed, Cancelled, Processed, Missed	',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `project_id` int DEFAULT NULL COMMENT 'project of the sale being registered',
  `processed_at` datetime DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `scanned_at` datetime DEFAULT NULL,
  `uploaded_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_user_id` (`user_id`),
  KEY `idx_registry_bookings_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `registry_bookings` WRITE;
/*!40000 ALTER TABLE `registry_bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `registry_bookings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `request_dedup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `request_dedup` (
  `k` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`k`),
  KEY `idx_rd_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `request_dedup` WRITE;
/*!40000 ALTER TABLE `request_dedup` DISABLE KEYS */;
INSERT INTO `request_dedup` VALUES ('f13dd525d8e74f2ac6c1f21963b4e407b5db5a2b41b1518391f3cebceec513db','2026-10-28 18:40:31'),('12b0ec1e60a0f645c731f01e7601cdd2ad5e813f291605fffd24aa7cb57ed743','2026-10-28 18:45:22'),('df6e332cb8ac9fbcdd912f6b04c38c0103493dc905e26499c1135e8aa7bebac3','2026-10-29 11:57:30'),('b4b7ccde4d14cb7f141dcb629740c5ef408a5fcb0f241a64bd711d8b91538e83','2026-10-29 12:09:32'),('60fc6f78f584208c29f115edfc64afbc077f6d38a1958dd4cc63adacfc7476b4','2026-10-29 12:41:37'),('dbe3b8e3db9dfb2d05a8d524f5a378366a7660f77373f0611db23a0fb8c04def','2026-10-29 15:55:35'),('7a0aa5daae2a17cc014bce44bd6c261534a2caeb3c0e69b549348214263775c8','2026-10-29 15:57:28'),('24072ad50e9037b4dbf35894ed44225efa08aad4f617a5364e1934747ee53a73','2026-10-29 15:57:56'),('eefc2c66532b5a19920678112f83e185f6d693fd7c17d4182db7c04ae32d906e','2026-10-29 15:58:22'),('4b0cf1d16b87556178f2e885c2faee418296583cda77b4334d40b67160bab501','2026-10-30 11:37:58'),('26d468a9197f5280c9dd10390dddb8f73efbf1fe6df2d63dc0e2b533afd161ae','2026-10-30 11:51:31'),('2fcae16f06a84de34a6cae00869279dd6b68991cb2144857a9657e494574124c','2026-10-30 12:57:13'),('8f38eb6b170503d7419d92ea30eb2c6f862b20a2c95a061473656a9a9af61ffc','2026-10-30 13:38:26'),('158c6769fb4aa7235355d7d12a907667092182b401a224b3f3a519345f08abd8','2026-10-30 13:40:51'),('d58ba007c6615c0b7ae6003a499baa9856e0dc115f445a3518ef938ce57e7dbb','2026-10-30 14:04:14'),('d2c6bea7f0a9e72c401ceb03d31320326e6e4a1c76d003e2eaba329ed85de04d','2026-10-30 14:56:59'),('641c9d6189f2f3851163e9fc422b762db6b79b85c967b774405c89a3d4a84f71','2026-10-30 15:34:14'),('6431c33fd3a703729e6de57fc2f50bff8dbda50e6de8c20fc75fa64547f2e1bf','2026-10-30 15:37:57'),('171264cf0fc2bb809d6113daa610f63de78626964b16b157beca668b3ad77e92','2026-10-30 15:38:20'),('8282432792074aebefc1145f60eee6a48fe51a96616cef2f9b4d3cc64200efe4','2026-10-30 15:39:10'),('014efdecc1d9846cf5e55fc923a93ca0e7ee253ad202e6c78bbf186415a2bebf','2026-10-30 15:39:24'),('3b689b3b79f129dbb0c2ac9848edfa20df767c7bcc71f6b428e73c16505a9e3d','2026-10-30 15:39:51'),('0dbb647d5202b283d82225a0990b4717fedfd4fcae03729b1f9414f859607cac','2026-10-30 16:00:30'),('cbeca9be4933c1f021366e4c895dc6b89042b965999b0406f993e6b17ff5b6bf','2026-10-30 16:20:26');
/*!40000 ALTER TABLE `request_dedup` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `resale_units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resale_units` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `refund_id` int unsigned DEFAULT NULL COMMENT 'FK -> refunds.id (the refund that released these units)',
  `sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Original sale these units came from',
  `project_id` int NOT NULL,
  `original_owner_id` int NOT NULL COMMENT 'User who originally owned the units',
  `units` int NOT NULL DEFAULT '0' COMMENT 'Number of units freed for resale',
  `amount_paid` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount originally paid for these units',
  `amount_refunded` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount refunded to the original owner',
  `user_dues` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Net amount still owed TO the original owner',
  `company_dues` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Net amount still recoverable BY the company',
  `source` enum('refund','cancellation') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'refund',
  `status` enum('available','reserved','resold') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'available' COMMENT 'Resale lifecycle of these units',
  `resold_to` int DEFAULT NULL COMMENT 'New owner user id once resold',
  `resold_sale_id` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'New sale_id once resold',
  `released_date` datetime DEFAULT NULL COMMENT 'When the units were freed for resale',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_resale_refund` (`refund_id`),
  KEY `idx_resale_sale` (`sale_id`),
  KEY `idx_resale_owner` (`original_owner_id`),
  KEY `idx_resale_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `resale_units` WRITE;
/*!40000 ALTER TABLE `resale_units` DISABLE KEYS */;
/*!40000 ALTER TABLE `resale_units` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `roi_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roi_codes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `roi_percent` decimal(5,2) NOT NULL,
  `multiplier_part` decimal(5,4) NOT NULL DEFAULT '1.0000' COMMENT 'Multiplier for Part Pay plan (1.0 = full headline %)',
  `multiplier_90day` decimal(5,4) NOT NULL DEFAULT '1.0000' COMMENT 'Multiplier for 90-Day plan (1.0 = full headline %)',
  `multiplier_emi` decimal(5,4) NOT NULL DEFAULT '0.6667' COMMENT 'Multiplier for Company Instl. plan (2/3 of headline % by default)',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `expires_at` datetime DEFAULT NULL,
  `usage_limit` int NOT NULL DEFAULT '0',
  `times_used` int NOT NULL DEFAULT '0',
  `min_units` int NOT NULL DEFAULT '5',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `project_id` int NOT NULL COMMENT 'ROI codes are project-specific; redeemable only on this project',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_roi_codes_project` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `roi_codes` WRITE;
/*!40000 ALTER TABLE `roi_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `roi_codes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_permissions` (
  `role_id` int NOT NULL,
  `module_id` int NOT NULL,
  `can_view` tinyint(1) NOT NULL DEFAULT '0',
  `can_create` tinyint(1) NOT NULL DEFAULT '0',
  `can_edit` tinyint(1) NOT NULL DEFAULT '0',
  `can_delete` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`role_id`,`module_id`),
  KEY `module_id` (`module_id`),
  CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` VALUES (1,1,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(1,2,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(1,3,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(1,4,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(1,5,1,0,0,0,'2025-07-27 17:12:05','2025-07-27 17:12:05'),(1,6,1,0,1,0,'2025-07-27 17:12:05','2025-07-28 11:17:25'),(1,7,1,1,1,1,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,8,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,9,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,10,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,11,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,12,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,26,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31'),(1,27,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31'),(2,1,1,0,0,0,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(2,2,1,0,1,0,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(2,3,1,0,0,0,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(2,6,1,0,1,0,'2025-07-27 17:12:05','2025-07-28 11:17:32'),(2,7,1,0,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,8,1,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,9,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,10,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,11,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,12,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(3,1,1,0,0,0,'2025-07-27 16:07:35','2025-07-27 16:07:35'),(3,6,1,1,0,0,'2025-07-27 17:12:05','2025-07-28 11:18:13'),(3,7,1,1,1,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,8,1,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,9,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,10,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,11,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,12,1,1,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(4,1,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01'),(4,6,1,1,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29'),(4,7,1,1,1,0,'2025-07-27 16:07:35','2025-08-08 00:12:29'),(4,8,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29'),(4,9,0,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29'),(4,10,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01'),(4,26,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31'),(4,27,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31'),(5,8,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01'),(5,10,1,1,1,0,'2025-07-27 16:07:35','2025-08-08 00:11:01'),(6,2,1,0,1,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Admin','Full administrative access to the system.','2025-07-27 16:07:33','2025-07-27 16:07:33'),(2,'Editor','Can manage content and some user data.','2025-07-27 16:07:33','2025-07-27 16:07:33'),(3,'User','Standard user with basic access.','2025-07-27 16:07:33','2025-07-27 16:07:33'),(4,'Company','Company User with User Access with Purchase of Property or Broker','2025-07-27 16:07:33','2025-07-27 16:07:33'),(5,'AccountsA','Company User with Accounts Access. Verify Payment / Mark Payment as Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07'),(6,'AccountsB','Company User with Accounts Access. Verify Payment / Mark Payment as Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07'),(7,'Verification','Company User to Verify Registered Users (Other than comapny Users). Verify User / Mark Useras Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07'),(8,'WithdrawalA','Company User with Withdrawal Access. First-level verification of member withdrawal requests.','2026-07-02 00:00:00','2026-07-02 00:00:00'),(9,'WithdrawalB','Company User with Withdrawal Access. Second-level (final) verification of member withdrawal requests.','2026-07-02 00:00:00','2026-07-02 00:00:00'),(10,'Registry','Company User with Registry Management access. Manage registry slot bookings and registry documents.','2026-07-02 00:00:00','2026-07-02 00:00:00');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `property_id` int NOT NULL,
  `customer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `customer_contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_sale_price` decimal(12,2) NOT NULL,
  `sale_date` date NOT NULL,
  `payment_status` enum('pending','partial','paid') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `property_id` (`property_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'broker_registration_fee','0','2026-10-15 15:48:21','2026-10-16 18:24:49');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `short_urls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `short_urls` (
  `id` int NOT NULL AUTO_INCREMENT,
  `long_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `short_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `custom_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hits` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `short_code` (`short_code`)
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `short_urls` WRITE;
/*!40000 ALTER TABLE `short_urls` DISABLE KEYS */;
INSERT INTO `short_urls` VALUES (1,'register?ref=4563168757758503','fIjOV2',NULL,0,'2026-10-15 15:40:56'),(2,'register?ref=2170438026232852','yexgRP',NULL,0,'2026-10-15 15:59:35'),(3,'register?ref=5359808518009765','VMhNcM',NULL,1,'2026-10-15 16:01:40'),(4,'register?ref=1044837354838234','6j0Nlk',NULL,0,'2026-10-15 16:44:34'),(5,'register?ref=5359886463','I4PSWx',NULL,0,'2026-10-21 13:02:00'),(6,'register?ref=4563407215','wXtAJc',NULL,0,'2026-10-21 13:09:15'),(7,'register?ref=4563575837','iH5Lzl',NULL,0,'2026-10-21 13:09:40'),(8,'register?ref=4563168757758502','7g5GZY',NULL,0,'2026-10-21 13:25:46'),(9,'register?ref=5359116510','saKjhi',NULL,0,'2026-10-21 17:20:22'),(10,'register?ref=5359681786','Pt8YTr',NULL,0,'2026-10-21 17:38:35'),(11,'register?ref=5359116398','AH0Vxv',NULL,0,'2026-10-21 17:40:34'),(12,'register?ref=5359470197','xYqu6q',NULL,0,'2026-10-21 17:45:19'),(13,'register?ref=5359381606','JIwioS',NULL,0,'2026-10-21 17:48:19'),(14,'register?ref=5359168058','HtOjK1',NULL,0,'2026-10-21 17:56:40'),(15,'register?ref=5359970163','QPmEpr',NULL,0,'2026-10-22 10:06:50'),(16,'register?ref=5359800559','ABjHmX',NULL,0,'2026-10-22 10:20:09'),(17,'register?ref=4563693710','JXP7xp',NULL,0,'2026-10-22 10:20:49'),(18,'register?ref=4563381568','uIRH3e',NULL,0,'2026-10-22 10:25:30'),(19,'register?ref=4563402941','PeUJue',NULL,0,'2026-10-22 10:31:21'),(20,'register?ref=4563496530','t3JBQd',NULL,0,'2026-10-22 10:32:47'),(21,'register?ref=TTBOTH411','VRB1Ai',NULL,0,'2026-10-22 12:37:26'),(22,'register?ref=TTBOTH363','ZOOZXs',NULL,0,'2026-10-22 12:53:55'),(23,'register?ref=TTBOTH955','Eay46h',NULL,0,'2026-10-22 13:36:54'),(24,'register?ref=TTBOTH517','NzUmTh',NULL,0,'2026-10-22 13:45:26'),(25,'register?ref=TTBOTH577','w4fYe0',NULL,0,'2026-10-22 15:40:13'),(26,'register?ref=TTBOTH638','PQJLZ0',NULL,0,'2026-10-22 15:57:21'),(27,'register?ref=TTBOTH768','dzMYkF',NULL,0,'2026-10-22 16:02:08'),(28,'register?ref=TTBOTH235','FR3Sea',NULL,0,'2026-10-26 10:46:28'),(29,'register?ref=TTBOTH650','QeEFWD',NULL,0,'2026-10-26 11:02:30'),(30,'register?ref=TTBOTH485','vovxG0',NULL,0,'2026-10-26 11:05:35'),(31,'register?ref=TTBOTH447','07n86R',NULL,0,'2026-10-26 11:14:44'),(32,'register?ref=TTBOTH951','iCkpGj',NULL,0,'2026-10-26 11:17:53'),(33,'register?ref=TTBOTH374','1H82Q7',NULL,0,'2026-10-26 11:23:37'),(34,'register?ref=TTBOTH781','bO8lwX',NULL,0,'2026-10-26 11:46:47'),(35,'register?ref=TTBOTH413','74uSqu',NULL,0,'2026-10-26 12:02:53'),(36,'register?ref=TTBOTH653','55JZYK',NULL,0,'2026-10-26 12:10:11'),(37,'register?ref=TTBOTH609','J3YtIA',NULL,0,'2026-10-26 16:32:05'),(38,'register?ref=TTBOTH292','nc9fdR',NULL,0,'2026-10-26 16:46:09'),(39,'register?ref=TTBOTH435','qFRvHq',NULL,0,'2026-10-26 16:51:01'),(40,'register?ref=TTBOTH872','MtQ2X0',NULL,0,'2026-10-26 17:02:59'),(41,'register?ref=TTBOTH520','KLqyop',NULL,0,'2026-10-26 17:10:46'),(42,'register?ref=TTBOTH193','vtO5C3',NULL,0,'2026-10-26 17:21:57'),(43,'register?ref=TTBOTH762','MstYQd',NULL,0,'2026-10-27 10:49:46'),(44,'register?ref=TTBOTH621','Rsrafp',NULL,0,'2026-10-27 10:58:37'),(45,'register?ref=TTBOTH914','EkH4vg',NULL,0,'2026-10-27 11:14:44'),(46,'register?ref=TTBOTH370','bmxB4u',NULL,0,'2026-10-27 11:20:04'),(47,'register?ref=TTBOTH737','Hm6Yew',NULL,0,'2026-10-27 11:42:10'),(48,'register?ref=TTBOTH617','Xrmhf1',NULL,0,'2026-10-27 11:51:43'),(49,'register?ref=TTBOTH299','kFFaMR',NULL,0,'2026-10-27 11:56:30'),(50,'register?ref=TTBOTH440','RX9XiR',NULL,0,'2026-10-27 12:05:55'),(51,'register?ref=TTBOTH722','4HauCZ',NULL,0,'2026-10-27 12:18:18'),(52,'register?ref=TTBOTH697','FP0Z04',NULL,0,'2026-10-27 12:20:37'),(53,'register?ref=TTBOTH174','aiqfaU',NULL,0,'2026-10-27 12:29:41'),(54,'register?ref=TTBOTH676','6GUMI1',NULL,0,'2026-10-27 12:46:00'),(55,'register?ref=TTBOTH233','VXkr5g',NULL,0,'2026-10-27 14:58:23'),(56,'register?ref=TTBOTH171','uw6F0V',NULL,0,'2026-10-27 15:30:19'),(57,'register?ref=TTMEM837','IyIODv',NULL,0,'2026-10-27 15:44:09'),(58,'register?ref=TTMEM710','pImKNY',NULL,0,'2026-10-27 17:16:38'),(59,'register?ref=TTMEM481','sOhJ9c',NULL,0,'2026-10-28 13:01:13'),(60,'register?ref=TTMEM945','1Rzjfz',NULL,0,'2026-10-28 13:04:29'),(61,'register?ref=TTMEM989','inNJpK',NULL,0,'2026-10-28 13:07:55'),(62,'register?ref=TTMEM506','NboW0T',NULL,0,'2026-10-28 13:10:59'),(63,'register?ref=TTMEM145','HAOyHP',NULL,0,'2026-10-28 13:25:52'),(64,'register?ref=TTMEM379','mPl9Jl',NULL,0,'2026-10-28 13:57:43'),(65,'register?ref=TTMEM115','TAZSuP',NULL,0,'2026-10-28 14:25:14'),(66,'register?ref=TTMEM589','aZSrIw',NULL,0,'2026-10-29 11:58:44');
/*!40000 ALTER TABLE `short_urls` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tax_rates_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tax_rates_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tds_receivable` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tds_payable` decimal(10,2) NOT NULL DEFAULT '0.00',
  `gst_deductable` decimal(10,2) NOT NULL DEFAULT '0.00',
  `effective_date` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tax_rates_history` WRITE;
/*!40000 ALTER TABLE `tax_rates_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `tax_rates_history` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_gst`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_gst` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'FK → users.id',
  `company_type` enum('Proprietorship','LLC','Private Limited','Public Limited') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Legal structure of the GST-registered entity',
  `gst_number` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '15-character GSTIN',
  `company_pan` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Company PAN — required for LLC / Pvt Ltd / Public Ltd; NULL for Proprietorship (user personal PAN applies)',
  `company_pan_image` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path to uploaded company PAN card image/PDF — NULL for Proprietorship',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `legal_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Registered legal/business name',
  `cin_no` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Company CIN (LLP/Pvt/Public)',
  `registered_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Registered office address',
  `state_code` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'GST state code (first 2 digits of GSTIN); drives CGST+SGST vs IGST',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_gst` (`user_id`),
  CONSTRAINT `fk_user_gst_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='GST registration details for users who are GST registered';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_gst` WRITE;
/*!40000 ALTER TABLE `user_gst` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_gst` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_list_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_list_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `list_id` int NOT NULL,
  `user_id` int NOT NULL,
  `added_by` int DEFAULT NULL,
  `added_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_list_member` (`list_id`,`user_id`),
  KEY `idx_ulm_user` (`user_id`),
  KEY `idx_ulm_list` (`list_id`),
  CONSTRAINT `fk_ulm_list` FOREIGN KEY (`list_id`) REFERENCES `user_lists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='membership of user_lists';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_list_members` WRITE;
/*!40000 ALTER TABLE `user_list_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_list_members` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_lists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_lists` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'hidden from pickers; kept so past uses stay explicable',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_list_name` (`name`),
  KEY `idx_list_archived` (`is_archived`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='named, reusable sets of members';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_lists` WRITE;
/*!40000 ALTER TABLE `user_lists` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_lists` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_project_rank`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_project_rank` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `project_id` int unsigned NOT NULL,
  `rank_id` int NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_project_rank` (`user_id`,`project_id`),
  KEY `fk_user_project_rank_project` (`project_id`),
  KEY `fk_user_project_rank_rank` (`rank_id`),
  CONSTRAINT `fk_user_project_rank_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `fk_user_project_rank_rank` FOREIGN KEY (`rank_id`) REFERENCES `ranks` (`rank_id`),
  CONSTRAINT `fk_user_project_rank_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_project_rank` WRITE;
/*!40000 ALTER TABLE `user_project_rank` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_project_rank` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_project_totals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_project_totals` (
  `user_id` int NOT NULL,
  `project_id` int NOT NULL,
  `team_purchase` decimal(14,2) NOT NULL DEFAULT '0.00',
  `team_size` int NOT NULL DEFAULT '0',
  `team_units` int NOT NULL DEFAULT '0' COMMENT 'units/plots bought by this member and their downline in this project',
  `sold_units` int NOT NULL DEFAULT '0',
  `purchase_value` decimal(14,2) NOT NULL DEFAULT '0.00',
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`,`project_id`),
  KEY `idx_upt_project` (`project_id`),
  KEY `idx_upt_volume` (`project_id`,`team_purchase`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_project_totals` WRITE;
/*!40000 ALTER TABLE `user_project_totals` DISABLE KEYS */;
INSERT INTO `user_project_totals` VALUES (1,50,91000.00,1,108,0,0.00,'2026-10-30 15:39:29'),(2,50,91000.00,1,108,0,0.00,'2026-10-30 15:39:29'),(4,50,91000.00,1,108,108,91000.00,'2026-10-30 15:39:29');
/*!40000 ALTER TABLE `user_project_totals` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `userbank`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `userbank` (
  `id_bank` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `default` tinyint NOT NULL DEFAULT '1' COMMENT '0=DEFAULT | 1=OTHERS',
  `bankname` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bankbranch` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bankifsc` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `accountname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `accountnumber` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `verified_holder_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `is_disabled` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_bank`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `userbank` WRITE;
/*!40000 ALTER TABLE `userbank` DISABLE KEYS */;
INSERT INTO `userbank` VALUES (1,4,0,'Axis Bank','Noida','AIRP0000001 ','Aman Sharma','8081509186342','4c730e36eb7d893aa103e58cca69d7ec','2026-10-21 07:42:29','2026-10-21 07:42:29',1,'Aman Sharma','2026-10-16 11:01:25',0),(2,5,0,'Capital Small Finance Bank','Gurugram','CSFB-1452145','Aman Sharma','12343546356784678','bd1400d79666906412a44cfdf4b4bd2f','2026-10-21 07:15:04','2026-10-21 07:15:04',1,'Aman Sharma','2026-10-21 12:45:04',0);
/*!40000 ALTER TABLE `userbank` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` int NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int unsigned DEFAULT NULL,
  `date_birth` date DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IN',
  `pincode` int DEFAULT NULL,
  `mobile` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `aadhar` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pancard` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aadharfimage` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aadharbimage` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `panimage` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `picture` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/assets/img/default-user.png',
  `email_conf` tinyint NOT NULL DEFAULT '0' COMMENT '0=NOT CONFIRMED | 1=CONFIRMED',
  `sms_conf` tinyint NOT NULL DEFAULT '0' COMMENT '0=Not Conf | 1=Conf',
  `email_code` char(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email Verification Code',
  `sms_code` char(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'SMS Verification Code',
  `email_otp_expires_at` datetime DEFAULT NULL,
  `sms_otp_expires_at` datetime DEFAULT NULL,
  `whatsapp_allow` tinyint NOT NULL DEFAULT '0' COMMENT '0=Not Allowed | 1=Allowed',
  `ref_code` varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID of upper Sponsor in Team',
  `token` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token_expires_at` datetime DEFAULT NULL,
  `profile_upd` int NOT NULL DEFAULT '0' COMMENT '0= Not Updated | 1=Updated',
  `verified` tinyint NOT NULL DEFAULT '0' COMMENT '0=Not Verified| 1=Submit for Verification |2= Verified | 4=ADMIN | 5=Rejected | 6=Pending KYC | 7=Company User | 8=Accounts | 9=User Verifies',
  `rank_id` int DEFAULT NULL,
  `rejection_reason` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `broker_investor` enum('Broker','Investor','NA') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NA',
  `total_income` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_purchase_value` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_withdrawal_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_withdrawal_done` decimal(15,2) NOT NULL DEFAULT '0.00',
  `withdrawal_new_request_count` int NOT NULL DEFAULT '0',
  `withdrawal_request_processed` int NOT NULL DEFAULT '0',
  `total_direct_income` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_passup_income` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_team_purchase` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_team_size` int unsigned NOT NULL DEFAULT '0',
  `todays_team_volume` decimal(15,2) NOT NULL DEFAULT '0.00',
  `todays_powerleg` decimal(15,2) NOT NULL DEFAULT '0.00',
  `todays_weaklegs` decimal(15,2) NOT NULL DEFAULT '0.00',
  `powerleg_id` int DEFAULT NULL,
  `sold_units` int NOT NULL DEFAULT '0',
  `total_team_properties` int NOT NULL DEFAULT '0',
  `is_blocked_for_cn` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 if blocked due to expired credit note non-payment, 0 otherwise',
  `active_credit_note` tinyint NOT NULL DEFAULT '2' COMMENT '0=available | 1=Used | 2=Not Issued | 3= Full Paid',
  `is_gst_registered` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 = Not GST registered | 1 = GST Registered',
  `upgraded_from_broker` tinyint(1) NOT NULL DEFAULT '0',
  `is_partial_pay_allowed` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 = Not Allowed | 1 = Allowed',
  `set_partial_payment` tinyint(1) DEFAULT '0' COMMENT '0 = Not Allowed | 1 = Allowed',
  `broker_url_enabled` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin granted this Investor the Broker referral URL; 0 = hidden (default). Brokers always see it.',
  `can_create_creditnote` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin allowed this verified user to issue credit notes to team members; 0 = not allowed (default)',
  `commission_lien_balance` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT 'Sum of open commission liens; cleared by future commission before payout',
  `user_kind` enum('member','staff') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member' COMMENT 'member = earning member; staff = company/operational user (no referral/income)',
  `refund_request_enabled` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin allows this user to request refunds from their Purchase History; 0 = hidden (default)',
  `entity_type` enum('Individual','Company') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Individual' COMMENT 'Broker/member legal entity type',
  `converted_at` datetime DEFAULT NULL COMMENT 'When an Individual was converted to a Company',
  `parent_company_id` int DEFAULT NULL COMMENT 'Team agent: the owning company users.id (agent never earns)',
  `sourced_by_member` int DEFAULT NULL COMMENT 'Customer: the team agent whose referral link brought them in',
  `can_upgrade_rank` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin-granted: may upgrade downline ranks up to one below own rank',
  `kyc_status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_started' COMMENT 'not_started|pending|verified|failed',
  `aadhaar_verified` tinyint(1) NOT NULL DEFAULT '0',
  `pan_verified` tinyint(1) NOT NULL DEFAULT '0',
  `bank_verified` tinyint(1) NOT NULL DEFAULT '0',
  `gst_verified` tinyint(1) NOT NULL DEFAULT '0',
  `kyc_verified_at` datetime DEFAULT NULL,
  `kyc_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'JSON of provider-verified fields',
  `kyc_ref` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commission_reassign_to` int DEFAULT NULL,
  `is_ledger_account` tinyint(1) NOT NULL DEFAULT '0',
  `online_kyc_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `mobile_otp_expires_at` datetime DEFAULT NULL,
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `can_pay_with_income` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_mobile` (`mobile`),
  UNIQUE KEY `uq_users_aadhar` (`aadhar`),
  UNIQUE KEY `uq_users_pancard` (`pancard`),
  KEY `role_id` (`role_id`),
  KEY `idx_users_parent_company` (`parent_company_id`),
  KEY `idx_users_deleted_at` (`deleted_at`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=128 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@nivaragrand.com','$2y$10$63CqcyQwd111qMh9OfKTieo7JXSRvqruxJRsdVd8jz9cGLYgvDqJO','Admin','User',1,'active','2026-10-15 15:26:32','2026-10-30 16:20:29',NULL,NULL,NULL,NULL,NULL,NULL,'IN',NULL,'9000000000',NULL,NULL,NULL,NULL,NULL,'127.0.0.1','/assets/img/default-user.png',1,1,NULL,NULL,NULL,NULL,0,'4563168757758502',NULL,NULL,NULL,1,4,23,NULL,'NA',0.00,0.00,0.00,0.00,0,0,0.00,0.00,91000.00,4,91000.00,63700.00,0.00,2,0,0,0,2,0,0,0,0,0,0,0.00,'staff',0,'Individual',NULL,NULL,NULL,0,'not_started',0,0,0,0,NULL,NULL,NULL,NULL,0,1,NULL,NULL,0),(2,'broker@nivaragrand.com','$2y$10$IomjAGsqJPo6vHfU.jNV8uV3ZjOegxszvNNbFXf8ceTNxACwdZYHO','Broker','User',3,'active','2026-10-15 15:40:16','2026-10-30 15:39:29',NULL,NULL,'1990-01-01','S/O Test, 12 Demo Street, Test Colony','Gurgaon','HR','IN',122001,'9000000001','879445613214','DCFPA8080T','uploads/7e7b05aa363b486424f541c3084fd08d.png','uploads/062ff28319d3a64f9ddbf4ffcdd95b2c.png','uploads/97ffa327db82fc3c3895bb7ad40f1f34.jpg','127.0.0.1','/assets/img/default-user.png',1,1,NULL,NULL,NULL,NULL,1,'4563168757758503','4563168757758502',NULL,NULL,1,3,26,NULL,'Broker',6370.00,0.00,0.00,0.00,0,0,0.00,0.00,91000.00,3,91000.00,0.00,0.00,4,0,0,0,2,0,0,0,0,0,0,0.00,'member',0,'Individual',NULL,NULL,NULL,0,'verified',1,1,0,0,'2026-10-15 15:50:06','{\"aadhaar_name\":\"VERIFIED AADHAAR NAME\",\"dob\":\"1990-01-01\",\"gender\":\"M\",\"address\":\"S\\/O Test, 12 Demo Street, Test Colony\",\"city\":\"Gurgaon\",\"state\":\"HR\",\"pincode\":\"122001\",\"pan\":\"DCFPA8080T\",\"pan_name\":\"Broker User\"}',NULL,NULL,0,1,NULL,NULL,0),(4,'aman4kvision@gmail.com','$2y$10$mE2OTSKwCIOfcxY5s/HiqeNwgMlWks1Z1eCs7BtJKUK4cqf7.ejaO','Aman','Sharma',3,'active','2026-10-15 16:01:40','2026-10-30 15:40:08',NULL,NULL,'1999-06-18','Plot No. 70','Gurgaram','HR','IN',122001,'8080808080','789487544587','DCFPA4080K',NULL,NULL,NULL,'::1','/uploads/1792993315_fd0b789deda9dded2b36.png',1,0,NULL,'174596',NULL,NULL,1,'5359808518009765','4563168757758503',NULL,NULL,1,3,26,NULL,'Investor',0.00,91000.00,0.00,0.00,0,0,0.00,0.00,91000.00,2,91000.00,0.00,0.00,5,108,0,0,2,0,0,0,0,0,0,0.00,'member',1,'Individual',NULL,NULL,NULL,0,'verified',1,1,1,0,'2026-10-16 11:03:08','{\"aadhaar_name\":\"VERIFIED AADHAAR NAME\",\"dob\":\"1990-01-01\",\"gender\":\"M\",\"address\":\"S\\/O Test, 12 Demo Street, Test Colony\",\"city\":\"Gurgaon\",\"state\":\"HR\",\"pincode\":\"122001\",\"pan\":\"DCFPA4080K\",\"pan_name\":\"Aman Sharma\"}',NULL,NULL,0,1,NULL,NULL,0),(5,'amangsipl@gmail.com','$2y$10$nkNs0WhKGLvQYRVIr5uaBe/nEOeWqupeASSGfYcT0sr.nOLZLdvb2','Aman','Sharma',3,'active','2026-10-15 16:44:34','2026-10-30 13:42:43',NULL,NULL,NULL,NULL,NULL,NULL,'IN',NULL,'8081509186',NULL,NULL,NULL,NULL,NULL,'::1','/assets/img/default-user.png',1,0,NULL,'139249',NULL,NULL,1,'1044837354838234','5359808518009765',NULL,NULL,0,3,24,NULL,'Investor',0.00,0.00,0.00,0.00,0,0,0.00,0.00,0.00,1,0.00,0.00,0.00,NULL,0,0,0,2,0,0,0,0,0,0,0.00,'member',0,'Individual',NULL,NULL,NULL,0,'not_started',0,0,1,0,NULL,NULL,NULL,NULL,0,1,NULL,NULL,0),(127,'account@nivaragrand.com','$2y$10$mX9IOA9xsqNBmZEJaDvgWea7nK0bqo6bnQMHoPWi.zVRkK.mgjDRq','Aman','Sharma',5,'active','2026-10-30 11:37:58','2026-10-30 11:37:58',NULL,NULL,NULL,NULL,NULL,NULL,'IN',NULL,'9817856389',NULL,NULL,NULL,NULL,NULL,'','/assets/img/default-user.png',1,0,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,1,8,NULL,NULL,'NA',0.00,0.00,0.00,0.00,0,0,0.00,0.00,0.00,0,0.00,0.00,0.00,NULL,0,0,0,2,0,0,0,0,0,0,0.00,'staff',0,'Individual',NULL,NULL,NULL,0,'not_started',0,0,0,0,NULL,NULL,NULL,NULL,0,1,NULL,NULL,0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `whatsapp_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `whatsapp_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `provider` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'ttbs | meta — a message id only means something with this',
  `id_user` int DEFAULT NULL COMMENT 'recipient member, when known',
  `project_id` int DEFAULT NULL COMMENT 'project this message is about',
  `to_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'international format, digits only',
  `template_name` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `language_code` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'en',
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci COMMENT 'request body actually sent',
  `status` enum('queued','sent','delivered','read','failed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'queued',
  `provider_msg_id` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'what status webhooks key on',
  `http_code` int DEFAULT NULL,
  `error` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `callback_data` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'round-trips through the provider back to us',
  `sent_by` int DEFAULT NULL COMMENT 'admin who triggered it, NULL for automated',
  `sent_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_wam_user` (`id_user`),
  KEY `idx_wam_status` (`status`),
  KEY `idx_wam_created` (`created_at`),
  KEY `idx_wam_provider_msg` (`provider`,`provider_msg_id`),
  KEY `idx_wam_callback` (`callback_data`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='one row per outbound WhatsApp message attempt';
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `whatsapp_messages` WRITE;
/*!40000 ALTER TABLE `whatsapp_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `whatsapp_messages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `withdrawals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `withdrawals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL COMMENT 'The ID of the user requesting the withdrawal',
  `amount_requested` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT 'The amount of money requested for withdrawal',
  `amount_available` float(15,2) NOT NULL DEFAULT '0.00',
  `amount_released` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_method` enum('Bank Transfer','IMPS','NEFT','Cheque','CC EMI') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Bank Transfer' COMMENT 'The method and type of payment for withdrawal',
  `transaction_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT 'Transaction ID or UTR number',
  `screenshot` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT 'Filename of the uploaded payment screenshot',
  `bankname` varchar(150) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT 'Bank Name transferred to',
  `bankaccount` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT 'Bank Account transferred to',
  `status` enum('pending','processing','completed','rejected') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'The current status of the withdrawal request',
  `income_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin COMMENT 'JSON array of income IDs used for this withdrawal',
  `comments` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci COMMENT 'Reason for rejection, only if status is "rejected"',
  `adjusted_against_creditnote` decimal(12,2) NOT NULL DEFAULT '0.00',
  `requested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp when the withdrawal request was made',
  `serviced_by` int NOT NULL COMMENT 'user_id who approved/rejected',
  `serviced_at` timestamp NULL DEFAULT NULL COMMENT 'Timestamp when the withdrawal request was processed/completed',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Timestamp of last update',
  `bank_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `withdrawals_chk_1` CHECK (json_valid(`income_ids`))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `withdrawals` WRITE;
/*!40000 ALTER TABLE `withdrawals` DISABLE KEYS */;
/*!40000 ALTER TABLE `withdrawals` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

