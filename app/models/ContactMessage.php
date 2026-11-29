
<?php

class ContactMessage extends Model
{
    /**
     * Save a new contact message.
     */
    public function create($data)
    {
        $sql = "INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES
                (:name, :email, :subject, :message)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name'    => $data['name'],
            ':email'   => $data['email'],
            ':subject' => $data['subject'],
            ':message' => $data['message']
        ]);
    }
}
