SET @sc  = (SELECT id_matkul FROM matakuliah WHERE kode_matkul='MKK020127');
SET @asg = (SELECT id_matkul FROM matakuliah WHERE kode_matkul='MKB020117');
SET @sta = (SELECT id_matkul FROM matakuliah WHERE kode_matkul='MPB020102');
SET @cyb = (SELECT id_matkul FROM matakuliah WHERE kode_matkul='MKK-020124');
UPDATE rtm SET tgl_realisasi='2026-11-23' WHERE id_matkul=@sc AND pertemuan_ke=11;
INSERT INTO presensi (id_mahasiswa, id_matkul, tanggal, status) VALUES (1,@sc,'2026-11-23','Hadir');
INSERT INTO rtm (id_matkul, pertemuan_ke, jenis, tgl_rencana) SELECT @asg, pertemuan_ke, jenis, tgl_rencana FROM rtm WHERE id_matkul=@sc;
INSERT INTO rtm (id_matkul, pertemuan_ke, jenis, tgl_rencana) SELECT @sta, pertemuan_ke, jenis, tgl_rencana FROM rtm WHERE id_matkul=@sc;
INSERT INTO rtm (id_matkul, pertemuan_ke, jenis, tgl_rencana) SELECT @cyb, pertemuan_ke, jenis, tgl_rencana FROM rtm WHERE id_matkul=@sc;
UPDATE rtm SET tgl_realisasi=tgl_rencana WHERE id_matkul=@asg AND pertemuan_ke IN (1,2,3,4,5,6,7,8,10,11,12);
UPDATE rtm SET tgl_realisasi=DATE_ADD(tgl_rencana, INTERVAL 2 DAY) WHERE id_matkul=@sta AND pertemuan_ke<=8;
UPDATE rtm SET tgl_realisasi=DATE_ADD(tgl_rencana, INTERVAL 5 DAY) WHERE id_matkul=@cyb AND pertemuan_ke<=7;
INSERT INTO presensi (id_mahasiswa, id_matkul, tanggal, status)
SELECT 1, id_matkul, tgl_realisasi, CASE WHEN pertemuan_ke IN (6,7,11,12) THEN 'Alpa' ELSE 'Hadir' END FROM rtm WHERE id_matkul=@asg AND tgl_realisasi IS NOT NULL;
INSERT INTO presensi (id_mahasiswa, id_matkul, tanggal, status)
SELECT 1, id_matkul, tgl_realisasi, 'Hadir' FROM rtm WHERE id_matkul IN (@sta, @cyb) AND tgl_realisasi IS NOT NULL;
