<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>
<h5><?= GetMessage('LM_AUTO_FIELD_DIRECTOR_INFO') ?></h5>
<div>
    <table>
     <?php foreach ($arResult['director'] as $massage => $value) {
     	        if ($value === null) {
                    continue;
                }?>
    
           <tr>
              <td>
                 <?php echo $massage . ' <b>' . $value . '</b>'; ?>
              </td>
           </tr>
    
    <?php }?>
    
    </table>
    </div>