CREATE TABLE format_penilaian (
  id_format INT AUTO_INCREMENT PRIMARY KEY,
  id_matkul INT NOT NULL,
  komponen ENUM('Absensi','Tugas','UTS','UAS') NOT NULL,
  bobot DECIMAL(5,2) NOT NULL,
  UNIQUE KEY uq_format (id_matkul, komponen),
  FOREIGN KEY (id_matkul) REFERENCES matakuliah(id_matkul)
);
CREATE TABLE rtm (
  id_rtm INT AUTO_INCREMENT PRIMARY KEY,
  id_matkul INT NOT NULL,
  pertemuan_ke INT NOT NULL,
  jenis ENUM('Tatap Muka','UTS','UAS') NOT NULL DEFAULT 'Tatap Muka',
  tgl_rencana DATE NULL,
  tgl_realisasi DATE NULL,
  UNIQUE KEY uq_rtm (id_matkul, pertemuan_ke),
  FOREIGN KEY (id_matkul) REFERENCES matakuliah(id_matkul)
);
CREATE TABLE nilai_komponen (
  id_nilai INT AUTO_INCREMENT PRIMARY KEY,
  id_mahasiswa INT NOT NULL,
  id_matkul INT NOT NULL,
  komponen ENUM('UTS','UAS') NOT NULL,
  nilai DECIMAL(5,2) NOT NULL,
  UNIQUE KEY uq_nilai (id_mahasiswa, id_matkul, komponen),
  FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
  FOREIGN KEY (id_matkul) REFERENCES matakuliah(id_matkul)
);
CREATE TABLE cpmk (
  id_cpmk INT AUTO_INCREMENT PRIMARY KEY,
  id_matkul INT NOT NULL,
  kode VARCHAR(20) NOT NULL,
  deskripsi VARCHAR(255),
  UNIQUE KEY uq_cpmk (id_matkul, kode),
  FOREIGN KEY (id_matkul) REFERENCES matakuliah(id_matkul)
);
CREATE TABLE pemetaan_cpmk (
  id_pemetaan INT AUTO_INCREMENT PRIMARY KEY,
  id_cpmk INT NOT NULL,
  komponen ENUM('Absensi','Tugas','UTS','UAS') NOT NULL,
  bobot DECIMAL(5,2) NOT NULL,
  UNIQUE KEY uq_pemetaan (id_cpmk, komponen),
  FOREIGN KEY (id_cpmk) REFERENCES cpmk(id_cpmk)
);
