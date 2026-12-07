
<?php

class Location extends Model
{
    public function getStates()
    {
        $stmt = $this->db->query(
            "SELECT id, state_name AS name
             FROM location_states
             ORDER BY state_name"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDistrictsByState($stateId)
    {
        $stmt = $this->db->prepare(
            "SELECT id, district_name AS name
             FROM location_districts
             WHERE state_id = :state_id
             ORDER BY district_name"
        );

        $stmt->execute([
            ':state_id' => $stateId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPostOfficesByDistrict($districtId)
    {
        $stmt = $this->db->prepare(
            "SELECT id, office_name AS name, pincode
             FROM location_post_offices
             WHERE district_id = :district_id
             ORDER BY office_name, pincode"
        );

        $stmt->execute([
            ':district_id' => $districtId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Validate the complete state > district > post-office selection.
     */
    public function resolveSelection($stateId, $districtId, $postOfficeId)
    {
        $stmt = $this->db->prepare(
            "SELECT
                s.id AS state_id,
                s.state_name,
                d.id AS district_id,
                d.district_name,
                po.id AS post_office_id,
                po.office_name,
                po.pincode
             FROM location_states s
             INNER JOIN location_districts d
                ON d.state_id = s.id
             INNER JOIN location_post_offices po
                ON po.district_id = d.id
             WHERE s.id = :state_id
               AND d.id = :district_id
               AND po.id = :post_office_id
             LIMIT 1"
        );

        $stmt->execute([
            ':state_id' => $stateId,
            ':district_id' => $districtId,
            ':post_office_id' => $postOfficeId
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: false;
    }

    /**
     * Find a previous selection when editing an older application.
     */
    public function findSelectionByNames($stateName, $officeName, $pincode)
    {
        $stmt = $this->db->prepare(
            "SELECT
                s.id AS state_id,
                d.id AS district_id,
                po.id AS post_office_id
             FROM location_states s
             INNER JOIN location_districts d
                ON d.state_id = s.id
             INNER JOIN location_post_offices po
                ON po.district_id = d.id
             WHERE LOWER(TRIM(s.state_name)) = LOWER(TRIM(:state_name))
               AND LOWER(TRIM(po.office_name)) = LOWER(TRIM(:office_name))
               AND po.pincode = :pincode
             ORDER BY d.id, po.id
             LIMIT 1"
        );

        $stmt->execute([
            ':state_name' => $stateName,
            ':office_name' => $officeName,
            ':pincode' => $pincode
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }
}
