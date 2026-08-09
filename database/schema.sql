CREATE DATABASE IF NOT EXISTS clinica;
USE clinica;

-- Specialties table
CREATE TABLE especialidade (
    id INTEGER AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(100) NOT NULL,
    sigla CHAR(3) NOT NULL
) ENGINE=INNODB;

-- Doctors table
CREATE TABLE medico (
    id_medico INTEGER AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(11) NOT NULL,
    endereco VARCHAR(100) NOT NULL,
    numero CHAR(10),
    bairro VARCHAR(60),
    cidade VARCHAR(80),
    estado CHAR(2),
    crm VARCHAR(20),
    salario DECIMAL(12, 2),
    celular VARCHAR(15),
    cod_esp INTEGER,
    FOREIGN KEY (cod_esp) REFERENCES especialidade(id)
) ENGINE=INNODB;

-- Patients table
CREATE TABLE paciente (
    id INTEGER AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    endereco VARCHAR(100),
    numero CHAR(50),
    complemento VARCHAR(50),
    bairro VARCHAR(50),
    cidade VARCHAR(80),
    estado VARCHAR(11),
    cpf VARCHAR(11),
    rg VARCHAR(9),
    telefone VARCHAR(15),
    celular VARCHAR(15),
    email VARCHAR(100)
) ENGINE=INNODB;

-- Nurse roles table
CREATE TABLE funcao (
    id INTEGER AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(100)
) ENGINE=INNODB;

-- Nurses table
CREATE TABLE enfermeiro (
    matricula INTEGER AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    endereco VARCHAR(100),
    numero CHAR(10),
    bairro VARCHAR(50),
    cidade VARCHAR(80),
    estado CHAR(2),
    cpf VARCHAR(11),
    rg VARCHAR(9),
    telefone VARCHAR(15),
    celular VARCHAR(15),
    email VARCHAR(100),
    salario NUMERIC(12, 2),
    turno_trabalho VARCHAR(15),
    id_funcao INTEGER,
    FOREIGN KEY (id_funcao) REFERENCES funcao(id)
) ENGINE=INNODB;
