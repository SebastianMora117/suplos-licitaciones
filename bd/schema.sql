CREATE DATABASE IF NOT EXISTS suplos_licitaciones
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE suplos_licitaciones;

CREATE TABLE IF NOT EXISTS actividades (
    id               INT          NOT NULL AUTO_INCREMENT,
    codigo_segmento  INT          NOT NULL,
    segmento         VARCHAR(200) NOT NULL,
    codigo_familia   INT          NOT NULL,
    familia          VARCHAR(200) NOT NULL,
    codigo_clase     INT          NOT NULL,
    clase            VARCHAR(200) NOT NULL,
    codigo_producto  INT          NOT NULL,
    producto         VARCHAR(200) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ofertas (
    id             INT           NOT NULL AUTO_INCREMENT,
    consecutivo    VARCHAR(20)   NOT NULL UNIQUE,
    objeto         VARCHAR(150)  NOT NULL,
    descripcion    VARCHAR(400)  NOT NULL,
    moneda         VARCHAR(3)    NOT NULL,
    presupuesto    DECIMAL(15,2) NOT NULL,
    actividad_id   INT           NOT NULL,
    fecha_inicio   DATE          NOT NULL,
    hora_inicio    TIME          NOT NULL,
    fecha_cierre   DATE          NOT NULL,
    hora_cierre    TIME          NOT NULL,
    estado         VARCHAR(20)   NOT NULL DEFAULT 'activo',
    creado_en      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_oferta_actividad FOREIGN KEY (actividad_id) REFERENCES actividades(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ofertas_documentos (
    id            INT          NOT NULL AUTO_INCREMENT,
    licitacion_id INT          NOT NULL,
    titulo        VARCHAR(100) NOT NULL,
    descripcion   VARCHAR(200) NOT NULL,
    archivo       VARCHAR(255) NOT NULL,
    creado_en     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_doc_oferta FOREIGN KEY (licitacion_id) REFERENCES ofertas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;