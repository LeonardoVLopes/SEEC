<?php

class grid_solicitacao_mao_obra_rtf
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;
   var $Texto_tag;
   var $Arquivo;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("pt_br");
      $this->Texto_tag = "";
   }


function actionBar_isValidState($buttonName, $buttonState)
{
    switch ($buttonName) {
        case 'documentos':
            return in_array($buttonState, array("state1"));
        case 'btn_gerente':
            return in_array($buttonState, array("state1"));
    }

    return false;
}


function actionBar_displayState($buttonName)
{
    switch ($buttonName) {
        case 'documentos':
            return $this->actionBar_displayState_documentos();
        case 'btn_gerente':
            return $this->actionBar_displayState_btn_gerente();
    }
}

function actionBar_displayState_documentos()
{
    switch ($this->sc_actionbar_states['documentos']) {
        case 'state1':
            return "<i class=\"icon_fa sc-actb-documentos sc-acts-state1 fas fa-file-pdf\"></i>";
    }
}

function actionBar_displayState_btn_gerente()
{
    switch ($this->sc_actionbar_states['btn_gerente']) {
        case 'state1':
            return "<i class=\"icon_fa sc-actb-btn_gerente sc-acts-state1 fas fa-briefcase\"></i>";
    }
}

function actionBar_getStateHint($buttonName)
{
    switch ($buttonName) {
        case 'documentos':
            return $this->actionBar_getStateHint_documentos();
        case 'btn_gerente':
            return $this->actionBar_getStateHint_btn_gerente();
    }
}

function actionBar_getStateHint_documentos()
{
    switch ($this->sc_actionbar_states['documentos']) {
        case 'state1':
            return "Documentos";
    }
}

function actionBar_getStateHint_btn_gerente()
{
    switch ($this->sc_actionbar_states['btn_gerente']) {
        case 'state1':
            return "Vincular Gerente";
    }
}

function actionBar_getStateDisable($buttonName)
{
    if (isset($this->sc_actionbar_disabled[$buttonName]) && $this->sc_actionbar_disabled[$buttonName]) {
        return ' disabled';
    }

    return '';
}

function actionBar_getStateHide($buttonName)
{
    if (isset($this->sc_actionbar_hidden[$buttonName]) && $this->sc_actionbar_hidden[$buttonName]) {
        return ' sc-actionbar-button-hidden';
    }

    return '';
}

   //---- 
   function monta_rtf()
   {
      $this->inicializa_vars();
      $this->gera_texto_tag();
      $this->grava_arquivo_rtf();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Rtf_f);
          $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
          $Temp = ob_get_clean();
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->progress_bar_end();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      if (isset($GLOBALS['nmgp_parms']) && !empty($GLOBALS['nmgp_parms'])) 
      { 
          $GLOBALS['nmgp_parms'] = str_replace("@aspass@", "'", $GLOBALS['nmgp_parms']);
          $todox = str_replace("?#?@?@?", "?#?@ ?@?", $GLOBALS["nmgp_parms"]);
          $todo  = explode("?@?", $todox);
          foreach ($todo as $param)
          {
               $cadapar = explode("?#?", $param);
               if (1 < sizeof($cadapar))
               {
                   if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                   {
                       $cadapar[0] = substr($cadapar[0], 11);
                       $cadapar[1] = $_SESSION[$cadapar[1]];
                   }
                   if (isset($GLOBALS['sc_conv_var'][$cadapar[0]]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][$cadapar[0]];
                   }
                   elseif (isset($GLOBALS['sc_conv_var'][strtolower($cadapar[0])]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][strtolower($cadapar[0])];
                   }
                   nm_limpa_str_grid_solicitacao_mao_obra($cadapar[1]);
                   nm_protect_num_grid_solicitacao_mao_obra($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_solicitacao_mao_obra']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_solicitacao_mao_obra_total.class.php"); 
      $this->Tot      = new grid_solicitacao_mao_obra_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_solicitacao_mao_obra']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_solicitacao_mao_obra";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_solicitacao_mao_obra.rtf";
   }
   //---- 
   function prep_modulos($modulo)
   {
      $this->$modulo->Ini    = $this->Ini;
      $this->$modulo->Db     = $this->Db;
      $this->$modulo->Erro   = $this->Erro;
      $this->$modulo->Lookup = $this->Lookup;
   }


   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_solicitacao_mao_obra']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_solicitacao_mao_obra']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_solicitacao_mao_obra']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->s_sol_id = (isset($Busca_temp['s_sol_id'])) ? $Busca_temp['s_sol_id'] : ""; 
          $tmp_pos = (is_string($this->s_sol_id)) ? strpos($this->s_sol_id, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->s_sol_id))
          {
              $this->s_sol_id = substr($this->s_sol_id, 0, $tmp_pos);
          }
          $this->s_sol_emp = (isset($Busca_temp['s_sol_emp'])) ? $Busca_temp['s_sol_emp'] : ""; 
          $tmp_pos = (is_string($this->s_sol_emp)) ? strpos($this->s_sol_emp, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->s_sol_emp))
          {
              $this->s_sol_emp = substr($this->s_sol_emp, 0, $tmp_pos);
          }
          $this->s_sol_unidade = (isset($Busca_temp['s_sol_unidade'])) ? $Busca_temp['s_sol_unidade'] : ""; 
          $tmp_pos = (is_string($this->s_sol_unidade)) ? strpos($this->s_sol_unidade, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->s_sol_unidade))
          {
              $this->s_sol_unidade = substr($this->s_sol_unidade, 0, $tmp_pos);
          }
          $this->s_sol_data_geracao = (isset($Busca_temp['s_sol_data_geracao'])) ? $Busca_temp['s_sol_data_geracao'] : ""; 
          $tmp_pos = (is_string($this->s_sol_data_geracao)) ? strpos($this->s_sol_data_geracao, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->s_sol_data_geracao))
          {
              $this->s_sol_data_geracao = substr($this->s_sol_data_geracao, 0, $tmp_pos);
          }
          $this->s_sol_data_geracao_2 = (isset($Busca_temp['s_sol_data_geracao_input_2'])) ? $Busca_temp['s_sol_data_geracao_input_2'] : ""; 
          $this->gerente = (isset($Busca_temp['gerente'])) ? $Busca_temp['gerente'] : ""; 
          $tmp_pos = (is_string($this->gerente)) ? strpos($this->gerente, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->gerente))
          {
              $this->gerente = substr($this->gerente, 0, $tmp_pos);
          }
          $this->s_sol_status = (isset($Busca_temp['s_sol_status'])) ? $Busca_temp['s_sol_status'] : ""; 
          $tmp_pos = (is_string($this->s_sol_status)) ? strpos($this->s_sol_status, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->s_sol_status))
          {
              $this->s_sol_status = substr($this->s_sol_status, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_solicitacao_mao_obra']['contr_erro'] = 'on';
  

print("
<style>
.scGridPage {
	background-color: #d3d3d3;
}

.tooltip {
	position: relative;
	display: inline-block;
	cursor: pointer;
}

.tooltip .tooltip-text {
	visibility: hidden;
	background-color: black;
	color: #fff;
	text-align: center;
	padding: 5px;
	border-radius: 5px;

	position: absolute;
	bottom: 125%;
	left: 50%;
	transform: translateX(-50%);
	white-space: nowrap;

	opacity: 0;
	transition: opacity 0.3s;
	
	z-index: 9999;
}

.tooltip:hover .tooltip-text {
	visibility: visible;
	opacity: 1;
}
</style>
");

if($this->gerente ){
	$var = $this->gerente ;
	$filtro_n = $this->extrairValoresAntesMarcador($var);
	$filtro = "AND g.gere_id IN ($filtro_n) ";
	
	$this->nm_where_dinamico = "".$filtro;

}
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_dinamico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_dinamico'] != $this->nm_where_dinamico) {
    $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_dinamico'] = $this->nm_where_dinamico;
    unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['inicio']);
}

$_SESSION['scriptcase']['grid_solicitacao_mao_obra']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['s_sol_id'])) ? $this->New_label['s_sol_id'] : "Nr. Solicitação"; 
          if ($Cada_col == "s_sol_id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['s_sol_emp'])) ? $this->New_label['s_sol_emp'] : "Empresa"; 
          if ($Cada_col == "s_sol_emp" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['s_sol_data_geracao'])) ? $this->New_label['s_sol_data_geracao'] : "Data de Geração"; 
          if ($Cada_col == "s_sol_data_geracao" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['prazo'])) ? $this->New_label['prazo'] : "Prazo Limite"; 
          if ($Cada_col == "prazo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['s_sol_unidade'])) ? $this->New_label['s_sol_unidade'] : "Unidade"; 
          if ($Cada_col == "s_sol_unidade" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['s_sol_status'])) ? $this->New_label['s_sol_status'] : "Status"; 
          if ($Cada_col == "s_sol_status" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['lista_gerentes'])) ? $this->New_label['lista_gerentes'] : "Gerente"; 
          if ($Cada_col == "lista_gerentes" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc'])) ? $this->New_label['doc'] : " "; 
          if ($Cada_col == "doc" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['conf'])) ? $this->New_label['conf'] : " "; 
          if ($Cada_col == "conf" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['exc'])) ? $this->New_label['exc'] : ""; 
          if ($Cada_col == "exc" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT s.sol_id as s_sol_id, s.sol_emp as s_sol_emp, str_replace (convert(char(10),s.sol_data_geracao,102), '.', '-') + ' ' + convert(char(8),s.sol_data_geracao,20) as s_sol_data_geracao, s.sol_unidade as s_sol_unidade, s.sol_status as s_sol_status, GROUP_CONCAT(DISTINCT g.gere_ds ORDER BY g.gere_ds SEPARATOR ', ') as lista_gerentes, s.sol_remuneracao as s_sol_remuneracao, s.sol_regime as s_sol_regime, s.sol_local_atividade as s_sol_local_atividade, str_replace (convert(char(10),s.sol_data_minuta,102), '.', '-') + ' ' + convert(char(8),s.sol_data_minuta,20) as s_sol_data_minuta from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT s.sol_id as s_sol_id, s.sol_emp as s_sol_emp, s.sol_data_geracao as s_sol_data_geracao, s.sol_unidade as s_sol_unidade, s.sol_status as s_sol_status, GROUP_CONCAT(DISTINCT g.gere_ds ORDER BY g.gere_ds SEPARATOR ', ') as lista_gerentes, s.sol_remuneracao as s_sol_remuneracao, s.sol_regime as s_sol_regime, s.sol_local_atividade as s_sol_local_atividade, s.sol_data_minuta as s_sol_data_minuta from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT s.sol_id as s_sol_id, s.sol_emp as s_sol_emp, convert(char(23),s.sol_data_geracao,121) as s_sol_data_geracao, s.sol_unidade as s_sol_unidade, s.sol_status as s_sol_status, GROUP_CONCAT(DISTINCT g.gere_ds ORDER BY g.gere_ds SEPARATOR ', ') as lista_gerentes, s.sol_remuneracao as s_sol_remuneracao, s.sol_regime as s_sol_regime, s.sol_local_atividade as s_sol_local_atividade, convert(char(23),s.sol_data_minuta,121) as s_sol_data_minuta from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT s.sol_id as s_sol_id, s.sol_emp as s_sol_emp, s.sol_data_geracao as s_sol_data_geracao, s.sol_unidade as s_sol_unidade, s.sol_status as s_sol_status, GROUP_CONCAT(DISTINCT g.gere_ds ORDER BY g.gere_ds SEPARATOR ', ') as lista_gerentes, s.sol_remuneracao as s_sol_remuneracao, s.sol_regime as s_sol_regime, s.sol_local_atividade as s_sol_local_atividade, s.sol_data_minuta as s_sol_data_minuta from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT s.sol_id as s_sol_id, s.sol_emp as s_sol_emp, EXTEND(s.sol_data_geracao, YEAR TO DAY) as s_sol_data_geracao, s.sol_unidade as s_sol_unidade, s.sol_status as s_sol_status, GROUP_CONCAT(DISTINCT g.gere_ds ORDER BY g.gere_ds SEPARATOR ', ') as lista_gerentes, s.sol_remuneracao as s_sol_remuneracao, s.sol_regime as s_sol_regime, s.sol_local_atividade as s_sol_local_atividade, EXTEND(s.sol_data_minuta, YEAR TO DAY) as s_sol_data_minuta from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT s.sol_id as s_sol_id, s.sol_emp as s_sol_emp, s.sol_data_geracao as s_sol_data_geracao, s.sol_unidade as s_sol_unidade, s.sol_status as s_sol_status, GROUP_CONCAT(DISTINCT g.gere_ds ORDER BY g.gere_ds SEPARATOR ', ') as lista_gerentes, s.sol_remuneracao as s_sol_remuneracao, s.sol_regime as s_sol_regime, s.sol_local_atividade as s_sol_local_atividade, s.sol_data_minuta as s_sol_data_minuta from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['where_pesq'];
      $nmgp_select .= " group by s.sol_id"; 
      $nmgp_select_count .= " group by s.sol_id"; 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select_count;
      $rt = $this->Db->Execute($nmgp_select_count);
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->count_ger = $rt->fields[0];
      $rt->Close();
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Texto_tag .= "<tr>\r\n";
         $this->s_sol_id = $rs->fields[0] ;  
         $this->s_sol_id = (string)$this->s_sol_id;
         $this->s_sol_emp = $rs->fields[1] ;  
         $this->s_sol_data_geracao = $rs->fields[2] ;  
         $this->s_sol_unidade = $rs->fields[3] ;  
         $this->s_sol_status = $rs->fields[4] ;  
         $this->lista_gerentes = $rs->fields[5] ;  
         $this->s_sol_remuneracao = $rs->fields[6] ;  
         $this->s_sol_regime = $rs->fields[7] ;  
         $this->s_sol_local_atividade = $rs->fields[8] ;  
         $this->s_sol_data_minuta = $rs->fields[9] ;  
         //----- lookup - s_sol_emp
         $this->look_s_sol_emp = $this->s_sol_emp; 
         $this->Lookup->lookup_s_sol_emp($this->look_s_sol_emp, $this->s_sol_emp) ; 
         $this->look_s_sol_emp = ($this->look_s_sol_emp == "&nbsp;") ? "" : $this->look_s_sol_emp; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_solicitacao_mao_obra']['contr_erro'] = 'on';
  $this->s_sol_status  = $this->removeTresPrimeirosCaracteres($this->s_sol_status );

if($this->s_sol_status  == "ABERTO") {
	$this->NM_text_style["s_sol_status"] = "background-color:;color:#272ff3;";
}
elseif($this->s_sol_status  == "RELATORIO") {
	$this->NM_text_style["s_sol_status"] = "background-color:;color:#f8ca00;";
}
elseif($this->s_sol_status  == "GERADO") {
	$this->NM_text_style["s_sol_status"] = "background-color:;color:#376b1a;";
}
$link = "";
$remuneracao = $this->s_sol_remuneracao ; $regime = $this->s_sol_regime ; $local = $this->s_sol_local_atividade ;

if($this->s_sol_status  != "ABERTO") {
	
	$this->exc  = '';
	
	$sql_cns_relat = "SELECT r.rel_data FROM unidade_relatorio r WHERE r.sol_id = ".$this->s_sol_id ."			";

	 
      $nm_select = $sql_cns_relat; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cns_relat = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->cns_relat[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cns_relat = false;
          $this->cns_relat_erro = $this->Db->ErrorMsg();
      } 


	if(!$this->cns_relat [0][0]) {}
	else {
		if($remuneracao == 'Fixa' AND $local == 'na empresa' AND $regime == 'Fechado') {	
			$link = $this->Ini->path_link . "" . SC_dir_app_name('bk_contrato_fixo_ext_fechado') . "/?script_case_init=" . NM_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "id_solicitacao*scin" . $this->s_sol_id  . "*scout";
		}
		elseif($remuneracao == 'Fixa' AND $local == 'Outro' AND $regime == 'Fechado') {	
			$link = $this->Ini->path_link . "" . SC_dir_app_name('bk_contrato_fixo_ext_fechado') . "/?script_case_init=" . NM_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "id_solicitacao*scin" . $this->s_sol_id  . "*scout";
		}
		elseif($remuneracao == 'Fixa' AND $local == 'na Unidade Prisional' AND $regime == 'Semiaberto') {
			$link = $this->Ini->path_link . "" . SC_dir_app_name('bk_contrato_fixo_inter_semiaberto') . "/?script_case_init=" . NM_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "id_solicitacao*scin" . $this->s_sol_id  . "*scout";
		}	
		elseif($remuneracao == 'Fixa' AND $local == 'na empresa' AND $regime == 'Semiaberto') {
			$link = $this->Ini->path_link . "" . SC_dir_app_name('bk_contrato_fixo_ext_semiaberto') . "/?script_case_init=" . NM_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "id_solicitacao*scin" . $this->s_sol_id  . "*scout";
		}
		elseif($remuneracao == 'Fixa' AND $local == 'Outro' AND $regime == 'Semiaberto') {
			$link = $this->Ini->path_link . "" . SC_dir_app_name('bk_contrato_fixo_ext_semiaberto') . "/?script_case_init=" . NM_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "id_solicitacao*scin" . $this->s_sol_id  . "*scout";
		}
		elseif($remuneracao == 'Fixa' AND $local == 'na Unidade Prisional' AND $regime == 'Fechado') {
			$link = $this->Ini->path_link . "" . SC_dir_app_name('bk_contrato_fixo_inter_fechado') . "/?script_case_init=" . NM_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location . "&nmgp_parms=" . "id_solicitacao*scin" . $this->s_sol_id  . "*scout";
		}
		else {}
	}
	
	
	$this->doc  = '
	<div class="tooltip">
		<a href="'.$link.'" target="_blank">
			<img src="../_lib/img/doc.png" alt="Descrição da imagem" width="23" height="23">
			<span class="tooltip-text">Gerar Minuta</span>
		</a> 
	</div>';
}
else {
	$this->doc  = '';

	$this->exc  = '
	<div class="tooltip">
		<img src="../_lib/img/excluir.png" alt="Descrição da imagem" width="23" height="23">
		<span class="tooltip-text">Excluir Minuta</span>
	</div>';
}

if($this->s_sol_data_minuta ) {
	$this->prazo  = 
         $this->nm_data->CalculaData($this->s_sol_data_minuta , "aaaa-mm-dd", "+", 15, 0, 0, "aaaa-mm-dd",  "aaaa-mm-dd"); 
      ;
}
else {
	$this->prazo  = "";
}

$sql_cns_doc = "
SELECT 
	e.doc_ficha_cadastral_stat
	, e.doc_solicitacao_mao_obra_stat
	, e.doc_extrato_esocial_stat
	, e.doc_estatuto_stat
	, e.doc_cedula_identidade_stat
	, e.doc_cnpj_stat
	, e.doc_endereco_stat
	, e.doc_ramo_atividade_stat
	, e.doc_licenca_ambiental_stat
	, e.doc_falencia_stat
	, e.doc_crf_fgts_stat
	, e.doc_cndt_stat
	, e.doc_tributos_federais_stat
	, e.doc_cadin_stat
	, e.doc_pgrs_stat
FROM 
	documentos_empresa e 
WHERE
	sol_id = ".$this->s_sol_id ."				";

 
      $nm_select = $sql_cns_doc; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->cns_doc = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->cns_doc[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->cns_doc = false;
          $this->cns_doc_erro = $this->Db->ErrorMsg();
      } 


if($this->cns_doc ) {
	$count = 15;
	$total = 0;
	
	for($i=0; $i<15; $i++) {
		if($this->cns_doc [0][$i] == 1) { $total = $total + 1; }
		else {}
	}
	
	$this->conf  = "$total de $count conferidos";
}
else {
	$this->conf  = "Nenhum documento enviado.";
}
$_SESSION['scriptcase']['grid_solicitacao_mao_obra']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->Texto_tag .= "</tr>\r\n";
         $rs->MoveNext();
      }
      $this->Texto_tag .= "</table>\r\n";
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- s_sol_id
   function NM_export_s_sol_id()
   {
             nmgp_Form_Num_Val($this->s_sol_id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->s_sol_id = NM_charset_to_utf8($this->s_sol_id);
         $this->s_sol_id = str_replace('<', '&lt;', $this->s_sol_id);
         $this->s_sol_id = str_replace('>', '&gt;', $this->s_sol_id);
         $this->Texto_tag .= "<td>" . $this->s_sol_id . "</td>\r\n";
   }
   //----- s_sol_emp
   function NM_export_s_sol_emp()
   {
         $this->look_s_sol_emp = html_entity_decode($this->look_s_sol_emp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_s_sol_emp = strip_tags($this->look_s_sol_emp);
         $this->look_s_sol_emp = NM_charset_to_utf8($this->look_s_sol_emp);
         $this->look_s_sol_emp = str_replace('<', '&lt;', $this->look_s_sol_emp);
         $this->look_s_sol_emp = str_replace('>', '&gt;', $this->look_s_sol_emp);
         $this->Texto_tag .= "<td>" . $this->look_s_sol_emp . "</td>\r\n";
   }
   //----- s_sol_data_geracao
   function NM_export_s_sol_data_geracao()
   {
             $conteudo_x =  $this->s_sol_data_geracao;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->s_sol_data_geracao, "YYYY-MM-DD  ");
                 $this->s_sol_data_geracao = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->s_sol_data_geracao = NM_charset_to_utf8($this->s_sol_data_geracao);
         $this->s_sol_data_geracao = str_replace('<', '&lt;', $this->s_sol_data_geracao);
         $this->s_sol_data_geracao = str_replace('>', '&gt;', $this->s_sol_data_geracao);
         $this->Texto_tag .= "<td>" . $this->s_sol_data_geracao . "</td>\r\n";
   }
   //----- prazo
   function NM_export_prazo()
   {
             $conteudo_x =  $this->prazo;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && $conteudo_x > 0) 
             { 
                 $this->nm_data->SetaData($this->prazo, "YYYY-MM-DD");
                 $this->prazo = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->prazo = NM_charset_to_utf8($this->prazo);
         $this->prazo = str_replace('<', '&lt;', $this->prazo);
         $this->prazo = str_replace('>', '&gt;', $this->prazo);
         $this->Texto_tag .= "<td>" . $this->prazo . "</td>\r\n";
   }
   //----- s_sol_unidade
   function NM_export_s_sol_unidade()
   {
         $this->s_sol_unidade = html_entity_decode($this->s_sol_unidade, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->s_sol_unidade = strip_tags($this->s_sol_unidade);
         $this->s_sol_unidade = NM_charset_to_utf8($this->s_sol_unidade);
         $this->s_sol_unidade = str_replace('<', '&lt;', $this->s_sol_unidade);
         $this->s_sol_unidade = str_replace('>', '&gt;', $this->s_sol_unidade);
         $this->Texto_tag .= "<td>" . $this->s_sol_unidade . "</td>\r\n";
   }
   //----- s_sol_status
   function NM_export_s_sol_status()
   {
         $this->s_sol_status = html_entity_decode($this->s_sol_status, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->s_sol_status = strip_tags($this->s_sol_status);
         $this->s_sol_status = NM_charset_to_utf8($this->s_sol_status);
         $this->s_sol_status = str_replace('<', '&lt;', $this->s_sol_status);
         $this->s_sol_status = str_replace('>', '&gt;', $this->s_sol_status);
         $this->Texto_tag .= "<td>" . $this->s_sol_status . "</td>\r\n";
   }
   //----- lista_gerentes
   function NM_export_lista_gerentes()
   {
         $this->lista_gerentes = html_entity_decode($this->lista_gerentes, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->lista_gerentes = strip_tags($this->lista_gerentes);
         $this->lista_gerentes = NM_charset_to_utf8($this->lista_gerentes);
         $this->lista_gerentes = str_replace('<', '&lt;', $this->lista_gerentes);
         $this->lista_gerentes = str_replace('>', '&gt;', $this->lista_gerentes);
         $this->Texto_tag .= "<td>" . $this->lista_gerentes . "</td>\r\n";
   }
   //----- doc
   function NM_export_doc()
   {
         $this->doc = html_entity_decode($this->doc, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc = strip_tags($this->doc);
         $this->doc = NM_charset_to_utf8($this->doc);
         $this->doc = str_replace('<', '&lt;', $this->doc);
         $this->doc = str_replace('>', '&gt;', $this->doc);
         $this->Texto_tag .= "<td>" . $this->doc . "</td>\r\n";
   }
   //----- conf
   function NM_export_conf()
   {
         $this->conf = html_entity_decode($this->conf, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->conf = strip_tags($this->conf);
         $this->conf = NM_charset_to_utf8($this->conf);
         $this->conf = str_replace('<', '&lt;', $this->conf);
         $this->conf = str_replace('>', '&gt;', $this->conf);
         $this->Texto_tag .= "<td>" . $this->conf . "</td>\r\n";
   }
   //----- exc
   function NM_export_exc()
   {
         $this->exc = html_entity_decode($this->exc, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->exc = strip_tags($this->exc);
         $this->exc = NM_charset_to_utf8($this->exc);
         $this->exc = str_replace('<', '&lt;', $this->exc);
         $this->exc = str_replace('>', '&gt;', $this->exc);
         $this->Texto_tag .= "<td>" . $this->exc . "</td>\r\n";
   }

   //----- 
   function grava_arquivo_rtf()
   {
      global $nm_lang, $doc_wrap;
      $this->Rtf_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $rtf_f       = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      require_once($this->Ini->path_third      . "/rtf_new/document_generator/cl_xml2driver.php"); 
      $text_ok  =  "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\r\n"; 
      $text_ok .=  "<DOC config_file=\"" . $this->Ini->path_third . "/rtf_new/doc_config.inc\" >\r\n"; 
      $text_ok .=  $this->Texto_tag; 
      $text_ok .=  "</DOC>\r\n"; 
      $xml = new nDOCGEN($text_ok,"RTF"); 
      fwrite($rtf_f, $xml->get_result_file());
      fclose($rtf_f);
   }

   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT") {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT") {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "SC_FORMAT_REGION") {
           $this->nm_data->SetaData($dt_in, strtoupper($form_in));
           $prep_out  = (strpos(strtolower($form_in), "dd") !== false) ? "dd" : "";
           $prep_out .= (strpos(strtolower($form_in), "mm") !== false) ? "mm" : "";
           $prep_out .= (strpos(strtolower($form_in), "aa") !== false) ? "aaaa" : "";
           $prep_out .= (strpos(strtolower($form_in), "yy") !== false) ? "aaaa" : "";
           return $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", $prep_out));
       }
       else {
           nm_conv_form_data($dt_out, $form_in, $form_out);
           return $dt_out;
       }
   }
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra'][$path_doc_md5][1] = $this->Tit_doc;
      $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
      if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
          $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
      }
      $this->pb->setProgressbarMessage($Mens_bar);
      $this->pb->setDownloadLink($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $this->pb->setDownloadMd5($path_doc_md5);
      $this->pb->completed();
   }
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_solicitacao_mao_obra'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Geração de Minuta de Contrato :: RTF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}
?>
  <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
  <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
  <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
  <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
  <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/usr__NM__menu_img__NM__favico.ico">
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <?php
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts))
 {
 ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->str_google_fonts ?>" />
 <?php
 }
 ?>
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">RTF</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_solicitacao_mao_obra_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_solicitacao_mao_obra"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="volta_grid"> 
</FORM> 
</BODY>
</HTML>
<?php
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $str_highlight_ini = "";
      $str_highlight_fim = "";
      if(substr($nm_campo, 0, 23) == '<div class="highlight">' && substr($nm_campo, -6) == '</div>')
      {
           $str_highlight_ini = substr($nm_campo, 0, 23);
           $str_highlight_fim = substr($nm_campo, -6);

           $trab_campo = substr($nm_campo, 23, -6);
           $tam_campo  = strlen($trab_campo);
      }      $mask_num = false;
      for ($x=0; $x < strlen($trab_mask); $x++)
      {
          if (substr($trab_mask, $x, 1) == "#")
          {
              $mask_num = true;
              break;
          }
      }
      if ($mask_num )
      {
          $ver_duas = explode(";", $trab_mask);
          if (isset($ver_duas[1]) && !empty($ver_duas[1]))
          {
              $cont1 = count(explode("#", $ver_duas[0])) - 1;
              $cont2 = count(explode("#", $ver_duas[1])) - 1;
              if ($tam_campo >= $cont2)
              {
                  $trab_mask = $ver_duas[1];
              }
              else
              {
                  $trab_mask = $ver_duas[0];
              }
          }
          $tam_mask = strlen($trab_mask);
          $xdados = 0;
          for ($x=0; $x < $tam_mask; $x++)
          {
              if (substr($trab_mask, $x, 1) == "#" && $xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_campo, $xdados, 1);
                  $xdados++;
              }
              elseif ($xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_mask, $x, 1);
              }
          }
          if ($xdados < $tam_campo)
          {
              $trab_saida .= substr($trab_campo, $xdados);
          }
          $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
          return;
      }
      for ($ix = strlen($trab_mask); $ix > 0; $ix--)
      {
           $char_mask = substr($trab_mask, $ix - 1, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               $trab_saida = $char_mask . $trab_saida;
           }
           else
           {
               if ($tam_campo != 0)
               {
                   $trab_saida = substr($trab_campo, $tam_campo - 1, 1) . $trab_saida;
                   $tam_campo--;
               }
               else
               {
                   $trab_saida = "0" . $trab_saida;
               }
           }
      }
      if ($tam_campo != 0)
      {
          $trab_saida = substr($trab_campo, 0, $tam_campo) . $trab_saida;
          $trab_mask  = str_repeat("z", $tam_campo) . $trab_mask;
      }
   
      $iz = 0; 
      for ($ix = 0; $ix < strlen($trab_mask); $ix++)
      {
           $char_mask = substr($trab_mask, $ix, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               if ($char_mask == "." || $char_mask == ",")
               {
                   $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
               }
               else
               {
                   $iz++;
               }
           }
           elseif ($char_mask == "x" || substr($trab_saida, $iz, 1) != "0")
           {
               $ix = strlen($trab_mask) + 1;
           }
           else
           {
               $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
           }
      }
      $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
   } 
function extrairValoresAntesMarcador(array $lista) {
$_SESSION['scriptcase']['grid_solicitacao_mao_obra']['contr_erro'] = 'on';
  
    $marcador = "##@@";
    $resultados = [];

    foreach ($lista as $item) {
        $pos = strpos($item, $marcador);
        if ($pos !== false) {
            $resultados[] = substr($item, 0, $pos);
        } else {
            $resultados[] = ''; 
        }
    }

    return implode(',', $resultados);

$_SESSION['scriptcase']['grid_solicitacao_mao_obra']['contr_erro'] = 'off';
}
function removeTresPrimeirosCaracteres($string)
{
$_SESSION['scriptcase']['grid_solicitacao_mao_obra']['contr_erro'] = 'on';
  
return substr($string, 3);

$_SESSION['scriptcase']['grid_solicitacao_mao_obra']['contr_erro'] = 'off';
}
}

?>
