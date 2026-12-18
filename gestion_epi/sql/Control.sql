CREATE TABLE control (
    id_user int NOT NULL,
    id_material int NOT NULL,
    date date NOT NULL,
	rapport TEXT NOT NULL,
	isExecptionnel boolean NOT NULL DEFAULT FALSE,
	
	PRIMARY KEY (id_user, id_material, date),

    CONSTRAINT fk_control_user FOREIGN KEY (id_user) REFERENCES user(id),
    CONSTRAINT fk_control_material FOREIGN KEY (id_material) REFERENCES user(id)
) ;