
CREATE DATABASE rentacar
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

CREATE TABLE automjetet (
    automjetiid INT AUTO_INCREMENT PRIMARY KEY,
    kategoriaid INT,
    emri VARCHAR(100),
    nrregjistrimi VARCHAR(20),
    pershkrimi TEXT,
    FOREIGN KEY (kategoriaid) REFERENCES kategorit(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE kategorit (
    kategoriaid INT AUTO_INCREMENT PRIMARY KEY,
    emri VARCHAR(100),
    pershkrimi TEXT,
    kostoja DECIMAL(10,2)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE klientet (
    klientiid INT AUTO_INCREMENT PRIMARY KEY,
    emri VARCHAR(100),
    mbiemri VARCHAR(100),
    email VARCHAR(100),
    telefoni VARCHAR(20),
    nrpersonal VARCHAR(20),
    komuna VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE perdoruesit (
    perdoruesiid INT AUTO_INCREMENT PRIMARY KEY,
    emri VARCHAR(100),
    mbiemri VARCHAR(100),
    email VARCHAR(100),
    fjalekalimi VARCHAR(255),
    telefoni VARCHAR(20),
    nrpersonal VARCHAR(20),
    komuna VARCHAR(100),
    role INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE rezervimet (
    rezervimiid INT AUTO_INCREMENT PRIMARY KEY,
    automjetiid INT,
    perdoruesiid INT,
    klientiid INT,
    dataemarrjes DATE,
    dataekthimit DATE,
    komente TEXT,
    FOREIGN KEY (automjetiid) REFERENCES automjetet(automjetiid),
    FOREIGN KEY (perdoruesiid) REFERENCES perdoruesit(perdoruesiid),
    FOREIGN KEY (klientiid) REFERENCES klientet(klientiid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
