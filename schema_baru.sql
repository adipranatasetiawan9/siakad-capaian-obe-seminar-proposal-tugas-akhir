CREATE TABLE matakuliah (
    id_matkul INT AUTO_INCREMENT PRIMARY KEY,
    kode_matkul VARCHAR(20) UNIQUE,
    nama_matkul VARCHAR(100) NOT NULL,
    id_dosen INT,
    FOREIGN KEY (id_dosen) REFERENCES dosen(id_dosen)
);

CREATE TABLE presensi (
    id_presensi INT AUTO_INCREMENT PRIMARY KEY,
    id_mahasiswa INT NOT NULL,
    id_matkul INT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Hadir','Izin','Sakit','Alpa') DEFAULT 'Hadir',
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
    FOREIGN KEY (id_matkul) REFERENCES matakuliah(id_matkul)
);

CREATE TABLE tugas (
    id_tugas INT AUTO_INCREMENT PRIMARY KEY,
    id_mahasiswa INT NOT NULL,
    id_matkul INT NOT NULL,
    nama_tugas VARCHAR(100),
    nilai DECIMAL(5,2) NOT NULL,
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
    FOREIGN KEY (id_matkul) REFERENCES matakuliah(id_matkul)
);

CREATE TABLE capaian_obe (
    id_capaian INT AUTO_INCREMENT PRIMARY KEY,
    id_mahasiswa INT NOT NULL,
    id_matkul INT NOT NULL,
    cpmk VARCHAR(50),
    nilai_capaian DECIMAL(5,2) NOT NULL,
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id_mahasiswa),
    FOREIGN KEY (id_matkul) REFERENCES matakuliah(id_matkul)
);
