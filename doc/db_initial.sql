/*
SQLyog Community v11.12 Beta1 (32 bit)
MySQL - 5.5.27 : Database - cbl.card
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`cbl.card` /*!40100 DEFAULT CHARACTER SET utf8 */;

USE `cbl.card`;

/*Table structure for table `tbl_option` */

DROP TABLE IF EXISTS `tbl_option`;

CREATE TABLE `tbl_option` (
  `OPTION_ID` int(11) NOT NULL AUTO_INCREMENT,
  `OPTION_VALUE` varchar(50) NOT NULL,
  `GROUP_NAME` varchar(50) NOT NULL,
  `PARENT_ID` int(11) DEFAULT NULL,
  `CREATED_BY` int(11) NOT NULL,
  `CREATED_DATE` datetime NOT NULL,
  `UPDATED_BY` int(11) DEFAULT NULL,
  `UPDATED_DATE` datetime DEFAULT NULL,
  `STATUS` tinyint(4) NOT NULL,
  PRIMARY KEY (`OPTION_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

/*Data for the table `tbl_option` */

insert  into `tbl_option`(`OPTION_ID`,`OPTION_VALUE`,`GROUP_NAME`,`PARENT_ID`,`CREATED_BY`,`CREATED_DATE`,`UPDATED_BY`,`UPDATED_DATE`,`STATUS`) values (1,'3','SD (%)',NULL,0,'0000-00-00 00:00:00',NULL,NULL,7),(2,'15','VAT (%)',NULL,0,'0000-00-00 00:00:00',NULL,NULL,7);

/*Table structure for table `tbl_permission` */

DROP TABLE IF EXISTS `tbl_permission`;

CREATE TABLE `tbl_permission` (
  `PERMISSION_ID` int(11) NOT NULL AUTO_INCREMENT,
  `PERMISSION_NAME` varchar(100) NOT NULL COMMENT 'example: create order, edit PI, Create User etc',
  `DETAILS` varchar(250) DEFAULT NULL,
  `GROUP_NAME` varchar(200) DEFAULT NULL,
  `MENU_NAME` varchar(200) NOT NULL,
  `ROUTE_NAME` varchar(100) NOT NULL,
  `PARENT_ID` int(11) NOT NULL,
  `STATUS` tinyint(4) NOT NULL COMMENT '1=Pending | 2=Approved | 3=Resolved | 4=Forwarded  | 5=Deployed  | 6=New  | 7=Active  | 8=Initiated  | 9=On Progress  | 10=Delivered  | -2=Declined | -3=Canceled | -5=Taking out | -6=Renewed/Replaced | -7=Inactive',
  PRIMARY KEY (`PERMISSION_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8;

/*Data for the table `tbl_permission` */

insert  into `tbl_permission`(`PERMISSION_ID`,`PERMISSION_NAME`,`DETAILS`,`GROUP_NAME`,`MENU_NAME`,`ROUTE_NAME`,`PARENT_ID`,`STATUS`) values (1,'create_user',NULL,'user','create_user','create_user',0,7),(2,'manage_user',NULL,'user','manage_user','manage_user',0,7),(3,'create_role',NULL,'user','create_role','create_role',0,7),(4,'manage_role',NULL,'user','manage_role','manage_role',0,7),(5,'create_option',NULL,'configuration','create_option','create_option',0,7),(6,'manage_option',NULL,'configuration','manage_option','manage_option',0,7),(7,'create_merchant',NULL,'configuration','create_merchant','create_merchant',0,7),(8,'manage_merchant',NULL,'configuration','manage_merchant','manage_merchant',0,7),(9,'upload_merchant_transaction_batch',NULL,'transaction','upload_merchant_transaction_batch','upload_merchant_transaction_batch',0,7),(10,'upload_merchant_transaction_individual',NULL,'transaction','upload_merchant_transaction_individual','upload_merchant_transaction_individual',0,7),(11,'upload_lounge_transaction_batch',NULL,'transaction','upload_lounge_transaction_batch','upload_lounge_transaction_batch',0,7),(12,'upload_lounge_transaction_individual',NULL,'transaction','upload_lounge_transaction_individual','upload_lounge_transaction_individual',0,7),(13,'manage_merchant_transaction',NULL,'transaction','manage_merchant_transaction','manage_merchant_transaction',0,7),(14,'manage_lounge_transaction',NULL,'transaction','manage_lounge_transaction','manage_lounge_transaction',0,7),(15,'upload_general_expenditure_batch',NULL,'general_expenditure','upload_general_expenditure_batch','upload_general_expenditure_batch',0,7),(16,'upload_general_expenditure_individual',NULL,'general_expenditure','upload_general_expenditure_individual','upload_general_expenditure_individual',0,7),(17,'manage_general_expenditure',NULL,'general_expenditure','manage_general_expenditure','manage_general_expenditure',0,7),(18,'upload_branding_expenditure',NULL,'branding_expenditure','upload_branding_expenditure','upload_branding_expenditure',0,7),(19,'manage_branding_expenditure',NULL,'branding_expenditure','manage_branding_expenditure','manage_branding_expenditure',0,7),(20,'total_expenditure',NULL,'report','total_expenditure','total_expenditure',0,7),(21,'dashboard_summary',NULL,'dashboard','dashboard_summary','#',0,7);

/*Table structure for table `tbl_role` */

DROP TABLE IF EXISTS `tbl_role`;

CREATE TABLE `tbl_role` (
  `ROLE_ID` int(11) NOT NULL AUTO_INCREMENT,
  `ROLE_NAME` varchar(100) NOT NULL,
  `DETAILS` varchar(255) DEFAULT NULL,
  `PERMISSION_NAME` text NOT NULL,
  `CREATED_BY` int(11) NOT NULL,
  `CREATED_DATE` datetime NOT NULL,
  `UPDATED_BY` int(11) DEFAULT NULL,
  `UPDATED_DATE` datetime DEFAULT NULL,
  `STATUS` tinyint(4) NOT NULL COMMENT '1=Pending | 2=Approved | 3=Resolved | 4=Forwarded  | 5=Deployed  | 6=New  | 7=Active  | 8=Initiated  | 9=On Progress  | 10=Delivered  | -2=Declined | -3=Canceled | -5=Taking out | -6=Renewed/Replaced | -7=Inactive',
  PRIMARY KEY (`ROLE_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `tbl_role` */

/*Table structure for table `tbl_user` */

DROP TABLE IF EXISTS `tbl_user`;

CREATE TABLE `tbl_user` (
  `USER_ID` int(11) NOT NULL AUTO_INCREMENT,
  `ROLE_ID` int(11) DEFAULT NULL,
  `USER_NAME` varchar(50) NOT NULL,
  `USER_EMAIL` varchar(50) NOT NULL,
  `USER_PHONE` varchar(50) NOT NULL,
  `USER_PASSWORD` varchar(50) NOT NULL,
  `USER_PASSWORD_HISTORY` text,
  `CREATED_BY` int(11) DEFAULT NULL,
  `CREATED_DATE` datetime DEFAULT NULL,
  `UPDATED_BY` int(11) DEFAULT NULL,
  `UPDATED_DATE` datetime DEFAULT NULL,
  `STATUS` tinyint(4) NOT NULL COMMENT '1=active | -1=inactive',
  PRIMARY KEY (`USER_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

/*Data for the table `tbl_user` */

insert  into `tbl_user`(`USER_ID`,`ROLE_ID`,`USER_NAME`,`USER_EMAIL`,`USER_PHONE`,`USER_PASSWORD`,`USER_PASSWORD_HISTORY`,`CREATED_BY`,`CREATED_DATE`,`UPDATED_BY`,`UPDATED_DATE`,`STATUS`) values (1,0,'admin','admin@nns-solution.net','1234567890','l0y7QkzEyLXkyLLL_BEuJVjUterSeR98qEDwMa1y0TI%2C','',NULL,'2015-09-13 12:06:23',NULL,'2015-10-28 12:39:32',9);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
