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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Lista de Documentos"); } else { echo strip_tags("Lista de Documentos"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>frm_doc_empresa_status/frm_doc_empresa_status_mob_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php if (isset($this->scFormFocusErrorName)) {echo $this->scFormFocusErrorName;} ?>";
</script>

<?php
include_once("frm_doc_empresa_status_mob_sajax_js.php");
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
var Nav_binicio_macro_disabled  = "<?php echo (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['first']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['first'] : 'off'); ?>";
var Nav_bavanca_macro_disabled  = "<?php echo (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['forward']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['forward'] : 'off'); ?>";
var Nav_bretorna_macro_disabled = "<?php echo (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['back']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['back'] : 'off'); ?>";
var Nav_bfinal_macro_disabled   = "<?php echo (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['last']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['last'] : 'off'); ?>";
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

include_once('frm_doc_empresa_status_mob_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['remove_border']) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['remove_border'] ? 'border-width: 0; ' : '';
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['link_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['link_info']['remove_margin']) {
        $remove_margin = 'margin: 0; ';
    }
    if ('' != $remove_margin && isset($str_iframe_body) && '' != $str_iframe_body) {
        $str_iframe_body = '';
    }
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['link_info']['remove_border']) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['link_info']['remove_border']) {
        $remove_border = 'border-width: 0; ';
    }
    $vertical_center = '';
?>
<body class="scFormPage sc-app-form" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['frm_doc_empresa_status']['error_buffer']) && '' != $_SESSION['scriptcase']['frm_doc_empresa_status']['error_buffer'])
{
    echo $_SESSION['scriptcase']['frm_doc_empresa_status']['error_buffer'];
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
 include_once("frm_doc_empresa_status_mob_js0.php");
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
<form  name="F1" method="post" 
               action="frm_doc_empresa_status_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['insert_validation']; ?>">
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
<input type="hidden" name="sol_id" value="<?php  echo $this->form_encode_input($this->sol_id) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['frm_doc_empresa_status_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['frm_doc_empresa_status_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar sc-toolbar-top" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
    $NM_btn = false;
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R")
{
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-5';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['new']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['new']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['new']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['new']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['new'];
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['insert']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['insert']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['insert']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['insert']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['insert'];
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['update']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['update']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['update']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['update']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['update'];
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['delete']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['delete']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['delete']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['delete']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['delete'];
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['breload']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['breload']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['breload']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['breload']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['breload'];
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['help']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['help']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['help']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['help']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['help'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call || $this->form_3versions_single) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-10';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['exit']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['exit']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-11';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['exit']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['exit']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
<?php
        $buttonMacroDisabled = 'sc-unique-btn-12';
        $buttonMacroLabel = "";

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['exit']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['exit']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['exit'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_ficha_cadastral']))
    {
        $this->nm_new_label['doc_ficha_cadastral'] = "<b>1.</b>Ficha Cadastral";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_ficha_cadastral = $this->doc_ficha_cadastral;
   $sStyleHidden_doc_ficha_cadastral = '';
   if (isset($this->nmgp_cmp_hidden['doc_ficha_cadastral']) && $this->nmgp_cmp_hidden['doc_ficha_cadastral'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_ficha_cadastral']);
       $sStyleHidden_doc_ficha_cadastral = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_ficha_cadastral = 'display: none;';
   $sStyleReadInp_doc_ficha_cadastral = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_ficha_cadastral']) && $this->nmgp_cmp_readonly['doc_ficha_cadastral'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_ficha_cadastral']);
       $sStyleReadLab_doc_ficha_cadastral = '';
       $sStyleReadInp_doc_ficha_cadastral = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_ficha_cadastral']) && $this->nmgp_cmp_hidden['doc_ficha_cadastral'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_ficha_cadastral" value="<?php echo $this->form_encode_input($doc_ficha_cadastral) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_ficha_cadastral_line" id="hidden_field_data_doc_ficha_cadastral" style="<?php echo $sStyleHidden_doc_ficha_cadastral; ?>"> <span class="scFormLabelOddFormat css_doc_ficha_cadastral_label" style=""><span id="id_label_doc_ficha_cadastral"><?php echo $this->nm_new_label['doc_ficha_cadastral']; ?></span></span><br><input type="hidden" name="doc_ficha_cadastral" value="<?php echo $this->form_encode_input($doc_ficha_cadastral); ?>"><span id="id_ajax_label_doc_ficha_cadastral"><?php echo nl2br($doc_ficha_cadastral); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_ficha_cadastral']))
    {
        $this->nm_new_label['pdf_ficha_cadastral'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_ficha_cadastral = $this->pdf_ficha_cadastral;
   $sStyleHidden_pdf_ficha_cadastral = '';
   if (isset($this->nmgp_cmp_hidden['pdf_ficha_cadastral']) && $this->nmgp_cmp_hidden['pdf_ficha_cadastral'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_ficha_cadastral']);
       $sStyleHidden_pdf_ficha_cadastral = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_ficha_cadastral = 'display: none;';
   $sStyleReadInp_pdf_ficha_cadastral = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_ficha_cadastral']) && $this->nmgp_cmp_readonly['pdf_ficha_cadastral'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_ficha_cadastral']);
       $sStyleReadLab_pdf_ficha_cadastral = '';
       $sStyleReadInp_pdf_ficha_cadastral = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_ficha_cadastral']) && $this->nmgp_cmp_hidden['pdf_ficha_cadastral'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_ficha_cadastral" value="<?php echo $this->form_encode_input($pdf_ficha_cadastral) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_ficha_cadastral_line" id="hidden_field_data_pdf_ficha_cadastral" style="<?php echo $sStyleHidden_pdf_ficha_cadastral; ?>"> <span class="scFormLabelOddFormat css_pdf_ficha_cadastral_label" style=""><span id="id_label_pdf_ficha_cadastral"><?php echo $this->nm_new_label['pdf_ficha_cadastral']; ?></span></span><br><span id="id_ajax_label_pdf_ficha_cadastral"><?php echo $pdf_ficha_cadastral?></span>
<input type="hidden" name="pdf_ficha_cadastral" value="<?php echo $this->form_encode_input($pdf_ficha_cadastral); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_ficha_cadastral_stat']))
    {
        $this->nm_new_label['doc_ficha_cadastral_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_ficha_cadastral_stat = $this->doc_ficha_cadastral_stat;
   $sStyleHidden_doc_ficha_cadastral_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_ficha_cadastral_stat']) && $this->nmgp_cmp_hidden['doc_ficha_cadastral_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_ficha_cadastral_stat']);
       $sStyleHidden_doc_ficha_cadastral_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_ficha_cadastral_stat = 'display: none;';
   $sStyleReadInp_doc_ficha_cadastral_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_ficha_cadastral_stat']) && $this->nmgp_cmp_readonly['doc_ficha_cadastral_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_ficha_cadastral_stat']);
       $sStyleReadLab_doc_ficha_cadastral_stat = '';
       $sStyleReadInp_doc_ficha_cadastral_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_ficha_cadastral_stat']) && $this->nmgp_cmp_hidden['doc_ficha_cadastral_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_ficha_cadastral_stat" value="<?php echo $this->form_encode_input($doc_ficha_cadastral_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_ficha_cadastral_stat_line" id="hidden_field_data_doc_ficha_cadastral_stat" style="<?php echo $sStyleHidden_doc_ficha_cadastral_stat; ?>"> <span class="scFormLabelOddFormat css_doc_ficha_cadastral_stat_label" style=""><span id="id_label_doc_ficha_cadastral_stat"><?php echo $this->nm_new_label['doc_ficha_cadastral_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_ficha_cadastral_stat"]) &&  $this->nmgp_cmp_readonly["doc_ficha_cadastral_stat"] == "on") { 

 if ("0" == $this->doc_ficha_cadastral_stat) { $doc_ficha_cadastral_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_ficha_cadastral_stat) { $doc_ficha_cadastral_stat_look = "Conferido";} 
 if ("2" == $this->doc_ficha_cadastral_stat) { $doc_ficha_cadastral_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_ficha_cadastral_stat" value="<?php echo $this->form_encode_input($doc_ficha_cadastral_stat) . "\">" . $doc_ficha_cadastral_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_ficha_cadastral_stat) { $doc_ficha_cadastral_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_ficha_cadastral_stat) { $doc_ficha_cadastral_stat_look = "Conferido";} 
 if ("2" == $this->doc_ficha_cadastral_stat) { $doc_ficha_cadastral_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_ficha_cadastral_stat"  class="css_doc_ficha_cadastral_stat_line" style="<?php echo $sStyleReadLab_doc_ficha_cadastral_stat; ?>"><?php echo $this->form_format_readonly("doc_ficha_cadastral_stat", $this->form_encode_input($doc_ficha_cadastral_stat_look)); ?></span><span id="id_read_off_doc_ficha_cadastral_stat" class="css_read_off_doc_ficha_cadastral_stat css_doc_ficha_cadastral_stat_line" style="<?php echo $sStyleReadInp_doc_ficha_cadastral_stat; ?>"><div id="idAjaxRadio_doc_ficha_cadastral_stat" style="display: inline-block"  class="css_doc_ficha_cadastral_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_ficha_cadastral_stat_line"><?php $tempOptionId = "id-opt-doc_ficha_cadastral_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_ficha_cadastral_stat sc-ui-radio-doc_ficha_cadastral_stat" type=radio name="doc_ficha_cadastral_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_ficha_cadastral_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_ficha_cadastral_stat)  { echo " checked" ;} ?>  onClick="nm_recarga_form('bloco_0', 0)";><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_ficha_cadastral_stat_line"><?php $tempOptionId = "id-opt-doc_ficha_cadastral_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_ficha_cadastral_stat sc-ui-radio-doc_ficha_cadastral_stat" type=radio name="doc_ficha_cadastral_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_ficha_cadastral_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_ficha_cadastral_stat)  { echo " checked" ;} ?>  onClick="nm_recarga_form('bloco_0', 0)";><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_ficha_cadastral_stat_line"><?php $tempOptionId = "id-opt-doc_ficha_cadastral_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_ficha_cadastral_stat sc-ui-radio-doc_ficha_cadastral_stat" type=radio name="doc_ficha_cadastral_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_ficha_cadastral_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_ficha_cadastral_stat)  { echo " checked" ;} ?>  onClick="nm_recarga_form('bloco_0', 0)";><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_solicitacao_mao_obra']))
    {
        $this->nm_new_label['doc_solicitacao_mao_obra'] = "<b>2.</b>Solicitação Mão Obra";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_solicitacao_mao_obra = $this->doc_solicitacao_mao_obra;
   $sStyleHidden_doc_solicitacao_mao_obra = '';
   if (isset($this->nmgp_cmp_hidden['doc_solicitacao_mao_obra']) && $this->nmgp_cmp_hidden['doc_solicitacao_mao_obra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_solicitacao_mao_obra']);
       $sStyleHidden_doc_solicitacao_mao_obra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_solicitacao_mao_obra = 'display: none;';
   $sStyleReadInp_doc_solicitacao_mao_obra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_solicitacao_mao_obra']) && $this->nmgp_cmp_readonly['doc_solicitacao_mao_obra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_solicitacao_mao_obra']);
       $sStyleReadLab_doc_solicitacao_mao_obra = '';
       $sStyleReadInp_doc_solicitacao_mao_obra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_solicitacao_mao_obra']) && $this->nmgp_cmp_hidden['doc_solicitacao_mao_obra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_solicitacao_mao_obra" value="<?php echo $this->form_encode_input($doc_solicitacao_mao_obra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_solicitacao_mao_obra_line" id="hidden_field_data_doc_solicitacao_mao_obra" style="<?php echo $sStyleHidden_doc_solicitacao_mao_obra; ?>"> <span class="scFormLabelOddFormat css_doc_solicitacao_mao_obra_label" style=""><span id="id_label_doc_solicitacao_mao_obra"><?php echo $this->nm_new_label['doc_solicitacao_mao_obra']; ?></span></span><br><input type="hidden" name="doc_solicitacao_mao_obra" value="<?php echo $this->form_encode_input($doc_solicitacao_mao_obra); ?>"><span id="id_ajax_label_doc_solicitacao_mao_obra"><?php echo nl2br($doc_solicitacao_mao_obra); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_solicitacao']))
    {
        $this->nm_new_label['pdf_solicitacao'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_solicitacao = $this->pdf_solicitacao;
   $sStyleHidden_pdf_solicitacao = '';
   if (isset($this->nmgp_cmp_hidden['pdf_solicitacao']) && $this->nmgp_cmp_hidden['pdf_solicitacao'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_solicitacao']);
       $sStyleHidden_pdf_solicitacao = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_solicitacao = 'display: none;';
   $sStyleReadInp_pdf_solicitacao = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_solicitacao']) && $this->nmgp_cmp_readonly['pdf_solicitacao'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_solicitacao']);
       $sStyleReadLab_pdf_solicitacao = '';
       $sStyleReadInp_pdf_solicitacao = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_solicitacao']) && $this->nmgp_cmp_hidden['pdf_solicitacao'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_solicitacao" value="<?php echo $this->form_encode_input($pdf_solicitacao) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_solicitacao_line" id="hidden_field_data_pdf_solicitacao" style="<?php echo $sStyleHidden_pdf_solicitacao; ?>"> <span class="scFormLabelOddFormat css_pdf_solicitacao_label" style=""><span id="id_label_pdf_solicitacao"><?php echo $this->nm_new_label['pdf_solicitacao']; ?></span></span><br><span id="id_ajax_label_pdf_solicitacao"><?php echo $pdf_solicitacao?></span>
<input type="hidden" name="pdf_solicitacao" value="<?php echo $this->form_encode_input($pdf_solicitacao); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_solicitacao_mao_obra_stat']))
    {
        $this->nm_new_label['doc_solicitacao_mao_obra_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_solicitacao_mao_obra_stat = $this->doc_solicitacao_mao_obra_stat;
   $sStyleHidden_doc_solicitacao_mao_obra_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_solicitacao_mao_obra_stat']) && $this->nmgp_cmp_hidden['doc_solicitacao_mao_obra_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_solicitacao_mao_obra_stat']);
       $sStyleHidden_doc_solicitacao_mao_obra_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_solicitacao_mao_obra_stat = 'display: none;';
   $sStyleReadInp_doc_solicitacao_mao_obra_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_solicitacao_mao_obra_stat']) && $this->nmgp_cmp_readonly['doc_solicitacao_mao_obra_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_solicitacao_mao_obra_stat']);
       $sStyleReadLab_doc_solicitacao_mao_obra_stat = '';
       $sStyleReadInp_doc_solicitacao_mao_obra_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_solicitacao_mao_obra_stat']) && $this->nmgp_cmp_hidden['doc_solicitacao_mao_obra_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_solicitacao_mao_obra_stat" value="<?php echo $this->form_encode_input($doc_solicitacao_mao_obra_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_solicitacao_mao_obra_stat_line" id="hidden_field_data_doc_solicitacao_mao_obra_stat" style="<?php echo $sStyleHidden_doc_solicitacao_mao_obra_stat; ?>"> <span class="scFormLabelOddFormat css_doc_solicitacao_mao_obra_stat_label" style=""><span id="id_label_doc_solicitacao_mao_obra_stat"><?php echo $this->nm_new_label['doc_solicitacao_mao_obra_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_solicitacao_mao_obra_stat"]) &&  $this->nmgp_cmp_readonly["doc_solicitacao_mao_obra_stat"] == "on") { 

 if ("0" == $this->doc_solicitacao_mao_obra_stat) { $doc_solicitacao_mao_obra_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_solicitacao_mao_obra_stat) { $doc_solicitacao_mao_obra_stat_look = "Conferido";} 
 if ("2" == $this->doc_solicitacao_mao_obra_stat) { $doc_solicitacao_mao_obra_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_solicitacao_mao_obra_stat" value="<?php echo $this->form_encode_input($doc_solicitacao_mao_obra_stat) . "\">" . $doc_solicitacao_mao_obra_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_solicitacao_mao_obra_stat) { $doc_solicitacao_mao_obra_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_solicitacao_mao_obra_stat) { $doc_solicitacao_mao_obra_stat_look = "Conferido";} 
 if ("2" == $this->doc_solicitacao_mao_obra_stat) { $doc_solicitacao_mao_obra_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_solicitacao_mao_obra_stat"  class="css_doc_solicitacao_mao_obra_stat_line" style="<?php echo $sStyleReadLab_doc_solicitacao_mao_obra_stat; ?>"><?php echo $this->form_format_readonly("doc_solicitacao_mao_obra_stat", $this->form_encode_input($doc_solicitacao_mao_obra_stat_look)); ?></span><span id="id_read_off_doc_solicitacao_mao_obra_stat" class="css_read_off_doc_solicitacao_mao_obra_stat css_doc_solicitacao_mao_obra_stat_line" style="<?php echo $sStyleReadInp_doc_solicitacao_mao_obra_stat; ?>"><div id="idAjaxRadio_doc_solicitacao_mao_obra_stat" style="display: inline-block"  class="css_doc_solicitacao_mao_obra_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_solicitacao_mao_obra_stat_line"><?php $tempOptionId = "id-opt-doc_solicitacao_mao_obra_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_solicitacao_mao_obra_stat sc-ui-radio-doc_solicitacao_mao_obra_stat" type=radio name="doc_solicitacao_mao_obra_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_solicitacao_mao_obra_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_solicitacao_mao_obra_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_solicitacao_mao_obra_stat_line"><?php $tempOptionId = "id-opt-doc_solicitacao_mao_obra_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_solicitacao_mao_obra_stat sc-ui-radio-doc_solicitacao_mao_obra_stat" type=radio name="doc_solicitacao_mao_obra_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_solicitacao_mao_obra_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_solicitacao_mao_obra_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_solicitacao_mao_obra_stat_line"><?php $tempOptionId = "id-opt-doc_solicitacao_mao_obra_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_solicitacao_mao_obra_stat sc-ui-radio-doc_solicitacao_mao_obra_stat" type=radio name="doc_solicitacao_mao_obra_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_solicitacao_mao_obra_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_solicitacao_mao_obra_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_extrato_esocial']))
    {
        $this->nm_new_label['doc_extrato_esocial'] = "<b>3.</b>Extrato E-Social";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_extrato_esocial = $this->doc_extrato_esocial;
   $sStyleHidden_doc_extrato_esocial = '';
   if (isset($this->nmgp_cmp_hidden['doc_extrato_esocial']) && $this->nmgp_cmp_hidden['doc_extrato_esocial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_extrato_esocial']);
       $sStyleHidden_doc_extrato_esocial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_extrato_esocial = 'display: none;';
   $sStyleReadInp_doc_extrato_esocial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_extrato_esocial']) && $this->nmgp_cmp_readonly['doc_extrato_esocial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_extrato_esocial']);
       $sStyleReadLab_doc_extrato_esocial = '';
       $sStyleReadInp_doc_extrato_esocial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_extrato_esocial']) && $this->nmgp_cmp_hidden['doc_extrato_esocial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_extrato_esocial" value="<?php echo $this->form_encode_input($doc_extrato_esocial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_extrato_esocial_line" id="hidden_field_data_doc_extrato_esocial" style="<?php echo $sStyleHidden_doc_extrato_esocial; ?>"> <span class="scFormLabelOddFormat css_doc_extrato_esocial_label" style=""><span id="id_label_doc_extrato_esocial"><?php echo $this->nm_new_label['doc_extrato_esocial']; ?></span></span><br><input type="hidden" name="doc_extrato_esocial" value="<?php echo $this->form_encode_input($doc_extrato_esocial); ?>"><span id="id_ajax_label_doc_extrato_esocial"><?php echo nl2br($doc_extrato_esocial); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_extrato']))
    {
        $this->nm_new_label['pdf_extrato'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_extrato = $this->pdf_extrato;
   $sStyleHidden_pdf_extrato = '';
   if (isset($this->nmgp_cmp_hidden['pdf_extrato']) && $this->nmgp_cmp_hidden['pdf_extrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_extrato']);
       $sStyleHidden_pdf_extrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_extrato = 'display: none;';
   $sStyleReadInp_pdf_extrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_extrato']) && $this->nmgp_cmp_readonly['pdf_extrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_extrato']);
       $sStyleReadLab_pdf_extrato = '';
       $sStyleReadInp_pdf_extrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_extrato']) && $this->nmgp_cmp_hidden['pdf_extrato'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_extrato" value="<?php echo $this->form_encode_input($pdf_extrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_extrato_line" id="hidden_field_data_pdf_extrato" style="<?php echo $sStyleHidden_pdf_extrato; ?>"> <span class="scFormLabelOddFormat css_pdf_extrato_label" style=""><span id="id_label_pdf_extrato"><?php echo $this->nm_new_label['pdf_extrato']; ?></span></span><br><span id="id_ajax_label_pdf_extrato"><?php echo $pdf_extrato?></span>
<input type="hidden" name="pdf_extrato" value="<?php echo $this->form_encode_input($pdf_extrato); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_extrato_esocial_stat']))
    {
        $this->nm_new_label['doc_extrato_esocial_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_extrato_esocial_stat = $this->doc_extrato_esocial_stat;
   $sStyleHidden_doc_extrato_esocial_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_extrato_esocial_stat']) && $this->nmgp_cmp_hidden['doc_extrato_esocial_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_extrato_esocial_stat']);
       $sStyleHidden_doc_extrato_esocial_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_extrato_esocial_stat = 'display: none;';
   $sStyleReadInp_doc_extrato_esocial_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_extrato_esocial_stat']) && $this->nmgp_cmp_readonly['doc_extrato_esocial_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_extrato_esocial_stat']);
       $sStyleReadLab_doc_extrato_esocial_stat = '';
       $sStyleReadInp_doc_extrato_esocial_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_extrato_esocial_stat']) && $this->nmgp_cmp_hidden['doc_extrato_esocial_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_extrato_esocial_stat" value="<?php echo $this->form_encode_input($doc_extrato_esocial_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_extrato_esocial_stat_line" id="hidden_field_data_doc_extrato_esocial_stat" style="<?php echo $sStyleHidden_doc_extrato_esocial_stat; ?>"> <span class="scFormLabelOddFormat css_doc_extrato_esocial_stat_label" style=""><span id="id_label_doc_extrato_esocial_stat"><?php echo $this->nm_new_label['doc_extrato_esocial_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_extrato_esocial_stat"]) &&  $this->nmgp_cmp_readonly["doc_extrato_esocial_stat"] == "on") { 

 if ("0" == $this->doc_extrato_esocial_stat) { $doc_extrato_esocial_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_extrato_esocial_stat) { $doc_extrato_esocial_stat_look = "Conferido";} 
 if ("2" == $this->doc_extrato_esocial_stat) { $doc_extrato_esocial_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_extrato_esocial_stat" value="<?php echo $this->form_encode_input($doc_extrato_esocial_stat) . "\">" . $doc_extrato_esocial_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_extrato_esocial_stat) { $doc_extrato_esocial_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_extrato_esocial_stat) { $doc_extrato_esocial_stat_look = "Conferido";} 
 if ("2" == $this->doc_extrato_esocial_stat) { $doc_extrato_esocial_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_extrato_esocial_stat"  class="css_doc_extrato_esocial_stat_line" style="<?php echo $sStyleReadLab_doc_extrato_esocial_stat; ?>"><?php echo $this->form_format_readonly("doc_extrato_esocial_stat", $this->form_encode_input($doc_extrato_esocial_stat_look)); ?></span><span id="id_read_off_doc_extrato_esocial_stat" class="css_read_off_doc_extrato_esocial_stat css_doc_extrato_esocial_stat_line" style="<?php echo $sStyleReadInp_doc_extrato_esocial_stat; ?>"><div id="idAjaxRadio_doc_extrato_esocial_stat" style="display: inline-block"  class="css_doc_extrato_esocial_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_extrato_esocial_stat_line"><?php $tempOptionId = "id-opt-doc_extrato_esocial_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_extrato_esocial_stat sc-ui-radio-doc_extrato_esocial_stat" type=radio name="doc_extrato_esocial_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_extrato_esocial_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_extrato_esocial_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_extrato_esocial_stat_line"><?php $tempOptionId = "id-opt-doc_extrato_esocial_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_extrato_esocial_stat sc-ui-radio-doc_extrato_esocial_stat" type=radio name="doc_extrato_esocial_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_extrato_esocial_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_extrato_esocial_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_extrato_esocial_stat_line"><?php $tempOptionId = "id-opt-doc_extrato_esocial_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_extrato_esocial_stat sc-ui-radio-doc_extrato_esocial_stat" type=radio name="doc_extrato_esocial_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_extrato_esocial_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_extrato_esocial_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_estatuto']))
    {
        $this->nm_new_label['doc_estatuto'] = "<b>4.</b>Estatuto";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_estatuto = $this->doc_estatuto;
   $sStyleHidden_doc_estatuto = '';
   if (isset($this->nmgp_cmp_hidden['doc_estatuto']) && $this->nmgp_cmp_hidden['doc_estatuto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_estatuto']);
       $sStyleHidden_doc_estatuto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_estatuto = 'display: none;';
   $sStyleReadInp_doc_estatuto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_estatuto']) && $this->nmgp_cmp_readonly['doc_estatuto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_estatuto']);
       $sStyleReadLab_doc_estatuto = '';
       $sStyleReadInp_doc_estatuto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_estatuto']) && $this->nmgp_cmp_hidden['doc_estatuto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_estatuto" value="<?php echo $this->form_encode_input($doc_estatuto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_estatuto_line" id="hidden_field_data_doc_estatuto" style="<?php echo $sStyleHidden_doc_estatuto; ?>"> <span class="scFormLabelOddFormat css_doc_estatuto_label" style=""><span id="id_label_doc_estatuto"><?php echo $this->nm_new_label['doc_estatuto']; ?></span></span><br><input type="hidden" name="doc_estatuto" value="<?php echo $this->form_encode_input($doc_estatuto); ?>"><span id="id_ajax_label_doc_estatuto"><?php echo nl2br($doc_estatuto); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_estatuto']))
    {
        $this->nm_new_label['pdf_estatuto'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_estatuto = $this->pdf_estatuto;
   $sStyleHidden_pdf_estatuto = '';
   if (isset($this->nmgp_cmp_hidden['pdf_estatuto']) && $this->nmgp_cmp_hidden['pdf_estatuto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_estatuto']);
       $sStyleHidden_pdf_estatuto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_estatuto = 'display: none;';
   $sStyleReadInp_pdf_estatuto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_estatuto']) && $this->nmgp_cmp_readonly['pdf_estatuto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_estatuto']);
       $sStyleReadLab_pdf_estatuto = '';
       $sStyleReadInp_pdf_estatuto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_estatuto']) && $this->nmgp_cmp_hidden['pdf_estatuto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_estatuto" value="<?php echo $this->form_encode_input($pdf_estatuto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_estatuto_line" id="hidden_field_data_pdf_estatuto" style="<?php echo $sStyleHidden_pdf_estatuto; ?>"> <span class="scFormLabelOddFormat css_pdf_estatuto_label" style=""><span id="id_label_pdf_estatuto"><?php echo $this->nm_new_label['pdf_estatuto']; ?></span></span><br><span id="id_ajax_label_pdf_estatuto"><?php echo $pdf_estatuto?></span>
<input type="hidden" name="pdf_estatuto" value="<?php echo $this->form_encode_input($pdf_estatuto); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_estatuto_stat']))
    {
        $this->nm_new_label['doc_estatuto_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_estatuto_stat = $this->doc_estatuto_stat;
   $sStyleHidden_doc_estatuto_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_estatuto_stat']) && $this->nmgp_cmp_hidden['doc_estatuto_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_estatuto_stat']);
       $sStyleHidden_doc_estatuto_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_estatuto_stat = 'display: none;';
   $sStyleReadInp_doc_estatuto_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_estatuto_stat']) && $this->nmgp_cmp_readonly['doc_estatuto_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_estatuto_stat']);
       $sStyleReadLab_doc_estatuto_stat = '';
       $sStyleReadInp_doc_estatuto_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_estatuto_stat']) && $this->nmgp_cmp_hidden['doc_estatuto_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_estatuto_stat" value="<?php echo $this->form_encode_input($doc_estatuto_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_estatuto_stat_line" id="hidden_field_data_doc_estatuto_stat" style="<?php echo $sStyleHidden_doc_estatuto_stat; ?>"> <span class="scFormLabelOddFormat css_doc_estatuto_stat_label" style=""><span id="id_label_doc_estatuto_stat"><?php echo $this->nm_new_label['doc_estatuto_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_estatuto_stat"]) &&  $this->nmgp_cmp_readonly["doc_estatuto_stat"] == "on") { 

 if ("0" == $this->doc_estatuto_stat) { $doc_estatuto_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_estatuto_stat) { $doc_estatuto_stat_look = "Conferido";} 
 if ("2" == $this->doc_estatuto_stat) { $doc_estatuto_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_estatuto_stat" value="<?php echo $this->form_encode_input($doc_estatuto_stat) . "\">" . $doc_estatuto_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_estatuto_stat) { $doc_estatuto_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_estatuto_stat) { $doc_estatuto_stat_look = "Conferido";} 
 if ("2" == $this->doc_estatuto_stat) { $doc_estatuto_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_estatuto_stat"  class="css_doc_estatuto_stat_line" style="<?php echo $sStyleReadLab_doc_estatuto_stat; ?>"><?php echo $this->form_format_readonly("doc_estatuto_stat", $this->form_encode_input($doc_estatuto_stat_look)); ?></span><span id="id_read_off_doc_estatuto_stat" class="css_read_off_doc_estatuto_stat css_doc_estatuto_stat_line" style="<?php echo $sStyleReadInp_doc_estatuto_stat; ?>"><div id="idAjaxRadio_doc_estatuto_stat" style="display: inline-block"  class="css_doc_estatuto_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_estatuto_stat_line"><?php $tempOptionId = "id-opt-doc_estatuto_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_estatuto_stat sc-ui-radio-doc_estatuto_stat" type=radio name="doc_estatuto_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_estatuto_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_estatuto_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_estatuto_stat_line"><?php $tempOptionId = "id-opt-doc_estatuto_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_estatuto_stat sc-ui-radio-doc_estatuto_stat" type=radio name="doc_estatuto_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_estatuto_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_estatuto_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_estatuto_stat_line"><?php $tempOptionId = "id-opt-doc_estatuto_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_estatuto_stat sc-ui-radio-doc_estatuto_stat" type=radio name="doc_estatuto_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_estatuto_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_estatuto_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_cedula_identidade']))
    {
        $this->nm_new_label['doc_cedula_identidade'] = "<b>5.</b>Cédula Identidade";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_cedula_identidade = $this->doc_cedula_identidade;
   $sStyleHidden_doc_cedula_identidade = '';
   if (isset($this->nmgp_cmp_hidden['doc_cedula_identidade']) && $this->nmgp_cmp_hidden['doc_cedula_identidade'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_cedula_identidade']);
       $sStyleHidden_doc_cedula_identidade = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_cedula_identidade = 'display: none;';
   $sStyleReadInp_doc_cedula_identidade = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_cedula_identidade']) && $this->nmgp_cmp_readonly['doc_cedula_identidade'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_cedula_identidade']);
       $sStyleReadLab_doc_cedula_identidade = '';
       $sStyleReadInp_doc_cedula_identidade = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_cedula_identidade']) && $this->nmgp_cmp_hidden['doc_cedula_identidade'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_cedula_identidade" value="<?php echo $this->form_encode_input($doc_cedula_identidade) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_cedula_identidade_line" id="hidden_field_data_doc_cedula_identidade" style="<?php echo $sStyleHidden_doc_cedula_identidade; ?>"> <span class="scFormLabelOddFormat css_doc_cedula_identidade_label" style=""><span id="id_label_doc_cedula_identidade"><?php echo $this->nm_new_label['doc_cedula_identidade']; ?></span></span><br><input type="hidden" name="doc_cedula_identidade" value="<?php echo $this->form_encode_input($doc_cedula_identidade); ?>"><span id="id_ajax_label_doc_cedula_identidade"><?php echo nl2br($doc_cedula_identidade); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_identidade']))
    {
        $this->nm_new_label['pdf_identidade'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_identidade = $this->pdf_identidade;
   $sStyleHidden_pdf_identidade = '';
   if (isset($this->nmgp_cmp_hidden['pdf_identidade']) && $this->nmgp_cmp_hidden['pdf_identidade'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_identidade']);
       $sStyleHidden_pdf_identidade = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_identidade = 'display: none;';
   $sStyleReadInp_pdf_identidade = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_identidade']) && $this->nmgp_cmp_readonly['pdf_identidade'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_identidade']);
       $sStyleReadLab_pdf_identidade = '';
       $sStyleReadInp_pdf_identidade = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_identidade']) && $this->nmgp_cmp_hidden['pdf_identidade'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_identidade" value="<?php echo $this->form_encode_input($pdf_identidade) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_identidade_line" id="hidden_field_data_pdf_identidade" style="<?php echo $sStyleHidden_pdf_identidade; ?>"> <span class="scFormLabelOddFormat css_pdf_identidade_label" style=""><span id="id_label_pdf_identidade"><?php echo $this->nm_new_label['pdf_identidade']; ?></span></span><br><span id="id_ajax_label_pdf_identidade"><?php echo $pdf_identidade?></span>
<input type="hidden" name="pdf_identidade" value="<?php echo $this->form_encode_input($pdf_identidade); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_cedula_identidade_stat']))
    {
        $this->nm_new_label['doc_cedula_identidade_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_cedula_identidade_stat = $this->doc_cedula_identidade_stat;
   $sStyleHidden_doc_cedula_identidade_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_cedula_identidade_stat']) && $this->nmgp_cmp_hidden['doc_cedula_identidade_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_cedula_identidade_stat']);
       $sStyleHidden_doc_cedula_identidade_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_cedula_identidade_stat = 'display: none;';
   $sStyleReadInp_doc_cedula_identidade_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_cedula_identidade_stat']) && $this->nmgp_cmp_readonly['doc_cedula_identidade_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_cedula_identidade_stat']);
       $sStyleReadLab_doc_cedula_identidade_stat = '';
       $sStyleReadInp_doc_cedula_identidade_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_cedula_identidade_stat']) && $this->nmgp_cmp_hidden['doc_cedula_identidade_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_cedula_identidade_stat" value="<?php echo $this->form_encode_input($doc_cedula_identidade_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_cedula_identidade_stat_line" id="hidden_field_data_doc_cedula_identidade_stat" style="<?php echo $sStyleHidden_doc_cedula_identidade_stat; ?>"> <span class="scFormLabelOddFormat css_doc_cedula_identidade_stat_label" style=""><span id="id_label_doc_cedula_identidade_stat"><?php echo $this->nm_new_label['doc_cedula_identidade_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_cedula_identidade_stat"]) &&  $this->nmgp_cmp_readonly["doc_cedula_identidade_stat"] == "on") { 

 if ("0" == $this->doc_cedula_identidade_stat) { $doc_cedula_identidade_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_cedula_identidade_stat) { $doc_cedula_identidade_stat_look = "Conferido";} 
 if ("2" == $this->doc_cedula_identidade_stat) { $doc_cedula_identidade_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_cedula_identidade_stat" value="<?php echo $this->form_encode_input($doc_cedula_identidade_stat) . "\">" . $doc_cedula_identidade_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_cedula_identidade_stat) { $doc_cedula_identidade_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_cedula_identidade_stat) { $doc_cedula_identidade_stat_look = "Conferido";} 
 if ("2" == $this->doc_cedula_identidade_stat) { $doc_cedula_identidade_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_cedula_identidade_stat"  class="css_doc_cedula_identidade_stat_line" style="<?php echo $sStyleReadLab_doc_cedula_identidade_stat; ?>"><?php echo $this->form_format_readonly("doc_cedula_identidade_stat", $this->form_encode_input($doc_cedula_identidade_stat_look)); ?></span><span id="id_read_off_doc_cedula_identidade_stat" class="css_read_off_doc_cedula_identidade_stat css_doc_cedula_identidade_stat_line" style="<?php echo $sStyleReadInp_doc_cedula_identidade_stat; ?>"><div id="idAjaxRadio_doc_cedula_identidade_stat" style="display: inline-block"  class="css_doc_cedula_identidade_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_cedula_identidade_stat_line"><?php $tempOptionId = "id-opt-doc_cedula_identidade_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cedula_identidade_stat sc-ui-radio-doc_cedula_identidade_stat" type=radio name="doc_cedula_identidade_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cedula_identidade_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_cedula_identidade_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_cedula_identidade_stat_line"><?php $tempOptionId = "id-opt-doc_cedula_identidade_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cedula_identidade_stat sc-ui-radio-doc_cedula_identidade_stat" type=radio name="doc_cedula_identidade_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cedula_identidade_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_cedula_identidade_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_cedula_identidade_stat_line"><?php $tempOptionId = "id-opt-doc_cedula_identidade_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cedula_identidade_stat sc-ui-radio-doc_cedula_identidade_stat" type=radio name="doc_cedula_identidade_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cedula_identidade_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_cedula_identidade_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_cnpj']))
    {
        $this->nm_new_label['doc_cnpj'] = "<b>6.</b>CNPJ";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_cnpj = $this->doc_cnpj;
   $sStyleHidden_doc_cnpj = '';
   if (isset($this->nmgp_cmp_hidden['doc_cnpj']) && $this->nmgp_cmp_hidden['doc_cnpj'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_cnpj']);
       $sStyleHidden_doc_cnpj = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_cnpj = 'display: none;';
   $sStyleReadInp_doc_cnpj = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_cnpj']) && $this->nmgp_cmp_readonly['doc_cnpj'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_cnpj']);
       $sStyleReadLab_doc_cnpj = '';
       $sStyleReadInp_doc_cnpj = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_cnpj']) && $this->nmgp_cmp_hidden['doc_cnpj'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_cnpj" value="<?php echo $this->form_encode_input($doc_cnpj) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_cnpj_line" id="hidden_field_data_doc_cnpj" style="<?php echo $sStyleHidden_doc_cnpj; ?>"> <span class="scFormLabelOddFormat css_doc_cnpj_label" style=""><span id="id_label_doc_cnpj"><?php echo $this->nm_new_label['doc_cnpj']; ?></span></span><br><input type="hidden" name="doc_cnpj" value="<?php echo $this->form_encode_input($doc_cnpj); ?>"><span id="id_ajax_label_doc_cnpj"><?php echo nl2br($doc_cnpj); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_cnpj']))
    {
        $this->nm_new_label['pdf_cnpj'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_cnpj = $this->pdf_cnpj;
   $sStyleHidden_pdf_cnpj = '';
   if (isset($this->nmgp_cmp_hidden['pdf_cnpj']) && $this->nmgp_cmp_hidden['pdf_cnpj'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_cnpj']);
       $sStyleHidden_pdf_cnpj = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_cnpj = 'display: none;';
   $sStyleReadInp_pdf_cnpj = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_cnpj']) && $this->nmgp_cmp_readonly['pdf_cnpj'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_cnpj']);
       $sStyleReadLab_pdf_cnpj = '';
       $sStyleReadInp_pdf_cnpj = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_cnpj']) && $this->nmgp_cmp_hidden['pdf_cnpj'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_cnpj" value="<?php echo $this->form_encode_input($pdf_cnpj) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_cnpj_line" id="hidden_field_data_pdf_cnpj" style="<?php echo $sStyleHidden_pdf_cnpj; ?>"> <span class="scFormLabelOddFormat css_pdf_cnpj_label" style=""><span id="id_label_pdf_cnpj"><?php echo $this->nm_new_label['pdf_cnpj']; ?></span></span><br><span id="id_ajax_label_pdf_cnpj"><?php echo $pdf_cnpj?></span>
<input type="hidden" name="pdf_cnpj" value="<?php echo $this->form_encode_input($pdf_cnpj); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_cnpj_stat']))
    {
        $this->nm_new_label['doc_cnpj_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_cnpj_stat = $this->doc_cnpj_stat;
   $sStyleHidden_doc_cnpj_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_cnpj_stat']) && $this->nmgp_cmp_hidden['doc_cnpj_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_cnpj_stat']);
       $sStyleHidden_doc_cnpj_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_cnpj_stat = 'display: none;';
   $sStyleReadInp_doc_cnpj_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_cnpj_stat']) && $this->nmgp_cmp_readonly['doc_cnpj_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_cnpj_stat']);
       $sStyleReadLab_doc_cnpj_stat = '';
       $sStyleReadInp_doc_cnpj_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_cnpj_stat']) && $this->nmgp_cmp_hidden['doc_cnpj_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_cnpj_stat" value="<?php echo $this->form_encode_input($doc_cnpj_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_cnpj_stat_line" id="hidden_field_data_doc_cnpj_stat" style="<?php echo $sStyleHidden_doc_cnpj_stat; ?>"> <span class="scFormLabelOddFormat css_doc_cnpj_stat_label" style=""><span id="id_label_doc_cnpj_stat"><?php echo $this->nm_new_label['doc_cnpj_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_cnpj_stat"]) &&  $this->nmgp_cmp_readonly["doc_cnpj_stat"] == "on") { 

 if ("0" == $this->doc_cnpj_stat) { $doc_cnpj_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_cnpj_stat) { $doc_cnpj_stat_look = "Conferido";} 
 if ("2" == $this->doc_cnpj_stat) { $doc_cnpj_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_cnpj_stat" value="<?php echo $this->form_encode_input($doc_cnpj_stat) . "\">" . $doc_cnpj_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_cnpj_stat) { $doc_cnpj_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_cnpj_stat) { $doc_cnpj_stat_look = "Conferido";} 
 if ("2" == $this->doc_cnpj_stat) { $doc_cnpj_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_cnpj_stat"  class="css_doc_cnpj_stat_line" style="<?php echo $sStyleReadLab_doc_cnpj_stat; ?>"><?php echo $this->form_format_readonly("doc_cnpj_stat", $this->form_encode_input($doc_cnpj_stat_look)); ?></span><span id="id_read_off_doc_cnpj_stat" class="css_read_off_doc_cnpj_stat css_doc_cnpj_stat_line" style="<?php echo $sStyleReadInp_doc_cnpj_stat; ?>"><div id="idAjaxRadio_doc_cnpj_stat" style="display: inline-block"  class="css_doc_cnpj_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_cnpj_stat_line"><?php $tempOptionId = "id-opt-doc_cnpj_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cnpj_stat sc-ui-radio-doc_cnpj_stat" type=radio name="doc_cnpj_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cnpj_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_cnpj_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_cnpj_stat_line"><?php $tempOptionId = "id-opt-doc_cnpj_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cnpj_stat sc-ui-radio-doc_cnpj_stat" type=radio name="doc_cnpj_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cnpj_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_cnpj_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_cnpj_stat_line"><?php $tempOptionId = "id-opt-doc_cnpj_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cnpj_stat sc-ui-radio-doc_cnpj_stat" type=radio name="doc_cnpj_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cnpj_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_cnpj_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_endereco']))
    {
        $this->nm_new_label['doc_endereco'] = "<b>7.</b>Endereço";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_endereco = $this->doc_endereco;
   $sStyleHidden_doc_endereco = '';
   if (isset($this->nmgp_cmp_hidden['doc_endereco']) && $this->nmgp_cmp_hidden['doc_endereco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_endereco']);
       $sStyleHidden_doc_endereco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_endereco = 'display: none;';
   $sStyleReadInp_doc_endereco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_endereco']) && $this->nmgp_cmp_readonly['doc_endereco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_endereco']);
       $sStyleReadLab_doc_endereco = '';
       $sStyleReadInp_doc_endereco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_endereco']) && $this->nmgp_cmp_hidden['doc_endereco'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_endereco" value="<?php echo $this->form_encode_input($doc_endereco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_endereco_line" id="hidden_field_data_doc_endereco" style="<?php echo $sStyleHidden_doc_endereco; ?>"> <span class="scFormLabelOddFormat css_doc_endereco_label" style=""><span id="id_label_doc_endereco"><?php echo $this->nm_new_label['doc_endereco']; ?></span></span><br><input type="hidden" name="doc_endereco" value="<?php echo $this->form_encode_input($doc_endereco); ?>"><span id="id_ajax_label_doc_endereco"><?php echo nl2br($doc_endereco); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_endereco']))
    {
        $this->nm_new_label['pdf_endereco'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_endereco = $this->pdf_endereco;
   $sStyleHidden_pdf_endereco = '';
   if (isset($this->nmgp_cmp_hidden['pdf_endereco']) && $this->nmgp_cmp_hidden['pdf_endereco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_endereco']);
       $sStyleHidden_pdf_endereco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_endereco = 'display: none;';
   $sStyleReadInp_pdf_endereco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_endereco']) && $this->nmgp_cmp_readonly['pdf_endereco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_endereco']);
       $sStyleReadLab_pdf_endereco = '';
       $sStyleReadInp_pdf_endereco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_endereco']) && $this->nmgp_cmp_hidden['pdf_endereco'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_endereco" value="<?php echo $this->form_encode_input($pdf_endereco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_endereco_line" id="hidden_field_data_pdf_endereco" style="<?php echo $sStyleHidden_pdf_endereco; ?>"> <span class="scFormLabelOddFormat css_pdf_endereco_label" style=""><span id="id_label_pdf_endereco"><?php echo $this->nm_new_label['pdf_endereco']; ?></span></span><br><span id="id_ajax_label_pdf_endereco"><?php echo $pdf_endereco?></span>
<input type="hidden" name="pdf_endereco" value="<?php echo $this->form_encode_input($pdf_endereco); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_endereco_stat']))
    {
        $this->nm_new_label['doc_endereco_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_endereco_stat = $this->doc_endereco_stat;
   $sStyleHidden_doc_endereco_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_endereco_stat']) && $this->nmgp_cmp_hidden['doc_endereco_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_endereco_stat']);
       $sStyleHidden_doc_endereco_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_endereco_stat = 'display: none;';
   $sStyleReadInp_doc_endereco_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_endereco_stat']) && $this->nmgp_cmp_readonly['doc_endereco_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_endereco_stat']);
       $sStyleReadLab_doc_endereco_stat = '';
       $sStyleReadInp_doc_endereco_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_endereco_stat']) && $this->nmgp_cmp_hidden['doc_endereco_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_endereco_stat" value="<?php echo $this->form_encode_input($doc_endereco_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_endereco_stat_line" id="hidden_field_data_doc_endereco_stat" style="<?php echo $sStyleHidden_doc_endereco_stat; ?>"> <span class="scFormLabelOddFormat css_doc_endereco_stat_label" style=""><span id="id_label_doc_endereco_stat"><?php echo $this->nm_new_label['doc_endereco_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_endereco_stat"]) &&  $this->nmgp_cmp_readonly["doc_endereco_stat"] == "on") { 

 if ("0" == $this->doc_endereco_stat) { $doc_endereco_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_endereco_stat) { $doc_endereco_stat_look = "Conferido";} 
 if ("2" == $this->doc_endereco_stat) { $doc_endereco_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_endereco_stat" value="<?php echo $this->form_encode_input($doc_endereco_stat) . "\">" . $doc_endereco_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_endereco_stat) { $doc_endereco_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_endereco_stat) { $doc_endereco_stat_look = "Conferido";} 
 if ("2" == $this->doc_endereco_stat) { $doc_endereco_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_endereco_stat"  class="css_doc_endereco_stat_line" style="<?php echo $sStyleReadLab_doc_endereco_stat; ?>"><?php echo $this->form_format_readonly("doc_endereco_stat", $this->form_encode_input($doc_endereco_stat_look)); ?></span><span id="id_read_off_doc_endereco_stat" class="css_read_off_doc_endereco_stat css_doc_endereco_stat_line" style="<?php echo $sStyleReadInp_doc_endereco_stat; ?>"><div id="idAjaxRadio_doc_endereco_stat" style="display: inline-block"  class="css_doc_endereco_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_endereco_stat_line"><?php $tempOptionId = "id-opt-doc_endereco_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_endereco_stat sc-ui-radio-doc_endereco_stat" type=radio name="doc_endereco_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_endereco_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_endereco_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_endereco_stat_line"><?php $tempOptionId = "id-opt-doc_endereco_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_endereco_stat sc-ui-radio-doc_endereco_stat" type=radio name="doc_endereco_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_endereco_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_endereco_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_endereco_stat_line"><?php $tempOptionId = "id-opt-doc_endereco_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_endereco_stat sc-ui-radio-doc_endereco_stat" type=radio name="doc_endereco_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_endereco_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_endereco_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_ramo_atividade']))
    {
        $this->nm_new_label['doc_ramo_atividade'] = "<b>8.</b>Ramo Atividade";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_ramo_atividade = $this->doc_ramo_atividade;
   $sStyleHidden_doc_ramo_atividade = '';
   if (isset($this->nmgp_cmp_hidden['doc_ramo_atividade']) && $this->nmgp_cmp_hidden['doc_ramo_atividade'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_ramo_atividade']);
       $sStyleHidden_doc_ramo_atividade = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_ramo_atividade = 'display: none;';
   $sStyleReadInp_doc_ramo_atividade = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_ramo_atividade']) && $this->nmgp_cmp_readonly['doc_ramo_atividade'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_ramo_atividade']);
       $sStyleReadLab_doc_ramo_atividade = '';
       $sStyleReadInp_doc_ramo_atividade = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_ramo_atividade']) && $this->nmgp_cmp_hidden['doc_ramo_atividade'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_ramo_atividade" value="<?php echo $this->form_encode_input($doc_ramo_atividade) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_ramo_atividade_line" id="hidden_field_data_doc_ramo_atividade" style="<?php echo $sStyleHidden_doc_ramo_atividade; ?>"> <span class="scFormLabelOddFormat css_doc_ramo_atividade_label" style=""><span id="id_label_doc_ramo_atividade"><?php echo $this->nm_new_label['doc_ramo_atividade']; ?></span></span><br><input type="hidden" name="doc_ramo_atividade" value="<?php echo $this->form_encode_input($doc_ramo_atividade); ?>"><span id="id_ajax_label_doc_ramo_atividade"><?php echo nl2br($doc_ramo_atividade); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_ramo']))
    {
        $this->nm_new_label['pdf_ramo'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_ramo = $this->pdf_ramo;
   $sStyleHidden_pdf_ramo = '';
   if (isset($this->nmgp_cmp_hidden['pdf_ramo']) && $this->nmgp_cmp_hidden['pdf_ramo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_ramo']);
       $sStyleHidden_pdf_ramo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_ramo = 'display: none;';
   $sStyleReadInp_pdf_ramo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_ramo']) && $this->nmgp_cmp_readonly['pdf_ramo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_ramo']);
       $sStyleReadLab_pdf_ramo = '';
       $sStyleReadInp_pdf_ramo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_ramo']) && $this->nmgp_cmp_hidden['pdf_ramo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_ramo" value="<?php echo $this->form_encode_input($pdf_ramo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_ramo_line" id="hidden_field_data_pdf_ramo" style="<?php echo $sStyleHidden_pdf_ramo; ?>"> <span class="scFormLabelOddFormat css_pdf_ramo_label" style=""><span id="id_label_pdf_ramo"><?php echo $this->nm_new_label['pdf_ramo']; ?></span></span><br><span id="id_ajax_label_pdf_ramo"><?php echo $pdf_ramo?></span>
<input type="hidden" name="pdf_ramo" value="<?php echo $this->form_encode_input($pdf_ramo); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_ramo_atividade_stat']))
    {
        $this->nm_new_label['doc_ramo_atividade_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_ramo_atividade_stat = $this->doc_ramo_atividade_stat;
   $sStyleHidden_doc_ramo_atividade_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_ramo_atividade_stat']) && $this->nmgp_cmp_hidden['doc_ramo_atividade_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_ramo_atividade_stat']);
       $sStyleHidden_doc_ramo_atividade_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_ramo_atividade_stat = 'display: none;';
   $sStyleReadInp_doc_ramo_atividade_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_ramo_atividade_stat']) && $this->nmgp_cmp_readonly['doc_ramo_atividade_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_ramo_atividade_stat']);
       $sStyleReadLab_doc_ramo_atividade_stat = '';
       $sStyleReadInp_doc_ramo_atividade_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_ramo_atividade_stat']) && $this->nmgp_cmp_hidden['doc_ramo_atividade_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_ramo_atividade_stat" value="<?php echo $this->form_encode_input($doc_ramo_atividade_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_ramo_atividade_stat_line" id="hidden_field_data_doc_ramo_atividade_stat" style="<?php echo $sStyleHidden_doc_ramo_atividade_stat; ?>"> <span class="scFormLabelOddFormat css_doc_ramo_atividade_stat_label" style=""><span id="id_label_doc_ramo_atividade_stat"><?php echo $this->nm_new_label['doc_ramo_atividade_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_ramo_atividade_stat"]) &&  $this->nmgp_cmp_readonly["doc_ramo_atividade_stat"] == "on") { 

 if ("0" == $this->doc_ramo_atividade_stat) { $doc_ramo_atividade_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_ramo_atividade_stat) { $doc_ramo_atividade_stat_look = "Conferido";} 
 if ("2" == $this->doc_ramo_atividade_stat) { $doc_ramo_atividade_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_ramo_atividade_stat" value="<?php echo $this->form_encode_input($doc_ramo_atividade_stat) . "\">" . $doc_ramo_atividade_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_ramo_atividade_stat) { $doc_ramo_atividade_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_ramo_atividade_stat) { $doc_ramo_atividade_stat_look = "Conferido";} 
 if ("2" == $this->doc_ramo_atividade_stat) { $doc_ramo_atividade_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_ramo_atividade_stat"  class="css_doc_ramo_atividade_stat_line" style="<?php echo $sStyleReadLab_doc_ramo_atividade_stat; ?>"><?php echo $this->form_format_readonly("doc_ramo_atividade_stat", $this->form_encode_input($doc_ramo_atividade_stat_look)); ?></span><span id="id_read_off_doc_ramo_atividade_stat" class="css_read_off_doc_ramo_atividade_stat css_doc_ramo_atividade_stat_line" style="<?php echo $sStyleReadInp_doc_ramo_atividade_stat; ?>"><div id="idAjaxRadio_doc_ramo_atividade_stat" style="display: inline-block"  class="css_doc_ramo_atividade_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_ramo_atividade_stat_line"><?php $tempOptionId = "id-opt-doc_ramo_atividade_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_ramo_atividade_stat sc-ui-radio-doc_ramo_atividade_stat" type=radio name="doc_ramo_atividade_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_ramo_atividade_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_ramo_atividade_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_ramo_atividade_stat_line"><?php $tempOptionId = "id-opt-doc_ramo_atividade_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_ramo_atividade_stat sc-ui-radio-doc_ramo_atividade_stat" type=radio name="doc_ramo_atividade_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_ramo_atividade_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_ramo_atividade_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_ramo_atividade_stat_line"><?php $tempOptionId = "id-opt-doc_ramo_atividade_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_ramo_atividade_stat sc-ui-radio-doc_ramo_atividade_stat" type=radio name="doc_ramo_atividade_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_ramo_atividade_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_ramo_atividade_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_licenca_ambiental']))
    {
        $this->nm_new_label['doc_licenca_ambiental'] = "<b>9.</b>Licença Ambiental";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_licenca_ambiental = $this->doc_licenca_ambiental;
   $sStyleHidden_doc_licenca_ambiental = '';
   if (isset($this->nmgp_cmp_hidden['doc_licenca_ambiental']) && $this->nmgp_cmp_hidden['doc_licenca_ambiental'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_licenca_ambiental']);
       $sStyleHidden_doc_licenca_ambiental = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_licenca_ambiental = 'display: none;';
   $sStyleReadInp_doc_licenca_ambiental = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_licenca_ambiental']) && $this->nmgp_cmp_readonly['doc_licenca_ambiental'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_licenca_ambiental']);
       $sStyleReadLab_doc_licenca_ambiental = '';
       $sStyleReadInp_doc_licenca_ambiental = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_licenca_ambiental']) && $this->nmgp_cmp_hidden['doc_licenca_ambiental'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_licenca_ambiental" value="<?php echo $this->form_encode_input($doc_licenca_ambiental) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_licenca_ambiental_line" id="hidden_field_data_doc_licenca_ambiental" style="<?php echo $sStyleHidden_doc_licenca_ambiental; ?>"> <span class="scFormLabelOddFormat css_doc_licenca_ambiental_label" style=""><span id="id_label_doc_licenca_ambiental"><?php echo $this->nm_new_label['doc_licenca_ambiental']; ?></span></span><br><input type="hidden" name="doc_licenca_ambiental" value="<?php echo $this->form_encode_input($doc_licenca_ambiental); ?>"><span id="id_ajax_label_doc_licenca_ambiental"><?php echo nl2br($doc_licenca_ambiental); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_licenca_ambiental']))
    {
        $this->nm_new_label['pdf_licenca_ambiental'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_licenca_ambiental = $this->pdf_licenca_ambiental;
   $sStyleHidden_pdf_licenca_ambiental = '';
   if (isset($this->nmgp_cmp_hidden['pdf_licenca_ambiental']) && $this->nmgp_cmp_hidden['pdf_licenca_ambiental'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_licenca_ambiental']);
       $sStyleHidden_pdf_licenca_ambiental = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_licenca_ambiental = 'display: none;';
   $sStyleReadInp_pdf_licenca_ambiental = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_licenca_ambiental']) && $this->nmgp_cmp_readonly['pdf_licenca_ambiental'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_licenca_ambiental']);
       $sStyleReadLab_pdf_licenca_ambiental = '';
       $sStyleReadInp_pdf_licenca_ambiental = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_licenca_ambiental']) && $this->nmgp_cmp_hidden['pdf_licenca_ambiental'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_licenca_ambiental" value="<?php echo $this->form_encode_input($pdf_licenca_ambiental) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_licenca_ambiental_line" id="hidden_field_data_pdf_licenca_ambiental" style="<?php echo $sStyleHidden_pdf_licenca_ambiental; ?>"> <span class="scFormLabelOddFormat css_pdf_licenca_ambiental_label" style=""><span id="id_label_pdf_licenca_ambiental"><?php echo $this->nm_new_label['pdf_licenca_ambiental']; ?></span></span><br><span id="id_ajax_label_pdf_licenca_ambiental"><?php echo $pdf_licenca_ambiental?></span>
<input type="hidden" name="pdf_licenca_ambiental" value="<?php echo $this->form_encode_input($pdf_licenca_ambiental); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_licenca_ambiental_stat']))
    {
        $this->nm_new_label['doc_licenca_ambiental_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_licenca_ambiental_stat = $this->doc_licenca_ambiental_stat;
   $sStyleHidden_doc_licenca_ambiental_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_licenca_ambiental_stat']) && $this->nmgp_cmp_hidden['doc_licenca_ambiental_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_licenca_ambiental_stat']);
       $sStyleHidden_doc_licenca_ambiental_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_licenca_ambiental_stat = 'display: none;';
   $sStyleReadInp_doc_licenca_ambiental_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_licenca_ambiental_stat']) && $this->nmgp_cmp_readonly['doc_licenca_ambiental_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_licenca_ambiental_stat']);
       $sStyleReadLab_doc_licenca_ambiental_stat = '';
       $sStyleReadInp_doc_licenca_ambiental_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_licenca_ambiental_stat']) && $this->nmgp_cmp_hidden['doc_licenca_ambiental_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_licenca_ambiental_stat" value="<?php echo $this->form_encode_input($doc_licenca_ambiental_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_licenca_ambiental_stat_line" id="hidden_field_data_doc_licenca_ambiental_stat" style="<?php echo $sStyleHidden_doc_licenca_ambiental_stat; ?>"> <span class="scFormLabelOddFormat css_doc_licenca_ambiental_stat_label" style=""><span id="id_label_doc_licenca_ambiental_stat"><?php echo $this->nm_new_label['doc_licenca_ambiental_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_licenca_ambiental_stat"]) &&  $this->nmgp_cmp_readonly["doc_licenca_ambiental_stat"] == "on") { 

 if ("0" == $this->doc_licenca_ambiental_stat) { $doc_licenca_ambiental_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_licenca_ambiental_stat) { $doc_licenca_ambiental_stat_look = "Conferido";} 
 if ("2" == $this->doc_licenca_ambiental_stat) { $doc_licenca_ambiental_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_licenca_ambiental_stat" value="<?php echo $this->form_encode_input($doc_licenca_ambiental_stat) . "\">" . $doc_licenca_ambiental_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_licenca_ambiental_stat) { $doc_licenca_ambiental_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_licenca_ambiental_stat) { $doc_licenca_ambiental_stat_look = "Conferido";} 
 if ("2" == $this->doc_licenca_ambiental_stat) { $doc_licenca_ambiental_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_licenca_ambiental_stat"  class="css_doc_licenca_ambiental_stat_line" style="<?php echo $sStyleReadLab_doc_licenca_ambiental_stat; ?>"><?php echo $this->form_format_readonly("doc_licenca_ambiental_stat", $this->form_encode_input($doc_licenca_ambiental_stat_look)); ?></span><span id="id_read_off_doc_licenca_ambiental_stat" class="css_read_off_doc_licenca_ambiental_stat css_doc_licenca_ambiental_stat_line" style="<?php echo $sStyleReadInp_doc_licenca_ambiental_stat; ?>"><div id="idAjaxRadio_doc_licenca_ambiental_stat" style="display: inline-block"  class="css_doc_licenca_ambiental_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_licenca_ambiental_stat_line"><?php $tempOptionId = "id-opt-doc_licenca_ambiental_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_licenca_ambiental_stat sc-ui-radio-doc_licenca_ambiental_stat" type=radio name="doc_licenca_ambiental_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_licenca_ambiental_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_licenca_ambiental_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_licenca_ambiental_stat_line"><?php $tempOptionId = "id-opt-doc_licenca_ambiental_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_licenca_ambiental_stat sc-ui-radio-doc_licenca_ambiental_stat" type=radio name="doc_licenca_ambiental_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_licenca_ambiental_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_licenca_ambiental_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_licenca_ambiental_stat_line"><?php $tempOptionId = "id-opt-doc_licenca_ambiental_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_licenca_ambiental_stat sc-ui-radio-doc_licenca_ambiental_stat" type=radio name="doc_licenca_ambiental_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_licenca_ambiental_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_licenca_ambiental_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_falencia']))
    {
        $this->nm_new_label['doc_falencia'] = "<b>10.</b>Falência";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_falencia = $this->doc_falencia;
   $sStyleHidden_doc_falencia = '';
   if (isset($this->nmgp_cmp_hidden['doc_falencia']) && $this->nmgp_cmp_hidden['doc_falencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_falencia']);
       $sStyleHidden_doc_falencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_falencia = 'display: none;';
   $sStyleReadInp_doc_falencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_falencia']) && $this->nmgp_cmp_readonly['doc_falencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_falencia']);
       $sStyleReadLab_doc_falencia = '';
       $sStyleReadInp_doc_falencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_falencia']) && $this->nmgp_cmp_hidden['doc_falencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_falencia" value="<?php echo $this->form_encode_input($doc_falencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_falencia_line" id="hidden_field_data_doc_falencia" style="<?php echo $sStyleHidden_doc_falencia; ?>"> <span class="scFormLabelOddFormat css_doc_falencia_label" style=""><span id="id_label_doc_falencia"><?php echo $this->nm_new_label['doc_falencia']; ?></span></span><br><input type="hidden" name="doc_falencia" value="<?php echo $this->form_encode_input($doc_falencia); ?>"><span id="id_ajax_label_doc_falencia"><?php echo nl2br($doc_falencia); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_falencia']))
    {
        $this->nm_new_label['pdf_falencia'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_falencia = $this->pdf_falencia;
   $sStyleHidden_pdf_falencia = '';
   if (isset($this->nmgp_cmp_hidden['pdf_falencia']) && $this->nmgp_cmp_hidden['pdf_falencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_falencia']);
       $sStyleHidden_pdf_falencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_falencia = 'display: none;';
   $sStyleReadInp_pdf_falencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_falencia']) && $this->nmgp_cmp_readonly['pdf_falencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_falencia']);
       $sStyleReadLab_pdf_falencia = '';
       $sStyleReadInp_pdf_falencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_falencia']) && $this->nmgp_cmp_hidden['pdf_falencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_falencia" value="<?php echo $this->form_encode_input($pdf_falencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_falencia_line" id="hidden_field_data_pdf_falencia" style="<?php echo $sStyleHidden_pdf_falencia; ?>"> <span class="scFormLabelOddFormat css_pdf_falencia_label" style=""><span id="id_label_pdf_falencia"><?php echo $this->nm_new_label['pdf_falencia']; ?></span></span><br><span id="id_ajax_label_pdf_falencia"><?php echo $pdf_falencia?></span>
<input type="hidden" name="pdf_falencia" value="<?php echo $this->form_encode_input($pdf_falencia); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_falencia_stat']))
    {
        $this->nm_new_label['doc_falencia_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_falencia_stat = $this->doc_falencia_stat;
   $sStyleHidden_doc_falencia_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_falencia_stat']) && $this->nmgp_cmp_hidden['doc_falencia_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_falencia_stat']);
       $sStyleHidden_doc_falencia_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_falencia_stat = 'display: none;';
   $sStyleReadInp_doc_falencia_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_falencia_stat']) && $this->nmgp_cmp_readonly['doc_falencia_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_falencia_stat']);
       $sStyleReadLab_doc_falencia_stat = '';
       $sStyleReadInp_doc_falencia_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_falencia_stat']) && $this->nmgp_cmp_hidden['doc_falencia_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_falencia_stat" value="<?php echo $this->form_encode_input($doc_falencia_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_falencia_stat_line" id="hidden_field_data_doc_falencia_stat" style="<?php echo $sStyleHidden_doc_falencia_stat; ?>"> <span class="scFormLabelOddFormat css_doc_falencia_stat_label" style=""><span id="id_label_doc_falencia_stat"><?php echo $this->nm_new_label['doc_falencia_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_falencia_stat"]) &&  $this->nmgp_cmp_readonly["doc_falencia_stat"] == "on") { 

 if ("0" == $this->doc_falencia_stat) { $doc_falencia_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_falencia_stat) { $doc_falencia_stat_look = "Conferido";} 
 if ("2" == $this->doc_falencia_stat) { $doc_falencia_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_falencia_stat" value="<?php echo $this->form_encode_input($doc_falencia_stat) . "\">" . $doc_falencia_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_falencia_stat) { $doc_falencia_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_falencia_stat) { $doc_falencia_stat_look = "Conferido";} 
 if ("2" == $this->doc_falencia_stat) { $doc_falencia_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_falencia_stat"  class="css_doc_falencia_stat_line" style="<?php echo $sStyleReadLab_doc_falencia_stat; ?>"><?php echo $this->form_format_readonly("doc_falencia_stat", $this->form_encode_input($doc_falencia_stat_look)); ?></span><span id="id_read_off_doc_falencia_stat" class="css_read_off_doc_falencia_stat css_doc_falencia_stat_line" style="<?php echo $sStyleReadInp_doc_falencia_stat; ?>"><div id="idAjaxRadio_doc_falencia_stat" style="display: inline-block"  class="css_doc_falencia_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_falencia_stat_line"><?php $tempOptionId = "id-opt-doc_falencia_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_falencia_stat sc-ui-radio-doc_falencia_stat" type=radio name="doc_falencia_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_falencia_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_falencia_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_falencia_stat_line"><?php $tempOptionId = "id-opt-doc_falencia_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_falencia_stat sc-ui-radio-doc_falencia_stat" type=radio name="doc_falencia_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_falencia_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_falencia_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_falencia_stat_line"><?php $tempOptionId = "id-opt-doc_falencia_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_falencia_stat sc-ui-radio-doc_falencia_stat" type=radio name="doc_falencia_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_falencia_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_falencia_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_crf_fgts']))
    {
        $this->nm_new_label['doc_crf_fgts'] = "<b>11.</b>CRF FGTS";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_crf_fgts = $this->doc_crf_fgts;
   $sStyleHidden_doc_crf_fgts = '';
   if (isset($this->nmgp_cmp_hidden['doc_crf_fgts']) && $this->nmgp_cmp_hidden['doc_crf_fgts'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_crf_fgts']);
       $sStyleHidden_doc_crf_fgts = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_crf_fgts = 'display: none;';
   $sStyleReadInp_doc_crf_fgts = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_crf_fgts']) && $this->nmgp_cmp_readonly['doc_crf_fgts'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_crf_fgts']);
       $sStyleReadLab_doc_crf_fgts = '';
       $sStyleReadInp_doc_crf_fgts = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_crf_fgts']) && $this->nmgp_cmp_hidden['doc_crf_fgts'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_crf_fgts" value="<?php echo $this->form_encode_input($doc_crf_fgts) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_crf_fgts_line" id="hidden_field_data_doc_crf_fgts" style="<?php echo $sStyleHidden_doc_crf_fgts; ?>"> <span class="scFormLabelOddFormat css_doc_crf_fgts_label" style=""><span id="id_label_doc_crf_fgts"><?php echo $this->nm_new_label['doc_crf_fgts']; ?></span></span><br><input type="hidden" name="doc_crf_fgts" value="<?php echo $this->form_encode_input($doc_crf_fgts); ?>"><span id="id_ajax_label_doc_crf_fgts"><?php echo nl2br($doc_crf_fgts); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_crf_fgts']))
    {
        $this->nm_new_label['pdf_crf_fgts'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_crf_fgts = $this->pdf_crf_fgts;
   $sStyleHidden_pdf_crf_fgts = '';
   if (isset($this->nmgp_cmp_hidden['pdf_crf_fgts']) && $this->nmgp_cmp_hidden['pdf_crf_fgts'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_crf_fgts']);
       $sStyleHidden_pdf_crf_fgts = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_crf_fgts = 'display: none;';
   $sStyleReadInp_pdf_crf_fgts = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_crf_fgts']) && $this->nmgp_cmp_readonly['pdf_crf_fgts'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_crf_fgts']);
       $sStyleReadLab_pdf_crf_fgts = '';
       $sStyleReadInp_pdf_crf_fgts = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_crf_fgts']) && $this->nmgp_cmp_hidden['pdf_crf_fgts'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_crf_fgts" value="<?php echo $this->form_encode_input($pdf_crf_fgts) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_crf_fgts_line" id="hidden_field_data_pdf_crf_fgts" style="<?php echo $sStyleHidden_pdf_crf_fgts; ?>"> <span class="scFormLabelOddFormat css_pdf_crf_fgts_label" style=""><span id="id_label_pdf_crf_fgts"><?php echo $this->nm_new_label['pdf_crf_fgts']; ?></span></span><br><span id="id_ajax_label_pdf_crf_fgts"><?php echo $pdf_crf_fgts?></span>
<input type="hidden" name="pdf_crf_fgts" value="<?php echo $this->form_encode_input($pdf_crf_fgts); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_crf_fgts_stat']))
    {
        $this->nm_new_label['doc_crf_fgts_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_crf_fgts_stat = $this->doc_crf_fgts_stat;
   $sStyleHidden_doc_crf_fgts_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_crf_fgts_stat']) && $this->nmgp_cmp_hidden['doc_crf_fgts_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_crf_fgts_stat']);
       $sStyleHidden_doc_crf_fgts_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_crf_fgts_stat = 'display: none;';
   $sStyleReadInp_doc_crf_fgts_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_crf_fgts_stat']) && $this->nmgp_cmp_readonly['doc_crf_fgts_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_crf_fgts_stat']);
       $sStyleReadLab_doc_crf_fgts_stat = '';
       $sStyleReadInp_doc_crf_fgts_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_crf_fgts_stat']) && $this->nmgp_cmp_hidden['doc_crf_fgts_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_crf_fgts_stat" value="<?php echo $this->form_encode_input($doc_crf_fgts_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_crf_fgts_stat_line" id="hidden_field_data_doc_crf_fgts_stat" style="<?php echo $sStyleHidden_doc_crf_fgts_stat; ?>"> <span class="scFormLabelOddFormat css_doc_crf_fgts_stat_label" style=""><span id="id_label_doc_crf_fgts_stat"><?php echo $this->nm_new_label['doc_crf_fgts_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_crf_fgts_stat"]) &&  $this->nmgp_cmp_readonly["doc_crf_fgts_stat"] == "on") { 

 if ("0" == $this->doc_crf_fgts_stat) { $doc_crf_fgts_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_crf_fgts_stat) { $doc_crf_fgts_stat_look = "Conferido";} 
 if ("2" == $this->doc_crf_fgts_stat) { $doc_crf_fgts_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_crf_fgts_stat" value="<?php echo $this->form_encode_input($doc_crf_fgts_stat) . "\">" . $doc_crf_fgts_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_crf_fgts_stat) { $doc_crf_fgts_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_crf_fgts_stat) { $doc_crf_fgts_stat_look = "Conferido";} 
 if ("2" == $this->doc_crf_fgts_stat) { $doc_crf_fgts_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_crf_fgts_stat"  class="css_doc_crf_fgts_stat_line" style="<?php echo $sStyleReadLab_doc_crf_fgts_stat; ?>"><?php echo $this->form_format_readonly("doc_crf_fgts_stat", $this->form_encode_input($doc_crf_fgts_stat_look)); ?></span><span id="id_read_off_doc_crf_fgts_stat" class="css_read_off_doc_crf_fgts_stat css_doc_crf_fgts_stat_line" style="<?php echo $sStyleReadInp_doc_crf_fgts_stat; ?>"><div id="idAjaxRadio_doc_crf_fgts_stat" style="display: inline-block"  class="css_doc_crf_fgts_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_crf_fgts_stat_line"><?php $tempOptionId = "id-opt-doc_crf_fgts_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_crf_fgts_stat sc-ui-radio-doc_crf_fgts_stat" type=radio name="doc_crf_fgts_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_crf_fgts_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_crf_fgts_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_crf_fgts_stat_line"><?php $tempOptionId = "id-opt-doc_crf_fgts_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_crf_fgts_stat sc-ui-radio-doc_crf_fgts_stat" type=radio name="doc_crf_fgts_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_crf_fgts_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_crf_fgts_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_crf_fgts_stat_line"><?php $tempOptionId = "id-opt-doc_crf_fgts_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_crf_fgts_stat sc-ui-radio-doc_crf_fgts_stat" type=radio name="doc_crf_fgts_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_crf_fgts_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_crf_fgts_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_cndt']))
    {
        $this->nm_new_label['doc_cndt'] = "<b>12.</b>CNDT";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_cndt = $this->doc_cndt;
   $sStyleHidden_doc_cndt = '';
   if (isset($this->nmgp_cmp_hidden['doc_cndt']) && $this->nmgp_cmp_hidden['doc_cndt'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_cndt']);
       $sStyleHidden_doc_cndt = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_cndt = 'display: none;';
   $sStyleReadInp_doc_cndt = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_cndt']) && $this->nmgp_cmp_readonly['doc_cndt'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_cndt']);
       $sStyleReadLab_doc_cndt = '';
       $sStyleReadInp_doc_cndt = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_cndt']) && $this->nmgp_cmp_hidden['doc_cndt'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_cndt" value="<?php echo $this->form_encode_input($doc_cndt) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_cndt_line" id="hidden_field_data_doc_cndt" style="<?php echo $sStyleHidden_doc_cndt; ?>"> <span class="scFormLabelOddFormat css_doc_cndt_label" style=""><span id="id_label_doc_cndt"><?php echo $this->nm_new_label['doc_cndt']; ?></span></span><br><input type="hidden" name="doc_cndt" value="<?php echo $this->form_encode_input($doc_cndt); ?>"><span id="id_ajax_label_doc_cndt"><?php echo nl2br($doc_cndt); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_cndt']))
    {
        $this->nm_new_label['pdf_cndt'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_cndt = $this->pdf_cndt;
   $sStyleHidden_pdf_cndt = '';
   if (isset($this->nmgp_cmp_hidden['pdf_cndt']) && $this->nmgp_cmp_hidden['pdf_cndt'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_cndt']);
       $sStyleHidden_pdf_cndt = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_cndt = 'display: none;';
   $sStyleReadInp_pdf_cndt = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_cndt']) && $this->nmgp_cmp_readonly['pdf_cndt'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_cndt']);
       $sStyleReadLab_pdf_cndt = '';
       $sStyleReadInp_pdf_cndt = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_cndt']) && $this->nmgp_cmp_hidden['pdf_cndt'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_cndt" value="<?php echo $this->form_encode_input($pdf_cndt) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_cndt_line" id="hidden_field_data_pdf_cndt" style="<?php echo $sStyleHidden_pdf_cndt; ?>"> <span class="scFormLabelOddFormat css_pdf_cndt_label" style=""><span id="id_label_pdf_cndt"><?php echo $this->nm_new_label['pdf_cndt']; ?></span></span><br><span id="id_ajax_label_pdf_cndt"><?php echo $pdf_cndt?></span>
<input type="hidden" name="pdf_cndt" value="<?php echo $this->form_encode_input($pdf_cndt); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_cndt_stat']))
    {
        $this->nm_new_label['doc_cndt_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_cndt_stat = $this->doc_cndt_stat;
   $sStyleHidden_doc_cndt_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_cndt_stat']) && $this->nmgp_cmp_hidden['doc_cndt_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_cndt_stat']);
       $sStyleHidden_doc_cndt_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_cndt_stat = 'display: none;';
   $sStyleReadInp_doc_cndt_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_cndt_stat']) && $this->nmgp_cmp_readonly['doc_cndt_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_cndt_stat']);
       $sStyleReadLab_doc_cndt_stat = '';
       $sStyleReadInp_doc_cndt_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_cndt_stat']) && $this->nmgp_cmp_hidden['doc_cndt_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_cndt_stat" value="<?php echo $this->form_encode_input($doc_cndt_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_cndt_stat_line" id="hidden_field_data_doc_cndt_stat" style="<?php echo $sStyleHidden_doc_cndt_stat; ?>"> <span class="scFormLabelOddFormat css_doc_cndt_stat_label" style=""><span id="id_label_doc_cndt_stat"><?php echo $this->nm_new_label['doc_cndt_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_cndt_stat"]) &&  $this->nmgp_cmp_readonly["doc_cndt_stat"] == "on") { 

 if ("0" == $this->doc_cndt_stat) { $doc_cndt_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_cndt_stat) { $doc_cndt_stat_look = "Conferido";} 
 if ("2" == $this->doc_cndt_stat) { $doc_cndt_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_cndt_stat" value="<?php echo $this->form_encode_input($doc_cndt_stat) . "\">" . $doc_cndt_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_cndt_stat) { $doc_cndt_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_cndt_stat) { $doc_cndt_stat_look = "Conferido";} 
 if ("2" == $this->doc_cndt_stat) { $doc_cndt_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_cndt_stat"  class="css_doc_cndt_stat_line" style="<?php echo $sStyleReadLab_doc_cndt_stat; ?>"><?php echo $this->form_format_readonly("doc_cndt_stat", $this->form_encode_input($doc_cndt_stat_look)); ?></span><span id="id_read_off_doc_cndt_stat" class="css_read_off_doc_cndt_stat css_doc_cndt_stat_line" style="<?php echo $sStyleReadInp_doc_cndt_stat; ?>"><div id="idAjaxRadio_doc_cndt_stat" style="display: inline-block"  class="css_doc_cndt_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_cndt_stat_line"><?php $tempOptionId = "id-opt-doc_cndt_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cndt_stat sc-ui-radio-doc_cndt_stat" type=radio name="doc_cndt_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cndt_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_cndt_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_cndt_stat_line"><?php $tempOptionId = "id-opt-doc_cndt_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cndt_stat sc-ui-radio-doc_cndt_stat" type=radio name="doc_cndt_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cndt_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_cndt_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_cndt_stat_line"><?php $tempOptionId = "id-opt-doc_cndt_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cndt_stat sc-ui-radio-doc_cndt_stat" type=radio name="doc_cndt_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cndt_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_cndt_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_tributos_federais']))
    {
        $this->nm_new_label['doc_tributos_federais'] = "<b>13.</b>Tributos Federais";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_tributos_federais = $this->doc_tributos_federais;
   $sStyleHidden_doc_tributos_federais = '';
   if (isset($this->nmgp_cmp_hidden['doc_tributos_federais']) && $this->nmgp_cmp_hidden['doc_tributos_federais'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_tributos_federais']);
       $sStyleHidden_doc_tributos_federais = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_tributos_federais = 'display: none;';
   $sStyleReadInp_doc_tributos_federais = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_tributos_federais']) && $this->nmgp_cmp_readonly['doc_tributos_federais'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_tributos_federais']);
       $sStyleReadLab_doc_tributos_federais = '';
       $sStyleReadInp_doc_tributos_federais = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_tributos_federais']) && $this->nmgp_cmp_hidden['doc_tributos_federais'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_tributos_federais" value="<?php echo $this->form_encode_input($doc_tributos_federais) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_tributos_federais_line" id="hidden_field_data_doc_tributos_federais" style="<?php echo $sStyleHidden_doc_tributos_federais; ?>"> <span class="scFormLabelOddFormat css_doc_tributos_federais_label" style=""><span id="id_label_doc_tributos_federais"><?php echo $this->nm_new_label['doc_tributos_federais']; ?></span></span><br><input type="hidden" name="doc_tributos_federais" value="<?php echo $this->form_encode_input($doc_tributos_federais); ?>"><span id="id_ajax_label_doc_tributos_federais"><?php echo nl2br($doc_tributos_federais); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_tributos']))
    {
        $this->nm_new_label['pdf_tributos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_tributos = $this->pdf_tributos;
   $sStyleHidden_pdf_tributos = '';
   if (isset($this->nmgp_cmp_hidden['pdf_tributos']) && $this->nmgp_cmp_hidden['pdf_tributos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_tributos']);
       $sStyleHidden_pdf_tributos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_tributos = 'display: none;';
   $sStyleReadInp_pdf_tributos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_tributos']) && $this->nmgp_cmp_readonly['pdf_tributos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_tributos']);
       $sStyleReadLab_pdf_tributos = '';
       $sStyleReadInp_pdf_tributos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_tributos']) && $this->nmgp_cmp_hidden['pdf_tributos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_tributos" value="<?php echo $this->form_encode_input($pdf_tributos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_tributos_line" id="hidden_field_data_pdf_tributos" style="<?php echo $sStyleHidden_pdf_tributos; ?>"> <span class="scFormLabelOddFormat css_pdf_tributos_label" style=""><span id="id_label_pdf_tributos"><?php echo $this->nm_new_label['pdf_tributos']; ?></span></span><br><span id="id_ajax_label_pdf_tributos"><?php echo $pdf_tributos?></span>
<input type="hidden" name="pdf_tributos" value="<?php echo $this->form_encode_input($pdf_tributos); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_tributos_federais_stat']))
    {
        $this->nm_new_label['doc_tributos_federais_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_tributos_federais_stat = $this->doc_tributos_federais_stat;
   $sStyleHidden_doc_tributos_federais_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_tributos_federais_stat']) && $this->nmgp_cmp_hidden['doc_tributos_federais_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_tributos_federais_stat']);
       $sStyleHidden_doc_tributos_federais_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_tributos_federais_stat = 'display: none;';
   $sStyleReadInp_doc_tributos_federais_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_tributos_federais_stat']) && $this->nmgp_cmp_readonly['doc_tributos_federais_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_tributos_federais_stat']);
       $sStyleReadLab_doc_tributos_federais_stat = '';
       $sStyleReadInp_doc_tributos_federais_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_tributos_federais_stat']) && $this->nmgp_cmp_hidden['doc_tributos_federais_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_tributos_federais_stat" value="<?php echo $this->form_encode_input($doc_tributos_federais_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_tributos_federais_stat_line" id="hidden_field_data_doc_tributos_federais_stat" style="<?php echo $sStyleHidden_doc_tributos_federais_stat; ?>"> <span class="scFormLabelOddFormat css_doc_tributos_federais_stat_label" style=""><span id="id_label_doc_tributos_federais_stat"><?php echo $this->nm_new_label['doc_tributos_federais_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_tributos_federais_stat"]) &&  $this->nmgp_cmp_readonly["doc_tributos_federais_stat"] == "on") { 

 if ("0" == $this->doc_tributos_federais_stat) { $doc_tributos_federais_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_tributos_federais_stat) { $doc_tributos_federais_stat_look = "Conferido";} 
 if ("2" == $this->doc_tributos_federais_stat) { $doc_tributos_federais_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_tributos_federais_stat" value="<?php echo $this->form_encode_input($doc_tributos_federais_stat) . "\">" . $doc_tributos_federais_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_tributos_federais_stat) { $doc_tributos_federais_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_tributos_federais_stat) { $doc_tributos_federais_stat_look = "Conferido";} 
 if ("2" == $this->doc_tributos_federais_stat) { $doc_tributos_federais_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_tributos_federais_stat"  class="css_doc_tributos_federais_stat_line" style="<?php echo $sStyleReadLab_doc_tributos_federais_stat; ?>"><?php echo $this->form_format_readonly("doc_tributos_federais_stat", $this->form_encode_input($doc_tributos_federais_stat_look)); ?></span><span id="id_read_off_doc_tributos_federais_stat" class="css_read_off_doc_tributos_federais_stat css_doc_tributos_federais_stat_line" style="<?php echo $sStyleReadInp_doc_tributos_federais_stat; ?>"><div id="idAjaxRadio_doc_tributos_federais_stat" style="display: inline-block"  class="css_doc_tributos_federais_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_tributos_federais_stat_line"><?php $tempOptionId = "id-opt-doc_tributos_federais_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_tributos_federais_stat sc-ui-radio-doc_tributos_federais_stat" type=radio name="doc_tributos_federais_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_tributos_federais_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_tributos_federais_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_tributos_federais_stat_line"><?php $tempOptionId = "id-opt-doc_tributos_federais_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_tributos_federais_stat sc-ui-radio-doc_tributos_federais_stat" type=radio name="doc_tributos_federais_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_tributos_federais_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_tributos_federais_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_tributos_federais_stat_line"><?php $tempOptionId = "id-opt-doc_tributos_federais_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_tributos_federais_stat sc-ui-radio-doc_tributos_federais_stat" type=radio name="doc_tributos_federais_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_tributos_federais_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_tributos_federais_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_cadin']))
    {
        $this->nm_new_label['doc_cadin'] = "<b>14.</b>CADIN";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_cadin = $this->doc_cadin;
   $sStyleHidden_doc_cadin = '';
   if (isset($this->nmgp_cmp_hidden['doc_cadin']) && $this->nmgp_cmp_hidden['doc_cadin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_cadin']);
       $sStyleHidden_doc_cadin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_cadin = 'display: none;';
   $sStyleReadInp_doc_cadin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_cadin']) && $this->nmgp_cmp_readonly['doc_cadin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_cadin']);
       $sStyleReadLab_doc_cadin = '';
       $sStyleReadInp_doc_cadin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_cadin']) && $this->nmgp_cmp_hidden['doc_cadin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_cadin" value="<?php echo $this->form_encode_input($doc_cadin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_cadin_line" id="hidden_field_data_doc_cadin" style="<?php echo $sStyleHidden_doc_cadin; ?>"> <span class="scFormLabelOddFormat css_doc_cadin_label" style=""><span id="id_label_doc_cadin"><?php echo $this->nm_new_label['doc_cadin']; ?></span></span><br><input type="hidden" name="doc_cadin" value="<?php echo $this->form_encode_input($doc_cadin); ?>"><span id="id_ajax_label_doc_cadin"><?php echo nl2br($doc_cadin); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_cadin']))
    {
        $this->nm_new_label['pdf_cadin'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_cadin = $this->pdf_cadin;
   $sStyleHidden_pdf_cadin = '';
   if (isset($this->nmgp_cmp_hidden['pdf_cadin']) && $this->nmgp_cmp_hidden['pdf_cadin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_cadin']);
       $sStyleHidden_pdf_cadin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_cadin = 'display: none;';
   $sStyleReadInp_pdf_cadin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_cadin']) && $this->nmgp_cmp_readonly['pdf_cadin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_cadin']);
       $sStyleReadLab_pdf_cadin = '';
       $sStyleReadInp_pdf_cadin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_cadin']) && $this->nmgp_cmp_hidden['pdf_cadin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_cadin" value="<?php echo $this->form_encode_input($pdf_cadin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_cadin_line" id="hidden_field_data_pdf_cadin" style="<?php echo $sStyleHidden_pdf_cadin; ?>"> <span class="scFormLabelOddFormat css_pdf_cadin_label" style=""><span id="id_label_pdf_cadin"><?php echo $this->nm_new_label['pdf_cadin']; ?></span></span><br><span id="id_ajax_label_pdf_cadin"><?php echo $pdf_cadin?></span>
<input type="hidden" name="pdf_cadin" value="<?php echo $this->form_encode_input($pdf_cadin); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_cadin_stat']))
    {
        $this->nm_new_label['doc_cadin_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_cadin_stat = $this->doc_cadin_stat;
   $sStyleHidden_doc_cadin_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_cadin_stat']) && $this->nmgp_cmp_hidden['doc_cadin_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_cadin_stat']);
       $sStyleHidden_doc_cadin_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_cadin_stat = 'display: none;';
   $sStyleReadInp_doc_cadin_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_cadin_stat']) && $this->nmgp_cmp_readonly['doc_cadin_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_cadin_stat']);
       $sStyleReadLab_doc_cadin_stat = '';
       $sStyleReadInp_doc_cadin_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_cadin_stat']) && $this->nmgp_cmp_hidden['doc_cadin_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_cadin_stat" value="<?php echo $this->form_encode_input($doc_cadin_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_cadin_stat_line" id="hidden_field_data_doc_cadin_stat" style="<?php echo $sStyleHidden_doc_cadin_stat; ?>"> <span class="scFormLabelOddFormat css_doc_cadin_stat_label" style=""><span id="id_label_doc_cadin_stat"><?php echo $this->nm_new_label['doc_cadin_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_cadin_stat"]) &&  $this->nmgp_cmp_readonly["doc_cadin_stat"] == "on") { 

 if ("0" == $this->doc_cadin_stat) { $doc_cadin_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_cadin_stat) { $doc_cadin_stat_look = "Conferido";} 
 if ("2" == $this->doc_cadin_stat) { $doc_cadin_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_cadin_stat" value="<?php echo $this->form_encode_input($doc_cadin_stat) . "\">" . $doc_cadin_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_cadin_stat) { $doc_cadin_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_cadin_stat) { $doc_cadin_stat_look = "Conferido";} 
 if ("2" == $this->doc_cadin_stat) { $doc_cadin_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_cadin_stat"  class="css_doc_cadin_stat_line" style="<?php echo $sStyleReadLab_doc_cadin_stat; ?>"><?php echo $this->form_format_readonly("doc_cadin_stat", $this->form_encode_input($doc_cadin_stat_look)); ?></span><span id="id_read_off_doc_cadin_stat" class="css_read_off_doc_cadin_stat css_doc_cadin_stat_line" style="<?php echo $sStyleReadInp_doc_cadin_stat; ?>"><div id="idAjaxRadio_doc_cadin_stat" style="display: inline-block"  class="css_doc_cadin_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_cadin_stat_line"><?php $tempOptionId = "id-opt-doc_cadin_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cadin_stat sc-ui-radio-doc_cadin_stat" type=radio name="doc_cadin_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cadin_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_cadin_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_cadin_stat_line"><?php $tempOptionId = "id-opt-doc_cadin_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cadin_stat sc-ui-radio-doc_cadin_stat" type=radio name="doc_cadin_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cadin_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_cadin_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_cadin_stat_line"><?php $tempOptionId = "id-opt-doc_cadin_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_cadin_stat sc-ui-radio-doc_cadin_stat" type=radio name="doc_cadin_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_cadin_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_cadin_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_pgrs']))
    {
        $this->nm_new_label['doc_pgrs'] = "<b>15.</b>PGRS";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_pgrs = $this->doc_pgrs;
   $sStyleHidden_doc_pgrs = '';
   if (isset($this->nmgp_cmp_hidden['doc_pgrs']) && $this->nmgp_cmp_hidden['doc_pgrs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_pgrs']);
       $sStyleHidden_doc_pgrs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_pgrs = 'display: none;';
   $sStyleReadInp_doc_pgrs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_pgrs']) && $this->nmgp_cmp_readonly['doc_pgrs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_pgrs']);
       $sStyleReadLab_doc_pgrs = '';
       $sStyleReadInp_doc_pgrs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_pgrs']) && $this->nmgp_cmp_hidden['doc_pgrs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_pgrs" value="<?php echo $this->form_encode_input($doc_pgrs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_pgrs_line" id="hidden_field_data_doc_pgrs" style="<?php echo $sStyleHidden_doc_pgrs; ?>"> <span class="scFormLabelOddFormat css_doc_pgrs_label" style=""><span id="id_label_doc_pgrs"><?php echo $this->nm_new_label['doc_pgrs']; ?></span></span><br><input type="hidden" name="doc_pgrs" value="<?php echo $this->form_encode_input($doc_pgrs); ?>"><span id="id_ajax_label_doc_pgrs"><?php echo nl2br($doc_pgrs); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pdf_pgrs']))
    {
        $this->nm_new_label['pdf_pgrs'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pdf_pgrs = $this->pdf_pgrs;
   $sStyleHidden_pdf_pgrs = '';
   if (isset($this->nmgp_cmp_hidden['pdf_pgrs']) && $this->nmgp_cmp_hidden['pdf_pgrs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pdf_pgrs']);
       $sStyleHidden_pdf_pgrs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pdf_pgrs = 'display: none;';
   $sStyleReadInp_pdf_pgrs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pdf_pgrs']) && $this->nmgp_cmp_readonly['pdf_pgrs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pdf_pgrs']);
       $sStyleReadLab_pdf_pgrs = '';
       $sStyleReadInp_pdf_pgrs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pdf_pgrs']) && $this->nmgp_cmp_hidden['pdf_pgrs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pdf_pgrs" value="<?php echo $this->form_encode_input($pdf_pgrs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pdf_pgrs_line" id="hidden_field_data_pdf_pgrs" style="<?php echo $sStyleHidden_pdf_pgrs; ?>"> <span class="scFormLabelOddFormat css_pdf_pgrs_label" style=""><span id="id_label_pdf_pgrs"><?php echo $this->nm_new_label['pdf_pgrs']; ?></span></span><br><span id="id_ajax_label_pdf_pgrs"><?php echo $pdf_pgrs?></span>
<input type="hidden" name="pdf_pgrs" value="<?php echo $this->form_encode_input($pdf_pgrs); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_pgrs_stat']))
    {
        $this->nm_new_label['doc_pgrs_stat'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = (isset($nm_cor_fun_cel) && $nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = (isset($nm_img_fun_cel) && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_pgrs_stat = $this->doc_pgrs_stat;
   $sStyleHidden_doc_pgrs_stat = '';
   if (isset($this->nmgp_cmp_hidden['doc_pgrs_stat']) && $this->nmgp_cmp_hidden['doc_pgrs_stat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_pgrs_stat']);
       $sStyleHidden_doc_pgrs_stat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_pgrs_stat = 'display: none;';
   $sStyleReadInp_doc_pgrs_stat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_pgrs_stat']) && $this->nmgp_cmp_readonly['doc_pgrs_stat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_pgrs_stat']);
       $sStyleReadLab_doc_pgrs_stat = '';
       $sStyleReadInp_doc_pgrs_stat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_pgrs_stat']) && $this->nmgp_cmp_hidden['doc_pgrs_stat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_pgrs_stat" value="<?php echo $this->form_encode_input($doc_pgrs_stat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_pgrs_stat_line" id="hidden_field_data_doc_pgrs_stat" style="<?php echo $sStyleHidden_doc_pgrs_stat; ?>"> <span class="scFormLabelOddFormat css_doc_pgrs_stat_label" style=""><span id="id_label_doc_pgrs_stat"><?php echo $this->nm_new_label['doc_pgrs_stat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_pgrs_stat"]) &&  $this->nmgp_cmp_readonly["doc_pgrs_stat"] == "on") { 

 if ("0" == $this->doc_pgrs_stat) { $doc_pgrs_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_pgrs_stat) { $doc_pgrs_stat_look = "Conferido";} 
 if ("2" == $this->doc_pgrs_stat) { $doc_pgrs_stat_look = "Regularizar";} 
?>
<input type="hidden" name="doc_pgrs_stat" value="<?php echo $this->form_encode_input($doc_pgrs_stat) . "\">" . $doc_pgrs_stat_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->doc_pgrs_stat) { $doc_pgrs_stat_look = "Não Conferido";} 
 if ("1" == $this->doc_pgrs_stat) { $doc_pgrs_stat_look = "Conferido";} 
 if ("2" == $this->doc_pgrs_stat) { $doc_pgrs_stat_look = "Regularizar";} 
?>
<span id="id_read_on_doc_pgrs_stat"  class="css_doc_pgrs_stat_line" style="<?php echo $sStyleReadLab_doc_pgrs_stat; ?>"><?php echo $this->form_format_readonly("doc_pgrs_stat", $this->form_encode_input($doc_pgrs_stat_look)); ?></span><span id="id_read_off_doc_pgrs_stat" class="css_read_off_doc_pgrs_stat css_doc_pgrs_stat_line" style="<?php echo $sStyleReadInp_doc_pgrs_stat; ?>"><div id="idAjaxRadio_doc_pgrs_stat" style="display: inline-block"  class="css_doc_pgrs_stat_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_pgrs_stat_line"><?php $tempOptionId = "id-opt-doc_pgrs_stat" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_pgrs_stat sc-ui-radio-doc_pgrs_stat" type=radio name="doc_pgrs_stat" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_pgrs_stat'][] = '0'; ?>
<?php  if ("0" == $this->doc_pgrs_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Não Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_pgrs_stat_line"><?php $tempOptionId = "id-opt-doc_pgrs_stat" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_pgrs_stat sc-ui-radio-doc_pgrs_stat" type=radio name="doc_pgrs_stat" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_pgrs_stat'][] = '1'; ?>
<?php  if ("1" == $this->doc_pgrs_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Conferido</label></TD>
  <TD class="scFormDataFontOdd css_doc_pgrs_stat_line"><?php $tempOptionId = "id-opt-doc_pgrs_stat" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_pgrs_stat sc-ui-radio-doc_pgrs_stat" type=radio name="doc_pgrs_stat" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['Lookup_doc_pgrs_stat'][] = '2'; ?>
<?php  if ("2" == $this->doc_pgrs_stat)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Regularizar</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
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
<tr><td>
<?php
$this->displayBottomToolbar();
?>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar sc-toolbar-bottom" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
    $NM_btn = false;
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R")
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['first']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['first']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['first']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['first']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['first'];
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['back']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['back']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['back']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['back']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['back'];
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['forward']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['forward']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['forward']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['forward']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['forward'];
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

        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['last']) && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_disabled']['last']) {
            $buttonMacroDisabled .= ' disabled';
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['last']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['last']) {
            $buttonMacroLabel = $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['btn_label']['last'];
        }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "" . $buttonMacroLabel . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "" . $buttonMacroDisabled . "", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("frm_doc_empresa_status_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("frm_doc_empresa_status_mob");
 parent.scAjaxDetailHeight("frm_doc_empresa_status_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("frm_doc_empresa_status_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("frm_doc_empresa_status_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['sc_modal'])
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
	function scBtnFn_btn_baixar() {
		if ($("#sc_btn_baixar_top").length && $("#sc_btn_baixar_top").is(":visible")) {
		    if ($("#sc_btn_baixar_top").hasClass("disabled")) {
		        return;
		    }
			sc_btn_btn_baixar()
			toggleToolbar(event, true); return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-4").length && $("#sc_b_upd_t.sc-unique-btn-4").is(":visible")) {
		    if ($("#sc_b_upd_t.sc-unique-btn-4").hasClass("disabled")) {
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
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['frm_doc_empresa_status_mob']['buttonStatus'] = $this->nmgp_botoes;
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
