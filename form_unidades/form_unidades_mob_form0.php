<?php

if (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
{
    $sOBContents = ob_get_contents();
    ob_end_clean();
}

header("X-XSS-Protection: 1; mode=block");
header("X-Frame-Options: SAMEORIGIN");

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Informações Unidade Prisional"); } else { echo strip_tags("Informações Unidade Prisional"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT" />
 <META http-equiv="Last-Modified" content="<?php echo gmdate('D, d M Y H:i:s') ?> GMT" />
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0" />
 <META http-equiv="Pragma" content="no-cache" />
 <link rel="shortcut icon" href="../_lib/img/usr__NM__menu_img__NM__favico.ico">
<?php

if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
{
?>
 <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}

?>
            <meta name="viewport" content="minimal-ui, width=300, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no">
            <meta name="mobile-web-app-capable" content="yes">
            <meta name="apple-mobile-web-app-capable" content="yes">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <link rel="apple-touch-icon"   sizes="57x57" href="">
            <link rel="apple-touch-icon"   sizes="60x60" href="">
            <link rel="apple-touch-icon"   sizes="72x72" href="">
            <link rel="apple-touch-icon"   sizes="76x76" href="">
            <link rel="apple-touch-icon" sizes="114x114" href="">
            <link rel="apple-touch-icon" sizes="120x120" href="">
            <link rel="apple-touch-icon" sizes="144x144" href="">
            <link rel="apple-touch-icon" sizes="152x152" href="">
            <link rel="apple-touch-icon" sizes="180x180" href="">
            <link rel="icon" type="image/png" sizes="192x192" href="">
            <link rel="icon" type="image/png"   sizes="32x32" href="">
            <link rel="icon" type="image/png"   sizes="96x96" href="">
            <link rel="icon" type="image/png"   sizes="16x16" href="">
            <meta name="msapplication-TileColor" content="___">
            <meta name="msapplication-TileImage" content="">
            <meta name="theme-color" content="___">
            <meta name="apple-mobile-web-app-status-bar-style" content="___">
            <link rel="shortcut icon" href=""> <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript">
  var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
  var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_close"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
  var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_esc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
  var sc_userSweetAlertDisplayed = false;
 </SCRIPT>
 <SCRIPT type="text/javascript">
  var sc_blockCol = '<?php echo $this->Ini->Block_img_col; ?>';
  var sc_blockExp = '<?php echo $this->Ini->Block_img_exp; ?>';
  var sc_ajaxBg = '<?php echo $this->Ini->Color_bg_ajax; ?>';
  var sc_ajaxBordC = '<?php echo $this->Ini->Border_c_ajax; ?>';
  var sc_ajaxBordS = '<?php echo $this->Ini->Border_s_ajax; ?>';
  var sc_ajaxBordW = '<?php echo $this->Ini->Border_w_ajax; ?>';
  var sc_ajaxMsgTime = 2;
  var sc_img_status_ok = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_status_ok; ?>';
  var sc_img_status_err = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_status_err; ?>';
  var sc_css_status = '<?php echo $this->Ini->Css_status; ?>';
  var sc_css_status_pwd_box = '<?php echo $this->Ini->Css_status_pwd_box; ?>';
  var sc_css_status_pwd_text = '<?php echo $this->Ini->Css_status_pwd_text; ?>';
 </SCRIPT>
        <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
            <?php
               if ($_SESSION['scriptcase']['display_mobile'] && $_SESSION['scriptcase']['device_mobile']) {
                   $forced_mobile = (isset($_SESSION['scriptcase']['force_mobile']) && $_SESSION['scriptcase']['force_mobile']) ? 'true' : 'false';
                   $sc_app_data   = json_encode([
                       'forceMobile' => $forced_mobile,
                       'appType' => 'form',
                       'improvements' => true,
                       'displayOptionsButton' => false,
                       'displayScrollUp' => true,
                       'scrollUpPosition' => 'A',
                       'toolbarOrientation' => 'H',
                       'mobilePanes' => 'true',
                       'navigationBarButtons' => unserialize('a:3:{i:0;s:2:"NP";i:1;s:2:"FL";i:2;s:2:"RC";}'),
                       'mobileSimpleToolbar' => true,
                       'bottomToolbarFixed' => true
                   ]); ?>
            <input type="hidden" id="sc-mobile-app-data" value='<?php echo $sc_app_data; ?>' />
            <script type="text/javascript" src="../_lib/lib/js/nm_modal_panes.jquery.js"></script>
            <script type="text/javascript" src="../_lib/lib/js/nm_form_mobile.js"></script>
            <link rel='stylesheet' href='../_lib/lib/css/nm_form_mobile.css' type='text/css'/>
            <script>
                $(document).ready(function(){

                    bootstrapMobile();

                });
            </script>
            <?php } ?> <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>frameControl.js"></script>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/viewerjs/viewer.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/viewerjs/viewer.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.iframe-transport.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fileupload.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
<style type="text/css">
.sc-button-image.disabled {
	opacity: 0.25
}
.sc-button-image.disabled img {
	cursor: default !important
}
</style>
 <style type="text/css">
  .fileinput-button-padding {
   padding: 3px 10px !important;
  }
  .fileinput-button {
   position: relative;
   overflow: hidden;
   float: left;
   margin-right: 4px;
  }
  .fileinput-button input {
   position: absolute;
   top: 0;
   right: 0;
   margin: 0;
   border: solid transparent;
   border-width: 0 0 100px 200px;
   opacity: 0;
   filter: alpha(opacity=0);
   -moz-transform: translate(-300px, 0) scale(4);
   direction: ltr;
   cursor: pointer;
  }
 </style>
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2-4.0.6/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2-4.0.6/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
  <?php 
  if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
  { 
  ?> 
  <link href="<?php echo $this->Ini->str_google_fonts ?>" rel="stylesheet" /> 
  <?php 
  } 
  ?> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_appdiv.css" /> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_appdiv<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_prod; ?>/third/font-awesome/css/all.min.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_unidades/form_unidades_mob_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php if (isset($this->scFormFocusErrorName)) {echo $this->scFormFocusErrorName;} ?>";
</script>

<?php
include_once("form_unidades_mob_sajax_js.php");
?>
<script type="text/javascript">
if (document.getElementById("id_error_display_fixed"))
{
 scCenterFixedElement("id_error_display_fixed");
}
var posDispLeft = 0;
var posDispTop = 0;
var Nm_Proc_Atualiz = false;
function findPos(obj)
{
 var posCurLeft = posCurTop = 0;
 if (obj.offsetParent)
 {
  posCurLeft = obj.offsetLeft
  posCurTop = obj.offsetTop
  while (obj = obj.offsetParent)
  {
   posCurLeft += obj.offsetLeft
   posCurTop += obj.offsetTop
  }
 }
 posDispLeft = posCurLeft - 10;
 posDispTop = posCurTop + 30;
}
var Nav_permite_ret = "<?php if ($this->Nav_permite_ret) { echo 'S'; } else { echo 'N'; } ?>";
var Nav_permite_ava = "<?php if ($this->Nav_permite_ava) { echo 'S'; } else { echo 'N'; } ?>";
var Nav_binicio     = "<?php echo $this->arr_buttons['binicio']['type']; ?>";
var Nav_bavanca     = "<?php echo $this->arr_buttons['bavanca']['type']; ?>";
var Nav_bretorna    = "<?php echo $this->arr_buttons['bretorna']['type']; ?>";
var Nav_bfinal      = "<?php echo $this->arr_buttons['bfinal']['type']; ?>";
var Nav_binicio_macro_disabled  = "<?php echo (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['first']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['first'] : 'off'); ?>";
var Nav_bavanca_macro_disabled  = "<?php echo (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['forward']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['forward'] : 'off'); ?>";
var Nav_bretorna_macro_disabled = "<?php echo (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['back']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['back'] : 'off'); ?>";
var Nav_bfinal_macro_disabled   = "<?php echo (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['last']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['last'] : 'off'); ?>";
function nav_atualiza(str_ret, str_ava, str_pos)
{
<?php
 if (isset($this->NM_btn_navega) && 'N' == $this->NM_btn_navega)
 {
     echo " return;";
 }
 else
 {
?>
 if ('S' == str_ret)
 {
<?php
    if (isset($this->nmgp_botoes['first']) && $this->nmgp_botoes['first'] == "on")
    {
?>
       if ("off" == Nav_binicio_macro_disabled) { $("#sc_b_ini_" + str_pos).prop("disabled", false).removeClass("disabled"); }
<?php
    }
    if (isset($this->nmgp_botoes['back']) && $this->nmgp_botoes['back'] == "on")
    {
?>
       if ("off" == Nav_bretorna_macro_disabled) { $("#sc_b_ret_" + str_pos).prop("disabled", false).removeClass("disabled"); }
<?php
    }
?>
 }
 else
 {
<?php
    if (isset($this->nmgp_botoes['first']) && $this->nmgp_botoes['first'] == "on")
    {
?>
       $("#sc_b_ini_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
    if (isset($this->nmgp_botoes['back']) && $this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
?>
 }
 if ('S' == str_ava)
 {
<?php
    if (isset($this->nmgp_botoes['last']) && $this->nmgp_botoes['last'] == "on")
    {
?>
       if ("off" == Nav_bfinal_macro_disabled) { $("#sc_b_fim_" + str_pos).prop("disabled", false).removeClass("disabled"); }
<?php
    }
    if (isset($this->nmgp_botoes['forward']) && $this->nmgp_botoes['forward'] == "on")
    {
?>
       if ("off" == Nav_bavanca_macro_disabled) { $("#sc_b_avc_" + str_pos).prop("disabled", false).removeClass("disabled"); }
<?php
    }
?>
 }
 else
 {
<?php
    if (isset($this->nmgp_botoes['last']) && $this->nmgp_botoes['last'] == "on")
    {
?>
       $("#sc_b_fim_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
    if (isset($this->nmgp_botoes['forward']) && $this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
?>
 }
<?php
  }
?>
}
function nav_liga_img()
{
 sExt = sImg.substr(sImg.length - 4);
 sImg = sImg.substr(0, sImg.length - 4);
 if ('_off' == sImg.substr(sImg.length - 4))
 {
  sImg = sImg.substr(0, sImg.length - 4);
 }
 sImg += sExt;
}
function nav_desliga_img()
{
 sExt = sImg.substr(sImg.length - 4);
 sImg = sImg.substr(0, sImg.length - 4);
 if ('_off' != sImg.substr(sImg.length - 4))
 {
  sImg += '_off';
 }
 sImg += sExt;
}
function summary_atualiza(reg_ini, reg_qtd, reg_tot)
{
    nm_sumario = "[<?php echo substr($this->Ini->Nm_lang['lang_othr_smry_info'], strpos($this->Ini->Nm_lang['lang_othr_smry_info'], "?final?")) ?>]";
    nm_sumario = nm_sumario.replace("?final?", reg_qtd);
    nm_sumario = nm_sumario.replace("?total?", reg_tot);
    if (reg_qtd < 1) {
        nm_sumario = "";
    }
    if (document.getElementById("sc_b_summary_b")) document.getElementById("sc_b_summary_b").innerHTML = nm_sumario;
}
<?php

include_once('form_unidades_mob_jquery.php');

?>
var applicationKeys = "";
applicationKeys += "ctrl+shift+right";
applicationKeys += ",";
applicationKeys += "ctrl+shift+left";
applicationKeys += ",";
applicationKeys += "ctrl+right";
applicationKeys += ",";
applicationKeys += "ctrl+left";
applicationKeys += ",";
applicationKeys += "alt+q";
applicationKeys += ",";
applicationKeys += "escape";
applicationKeys += ",";
applicationKeys += "ctrl+enter";
applicationKeys += ",";
applicationKeys += "ctrl+s";
applicationKeys += ",";
applicationKeys += "ctrl+delete";
applicationKeys += ",";
applicationKeys += "f1";
applicationKeys += ",";
applicationKeys += "ctrl+shift+c";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
    case (["ctrl+shift+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_fim");
      break;
    case (["ctrl+shift+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ini");
      break;
    case (["ctrl+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ava");
      break;
    case (["ctrl+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ret");
      break;
    case (["alt+q"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_sai");
      break;
    case (["escape"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_cnl");
      break;
    case (["ctrl+enter"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_inc");
      break;
    case (["ctrl+s"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_alt");
      break;
    case (["ctrl+delete"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_exc");
      break;
    case (["f1"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_webh");
      break;
    case (["ctrl+shift+c"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_copy");
      break;
    default:
      return true;
  }
  if (hotkey_fired) {
        e.preventDefault();
        return false;
    } else {
        return true;
    }
}
</script>

<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>hotkeys.inc.js"></script>
<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>hotkeys_setup.js"></script>
<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>frameControl.js"></script>
<script type="text/javascript">

function process_hotkeys(hotkey)
{
  if (hotkey == "sys_format_fim") {
    if (typeof scBtnFn_sys_format_fim !== "undefined" && typeof scBtnFn_sys_format_fim === "function") {
      scBtnFn_sys_format_fim();
        return true;
    }
  }
  if (hotkey == "sys_format_ini") {
    if (typeof scBtnFn_sys_format_ini !== "undefined" && typeof scBtnFn_sys_format_ini === "function") {
      scBtnFn_sys_format_ini();
        return true;
    }
  }
  if (hotkey == "sys_format_ava") {
    if (typeof scBtnFn_sys_format_ava !== "undefined" && typeof scBtnFn_sys_format_ava === "function") {
      scBtnFn_sys_format_ava();
        return true;
    }
  }
  if (hotkey == "sys_format_ret") {
    if (typeof scBtnFn_sys_format_ret !== "undefined" && typeof scBtnFn_sys_format_ret === "function") {
      scBtnFn_sys_format_ret();
        return true;
    }
  }
  if (hotkey == "sys_format_sai") {
    if (typeof scBtnFn_sys_format_sai !== "undefined" && typeof scBtnFn_sys_format_sai === "function") {
      scBtnFn_sys_format_sai();
        return true;
    }
  }
  if (hotkey == "sys_format_cnl") {
    if (typeof scBtnFn_sys_format_cnl !== "undefined" && typeof scBtnFn_sys_format_cnl === "function") {
      scBtnFn_sys_format_cnl();
        return true;
    }
  }
  if (hotkey == "sys_format_inc") {
    if (typeof scBtnFn_sys_format_inc !== "undefined" && typeof scBtnFn_sys_format_inc === "function") {
      scBtnFn_sys_format_inc();
        return true;
    }
  }
  if (hotkey == "sys_format_alt") {
    if (typeof scBtnFn_sys_format_alt !== "undefined" && typeof scBtnFn_sys_format_alt === "function") {
      scBtnFn_sys_format_alt();
        return true;
    }
  }
  if (hotkey == "sys_format_exc") {
    if (typeof scBtnFn_sys_format_exc !== "undefined" && typeof scBtnFn_sys_format_exc === "function") {
      scBtnFn_sys_format_exc();
        return true;
    }
  }
  if (hotkey == "sys_format_webh") {
    if (typeof scBtnFn_sys_format_webh !== "undefined" && typeof scBtnFn_sys_format_webh === "function") {
      scBtnFn_sys_format_webh();
        return true;
    }
  }
  if (hotkey == "sys_format_copy") {
    if (typeof scBtnFn_sys_format_copy !== "undefined" && typeof scBtnFn_sys_format_copy === "function") {
      scBtnFn_sys_format_copy();
        return true;
    }
  }
    return false;
}

 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

  $(document).bind('drop dragover', function (e) {
      e.preventDefault();
  });

  var i, iTestWidth, iMaxLabelWidth = 0, $labelList = $(".scUiLabelWidthFix");
  for (i = 0; i < $labelList.length; i++) {
    iTestWidth = $($labelList[i]).width();
    sTestWidth = iTestWidth + "";
    if ("" == iTestWidth) {
      iTestWidth = 0;
    }
    else if ("px" == sTestWidth.substr(sTestWidth.length - 2)) {
      iTestWidth = parseInt(sTestWidth.substr(0, sTestWidth.length - 2));
    }
    iMaxLabelWidth = Math.max(iMaxLabelWidth, iTestWidth);
  }
  if (0 < iMaxLabelWidth) {
    $(".scUiLabelWidthFix").css("width", iMaxLabelWidth + "px");
  }
<?php
if (!$this->NM_ajax_flag && isset($this->NM_non_ajax_info['ajaxJavascript']) && !empty($this->NM_non_ajax_info['ajaxJavascript']))
{
    foreach ($this->NM_non_ajax_info['ajaxJavascript'] as $aFnData)
    {
?>
  <?php echo $aFnData[0]; ?>(<?php echo implode(', ', $aFnData[1]); ?>);

<?php
    }
}
?>
 });

   $(window).on('load', function() {
   });
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
  
 };

 function toggleBlock(e) {
  var block = e.data.block,
      block_id = $(block).attr("id");
      block_img = $("#" + block_id + " .sc-ui-block-control");

  if (1 >= block.rows.length) {
   return;
  }

  show_block[block_id] = !show_block[block_id];

  if (show_block[block_id]) {
    $(block).css("height", "100%");
    if (block_img.length) block_img.attr("src", changeImgName(block_img.attr("src"), sc_blockCol));
  }
  else {
    $(block).css("height", "");
    if (block_img.length) block_img.attr("src", changeImgName(block_img.attr("src"), sc_blockExp));
  }

  for (var i = 1; i < block.rows.length; i++) {
   if (show_block[block_id])
    $(block.rows[i]).show();
   else
    $(block.rows[i]).hide();
  }

  if (show_block[block_id]) {
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['remove_border']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['remove_border'] ? 'border-width: 0; ' : '';
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['link_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['link_info']['remove_margin']) {
        $remove_margin = 'margin: 0; ';
    }
    if ('' != $remove_margin && isset($str_iframe_body) && '' != $str_iframe_body) {
        $str_iframe_body = '';
    }
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['link_info']['remove_border']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['link_info']['remove_border']) {
        $remove_border = 'border-width: 0; ';
    }
    $vertical_center = '';
?>
<body class="scFormPage sc-app-form" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_unidades']['error_buffer']) && '' != $_SESSION['scriptcase']['form_unidades']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_unidades']['error_buffer'];
}
elseif (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
{
    echo $sOBContents;
}

?>
<div id="idJSSpecChar" style="display: none;"></div>
<script type="text/javascript">
function NM_tp_critica(TP)
{
    if (TP == 0 || TP == 1 || TP == 2)
    {
        nmdg_tipo_crit = TP;
    }
}
</script> 
<?php
 include_once("form_unidades_mob_js0.php");
?>
<script type="text/javascript"> 
 function setLocale(oSel)
 {
  var sLocale = "";
  if (-1 < oSel.selectedIndex)
  {
   sLocale = oSel.options[oSel.selectedIndex].value;
  }
  document.F1.nmgp_idioma_novo.value = sLocale;
 }
 function setSchema(oSel)
 {
  var sLocale = "";
  if (-1 < oSel.selectedIndex)
  {
   sLocale = oSel.options[oSel.selectedIndex].value;
  }
  document.F1.nmgp_schema_f.value = sLocale;
 }
var scInsertFieldWithErrors = new Array();
<?php
foreach ($this->NM_ajax_info['fieldsWithErrors'] as $insertFieldName) {
?>
scInsertFieldWithErrors.push("<?php echo $insertFieldName; ?>");
<?php
}
?>
$(function() {
	scAjaxError_markFieldList(scInsertFieldWithErrors);
});
 </script>
<form  name="F1" method="post" enctype="multipart/form-data" 
               action="form_unidades_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['insert_validation']; ?>">
<?php
}
?>
<input type="hidden" name="nm_form_submit" value="1">
<input type="hidden" name="nmgp_idioma_novo" value="">
<input type="hidden" name="nmgp_schema_f" value="">
<input type="hidden" name="nmgp_opcao" value="">
<input type="hidden" name="nmgp_ancora" value="">
<input type="hidden" name="nmgp_num_form" value="<?php  echo $this->form_encode_input($nmgp_num_form); ?>">
<input type="hidden" name="nmgp_parms" value="">
<input type="hidden" name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="upload_file_flag" value="">
<input type="hidden" name="upload_file_check" value="">
<input type="hidden" name="upload_file_name" value="">
<input type="hidden" name="upload_file_temp" value="">
<input type="hidden" name="upload_file_libs" value="">
<input type="hidden" name="upload_file_height" value="">
<input type="hidden" name="upload_file_width" value="">
<input type="hidden" name="upload_file_aspect" value="">
<input type="hidden" name="upload_file_type" value="">
<input type="hidden" name="uni_id" value="<?php  echo $this->form_encode_input($this->uni_id) ?>">
<input type="hidden" name="uni_dire_geral_rg_doc_salva" value="<?php  echo $this->form_encode_input($this->uni_dire_geral_rg_doc) ?>">
<input type="hidden" name="uni_dire_geral_publi_doc_salva" value="<?php  echo $this->form_encode_input($this->uni_dire_geral_publi_doc) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_unidades_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_unidades_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
?>
<div style="display: none; position: absolute; z-index: 1000" id="id_error_display_table_frame">
<table class="scFormErrorTable scFormToastTable">
<tr><?php if ($this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><td style="padding: 0px" rowspan="2"><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top"></td><?php } ?><td class="scFormErrorTitle scFormToastTitle"><table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormErrorTitleFont" style="padding: 0px; vertical-align: top; width: 100%"><?php if (!$this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top">&nbsp;<?php } ?><?php echo $this->Ini->Nm_lang['lang_errm_errt'] ?></td><td style="padding: 0px; vertical-align: top"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideErrorDisplay('table')", "scAjaxHideErrorDisplay('table')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</td></tr></table></td></tr>
<tr><td class="scFormErrorMessage scFormToastMessage"><span id="id_error_display_table_text"></span></td></tr>
</table>
</div>
<div style="display: none; position: absolute; z-index: 1000" id="id_message_display_frame">
 <table class="scFormMessageTable" id="id_message_display_content" style="width: 100%">
  <tr id="id_message_display_title_line">
   <td class="scFormMessageTitle" style="height: 20px"><?php
if ('' != $this->Ini->Msg_ico_title) {
?>
<img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Msg_ico_title; ?>" style="border-width: 0px; vertical-align: middle">&nbsp;<?php
}
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmessageclose", "_scAjaxMessageBtnClose()", "_scAjaxMessageBtnClose()", "id_message_display_close_icon", "", "", "float: right", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<span id="id_message_display_title" style="vertical-align: middle"></span></td>
  </tr>
  <tr>
   <td class="scFormMessageMessage"><?php
if ('' != $this->Ini->Msg_ico_body) {
?>
<img id="id_message_display_body_icon" src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Msg_ico_body; ?>" style="border-width: 0px; vertical-align: middle">&nbsp;<?php
}
?>
<span id="id_message_display_text"></span><div id="id_message_display_buttond" style="display: none; text-align: center"><br /><input id="id_message_display_buttone" type="button" class="scButton_default" value="Ok" onClick="_scAjaxMessageBtnClick()" ></div></td>
  </tr>
 </table>
</div>
<?php
$msgDefClose = isset($this->arr_buttons['bmessageclose']) ? $this->arr_buttons['bmessageclose']['value'] : 'Ok';
?>
<script type="text/javascript">
var scMsgDefTitle = "<?php if (isset($this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl'])) {echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl'];} ?>";
var scMsgDefButton = "Ok";
var scMsgDefClose = "<?php echo $msgDefClose; ?>";
var scMsgDefClick = "close";
var scMsgDefScInit = "<?php echo $this->Ini->sc_page; ?>";
</script>
<?php
if ($this->record_insert_ok)
{
?>
<script type="text/javascript">
if (typeof sc_userSweetAlertDisplayed === "undefined" || !sc_userSweetAlertDisplayed) {
    _scAjaxShowMessage({message: "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_othr_ajax_frmi']) ?>", title: "", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, type: "success"});
}
sc_userSweetAlertDisplayed = false;
</script>
<?php
}
if ($this->record_delete_ok)
{
?>
<script type="text/javascript">
if (typeof sc_userSweetAlertDisplayed === "undefined" || !sc_userSweetAlertDisplayed) {
    _scAjaxShowMessage({message: "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_othr_ajax_frmd']) ?>", title: "", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, type: "success"});
}
sc_userSweetAlertDisplayed = false;
</script>
<?php
}
?>
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="60%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
$this->displayAppHeader();
?>
<tr><td>
<?php
$this->displayTopToolbar();
?>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar sc-toolbar-top" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
    $NM_btn = false;
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R")
{
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-5';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['new']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['new']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['new']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['new']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['new'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-6';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['insert']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['insert']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['insert']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['insert']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['insert'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-7';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['update']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['update']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['update']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['update']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['update'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-8';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['delete']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['delete']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['delete']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['delete']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['delete'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
        $sCondStyle = ($this->nmgp_botoes['reload'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-9';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['breload']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['breload']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['breload']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['breload']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['breload'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "breload", "scBtnFn_sys_format_reload()", "scBtnFn_sys_format_reload()", "sc_b_reload_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
<?php
        $buttonMacroDisabled = '';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['help']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['help']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['help']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['help']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['help'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call || $this->form_3versions_single) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-10';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['exit']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['exit']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-11';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['exit']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['exit']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-12';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['exit']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['exit']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['exit'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R")
{
?>
   </td></tr> 
   </table> 
   </td></tr></table> 
<?php
}
?>
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
<?php if ('novo' != $this->nmgp_opcao || $this->Embutida_form) { ?><script>nav_atualiza(Nav_permite_ret, Nav_permite_ava, 't');</script><?php } ?>
</td></tr> 
<tr><td>
<?php
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['aviso']))
   {
       $this->nmgp_cmp_hidden['aviso'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><input type="hidden" name="uni_dire_geral_rg_doc_ul_name" id="id_sc_field_uni_dire_geral_rg_doc_ul_name" value="<?php echo $this->form_encode_input($this->uni_dire_geral_rg_doc_ul_name);?>">
<input type="hidden" name="uni_dire_geral_rg_doc_ul_type" id="id_sc_field_uni_dire_geral_rg_doc_ul_type" value="<?php echo $this->form_encode_input($this->uni_dire_geral_rg_doc_ul_type);?>">
<input type="hidden" name="uni_dire_geral_publi_doc_ul_name" id="id_sc_field_uni_dire_geral_publi_doc_ul_name" value="<?php echo $this->form_encode_input($this->uni_dire_geral_publi_doc_ul_name);?>">
<input type="hidden" name="uni_dire_geral_publi_doc_ul_type" id="id_sc_field_uni_dire_geral_publi_doc_ul_type" value="<?php echo $this->form_encode_input($this->uni_dire_geral_publi_doc_ul_type);?>">
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['aviso']))
           {
               $this->nmgp_cmp_readonly['aviso'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['aviso']))
    {
        $this->nm_new_label['aviso'] = " ";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aviso = $this->aviso;
   if (!isset($this->nmgp_cmp_hidden['aviso']))
   {
       $this->nmgp_cmp_hidden['aviso'] = 'off';
   }
   $sStyleHidden_aviso = '';
   if (isset($this->nmgp_cmp_hidden['aviso']) && $this->nmgp_cmp_hidden['aviso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aviso']);
       $sStyleHidden_aviso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aviso = 'display: none;';
   $sStyleReadInp_aviso = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["aviso"]) &&  $this->nmgp_cmp_readonly["aviso"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aviso']);
       $sStyleReadLab_aviso = '';
       $sStyleReadInp_aviso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aviso']) && $this->nmgp_cmp_hidden['aviso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="aviso" value="<?php echo $this->form_encode_input($aviso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_aviso_line" id="hidden_field_data_aviso" style="<?php echo $sStyleHidden_aviso; ?>"> <span class="scFormLabelOddFormat css_aviso_label" style=""><span id="id_label_aviso"><?php echo $this->nm_new_label['aviso']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["aviso"]) &&  $this->nmgp_cmp_readonly["aviso"] == "on")) { 

 ?>
<input type="hidden" name="aviso" value="<?php echo $this->form_encode_input($aviso) . "\"><span id=\"id_ajax_label_aviso\">" . $aviso . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_aviso" class="sc-ui-readonly-aviso css_aviso_line" style="<?php echo $sStyleReadLab_aviso; ?>"><?php echo $this->form_format_readonly("aviso", $this->form_encode_input($this->aviso)); ?></span><span id="id_read_off_aviso" class="css_read_off_aviso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_aviso; ?>">
 <input class="sc-js-input scFormObjectOdd css_aviso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_aviso" type=text name="aviso" value="<?php echo $this->form_encode_input($aviso) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_aviso_dumb = ('' == $sStyleHidden_aviso) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_aviso_dumb" style="<?php echo $sStyleHidden_aviso_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_nome']))
    {
        $this->nm_new_label['uni_nome'] = "Unidade Prisional";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_nome = $this->uni_nome;
   $sStyleHidden_uni_nome = '';
   if (isset($this->nmgp_cmp_hidden['uni_nome']) && $this->nmgp_cmp_hidden['uni_nome'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_nome']);
       $sStyleHidden_uni_nome = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_nome = 'display: none;';
   $sStyleReadInp_uni_nome = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_nome']) && $this->nmgp_cmp_readonly['uni_nome'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_nome']);
       $sStyleReadLab_uni_nome = '';
       $sStyleReadInp_uni_nome = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_nome']) && $this->nmgp_cmp_hidden['uni_nome'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_nome" value="<?php echo $this->form_encode_input($uni_nome) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_nome_line" id="hidden_field_data_uni_nome" style="<?php echo $sStyleHidden_uni_nome; ?>"> <span class="scFormLabelOddFormat css_uni_nome_label" style=""><span id="id_label_uni_nome"><?php echo $this->nm_new_label['uni_nome']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_nome']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_nome'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_nome"]) &&  $this->nmgp_cmp_readonly["uni_nome"] == "on") { 

 ?>
<input type="hidden" name="uni_nome" value="<?php echo $this->form_encode_input($uni_nome) . "\">" . $uni_nome . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_nome" class="sc-ui-readonly-uni_nome css_uni_nome_line" style="<?php echo $sStyleReadLab_uni_nome; ?>"><?php echo $this->form_format_readonly("uni_nome", $this->form_encode_input($this->uni_nome)); ?></span><span id="id_read_off_uni_nome" class="css_read_off_uni_nome<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_nome; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_nome_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_nome" type=text name="uni_nome" value="<?php echo $this->form_encode_input($uni_nome) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=100"; } ?> maxlength=500 alt="{datatype: 'text', maxLength: 500, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_cnpj']))
    {
        $this->nm_new_label['uni_cnpj'] = "CNPJ";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_cnpj = $this->uni_cnpj;
   $sStyleHidden_uni_cnpj = '';
   if (isset($this->nmgp_cmp_hidden['uni_cnpj']) && $this->nmgp_cmp_hidden['uni_cnpj'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_cnpj']);
       $sStyleHidden_uni_cnpj = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_cnpj = 'display: none;';
   $sStyleReadInp_uni_cnpj = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_cnpj']) && $this->nmgp_cmp_readonly['uni_cnpj'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_cnpj']);
       $sStyleReadLab_uni_cnpj = '';
       $sStyleReadInp_uni_cnpj = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_cnpj']) && $this->nmgp_cmp_hidden['uni_cnpj'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_cnpj" value="<?php echo $this->form_encode_input($uni_cnpj) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_cnpj_line" id="hidden_field_data_uni_cnpj" style="<?php echo $sStyleHidden_uni_cnpj; ?>"> <span class="scFormLabelOddFormat css_uni_cnpj_label" style=""><span id="id_label_uni_cnpj"><?php echo $this->nm_new_label['uni_cnpj']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_cnpj']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_cnpj'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_cnpj"]) &&  $this->nmgp_cmp_readonly["uni_cnpj"] == "on") { 

 ?>
<input type="hidden" name="uni_cnpj" value="<?php echo $this->form_encode_input($uni_cnpj) . "\">" . $uni_cnpj . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_cnpj" class="sc-ui-readonly-uni_cnpj css_uni_cnpj_line" style="<?php echo $sStyleReadLab_uni_cnpj; ?>"><?php echo $this->form_format_readonly("uni_cnpj", $this->form_encode_input($this->uni_cnpj)); ?></span><span id="id_read_off_uni_cnpj" class="css_read_off_uni_cnpj<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_cnpj; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_cnpj_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_cnpj" type=text name="uni_cnpj" value="<?php echo $this->form_encode_input($uni_cnpj) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=25"; } ?> alt="{datatype: 'cnpj', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_endereco']))
    {
        $this->nm_new_label['uni_endereco'] = "Endereço";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_endereco = $this->uni_endereco;
   $sStyleHidden_uni_endereco = '';
   if (isset($this->nmgp_cmp_hidden['uni_endereco']) && $this->nmgp_cmp_hidden['uni_endereco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_endereco']);
       $sStyleHidden_uni_endereco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_endereco = 'display: none;';
   $sStyleReadInp_uni_endereco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_endereco']) && $this->nmgp_cmp_readonly['uni_endereco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_endereco']);
       $sStyleReadLab_uni_endereco = '';
       $sStyleReadInp_uni_endereco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_endereco']) && $this->nmgp_cmp_hidden['uni_endereco'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_endereco" value="<?php echo $this->form_encode_input($uni_endereco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_endereco_line" id="hidden_field_data_uni_endereco" style="<?php echo $sStyleHidden_uni_endereco; ?>"> <span class="scFormLabelOddFormat css_uni_endereco_label" style=""><span id="id_label_uni_endereco"><?php echo $this->nm_new_label['uni_endereco']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_endereco']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_endereco'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_endereco"]) &&  $this->nmgp_cmp_readonly["uni_endereco"] == "on") { 

 ?>
<input type="hidden" name="uni_endereco" value="<?php echo $this->form_encode_input($uni_endereco) . "\">" . $uni_endereco . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_endereco" class="sc-ui-readonly-uni_endereco css_uni_endereco_line" style="<?php echo $sStyleReadLab_uni_endereco; ?>"><?php echo $this->form_format_readonly("uni_endereco", $this->form_encode_input($this->uni_endereco)); ?></span><span id="id_read_off_uni_endereco" class="css_read_off_uni_endereco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_endereco; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_endereco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_endereco" type=text name="uni_endereco" value="<?php echo $this->form_encode_input($uni_endereco) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=500 alt="{datatype: 'text', maxLength: 500, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_municipio']))
    {
        $this->nm_new_label['uni_municipio'] = "Município ";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_municipio = $this->uni_municipio;
   $sStyleHidden_uni_municipio = '';
   if (isset($this->nmgp_cmp_hidden['uni_municipio']) && $this->nmgp_cmp_hidden['uni_municipio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_municipio']);
       $sStyleHidden_uni_municipio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_municipio = 'display: none;';
   $sStyleReadInp_uni_municipio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_municipio']) && $this->nmgp_cmp_readonly['uni_municipio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_municipio']);
       $sStyleReadLab_uni_municipio = '';
       $sStyleReadInp_uni_municipio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_municipio']) && $this->nmgp_cmp_hidden['uni_municipio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_municipio" value="<?php echo $this->form_encode_input($uni_municipio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_municipio_line" id="hidden_field_data_uni_municipio" style="<?php echo $sStyleHidden_uni_municipio; ?>"> <span class="scFormLabelOddFormat css_uni_municipio_label" style=""><span id="id_label_uni_municipio"><?php echo $this->nm_new_label['uni_municipio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_municipio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_municipio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_municipio"]) &&  $this->nmgp_cmp_readonly["uni_municipio"] == "on") { 

 ?>
<input type="hidden" name="uni_municipio" value="<?php echo $this->form_encode_input($uni_municipio) . "\">" . $uni_municipio . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_municipio" class="sc-ui-readonly-uni_municipio css_uni_municipio_line" style="<?php echo $sStyleReadLab_uni_municipio; ?>"><?php echo $this->form_format_readonly("uni_municipio", $this->form_encode_input($this->uni_municipio)); ?></span><span id="id_read_off_uni_municipio" class="css_read_off_uni_municipio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_municipio; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_municipio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_municipio" type=text name="uni_municipio" value="<?php echo $this->form_encode_input($uni_municipio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=500 alt="{datatype: 'text', maxLength: 500, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_cep']))
    {
        $this->nm_new_label['uni_cep'] = "CEP";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_cep = $this->uni_cep;
   $sStyleHidden_uni_cep = '';
   if (isset($this->nmgp_cmp_hidden['uni_cep']) && $this->nmgp_cmp_hidden['uni_cep'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_cep']);
       $sStyleHidden_uni_cep = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_cep = 'display: none;';
   $sStyleReadInp_uni_cep = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_cep']) && $this->nmgp_cmp_readonly['uni_cep'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_cep']);
       $sStyleReadLab_uni_cep = '';
       $sStyleReadInp_uni_cep = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_cep']) && $this->nmgp_cmp_hidden['uni_cep'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_cep" value="<?php echo $this->form_encode_input($uni_cep) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_cep_line" id="hidden_field_data_uni_cep" style="<?php echo $sStyleHidden_uni_cep; ?>"> <span class="scFormLabelOddFormat css_uni_cep_label" style=""><span id="id_label_uni_cep"><?php echo $this->nm_new_label['uni_cep']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_cep']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_cep'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_cep"]) &&  $this->nmgp_cmp_readonly["uni_cep"] == "on") { 

 ?>
<input type="hidden" name="uni_cep" value="<?php echo $this->form_encode_input($uni_cep) . "\">" . $uni_cep . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_cep" class="sc-ui-readonly-uni_cep css_uni_cep_line" style="<?php echo $sStyleReadLab_uni_cep; ?>"><?php echo $this->form_format_readonly("uni_cep", $this->form_encode_input($this->uni_cep)); ?></span><span id="id_read_off_uni_cep" class="css_read_off_uni_cep<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_cep; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_cep_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_cep" type=text name="uni_cep" value="<?php echo $this->form_encode_input($uni_cep) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=509 alt="{datatype: 'mask', maxLength: 500, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', maskList: '99999-999', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['unid_telefone']))
    {
        $this->nm_new_label['unid_telefone'] = "Telefone";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $unid_telefone = $this->unid_telefone;
   $sStyleHidden_unid_telefone = '';
   if (isset($this->nmgp_cmp_hidden['unid_telefone']) && $this->nmgp_cmp_hidden['unid_telefone'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['unid_telefone']);
       $sStyleHidden_unid_telefone = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_unid_telefone = 'display: none;';
   $sStyleReadInp_unid_telefone = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['unid_telefone']) && $this->nmgp_cmp_readonly['unid_telefone'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['unid_telefone']);
       $sStyleReadLab_unid_telefone = '';
       $sStyleReadInp_unid_telefone = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['unid_telefone']) && $this->nmgp_cmp_hidden['unid_telefone'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="unid_telefone" value="<?php echo $this->form_encode_input($unid_telefone) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_unid_telefone_line" id="hidden_field_data_unid_telefone" style="<?php echo $sStyleHidden_unid_telefone; ?>"> <span class="scFormLabelOddFormat css_unid_telefone_label" style=""><span id="id_label_unid_telefone"><?php echo $this->nm_new_label['unid_telefone']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['unid_telefone']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['unid_telefone'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["unid_telefone"]) &&  $this->nmgp_cmp_readonly["unid_telefone"] == "on") { 

 ?>
<input type="hidden" name="unid_telefone" value="<?php echo $this->form_encode_input($unid_telefone) . "\">" . $unid_telefone . ""; ?>
<?php } else { ?>
<span id="id_read_on_unid_telefone" class="sc-ui-readonly-unid_telefone css_unid_telefone_line" style="<?php echo $sStyleReadLab_unid_telefone; ?>"><?php echo $this->form_format_readonly("unid_telefone", $this->form_encode_input($this->unid_telefone)); ?></span><span id="id_read_off_unid_telefone" class="css_read_off_unid_telefone<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_unid_telefone; ?>">
 <input class="sc-js-input scFormObjectOdd css_unid_telefone_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_unid_telefone" type=text name="unid_telefone" value="<?php echo $this->form_encode_input($unid_telefone) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=35 alt="{datatype: 'mask', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', maskList: '(99) 9999-99999', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_unid_telefone_dumb = ('' == $sStyleHidden_unid_telefone) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_unid_telefone_dumb" style="<?php echo $sStyleHidden_unid_telefone_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Dados Bancários </TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_agencia']))
    {
        $this->nm_new_label['uni_agencia'] = "Agência ";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_agencia = $this->uni_agencia;
   $sStyleHidden_uni_agencia = '';
   if (isset($this->nmgp_cmp_hidden['uni_agencia']) && $this->nmgp_cmp_hidden['uni_agencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_agencia']);
       $sStyleHidden_uni_agencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_agencia = 'display: none;';
   $sStyleReadInp_uni_agencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_agencia']) && $this->nmgp_cmp_readonly['uni_agencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_agencia']);
       $sStyleReadLab_uni_agencia = '';
       $sStyleReadInp_uni_agencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_agencia']) && $this->nmgp_cmp_hidden['uni_agencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_agencia" value="<?php echo $this->form_encode_input($uni_agencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_agencia_line" id="hidden_field_data_uni_agencia" style="<?php echo $sStyleHidden_uni_agencia; ?>"> <span class="scFormLabelOddFormat css_uni_agencia_label" style=""><span id="id_label_uni_agencia"><?php echo $this->nm_new_label['uni_agencia']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_agencia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_agencia'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_agencia"]) &&  $this->nmgp_cmp_readonly["uni_agencia"] == "on") { 

 ?>
<input type="hidden" name="uni_agencia" value="<?php echo $this->form_encode_input($uni_agencia) . "\">" . $uni_agencia . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_agencia" class="sc-ui-readonly-uni_agencia css_uni_agencia_line" style="<?php echo $sStyleReadLab_uni_agencia; ?>"><?php echo $this->form_format_readonly("uni_agencia", $this->form_encode_input($this->uni_agencia)); ?></span><span id="id_read_off_uni_agencia" class="css_read_off_uni_agencia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_agencia; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_agencia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_agencia" type=text name="uni_agencia" value="<?php echo $this->form_encode_input($uni_agencia) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_conta']))
    {
        $this->nm_new_label['uni_conta'] = "Conta";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_conta = $this->uni_conta;
   $sStyleHidden_uni_conta = '';
   if (isset($this->nmgp_cmp_hidden['uni_conta']) && $this->nmgp_cmp_hidden['uni_conta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_conta']);
       $sStyleHidden_uni_conta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_conta = 'display: none;';
   $sStyleReadInp_uni_conta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_conta']) && $this->nmgp_cmp_readonly['uni_conta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_conta']);
       $sStyleReadLab_uni_conta = '';
       $sStyleReadInp_uni_conta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_conta']) && $this->nmgp_cmp_hidden['uni_conta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_conta" value="<?php echo $this->form_encode_input($uni_conta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_conta_line" id="hidden_field_data_uni_conta" style="<?php echo $sStyleHidden_uni_conta; ?>"> <span class="scFormLabelOddFormat css_uni_conta_label" style=""><span id="id_label_uni_conta"><?php echo $this->nm_new_label['uni_conta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_conta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_conta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_conta"]) &&  $this->nmgp_cmp_readonly["uni_conta"] == "on") { 

 ?>
<input type="hidden" name="uni_conta" value="<?php echo $this->form_encode_input($uni_conta) . "\">" . $uni_conta . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_conta" class="sc-ui-readonly-uni_conta css_uni_conta_line" style="<?php echo $sStyleReadLab_uni_conta; ?>"><?php echo $this->form_format_readonly("uni_conta", $this->form_encode_input($this->uni_conta)); ?></span><span id="id_read_off_uni_conta" class="css_read_off_uni_conta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_conta; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_conta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_conta" type=text name="uni_conta" value="<?php echo $this->form_encode_input($uni_conta) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_uni_conta_dumb = ('' == $sStyleHidden_uni_conta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_uni_conta_dumb" style="<?php echo $sStyleHidden_uni_conta_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Chefe de Depto/ Chefe Serviço/ Diretor</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_geral']))
    {
        $this->nm_new_label['uni_dire_geral'] = "Nome Completo";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_geral = $this->uni_dire_geral;
   $sStyleHidden_uni_dire_geral = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_geral']) && $this->nmgp_cmp_hidden['uni_dire_geral'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_geral']);
       $sStyleHidden_uni_dire_geral = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_geral = 'display: none;';
   $sStyleReadInp_uni_dire_geral = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_geral']) && $this->nmgp_cmp_readonly['uni_dire_geral'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_geral']);
       $sStyleReadLab_uni_dire_geral = '';
       $sStyleReadInp_uni_dire_geral = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_geral']) && $this->nmgp_cmp_hidden['uni_dire_geral'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_geral" value="<?php echo $this->form_encode_input($uni_dire_geral) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_geral_line" id="hidden_field_data_uni_dire_geral" style="<?php echo $sStyleHidden_uni_dire_geral; ?>"> <span class="scFormLabelOddFormat css_uni_dire_geral_label" style=""><span id="id_label_uni_dire_geral"><?php echo $this->nm_new_label['uni_dire_geral']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_geral"]) &&  $this->nmgp_cmp_readonly["uni_dire_geral"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_geral" value="<?php echo $this->form_encode_input($uni_dire_geral) . "\">" . $uni_dire_geral . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_geral" class="sc-ui-readonly-uni_dire_geral css_uni_dire_geral_line" style="<?php echo $sStyleReadLab_uni_dire_geral; ?>"><?php echo $this->form_format_readonly("uni_dire_geral", $this->form_encode_input($this->uni_dire_geral)); ?></span><span id="id_read_off_uni_dire_geral" class="css_read_off_uni_dire_geral<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_geral; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_geral_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_geral" type=text name="uni_dire_geral" value="<?php echo $this->form_encode_input($uni_dire_geral) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_geral_email']))
    {
        $this->nm_new_label['uni_dire_geral_email'] = "E-mail";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_geral_email = $this->uni_dire_geral_email;
   $sStyleHidden_uni_dire_geral_email = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_geral_email']) && $this->nmgp_cmp_hidden['uni_dire_geral_email'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_geral_email']);
       $sStyleHidden_uni_dire_geral_email = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_geral_email = 'display: none;';
   $sStyleReadInp_uni_dire_geral_email = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_geral_email']) && $this->nmgp_cmp_readonly['uni_dire_geral_email'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_geral_email']);
       $sStyleReadLab_uni_dire_geral_email = '';
       $sStyleReadInp_uni_dire_geral_email = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_geral_email']) && $this->nmgp_cmp_hidden['uni_dire_geral_email'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_geral_email" value="<?php echo $this->form_encode_input($uni_dire_geral_email) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_geral_email_line" id="hidden_field_data_uni_dire_geral_email" style="<?php echo $sStyleHidden_uni_dire_geral_email; ?>"> <span class="scFormLabelOddFormat css_uni_dire_geral_email_label" style=""><span id="id_label_uni_dire_geral_email"><?php echo $this->nm_new_label['uni_dire_geral_email']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_email']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_email'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_geral_email"]) &&  $this->nmgp_cmp_readonly["uni_dire_geral_email"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_geral_email" value="<?php echo $this->form_encode_input($uni_dire_geral_email) . "\">" . $uni_dire_geral_email . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_geral_email" class="sc-ui-readonly-uni_dire_geral_email css_uni_dire_geral_email_line" style="<?php echo $sStyleReadLab_uni_dire_geral_email; ?>"><?php echo $this->form_format_readonly("uni_dire_geral_email", $this->form_encode_input($this->uni_dire_geral_email)); ?></span><span id="id_read_off_uni_dire_geral_email" class="css_read_off_uni_dire_geral_email<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_geral_email; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_geral_email_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_geral_email" type=text name="uni_dire_geral_email" value="<?php echo $this->form_encode_input($uni_dire_geral_email) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_geral_rg']))
    {
        $this->nm_new_label['uni_dire_geral_rg'] = "RG";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_geral_rg = $this->uni_dire_geral_rg;
   $sStyleHidden_uni_dire_geral_rg = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_geral_rg']) && $this->nmgp_cmp_hidden['uni_dire_geral_rg'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_geral_rg']);
       $sStyleHidden_uni_dire_geral_rg = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_geral_rg = 'display: none;';
   $sStyleReadInp_uni_dire_geral_rg = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_geral_rg']) && $this->nmgp_cmp_readonly['uni_dire_geral_rg'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_geral_rg']);
       $sStyleReadLab_uni_dire_geral_rg = '';
       $sStyleReadInp_uni_dire_geral_rg = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_geral_rg']) && $this->nmgp_cmp_hidden['uni_dire_geral_rg'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_geral_rg" value="<?php echo $this->form_encode_input($uni_dire_geral_rg) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_geral_rg_line" id="hidden_field_data_uni_dire_geral_rg" style="<?php echo $sStyleHidden_uni_dire_geral_rg; ?>"> <span class="scFormLabelOddFormat css_uni_dire_geral_rg_label" style=""><span id="id_label_uni_dire_geral_rg"><?php echo $this->nm_new_label['uni_dire_geral_rg']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_rg']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_rg'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_geral_rg"]) &&  $this->nmgp_cmp_readonly["uni_dire_geral_rg"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_geral_rg" value="<?php echo $this->form_encode_input($uni_dire_geral_rg) . "\">" . $uni_dire_geral_rg . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_geral_rg" class="sc-ui-readonly-uni_dire_geral_rg css_uni_dire_geral_rg_line" style="<?php echo $sStyleReadLab_uni_dire_geral_rg; ?>"><?php echo $this->form_format_readonly("uni_dire_geral_rg", $this->form_encode_input($this->uni_dire_geral_rg)); ?></span><span id="id_read_off_uni_dire_geral_rg" class="css_read_off_uni_dire_geral_rg<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_geral_rg; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_geral_rg_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_geral_rg" type=text name="uni_dire_geral_rg" value="<?php echo $this->form_encode_input($uni_dire_geral_rg) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Não se preocupe, o RG será devidamente formatado nos formulários e minuta de contrato. </td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Não se preocupe, o RG será devidamente formatado nos formulários e minuta de contrato. </td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_geral_cpf']))
    {
        $this->nm_new_label['uni_dire_geral_cpf'] = "CPF";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_geral_cpf = $this->uni_dire_geral_cpf;
   $sStyleHidden_uni_dire_geral_cpf = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_geral_cpf']) && $this->nmgp_cmp_hidden['uni_dire_geral_cpf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_geral_cpf']);
       $sStyleHidden_uni_dire_geral_cpf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_geral_cpf = 'display: none;';
   $sStyleReadInp_uni_dire_geral_cpf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_geral_cpf']) && $this->nmgp_cmp_readonly['uni_dire_geral_cpf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_geral_cpf']);
       $sStyleReadLab_uni_dire_geral_cpf = '';
       $sStyleReadInp_uni_dire_geral_cpf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_geral_cpf']) && $this->nmgp_cmp_hidden['uni_dire_geral_cpf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_geral_cpf" value="<?php echo $this->form_encode_input($uni_dire_geral_cpf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_geral_cpf_line" id="hidden_field_data_uni_dire_geral_cpf" style="<?php echo $sStyleHidden_uni_dire_geral_cpf; ?>"> <span class="scFormLabelOddFormat css_uni_dire_geral_cpf_label" style=""><span id="id_label_uni_dire_geral_cpf"><?php echo $this->nm_new_label['uni_dire_geral_cpf']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_cpf']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_cpf'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_geral_cpf"]) &&  $this->nmgp_cmp_readonly["uni_dire_geral_cpf"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_geral_cpf" value="<?php echo $this->form_encode_input($uni_dire_geral_cpf) . "\">" . $uni_dire_geral_cpf . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_geral_cpf" class="sc-ui-readonly-uni_dire_geral_cpf css_uni_dire_geral_cpf_line" style="<?php echo $sStyleReadLab_uni_dire_geral_cpf; ?>"><?php echo $this->form_format_readonly("uni_dire_geral_cpf", $this->form_encode_input($this->uni_dire_geral_cpf)); ?></span><span id="id_read_off_uni_dire_geral_cpf" class="css_read_off_uni_dire_geral_cpf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_geral_cpf; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_geral_cpf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_geral_cpf" type=text name="uni_dire_geral_cpf" value="<?php echo $this->form_encode_input($uni_dire_geral_cpf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=64 alt="{datatype: 'mask', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', maskList: '999.999.999-99', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_geral_tel']))
    {
        $this->nm_new_label['uni_dire_geral_tel'] = "Telefone";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_geral_tel = $this->uni_dire_geral_tel;
   $sStyleHidden_uni_dire_geral_tel = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_geral_tel']) && $this->nmgp_cmp_hidden['uni_dire_geral_tel'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_geral_tel']);
       $sStyleHidden_uni_dire_geral_tel = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_geral_tel = 'display: none;';
   $sStyleReadInp_uni_dire_geral_tel = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_geral_tel']) && $this->nmgp_cmp_readonly['uni_dire_geral_tel'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_geral_tel']);
       $sStyleReadLab_uni_dire_geral_tel = '';
       $sStyleReadInp_uni_dire_geral_tel = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_geral_tel']) && $this->nmgp_cmp_hidden['uni_dire_geral_tel'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_geral_tel" value="<?php echo $this->form_encode_input($uni_dire_geral_tel) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_geral_tel_line" id="hidden_field_data_uni_dire_geral_tel" style="<?php echo $sStyleHidden_uni_dire_geral_tel; ?>"> <span class="scFormLabelOddFormat css_uni_dire_geral_tel_label" style=""><span id="id_label_uni_dire_geral_tel"><?php echo $this->nm_new_label['uni_dire_geral_tel']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_tel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_tel'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_geral_tel"]) &&  $this->nmgp_cmp_readonly["uni_dire_geral_tel"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_geral_tel" value="<?php echo $this->form_encode_input($uni_dire_geral_tel) . "\">" . $uni_dire_geral_tel . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_geral_tel" class="sc-ui-readonly-uni_dire_geral_tel css_uni_dire_geral_tel_line" style="<?php echo $sStyleReadLab_uni_dire_geral_tel; ?>"><?php echo $this->form_format_readonly("uni_dire_geral_tel", $this->form_encode_input($this->uni_dire_geral_tel)); ?></span><span id="id_read_off_uni_dire_geral_tel" class="css_read_off_uni_dire_geral_tel<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_geral_tel; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_geral_tel_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_geral_tel" type=text name="uni_dire_geral_tel" value="<?php echo $this->form_encode_input($uni_dire_geral_tel) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=65 alt="{datatype: 'mask', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', maskList: '(99) 9999-99999', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_geral_cargo']))
    {
        $this->nm_new_label['uni_dire_geral_cargo'] = "Cargo";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_geral_cargo = $this->uni_dire_geral_cargo;
   $sStyleHidden_uni_dire_geral_cargo = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_geral_cargo']) && $this->nmgp_cmp_hidden['uni_dire_geral_cargo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_geral_cargo']);
       $sStyleHidden_uni_dire_geral_cargo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_geral_cargo = 'display: none;';
   $sStyleReadInp_uni_dire_geral_cargo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_geral_cargo']) && $this->nmgp_cmp_readonly['uni_dire_geral_cargo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_geral_cargo']);
       $sStyleReadLab_uni_dire_geral_cargo = '';
       $sStyleReadInp_uni_dire_geral_cargo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_geral_cargo']) && $this->nmgp_cmp_hidden['uni_dire_geral_cargo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_geral_cargo" value="<?php echo $this->form_encode_input($uni_dire_geral_cargo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_geral_cargo_line" id="hidden_field_data_uni_dire_geral_cargo" style="<?php echo $sStyleHidden_uni_dire_geral_cargo; ?>"> <span class="scFormLabelOddFormat css_uni_dire_geral_cargo_label" style=""><span id="id_label_uni_dire_geral_cargo"><?php echo $this->nm_new_label['uni_dire_geral_cargo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_cargo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_cargo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_geral_cargo"]) &&  $this->nmgp_cmp_readonly["uni_dire_geral_cargo"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_geral_cargo" value="<?php echo $this->form_encode_input($uni_dire_geral_cargo) . "\">" . $uni_dire_geral_cargo . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_geral_cargo" class="sc-ui-readonly-uni_dire_geral_cargo css_uni_dire_geral_cargo_line" style="<?php echo $sStyleReadLab_uni_dire_geral_cargo; ?>"><?php echo $this->form_format_readonly("uni_dire_geral_cargo", $this->form_encode_input($this->uni_dire_geral_cargo)); ?></span><span id="id_read_off_uni_dire_geral_cargo" class="css_read_off_uni_dire_geral_cargo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_geral_cargo; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_geral_cargo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_geral_cargo" type=text name="uni_dire_geral_cargo" value="<?php echo $this->form_encode_input($uni_dire_geral_cargo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_uni_dire_geral_cargo_dumb = ('' == $sStyleHidden_uni_dire_geral_cargo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_uni_dire_geral_cargo_dumb" style="<?php echo $sStyleHidden_uni_dire_geral_cargo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Chefe de Serviço</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_prod']))
    {
        $this->nm_new_label['uni_dire_prod'] = "Nome Completo";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_prod = $this->uni_dire_prod;
   $sStyleHidden_uni_dire_prod = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_prod']) && $this->nmgp_cmp_hidden['uni_dire_prod'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_prod']);
       $sStyleHidden_uni_dire_prod = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_prod = 'display: none;';
   $sStyleReadInp_uni_dire_prod = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_prod']) && $this->nmgp_cmp_readonly['uni_dire_prod'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_prod']);
       $sStyleReadLab_uni_dire_prod = '';
       $sStyleReadInp_uni_dire_prod = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_prod']) && $this->nmgp_cmp_hidden['uni_dire_prod'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_prod" value="<?php echo $this->form_encode_input($uni_dire_prod) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_prod_line" id="hidden_field_data_uni_dire_prod" style="<?php echo $sStyleHidden_uni_dire_prod; ?>"> <span class="scFormLabelOddFormat css_uni_dire_prod_label" style=""><span id="id_label_uni_dire_prod"><?php echo $this->nm_new_label['uni_dire_prod']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_prod"]) &&  $this->nmgp_cmp_readonly["uni_dire_prod"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_prod" value="<?php echo $this->form_encode_input($uni_dire_prod) . "\">" . $uni_dire_prod . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_prod" class="sc-ui-readonly-uni_dire_prod css_uni_dire_prod_line" style="<?php echo $sStyleReadLab_uni_dire_prod; ?>"><?php echo $this->form_format_readonly("uni_dire_prod", $this->form_encode_input($this->uni_dire_prod)); ?></span><span id="id_read_off_uni_dire_prod" class="css_read_off_uni_dire_prod<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_prod; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_prod_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_prod" type=text name="uni_dire_prod" value="<?php echo $this->form_encode_input($uni_dire_prod) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_prod_tel']))
    {
        $this->nm_new_label['uni_dire_prod_tel'] = "Telefone";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_prod_tel = $this->uni_dire_prod_tel;
   $sStyleHidden_uni_dire_prod_tel = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_prod_tel']) && $this->nmgp_cmp_hidden['uni_dire_prod_tel'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_prod_tel']);
       $sStyleHidden_uni_dire_prod_tel = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_prod_tel = 'display: none;';
   $sStyleReadInp_uni_dire_prod_tel = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_prod_tel']) && $this->nmgp_cmp_readonly['uni_dire_prod_tel'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_prod_tel']);
       $sStyleReadLab_uni_dire_prod_tel = '';
       $sStyleReadInp_uni_dire_prod_tel = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_prod_tel']) && $this->nmgp_cmp_hidden['uni_dire_prod_tel'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_prod_tel" value="<?php echo $this->form_encode_input($uni_dire_prod_tel) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_prod_tel_line" id="hidden_field_data_uni_dire_prod_tel" style="<?php echo $sStyleHidden_uni_dire_prod_tel; ?>"> <span class="scFormLabelOddFormat css_uni_dire_prod_tel_label" style=""><span id="id_label_uni_dire_prod_tel"><?php echo $this->nm_new_label['uni_dire_prod_tel']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_prod_tel"]) &&  $this->nmgp_cmp_readonly["uni_dire_prod_tel"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_prod_tel" value="<?php echo $this->form_encode_input($uni_dire_prod_tel) . "\">" . $uni_dire_prod_tel . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_prod_tel" class="sc-ui-readonly-uni_dire_prod_tel css_uni_dire_prod_tel_line" style="<?php echo $sStyleReadLab_uni_dire_prod_tel; ?>"><?php echo $this->form_format_readonly("uni_dire_prod_tel", $this->form_encode_input($this->uni_dire_prod_tel)); ?></span><span id="id_read_off_uni_dire_prod_tel" class="css_read_off_uni_dire_prod_tel<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_prod_tel; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_prod_tel_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_prod_tel" type=text name="uni_dire_prod_tel" value="<?php echo $this->form_encode_input($uni_dire_prod_tel) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=65 alt="{datatype: 'mask', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', maskList: '(99) 9999-99999', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_prod_email']))
    {
        $this->nm_new_label['uni_dire_prod_email'] = "E-mail";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_prod_email = $this->uni_dire_prod_email;
   $sStyleHidden_uni_dire_prod_email = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_prod_email']) && $this->nmgp_cmp_hidden['uni_dire_prod_email'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_prod_email']);
       $sStyleHidden_uni_dire_prod_email = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_prod_email = 'display: none;';
   $sStyleReadInp_uni_dire_prod_email = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_prod_email']) && $this->nmgp_cmp_readonly['uni_dire_prod_email'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_prod_email']);
       $sStyleReadLab_uni_dire_prod_email = '';
       $sStyleReadInp_uni_dire_prod_email = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_prod_email']) && $this->nmgp_cmp_hidden['uni_dire_prod_email'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_prod_email" value="<?php echo $this->form_encode_input($uni_dire_prod_email) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_prod_email_line" id="hidden_field_data_uni_dire_prod_email" style="<?php echo $sStyleHidden_uni_dire_prod_email; ?>"> <span class="scFormLabelOddFormat css_uni_dire_prod_email_label" style=""><span id="id_label_uni_dire_prod_email"><?php echo $this->nm_new_label['uni_dire_prod_email']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_prod_email"]) &&  $this->nmgp_cmp_readonly["uni_dire_prod_email"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_prod_email" value="<?php echo $this->form_encode_input($uni_dire_prod_email) . "\">" . $uni_dire_prod_email . ""; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_prod_email" class="sc-ui-readonly-uni_dire_prod_email css_uni_dire_prod_email_line" style="<?php echo $sStyleReadLab_uni_dire_prod_email; ?>"><?php echo $this->form_format_readonly("uni_dire_prod_email", $this->form_encode_input($this->uni_dire_prod_email)); ?></span><span id="id_read_off_uni_dire_prod_email" class="css_read_off_uni_dire_prod_email<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_prod_email; ?>">
 <input class="sc-js-input scFormObjectOdd css_uni_dire_prod_email_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uni_dire_prod_email" type=text name="uni_dire_prod_email" value="<?php echo $this->form_encode_input($uni_dire_prod_email) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_uni_dire_prod_email_dumb = ('' == $sStyleHidden_uni_dire_prod_email) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_uni_dire_prod_email_dumb" style="<?php echo $sStyleHidden_uni_dire_prod_email_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Documentação do Chefe de Depto/Chefe Serviço/Diretor"</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_geral_rg_doc']))
    {
        $this->nm_new_label['uni_dire_geral_rg_doc'] = "RG com CPF ou CNH";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_geral_rg_doc = $this->uni_dire_geral_rg_doc;
   $sStyleHidden_uni_dire_geral_rg_doc = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_geral_rg_doc']) && $this->nmgp_cmp_hidden['uni_dire_geral_rg_doc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_geral_rg_doc']);
       $sStyleHidden_uni_dire_geral_rg_doc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_geral_rg_doc = 'display: none;';
   $sStyleReadInp_uni_dire_geral_rg_doc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_geral_rg_doc']) && $this->nmgp_cmp_readonly['uni_dire_geral_rg_doc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_geral_rg_doc']);
       $sStyleReadLab_uni_dire_geral_rg_doc = '';
       $sStyleReadInp_uni_dire_geral_rg_doc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_geral_rg_doc']) && $this->nmgp_cmp_hidden['uni_dire_geral_rg_doc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_geral_rg_doc" value="<?php echo $this->form_encode_input($uni_dire_geral_rg_doc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_geral_rg_doc_line" id="hidden_field_data_uni_dire_geral_rg_doc" style="<?php echo $sStyleHidden_uni_dire_geral_rg_doc; ?>"> <span class="scFormLabelOddFormat css_uni_dire_geral_rg_doc_label" style=""><span id="id_label_uni_dire_geral_rg_doc"><?php echo $this->nm_new_label['uni_dire_geral_rg_doc']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_rg_doc']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_rg_doc'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_geral_rg_doc"]) &&  $this->nmgp_cmp_readonly["uni_dire_geral_rg_doc"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_geral_rg_doc" value="<?php echo $this->form_encode_input($uni_dire_geral_rg_doc) . "\"><img id=\"uni_dire_geral_rg_doc_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><span id=\"id_ajax_doc_uni_dire_geral_rg_doc\"><a href=\"javascript:nm_mostra_doc('0', '" . str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_uni_dire_geral_rg_doc, 3)) . "', 'form_unidades')\">" . $uni_dire_geral_rg_doc . "</a></span>"; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_geral_rg_doc" class="scFormLinkOdd sc-ui-readonly-uni_dire_geral_rg_doc css_uni_dire_geral_rg_doc_line" style="<?php echo $sStyleReadLab_uni_dire_geral_rg_doc; ?>"><?php echo $this->form_format_readonly("uni_dire_geral_rg_doc", $this->uni_dire_geral_rg_doc) ?></span><span id="id_read_off_uni_dire_geral_rg_doc" class="css_read_off_uni_dire_geral_rg_doc" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_geral_rg_doc; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-uni_dire_geral_rg_doc" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_uni_dire_geral_rg_doc_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="uni_dire_geral_rg_doc[]" id="id_sc_field_uni_dire_geral_rg_doc" ></span></span>
<?php
   $sCheckInsert = "";
?>
<span style="display: none"><span id="chk_ajax_img_uni_dire_geral_rg_doc"<?php if ($this->nmgp_opcao == "novo" || empty($uni_dire_geral_rg_doc)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="uni_dire_geral_rg_doc_limpa" value="<?php echo $uni_dire_geral_rg_doc_limpa . '" '; if ($uni_dire_geral_rg_doc_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span></span><img id="uni_dire_geral_rg_doc_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><span id="id_ajax_doc_uni_dire_geral_rg_doc"><a href="javascript:nm_mostra_doc('0', '<?php echo str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_uni_dire_geral_rg_doc, 3)); ?>', 'form_unidades')"><?php echo $uni_dire_geral_rg_doc ?></a></span><div id="id_img_loader_uni_dire_geral_rg_doc" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_uni_dire_geral_rg_doc" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uni_dire_geral_publi_doc']))
    {
        $this->nm_new_label['uni_dire_geral_publi_doc'] = "Termo de Designação";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uni_dire_geral_publi_doc = $this->uni_dire_geral_publi_doc;
   $sStyleHidden_uni_dire_geral_publi_doc = '';
   if (isset($this->nmgp_cmp_hidden['uni_dire_geral_publi_doc']) && $this->nmgp_cmp_hidden['uni_dire_geral_publi_doc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uni_dire_geral_publi_doc']);
       $sStyleHidden_uni_dire_geral_publi_doc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uni_dire_geral_publi_doc = 'display: none;';
   $sStyleReadInp_uni_dire_geral_publi_doc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uni_dire_geral_publi_doc']) && $this->nmgp_cmp_readonly['uni_dire_geral_publi_doc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uni_dire_geral_publi_doc']);
       $sStyleReadLab_uni_dire_geral_publi_doc = '';
       $sStyleReadInp_uni_dire_geral_publi_doc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uni_dire_geral_publi_doc']) && $this->nmgp_cmp_hidden['uni_dire_geral_publi_doc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uni_dire_geral_publi_doc" value="<?php echo $this->form_encode_input($uni_dire_geral_publi_doc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uni_dire_geral_publi_doc_line" id="hidden_field_data_uni_dire_geral_publi_doc" style="<?php echo $sStyleHidden_uni_dire_geral_publi_doc; ?>"> <span class="scFormLabelOddFormat css_uni_dire_geral_publi_doc_label" style=""><span id="id_label_uni_dire_geral_publi_doc"><?php echo $this->nm_new_label['uni_dire_geral_publi_doc']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_publi_doc']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['php_cmp_required']['uni_dire_geral_publi_doc'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uni_dire_geral_publi_doc"]) &&  $this->nmgp_cmp_readonly["uni_dire_geral_publi_doc"] == "on") { 

 ?>
<input type="hidden" name="uni_dire_geral_publi_doc" value="<?php echo $this->form_encode_input($uni_dire_geral_publi_doc) . "\"><img id=\"uni_dire_geral_publi_doc_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><span id=\"id_ajax_doc_uni_dire_geral_publi_doc\"><a href=\"javascript:nm_mostra_doc('1', '" . str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_uni_dire_geral_publi_doc, 3)) . "', 'form_unidades')\">" . $uni_dire_geral_publi_doc . "</a></span>"; ?>
<?php } else { ?>
<span id="id_read_on_uni_dire_geral_publi_doc" class="scFormLinkOdd sc-ui-readonly-uni_dire_geral_publi_doc css_uni_dire_geral_publi_doc_line" style="<?php echo $sStyleReadLab_uni_dire_geral_publi_doc; ?>"><?php echo $this->form_format_readonly("uni_dire_geral_publi_doc", $this->uni_dire_geral_publi_doc) ?></span><span id="id_read_off_uni_dire_geral_publi_doc" class="css_read_off_uni_dire_geral_publi_doc" style="white-space: nowrap;<?php echo $sStyleReadInp_uni_dire_geral_publi_doc; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-uni_dire_geral_publi_doc" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_uni_dire_geral_publi_doc_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="uni_dire_geral_publi_doc[]" id="id_sc_field_uni_dire_geral_publi_doc" ></span></span>
<?php
   $sCheckInsert = "";
?>
<span style="display: none"><span id="chk_ajax_img_uni_dire_geral_publi_doc"<?php if ($this->nmgp_opcao == "novo" || empty($uni_dire_geral_publi_doc)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="uni_dire_geral_publi_doc_limpa" value="<?php echo $uni_dire_geral_publi_doc_limpa . '" '; if ($uni_dire_geral_publi_doc_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span></span><img id="uni_dire_geral_publi_doc_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><span id="id_ajax_doc_uni_dire_geral_publi_doc"><a href="javascript:nm_mostra_doc('1', '<?php echo str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_uni_dire_geral_publi_doc, 3)); ?>', 'form_unidades')"><?php echo $uni_dire_geral_publi_doc ?></a></span><div id="id_img_loader_uni_dire_geral_publi_doc" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_uni_dire_geral_publi_doc" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
$this->displayBottomToolbar();
?>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar sc-toolbar-bottom" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
    $NM_btn = false;
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R")
{
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-13';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['first']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['first']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['first']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['first']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['first'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-14';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['back']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['back']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['back']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['back']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['back'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-15';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['forward']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['forward']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['forward']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['forward']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['forward'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-16';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['last']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_disabled']['last']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['last']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['last']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['btn_label']['last'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R")
{
?>
   </td></tr> 
   </table> 
   </td></tr></table> 
<?php
}
?>
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
<?php if ('novo' != $this->nmgp_opcao || $this->Embutida_form) { ?><script>nav_atualiza(Nav_permite_ret, Nav_permite_ava, 'b');</script><?php } ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
</td></tr> 
</table> 
</div> 
</td> 
</tr> 
</table> 

<div id="id_debug_window" style="display: none;" class='scDebugWindow'><table class="scFormMessageTable">
<tr><td class="scFormMessageTitle"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideDebug()", "scAjaxHideDebug()", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
&nbsp;&nbsp;Output</td></tr>
<tr><td class="scFormMessageMessage" style="padding: 0px; vertical-align: top"><div style="padding: 2px; height: 200px; width: 350px; overflow: auto" id="id_debug_text"></div></td></tr>
</table></div>

</form> 
<?php
      $Tzone = ini_get('date.timezone');
      if (empty($Tzone))
      {
?>
<script> 
  _scAjaxShowMessage({title: '', message: "<?php echo $this->Ini->Nm_lang['lang_errm_tz']; ?>", isModal: false, timeout: 0, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: true, showBodyIcon: false, isToast: false, toastPos: ""});
</script> 
<?php
      }
?>
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['masterValue']);
?>
}
<?php
    }
}
?>
function updateHeaderFooter(sFldName, sFldValue)
{
  if (sFldValue[0] && sFldValue[0]["value"])
  {
    sFldValue = sFldValue[0]["value"];
  }
}
</script>
<?php
if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_unidades_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_unidades_mob");
 parent.scAjaxDetailHeight("form_unidades_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_unidades_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_unidades_mob", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
    $isToast   = isset($this->NM_ajax_info['displayMsgToast']) && $this->NM_ajax_info['displayMsgToast'] ? 'true' : 'false';
    $toastType = $isToast && isset($this->NM_ajax_info['displayMsgToastType']) ? $this->NM_ajax_info['displayMsgToastType'] : '';
?>
<script type="text/javascript">
_scAjaxShowMessage({title: scMsgDefTitle, message: "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: <?php echo $isToast ?>, toastPos: "", type: "<?php echo $toastType ?>"});
</script>
<?php
}
?>
<?php
if (isset($this->scFormFocusErrorName) && '' != $this->scFormFocusErrorName)
{
?>
<script>
scAjaxFocusError();
</script>
<?php
}
?>
<script type='text/javascript'>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['sc_modal'])
{
?>
  parent.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
elseif ($this->lig_edit_lookup)
{
?>
  opener.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
?>
}
if (bLigEditLookupCall)
{
  scLigEditLookupCall();
}
<?php
if (isset($this->redir_modal) && !empty($this->redir_modal))
{
    echo $this->redir_modal;
}
?>
</script>
<?php
if ($this->nmgp_form_empty) {
?>
<script type="text/javascript">
scAjax_displayEmptyForm();
</script>
<?php
}
?>
<script type="text/javascript">
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
		    if ($("#sc_b_hlp_t").hasClass("disabled")) {
		        return;
		    }
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-1").length && $("#sc_b_sai_t.sc-unique-btn-1").is(":visible")) {
		    if ($("#sc_b_sai_t.sc-unique-btn-1").hasClass("disabled")) {
		        return;
		    }
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			toggleToolbar(event, true); return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
		    if ($("#sc_b_sai_t.sc-unique-btn-2").hasClass("disabled")) {
		        return;
		    }
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			toggleToolbar(event, true); return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
		    if ($("#sc_b_sai_t.sc-unique-btn-3").hasClass("disabled")) {
		        return;
		    }
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			toggleToolbar(event, true); return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
		    if ($("#sc_b_sai_t.sc-unique-btn-10").hasClass("disabled")) {
		        return;
		    }
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			toggleToolbar(event, true); return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-11").length && $("#sc_b_sai_t.sc-unique-btn-11").is(":visible")) {
		    if ($("#sc_b_sai_t.sc-unique-btn-11").hasClass("disabled")) {
		        return;
		    }
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			toggleToolbar(event, true); return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-12").length && $("#sc_b_sai_t.sc-unique-btn-12").is(":visible")) {
		    if ($("#sc_b_sai_t.sc-unique-btn-12").hasClass("disabled")) {
		        return;
		    }
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_b.sc-unique-btn-4").length && $("#sc_b_upd_b.sc-unique-btn-4").is(":visible")) {
		    if ($("#sc_b_upd_b.sc-unique-btn-4").hasClass("disabled")) {
		        return;
		    }
			nm_atualiza ('alterar');
			toggleToolbar(event, true); return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-7").length && $("#sc_b_upd_t.sc-unique-btn-7").is(":visible")) {
		    if ($("#sc_b_upd_t.sc-unique-btn-7").hasClass("disabled")) {
		        return;
		    }
			nm_atualiza ('alterar');
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-5").length && $("#sc_b_new_t.sc-unique-btn-5").is(":visible")) {
		    if ($("#sc_b_new_t.sc-unique-btn-5").hasClass("disabled")) {
		        return;
		    }
			nm_move ('novo');
			toggleToolbar(event, true); return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-6").length && $("#sc_b_ins_t.sc-unique-btn-6").is(":visible")) {
		    if ($("#sc_b_ins_t.sc-unique-btn-6").hasClass("disabled")) {
		        return;
		    }
			nm_atualiza ('incluir');
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-8").length && $("#sc_b_del_t.sc-unique-btn-8").is(":visible")) {
		    if ($("#sc_b_del_t.sc-unique-btn-8").hasClass("disabled")) {
		        return;
		    }
			nm_atualiza ('excluir');
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_reload() {
		if ($("#sc_b_reload_t.sc-unique-btn-9").length && $("#sc_b_reload_t.sc-unique-btn-9").is(":visible")) {
		    if ($("#sc_b_reload_t.sc-unique-btn-9").hasClass("disabled")) {
		        return;
		    }
			scAjax_formReload();
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-13").length && $("#sc_b_ini_b.sc-unique-btn-13").is(":visible")) {
		    if ($("#sc_b_ini_b.sc-unique-btn-13").hasClass("disabled")) {
		        return;
		    }
			nm_move ('inicio');
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-14").length && $("#sc_b_ret_b.sc-unique-btn-14").is(":visible")) {
		    if ($("#sc_b_ret_b.sc-unique-btn-14").hasClass("disabled")) {
		        return;
		    }
			nm_move ('retorna');
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-15").length && $("#sc_b_avc_b.sc-unique-btn-15").is(":visible")) {
		    if ($("#sc_b_avc_b.sc-unique-btn-15").hasClass("disabled")) {
		        return;
		    }
			nm_move ('avanca');
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-16").length && $("#sc_b_fim_b.sc-unique-btn-16").is(":visible")) {
		    if ($("#sc_b_fim_b.sc-unique-btn-16").hasClass("disabled")) {
		        return;
		    }
			nm_move ('final');
			toggleToolbar(event, true); return;
		}
	}
</script>
<script type="text/javascript">
$(function() {
 $("#sc-id-mobile-in").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("in");
 });
 $("#sc-id-mobile-out").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("out");
 });
});
function scMobileDisplayControl(sOption) {
 $("#sc-id-mobile-control").val(sOption);
 nm_atualiza("recarga_mobile");
}
</script>
<?php
       if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'])
       {
?>
<span id="sc-id-mobile-out"><?php echo $this->Ini->Nm_lang['lang_version_web']; ?></span>
<?php
       }
?>
<iframe id="sc-id-download-iframe" name="sc_name_download_iframe" style="display: none"></iframe>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_unidades_mob']['buttonStatus'] = $this->nmgp_botoes;
?>
<script type="text/javascript">
   function sc_session_redir(url_redir)
   {
       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')
       {
           window.parent.sc_session_redir(url_redir);
       }
       else
       {
           if (window.opener && typeof window.opener.sc_session_redir === 'function')
           {
               window.close();
               window.opener.sc_session_redir(url_redir);
           }
           else
           {
               window.location = url_redir;
           }
       }
   }
</script>
</body> 
</html> 
