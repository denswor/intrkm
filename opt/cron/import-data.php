<?require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');
$GLOBALS['APPLICATION']->RestartBuffer();

$fileNameTimeinfo = "timeinfo.txt";
$fileNameImport = "data.php";

$arRes = array();
$log = array();

$log[] = "start";
if (file_exists($fileNameImport)) {
	$log[] = $fileNameImport." exists";
	$timeDataFile = filemtime($fileNameImport);
	$timeLastCheck = 0;
	if (file_exists($fileNameTimeinfo)) {
		$log[] = $fileNameTimeinfo." exists";
		$timeLastCheck = file_get_contents($fileNameTimeinfo);
	}
	if (($timeDataFile != $timeLastCheck))
	{
		$log[] = "new data detected";
		
		/* process data-file */
		$data = file_get_contents($fileNameImport);
		$arRes["DATA"] = $data;
		$data = json_decode($data, true);
		
		if ($data)
		{
			$objUser = new CUser;
			foreach($data as $arData)
			{
				$arFields = array();
				if ($userId = intval($arData["user_id"]))
				{
					if (isset($arData["balance"]))
					{
						$arFields["UF_BALANCE"] = floatval($arData["balance"]);
					}
					if (isset($arData["credit"]))
					{
						$arFields["UF_CREDIT"] = floatval($arData["credit"]);
					}
					if (count($arFields))
					{
						if ($objUser->Update($userId, $arFields))
						{
							$log[] = "[ok] user ".$userId." updated";
						}
						else
						{
							$log[] = "[error] user ".$userId." update";
						}
					}
				}
			}
			
			file_put_contents($fileNameTimeinfo, $timeDataFile);
			$log[] = "timeinfo updated";
		}
		else
		{
			$log[] = "[error] can't parse import data";
		}
	}
	else 
	{
		$log[] = "no new data";
	}
}

$log[] = "end";

foreach($log as $str)
{
	echo $str."<br/>";
}
$arRes["LOG"] = $log;
//exit(json_encode($arRes));