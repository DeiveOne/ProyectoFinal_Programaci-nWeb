-- Migración segura para bases existentes: añade la relación N:M sin borrar datos.
CREATE TABLE IF NOT EXISTS asunto_procurador (
    num_expediente INT NOT NULL,
    id_usuario INT NOT NULL,
    PRIMARY KEY (num_expediente, id_usuario),
    CONSTRAINT fk_ap_asunto FOREIGN KEY (num_expediente)
        REFERENCES asunto(num_expediente) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ap_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;