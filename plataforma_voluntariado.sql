USE plataforma_voluntariado;

-- Tabela de ONGs
CREATE TABLE ongs (
    id_ong INT AUTO_INCREMENT PRIMARY KEY,
    nome_organizacao VARCHAR(255) NOT NULL,
    email VARCHAR(191) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    sobre TEXT,
    causa_principal VARCHAR(100),
    localizacao VARCHAR(255),
    website VARCHAR(255),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ativo BOOLEAN DEFAULT TRUE
);

-- Tabela de Voluntários
CREATE TABLE voluntarios (
    id_voluntario INT AUTO_INCREMENT PRIMARY KEY,
    nome_completo VARCHAR(255) NOT NULL,
    email VARCHAR(191) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    sobre TEXT,
    disponibilidade VARCHAR(255),
    habilidades TEXT,
    areas_interesse TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ativo BOOLEAN DEFAULT TRUE
);

-- Tabela para reset de senhas
CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(191) NOT NULL,
    token VARCHAR(255) NOT NULL,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    utilizado BOOLEAN DEFAULT FALSE
);
