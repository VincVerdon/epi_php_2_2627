
CREATE TABLE control (
    id_user INT NOT NULL,
    id_material INT NOT NULL,
    date DATE NOT NULL,
    report TEXT NOT NULL,
    is_exceptional BOOLEAN NOT NULL DEFAULT FALSE,

    PRIMARY KEY (id_user, id_material, date),

    CONSTRAINT fk_control_user
        FOREIGN KEY (id_user)
        REFERENCES user(id),

    CONSTRAINT fk_control_material
        FOREIGN KEY (id_material)
        REFERENCES material(id)
);
