
<?php

class Category extends Model
{
    // Get all active main categories
    public function getMainCategories()
    {
        $sql = "SELECT id, name, slug
                FROM categories
                WHERE parent_id IS NULL
                AND status = 'active'
                ORDER BY sort_order ASC, name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }


    // Find an active main category using its slug
    public function findMainCategoryBySlug($slug)
    {
        $sql = "SELECT id, name, slug
                FROM categories
                WHERE slug = :slug
                AND parent_id IS NULL
                AND status = 'active'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':slug' => $slug
        ]);

        return $stmt->fetch();
    }


    // Get active subcategories of a selected main category
    public function getSubcategories($parentId)
    {
        $sql = "SELECT id, name
                FROM categories
                WHERE parent_id = :parent_id
                AND status = 'active'
                ORDER BY sort_order ASC, name ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':parent_id' => $parentId
        ]);

        return $stmt->fetchAll();
    }


    // Check whether a subcategory belongs to a main category
    public function subcategoryBelongsToParent($subcategoryId, $parentId)
    {
        $sql = "SELECT id
                FROM categories
                WHERE id = :subcategory_id
                AND parent_id = :parent_id
                AND status = 'active'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':subcategory_id' => $subcategoryId,
            ':parent_id' => $parentId
        ]);

        return (bool) $stmt->fetch();
    }
    // Find an active main category using its ID
public function findMainCategoryById($categoryId)
{
    $sql = "SELECT id, name, slug
            FROM categories
            WHERE id = :id
            AND parent_id IS NULL
            AND status = 'active'
            LIMIT 1";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        ':id' => $categoryId
    ]);

    return $stmt->fetch();
}

// Find the active main category of a subcategory
public function findMainCategoryBySubcategoryId($subcategoryId)
{
    $sql = "SELECT main.id, main.name, main.slug
            FROM categories AS sub
            INNER JOIN categories AS main
                ON sub.parent_id = main.id
            WHERE sub.id = :subcategory_id
            AND sub.status = 'active'
            AND main.status = 'active'
            AND main.parent_id IS NULL
            LIMIT 1";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        ':subcategory_id' => $subcategoryId
    ]);

    return $stmt->fetch();
}
}
