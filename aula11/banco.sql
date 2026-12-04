create database if not exists login_hash

character set utf8mb4 collate utf8mb4_unicode_ci;
 
use login_hash;

create table if not exists usuarios (

	id int auto_increment primary key,

    nome varchar(100) not null,

    email varchar(100) not null unique,

    senha varchar(255) not null);
 