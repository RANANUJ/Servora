
<?php

class LocationController extends Controller
{
    /**
     * Return all states.
     */
    public function states()
    {
        try {
            $locations = new Location();

            return $this->json([
                'success' => true,
                'data' => $locations->getStates()
            ]);

        } catch (Throwable $e) {

            error_log('Location states error: ' . $e->getMessage());

            return $this->json([
                'success' => false,
                'message' => 'Unable to load states.'
            ], 500);
        }
    }

    /**
     * Return districts for the selected state.
     */
    public function districts()
    {
        $stateId = filter_input(
            INPUT_GET,
            'state_id',
            FILTER_VALIDATE_INT
        );

        if (!$stateId || $stateId < 1) {
            return $this->json([
                'success' => false,
                'message' => 'A valid state is required.'
            ], 422);
        }

        try {
            $locations = new Location();

            return $this->json([
                'success' => true,
                'data' => $locations->getDistrictsByState($stateId)
            ]);

        } catch (Throwable $e) {

            error_log('Location districts error: ' . $e->getMessage());

            return $this->json([
                'success' => false,
                'message' => 'Unable to load districts.'
            ], 500);
        }
    }

    /**
     * Return post offices for the selected district.
     */
    public function postOffices()
    {
        $districtId = filter_input(
            INPUT_GET,
            'district_id',
            FILTER_VALIDATE_INT
        );

        if (!$districtId || $districtId < 1) {
            return $this->json([
                'success' => false,
                'message' => 'A valid district is required.'
            ], 422);
        }

        try {
            $locations = new Location();

            return $this->json([
                'success' => true,
                'data' => $locations->getPostOfficesByDistrict($districtId)
            ]);

        } catch (Throwable $e) {

            error_log('Location post offices error: ' . $e->getMessage());

            return $this->json([
                'success' => false,
                'message' => 'Unable to load areas and PIN codes.'
            ], 500);
        }
    }
}
