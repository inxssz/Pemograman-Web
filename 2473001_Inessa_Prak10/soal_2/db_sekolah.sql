CREATE DATABASE IF NOT EXISTS db_sekolah;
USE db_sekolah;

CREATE TABLE siswa (
    id    INT(10)      NOT NULL AUTO_INCREMENT,
    nama  VARCHAR(100) NOT NULL,
    kelas VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id)
);