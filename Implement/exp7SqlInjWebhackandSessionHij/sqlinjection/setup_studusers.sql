CREATE DATABASE IF NOT EXISTS studusers;
USE studusers;

CREATE TABLE IF NOT EXISTS `login_user` (
  `id` int(11) NOT NULL,
  `name` varchar(60) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `password` varchar(300) NOT NULL
);

DELETE FROM login_user;
INSERT INTO login_user VALUES (1, 'IT', 'admin', 'admin');
INSERT INTO login_user VALUES (2, 'Vidya', 'vv', 'vv');
INSERT INTO login_user VALUES (3, 'hacker', 'system', 'manager');
INSERT INTO login_user VALUES (4, 'iamstrongest', 'system', 'Ethical@#$%Hacking');
