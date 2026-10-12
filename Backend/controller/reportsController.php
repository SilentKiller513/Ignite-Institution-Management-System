<?php

class ReportsController
{
    private Reports $model;

    public function __construct(Reports $model)
    {
        $this->model = $model;
    }

    public function overview(): void
    {
        try {

            echo json_encode([
                "success" => true,
                "data" => $this->model->getOverview()
            ]);

        } catch (\Throwable $e) {

            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" => "Could not build the dashboard overview — " . $e->getMessage()
            ]);
        }
    }

    public function dashboard(): void
    {
        // Same hardening pattern used elsewhere in this codebase: wrap the
        // real work in try/catch so an unexpected error becomes a real
        // HTTP 500 with a message, instead of a PHP warning printing into
        // the response body ahead of the JSON while the status silently
        // stays 200.
        try {

            echo json_encode([
                "success" => true,
                "data" => $this->model->getDashboard()
            ]);

        } catch (\Throwable $e) {

            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" => "Could not build the dashboard report — " . $e->getMessage()
            ]);
        }
    }
}
