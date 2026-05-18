<?php

defined('HMP_MAIN') OR define('HMP_MAIN', 'HMP_MAIN_FLOW');
defined('HMP_STATUS') OR define('HMP_STATUS', 'HMP_MAIN_STATUS');

defined('REC_MAIN') OR define('REC_MAIN', 'REC_MAIN_FLOW');
defined('REC_STATUS') OR define('REC_STATUS', 'REC_MAIN_STATUS');
defined('REC_IMG') OR define('REC_IMG', 'REC_IMAGE_UPLOAD');

/////// Mac /////////

defined('MAC_TYPE') OR define('MAC_TYPE', 'MAC_TYPE');
defined('MAC_SUPP') OR define('MAC_SUPP', 'MAC_SUPPLIERS');
defined('MAC_SPARE') OR define('MAC_SPARE', 'MAC_SPARE_TYPE');

defined('MAC_IMAGE') OR define('MAC_IMAGE', 'MAC_IMAGE_UPLOAD');
defined('MAC_MAIN_FLOW') OR define('MAC_MAIN_FLOW', 'MAC_MAIN_FLOW');
defined('MAC_MAIN') OR define('MAC_MAIN', 'MAC_MAIN_MAIN_FLOW');

defined('MAC_MAIN_STS') OR define('MAC_MAIN_STS', 'MAC_MAIN_STATUS');

/////// end /////////



 $hmpPermission = [
    'add' => [6, 7]
];
$hmpAccessList = [
    'add' => [4, 5,6,7,8,9]
];
$recPermission = [
    'add' => [6, 7]
];
 global $alertTypInt;	
$alertTypInt = [
            '' => 'Select',
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
            '5' => '5',
            '6' => '6',
            '7' => '7',
            '8' => '8',
            '9' => '9',
            '10' => '10'
        ];
global $idTypeData;	

        $idTypeData = [
            '' => 'Select',
            '1' => 'Days',
            '2' => 'Week',
            '3' => 'Month',
            '4' => 'Year'
        ];

global $AlertFormt;	

        $AlertFormt = [
            '1' => 'E-mail',
            '2' => 'SMS',       

             ];

global $ListOfstatus;	

        $ListOfstatus = [
            '' => 'Select',
            '2' => 'In progress',
            '3' => 'Completed',
            '4' => 'Overdue'
        ];

global $ListOfFulstatus;   

        $ListOfFulstatus = [
            '' => 'Select Status',
            '1' => 'Scheduled',
            '2' => 'In progress',
            '3' => 'Completed',
            '4' => 'Overdue'
        ];



?>