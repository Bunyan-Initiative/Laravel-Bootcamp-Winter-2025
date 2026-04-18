<?php

class SedraKattanController
{
    public function getInfo()
    {
        $data = [
            "name" => "Sedra Kattan",
            "track" => "Backend",
            "stage" => "Completed 50% of A1 + working on PHP project"
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
    }
}

$controller = new SedraKattanController();
$controller->getInfo();