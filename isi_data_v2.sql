ALTER TABLE matakuliah ADD COLUMN sumber ENUM('Simulasi','SIMAT') NOT NULL DEFAULT 'Simulasi';
UPDATE dosen SET nama='Dr. Hozairi, S.T., M.T', nidn=NULL, email=NULL, bidang=NULL WHERE id_dosen=1;
INSERT INTO dosen (nama) VALUES ('Miftahul Walid, S.Kom., MT'),('Ary Iswahyudi, S.Si., M.T'),('Rofiuddin, M.Kom'),('Hoiriyah, S.Kom., M.Kom');
INSERT INTO matakuliah (kode_matkul, nama_matkul, id_dosen, hari, jam, ruang, sumber) VALUES
('MKK020127','Sistem Cerdas',(SELECT id_dosen FROM dosen WHERE nama LIKE 'Miftahul Walid%'),'Senin','07:30 - 09:10','RUANG-2 TI','SIMAT'),
('MKB020117','Aplikasi Sistem Informasi Geografis',(SELECT id_dosen FROM dosen WHERE nama LIKE 'Ary Iswahyudi%'),'Senin','12:30 - 14:10','LAB GIS','SIMAT'),
('MKB020122','Mobile Programing Lanjut',(SELECT id_dosen FROM dosen WHERE nama LIKE 'Rofiuddin%'),'Selasa','07:30 - 09:10','LAB. IoT','SIMAT'),
('MPB020102','Seminar Tugas Akhir',1,'Rabu','10:50 - 12:30','RUANG-1 TI','SIMAT'),
('MKK-020124','Pengamanan Sistem Cyber',(SELECT id_dosen FROM dosen WHERE nama LIKE 'Hoiriyah%'),'Sabtu','07:30 - 09:10','LAB. IoT','SIMAT');
SET @sc = (SELECT id_matkul FROM matakuliah WHERE kode_matkul='MKK020127');
INSERT INTO format_penilaian (id_matkul, komponen, bobot) VALUES (@sc,'Absensi',15),(@sc,'Tugas',15),(@sc,'UTS',30),(@sc,'UAS',40);
INSERT INTO rtm (id_matkul, pertemuan_ke, jenis, tgl_rencana, tgl_realisasi) VALUES
(@sc,1,'Tatap Muka','2026-09-07','2026-09-14'),
(@sc,2,'Tatap Muka','2026-09-14','2026-09-21'),
(@sc,3,'Tatap Muka','2026-09-21','2026-09-28'),
(@sc,4,'Tatap Muka','2026-09-28','2026-10-05'),
(@sc,5,'Tatap Muka','2026-10-05','2026-10-12'),
(@sc,6,'Tatap Muka','2026-10-12','2026-10-19'),
(@sc,7,'Tatap Muka','2026-10-19','2026-10-23'),
(@sc,8,'UTS','2026-10-26','2026-10-28'),
(@sc,9,'Tatap Muka','2026-11-02','2026-11-02'),
(@sc,10,'Tatap Muka','2026-11-09','2026-11-09'),
(@sc,11,'Tatap Muka','2026-11-16',NULL),
(@sc,12,'Tatap Muka','2026-11-23',NULL),
(@sc,13,'Tatap Muka','2026-11-30',NULL),
(@sc,14,'Tatap Muka','2026-12-07',NULL),
(@sc,15,'Tatap Muka','2026-12-14',NULL),
(@sc,16,'UAS','2026-12-21',NULL);
INSERT INTO presensi (id_mahasiswa, id_matkul, tanggal, status) VALUES
(1,@sc,'2026-09-14','Hadir'),(1,@sc,'2026-09-21','Sakit'),(1,@sc,'2026-09-28','Hadir'),
(1,@sc,'2026-10-05','Sakit'),(1,@sc,'2026-10-12','Hadir'),(1,@sc,'2026-10-19','Sakit'),
(1,@sc,'2026-10-23','Hadir'),(1,@sc,'2026-10-28','Hadir'),(1,@sc,'2026-11-02','Hadir'),
(1,@sc,'2026-11-09','Hadir');
