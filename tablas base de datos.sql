USE fitwod_tracker;

CREATE TABLE IF NOT EXISTS movimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    categoria ENUM('Halterofilia', 'Gimnásticos', 'Cardio') NOT NULL,
    tipo_medida ENUM('Peso', 'Repeticiones', 'Tiempo') NOT NULL
);

CREATE TABLE IF NOT EXISTS marcas_personales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    movimiento_id INT NOT NULL,
    valor DECIMAL(6,2) NOT NULL,
    notas VARCHAR(255) NULL,
    fecha_marca DATE NOT NULL,
    CONSTRAINT fk_pr_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_pr_movimiento FOREIGN KEY (movimiento_id) REFERENCES movimientos(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS wods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    modalidad ENUM('AMRAP', 'EMOM', 'For Time', 'Tabata', 'Otro') NOT NULL,
    descripcion TEXT NOT NULL,
    resultado VARCHAR(100) NULL,
    sensaciones ENUM('Fácil', 'Moderado', 'Exigente', 'Al límite') DEFAULT 'Moderado',
    fecha_entrenamiento DATE NULL,
    completado BOOLEAN DEFAULT FALSE,
    CONSTRAINT fk_wod_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

INSERT IGNORE INTO movimientos (nombre, categoria, tipo_medida) VALUES
('Snatch (Arrancada)', 'Halterofilia', 'Peso'),
('Clean & Jerk (Dos Tiempos)', 'Halterofilia', 'Peso'),
('Deadlift (Peso Muerto)', 'Halterofilia', 'Peso'),
('Back Squat (Sentadilla Trasera)', 'Halterofilia', 'Peso'),
('Bar Muscle-Up', 'Gimnásticos', 'Repeticiones'),
('Strict Pull-Up (Dominadas Estrictas)', 'Gimnásticos', 'Repeticiones'),
('Handstand Push-Up (HSPU)', 'Gimnásticos', 'Repeticiones'),
('Remo 2000m', 'Cardio', 'Tiempo');