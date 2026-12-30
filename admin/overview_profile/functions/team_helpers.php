<?php


/*
|--------------------------------------------------------------------------
| Get Member Name
|--------------------------------------------------------------------------
*/

function getMemberName($member, $type)
{
    if ($type === 'business_development_manager' || $type === 'business_channel_manager' || $type === 'relationship_manager') {
        return trim(
            ($member['name'] ?? '') . ' ' .
            ($member['employee_id'] ?? '')
        );
    }

    if ($type === 'institution') {
        return trim(
            ($member['name'] ?? '') . ' ' .
            ($member['institution_id'] ?? '')
        );
    }

    $idColumns = [
        'chief_techno_enterprise' => 'chief_techno_enterprise_id',
        'executive_techno_enterprise' => 'executive_techno_enterprise_id',
        'super_techno_enterprise' => 'super_techno_enterprise_id',
        'business_mentor' => 'business_mentor_id',
        'business_development_manager' => 'employee_id',
        'relationship_manager' => 'employee_id',
        'business_channel_manager' => 'employee_id',
        'master_franchisee' => 'master_franchisee_id',
        'sponsor_franchisee' => 'sponsor_franchisee_id',
        'corporate_agency' => 'corporate_agency_id',
        'sub_franchisee' => 'sub_franchisee_id',
        'travel_consultant' => 'ca_travelagency_id',
        'institution_branch_manager' => 'institution_branch_manager_id',
        'customer' => 'ca_customer_id'
    ];

    $idColumn = $idColumns[$type] ?? '';

    $memberId = $idColumn
        ? ($member[$idColumn] ?? '')
        : '';

    return trim(
        ($member['firstname'] ?? '') . ' ' .
        ($member['lastname'] ?? '') . ' ' .
        $memberId
    );
}



/*
|--------------------------------------------------------------------------
| Get Phone Number
|--------------------------------------------------------------------------
*/

function getMemberPhone($member)
{
    if (!empty($member['contact_no'])) {
        return $member['contact_no'];
    }

    if (!empty($member['contact'])) {
        return $member['contact'];
    }

    return '--';
}



/*
|--------------------------------------------------------------------------
| Get Profile Image
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Get Profile Image
|--------------------------------------------------------------------------
*/

function getProfileImage($conn, $member, $type)
{
    /*
    |--------------------------------------------------------------------------
    | CTE, ETE, STE - Get Image From Documents Table
    |--------------------------------------------------------------------------
    */

    $documentTypes = [
        'chief_techno_enterprise' => 'chief_techno_enterprise_id',
        'executive_techno_enterprise' => 'executive_techno_enterprise_id',
        'super_techno_enterprise' => 'super_techno_enterprise_id'
    ];

    if (isset($documentTypes[$type])) {

        $idColumn = $documentTypes[$type];

        $userId = $member[$idColumn] ?? '';

        if (!empty($userId)) {

            $sql = "
                SELECT profile_pic
                FROM documents
                WHERE user_id = ?
                AND profile_pic IS NOT NULL
                AND profile_pic != ''
                LIMIT 1
            ";

            $stmt = $conn->prepare($sql);
            $stmt->execute([$userId]);

            $profilePic = $stmt->fetchColumn();

            if (!empty($profilePic)) {
                return '../../uploading/' . $profilePic;
            }
        }

        return '../../uploading/not_uploaded.png';
    }

    /*
    |--------------------------------------------------------------------------
    | Other Members - Get Image From Their Own Table
    |--------------------------------------------------------------------------
    */

    if (!empty($member['profile_pic'])) {
        return '../../uploading/' . $member['profile_pic'];
    }

    return '../../uploading/not_uploaded.png';
}



/*
|--------------------------------------------------------------------------
| Get Team Count
|--------------------------------------------------------------------------
*/

function getTeamCount(
    $conn,
    $memberId,
    $memberType,
    $hierarchyConfig
) {

    if (!isset($hierarchyConfig[$memberType])) {
        return 0;
    }


    $total = 0;


    foreach ($hierarchyConfig[$memberType] as $config) {


        $table = $config['table'];

        $parentColumn = $config['parent_column'];


        $sql = "
            SELECT COUNT(*)
            FROM `$table`
            WHERE `$parentColumn` = ?
            AND status = '1'
        ";


        /*
        |--------------------------------------------------------------------------
        | Extra conditions
        |--------------------------------------------------------------------------
        */

        if (
            isset($config['conditions']) &&
            is_array($config['conditions'])
        ) {

            foreach ($config['conditions'] as $condition) {

                $sql .= " AND " . $condition;
            }

        }


        $stmt = $conn->prepare($sql);

        $stmt->execute(array($memberId));


        $total += (int)$stmt->fetchColumn();

    }


    return $total;
}



/*
|--------------------------------------------------------------------------
| Get Package Count
|--------------------------------------------------------------------------
*/

function getPackageCount(
    $conn,
    $memberId,
    $memberType
) {

    $packageColumns = [

        'chief_techno_enterprise' => 'bch_id',

        'business_development_manager' => 'bdm_id',
        
        'relationship_manager' => 'bdm_id',

        'executive_techno_enterprise' => 'bdm_id',

        'super_techno_enterprise' => 'bm_id',

        'business_mentor' => 'bm_id',

        'master_franchisee' => 'bm_id',

        'sponsor_franchisee' => 'bm_id',

        'corporate_agency' => 'te_id',

        'sub_franchisee' => 'te_id',

        'institution' => 'te_id',

        'travel_consultant' => 'ta_id',

        'institution_branch_manager' => 'ta_id',

        'customer' => 'cu_id'
    ];


    if (!isset($packageColumns[$memberType])) {
        return 0;
    }


    $column = $packageColumns[$memberType];


    $sql = "
        SELECT COUNT(*)
        FROM product_payout
        WHERE `$column` = ?
    ";


    $stmt = $conn->prepare($sql);

    $stmt->execute(array($memberId));


    return (int)$stmt->fetchColumn();

}