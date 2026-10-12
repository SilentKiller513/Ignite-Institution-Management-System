-- Lets a teacher attach existing (or newly uploaded) learning materials to
-- an assignment when creating/editing it.
CREATE TABLE IF NOT EXISTS assignment_materials (
    assignment_id INT NOT NULL,
    material_id INT NOT NULL,

    PRIMARY KEY (assignment_id, material_id),

    CONSTRAINT fk_am_assignment
        FOREIGN KEY (assignment_id)
        REFERENCES assignments(assignment_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_am_material
        FOREIGN KEY (material_id)
        REFERENCES learning_materials(material_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE INDEX idx_assignment_materials_material
    ON assignment_materials(material_id);
