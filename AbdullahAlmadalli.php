<?php

function myStatus()
{
    return
        [
            'Name' => 'Abdullah Almadalli',
            'Path' => 'Backend',
            'Stage' => 'Second Stage'
        ];
}

echo '<pre>';
echo json_encode(myStatus());
echo '</pre>';
