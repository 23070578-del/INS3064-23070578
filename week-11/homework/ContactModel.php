<?php

namespace App\Models;

class ContactModel extends Model
{
    // Get all contacts
    public function getAll(): array
    {
        $sql = "SELECT * FROM contacts ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Get one contact by ID
    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM contacts WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    // Create a new contact
    public function create(array $data): bool
    {
        $sql = "INSERT INTO contacts
                (name, email, phone, group_name, notes)
                VALUES
                (:name, :email, :phone, :group_name, :notes)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'name' => trim($data['name']),
            'email' => $data['email'] ?: null,
            'phone' => $data['phone'] ?: null,
            'group_name' => $data['group_name'] ?: 'General',
            'notes' => $data['notes'] ?: null
        ]);
    }

    // Update an existing contact
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE contacts
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    group_name = :group_name,
                    notes = :notes
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'name' => trim($data['name']),
            'email' => $data['email'] ?: null,
            'phone' => $data['phone'] ?: null,
            'group_name' => $data['group_name'] ?: 'General',
            'notes' => $data['notes'] ?: null
        ]);
    }

    // Delete a contact
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM contacts WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }
}
