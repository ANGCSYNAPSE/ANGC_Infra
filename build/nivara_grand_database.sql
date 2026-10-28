-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: angc_infra
-- ------------------------------------------------------
-- Server version	8.0.46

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

--
-- Table structure for table `activity_logs`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=335 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 15:27:27'),(2,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 15:40:51'),(3,2,'Updated own profile : broker@nivaragrand.com',NULL,'profile',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 15:44:43'),(4,NULL,'Verification for Test <testinvestor@example.com> Email Sent','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 3:29:36 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <testinvestor@example.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 15:59:35 +0530\r\nFrom: &quot;GSIPL Group&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: testinvestor@example.com\r\nSubject: =?UTF-8?Q?Verify=20Your=20Email=20Address?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0ab0f27bcd4.23780660@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','email',NULL,'::1','curl/8.21.0','2026-10-15 15:59:40'),(6,NULL,'Verification for Aman <aman4kvision@gmail.com> Email Sent','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 3:31:41 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:01:40 +0530\r\nFrom: &quot;GSIPL Group&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Verify=20Your=20Email=20Address?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0ab8ceb1222.15350595@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','email',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:01:45'),(7,4,'New user registered: aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:01:45'),(8,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:02:32'),(9,2,'User logged out : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:08:39'),(10,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:09:07'),(11,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 3:43:09 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:13:08 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0ae3c73b9f3.08713739@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:13:12'),(12,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:14:36',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:14:36'),(13,NULL,'CRON: Auto rank upgrade | User ID: 4 | Rank: 22 → 23 | via project 2 volume 91000',NULL,'cron',4,'CRON','CLI/Cron','2026-10-15 16:14:36'),(14,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 2 users | Upgraded: 1 | Finished: 2026-10-15 16:14:36',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:14:36'),(15,4,'RoI code \"ROI18\" applied | buyer user_id=4',NULL,'payment',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:32:00'),(16,4,'RoI code \"ROI18\" redeemed | buyer user_id=4 | payment_id=2',NULL,'payment',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:32:34'),(17,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:02:35 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:32:34 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b2ca7698a5.20338332@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:32:39'),(18,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:33:00',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:33:00'),(19,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 2 users | Upgraded: 0 | Finished: 2026-10-15 16:33:00',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:33:00'),(20,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:07:01 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:37:00 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b3d4235ec9.04302369@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:37:05'),(21,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:37:27',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:37:27'),(22,NULL,'CRON: Auto rank upgrade | User ID: 2 | Rank: 23 → 24 | via project 3 volume 1635900',NULL,'cron',2,'CRON','CLI/Cron','2026-10-15 16:37:27'),(23,NULL,'CRON: Auto rank upgrade | User ID: 4 | Rank: 23 → 24 | via project 3 volume 1635900',NULL,'cron',4,'CRON','CLI/Cron','2026-10-15 16:37:27'),(24,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 2 users | Upgraded: 2 | Finished: 2026-10-15 16:37:27',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:37:27'),(25,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:13:04 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:43:03 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a=20Grand?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b53f5e1915.49632099@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:43:07'),(26,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:43:29',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:43:29'),(27,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 2 users | Upgraded: 0 | Finished: 2026-10-15 16:43:29',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:43:29'),(28,NULL,'Verification for Aman <amangsipl@gmail.com> Email Sent','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:14:35 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <amangsipl@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:44:34 +0530\r\nFrom: &quot;GSIPL Group&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: amangsipl@gmail.com\r\nSubject: =?UTF-8?Q?Verify=20Your=20Email=20Address?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b59a763448.99648796@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','email',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:44:38'),(29,5,'New user registered: amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:44:38'),(30,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:45:07'),(31,5,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 4:18:37 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <amangsipl@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 16:48:36 +0530\r\nFrom: &quot;GSIPL App&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: amangsipl@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0b68c780177.61686552@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 16:48:41'),(32,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 16:49:28',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:49:28'),(33,NULL,'CRON: Auto rank upgrade | User ID: 5 | Rank: 22 → 23 | via project 2 volume 91000',NULL,'cron',5,'CRON','CLI/Cron','2026-10-15 16:49:28'),(34,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 1 | Finished: 2026-10-15 16:49:28',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 16:49:28'),(35,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 5:24:41 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 15 Oct 2026 17:54:40 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad0c6085874c4.74126771@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-15 17:54:46'),(36,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-15 17:55:47',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 17:55:47'),(37,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-15 17:55:47',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-15 17:55:47'),(38,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 10:52:04'),(39,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 10:59:07'),(40,4,'Added bank account: Axis Bank',NULL,'userbank',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:00:34'),(41,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:00:58'),(42,4,'Updated own profile : aman4kvision@gmail.com',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:03:23'),(43,1,'Refund request enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:04:18'),(44,1,'Notification Email Sent to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 15, 2026 10:34:20 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Fri, 16 Oct 2026 11:04:18 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?=E2=9C=93=20Refund=20requests=20enabled=20on=20your=20account?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad1b75a6ca054.97218266@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 11:04:24'),(45,5,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 16, 2026 12:41:42 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <amangsipl@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Fri, 16 Oct 2026 13:11:40 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: amangsipl@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a=20Grand?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad1d534a47303.54118313@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 13:11:45'),(46,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-16 13:12:41',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-16 13:12:41'),(47,NULL,'CRON: Auto rank upgrade | User ID: 5 | Rank: 23 → 24 | via project 2 volume 2110500',NULL,'cron',5,'CRON','CLI/Cron','2026-10-16 13:12:41'),(48,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 1 | Finished: 2026-10-16 13:12:41',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-16 13:12:41'),(49,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 15:56:34'),(50,5,'User logged out : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:16:58'),(51,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:20:06'),(52,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:20:09'),(53,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:31:03'),(54,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:32:39'),(55,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:35:55'),(56,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/2.42304.0 Chrome/152.0.7977.149 Safari/537.36 MSIX','2026-10-16 16:38:29'),(57,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:40:08'),(58,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 16:55:21'),(59,4,'User logged out : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 17:12:10'),(60,NULL,'Failed login attempt for: aman4kvision@gmail.com',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 17:12:27'),(61,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-16 17:12:32'),(62,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-16 18:23:13'),(63,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-16 18:26:43'),(64,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-16 18:28:20'),(65,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-16 18:33:37'),(66,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 11:15:59'),(67,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 11:17:23'),(68,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 11:20:00'),(69,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 11:20:20'),(70,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 12:45:55'),(71,2,'Payment Acknowledgement Email Sent Successfully to Broker User','220 smtp.blkprvdr.com SMTP Server ready October 17, 2026 12:17:25 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <broker@nivaragrand.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Sat, 17 Oct 2026 12:47:24 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: broker@nivaragrand.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad32104cd6254.81020614@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 12:47:31'),(72,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-17 12:47:59',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-17 12:47:59'),(73,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-17 12:47:59',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-17 12:47:59'),(74,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 14:20:12'),(75,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 14:20:44'),(76,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 14:20:47'),(77,NULL,'Failed login attempt for: aman4kvision@gmail.com',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 17:42:04'),(78,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-17 17:42:10'),(79,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 10:54:00'),(80,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 10:54:16'),(81,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 10:54:19'),(82,1,'Pay-with-income capability enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:16:23'),(83,1,'Pay-with-income capability disabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:16:29'),(84,1,'Pay-with-income capability enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:16:43'),(85,1,'Pay-with-income capability disabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:18:48'),(86,1,'Pay-with-income capability enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:18:51'),(87,1,'Pay-with-income capability disabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:18:56'),(88,1,'Delayed payment schedule granted for user #4 on NG-A00004 — 3 monthly instalments for 1,904,000.00',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:20:32'),(89,1,'Delayed payment schedule revoked for user #4 on NG-A00004',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 11:20:47'),(90,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','curl/8.21.0','2026-10-19 11:21:14'),(91,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','curl/8.21.0','2026-10-19 11:21:14'),(92,1,'Pay-with-income capability enabled for user #2',NULL,'profile',2,'::1','curl/8.21.0','2026-10-19 11:21:15'),(93,1,'Pay-with-income capability disabled for user #2',NULL,'profile',2,'::1','curl/8.21.0','2026-10-19 11:21:15'),(94,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:08:58'),(95,1,'Pay-with-income capability enabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:14:30'),(96,1,'Pay-with-income capability disabled for user #4',NULL,'profile',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:14:37'),(97,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:36:20'),(98,1,'Notification Email Sent to Broker User','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 1:08:36 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <broker@nivaragrand.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 13:38:35 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: broker@nivaragrand.com\r\nSubject: =?UTF-8?Q?Payments?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5d0035a8b82.97067260@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:38:41'),(99,1,'Notification Email Sent to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 1:08:42 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 13:38:41 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Payments?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5d009627344.01206273@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:38:45'),(100,1,'Notification Email Sent to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 1:08:47 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <amangsipl@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 13:38:45 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: amangsipl@gmail.com\r\nSubject: =?UTF-8?Q?Payments?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5d00de97337.46740317@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 13:38:50'),(101,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 2:22:58 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 14:52:56 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5e170e539e3.38891734@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 14:53:02'),(102,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-19 14:53:24',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:53:24'),(103,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-19 14:53:24',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:53:24'),(104,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 2:25:18 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 14:55:17 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5e1fd0a3046.01427633@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 14:55:21'),(105,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-19 14:55:39',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:55:39'),(106,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-19 14:55:39',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:55:39'),(107,2,'Payment Acknowledgement Email Sent Successfully to Broker User','220 smtp.blkprvdr.com SMTP Server ready October 19, 2026 2:26:16 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.200.11 (122.179.200.11))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <broker@nivaragrand.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 19 Oct 2026 14:56:15 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: broker@nivaragrand.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a=20Grand?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad5e237768829.41567543@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 14:56:20'),(108,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-19 14:56:38',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:56:38'),(109,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-19 14:56:38',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-19 14:56:38'),(110,1,'User:  2. Rank Manually Updated to 25 Successfully',NULL,'profile',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 14:56:48'),(111,4,'User logged out : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 15:25:53'),(112,NULL,'Failed login attempt for: admin@staging.local',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 15:26:01'),(113,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-19 15:26:17'),(114,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:01:54'),(115,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:03:22'),(116,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:03:25'),(117,NULL,'Failed login attempt for: nobody@example.com',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/2.42304.2 Chrome/152.0.7977.149 Safari/537.36 MSIX','2026-10-21 12:08:13'),(118,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::ffff:192.168.1.49','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:27:02'),(119,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:41:11'),(120,5,'Added bank account: Capital Small Finance Bank',NULL,'userbank',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 12:44:14'),(127,NULL,'API failed login for: x@y.com',NULL,'api-auth',NULL,'::1','curl/8.21.0','2026-10-21 13:05:30'),(128,4,'User logged out : aman4kvision@gmail.com',NULL,'auth',4,'::1','curl/8.21.0','2026-10-21 13:05:44'),(134,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::ffff:192.168.1.49','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 13:13:16'),(139,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 13:28:10'),(142,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 16:54:54'),(143,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 16:58:17'),(144,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-21 16:58:20'),(151,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 09:59:58'),(152,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 10:00:02'),(153,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 10:00:40'),(158,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 10:25:24'),(162,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 21, 2026 11:13:57 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.206.59 (122.179.206.59))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.206.59 (122.179.206.59))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 22 Oct 2026 11:43:57 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad9a9a5a85f90.76381679@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 11:44:02'),(163,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-22 11:49:19',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 11:49:19'),(164,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-22 11:49:19',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 11:49:19'),(176,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.3 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-22 13:53:22'),(182,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.3 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-22 15:39:07'),(192,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 22, 2026 3:35:26 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (223.177.176.27 (223.177.176.27))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (223.177.176.27 (223.177.176.27))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 22 Oct 2026 16:05:26 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad9e6ee078c79.70460464@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 16:05:30'),(193,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-22 16:06:03',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 16:06:03'),(194,NULL,'CRON ABORTED: rank:auto-upgrade — no ranks found.','RankModel::findAll() returned empty result.','cron',NULL,'CRON','CLI/Cron','2026-10-22 16:06:03'),(197,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 22, 2026 3:45:37 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (223.177.176.27 (223.177.176.27))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (223.177.176.27 (223.177.176.27))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Thu, 22 Oct 2026 16:15:36 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ad9e950131516.91266410@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-22 16:15:41'),(198,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-22 16:16:13',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 16:16:13'),(199,NULL,'CRON: Auto rank upgrade | User ID: 4 | Rank: 24 → 25 | via project 2 volume 9743000',NULL,'cron',4,'CRON','CLI/Cron','2026-10-22 16:16:13'),(200,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 1 | Finished: 2026-10-22 16:16:13',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-22 16:16:13'),(201,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 10:35:35'),(202,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 10:36:03'),(203,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 10:36:23'),(204,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 10:36:28'),(205,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 10:38:33'),(211,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 11:02:24'),(215,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 11:14:36'),(219,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 11:17:54'),(222,5,'User logged out : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 11:24:18'),(223,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 11:24:24'),(226,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 25, 2026 11:24:55 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Mon, 26 Oct 2026 11:54:55 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6adef237e3ddc1.65421771@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 11:55:02'),(227,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-26 11:58:24',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-26 11:58:24'),(228,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-26 11:58:24',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-26 11:58:24'),(229,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 12:02:49'),(231,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.1623.4 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 12:10:07'),(233,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 14:29:59'),(234,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-26 15:31:09'),(236,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-26 15:39:43'),(253,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:36:05'),(254,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:41:58'),(255,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:42:01'),(256,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 26, 2026 10:13:08 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Tue, 27 Oct 2026 10:43:08 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae032e472fbf3.55281060@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:43:14'),(257,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 26, 2026 10:13:15 PM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Tue, 27 Oct 2026 10:43:15 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae032eb091cc3.67821298@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 10:43:19'),(258,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-27 10:44:39',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 10:44:39'),(259,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-27 10:44:39',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 10:44:39'),(260,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-27 10:44:49',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 10:44:49'),(261,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-27 10:44:49',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 10:44:49'),(262,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-27 10:49:37'),(276,2,'User logged in : broker@nivaragrand.com',NULL,'auth',2,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 12:09:39'),(277,5,'User logged in : amangsipl@gmail.com',NULL,'auth',5,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 12:11:10'),(289,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-27 14:58:19'),(300,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 27, 2026 3:21:16 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Tue, 27 Oct 2026 15:51:15 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae07b1b716509.69206914@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 15:51:21'),(301,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-27 15:51:48',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 15:51:48'),(302,NULL,'CRON: Auto rank upgrade | User ID: 2 | Rank: 25 → 26 | via project 2 volume 11048500',NULL,'cron',2,'CRON','CLI/Cron','2026-10-27 15:51:48'),(303,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 1 | Finished: 2026-10-27 15:51:48',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-27 15:51:48'),(305,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-27 17:20:38'),(309,1,'User logged out : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 17:28:53'),(310,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','2026-10-27 17:28:58'),(311,4,'User logged in : aman4kvision@gmail.com',NULL,'auth',4,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 11:42:36'),(312,1,'Admin used member login, redirected: admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 12:48:57'),(313,1,'Admin logged in : admin@nivaragrand.com',NULL,'auth',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 12:49:00'),(314,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:01:05'),(316,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:04:23'),(318,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:07:46'),(320,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:10:48'),(322,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/3.6556.2 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:25:46'),(326,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 28, 2026 1:26:36 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Wed, 28 Oct 2026 13:56:36 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae1b1bc12a768.30910388@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 13:56:41'),(327,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-28 13:57:09',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-28 13:57:09'),(328,NULL,'CRON: Auto rank upgrade | User ID: 4 | Rank: 25 → 26 | via project 2 volume 11377000',NULL,'cron',4,'CRON','CLI/Cron','2026-10-28 13:57:09'),(329,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 4 users | Upgraded: 1 | Finished: 2026-10-28 13:57:09',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-28 13:57:09'),(330,NULL,'User logged out : ',NULL,'auth',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/4.29.0 Chrome/152.0.7977.167 Safari/537.36 MSIX','2026-10-28 13:57:12'),(332,4,'Payment Acknowledgement Email Sent Successfully to Aman Sharma','220 smtp.blkprvdr.com SMTP Server ready October 28, 2026 1:28:32 AM PDT\r\n<br><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-STARTTLS\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>starttls: 220 Ready to start TLS.\r\n</pre><pre>hello: 250-smtp.blkprvdr.com Hello localhost (122.179.197.6 (122.179.197.6))\r\n250-AUTH LOGIN PLAIN\r\n250-SMTPUTF8\r\n250 SIZE 53477376\r\n</pre><pre>from: 250 Sender <accounts@gsiplgroup.com> OK\r\n</pre><pre>to: 250 Recipient <aman4kvision@gmail.com> OK\r\n</pre><pre>data: 354 Ok Send data ending with <CRLF>.<CRLF>\r\n</pre>250 Message received\r\n<br><pre>quit: 221 smtp.blkprvdr.com closing connection\r\n</pre>Your message has been successfully sent using the following protocol: smtp<br><pre>Date: Wed, 28 Oct 2026 13:58:31 +0530\r\nFrom: &quot;Nivara Grand&quot; &lt;accounts@gsiplgroup.com&gt;\r\nReturn-Path: &lt;accounts@gsiplgroup.com&gt;\r\nTo: aman4kvision@gmail.com\r\nSubject: =?UTF-8?Q?Your=20payment=20is=20under=20varification=20=E2=80=94=20Nivar?= =?UTF-8?Q?a?=\r\nReply-To: &lt;accounts@gsiplgroup.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: accounts@gsiplgroup.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6ae1b22fb6f639.31689840@gsiplgroup.com&gt;\r\nMime-Version: 1.0\r\n\n</pre>','0',0,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','2026-10-28 13:58:36'),(333,NULL,'CRON START: rank:auto-upgrade triggered at 2026-10-28 13:59:20',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-28 13:59:20'),(334,NULL,'CRON COMPLETE: rank:auto-upgrade | Processed: 3 users | Upgraded: 0 | Finished: 2026-10-28 13:59:20',NULL,'cron',NULL,'CRON','CLI/Cron','2026-10-28 13:59:20');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `addon_users`
--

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

--
-- Dumping data for table `addon_users`
--

LOCK TABLES `addon_users` WRITE;
/*!40000 ALTER TABLE `addon_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `addon_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `addresses`
--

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

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `api_clients`
--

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

--
-- Dumping data for table `api_clients`
--

LOCK TABLES `api_clients` WRITE;
/*!40000 ALTER TABLE `api_clients` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banks`
--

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

--
-- Dumping data for table `banks`
--

LOCK TABLES `banks` WRITE;
/*!40000 ALTER TABLE `banks` DISABLE KEYS */;
INSERT INTO `banks` VALUES (1,'State Bank of India',1,'2026-07-10 15:56:05'),(2,'Bank of Baroda',1,'2026-07-10 15:56:05'),(3,'Bank of India',1,'2026-07-10 15:56:05'),(4,'Bank of Maharashtra',1,'2026-07-10 15:56:05'),(5,'Canara Bank',1,'2026-07-10 15:56:05'),(6,'Central Bank of India',1,'2026-07-10 15:56:05'),(7,'Indian Bank',1,'2026-07-10 15:56:05'),(8,'Indian Overseas Bank',1,'2026-07-10 15:56:05'),(9,'Punjab & Sind Bank',1,'2026-07-10 15:56:05'),(10,'Punjab National Bank',1,'2026-07-10 15:56:05'),(11,'UCO Bank',1,'2026-07-10 15:56:05'),(12,'Union Bank of India',1,'2026-07-10 15:56:05'),(13,'Axis Bank',1,'2026-07-10 15:56:05'),(14,'Bandhan Bank',1,'2026-07-10 15:56:05'),(15,'CSB Bank',1,'2026-07-10 15:56:05'),(16,'City Union Bank',1,'2026-07-10 15:56:05'),(17,'DCB Bank',1,'2026-07-10 15:56:05'),(18,'Dhanlaxmi Bank',1,'2026-07-10 15:56:05'),(19,'Federal Bank',1,'2026-07-10 15:56:05'),(20,'HDFC Bank',1,'2026-07-10 15:56:05'),(21,'ICICI Bank',1,'2026-07-10 15:56:05'),(22,'IDBI Bank',1,'2026-07-10 15:56:05'),(23,'IDFC FIRST Bank',1,'2026-07-10 15:56:05'),(24,'IndusInd Bank',1,'2026-07-10 15:56:05'),(25,'Jammu & Kashmir Bank',1,'2026-07-10 15:56:05'),(26,'Karnataka Bank',1,'2026-07-10 15:56:05'),(27,'Karur Vysya Bank',1,'2026-07-10 15:56:05'),(28,'Kotak Mahindra Bank',1,'2026-07-10 15:56:05'),(29,'Nainital Bank',1,'2026-07-10 15:56:05'),(30,'RBL Bank',1,'2026-07-10 15:56:05'),(31,'South Indian Bank',1,'2026-07-10 15:56:05'),(32,'Tamilnad Mercantile Bank',1,'2026-07-10 15:56:05'),(33,'YES Bank',1,'2026-07-10 15:56:05'),(34,'AU Small Finance Bank',1,'2026-07-10 15:56:05'),(35,'Capital Small Finance Bank',1,'2026-07-10 15:56:05'),(36,'ESAF Small Finance Bank',1,'2026-07-10 15:56:05'),(37,'Equitas Small Finance Bank',1,'2026-07-10 15:56:05'),(38,'Fincare Small Finance Bank',1,'2026-07-10 15:56:05'),(39,'Jana Small Finance Bank',1,'2026-07-10 15:56:05'),(40,'North East Small Finance Bank',1,'2026-07-10 15:56:05'),(41,'Shivalik Small Finance Bank',1,'2026-07-10 15:56:05'),(42,'Suryoday Small Finance Bank',1,'2026-07-10 15:56:05'),(43,'Ujjivan Small Finance Bank',1,'2026-07-10 15:56:05'),(44,'Unity Small Finance Bank',1,'2026-07-10 15:56:05'),(45,'Utkarsh Small Finance Bank',1,'2026-07-10 15:56:05'),(46,'Airtel Payments Bank',1,'2026-07-10 15:56:05'),(47,'Fino Payments Bank',1,'2026-07-10 15:56:05'),(48,'India Post Payments Bank',1,'2026-07-10 15:56:05'),(49,'Jio Payments Bank',1,'2026-07-10 15:56:05'),(50,'NSDL Payments Bank',1,'2026-07-10 15:56:05'),(51,'Paytm Payments Bank',1,'2026-07-10 15:56:05');
/*!40000 ALTER TABLE `banks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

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

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cn_adjustments`
--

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

--
-- Dumping data for table `cn_adjustments`
--

LOCK TABLES `cn_adjustments` WRITE;
/*!40000 ALTER TABLE `cn_adjustments` DISABLE KEYS */;
/*!40000 ALTER TABLE `cn_adjustments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commission_liens`
--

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

--
-- Dumping data for table `commission_liens`
--

LOCK TABLES `commission_liens` WRITE;
/*!40000 ALTER TABLE `commission_liens` DISABLE KEYS */;
/*!40000 ALTER TABLE `commission_liens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commission_reversals`
--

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

--
-- Dumping data for table `commission_reversals`
--

LOCK TABLES `commission_reversals` WRITE;
/*!40000 ALTER TABLE `commission_reversals` DISABLE KEYS */;
/*!40000 ALTER TABLE `commission_reversals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_addresses`
--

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

--
-- Dumping data for table `company_addresses`
--

LOCK TABLES `company_addresses` WRITE;
/*!40000 ALTER TABLE `company_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `company_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_bank_accounts`
--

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

--
-- Dumping data for table `company_bank_accounts`
--

LOCK TABLES `company_bank_accounts` WRITE;
/*!40000 ALTER TABLE `company_bank_accounts` DISABLE KEYS */;
INSERT INTO `company_bank_accounts` VALUES (1,'PUNB ','Gurugram','00000000002132','PUNB000905',1,'2026-10-15 16:14:22','2026-10-15 16:14:22');
/*!40000 ALTER TABLE `company_bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_settings`
--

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

--
-- Dumping data for table `company_settings`
--

LOCK TABLES `company_settings` WRITE;
/*!40000 ALTER TABLE `company_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `company_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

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

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `credit_notes`
--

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

--
-- Dumping data for table `credit_notes`
--

LOCK TABLES `credit_notes` WRITE;
/*!40000 ALTER TABLE `credit_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `credit_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_tokens`
--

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

--
-- Dumping data for table `device_tokens`
--

LOCK TABLES `device_tokens` WRITE;
/*!40000 ALTER TABLE `device_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `device_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `income_adjustments`
--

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

--
-- Dumping data for table `income_adjustments`
--

LOCK TABLES `income_adjustments` WRITE;
/*!40000 ALTER TABLE `income_adjustments` DISABLE KEYS */;
/*!40000 ALTER TABLE `income_adjustments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `incomes`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `incomes`
--

LOCK TABLES `incomes` WRITE;
/*!40000 ALTER TABLE `incomes` DISABLE KEYS */;
INSERT INTO `incomes` VALUES (1,2,1,2,'direct','{\"payment_id\":\"1\",\"source_user_id\":\"4\",\"rank_differential\":\"5.00%\"}',4550.00,0.00,'available','2026-10-15 10:44:36','2026-10-15 10:44:36',5.00,23),(2,0,1,2,'company','{\"payment_id\":\"1\",\"source_user_id\":\"4\",\"company_rate\":\"13%\",\"reason\":\"chain below ceiling\"}',11830.00,0.00,'available','2026-10-15 10:44:36','2026-10-15 10:44:36',13.00,NULL),(3,4,0,2,'reward','{\"reward_id\":\"23\",\"source_user_id\":\"4\",\"rank_differential\":\"22\"}',0.00,0.00,'onhold','2026-10-15 10:44:36','2026-10-15 10:44:36',NULL,NULL),(4,2,2,3,'direct','{\"payment_id\":\"2\",\"source_user_id\":\"4\",\"rank_differential\":\"5.00%\"}',4550.00,0.00,'available','2026-10-15 11:03:00','2026-10-15 11:03:00',5.00,23),(5,0,2,3,'company','{\"payment_id\":\"2\",\"source_user_id\":\"4\",\"company_rate\":\"13%\",\"reason\":\"chain below ceiling\"}',11830.00,0.00,'available','2026-10-15 11:03:00','2026-10-15 11:03:00',13.00,NULL),(6,2,3,3,'direct','{\"payment_id\":\"3\",\"source_user_id\":\"4\",\"rank_differential\":\"5.00%\"}',77245.00,0.00,'available','2026-10-15 11:07:27','2026-10-15 11:07:27',5.00,23),(7,0,3,3,'company','{\"payment_id\":\"3\",\"source_user_id\":\"4\",\"company_rate\":\"13%\",\"reason\":\"chain below ceiling\"}',200837.00,0.00,'available','2026-10-15 11:07:27','2026-10-15 11:07:27',13.00,NULL),(8,2,0,2,'reward','{\"reward_id\":\"24\",\"source_user_id\":\"2\",\"rank_differential\":\"23\"}',0.00,0.00,'onhold','2026-10-15 11:07:27','2026-10-15 11:07:27',NULL,NULL),(9,4,0,2,'reward','{\"reward_id\":\"24\",\"source_user_id\":\"4\",\"rank_differential\":\"23\"}',0.00,0.00,'onhold','2026-10-15 11:07:27','2026-10-15 11:07:27',NULL,NULL),(10,2,4,2,'direct','{\"payment_id\":\"4\",\"source_user_id\":\"4\",\"rank_differential\":\"6.00%\"}',121170.00,0.00,'available','2026-10-15 11:13:29','2026-10-15 11:13:29',6.00,24),(11,0,4,2,'company','{\"payment_id\":\"4\",\"source_user_id\":\"4\",\"company_rate\":\"12%\",\"reason\":\"chain below ceiling\"}',242340.00,0.00,'available','2026-10-15 11:13:29','2026-10-15 11:13:29',12.00,NULL),(12,4,5,2,'direct','{\"payment_id\":\"5\",\"source_user_id\":\"5\",\"rank_differential\":\"6.00%\"}',5460.00,5460.00,'withdrawn','2026-10-15 11:19:28','2026-10-22 05:47:08',6.00,24),(13,0,5,2,'company','{\"payment_id\":\"5\",\"source_user_id\":\"5\",\"company_rate\":\"12%\",\"reason\":\"chain below ceiling\"}',10920.00,0.00,'available','2026-10-15 11:19:28','2026-10-15 11:19:28',12.00,NULL),(14,5,0,2,'reward','{\"reward_id\":\"23\",\"source_user_id\":\"5\",\"rank_differential\":\"22\"}',0.00,0.00,'onhold','2026-10-15 11:19:28','2026-10-15 11:19:28',NULL,NULL),(15,2,6,3,'direct','{\"payment_id\":\"6\",\"source_user_id\":\"4\",\"rank_differential\":\"6.00%\"}',5460.00,0.00,'available','2026-10-15 12:25:47','2026-10-15 12:25:47',6.00,24),(16,0,6,3,'company','{\"payment_id\":\"6\",\"source_user_id\":\"4\",\"company_rate\":\"12%\",\"reason\":\"chain below ceiling\"}',10920.00,0.00,'available','2026-10-15 12:25:47','2026-10-15 12:25:47',12.00,NULL),(17,4,7,2,'direct','{\"payment_id\":\"7\",\"source_user_id\":\"5\",\"rank_differential\":\"6.00%\"}',121170.00,121170.00,'withdrawn','2026-10-16 07:42:41','2026-10-22 05:47:08',6.00,24),(18,0,7,2,'company','{\"payment_id\":\"7\",\"source_user_id\":\"5\",\"company_rate\":\"12%\",\"reason\":\"chain below ceiling\"}',242340.00,0.00,'available','2026-10-16 07:42:41','2026-10-16 07:42:41',12.00,NULL),(19,5,0,2,'reward','{\"reward_id\":\"24\",\"source_user_id\":\"5\",\"rank_differential\":\"23\"}',0.00,0.00,'onhold','2026-10-16 07:42:41','2026-10-16 07:42:41',NULL,NULL),(20,0,8,2,'company','{\"payment_id\":\"8\",\"source_user_id\":\"2\",\"company_rate\":\"18%\",\"reason\":\"chain below ceiling\"}',16380.00,0.00,'available','2026-10-17 07:17:58','2026-10-17 07:17:58',18.00,NULL),(21,2,9,3,'direct','{\"payment_id\":\"9\",\"source_user_id\":\"4\",\"rank_differential\":\"5.00%\"}',47600.00,0.00,'available','2026-10-19 09:23:24','2026-10-19 09:23:24',5.00,24),(22,0,9,3,'company','{\"payment_id\":\"9\",\"source_user_id\":\"4\",\"company_rate\":\"10%\",\"reason\":\"chain below ceiling\"}',95200.00,0.00,'available','2026-10-19 09:23:24','2026-10-19 09:23:24',10.00,NULL),(23,2,10,3,'direct','{\"payment_id\":\"10\",\"source_user_id\":\"4\",\"rank_differential\":\"5.00%\"}',47600.00,0.00,'available','2026-10-19 09:25:39','2026-10-19 09:25:39',5.00,24),(24,0,10,3,'company','{\"payment_id\":\"10\",\"source_user_id\":\"4\",\"company_rate\":\"10%\",\"reason\":\"chain below ceiling\"}',95200.00,0.00,'available','2026-10-19 09:25:39','2026-10-19 09:25:39',10.00,NULL),(25,0,11,2,'company','{\"payment_id\":\"11\",\"source_user_id\":\"2\",\"company_rate\":\"15%\",\"reason\":\"chain below ceiling\"}',150675.00,0.00,'available','2026-10-19 09:26:38','2026-10-19 09:26:38',15.00,NULL),(26,2,12,2,'direct','{\"payment_id\":\"12\",\"source_user_id\":\"4\",\"rank_differential\":\"6.00%\"}',1260.00,0.00,'available','2026-10-22 06:19:19','2026-10-22 06:19:19',6.00,25),(27,0,12,2,'company','{\"payment_id\":\"12\",\"source_user_id\":\"4\",\"company_rate\":\"9%\",\"reason\":\"chain below ceiling\"}',1890.00,0.00,'available','2026-10-22 06:19:19','2026-10-22 06:19:19',9.00,NULL),(28,2,15,2,'direct','{\"payment_id\":\"15\",\"source_user_id\":\"4\",\"rank_differential\":\"0%\"}',0.00,0.00,'available','2026-10-22 10:36:03','2026-10-22 10:36:03',0.00,25),(29,2,16,2,'direct','{\"payment_id\":\"16\",\"source_user_id\":\"4\",\"rank_differential\":\"6.00%\"}',324600.00,0.00,'available','2026-10-22 10:46:12','2026-10-22 10:46:12',6.00,25),(30,0,16,2,'company','{\"payment_id\":\"16\",\"source_user_id\":\"4\",\"company_rate\":\"9%\",\"reason\":\"chain below ceiling\"}',486900.00,0.00,'available','2026-10-22 10:46:12','2026-10-22 10:46:12',9.00,NULL),(31,2,0,1,'reward','{\"reward_id\":\"25\",\"source_user_id\":\"2\",\"rank_differential\":\"25\"}',0.00,0.00,'onhold','2026-10-22 10:46:13','2026-10-22 10:46:13',NULL,NULL),(32,4,0,1,'reward','{\"reward_id\":\"25\",\"source_user_id\":\"4\",\"rank_differential\":\"24\"}',0.00,0.00,'onhold','2026-10-22 10:46:13','2026-10-22 10:46:13',NULL,NULL),(33,2,17,2,'direct','{\"payment_id\":\"17\",\"source_user_id\":\"4\",\"rank_differential\":\"6.00%\"}',6000.00,0.00,'available','2026-10-26 06:28:24','2026-10-26 06:28:24',6.00,25),(34,0,17,2,'company','{\"payment_id\":\"17\",\"source_user_id\":\"4\",\"company_rate\":\"9%\",\"reason\":\"chain below ceiling\"}',9000.00,0.00,'available','2026-10-26 06:28:24','2026-10-26 06:28:24',9.00,NULL),(35,2,18,2,'direct','{\"payment_id\":\"18\",\"source_user_id\":\"4\",\"rank_differential\":\"6.00%\"}',1500.00,0.00,'available','2026-10-27 05:14:39','2026-10-27 05:14:39',6.00,25),(36,0,18,2,'company','{\"payment_id\":\"18\",\"source_user_id\":\"4\",\"company_rate\":\"9%\",\"reason\":\"chain below ceiling\"}',2250.00,0.00,'available','2026-10-27 05:14:39','2026-10-27 05:14:39',9.00,NULL),(37,2,19,2,'direct','{\"payment_id\":\"19\",\"source_user_id\":\"4\",\"rank_differential\":\"6.00%\"}',1500.00,0.00,'available','2026-10-27 05:14:49','2026-10-27 05:14:49',6.00,25),(38,0,19,2,'company','{\"payment_id\":\"19\",\"source_user_id\":\"4\",\"company_rate\":\"9%\",\"reason\":\"chain below ceiling\"}',2250.00,0.00,'available','2026-10-27 05:14:49','2026-10-27 05:14:49',9.00,NULL),(41,2,20,2,'direct','{\"payment_id\":\"20\",\"source_user_id\":\"4\",\"rank_differential\":\"6.00%\"}',3600.00,0.00,'available','2026-10-27 10:21:48','2026-10-27 10:21:48',6.00,25),(42,0,20,2,'company','{\"payment_id\":\"20\",\"source_user_id\":\"4\",\"company_rate\":\"9%\",\"reason\":\"chain below ceiling\"}',5400.00,0.00,'available','2026-10-27 10:21:48','2026-10-27 10:21:48',9.00,NULL),(43,2,0,1,'reward','{\"reward_id\":\"26\",\"source_user_id\":\"2\",\"rank_differential\":\"25\"}',0.00,0.00,'onhold','2026-10-27 10:21:48','2026-10-27 10:21:48',NULL,NULL),(58,2,36,2,'direct','{\"payment_id\":\"36\",\"source_user_id\":\"4\",\"rank_differential\":\"7.00%\"}',99680.00,0.00,'available','2026-10-28 08:27:09','2026-10-28 08:27:09',7.00,26),(59,0,36,2,'company','{\"payment_id\":\"36\",\"source_user_id\":\"4\",\"company_rate\":\"8%\",\"reason\":\"chain below ceiling\"}',113920.00,0.00,'available','2026-10-28 08:27:09','2026-10-28 08:27:09',8.00,NULL),(60,4,0,1,'reward','{\"reward_id\":\"26\",\"source_user_id\":\"4\",\"rank_differential\":\"25\"}',0.00,0.00,'onhold','2026-10-28 08:27:09','2026-10-28 08:27:09',NULL,NULL),(61,2,39,2,'direct','{\"payment_id\":\"39\",\"source_user_id\":\"4\",\"rank_differential\":\"7.00%\"}',7000.00,0.00,'available','2026-10-28 08:29:20','2026-10-28 08:29:20',7.00,26),(62,0,39,2,'company','{\"payment_id\":\"39\",\"source_user_id\":\"4\",\"company_rate\":\"8%\",\"reason\":\"chain below ceiling\"}',8000.00,0.00,'available','2026-10-28 08:29:20','2026-10-28 08:29:20',8.00,NULL);
/*!40000 ALTER TABLE `incomes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kyc_verifications`
--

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

--
-- Dumping data for table `kyc_verifications`
--

LOCK TABLES `kyc_verifications` WRITE;
/*!40000 ALTER TABLE `kyc_verifications` DISABLE KEYS */;
INSERT INTO `kyc_verifications` VALUES (1,'user',2,'pan','success','mock','MOCKPAN-6cef436799','PAN verified.','{\"pan\":\"DCFPA8080T\",\"registered_name\":\"Broker User\",\"provider\":\"mock\"}',2,'2026-10-15 15:44:39'),(2,'user',2,'aadhaar','pending','mock','MOCKAADHAAR-01688e1b922e','OTP sent to the Aadhaar-linked mobile. (Mock OTP: 123456)','{\"aadhaar_last4\":\"3214\",\"provider\":\"mock\"}',2,'2026-10-15 15:44:40'),(3,'user',2,'aadhaar','pending','mock','MOCKAADHAAR-360cc8a1afa8','OTP sent to the Aadhaar-linked mobile. (Mock OTP: 123456)','{\"aadhaar_last4\":\"3214\",\"provider\":\"mock\"}',1,'2026-10-15 15:49:57'),(4,'user',2,'aadhaar','success','mock','MOCKAADHAAR-360cc8a1afa8','Aadhaar verified.','{\"ref\":\"MOCKAADHAAR-360cc8a1afa8\",\"provider\":\"mock\",\"care_of\":\"S\\/O Test\"}',1,'2026-10-15 15:50:06'),(5,'userbank',1,'bank','success','mock','MOCKBANK-e251c1008c','Bank account verified.','{\"account_last4\":\"6342\",\"ifsc\":\"AIRP0000001 \",\"holder\":\"Aman Sharma\",\"provider\":\"mock\"}',1,'2026-10-16 11:01:25'),(6,'user',4,'pan','success','mock','MOCKPAN-4db2685ea0','PAN verified.','{\"pan\":\"DCFPA4080K\",\"registered_name\":\"Aman Sharma\",\"provider\":\"mock\"}',4,'2026-10-16 11:02:57'),(7,'user',4,'aadhaar','pending','mock','MOCKAADHAAR-881d68e15002','OTP sent to the Aadhaar-linked mobile. (Mock OTP: 123456)','{\"aadhaar_last4\":\"4587\",\"provider\":\"mock\"}',4,'2026-10-16 11:02:59'),(8,'user',4,'aadhaar','success','mock','MOCKAADHAAR-881d68e15002','Aadhaar verified.','{\"ref\":\"MOCKAADHAAR-881d68e15002\",\"provider\":\"mock\",\"care_of\":\"S\\/O Test\"}',4,'2026-10-16 11:03:08'),(9,'userbank',2,'bank','success','mock','MOCKBANK-8c9a4becab','Bank account verified.','{\"account_last4\":\"4678\",\"ifsc\":\"CSFB-1452145\",\"holder\":\"Aman Sharma\",\"provider\":\"mock\"}',1,'2026-10-21 12:45:04');
/*!40000 ALTER TABLE `kyc_verifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-09-01-000000','App\\Database\\Migrations\\CreateApplicationSchema','default','App',1792057605,1),(2,'2026-09-07-122000','App\\Database\\Migrations\\AddProjectPlotMapSchema','default','App',1792057612,2),(3,'2026-09-07-153500','App\\Database\\Migrations\\AddBanksReferenceTable','default','App',1792057612,2),(4,'2026-09-07-160000','App\\Database\\Migrations\\NormalizeHybridFarmingProjectText','default','App',1792057612,2),(5,'2026-09-25-170000','App\\Database\\Migrations\\AddUserArchiveFields','default','App',1792057612,2),(6,'2026-10-10-120000','App\\Database\\Migrations\\AddUserBankDisableStatus','default','App',1792057612,2),(7,'2026-10-10-130000','App\\Database\\Migrations\\AddPaymentInvoiceSentStatus','default','App',1792057612,2),(8,'2026-10-10-150000','App\\Database\\Migrations\\AddDuePaymentChannels','default','App',1792057612,2),(9,'2026-10-15-100000','App\\Database\\Migrations\\CompleteNivaraGrandSchema','default','App',1792057612,2),(10,'2026-10-19-100000','App\\Database\\Migrations\\AddCanPayWithIncomeToUsers','default','App',1792409291,3),(11,'2026-10-19-120000','App\\Database\\Migrations\\AddKhasraToProjectPlots','default','App',1792409291,3),(12,'2026-10-19-130000','App\\Database\\Migrations\\AddHousingProjectType','default','App',1792410584,4),(13,'2026-10-19-140000','App\\Database\\Migrations\\AddHouseTypes','default','App',1792411100,5),(14,'2026-10-22-120000','App\\Database\\Migrations\\AddBothProjectType','default','App',1792652680,6),(15,'2026-10-22-130000','App\\Database\\Migrations\\AddHousingMilestonesAndDetails','default','App',1792656189,7),(16,'2026-10-22-140000','App\\Database\\Migrations\\AddHouseConstructionSummary','default','App',1792656642,8),(17,'2026-10-22-140000','App\\Database\\Migrations\\AddHouseCostModes','default','App',1792656836,9),(18,'2026-10-22-150000','App\\Database\\Migrations\\WidenHouseRates','default','App',1792657428,10),(19,'2026-10-22-160000','App\\Database\\Migrations\\AddHouseConstructionGst','default','App',1792658106,11),(20,'2026-10-22-170000','App\\Database\\Migrations\\AddPlotChargesAndStages','default','App',1792663534,12),(21,'2026-10-26-100000','App\\Database\\Migrations\\AddRequestDedup','default','App',1792995321,13),(22,'2026-10-26-110000','App\\Database\\Migrations\\AddHouseTypeBySale','default','App',1792996328,14),(24,'2026-10-27-100000','App\\Database\\Migrations\\AddPaymentPlanKind','default','App',1793093875,15),(25,'2026-10-28-100000','App\\Database\\Migrations\\AddPaymentPlotNo','default','App',1793175630,16);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modules`
--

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

--
-- Dumping data for table `modules`
--

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
INSERT INTO `modules` VALUES (1,'dashboard','Dashboard','Access to the main dashboard.','2025-07-27 16:07:34','2025-07-27 16:07:34'),(2,'users','User Management','Manage user accounts and details.','2025-07-27 16:07:34','2025-07-27 16:07:34'),(3,'roles','Role Management','Manage system roles.','2025-07-27 16:07:34','2025-07-27 16:07:34'),(4,'permissions','Permissions Management','Manage role-based module permissions.','2025-07-27 16:07:34','2025-07-27 16:07:34'),(5,'activity_logs','Activity Logs','View system activity logs.','2025-07-27 17:12:05','2025-07-27 17:12:05'),(6,'profile','My Profile','Manage personal user profile.','2025-07-27 17:12:05','2025-07-27 17:12:05'),(7,'userbank','My Bank Accounts','Manage user bank account details.','2025-07-28 10:21:04','2025-07-28 10:21:04'),(8,'property-manage','Manage Property','Manage Property details.','2025-07-28 10:21:04','2025-07-28 10:21:04'),(9,'settings','Set System Settings','Set System Settings like Maintenance Mode, Email Server, SMS settings etc.','2025-07-28 10:21:04','2025-07-28 10:21:04'),(10,'payment-manage','Manage Payments','Manage Payments - Verify User purchse payemts, verify and release user bonus','2025-07-28 10:21:04','2026-07-10 15:56:05'),(11,'user_ranks','User Rank Management','Manage User Rank - Create / Upgrade user Rank','2025-07-28 10:21:04','2026-07-10 15:56:05'),(12,'withdrawal','Withdrawal Management','Manage User Withdrawals','2025-07-28 10:21:04','2025-07-28 10:21:04'),(13,'admin','Admin Tools',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(14,'banner-manage','Banner Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(15,'coupon-manage','Coupons & Credit Notes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(16,'credit_note','Credit Notes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(17,'income-manage','Income Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(18,'project-manage','Project Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(19,'project_ranks','Project Ranks',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(20,'ranks','Ranks & Rewards',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(21,'registry','Registry Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(22,'roi-manage','RoI Codes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(23,'sale-manage','Sales Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(24,'team-manage','Team Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(25,'network','Network Tree',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05'),(26,'project-access','Project Access','Grant or revoke member access to individual projects.','2026-08-14 12:15:31','2026-08-14 12:15:31'),(27,'user-lists','Member Lists','Create and maintain reusable lists of members.','2026-08-14 12:15:31','2026-08-14 12:15:31');
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_sends`
--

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

--
-- Dumping data for table `notification_sends`
--

LOCK TABLES `notification_sends` WRITE;
/*!40000 ALTER TABLE `notification_sends` DISABLE KEYS */;
INSERT INTO `notification_sends` VALUES (1,'Payments','sdfh sgjh sgjs sfh asdg adfh afh adfh','all','','info',NULL,1,3,3,1,'2026-10-19 13:38:50');
/*!40000 ALTER TABLE `notification_sends` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=125 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,'New Investor registered','Test Investor has registered. Review their details in Users.','user_registered','info','/users/list','user-registered-3','2026-10-16 12:28:35',3,'2026-10-15 15:59:35',NULL),(2,1,'New User Registered','New user Test Investor (testinvestor@example.com) registered and is pending verification.','user_registration','info','http://localhost:8080/users/list',NULL,'2026-10-16 12:28:35',0,'2026-10-15 15:59:40',NULL),(3,1,'New Investor registered','Aman Sharma has registered. Review their details in Users.','user_registered','info','/users/list','user-registered-4','2026-10-16 12:28:35',4,'2026-10-15 16:01:40',NULL),(4,1,'New User Registered','New user Aman Sharma (aman4kvision@gmail.com) registered and is pending verification.','user_registration','info','http://localhost:8080/users/list',NULL,'2026-10-16 12:28:35',0,'2026-10-15 16:01:45',NULL),(5,1,'New payment to verify — NG-A00001','Aman Sharma (5359808518009765) paid ₹91,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-1-staff','2026-10-16 12:28:35',4,'2026-10-15 16:13:08',2),(6,4,'Payment received — NG-A00001','We have recorded your payment of ₹91,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-1','payment-submitted-1','2026-10-16 11:10:29',0,'2026-10-15 16:13:08',2),(7,1,'Payment awaiting bank confirmation — NG-A00001','Aman Sharma (5359808518009765)\'s payment of ₹91,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-1-staff','2026-10-16 12:28:35',1,'2026-10-15 16:13:23',2),(8,4,'Payment details verified — NG-A00001','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-1','payment-details-verified-1','2026-10-16 11:10:29',1,'2026-10-15 16:13:23',2),(9,4,'Payment verified — NG-A00001','Your payment of ₹91,000 has been verified and 100 units are now booked in your name. Your account is active.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-1','payment-verified-1','2026-10-15 16:14:50',1,'2026-10-15 16:14:36',2),(10,4,'Congratulations — you are now User','Your team volume of ₹91,000 has crossed the ₹0 mark, and your rank has been upgraded to User (5%).','rank_upgraded','success','http://localhost:8080/income/rankupgrade','rank-upgraded-4-23','2026-10-16 11:10:29',0,'2026-10-15 16:14:36',2),(11,1,'New payment to verify — NG-A00002','Aman Sharma (5359808518009765) paid ₹91,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-2-staff','2026-10-16 12:28:35',4,'2026-10-15 16:32:34',3),(12,4,'Payment received — NG-A00002','We have recorded your payment of ₹91,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-2','payment-submitted-2','2026-10-16 11:10:29',0,'2026-10-15 16:32:34',3),(13,1,'Payment awaiting bank confirmation — NG-A00002','Aman Sharma (5359808518009765)\'s payment of ₹91,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-2-staff','2026-10-16 12:28:35',1,'2026-10-15 16:32:49',3),(14,4,'Payment details verified — NG-A00002','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-2','payment-details-verified-2','2026-10-16 11:10:29',1,'2026-10-15 16:32:49',3),(15,4,'Payment verified — NG-A00002','Your payment of ₹91,000 has been verified and 95 units are now booked in your name.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-2','payment-verified-2','2026-10-16 11:10:29',1,'2026-10-15 16:33:00',3),(16,1,'Instalment to verify — NG-A00002','Aman Sharma (5359808518009765) paid an instalment of ₹15,44,900 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-3-staff','2026-10-16 12:28:35',4,'2026-10-15 16:37:00',3),(17,4,'Instalment received — NG-A00002','We have recorded your instalment of ₹15,44,900 via neft. Remaining balance: ₹0. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-3','payment-topup-3','2026-10-16 11:10:29',0,'2026-10-15 16:37:00',3),(18,1,'Payment awaiting bank confirmation — NG-A00002','Aman Sharma (5359808518009765)\'s payment of ₹15,44,900 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-3-staff','2026-10-16 12:28:35',1,'2026-10-15 16:37:15',3),(19,4,'Payment details verified — NG-A00002','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-3','payment-details-verified-3','2026-10-16 11:10:29',1,'2026-10-15 16:37:15',3),(20,4,'Payment verified — NG-A00002','Your payment of ₹15,44,900 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-3','payment-verified-3','2026-10-16 11:10:29',1,'2026-10-15 16:37:27',3),(21,2,'Congratulations — you are now Consultant','Your team volume of ₹16,35,900 has crossed the ₹11,00,000 mark, and your rank has been upgraded to Consultant (6%).','rank_upgraded','success','http://localhost:8080/income/rankupgrade','rank-upgraded-2-24','2026-10-16 17:06:13',0,'2026-10-15 16:37:27',3),(22,4,'Congratulations — you are now Consultant','Your team volume of ₹16,35,900 has crossed the ₹11,00,000 mark, and your rank has been upgraded to Consultant (6%).','rank_upgraded','success','http://localhost:8080/income/rankupgrade','rank-upgraded-4-24','2026-10-16 18:23:41',0,'2026-10-15 16:37:27',3),(23,1,'Instalment to verify — NG-A00001','Aman Sharma (5359808518009765) paid an instalment of ₹20,19,500 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-4-staff','2026-10-16 12:28:35',4,'2026-10-15 16:43:03',2),(24,4,'Instalment received — NG-A00001','We have recorded your instalment of ₹20,19,500 via neft. Remaining balance: ₹0. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-4','payment-topup-4','2026-10-16 11:10:29',0,'2026-10-15 16:43:03',2),(25,1,'Payment awaiting bank confirmation — NG-A00001','Aman Sharma (5359808518009765)\'s payment of ₹20,19,500 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-4-staff','2026-10-16 12:28:35',1,'2026-10-15 16:43:18',2),(26,4,'Payment details verified — NG-A00001','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-4','payment-details-verified-4','2026-10-16 11:10:29',1,'2026-10-15 16:43:18',2),(27,4,'Payment verified — NG-A00001','Your payment of ₹20,19,500 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-4','payment-verified-4','2026-10-16 11:10:29',1,'2026-10-15 16:43:29',2),(28,1,'New Investor registered','Aman Sharma has registered. Review their details in Users.','user_registered','info','/users/list','user-registered-5','2026-10-16 12:28:35',5,'2026-10-15 16:44:34',NULL),(29,1,'New User Registered','New user Aman Sharma (amangsipl@gmail.com) registered and is pending verification.','user_registration','info','http://localhost:8080/users/list',NULL,'2026-10-16 12:28:35',0,'2026-10-15 16:44:38',NULL),(30,1,'New payment to verify — NG-A00003','Aman Sharma (1044837354838234) paid ₹91,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-5-staff','2026-10-16 12:28:35',5,'2026-10-15 16:48:36',2),(31,5,'Payment received — NG-A00003','We have recorded your payment of ₹91,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-5','payment-submitted-5','2026-10-16 10:57:30',0,'2026-10-15 16:48:36',2),(32,1,'Payment awaiting bank confirmation — NG-A00003','Aman Sharma (1044837354838234)\'s payment of ₹91,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-5-staff','2026-10-16 12:28:35',1,'2026-10-15 16:49:18',2),(33,5,'Payment details verified — NG-A00003','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-5','payment-details-verified-5','2026-10-16 10:57:30',1,'2026-10-15 16:49:18',2),(34,5,'Payment verified — NG-A00003','Your payment of ₹91,000 has been verified and 100 units are now booked in your name. Your account is active.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-5','payment-verified-5','2026-10-16 10:57:30',1,'2026-10-15 16:49:28',2),(35,5,'Congratulations — you are now User','Your team volume of ₹91,000 has crossed the ₹0 mark, and your rank has been upgraded to User (5%).','rank_upgraded','success','http://localhost:8080/income/rankupgrade','rank-upgraded-5-23','2026-10-16 10:57:30',0,'2026-10-15 16:49:28',2),(36,1,'New payment to verify — NG-A00004','Aman Sharma (5359808518009765) paid ₹91,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-6-staff','2026-10-16 12:28:35',4,'2026-10-15 17:54:40',3),(37,4,'Payment received — NG-A00004','We have recorded your payment of ₹91,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-6','payment-submitted-6','2026-10-16 11:10:29',0,'2026-10-15 17:54:40',3),(38,1,'Payment awaiting bank confirmation — NG-A00004','Aman Sharma (5359808518009765)\'s payment of ₹91,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-6-staff','2026-10-16 12:28:35',1,'2026-10-15 17:55:06',3),(39,4,'Payment details verified — NG-A00004','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-6','payment-details-verified-6','2026-10-16 11:10:29',1,'2026-10-15 17:55:06',3),(40,4,'Payment verified — NG-A00004','Your payment of ₹91,000 has been verified and 95 units are now booked in your name.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-6','payment-verified-6','2026-10-16 11:10:29',1,'2026-10-15 17:55:47',3),(41,4,'Refund requests enabled','Refund requests are now enabled on your account. You can raise one from Purchase History against any completed purchase.','refund_enabled','success','/properties/purchasehistory','refund-enabled-4-2026-10-16','2026-10-16 11:10:29',1,'2026-10-16 11:04:18',NULL),(42,1,'Instalment to verify — NG-A00003','Aman Sharma (1044837354838234) paid an instalment of ₹20,19,500 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-7-staff','2026-10-17 11:20:36',5,'2026-10-16 13:11:40',2),(43,5,'Instalment received — NG-A00003','We have recorded your instalment of ₹20,19,500 via neft. Remaining balance: ₹0. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-7','payment-topup-7','2026-10-16 13:12:57',0,'2026-10-16 13:11:40',2),(44,1,'Payment awaiting bank confirmation — NG-A00003','Aman Sharma (1044837354838234)\'s payment of ₹20,19,500 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-7-staff','2026-10-17 11:20:36',1,'2026-10-16 13:12:30',2),(45,5,'Payment details verified — NG-A00003','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-7','payment-details-verified-7','2026-10-16 13:12:57',1,'2026-10-16 13:12:30',2),(46,5,'Payment verified — NG-A00003','Your payment of ₹20,19,500 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-7','payment-verified-7','2026-10-16 13:12:57',1,'2026-10-16 13:12:41',2),(47,5,'Congratulations — you are now Consultant','Your team volume of ₹21,10,500 has crossed the ₹11,00,000 mark, and your rank has been upgraded to Consultant (6%).','rank_upgraded','success','http://localhost:8080/income/rankupgrade','rank-upgraded-5-24','2026-10-16 13:12:57',0,'2026-10-16 13:12:41',2),(48,1,'New payment to verify — NG-A00005','Broker User (4563168757758503) paid ₹91,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-8-staff','2026-10-19 11:04:33',2,'2026-10-17 12:47:24',2),(49,2,'Payment received — NG-A00005','We have recorded your payment of ₹91,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-8','payment-submitted-8','2026-10-17 12:48:17',0,'2026-10-17 12:47:24',2),(50,1,'Payment awaiting bank confirmation — NG-A00005','Broker User (4563168757758503)\'s payment of ₹91,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-8-staff','2026-10-19 11:04:33',1,'2026-10-17 12:47:48',2),(51,2,'Payment details verified — NG-A00005','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-8','payment-details-verified-8','2026-10-19 13:36:47',1,'2026-10-17 12:47:48',2),(52,2,'Payment verified — NG-A00005','Your payment of ₹91,000 has been verified and 100 units are now booked in your name. Your account is active.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-8','payment-verified-8','2026-10-19 13:36:47',1,'2026-10-17 12:47:58',2),(53,2,'Payments','sdfh sgjh sgjs sfh asdg adfh afh adfh','manual_admin','info',NULL,NULL,'2026-10-19 13:39:03',1,'2026-10-19 13:38:35',NULL),(54,4,'Payments','sdfh sgjh sgjs sfh asdg adfh afh adfh','manual_admin','info',NULL,NULL,'2026-10-19 13:39:16',1,'2026-10-19 13:38:35',NULL),(55,5,'Payments','sdfh sgjh sgjs sfh asdg adfh afh adfh','manual_admin','info',NULL,NULL,'2026-10-26 11:19:41',1,'2026-10-19 13:38:35',NULL),(56,1,'Instalment to verify — NG-A00004','Aman Sharma (5359808518009765) paid an instalment of ₹9,52,000 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-9-staff','2026-10-27 17:23:04',4,'2026-10-19 14:52:56',3),(57,4,'Instalment received — NG-A00004','We have recorded your instalment of ₹9,52,000 via neft. Remaining balance: ₹9,52,000. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-9','payment-topup-9','2026-10-19 16:57:42',0,'2026-10-19 14:52:56',3),(58,1,'Payment awaiting bank confirmation — NG-A00004','Aman Sharma (5359808518009765)\'s payment of ₹9,52,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-9-staff','2026-10-27 17:23:04',1,'2026-10-19 14:53:12',3),(59,4,'Payment details verified — NG-A00004','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-9','payment-details-verified-9','2026-10-19 16:57:42',1,'2026-10-19 14:53:12',3),(60,4,'Payment verified — NG-A00004','Your payment of ₹9,52,000 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-9','payment-verified-9','2026-10-19 16:57:42',1,'2026-10-19 14:53:24',3),(61,1,'Instalment to verify — NG-A00004','Aman Sharma (5359808518009765) paid an instalment of ₹9,52,000 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-10-staff','2026-10-27 17:23:04',4,'2026-10-19 14:55:17',3),(62,4,'Instalment received — NG-A00004','We have recorded your instalment of ₹9,52,000 via neft. Remaining balance: ₹0. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-10','payment-topup-10','2026-10-19 16:57:42',0,'2026-10-19 14:55:17',3),(63,1,'Payment awaiting bank confirmation — NG-A00004','Aman Sharma (5359808518009765)\'s payment of ₹9,52,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-10-staff','2026-10-27 17:23:04',1,'2026-10-19 14:55:28',3),(64,4,'Payment details verified — NG-A00004','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-10','payment-details-verified-10','2026-10-19 16:57:42',1,'2026-10-19 14:55:28',3),(65,4,'Payment verified — NG-A00004','Your payment of ₹9,52,000 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-10','payment-verified-10','2026-10-19 16:57:42',1,'2026-10-19 14:55:39',3),(66,1,'Instalment to verify — NG-A00005','Broker User (4563168757758503) paid an instalment of ₹10,04,500 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-11-staff','2026-10-27 17:23:04',2,'2026-10-19 14:56:15',2),(67,2,'Instalment received — NG-A00005','We have recorded your instalment of ₹10,04,500 via neft. Remaining balance: ₹10,04,500. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-11','payment-topup-11','2026-10-19 15:03:37',0,'2026-10-19 14:56:15',2),(68,1,'Payment awaiting bank confirmation — NG-A00005','Broker User (4563168757758503)\'s payment of ₹10,04,500 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-11-staff','2026-10-27 17:23:04',1,'2026-10-19 14:56:27',2),(69,2,'Payment details verified — NG-A00005','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-11','payment-details-verified-11','2026-10-19 15:03:37',1,'2026-10-19 14:56:27',2),(70,2,'Payment verified — NG-A00005','Your payment of ₹10,04,500 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-11','payment-verified-11','2026-10-19 15:03:37',1,'2026-10-19 14:56:38',2),(71,2,'Rank upgraded — Leader','Congratulations! You have been upgraded to the Leader rank.','rank_upgraded','success','http://localhost:8080/dashboard',NULL,'2026-10-19 15:03:37',1,'2026-10-19 14:56:48',NULL),(72,4,'Withdrawal request submitted','Your withdrawal request of ₹126,630.00 has been submitted and is pending review.','withdrawal','info','http://localhost:8080/withdrawals/pending#wd-1','withdrawal:1:submitted','2026-10-22 10:27:07',0,'2026-10-22 10:26:53',NULL),(73,1,'New withdrawal request','Aman Sharma requested a withdrawal of ₹126,630.00. Please review it.','withdrawal','warning','http://localhost:8080/withdrawals/pending','withdrawal:1:submitted:staff:1','2026-10-27 17:23:04',0,'2026-10-22 10:26:53',NULL),(74,1,'Withdrawal awaiting completion','Aman Sharma\'s withdrawal of ₹126,630.00 was approved and is ready to be completed.','withdrawal','warning','http://localhost:8080/withdrawals/approved','withdrawal:1:approved:staff:1','2026-10-27 17:23:04',0,'2026-10-22 10:27:33',NULL),(75,4,'Withdrawal approved','Your withdrawal request of ₹126,630.00 was approved and is being processed.','withdrawal','success','http://localhost:8080/withdrawals/approved#wd-1','withdrawal:1:processing','2026-10-22 10:30:30',0,'2026-10-22 10:27:33',NULL),(76,4,'Withdrawal completed','Your withdrawal of ₹124,097.40 has been transferred successfully. Transaction ID: 1434534654636.','withdrawal','success','http://localhost:8080/withdrawals/completed#wd-1','withdrawal:1:completed','2026-10-22 11:22:05',0,'2026-10-22 11:17:08',NULL),(77,1,'New payment to verify — NG-A00006','Aman Sharma (5359808518009765) paid ₹21,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-12-staff','2026-10-27 17:23:04',4,'2026-10-22 11:43:57',2),(78,4,'Payment received — NG-A00006','We have recorded your payment of ₹21,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-12','payment-submitted-12','2026-10-22 11:50:55',0,'2026-10-22 11:43:57',2),(79,1,'Payment awaiting bank confirmation — NG-A00006','Aman Sharma (5359808518009765)\'s payment of ₹21,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-12-staff','2026-10-27 17:23:04',1,'2026-10-22 11:49:06',2),(80,4,'Payment details verified — NG-A00006','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-12','payment-details-verified-12','2026-10-22 11:50:55',1,'2026-10-22 11:49:06',2),(81,4,'Payment verified — NG-A00006','Your payment of ₹21,000 has been verified and 100 units are now booked in your name.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-12','payment-verified-12','2026-10-22 11:50:36',1,'2026-10-22 11:49:19',2),(82,1,'New payment to verify — NG-A00007','Aman Sharma (5359808518009765) paid ₹91,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-15-staff','2026-10-27 17:23:04',4,'2026-10-22 16:05:26',2),(83,4,'Payment received — NG-A00007','We have recorded your payment of ₹91,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-15','payment-submitted-15','2026-10-26 10:42:30',0,'2026-10-22 16:05:26',2),(84,1,'Payment awaiting bank confirmation — NG-A00007','Aman Sharma (5359808518009765)\'s payment of ₹91,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-15-staff','2026-10-27 17:23:04',1,'2026-10-22 16:05:47',2),(85,4,'Payment details verified — NG-A00007','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-15','payment-details-verified-15','2026-10-26 10:42:30',1,'2026-10-22 16:05:47',2),(86,4,'Payment verified — NG-A00007','Your payment of ₹91,000 has been verified and 100 units are now booked in your name.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-15','payment-verified-15','2026-10-26 10:42:30',1,'2026-10-22 16:06:03',2),(87,1,'Instalment to verify — NG-A00007','Aman Sharma (5359808518009765) paid an instalment of ₹54,10,000 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-16-staff','2026-10-27 17:23:04',4,'2026-10-22 16:15:36',2),(88,4,'Instalment received — NG-A00007','We have recorded your instalment of ₹54,10,000 via neft. Remaining balance: ₹0. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-16','payment-topup-16','2026-10-26 10:42:30',0,'2026-10-22 16:15:36',2),(89,1,'Payment awaiting bank confirmation — NG-A00007','Aman Sharma (5359808518009765)\'s payment of ₹54,10,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-16-staff','2026-10-27 17:23:04',1,'2026-10-22 16:15:57',2),(90,4,'Payment details verified — NG-A00007','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-16','payment-details-verified-16','2026-10-26 10:42:30',1,'2026-10-22 16:15:57',2),(91,4,'Payment verified — NG-A00007','Your payment of ₹54,10,000 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-16','payment-verified-16','2026-10-22 16:16:27',1,'2026-10-22 16:16:12',2),(92,4,'Congratulations — you are now Leader','Your team volume of ₹97,43,000 has crossed the ₹55,00,000 mark, and your rank has been upgraded to Leader (6%).','rank_upgraded','success','http://localhost:8080/income/rankupgrade','rank-upgraded-4-25','2026-10-26 10:42:30',0,'2026-10-22 16:16:13',2),(93,1,'Instalment to verify — NG-A00006','Aman Sharma (5359808518009765) paid an instalment of ₹1,00,000 via rtgs. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-17-staff','2026-10-27 17:23:04',4,'2026-10-26 11:54:55',2),(94,4,'Instalment received — NG-A00006','We have recorded your instalment of ₹1,00,000 via rtgs. Remaining balance: ₹14,74,000. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-17','payment-topup-17','2026-10-26 11:58:37',0,'2026-10-26 11:54:55',2),(95,1,'Payment awaiting bank confirmation — NG-A00006','Aman Sharma (5359808518009765)\'s payment of ₹1,00,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-17-staff','2026-10-27 17:23:04',1,'2026-10-26 11:55:19',2),(96,4,'Payment details verified — NG-A00006','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-17','payment-details-verified-17','2026-10-26 11:58:37',1,'2026-10-26 11:55:19',2),(97,4,'Payment verified — NG-A00006','Your payment of ₹1,00,000 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-17','payment-verified-17','2026-10-26 11:58:37',1,'2026-10-26 11:58:24',2),(98,1,'Instalment to verify — NG-A00006','Aman Sharma (5359808518009765) paid an instalment of ₹25,000 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-18-staff','2026-10-27 17:23:04',4,'2026-10-27 10:43:08',2),(99,4,'Instalment received — NG-A00006','We have recorded your instalment of ₹25,000 via neft. Remaining balance: ₹14,49,000. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-18','payment-topup-18','2026-10-27 10:45:20',0,'2026-10-27 10:43:08',2),(100,1,'Instalment to verify — NG-A00006','Aman Sharma (5359808518009765) paid an instalment of ₹25,000 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-19-staff','2026-10-27 17:23:04',4,'2026-10-27 10:43:15',2),(101,4,'Instalment received — NG-A00006','We have recorded your instalment of ₹25,000 via neft. Remaining balance: ₹14,49,000. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-19','payment-topup-19','2026-10-27 10:45:20',0,'2026-10-27 10:43:15',2),(102,1,'Payment awaiting bank confirmation — NG-A00006','Aman Sharma (5359808518009765)\'s payment of ₹25,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-18-staff','2026-10-27 17:23:04',1,'2026-10-27 10:44:23',2),(103,4,'Payment details verified — NG-A00006','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-18','payment-details-verified-18','2026-10-27 10:45:20',1,'2026-10-27 10:44:23',2),(104,1,'Payment awaiting bank confirmation — NG-A00006','Aman Sharma (5359808518009765)\'s payment of ₹25,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-19-staff','2026-10-27 17:23:04',1,'2026-10-27 10:44:26',2),(105,4,'Payment details verified — NG-A00006','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-19','payment-details-verified-19','2026-10-27 10:45:20',1,'2026-10-27 10:44:26',2),(106,4,'Payment verified — NG-A00006','Your payment of ₹25,000 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-18','payment-verified-18','2026-10-27 10:45:20',1,'2026-10-27 10:44:39',2),(107,4,'Payment verified — NG-A00006','Your payment of ₹25,000 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-19','payment-verified-19','2026-10-27 10:45:20',1,'2026-10-27 10:44:49',2),(108,1,'New payment to verify — NG-A00008','Aman Sharma (5359808518009765) paid ₹60,000 via online payment. Awaiting details verification (Stage A).','payment_submitted','info','http://localhost:8080/payments/received','payment-submitted-20-staff','2026-10-27 17:23:04',4,'2026-10-27 15:51:15',2),(109,4,'Payment received — NG-A00008','We have recorded your payment of ₹60,000 via online payment. Our accounts team will verify it shortly; you will be notified here.','payment_submitted','success','http://localhost:8080/properties/purchasehistory#payment-20','payment-submitted-20','2026-10-27 17:37:13',0,'2026-10-27 15:51:15',2),(110,1,'Payment awaiting bank confirmation — NG-A00008','Aman Sharma (5359808518009765)\'s payment of ₹60,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-20-staff','2026-10-27 17:23:04',1,'2026-10-27 15:51:31',2),(111,4,'Payment details verified — NG-A00008','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-20','payment-details-verified-20','2026-10-27 17:37:13',1,'2026-10-27 15:51:31',2),(112,4,'Payment verified — NG-A00008','Your payment of ₹60,000 has been verified and 100 units are now booked in your name.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-20','payment-verified-20','2026-10-27 17:37:13',1,'2026-10-27 15:51:48',2),(113,2,'Congratulations — you are now Team Leader','Your team volume of ₹1,10,48,500 has crossed the ₹1,10,00,000 mark, and your rank has been upgraded to Team Leader (7%).','rank_upgraded','success','http://localhost:8080/income/rankupgrade','rank-upgraded-2-26',NULL,0,'2026-10-27 15:51:48',2),(114,1,'Instalment to verify — NG-A00006','Aman Sharma (5359808518009765) paid an instalment of ₹14,24,000 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-36-staff',NULL,4,'2026-10-28 13:56:36',2),(115,4,'Instalment received — NG-A00006','We have recorded your instalment of ₹14,24,000 via neft. Remaining balance: ₹0. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-36','payment-topup-36',NULL,0,'2026-10-28 13:56:36',2),(116,1,'Payment awaiting bank confirmation — NG-A00006','Aman Sharma (5359808518009765)\'s payment of ₹14,24,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-36-staff',NULL,1,'2026-10-28 13:56:56',2),(117,4,'Payment details verified — NG-A00006','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-36','payment-details-verified-36',NULL,1,'2026-10-28 13:56:56',2),(118,4,'Payment verified — NG-A00006','Your payment of ₹14,24,000 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-36','payment-verified-36',NULL,1,'2026-10-28 13:57:09',2),(119,4,'Congratulations — you are now Team Leader','Your team volume of ₹1,13,77,000 has crossed the ₹1,10,00,000 mark, and your rank has been upgraded to Team Leader (7%).','rank_upgraded','success','http://localhost:8080/income/rankupgrade','rank-upgraded-4-26',NULL,0,'2026-10-28 13:57:09',2),(120,1,'Instalment to verify — NG-A00008','Aman Sharma (5359808518009765) paid an instalment of ₹1,00,000 via neft. Awaiting verification.','payment_topup','info','http://localhost:8080/payments/received','payment-topup-39-staff',NULL,4,'2026-10-28 13:58:31',2),(121,4,'Instalment received — NG-A00008','We have recorded your instalment of ₹1,00,000 via neft. Remaining balance: ₹14,35,000. It will be verified shortly.','payment_topup','success','http://localhost:8080/properties/purchasehistory#payment-39','payment-topup-39',NULL,0,'2026-10-28 13:58:31',2),(122,1,'Payment awaiting bank confirmation — NG-A00008','Aman Sharma (5359808518009765)\'s payment of ₹1,00,000 has passed details verification and needs bank receipt confirmation (Stage B).','payment_details_verified','info','http://localhost:8080/payments/bankconfirm','payment-details-verified-39-staff',NULL,1,'2026-10-28 13:59:05',2),(123,4,'Payment details verified — NG-A00008','Your payment details have been checked. Final confirmation against the bank receipt is in progress.','payment_details_verified','info','http://localhost:8080/properties/purchasehistory#payment-39','payment-details-verified-39',NULL,1,'2026-10-28 13:59:05',2),(124,4,'Payment verified — NG-A00008','Your payment of ₹1,00,000 has been verified.','payment_verified','success','http://localhost:8080/properties/purchasehistory#payment-39','payment-verified-39','2026-10-28 13:59:27',1,'2026-10-28 13:59:20',2);
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_default_units`
--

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

--
-- Dumping data for table `payment_default_units`
--

LOCK TABLES `payment_default_units` WRITE;
/*!40000 ALTER TABLE `payment_default_units` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_default_units` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_penalties`
--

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

--
-- Dumping data for table `payment_penalties`
--

LOCK TABLES `payment_penalties` WRITE;
/*!40000 ALTER TABLE `payment_penalties` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_penalties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_plans`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_plans`
--

LOCK TABLES `payment_plans` WRITE;
/*!40000 ALTER TABLE `payment_plans` DISABLE KEYS */;
INSERT INTO `payment_plans` VALUES (1,1,'full','plot',1,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"member_choice\",\"min\":91000,\"max\":\"total_payable\"},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,NULL,NULL,'2026-10-22 12:43:11','2026-10-22 12:43:11'),(2,1,'part','plot',1,'Part Payment',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',1,1,NULL,NULL,'2026-10-22 12:43:11','2026-10-27 15:42:31'),(3,1,'emi','plot',1,'Company Instalments',NULL,'{\"code\":\"emi\",\"label\":\"Company Instalments\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"series\",\"count\":12,\"every\":\"month\",\"first_offset_days\":30},\"interest\":{\"type\":\"flat_annual\",\"rate\":0.12},\"admin_fee\":{\"type\":\"bracket_or_percent\",\"per_unit_upto\":{\"qty\":3,\"amount\":3000},\"percent_above\":0.02},\"discount_rule\":\"on_balance\",\"roi_multiplier\":0.6667,\"overdue_window_days\":365}','{\"min_qty\":1,\"max_qty\":null}',2,1,NULL,NULL,'2026-10-22 12:43:11','2026-10-22 12:43:11'),(4,1,'90day','plot',1,'90 Days Plan',NULL,'{\"code\":\"90day\",\"label\":\"90 Days Plan\",\"down_payment\":{\"type\":\"fixed\",\"amount\":91000},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":45,\"share\":0.5},{\"offset_days\":90,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":90}','{\"min_qty\":10,\"max_qty\":null}',3,1,NULL,NULL,'2026-10-22 12:43:11','2026-10-22 12:43:11'),(5,2,'full','plot',1,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"member_choice\",\"min\":91000,\"max\":\"total_payable\"},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,29,NULL,'2026-10-22 12:47:38','2026-10-27 15:34:18'),(6,2,'part','plot',1,'Part Payment',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',1,1,46,NULL,'2026-10-22 12:47:38','2026-10-27 15:50:13'),(7,2,'emi','plot',1,'Company Instalments',NULL,'{\"code\":\"emi\",\"label\":\"Company Instalments\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"series\",\"count\":12,\"every\":\"month\",\"first_offset_days\":30},\"interest\":{\"type\":\"flat_annual\",\"rate\":0.12},\"admin_fee\":{\"type\":\"bracket_or_percent\",\"per_unit_upto\":{\"qty\":3,\"amount\":3000},\"percent_above\":0.02},\"discount_rule\":\"on_balance\",\"roi_multiplier\":0.6667,\"overdue_window_days\":365}','{\"min_qty\":1,\"max_qty\":null}',2,1,NULL,NULL,'2026-10-22 12:47:38','2026-10-22 12:47:38'),(8,2,'90day','plot',1,'90 Days Plan',NULL,'{\"code\":\"90day\",\"label\":\"90 Days Plan\",\"down_payment\":{\"type\":\"fixed\",\"amount\":91000},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":45,\"share\":0.5},{\"offset_days\":90,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":90}','{\"min_qty\":10,\"max_qty\":null}',3,1,NULL,NULL,'2026-10-22 12:47:38','2026-10-22 12:47:38'),(22,2,'full','housing',1,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"member_choice\",\"min\":91000,\"max\":\"total_payable\"},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,26,NULL,'2026-10-27 15:08:02','2026-10-27 15:28:57'),(23,2,'milestone','housing',1,'Milestone Plan',NULL,'{\"down_payment\":{\"type\":\"fixed\",\"amount\":0},\"code\":\"milestone\",\"label\":\"Milestone Plan\",\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',1,1,25,NULL,'2026-10-27 15:08:02','2026-10-27 15:15:52'),(25,2,'milestone','housing',2,'Milestone Plan',NULL,'{\"down_payment\":{\"type\":\"fixed\",\"amount\":91000},\"code\":\"milestone\",\"label\":\"Milestone Plan\",\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',1,1,NULL,1,'2026-10-27 15:15:52','2026-10-27 15:15:52'),(26,2,'full','housing',2,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"fixed\",\"amount\":91000},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,44,84,'2026-10-27 15:28:57','2026-10-27 15:49:03'),(27,2,'milestone','plot',1,'Staged Plan',NULL,'{\"down_payment\":{\"type\":\"fixed\",\"amount\":0},\"code\":\"milestone\",\"label\":\"Staged Plan\",\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',99,1,28,NULL,'2026-10-27 15:29:15','2026-10-27 15:29:41'),(28,2,'milestone','plot',2,'Staged Plan',NULL,'{\"down_payment\":{\"type\":\"fixed\",\"amount\":91000},\"code\":\"milestone\",\"label\":\"Staged Plan\",\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',99,1,NULL,84,'2026-10-27 15:29:41','2026-10-27 15:29:41'),(29,2,'full','plot',2,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"fixed\",\"amount\":91000},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,45,1,'2026-10-27 15:34:18','2026-10-27 15:49:20'),(44,2,'full','housing',3,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"fixed\",\"amount\":71000},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,NULL,1,'2026-10-27 15:49:03','2026-10-27 15:49:03'),(45,2,'full','plot',3,'Full Payment',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"fixed\",\"amount\":60000},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}','{\"min_qty\":1,\"max_qty\":null}',0,1,NULL,1,'2026-10-27 15:49:20','2026-10-27 15:49:20'),(46,2,'part','plot',2,'Part Payment',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"fixed\",\"amount\":60000},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}','{\"min_qty\":1,\"max_qty\":null}',1,1,NULL,1,'2026-10-27 15:50:13','2026-10-27 15:50:13');
/*!40000 ALTER TABLE `payment_plans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_schedules`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_schedules`
--

LOCK TABLES `payment_schedules` WRITE;
/*!40000 ALTER TABLE `payment_schedules` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,4,2,'NG-A00001','Investor',100,NULL,'2026-10-15 16:12:41',2110500.00,1.00,21105.00,91000.00,2019500.00,'Payment Gateway','part','uploads/pg_auto_confirmed.png','pay_To9fYPEA3tvN4K','4563168757758503','Part',0,0,'RZP_SUCCESS|orderId=order_To9fPW7LZIht17|paymentId=pay_To9fYPEA3tvN4K|signature=d8cc94ab5d9c214a97300142c03b58260db2a0495f4c18bc4ac2bdfaa5fe25b3','2026-10-15 10:42:41','2026-10-16 07:10:06',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,'',0.00,0.00,1,'2026-10-15 16:13:23',1,'2026-10-15 16:14:30',1,'2026-10-15 16:14:36',NULL,'d56c0f35807eae24168d39b1e4e642c5',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-15T16:12:41+05:30\"}'),(4,4,2,'NG-A00001','Investor',0,NULL,'2026-10-15 16:43:03',2019500.00,0.00,0.00,2019500.00,0.00,'NEFT','part','secure:topup_4_1792062783.pdf','231356423423535','4563168757758503','Approved',0,0,'Top-up payment for NG-A00001 via NEFT (plan=part)','2026-10-15 11:13:03','2026-10-16 07:10:06',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-15 16:43:18',1,'2026-10-15 16:43:24',1,'2026-10-15 16:43:29',NULL,'5b4cf10c991db0ae4593156d82e84bad',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-15T16:43:03+05:30\"}'),(5,5,2,'NG-A00003','Investor',100,NULL,'2026-10-15 16:46:45',2110500.00,1.00,21105.00,91000.00,2019500.00,'Payment Gateway','part','uploads/pg_auto_confirmed.png','pay_ToAH2ESjE5nRCp','5359808518009765','Part',0,0,'RZP_SUCCESS|orderId=order_ToAFOls5JfY9CW|paymentId=pay_ToAH2ESjE5nRCp|signature=3a24546ec3eee8c7f71eb9b0228707b67d832210cea836e74ee1e0db078ace78','2026-10-15 11:16:45','2026-10-16 07:10:06',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,'',0.00,0.00,1,'2026-10-15 16:49:18',1,'2026-10-15 16:49:22',1,'2026-10-15 16:49:28',NULL,'b6b6e41b76b876525bdc793db8f5dd88',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-15T16:46:45+05:30\"}'),(7,5,2,'NG-A00003','Investor',0,NULL,'2026-10-16 13:11:40',2019500.00,0.00,0.00,2019500.00,0.00,'NEFT','part','secure:topup_5_1792136500.pdf','4235172574571234','5359808518009765','Approved',0,0,'Top-up payment for NG-A00003 via NEFT (plan=part)','2026-10-16 07:41:40','2026-10-16 07:42:41',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-16 13:12:30',1,'2026-10-16 13:12:36',1,'2026-10-16 13:12:41',NULL,'b97ddeafca2ef78e71731ac33392c6d1',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-16T13:11:40+05:30\"}'),(8,2,2,'NG-A00005','Broker',100,NULL,'2026-10-17 12:46:44',2100000.00,1.00,21000.00,91000.00,2009000.00,'Payment Gateway','part','uploads/pg_auto_confirmed.png','pay_TotETo2EB2jOxB','4563168757758502','Part',0,0,'RZP_SUCCESS|orderId=order_TotE5jiCkVWta9|paymentId=pay_TotETo2EB2jOxB|signature=9985c8d9539f1392f1300dd98d4ac8b564fc4f17486299a71405024af4baae57','2026-10-17 07:16:44','2026-10-17 07:17:58',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,'',0.00,0.00,1,'2026-10-17 12:47:48',1,'2026-10-17 12:47:52',1,'2026-10-17 12:47:58',NULL,'c2097696975b6041c3da25b59b38d322',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-17T12:46:44+05:30\"}'),(11,2,2,'NG-A00005','Investor',0,NULL,'2026-10-19 14:56:15',1004500.00,0.00,0.00,1004500.00,1004500.00,'NEFT','part','secure:topup_2_1792401975.pdf','das235345623456745','4563168757758502','Part',0,0,'Top-up payment for NG-A00005 via NEFT (plan=part)','2026-10-19 09:26:15','2026-10-19 09:26:38',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-19 14:56:27',1,'2026-10-19 14:56:32',1,'2026-10-19 14:56:38',NULL,'7adbf38250d815be9290576d37cd0747',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-19T14:56:15+05:30\"}'),(12,4,2,'NG-A00006','Investor',100,NULL,'2026-10-22 11:43:32',1595000.00,1.00,15950.00,21000.00,1574000.00,'Payment Gateway','part','uploads/pg_auto_confirmed.png','pay_Tqqp3XOq0riiIX','4563168757758503','Part',0,0,'RZP_SUCCESS|orderId=order_Tqqov7jq5xrkT6|paymentId=pay_Tqqp3XOq0riiIX|signature=6c8123a5302041a195b71094948e524e65634d0e249c6dd557e939b1a8c719f8','2026-10-22 06:13:32','2026-10-22 06:19:19',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,'',0.00,0.00,1,'2026-10-22 11:49:06',1,'2026-10-22 11:49:14',1,'2026-10-22 11:49:19',NULL,'0cf47c5ec17fd6937b0d9ef4d01d34d1',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-22T11:43:32+05:30\"}'),(15,4,2,'NG-A00007','Investor',100,'A-001','2026-10-22 16:05:01',5501000.00,1.00,55010.00,91000.00,5410000.00,'Payment Gateway','full','uploads/pg_auto_confirmed.png','pay_TqvHFptty2EFss','4563168757758503','Part',0,0,'RZP_SUCCESS|orderId=order_TqvH95eAJuERGI|paymentId=pay_TqvHFptty2EFss|signature=da6a096f6ca2a517f6a913645bdd34014778f125e1389bb9788060aca4c787f7','2026-10-22 10:35:01','2026-10-28 08:20:30',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,'',0.00,0.00,1,'2026-10-22 16:05:47',1,'2026-10-22 16:05:58',1,'2026-10-22 16:06:03',NULL,'6a3758b816734da0b24a0193254e2457',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"member_choice\",\"min\":91000,\"max\":\"total_payable\"},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-22T16:05:01+05:30\"}'),(16,4,2,'NG-A00007','Investor',0,'A-001','2026-10-22 16:15:36',5410000.00,0.00,0.00,5410000.00,0.00,'NEFT','full','secure:topup_4_1792665936.pdf','231356423423534','4563168757758503','Approved',0,0,'Top-up payment for NG-A00007 via NEFT (plan=full)','2026-10-22 10:45:36','2026-10-28 08:20:30',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-22 16:15:57',1,'2026-10-22 16:16:07',1,'2026-10-22 16:16:12',NULL,'68588f8ac37be14ec5cf1b9455aa7a28',NULL,'{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"member_choice\",\"min\":91000,\"max\":\"total_payable\"},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-22T16:15:36+05:30\"}'),(17,4,2,'NG-A00006','Investor',0,NULL,'2026-10-26 11:54:55',100000.00,0.00,0.00,100000.00,1474000.00,'RTGS','part','secure:topup_4_1792995895.pdf','231356423423534','4563168757758503','Part',0,0,'Top-up payment for NG-A00006 via RTGS (plan=part)','2026-10-26 06:24:55','2026-10-26 06:28:24',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-26 11:55:19',1,'2026-10-26 11:58:18',1,'2026-10-26 11:58:24',NULL,'ec4fe559e39e0864c8bfaf6d1b1367f4',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-26T11:54:55+05:30\"}'),(18,4,2,'NG-A00006','Investor',0,NULL,'2026-10-27 10:43:08',25000.00,0.00,0.00,25000.00,1449000.00,'NEFT','part','secure:topup_4_1793077988.pdf','231356423423534','4563168757758503','Part',0,0,'Top-up payment for NG-A00006 via NEFT (plan=part)','2026-10-27 05:13:08','2026-10-27 05:14:39',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-27 10:44:23',1,'2026-10-27 10:44:34',1,'2026-10-27 10:44:39',NULL,'2466eb6bbe0195c1461f3d9de1f6bc71',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-27T10:43:08+05:30\"}'),(19,4,2,'NG-A00006','Investor',0,NULL,'2026-10-27 10:43:15',25000.00,0.00,0.00,25000.00,1449000.00,'NEFT','part','secure:topup_4_1793077995.pdf','231356423423534','4563168757758503','Part',0,0,'Top-up payment for NG-A00006 via NEFT (plan=part)','2026-10-27 05:13:15','2026-10-27 05:14:49',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-27 10:44:26',1,'2026-10-27 10:44:44',1,'2026-10-27 10:44:49',NULL,'12c3b0188ecf93db37b55a20727c0ffc',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-27T10:43:15+05:30\"}'),(20,4,2,'NG-A00008','Investor',100,'A-005','2026-10-27 15:50:52',1595000.00,1.00,15950.00,60000.00,1535000.00,'Payment Gateway','part','uploads/pg_auto_confirmed.png','pay_Tstht0uFW3iQCW','4563168757758503','Part',0,0,'RZP_SUCCESS|orderId=order_TsthniSaO8rOfk|paymentId=pay_Tstht0uFW3iQCW|signature=85c9d44e4acb250031304e6637ca9496abc770529c03a3eb5095921b47908559','2026-10-27 10:20:52','2026-10-28 08:20:30',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,'',0.00,0.00,1,'2026-10-27 15:51:31',1,'2026-10-27 15:51:38',1,NULL,NULL,'7d2e2949849809804096e5f82520bb69',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-27T15:50:52+05:30\"}'),(36,4,2,'NG-A00006','Investor',0,NULL,'2026-10-28 13:56:36',1424000.00,0.00,0.00,1424000.00,0.00,'NEFT','part','secure:topup_4_1793175996.pdf','2313564234235548','4563168757758503','Approved',0,0,'Top-up payment for NG-A00006 via NEFT (plan=part)','2026-10-28 08:26:36','2026-10-28 08:27:09',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-28 13:56:56',1,'2026-10-28 13:57:04',1,'2026-10-28 13:57:09',NULL,'032ac1a87256c6beca9c22d667410238',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-28T13:56:36+05:30\"}'),(39,4,2,'NG-A00008','Investor',0,NULL,'2026-10-28 13:58:31',100000.00,0.00,0.00,100000.00,1435000.00,'NEFT','part','secure:topup_4_1793176111.pdf','23135642342353894','4563168757758503','Part',0,0,'Top-up payment for NG-A00008 via NEFT (plan=part)','2026-10-28 08:28:31','2026-10-28 08:29:20',0.00,0.00,'Pending',NULL,NULL,NULL,NULL,NULL,NULL,0.00,0.00,1,'2026-10-28 13:59:05',1,'2026-10-28 13:59:14',1,'2026-10-28 13:59:20',NULL,'85b3432a803f1916a853096afef1eeb5',NULL,'{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30,\"eligibility\":{\"min_qty\":1,\"max_qty\":null},\"terms_version\":2,\"source\":\"post\",\"backfilled\":false,\"captured_at\":\"2026-10-28T13:58:31+05:30\"}');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_audit_log`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=7948 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_audit_log`
--

LOCK TABLES `permission_audit_log` WRITE;
/*!40000 ALTER TABLE `permission_audit_log` DISABLE KEYS */;
INSERT INTO `permission_audit_log` VALUES (1,3,'dashboard','view','allow',4265,'/dashboard',4,'2026-10-15 15:24:17','2026-10-28 13:59:24'),(2,1,'dashboard','view','allow',255,'/dashboard/duestate',96,'2026-10-15 15:27:28','2026-10-28 13:26:25'),(3,1,'project-manage','view','allow',400,'/projects/create',1,'2026-10-15 15:27:34','2026-10-27 17:24:56'),(4,1,'settings','view','allow',104,'/settings/paymentplans',96,'2026-10-15 15:27:50','2026-10-28 13:26:25'),(5,1,'userbank','view','allow',6,'/settings/companysettings',1,'2026-10-15 15:27:54','2026-10-15 16:14:22'),(7,1,'ranks','view','allow',35,'/ranks',1,'2026-10-15 15:28:15','2026-10-27 17:25:13'),(8,1,'users','view','allow',114,'/users',96,'2026-10-15 15:28:22','2026-10-28 13:26:25'),(19,1,'team-manage','view','allow',16,'/team/usertreview/2',1,'2026-10-15 15:31:40','2026-10-27 17:25:47'),(24,3,'profile','view','allow',132,'/profile',4,'2026-10-15 15:40:56','2026-10-27 12:49:45'),(28,3,'users','view','would_deny',9,'/users/updateUser',73,'2026-10-15 15:41:42','2026-10-27 12:06:36'),(33,3,'property-manage','view','allow',1140,'/properties/historystate',4,'2026-10-15 15:44:43','2026-10-28 13:59:46'),(40,1,'profile','view','allow',32,'/profile',1,'2026-10-15 15:45:06','2026-10-26 11:15:14'),(58,3,'team-manage','view','would_deny',88,'/team/direct',2,'2026-10-15 16:01:14','2026-10-27 17:26:34'),(59,3,'network','view','would_deny',21,'/api/network/tree/2',2,'2026-10-15 16:01:14','2026-10-27 17:26:33'),(101,3,'payment-manage','view','would_deny',84,'/payments/acknowledge',4,'2026-10-15 16:12:41','2026-10-28 13:58:36'),(105,1,'payment-manage','view','allow',228,'/payments/bankconfirm',1,'2026-10-15 16:13:20','2026-10-28 13:59:20'),(196,1,'roi-manage','view','allow',11,'/payments/roi-codes',69,'2026-10-15 16:28:36','2026-10-27 11:27:14'),(549,3,'userbank','view','allow',627,'/userbank',4,'2026-10-16 10:59:18','2026-10-28 13:57:22'),(551,3,'income-manage','view','would_deny',128,'/income/directincome',2,'2026-10-16 10:59:59','2026-10-27 17:26:36'),(1464,3,'withdrawal','view','allow',126,'/withdrawals/completed',4,'2026-10-16 18:19:58','2026-10-27 11:06:13'),(1635,1,'income-manage','view','allow',14,'/income/adminpassupincome',96,'2026-10-16 18:35:01','2026-10-28 13:26:25'),(1665,1,'project-access','view','allow',18,'/projects/access',76,'2026-10-17 11:20:51','2026-10-27 12:22:54'),(1684,1,'user-lists','view','allow',3,'/userlists',69,'2026-10-17 11:21:39','2026-10-27 11:33:27'),(1691,1,'property-manage','view','allow',10,'/properties/soldlist',69,'2026-10-17 11:22:14','2026-10-27 11:29:33'),(1695,1,'network','view','allow',6,'/api/network/tree/2',1,'2026-10-17 11:22:42','2026-10-27 17:25:48'),(1699,1,'withdrawal','view','allow',45,'/withdrawals',96,'2026-10-17 11:23:28','2026-10-28 13:26:25'),(2179,1,'banner-manage','view','allow',4,'/banners',69,'2026-10-19 13:38:03','2026-10-27 11:32:16'),(2182,1,'coupon-manage','view','allow',9,'/coupons',69,'2026-10-19 13:38:10','2026-10-27 11:32:10'),(2183,1,'admin','view','allow',7,'/admin/notifications',69,'2026-10-19 13:38:13','2026-10-27 11:33:32'),(2388,0,'dashboard','view','would_deny',1,'/dashboard',NULL,'2026-10-21 12:07:51','2026-10-21 12:07:51'),(2570,3,'userbank','create','allow',3,'/api/v1/userbank',4,'2026-10-21 13:12:20','2026-10-21 13:15:50'),(2573,1,'roles','view','allow',1,'/roles',6,'2026-10-21 13:12:30','2026-10-21 13:12:30'),(2574,1,'permissions','view','allow',1,'/permissions',6,'2026-10-21 13:12:32','2026-10-21 13:12:32'),(2575,1,'activity_logs','view','allow',1,'/activity-logs',6,'2026-10-21 13:12:34','2026-10-21 13:12:34'),(7081,3,'settings','view','would_deny',3,'/settings/paymentplans/preview',85,'2026-10-27 15:42:37','2026-10-27 15:43:07');
/*!40000 ALTER TABLE `permission_audit_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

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

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (1,4,'dev-test','*','280188f9cc5ecce4ee9fb816bd9a9a8ddeaac408076257cbd5f778fd5dd36b2b','2b37a89f44c9d0acbecdc93ab3b95e4284a68024ec4b52d24605492f83662645','2026-10-22 13:05:41','2026-11-20 13:05:41','2026-10-21 13:05:44','127.0.0.1',NULL,1,'2026-10-21 13:05:41','2026-10-21 13:05:44'),(2,4,'dev-browser','*','3662f9e2399f4a2dc70f689b4ddc1b8be414c2ec6793e74988659a7a6dad0233','0a32f9a1969a0dd68d23154281f1a963c42d2a3d1ae60eb0e05503eb9ea23abd','2026-10-22 13:09:08','2026-11-20 13:09:08','2026-10-21 13:09:53','127.0.0.1',NULL,1,'2026-10-21 13:09:08','2026-10-21 13:09:08'),(3,4,'dev-test','*','b10961d120ed877c8f8aaaff1de5957aa7093d964174b73032ad94174e320819','a6ac87d1ba3cfb7301a5130f180921f13f3f2aa618d8090eb0f5e1889d994dbf','2026-10-22 13:12:20','2026-11-20 13:12:20','2026-10-21 13:12:20','127.0.0.1',NULL,1,'2026-10-21 13:12:20','2026-10-21 13:12:20'),(4,4,'web-member','*','bdd563840dcba814916766a062df915a571cd948f365622e40646773b6391cb6','9712bc4b5d7ff5695496a96fba3f2c0fb68c485c1865d6a7b0ee127cc0feffb8','2026-10-22 13:13:16','2026-11-20 13:13:16','2026-10-21 13:39:38','::ffff:192.168.1.49','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36',0,'2026-10-21 13:13:16','2026-10-21 13:13:16'),(5,4,'dev-browser','*','b5675b777bda352e132dab65a646b3f3132e51e57107f1938c6cb99b8368081b','acf4197654c70ce3036b9b5c1fa3d0497fd4cfe3bde4d7deb02317f043d59533','2026-10-22 13:14:59','2026-11-20 13:14:59','2026-10-21 13:16:16','127.0.0.1',NULL,1,'2026-10-21 13:14:59','2026-10-21 13:14:59'),(6,4,'dev-browser','*','4527f8355d9d0a6bc15c70b95f00428ee05f0865a5ab0b353277d98627289493','cf1f53dd3b2c0dff7d291a8fdadf045f4e9365b93a248576abda0ede69bb7a37','2026-10-22 13:22:02','2026-11-20 13:22:02','2026-10-21 13:39:11','127.0.0.1',NULL,0,'2026-10-21 13:22:02','2026-10-21 13:22:02');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `price_tiers`
--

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

--
-- Dumping data for table `price_tiers`
--

LOCK TABLES `price_tiers` WRITE;
/*!40000 ALTER TABLE `price_tiers` DISABLE KEYS */;
/*!40000 ALTER TABLE `price_tiers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_house_types`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_house_types`
--

LOCK TABLES `project_house_types` WRITE;
/*!40000 ALTER TABLE `project_house_types` DISABLE KEYS */;
INSERT INTO `project_house_types` VALUES (1,1,'2BHK',100.00,1595000.00,3906000.00,'uploads/floorplans/1792653191_5b808f7e8fbcf4eabe38.png',NULL,'2026-10-22 12:43:11',NULL,NULL,NULL,NULL,NULL,NULL,NULL,2100.0000,0,NULL,'rate',15950.0000,'per_sqft',1860.00,NULL,NULL),(2,2,'8 RK',100.00,1595000.00,3906000.00,'uploads/floorplans/1792653458_daba36623fc4c506a25d.png',NULL,'2026-10-22 12:47:38',NULL,NULL,NULL,NULL,NULL,NULL,NULL,2100.0000,0,NULL,'rate',15950.0000,'per_sqft',1860.00,NULL,NULL),(9,2,'10 RK',120.00,1914000.00,4687200.00,'uploads/floorplans/1792664232_28ce1ebe3f8c5942ef98.png',NULL,'2026-10-22 15:47:12',NULL,NULL,NULL,NULL,NULL,NULL,NULL,2100.0000,0,NULL,'rate',15950.0000,'per_sqft',2232.00,'Construction rate + GST',NULL),(10,2,'14 RK',160.00,2552000.00,6249600.00,'uploads/floorplans/1792664232_8d734c02e0c9ff787ed1.png',NULL,'2026-10-22 15:47:12',NULL,NULL,NULL,NULL,NULL,NULL,NULL,2100.0000,0,NULL,'rate',15950.0000,'per_sqft',2976.00,'Construction rate + GST',NULL);
/*!40000 ALTER TABLE `project_house_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_khasra_details`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_khasra_details`
--

LOCK TABLES `project_khasra_details` WRITE;
/*!40000 ALTER TABLE `project_khasra_details` DISABLE KEYS */;
INSERT INTO `project_khasra_details` (`id`, `project_id`, `khasra_no`, `total_units`, `units_sold`, `created_at`) VALUES (5,1,'DEMO-001',14150,0,'2026-10-22 15:45:47'),(7,2,'DEMO-001',14150,200,'2026-10-22 15:56:23');
/*!40000 ALTER TABLE `project_khasra_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_maps`
--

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

--
-- Dumping data for table `project_maps`
--

LOCK TABLES `project_maps` WRITE;
/*!40000 ALTER TABLE `project_maps` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_maps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_milestones`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_milestones`
--

LOCK TABLES `project_milestones` WRITE;
/*!40000 ALTER TABLE `project_milestones` DISABLE KEYS */;
INSERT INTO `project_milestones` VALUES (40,1,'housing',1,'Initial payment on agreement',10.000,0,'Day 1'),(41,1,'housing',2,'Registry & construction agreement, DPC start',40.000,30,'Within 30 days'),(42,1,'housing',3,'On casting of the 1st floor slab',22.500,90,'Within 90 days'),(43,1,'housing',4,'On casting of the 2nd floor slab',22.500,120,'Within 120 days'),(44,1,'housing',5,'Full & final payment',5.000,180,'On possession'),(50,2,'housing',1,'Initial payment on agreement',10.000,0,'Day 1'),(51,2,'housing',2,'Registry & construction agreement, DPC start',40.000,30,'Within 30 days'),(52,2,'housing',3,'On casting of the 1st floor slab',22.500,90,'Within 90 days'),(53,2,'housing',4,'On casting of the 2nd floor slab',22.500,120,'Within 120 days'),(54,2,'housing',5,'Full & final payment',5.000,180,'On possession'),(55,2,'plot',1,'Earnest payment',10.000,0,'Day 1'),(56,2,'plot',2,'Payment at 30 days',30.000,30,'Within 30 days'),(57,2,'plot',3,'Payment at 60 days',30.000,60,'Within 60 days'),(58,2,'plot',4,'Payment at 90 days',30.000,90,'Within 90 days');
/*!40000 ALTER TABLE `project_milestones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_plots`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=309 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_plots`
--

LOCK TABLES `project_plots` WRITE;
/*!40000 ALTER TABLE `project_plots` DISABLE KEYS */;
INSERT INTO `project_plots` VALUES (1,1,'A-001','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(2,1,'A-002','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(3,1,'A-003','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(4,1,'A-004','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(5,1,'A-005','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(6,1,'A-006','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(7,1,'A-007','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(8,1,'A-008','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(9,1,'A-009','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(10,1,'A-010','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(11,1,'A-011','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(12,1,'A-012','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(13,1,'A-013','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(14,1,'A-014','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(15,1,'A-015','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(16,1,'A-016','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(17,1,'A-017','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(18,1,'A-018','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(19,1,'A-019','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(20,1,'A-020','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(21,1,'A-021','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(22,1,'A-022','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(23,1,'A-023','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(24,1,'A-024','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(25,1,'A-025','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(26,1,'A-026','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(27,1,'A-027','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(28,1,'A-028','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(29,1,'A-029','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(30,1,'A-030','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(31,1,'A-031','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(32,1,'A-032','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(33,1,'A-033','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(34,1,'A-034','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(35,1,'A-035','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(36,1,'A-036','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(37,1,'A-037','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(38,1,'A-038','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(39,1,'A-039','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(40,1,'A-040','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(41,1,'A-041','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(42,1,'A-042','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(43,1,'A-043','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(44,1,'A-044','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(45,1,'A-045','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(46,1,'A-046','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(47,1,'A-047','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(48,1,'A-048','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(49,1,'A-049','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(50,1,'A-050','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(51,1,'A-051','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(52,1,'A-052','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(53,1,'A-053','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(54,1,'A-054','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(55,1,'A-055','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(56,1,'A-056','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(57,1,'A-057','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(58,1,'A-058','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(59,1,'A-059','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(60,1,'A-060','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(61,1,'A-061','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(62,1,'A-062','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(63,1,'A-063','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(64,1,'A-064','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(65,1,'A-065','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(66,1,'A-066','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(67,1,'A-067','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(68,1,'A-068','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(69,1,'A-069','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(70,1,'A-070','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(71,1,'A-071','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(72,1,'A-072','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(73,1,'A-073','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(74,1,'A-074','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(75,1,'A-075','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(76,1,'A-076','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(77,1,'A-077','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(78,1,'A-078','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(79,1,'A-079','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(80,1,'A-080','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(81,1,'A-081','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(82,1,'A-082','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(83,1,'A-083','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(84,1,'A-084','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(85,1,'A-085','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(86,1,'A-086','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(87,1,'A-087','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(88,1,'A-088','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(89,1,'A-089','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(90,1,'A-090','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(91,1,'A-091','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(92,1,'A-092','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(93,1,'A-093','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(94,1,'A-094','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(95,1,'A-095','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(96,1,'A-096','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(97,1,'A-097','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(98,1,'A-098','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(99,1,'A-099','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(100,1,'A-100','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',1,NULL,NULL,NULL,'2026-10-22 12:44:05','2026-10-22 12:44:05','none'),(116,2,'A-001','plot','A',NULL,2,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'sold',7,'NG-A00007',4,NULL,'2026-10-22 15:47:38','2026-10-22 16:06:03','none'),(117,2,'A-002','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(118,2,'A-003','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(119,2,'A-004','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(120,2,'A-005','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'sold',7,'NG-A00008',4,NULL,'2026-10-22 15:47:38','2026-10-27 15:51:48','none'),(121,2,'A-006','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(122,2,'A-007','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(123,2,'A-008','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(124,2,'A-009','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(125,2,'A-010','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(126,2,'A-011','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(127,2,'A-012','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(128,2,'A-013','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(129,2,'A-014','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(130,2,'A-015','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(131,2,'A-016','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(132,2,'A-017','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(133,2,'A-018','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(134,2,'A-019','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(135,2,'A-020','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(136,2,'A-021','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(137,2,'A-022','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(138,2,'A-023','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(139,2,'A-024','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(140,2,'A-025','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(141,2,'A-026','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(142,2,'A-027','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(143,2,'A-028','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(144,2,'A-029','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(145,2,'A-030','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(146,2,'A-031','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(147,2,'A-032','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(148,2,'A-033','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(149,2,'A-034','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(150,2,'A-035','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(151,2,'A-036','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(152,2,'A-037','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(153,2,'A-038','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(154,2,'A-039','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(155,2,'A-040','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(156,2,'A-041','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(157,2,'A-042','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(158,2,'A-043','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(159,2,'A-044','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(160,2,'A-045','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(161,2,'A-046','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(162,2,'A-047','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(163,2,'A-048','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(164,2,'A-049','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(165,2,'A-050','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(166,2,'A-051','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(167,2,'A-052','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(168,2,'A-053','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(169,2,'A-054','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(170,2,'A-055','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(171,2,'A-056','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(172,2,'A-057','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(173,2,'A-058','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(174,2,'A-059','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(175,2,'A-060','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(176,2,'A-061','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(177,2,'A-062','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(178,2,'A-063','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(179,2,'A-064','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(180,2,'A-065','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(181,2,'A-066','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(182,2,'A-067','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(183,2,'A-068','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(184,2,'A-069','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(185,2,'A-070','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(186,2,'A-071','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(187,2,'A-072','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(188,2,'A-073','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(189,2,'A-074','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(190,2,'A-075','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(191,2,'A-076','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(192,2,'A-077','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(193,2,'A-078','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(194,2,'A-079','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(195,2,'A-080','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(196,2,'A-081','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(197,2,'A-082','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(198,2,'A-083','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(199,2,'A-084','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(200,2,'A-085','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(201,2,'A-086','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(202,2,'A-087','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(203,2,'A-088','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(204,2,'A-089','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(205,2,'A-090','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(206,2,'A-091','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(207,2,'A-092','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(208,2,'A-093','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(209,2,'A-094','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(210,2,'A-095','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(211,2,'A-096','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(212,2,'A-097','plot','A',NULL,NULL,0,100.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(213,2,'A-098','plot','A',NULL,NULL,0,120.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(214,2,'A-099','plot','A',NULL,NULL,0,160.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none'),(215,2,'A-100','plot','A',NULL,NULL,0,186.00,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,'available',7,NULL,NULL,NULL,'2026-10-22 15:47:38','2026-10-22 15:47:38','none');
/*!40000 ALTER TABLE `project_plots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_pricing_tiers`
--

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

--
-- Dumping data for table `project_pricing_tiers`
--

LOCK TABLES `project_pricing_tiers` WRITE;
/*!40000 ALTER TABLE `project_pricing_tiers` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_pricing_tiers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_rank_values`
--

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

--
-- Dumping data for table `project_rank_values`
--

LOCK TABLES `project_rank_values` WRITE;
/*!40000 ALTER TABLE `project_rank_values` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_rank_values` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_release_phases`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_release_phases`
--

LOCK TABLES `project_release_phases` WRITE;
/*!40000 ALTER TABLE `project_release_phases` DISABLE KEYS */;
INSERT INTO `project_release_phases` VALUES (1,1,'Open for sale',1,'Plots added to this project join this phase automatically','2026-10-22 12:44:05','2026-10-22 12:44:05','2026-10-22 12:44:05'),(7,2,'Open for sale',1,'Plots added to this project join this phase automatically','2026-10-22 15:47:38','2026-10-22 15:47:38','2026-10-22 15:47:38');
/*!40000 ALTER TABLE `project_release_phases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_settings`
--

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='per-project overrides; absent row = inherit the company value';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_settings`
--

LOCK TABLES `project_settings` WRITE;
/*!40000 ALTER TABLE `project_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_user_access`
--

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

--
-- Dumping data for table `project_user_access`
--

LOCK TABLES `project_user_access` WRITE;
/*!40000 ALTER TABLE `project_user_access` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_user_access` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,0,'Nivara Grand',NULL,'Sq. Yards',14150.00,14150,0,0,15950.00,500,0.00,'percentage',0.00,500,'Village Jainpuwas, NH-8 highway','BEHROR','Haryana','301701','India','<p>sdfas adfh adfh afh SSDG AADGAS dasdgDSG</p>','https://maps.app.goo.gl/H2CEu3rBfBZEmrDt7','','[\"http:\\/\\/localhost:8080\\/uploads\\/projects\\/1792653191_30f5f8ae552a5f3d40ef.png\"]','2026-10-22 12:43:11','2026-10-27 12:29:20','both','disabled',1,NULL,'2026-10-27 12:29:20',NULL,0.00,'all',NULL,100.00,20000.00,'2',0.00,0.00),(2,0,'Nivara',NULL,'Sq. Yards',14150.00,14150,200,0,15950.00,10000,0.00,'percentage',0.00,500,'Plot No. 70, 1st Floor','Gurgaon','Haryana','122004','India','<p>g dfgh sh sgj sdfhs hsh s</p>','https://maps.app.goo.gl/CfEqRR8akgCUNPFZ7','','[\"http:\\/\\/localhost:8080\\/uploads\\/projects\\/1792653458_8a99f6f9235c1bed2034.png\"]','2026-10-22 12:47:38','2026-10-27 15:51:48','both','active',0,NULL,NULL,NULL,0.00,'all',NULL,100.00,20000.00,'2',0.00,0.00);
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `properties`
--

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

--
-- Dumping data for table `properties`
--

LOCK TABLES `properties` WRITE;
/*!40000 ALTER TABLE `properties` DISABLE KEYS */;
/*!40000 ALTER TABLE `properties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rank_upgrades`
--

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

--
-- Dumping data for table `rank_upgrades`
--

LOCK TABLES `rank_upgrades` WRITE;
/*!40000 ALTER TABLE `rank_upgrades` DISABLE KEYS */;
INSERT INTO `rank_upgrades` VALUES (1,4,22,23,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png',4,'Auto','Auto upgrade on project 2 team volume: 91000','2026-10-15 10:44:36','2026-10-15 16:14:36'),(2,2,23,24,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png',2,'Auto','Auto upgrade on project 3 team volume: 1635900','2026-10-15 11:07:27','2026-10-15 16:37:27'),(3,4,23,24,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png',4,'Auto','Auto upgrade on project 3 team volume: 1635900','2026-10-15 11:07:27','2026-10-15 16:37:27'),(4,5,22,23,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png',5,'Auto','Auto upgrade on project 2 team volume: 91000','2026-10-15 11:19:28','2026-10-15 16:49:28'),(5,5,23,24,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png',5,'Auto','Auto upgrade on project 2 team volume: 2110500','2026-10-16 07:42:41','2026-10-16 13:12:41'),(6,2,24,25,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg',1,'Auto','Manual Rank Upgrade','2026-10-19 09:26:48','2026-10-22 16:16:13'),(7,2,24,46,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg',1,'Manual','Manual Rank Upgrade','2026-10-19 09:26:48','2026-10-19 14:56:48'),(8,4,24,25,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg',4,'Auto','Auto upgrade on project 2 team volume: 9743000','2026-10-22 10:46:13','2026-10-22 16:16:13'),(9,2,25,26,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg',2,'Auto','Auto upgrade on project 2 team volume: 11048500','2026-10-27 10:21:48','2026-10-27 15:51:48'),(10,4,25,26,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg',4,'Auto','Auto upgrade on project 2 team volume: 11377000','2026-10-28 08:27:09','2026-10-28 13:57:09');
/*!40000 ALTER TABLE `rank_upgrades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ranks`
--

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

--
-- Dumping data for table `ranks`
--

LOCK TABLES `ranks` WRITE;
/*!40000 ALTER TABLE `ranks` DISABLE KEYS */;
INSERT INTO `ranks` VALUES (22,1,'starter',3.00,'0',0,0,'NA',NULL),(23,1,'User',4.00,'0',0,0,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png'),(24,1,'Consultant',5.00,'2100000',0,330000,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png'),(25,1,'Leader',6.00,'5500000',0,1650000,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg'),(26,1,'Team Leader',7.00,'11000000',0,3300000,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg'),(27,1,'Asst. Manager',7.50,'110000000',0,33000000,'NA','public/public/uploads/1757156505_c9930b23a77b46110cd0.jpg'),(28,1,'Manager',8.00,'275000000',0,82500000,'NA','public/public/uploads/1757926837_efdd08ec85575c1049d9.jpg'),(29,1,'General Manager',8.50,'550000000',0,165000000,'NA','public/public/uploads/1757156753_1aa7c63e2c403654c8c3.jpg'),(30,1,'Sr. General Manager',9.00,'1000000000',0,300000000,'NA','public/public/uploads/1757156213_51d836d221e8a10bbec2.jpg'),(31,1,'Vice President',9.50,'2500000000',0,750000000,'NA','public/public/uploads/1757926903_9118c967458cde48b7e2.jpg'),(32,1,'Sr. Vice President',10.00,'5000000000',0,1500000000,'NA','public/public/uploads/1757156181_4df7a159899a012e0645.jpg'),(33,1,'Ass. Executive Director Sales',10.50,'7500000000',0,2250000000,'NA','public/public/uploads/1757156168_7ce0a74a27db59a8b718.jpg'),(34,1,'Excutive Director Sales',11.00,'10000000000',0,3000000000,'NA',NULL),(35,1,'Sr. Excutive Director Sales',11.50,'15000000000',0,4500000000,'NA',NULL),(36,1,'Chief Executive Director Sales',12.00,'20000000000',0,6000000000,'NA',NULL),(37,1,'The Brokrs | Gold',12.50,'30000000000',0,9000000000,'NA',NULL),(38,1,'The Brokrs | Platinum',13.00,'40000000000',0,12000000000,'NA',NULL),(39,1,'The Brokrs | Diamond',13.50,'50000000000',0,15000000000,'NA',NULL),(40,1,'The Brokrs | Sapphire',14.00,'60000000000',0,18000000000,'NA',NULL),(41,1,'The Brokrs | Emerald',14.50,'75000000000',0,22500000000,'NA',NULL),(42,1,'The Brokrs | Crown',15.00,'100000000000',0,30000000000,'NA',NULL),(43,2,'starter',3.00,'0',0,0,'NA',NULL),(44,2,'User',4.00,'0',0,0,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png'),(45,2,'Consultant',5.00,'1100000',0,330000,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png'),(46,2,'Leader',6.00,'5500000',0,1650000,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg'),(47,2,'Team Leader',7.00,'11000000',0,3300000,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg'),(48,2,'Asst. Manager',7.50,'110000000',0,33000000,'NA','public/public/uploads/1757156505_c9930b23a77b46110cd0.jpg'),(49,2,'Manager',8.00,'275000000',0,82500000,'NA','public/public/uploads/1757926837_efdd08ec85575c1049d9.jpg'),(50,2,'General Manager',8.50,'550000000',0,165000000,'NA','public/public/uploads/1757156753_1aa7c63e2c403654c8c3.jpg'),(51,2,'Sr. General Manager',9.00,'1000000000',0,300000000,'NA','public/public/uploads/1757156213_51d836d221e8a10bbec2.jpg'),(52,2,'Vice President',9.50,'2500000000',0,750000000,'NA','public/public/uploads/1757926903_9118c967458cde48b7e2.jpg'),(53,2,'Sr. Vice President',10.00,'5000000000',0,1500000000,'NA','public/public/uploads/1757156181_4df7a159899a012e0645.jpg'),(54,2,'Ass. Executive Director Sales',10.50,'7500000000',0,2250000000,'NA','public/public/uploads/1757156168_7ce0a74a27db59a8b718.jpg'),(55,2,'Excutive Director Sales',11.00,'10000000000',0,3000000000,'NA',NULL),(56,2,'Sr. Excutive Director Sales',11.50,'15000000000',0,4500000000,'NA',NULL),(57,2,'Chief Executive Director Sales',12.00,'20000000000',0,6000000000,'NA',NULL),(58,2,'The Brokrs | Gold',12.50,'30000000000',0,9000000000,'NA',NULL),(59,2,'The Brokrs | Platinum',13.00,'40000000000',0,12000000000,'NA',NULL),(60,2,'The Brokrs | Diamond',13.50,'50000000000',0,15000000000,'NA',NULL),(61,2,'The Brokrs | Sapphire',14.00,'60000000000',0,18000000000,'NA',NULL),(62,2,'The Brokrs | Emerald',14.50,'75000000000',0,22500000000,'NA',NULL),(63,2,'The Brokrs | Crown',15.00,'100000000000',0,30000000000,'NA',NULL);
/*!40000 ALTER TABLE `ranks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `refund_pack_documents`
--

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

--
-- Dumping data for table `refund_pack_documents`
--

LOCK TABLES `refund_pack_documents` WRITE;
/*!40000 ALTER TABLE `refund_pack_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `refund_pack_documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `refund_payments`
--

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

--
-- Dumping data for table `refund_payments`
--

LOCK TABLES `refund_payments` WRITE;
/*!40000 ALTER TABLE `refund_payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `refund_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `refunds`
--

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

--
-- Dumping data for table `refunds`
--

LOCK TABLES `refunds` WRITE;
/*!40000 ALTER TABLE `refunds` DISABLE KEYS */;
/*!40000 ALTER TABLE `refunds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registry_available_dates`
--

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

--
-- Dumping data for table `registry_available_dates`
--

LOCK TABLES `registry_available_dates` WRITE;
/*!40000 ALTER TABLE `registry_available_dates` DISABLE KEYS */;
/*!40000 ALTER TABLE `registry_available_dates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registry_bookings`
--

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

--
-- Dumping data for table `registry_bookings`
--

LOCK TABLES `registry_bookings` WRITE;
/*!40000 ALTER TABLE `registry_bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `registry_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `request_dedup`
--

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

--
-- Dumping data for table `request_dedup`
--

LOCK TABLES `request_dedup` WRITE;
/*!40000 ALTER TABLE `request_dedup` DISABLE KEYS */;
INSERT INTO `request_dedup` VALUES ('db2944c51dcc8a720393b1ed823cf9f2152c2abea9a45c3d232899d8fbca2c93','2026-10-27 15:49:03'),('002291291efbebf72434d40f36a811c191314cb1544c4a822c0f58199643a5be','2026-10-27 15:49:20'),('c53b16648c58c87dda9ae94d14be663451c5be84fa0c4d76fab0192cfbdeb85a','2026-10-27 15:50:13'),('3c674ef7b43afa38c04eff5b0fd5fe967141030ec2fa7638cd9f70fb2f6d9080','2026-10-27 15:50:52'),('329021c41f10333dd5ba28a998b2562bc9e5dc5a41fb6c382db8f65f2185af06','2026-10-27 15:51:31'),('43d5d5f4080668b4f7bc176dbc3128e3692ce2ce263859e7d8ce9bb01d779811','2026-10-27 15:51:38'),('b4b7ccde4d14cb7f141dcb629740c5ef408a5fcb0f241a64bd711d8b91538e83','2026-10-27 17:23:04'),('3b689b3b79f129dbb0c2ac9848edfa20df767c7bcc71f6b428e73c16505a9e3d','2026-10-27 17:37:13'),('8ab2a5294d7c3f682eceb4afbe932216da685ea88544ace93293eb0775a41d89','2026-10-28 13:56:36'),('b2c6a0919c57abed587d4ff8e2b32de800830894e7690e1e65f532ad94738113','2026-10-28 13:56:56'),('d4a057e39bc38dd7be92198f384af9b593091a12e7bc5ca8e3945b40935338bf','2026-10-28 13:57:04'),('0e218d61a5303b98dba18dc1c59b5c852a1b8f858bab1e71f89de35daf23b30e','2026-10-28 13:58:31'),('eb1be1806951de5fc89fca8a0c5e2d2403b17e00fba7f9c1b9bf67143ff09f8a','2026-10-28 13:59:05'),('1cf63d138bb3cee3b263cca37b87aede6bf4584869e6f09dda40d4bb3e6f4ad1','2026-10-28 13:59:14');
/*!40000 ALTER TABLE `request_dedup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resale_units`
--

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

--
-- Dumping data for table `resale_units`
--

LOCK TABLES `resale_units` WRITE;
/*!40000 ALTER TABLE `resale_units` DISABLE KEYS */;
/*!40000 ALTER TABLE `resale_units` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roi_codes`
--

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

--
-- Dumping data for table `roi_codes`
--

LOCK TABLES `roi_codes` WRITE;
/*!40000 ALTER TABLE `roi_codes` DISABLE KEYS */;
INSERT INTO `roi_codes` VALUES (1,'ROI18',18.00,1.0000,1.0000,0.6667,1,NULL,0,1,5,'','2026-10-15 16:31:18','2026-10-15 16:31:18',3);
/*!40000 ALTER TABLE `roi_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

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

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` VALUES (1,1,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(1,2,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(1,3,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(1,4,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(1,5,1,0,0,0,'2025-07-27 17:12:05','2025-07-27 17:12:05'),(1,6,1,0,1,0,'2025-07-27 17:12:05','2025-07-28 11:17:25'),(1,7,1,1,1,1,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,8,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,9,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,10,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,11,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,12,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28'),(1,26,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31'),(1,27,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31'),(2,1,1,0,0,0,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(2,2,1,0,1,0,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(2,3,1,0,0,0,'2025-07-27 16:07:34','2025-07-27 16:07:34'),(2,6,1,0,1,0,'2025-07-27 17:12:05','2025-07-28 11:17:32'),(2,7,1,0,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,8,1,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,9,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,10,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,11,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(2,12,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37'),(3,1,1,0,0,0,'2025-07-27 16:07:35','2025-07-27 16:07:35'),(3,6,1,1,0,0,'2025-07-27 17:12:05','2025-07-28 11:18:13'),(3,7,1,1,1,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,8,1,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,9,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,10,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,11,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(3,12,1,1,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14'),(4,1,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01'),(4,6,1,1,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29'),(4,7,1,1,1,0,'2025-07-27 16:07:35','2025-08-08 00:12:29'),(4,8,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29'),(4,9,0,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29'),(4,10,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01'),(4,26,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31'),(4,27,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31'),(5,8,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01'),(5,10,1,1,1,0,'2025-07-27 16:07:35','2025-08-08 00:11:01'),(6,2,1,0,1,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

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

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Admin','Full administrative access to the system.','2025-07-27 16:07:33','2025-07-27 16:07:33'),(2,'Editor','Can manage content and some user data.','2025-07-27 16:07:33','2025-07-27 16:07:33'),(3,'User','Standard user with basic access.','2025-07-27 16:07:33','2025-07-27 16:07:33'),(4,'Company','Company User with User Access with Purchase of Property or Broker','2025-07-27 16:07:33','2025-07-27 16:07:33'),(5,'AccountsA','Company User with Accounts Access. Verify Payment / Mark Payment as Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07'),(6,'AccountsB','Company User with Accounts Access. Verify Payment / Mark Payment as Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07'),(7,'Verification','Company User to Verify Registered Users (Other than comapny Users). Verify User / Mark Useras Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07'),(8,'WithdrawalA','Company User with Withdrawal Access. First-level verification of member withdrawal requests.','2026-07-02 00:00:00','2026-07-02 00:00:00'),(9,'WithdrawalB','Company User with Withdrawal Access. Second-level (final) verification of member withdrawal requests.','2026-07-02 00:00:00','2026-07-02 00:00:00'),(10,'Registry','Company User with Registry Management access. Manage registry slot bookings and registry documents.','2026-07-02 00:00:00','2026-07-02 00:00:00');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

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

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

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

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'broker_registration_fee','0','2026-10-15 15:48:21','2026-10-16 18:24:49');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `short_urls`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `short_urls`
--

LOCK TABLES `short_urls` WRITE;
/*!40000 ALTER TABLE `short_urls` DISABLE KEYS */;
INSERT INTO `short_urls` VALUES (1,'register?ref=4563168757758503','fIjOV2',NULL,0,'2026-10-15 15:40:56'),(2,'register?ref=2170438026232852','yexgRP',NULL,0,'2026-10-15 15:59:35'),(3,'register?ref=5359808518009765','VMhNcM',NULL,1,'2026-10-15 16:01:40'),(4,'register?ref=1044837354838234','6j0Nlk',NULL,0,'2026-10-15 16:44:34'),(5,'register?ref=5359886463','I4PSWx',NULL,0,'2026-10-21 13:02:00'),(6,'register?ref=4563407215','wXtAJc',NULL,0,'2026-10-21 13:09:15'),(7,'register?ref=4563575837','iH5Lzl',NULL,0,'2026-10-21 13:09:40'),(8,'register?ref=4563168757758502','7g5GZY',NULL,0,'2026-10-21 13:25:46'),(9,'register?ref=5359116510','saKjhi',NULL,0,'2026-10-21 17:20:22'),(10,'register?ref=5359681786','Pt8YTr',NULL,0,'2026-10-21 17:38:35'),(11,'register?ref=5359116398','AH0Vxv',NULL,0,'2026-10-21 17:40:34'),(12,'register?ref=5359470197','xYqu6q',NULL,0,'2026-10-21 17:45:19'),(13,'register?ref=5359381606','JIwioS',NULL,0,'2026-10-21 17:48:19'),(14,'register?ref=5359168058','HtOjK1',NULL,0,'2026-10-21 17:56:40'),(15,'register?ref=5359970163','QPmEpr',NULL,0,'2026-10-22 10:06:50'),(16,'register?ref=5359800559','ABjHmX',NULL,0,'2026-10-22 10:20:09'),(17,'register?ref=4563693710','JXP7xp',NULL,0,'2026-10-22 10:20:49'),(18,'register?ref=4563381568','uIRH3e',NULL,0,'2026-10-22 10:25:30'),(19,'register?ref=4563402941','PeUJue',NULL,0,'2026-10-22 10:31:21'),(20,'register?ref=4563496530','t3JBQd',NULL,0,'2026-10-22 10:32:47'),(21,'register?ref=TTBOTH411','VRB1Ai',NULL,0,'2026-10-22 12:37:26'),(22,'register?ref=TTBOTH363','ZOOZXs',NULL,0,'2026-10-22 12:53:55'),(23,'register?ref=TTBOTH955','Eay46h',NULL,0,'2026-10-22 13:36:54'),(24,'register?ref=TTBOTH517','NzUmTh',NULL,0,'2026-10-22 13:45:26'),(25,'register?ref=TTBOTH577','w4fYe0',NULL,0,'2026-10-22 15:40:13'),(26,'register?ref=TTBOTH638','PQJLZ0',NULL,0,'2026-10-22 15:57:21'),(27,'register?ref=TTBOTH768','dzMYkF',NULL,0,'2026-10-22 16:02:08'),(28,'register?ref=TTBOTH235','FR3Sea',NULL,0,'2026-10-26 10:46:28'),(29,'register?ref=TTBOTH650','QeEFWD',NULL,0,'2026-10-26 11:02:30'),(30,'register?ref=TTBOTH485','vovxG0',NULL,0,'2026-10-26 11:05:35'),(31,'register?ref=TTBOTH447','07n86R',NULL,0,'2026-10-26 11:14:44'),(32,'register?ref=TTBOTH951','iCkpGj',NULL,0,'2026-10-26 11:17:53'),(33,'register?ref=TTBOTH374','1H82Q7',NULL,0,'2026-10-26 11:23:37'),(34,'register?ref=TTBOTH781','bO8lwX',NULL,0,'2026-10-26 11:46:47'),(35,'register?ref=TTBOTH413','74uSqu',NULL,0,'2026-10-26 12:02:53'),(36,'register?ref=TTBOTH653','55JZYK',NULL,0,'2026-10-26 12:10:11'),(37,'register?ref=TTBOTH609','J3YtIA',NULL,0,'2026-10-26 16:32:05'),(38,'register?ref=TTBOTH292','nc9fdR',NULL,0,'2026-10-26 16:46:09'),(39,'register?ref=TTBOTH435','qFRvHq',NULL,0,'2026-10-26 16:51:01'),(40,'register?ref=TTBOTH872','MtQ2X0',NULL,0,'2026-10-26 17:02:59'),(41,'register?ref=TTBOTH520','KLqyop',NULL,0,'2026-10-26 17:10:46'),(42,'register?ref=TTBOTH193','vtO5C3',NULL,0,'2026-10-26 17:21:57'),(43,'register?ref=TTBOTH762','MstYQd',NULL,0,'2026-10-27 10:49:46'),(44,'register?ref=TTBOTH621','Rsrafp',NULL,0,'2026-10-27 10:58:37'),(45,'register?ref=TTBOTH914','EkH4vg',NULL,0,'2026-10-27 11:14:44'),(46,'register?ref=TTBOTH370','bmxB4u',NULL,0,'2026-10-27 11:20:04'),(47,'register?ref=TTBOTH737','Hm6Yew',NULL,0,'2026-10-27 11:42:10'),(48,'register?ref=TTBOTH617','Xrmhf1',NULL,0,'2026-10-27 11:51:43'),(49,'register?ref=TTBOTH299','kFFaMR',NULL,0,'2026-10-27 11:56:30'),(50,'register?ref=TTBOTH440','RX9XiR',NULL,0,'2026-10-27 12:05:55'),(51,'register?ref=TTBOTH722','4HauCZ',NULL,0,'2026-10-27 12:18:18'),(52,'register?ref=TTBOTH697','FP0Z04',NULL,0,'2026-10-27 12:20:37'),(53,'register?ref=TTBOTH174','aiqfaU',NULL,0,'2026-10-27 12:29:41'),(54,'register?ref=TTBOTH676','6GUMI1',NULL,0,'2026-10-27 12:46:00'),(55,'register?ref=TTBOTH233','VXkr5g',NULL,0,'2026-10-27 14:58:23'),(56,'register?ref=TTBOTH171','uw6F0V',NULL,0,'2026-10-27 15:30:19'),(57,'register?ref=TTMEM837','IyIODv',NULL,0,'2026-10-27 15:44:09'),(58,'register?ref=TTMEM710','pImKNY',NULL,0,'2026-10-27 17:16:38'),(59,'register?ref=TTMEM481','sOhJ9c',NULL,0,'2026-10-28 13:01:13'),(60,'register?ref=TTMEM945','1Rzjfz',NULL,0,'2026-10-28 13:04:29'),(61,'register?ref=TTMEM989','inNJpK',NULL,0,'2026-10-28 13:07:55'),(62,'register?ref=TTMEM506','NboW0T',NULL,0,'2026-10-28 13:10:59'),(63,'register?ref=TTMEM145','HAOyHP',NULL,0,'2026-10-28 13:25:52'),(64,'register?ref=TTMEM379','mPl9Jl',NULL,0,'2026-10-28 13:57:43');
/*!40000 ALTER TABLE `short_urls` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tax_rates_history`
--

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

--
-- Dumping data for table `tax_rates_history`
--

LOCK TABLES `tax_rates_history` WRITE;
/*!40000 ALTER TABLE `tax_rates_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `tax_rates_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_gst`
--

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

--
-- Dumping data for table `user_gst`
--

LOCK TABLES `user_gst` WRITE;
/*!40000 ALTER TABLE `user_gst` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_gst` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_list_members`
--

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

--
-- Dumping data for table `user_list_members`
--

LOCK TABLES `user_list_members` WRITE;
/*!40000 ALTER TABLE `user_list_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_list_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_lists`
--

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

--
-- Dumping data for table `user_lists`
--

LOCK TABLES `user_lists` WRITE;
/*!40000 ALTER TABLE `user_lists` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_lists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_project_rank`
--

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

--
-- Dumping data for table `user_project_rank`
--

LOCK TABLES `user_project_rank` WRITE;
/*!40000 ALTER TABLE `user_project_rank` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_project_rank` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_project_totals`
--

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

--
-- Dumping data for table `user_project_totals`
--

LOCK TABLES `user_project_totals` WRITE;
/*!40000 ALTER TABLE `user_project_totals` DISABLE KEYS */;
INSERT INTO `user_project_totals` VALUES (1,2,12572500.00,3,600,0,0.00,'2026-10-28 13:59:20'),(2,2,12572500.00,3,600,100,1095500.00,'2026-10-28 13:59:20'),(4,2,11477000.00,2,500,400,9366500.00,'2026-10-28 13:59:20'),(5,2,2110500.00,1,100,100,2110500.00,'2026-10-16 13:12:41');
/*!40000 ALTER TABLE `user_project_totals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `userbank`
--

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

--
-- Dumping data for table `userbank`
--

LOCK TABLES `userbank` WRITE;
/*!40000 ALTER TABLE `userbank` DISABLE KEYS */;
INSERT INTO `userbank` VALUES (1,4,0,'Axis Bank','Noida','AIRP0000001 ','Aman Sharma','8081509186342','4c730e36eb7d893aa103e58cca69d7ec','2026-10-21 07:42:29','2026-10-21 07:42:29',1,'Aman Sharma','2026-10-16 11:01:25',0),(2,5,0,'Capital Small Finance Bank','Gurugram','CSFB-1452145','Aman Sharma','12343546356784678','bd1400d79666906412a44cfdf4b4bd2f','2026-10-21 07:15:04','2026-10-21 07:15:04',1,'Aman Sharma','2026-10-21 12:45:04',0);
/*!40000 ALTER TABLE `userbank` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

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
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@nivaragrand.com','$2y$10$63CqcyQwd111qMh9OfKTieo7JXSRvqruxJRsdVd8jz9cGLYgvDqJO','Admin','User',1,'active','2026-10-15 15:26:32','2026-10-28 13:59:20',NULL,NULL,NULL,NULL,NULL,NULL,'IN',NULL,'9000000000',NULL,NULL,NULL,NULL,NULL,'127.0.0.1','/assets/img/default-user.png',1,1,NULL,NULL,NULL,NULL,0,'4563168757758502',NULL,NULL,NULL,1,4,23,NULL,'NA',0.00,0.00,0.00,0.00,0,0,0.00,0.00,12572500.00,4,1524000.00,7733950.00,0.00,2,0,0,0,2,0,0,0,0,0,0,0.00,'staff',0,'Individual',NULL,NULL,NULL,0,'not_started',0,0,0,0,NULL,NULL,NULL,NULL,0,1,NULL,NULL,0),(2,'broker@nivaragrand.com','$2y$10$IomjAGsqJPo6vHfU.jNV8uV3ZjOegxszvNNbFXf8ceTNxACwdZYHO','Broker','User',3,'active','2026-10-15 15:40:16','2026-10-28 13:59:20',NULL,NULL,'1990-01-01','S/O Test, 12 Demo Street, Test Colony','Gurgaon','HR','IN',122001,'9000000001','879445613214','DCFPA8080T','uploads/7e7b05aa363b486424f541c3084fd08d.png','uploads/062ff28319d3a64f9ddbf4ffcdd95b2c.png','uploads/97ffa327db82fc3c3895bb7ad40f1f34.jpg','127.0.0.1','/assets/img/default-user.png',1,1,NULL,NULL,NULL,NULL,1,'4563168757758503','4563168757758502',NULL,NULL,1,3,26,NULL,'Broker',753315.00,1095500.00,0.00,0.00,0,0,0.00,0.00,12572500.00,3,1524000.00,6967100.00,0.00,4,100,0,0,2,0,0,0,0,0,0,0.00,'member',0,'Individual',NULL,NULL,NULL,0,'verified',1,1,0,0,'2026-10-15 15:50:06','{\"aadhaar_name\":\"VERIFIED AADHAAR NAME\",\"dob\":\"1990-01-01\",\"gender\":\"M\",\"address\":\"S\\/O Test, 12 Demo Street, Test Colony\",\"city\":\"Gurgaon\",\"state\":\"HR\",\"pincode\":\"122001\",\"pan\":\"DCFPA8080T\",\"pan_name\":\"Broker User\"}',NULL,NULL,0,1,NULL,NULL,0),(4,'aman4kvision@gmail.com','$2y$10$mE2OTSKwCIOfcxY5s/HiqeNwgMlWks1Z1eCs7BtJKUK4cqf7.ejaO','Aman','Sharma',3,'active','2026-10-15 16:01:40','2026-10-28 13:59:24',NULL,NULL,'1999-06-18','Plot No. 70','Gurgaram','HR','IN',122001,'8080808080','789487544587','DCFPA4080K',NULL,NULL,NULL,'::1','/uploads/1792993315_fd0b789deda9dded2b36.png',1,0,NULL,'174596',NULL,NULL,1,'5359808518009765','4563168757758503',NULL,NULL,1,3,26,NULL,'Investor',0.00,12997400.00,0.00,0.00,0,0,0.00,0.00,11477000.00,2,1524000.00,1477350.00,0.00,5,590,0,0,2,0,0,0,0,0,0,0.00,'member',1,'Individual',NULL,NULL,NULL,0,'verified',1,1,1,0,'2026-10-16 11:03:08','{\"aadhaar_name\":\"VERIFIED AADHAAR NAME\",\"dob\":\"1990-01-01\",\"gender\":\"M\",\"address\":\"S\\/O Test, 12 Demo Street, Test Colony\",\"city\":\"Gurgaon\",\"state\":\"HR\",\"pincode\":\"122001\",\"pan\":\"DCFPA4080K\",\"pan_name\":\"Aman Sharma\"}',NULL,NULL,0,1,NULL,NULL,0),(5,'amangsipl@gmail.com','$2y$10$nkNs0WhKGLvQYRVIr5uaBe/nEOeWqupeASSGfYcT0sr.nOLZLdvb2','Aman','Sharma',3,'active','2026-10-15 16:44:34','2026-10-27 12:11:10',NULL,NULL,NULL,NULL,NULL,NULL,'IN',NULL,'8081509186',NULL,NULL,NULL,NULL,NULL,'::1','/assets/img/default-user.png',1,0,NULL,'139249',NULL,NULL,1,'1044837354838234','5359808518009765',NULL,NULL,0,3,24,NULL,'Investor',0.00,2110500.00,0.00,0.00,0,0,0.00,0.00,2110500.00,1,2019500.00,0.00,0.00,NULL,100,0,0,2,0,0,0,0,0,0,0.00,'member',0,'Individual',NULL,NULL,NULL,0,'not_started',0,0,1,0,NULL,NULL,NULL,NULL,0,1,NULL,NULL,0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `whatsapp_messages`
--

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

--
-- Dumping data for table `whatsapp_messages`
--

LOCK TABLES `whatsapp_messages` WRITE;
/*!40000 ALTER TABLE `whatsapp_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `whatsapp_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `withdrawals`
--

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

--
-- Dumping data for table `withdrawals`
--

LOCK TABLES `withdrawals` WRITE;
/*!40000 ALTER TABLE `withdrawals` DISABLE KEYS */;
INSERT INTO `withdrawals` VALUES (1,4,126630.00,126630.00,124097.40,'NEFT','1434534654636','1792648028_6e37e43658197bd7ccee.png','Axis Bank','8081509186342','completed','[\"17\",\"12\"]','',0.00,'2026-10-22 04:56:53',1,'2026-10-22 05:47:08','2026-10-22 05:47:08',1);
/*!40000 ALTER TABLE `withdrawals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'angc_infra'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-28 14:00:14
