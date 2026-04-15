<?php 

require('config.php'); 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" id="www-roblox-com">
<title>
  <?=$sitename?>: <?=$plog?>
</title><link id="ctl00_Imports" rel="stylesheet" type="text/css" href="/CSS/AllCSS.css?v=<?php echo rand(1,9999); ?>"/><link rel="icon" type="image/vnd.microsoft.icon" href="/favicon.ico"/>
            </script>
<script src="/ScriptResource.axd" type="text/javascript"></script> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
    <link rel="stylesheet" type="text/css" href="/CSS/Tabs.css?v=<?php echo rand(1,9999); ?>" />
    <script src="/CSS/Tabs.js" type="text/javascript"></script>
        </head>
  <body>
      <div id="Container">
        
        <div id="AdvertisingLeaderboard">

</div>
          
    
<?php if($loggedin == 'no'){ ?>
        <div id="Header">
          <div id="Banner">
            
                    

<div id="Options">
  <div id="Authentication">
    <span><a id="ctl00_BannerOptionsLoginView_BannerOptions_Anonymous_LoginHyperLink" href="/Login/Default.aspx">Login</a></span>
  </div>
  <div id="Settings"></div>
</div>
                
            <div id="Logo">
                <a id="ctl00_rbxImage_Logo" title="<?=$sitename?>" href="/" style="display:inline-block;cursor:pointer;"><img src="<?php echo $logo; ?>" border="0" alt="<?=$sitename?>" blankurl="http://t6.roblox.com:80/blank-224x59.gif"/></a>
            </div>
            
                  
</td>
        </tr>
    </table>
</div>
                
          </div>
<?php }else { ?>
        <div id="Header">
          <div id="Banner">
            <div id="Options">
            </div>
            <div id="Logo">
                <a id="ctl00_rbxImage_Logo" title="<?=$sitename?>" href="/" style="display:inline-block;cursor:pointer;"><img src="<?php echo $logo; ?>" border="0" alt="<?=$sitename?>" blankurl="http://t6.roblox.com:80/blank-224x59.gif"/></a>
            </div>
            <div id="Alerts"><table style="width:100%;height:100%"><tr><td valign="middle">
      </div>

</div></td></tr></table></div>
          </div>
<?php } ?>
          
