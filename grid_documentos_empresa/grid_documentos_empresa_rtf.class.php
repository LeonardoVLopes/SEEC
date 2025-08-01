<?php

class grid_documentos_empresa_rtf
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
    return false;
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
          if ($Temp !== false && trim($Temp) != "")
          {
              $this->Arr_result['htmOutput'] = NM_charset_to_utf8($Temp);
          }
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
                   nm_limpa_str_grid_documentos_empresa($cadapar[1]);
                   nm_protect_num_grid_documentos_empresa($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_documentos_empresa']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($id_empresa)) 
      {
          $_SESSION['id_empresa'] = $id_empresa;
          nm_limpa_str_grid_documentos_empresa($_SESSION["id_empresa"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_documentos_empresa_total.class.php"); 
      $this->Tot      = new grid_documentos_empresa_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_documentos_empresa']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_documentos_empresa";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_documentos_empresa.rtf";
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
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->doc_pgrs = (isset($Busca_temp['doc_pgrs'])) ? $Busca_temp['doc_pgrs'] : ""; 
          $tmp_pos = (is_string($this->doc_pgrs)) ? strpos($this->doc_pgrs, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->doc_pgrs))
          {
              $this->doc_pgrs = substr($this->doc_pgrs, 0, $tmp_pos);
          }
          $this->emp_id = (isset($Busca_temp['emp_id'])) ? $Busca_temp['emp_id'] : ""; 
          $tmp_pos = (is_string($this->emp_id)) ? strpos($this->emp_id, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->emp_id))
          {
              $this->emp_id = substr($this->emp_id, 0, $tmp_pos);
          }
          $this->doc_ficha_cadastral = (isset($Busca_temp['doc_ficha_cadastral'])) ? $Busca_temp['doc_ficha_cadastral'] : ""; 
          $tmp_pos = (is_string($this->doc_ficha_cadastral)) ? strpos($this->doc_ficha_cadastral, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->doc_ficha_cadastral))
          {
              $this->doc_ficha_cadastral = substr($this->doc_ficha_cadastral, 0, $tmp_pos);
          }
          $this->doc_solicitacao_mao_obra = (isset($Busca_temp['doc_solicitacao_mao_obra'])) ? $Busca_temp['doc_solicitacao_mao_obra'] : ""; 
          $tmp_pos = (is_string($this->doc_solicitacao_mao_obra)) ? strpos($this->doc_solicitacao_mao_obra, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->doc_solicitacao_mao_obra))
          {
              $this->doc_solicitacao_mao_obra = substr($this->doc_solicitacao_mao_obra, 0, $tmp_pos);
          }
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['doc_ficha_cadastral'])) ? $this->New_label['doc_ficha_cadastral'] : "<b>1.</b>Ficha Cadastral"; 
          if ($Cada_col == "doc_ficha_cadastral" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_ficha_cadastral'])) ? $this->New_label['pdf_ficha_cadastral'] : ""; 
          if ($Cada_col == "pdf_ficha_cadastral" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_solicitacao_mao_obra'])) ? $this->New_label['doc_solicitacao_mao_obra'] : "<b>2.</b>Solicitação Mão Obra"; 
          if ($Cada_col == "doc_solicitacao_mao_obra" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_solicitacao'])) ? $this->New_label['pdf_solicitacao'] : ""; 
          if ($Cada_col == "pdf_solicitacao" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_extrato_esocial'])) ? $this->New_label['doc_extrato_esocial'] : "<b>3.</b>Extrato E-Social"; 
          if ($Cada_col == "doc_extrato_esocial" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_extrato'])) ? $this->New_label['pdf_extrato'] : ""; 
          if ($Cada_col == "pdf_extrato" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_estatuto'])) ? $this->New_label['doc_estatuto'] : "<b>4.</b>Estatuto"; 
          if ($Cada_col == "doc_estatuto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_estatuto'])) ? $this->New_label['pdf_estatuto'] : ""; 
          if ($Cada_col == "pdf_estatuto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_cedula_identidade'])) ? $this->New_label['doc_cedula_identidade'] : "<b>5.</b>Cédula Identidade"; 
          if ($Cada_col == "doc_cedula_identidade" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_identidade'])) ? $this->New_label['pdf_identidade'] : ""; 
          if ($Cada_col == "pdf_identidade" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_cnpj'])) ? $this->New_label['doc_cnpj'] : "<b>6.</b>CNPJ"; 
          if ($Cada_col == "doc_cnpj" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_cnpj'])) ? $this->New_label['pdf_cnpj'] : ""; 
          if ($Cada_col == "pdf_cnpj" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_endereco'])) ? $this->New_label['doc_endereco'] : "<b>7.</b>Endereço"; 
          if ($Cada_col == "doc_endereco" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_endereco'])) ? $this->New_label['pdf_endereco'] : ""; 
          if ($Cada_col == "pdf_endereco" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_ramo_atividade'])) ? $this->New_label['doc_ramo_atividade'] : "<b>8.</b>Ramo Atividade"; 
          if ($Cada_col == "doc_ramo_atividade" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_ramo'])) ? $this->New_label['pdf_ramo'] : ""; 
          if ($Cada_col == "pdf_ramo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_licenca_ambiental'])) ? $this->New_label['doc_licenca_ambiental'] : "<b>9.</b>Licença Ambiental"; 
          if ($Cada_col == "doc_licenca_ambiental" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_licenca_ambiental'])) ? $this->New_label['pdf_licenca_ambiental'] : ""; 
          if ($Cada_col == "pdf_licenca_ambiental" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_falencia'])) ? $this->New_label['doc_falencia'] : "<b>10.</b>Falência"; 
          if ($Cada_col == "doc_falencia" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_falencia'])) ? $this->New_label['pdf_falencia'] : ""; 
          if ($Cada_col == "pdf_falencia" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_crf_fgts'])) ? $this->New_label['doc_crf_fgts'] : "<b>11.</b>CRF FGTS"; 
          if ($Cada_col == "doc_crf_fgts" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_crf_fgts'])) ? $this->New_label['pdf_crf_fgts'] : ""; 
          if ($Cada_col == "pdf_crf_fgts" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_cndt'])) ? $this->New_label['doc_cndt'] : "<b>12.</b>CNDT"; 
          if ($Cada_col == "doc_cndt" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_cndt'])) ? $this->New_label['pdf_cndt'] : ""; 
          if ($Cada_col == "pdf_cndt" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_tributos_federais'])) ? $this->New_label['doc_tributos_federais'] : "<b>13.</b>Tributos Federais"; 
          if ($Cada_col == "doc_tributos_federais" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_tributos_federais'])) ? $this->New_label['pdf_tributos_federais'] : ""; 
          if ($Cada_col == "pdf_tributos_federais" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_cadin'])) ? $this->New_label['doc_cadin'] : "<b>14.</b>CADIN"; 
          if ($Cada_col == "doc_cadin" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_cadin'])) ? $this->New_label['pdf_cadin'] : ""; 
          if ($Cada_col == "pdf_cadin" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_pgrs'])) ? $this->New_label['doc_pgrs'] : "<b>15.</b>PGRS"; 
          if ($Cada_col == "doc_pgrs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pdf_pgrs'])) ? $this->New_label['pdf_pgrs'] : ""; 
          if ($Cada_col == "pdf_pgrs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $nmgp_select = "SELECT doc_ficha_cadastral, doc_solicitacao_mao_obra, doc_extrato_esocial, doc_estatuto, doc_cedula_identidade, doc_cnpj, doc_endereco, doc_ramo_atividade, doc_licenca_ambiental, doc_falencia, doc_crf_fgts, doc_cndt, doc_tributos_federais, doc_cadin, doc_pgrs, emp_id from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT doc_ficha_cadastral, doc_solicitacao_mao_obra, doc_extrato_esocial, doc_estatuto, doc_cedula_identidade, doc_cnpj, doc_endereco, doc_ramo_atividade, doc_licenca_ambiental, doc_falencia, doc_crf_fgts, doc_cndt, doc_tributos_federais, doc_cadin, doc_pgrs, emp_id from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT doc_ficha_cadastral, doc_solicitacao_mao_obra, doc_extrato_esocial, doc_estatuto, doc_cedula_identidade, doc_cnpj, doc_endereco, doc_ramo_atividade, doc_licenca_ambiental, doc_falencia, doc_crf_fgts, doc_cndt, doc_tributos_federais, doc_cadin, doc_pgrs, emp_id from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT doc_ficha_cadastral, doc_solicitacao_mao_obra, doc_extrato_esocial, doc_estatuto, doc_cedula_identidade, doc_cnpj, doc_endereco, doc_ramo_atividade, doc_licenca_ambiental, doc_falencia, doc_crf_fgts, doc_cndt, doc_tributos_federais, doc_cadin, doc_pgrs, emp_id from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT doc_ficha_cadastral, doc_solicitacao_mao_obra, doc_extrato_esocial, doc_estatuto, doc_cedula_identidade, doc_cnpj, doc_endereco, doc_ramo_atividade, doc_licenca_ambiental, doc_falencia, doc_crf_fgts, doc_cndt, doc_tributos_federais, doc_cadin, doc_pgrs, emp_id from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT doc_ficha_cadastral, doc_solicitacao_mao_obra, doc_extrato_esocial, doc_estatuto, doc_cedula_identidade, doc_cnpj, doc_endereco, doc_ramo_atividade, doc_licenca_ambiental, doc_falencia, doc_crf_fgts, doc_cndt, doc_tributos_federais, doc_cadin, doc_pgrs, emp_id from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['order_grid'];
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
         $this->doc_ficha_cadastral = $rs->fields[0] ;  
         $this->doc_solicitacao_mao_obra = $rs->fields[1] ;  
         $this->doc_extrato_esocial = $rs->fields[2] ;  
         $this->doc_estatuto = $rs->fields[3] ;  
         $this->doc_cedula_identidade = $rs->fields[4] ;  
         $this->doc_cnpj = $rs->fields[5] ;  
         $this->doc_endereco = $rs->fields[6] ;  
         $this->doc_ramo_atividade = $rs->fields[7] ;  
         $this->doc_licenca_ambiental = $rs->fields[8] ;  
         $this->doc_falencia = $rs->fields[9] ;  
         $this->doc_crf_fgts = $rs->fields[10] ;  
         $this->doc_cndt = $rs->fields[11] ;  
         $this->doc_tributos_federais = $rs->fields[12] ;  
         $this->doc_cadin = $rs->fields[13] ;  
         $this->doc_pgrs = $rs->fields[14] ;  
         $this->emp_id = $rs->fields[15] ;  
         $this->emp_id = (string)$this->emp_id;
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_documentos_empresa']['contr_erro'] = 'on';
if (!isset($_SESSION['id_empresa'])) {$_SESSION['id_empresa'] = "";}
if (!isset($this->sc_temp_id_empresa)) {$this->sc_temp_id_empresa = (isset($_SESSION['id_empresa'])) ? $_SESSION['id_empresa'] : "";}
 $this->emp_id  = $this->sc_temp_id_empresa;

$doc1 = $this->doc_ficha_cadastral ;
$doc2 = $this->doc_solicitacao_mao_obra ;
$doc3 = $this->doc_extrato_esocial ;
$doc4 = $this->doc_estatuto ;
$doc5 = $this->doc_cedula_identidade ;
$doc6 = $this->doc_cnpj ;
$doc7 = $this->doc_endereco ;
$doc8 = $this->doc_ramo_atividade ;
$doc9 = $this->doc_licenca_ambiental ;
$doc10 = $this->doc_falencia ;
$doc11 = $this->doc_crf_fgts ;
$doc12 = $this->doc_cndt ;
$doc13 = $this->doc_tributos_federais ;
$doc14 = $this->doc_cadin ;
$doc15 = $this->doc_pgrs ;

$var1 = "http://10.14.30.23/scriptcase/file/doc/$doc1";
$var2 = "http://10.14.30.23/scriptcase/file/doc/$doc2";
$var3 = "http://10.14.30.23/scriptcase/file/doc/$doc3";
$var4 = "http://10.14.30.23/scriptcase/file/doc/$doc4";
$var5 = "http://10.14.30.23/scriptcase/file/doc/$doc5";
$var6 = "http://10.14.30.23/scriptcase/file/doc/$doc6";
$var7 = "http://10.14.30.23/scriptcase/file/doc/$doc7";
$var8 = "http://10.14.30.23/scriptcase/file/doc/$doc8";
$var9 = "http://10.14.30.23/scriptcase/file/doc/$doc9";
$var10 = "http://10.14.30.23/scriptcase/file/doc/$doc10";
$var11 = "http://10.14.30.23/scriptcase/file/doc/$doc11";
$var12 = "http://10.14.30.23/scriptcase/file/doc/$doc12";
$var13 = "http://10.14.30.23/scriptcase/file/doc/$doc13";
$var14 = "http://10.14.30.23/scriptcase/file/doc/$doc14";
$var15 = "http://10.14.30.23/scriptcase/file/doc/$doc15";



$img = '<img src="../_lib/img/pdf_n.png" width="30px"/>';
	
if(empty($doc1)) {
$this->pdf_ficha_cadastral  = '';
}else{
$this->pdf_ficha_cadastral  =  "<a href='$var1' target='_blank'> $img</a>";
}

if(empty($doc2)) {
$this->pdf_solicitacao  = '';
}else{
$this->pdf_solicitacao  = "<a href='$var2' target='_blank'> $img</a>";
}

if(empty($doc3)) {
$this->pdf_extrato  = '';
}else{
$this->pdf_extrato  = "<a href='$var3' target='_blank'> $img</a>";
}

if(empty($doc4)) {
$this->pdf_estatuto  = '';
}else{
$this->pdf_estatuto  = "<a href='$var4' target='_blank'> $img</a>";
}

if(empty($doc5)) {
$this->pdf_identidade  = '';
}else{
$this->pdf_identidade  = "<a href='$var5' target='_blank'> $img</a>";
}

if(empty($doc6)) {
$this->pdf_cnpj  = '';
}else{
$this->pdf_cnpj  = "<a href='$var6' target='_blank'> $img</a>";
}

if(empty($doc7)) {
$this->pdf_endereco  = '';
}else{
$this->pdf_endereco  = "<a href='$var7' target='_blank'> $img</a>";
}

if(empty($doc8)) {
$this->pdf_ramo  = '';
}else{
$this->pdf_ramo  = "<a href='$var8' target='_blank'> $img</a>";
}

if(empty($doc9)) {
$this->pdf_licenca_ambiental  = '';
}else{
$this->pdf_licenca_ambiental  = "<a href='$var9' target='_blank'> $img</a>";
}

if(empty($doc10)) {
$this->pdf_falencia  = '';
}else{
$this->pdf_falencia  = "<a href='$var10' target='_blank'> $img</a>";
}

if(empty($doc11)) {
$this->pdf_crf_fgts  = '';
}else{
$this->pdf_crf_fgts  = "<a href='$var11' target='_blank'> $img</a>";
}

if(empty($doc12)) {
$this->pdf_cndt  = '';
}else{
$this->pdf_cndt  = "<a href='$var12' target='_blank'> $img</a>";
}

if(empty($doc13)) {
$this->pdf_tributos_federais  = '';
}else{
$this->pdf_tributos_federais  = "<a href='$var13' target='_blank'> $img</a>";
}

if(empty($doc14)) {
$this->pdf_cadin  = '';
}else{
$this->pdf_cadin  = "<a href='$var14' target='_blank'> $img</a>";
}

if(empty($doc15)) {
$this->pdf_pgrs  = '';
}else{
$this->pdf_pgrs  = "<a href='$var15' target='_blank'> $img</a>";
}







if (isset($this->sc_temp_id_empresa)) {$_SESSION['id_empresa'] = $this->sc_temp_id_empresa;}
$_SESSION['scriptcase']['grid_documentos_empresa']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- doc_ficha_cadastral
   function NM_export_doc_ficha_cadastral()
   {
         $this->doc_ficha_cadastral = html_entity_decode($this->doc_ficha_cadastral, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_ficha_cadastral = strip_tags($this->doc_ficha_cadastral);
         $this->doc_ficha_cadastral = NM_charset_to_utf8($this->doc_ficha_cadastral);
         $this->doc_ficha_cadastral = str_replace('<', '&lt;', $this->doc_ficha_cadastral);
         $this->doc_ficha_cadastral = str_replace('>', '&gt;', $this->doc_ficha_cadastral);
         $this->Texto_tag .= "<td>" . $this->doc_ficha_cadastral . "</td>\r\n";
   }
   //----- pdf_ficha_cadastral
   function NM_export_pdf_ficha_cadastral()
   {
         $this->pdf_ficha_cadastral = html_entity_decode($this->pdf_ficha_cadastral, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_ficha_cadastral = strip_tags($this->pdf_ficha_cadastral);
         $this->pdf_ficha_cadastral = NM_charset_to_utf8($this->pdf_ficha_cadastral);
         $this->pdf_ficha_cadastral = str_replace('<', '&lt;', $this->pdf_ficha_cadastral);
         $this->pdf_ficha_cadastral = str_replace('>', '&gt;', $this->pdf_ficha_cadastral);
         $this->Texto_tag .= "<td>" . $this->pdf_ficha_cadastral . "</td>\r\n";
   }
   //----- doc_solicitacao_mao_obra
   function NM_export_doc_solicitacao_mao_obra()
   {
         $this->doc_solicitacao_mao_obra = html_entity_decode($this->doc_solicitacao_mao_obra, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_solicitacao_mao_obra = strip_tags($this->doc_solicitacao_mao_obra);
         $this->doc_solicitacao_mao_obra = NM_charset_to_utf8($this->doc_solicitacao_mao_obra);
         $this->doc_solicitacao_mao_obra = str_replace('<', '&lt;', $this->doc_solicitacao_mao_obra);
         $this->doc_solicitacao_mao_obra = str_replace('>', '&gt;', $this->doc_solicitacao_mao_obra);
         $this->Texto_tag .= "<td>" . $this->doc_solicitacao_mao_obra . "</td>\r\n";
   }
   //----- pdf_solicitacao
   function NM_export_pdf_solicitacao()
   {
         $this->pdf_solicitacao = html_entity_decode($this->pdf_solicitacao, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_solicitacao = strip_tags($this->pdf_solicitacao);
         $this->pdf_solicitacao = NM_charset_to_utf8($this->pdf_solicitacao);
         $this->pdf_solicitacao = str_replace('<', '&lt;', $this->pdf_solicitacao);
         $this->pdf_solicitacao = str_replace('>', '&gt;', $this->pdf_solicitacao);
         $this->Texto_tag .= "<td>" . $this->pdf_solicitacao . "</td>\r\n";
   }
   //----- doc_extrato_esocial
   function NM_export_doc_extrato_esocial()
   {
         $this->doc_extrato_esocial = html_entity_decode($this->doc_extrato_esocial, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_extrato_esocial = strip_tags($this->doc_extrato_esocial);
         $this->doc_extrato_esocial = NM_charset_to_utf8($this->doc_extrato_esocial);
         $this->doc_extrato_esocial = str_replace('<', '&lt;', $this->doc_extrato_esocial);
         $this->doc_extrato_esocial = str_replace('>', '&gt;', $this->doc_extrato_esocial);
         $this->Texto_tag .= "<td>" . $this->doc_extrato_esocial . "</td>\r\n";
   }
   //----- pdf_extrato
   function NM_export_pdf_extrato()
   {
         $this->pdf_extrato = html_entity_decode($this->pdf_extrato, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_extrato = strip_tags($this->pdf_extrato);
         $this->pdf_extrato = NM_charset_to_utf8($this->pdf_extrato);
         $this->pdf_extrato = str_replace('<', '&lt;', $this->pdf_extrato);
         $this->pdf_extrato = str_replace('>', '&gt;', $this->pdf_extrato);
         $this->Texto_tag .= "<td>" . $this->pdf_extrato . "</td>\r\n";
   }
   //----- doc_estatuto
   function NM_export_doc_estatuto()
   {
         $this->doc_estatuto = html_entity_decode($this->doc_estatuto, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_estatuto = strip_tags($this->doc_estatuto);
         $this->doc_estatuto = NM_charset_to_utf8($this->doc_estatuto);
         $this->doc_estatuto = str_replace('<', '&lt;', $this->doc_estatuto);
         $this->doc_estatuto = str_replace('>', '&gt;', $this->doc_estatuto);
         $this->Texto_tag .= "<td>" . $this->doc_estatuto . "</td>\r\n";
   }
   //----- pdf_estatuto
   function NM_export_pdf_estatuto()
   {
         $this->pdf_estatuto = html_entity_decode($this->pdf_estatuto, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_estatuto = strip_tags($this->pdf_estatuto);
         $this->pdf_estatuto = NM_charset_to_utf8($this->pdf_estatuto);
         $this->pdf_estatuto = str_replace('<', '&lt;', $this->pdf_estatuto);
         $this->pdf_estatuto = str_replace('>', '&gt;', $this->pdf_estatuto);
         $this->Texto_tag .= "<td>" . $this->pdf_estatuto . "</td>\r\n";
   }
   //----- doc_cedula_identidade
   function NM_export_doc_cedula_identidade()
   {
         $this->doc_cedula_identidade = html_entity_decode($this->doc_cedula_identidade, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_cedula_identidade = strip_tags($this->doc_cedula_identidade);
         $this->doc_cedula_identidade = NM_charset_to_utf8($this->doc_cedula_identidade);
         $this->doc_cedula_identidade = str_replace('<', '&lt;', $this->doc_cedula_identidade);
         $this->doc_cedula_identidade = str_replace('>', '&gt;', $this->doc_cedula_identidade);
         $this->Texto_tag .= "<td>" . $this->doc_cedula_identidade . "</td>\r\n";
   }
   //----- pdf_identidade
   function NM_export_pdf_identidade()
   {
         $this->pdf_identidade = html_entity_decode($this->pdf_identidade, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_identidade = strip_tags($this->pdf_identidade);
         $this->pdf_identidade = NM_charset_to_utf8($this->pdf_identidade);
         $this->pdf_identidade = str_replace('<', '&lt;', $this->pdf_identidade);
         $this->pdf_identidade = str_replace('>', '&gt;', $this->pdf_identidade);
         $this->Texto_tag .= "<td>" . $this->pdf_identidade . "</td>\r\n";
   }
   //----- doc_cnpj
   function NM_export_doc_cnpj()
   {
         $this->doc_cnpj = html_entity_decode($this->doc_cnpj, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_cnpj = strip_tags($this->doc_cnpj);
         $this->doc_cnpj = NM_charset_to_utf8($this->doc_cnpj);
         $this->doc_cnpj = str_replace('<', '&lt;', $this->doc_cnpj);
         $this->doc_cnpj = str_replace('>', '&gt;', $this->doc_cnpj);
         $this->Texto_tag .= "<td>" . $this->doc_cnpj . "</td>\r\n";
   }
   //----- pdf_cnpj
   function NM_export_pdf_cnpj()
   {
         $this->pdf_cnpj = html_entity_decode($this->pdf_cnpj, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_cnpj = strip_tags($this->pdf_cnpj);
         $this->pdf_cnpj = NM_charset_to_utf8($this->pdf_cnpj);
         $this->pdf_cnpj = str_replace('<', '&lt;', $this->pdf_cnpj);
         $this->pdf_cnpj = str_replace('>', '&gt;', $this->pdf_cnpj);
         $this->Texto_tag .= "<td>" . $this->pdf_cnpj . "</td>\r\n";
   }
   //----- doc_endereco
   function NM_export_doc_endereco()
   {
         $this->doc_endereco = html_entity_decode($this->doc_endereco, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_endereco = strip_tags($this->doc_endereco);
         $this->doc_endereco = NM_charset_to_utf8($this->doc_endereco);
         $this->doc_endereco = str_replace('<', '&lt;', $this->doc_endereco);
         $this->doc_endereco = str_replace('>', '&gt;', $this->doc_endereco);
         $this->Texto_tag .= "<td>" . $this->doc_endereco . "</td>\r\n";
   }
   //----- pdf_endereco
   function NM_export_pdf_endereco()
   {
         $this->pdf_endereco = html_entity_decode($this->pdf_endereco, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_endereco = strip_tags($this->pdf_endereco);
         $this->pdf_endereco = NM_charset_to_utf8($this->pdf_endereco);
         $this->pdf_endereco = str_replace('<', '&lt;', $this->pdf_endereco);
         $this->pdf_endereco = str_replace('>', '&gt;', $this->pdf_endereco);
         $this->Texto_tag .= "<td>" . $this->pdf_endereco . "</td>\r\n";
   }
   //----- doc_ramo_atividade
   function NM_export_doc_ramo_atividade()
   {
         $this->doc_ramo_atividade = html_entity_decode($this->doc_ramo_atividade, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_ramo_atividade = strip_tags($this->doc_ramo_atividade);
         $this->doc_ramo_atividade = NM_charset_to_utf8($this->doc_ramo_atividade);
         $this->doc_ramo_atividade = str_replace('<', '&lt;', $this->doc_ramo_atividade);
         $this->doc_ramo_atividade = str_replace('>', '&gt;', $this->doc_ramo_atividade);
         $this->Texto_tag .= "<td>" . $this->doc_ramo_atividade . "</td>\r\n";
   }
   //----- pdf_ramo
   function NM_export_pdf_ramo()
   {
         $this->pdf_ramo = html_entity_decode($this->pdf_ramo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_ramo = strip_tags($this->pdf_ramo);
         $this->pdf_ramo = NM_charset_to_utf8($this->pdf_ramo);
         $this->pdf_ramo = str_replace('<', '&lt;', $this->pdf_ramo);
         $this->pdf_ramo = str_replace('>', '&gt;', $this->pdf_ramo);
         $this->Texto_tag .= "<td>" . $this->pdf_ramo . "</td>\r\n";
   }
   //----- doc_licenca_ambiental
   function NM_export_doc_licenca_ambiental()
   {
         $this->doc_licenca_ambiental = html_entity_decode($this->doc_licenca_ambiental, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_licenca_ambiental = strip_tags($this->doc_licenca_ambiental);
         $this->doc_licenca_ambiental = NM_charset_to_utf8($this->doc_licenca_ambiental);
         $this->doc_licenca_ambiental = str_replace('<', '&lt;', $this->doc_licenca_ambiental);
         $this->doc_licenca_ambiental = str_replace('>', '&gt;', $this->doc_licenca_ambiental);
         $this->Texto_tag .= "<td>" . $this->doc_licenca_ambiental . "</td>\r\n";
   }
   //----- pdf_licenca_ambiental
   function NM_export_pdf_licenca_ambiental()
   {
         $this->pdf_licenca_ambiental = html_entity_decode($this->pdf_licenca_ambiental, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_licenca_ambiental = strip_tags($this->pdf_licenca_ambiental);
         $this->pdf_licenca_ambiental = NM_charset_to_utf8($this->pdf_licenca_ambiental);
         $this->pdf_licenca_ambiental = str_replace('<', '&lt;', $this->pdf_licenca_ambiental);
         $this->pdf_licenca_ambiental = str_replace('>', '&gt;', $this->pdf_licenca_ambiental);
         $this->Texto_tag .= "<td>" . $this->pdf_licenca_ambiental . "</td>\r\n";
   }
   //----- doc_falencia
   function NM_export_doc_falencia()
   {
         $this->doc_falencia = html_entity_decode($this->doc_falencia, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_falencia = strip_tags($this->doc_falencia);
         $this->doc_falencia = NM_charset_to_utf8($this->doc_falencia);
         $this->doc_falencia = str_replace('<', '&lt;', $this->doc_falencia);
         $this->doc_falencia = str_replace('>', '&gt;', $this->doc_falencia);
         $this->Texto_tag .= "<td>" . $this->doc_falencia . "</td>\r\n";
   }
   //----- pdf_falencia
   function NM_export_pdf_falencia()
   {
         $this->pdf_falencia = html_entity_decode($this->pdf_falencia, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_falencia = strip_tags($this->pdf_falencia);
         $this->pdf_falencia = NM_charset_to_utf8($this->pdf_falencia);
         $this->pdf_falencia = str_replace('<', '&lt;', $this->pdf_falencia);
         $this->pdf_falencia = str_replace('>', '&gt;', $this->pdf_falencia);
         $this->Texto_tag .= "<td>" . $this->pdf_falencia . "</td>\r\n";
   }
   //----- doc_crf_fgts
   function NM_export_doc_crf_fgts()
   {
         $this->doc_crf_fgts = html_entity_decode($this->doc_crf_fgts, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_crf_fgts = strip_tags($this->doc_crf_fgts);
         $this->doc_crf_fgts = NM_charset_to_utf8($this->doc_crf_fgts);
         $this->doc_crf_fgts = str_replace('<', '&lt;', $this->doc_crf_fgts);
         $this->doc_crf_fgts = str_replace('>', '&gt;', $this->doc_crf_fgts);
         $this->Texto_tag .= "<td>" . $this->doc_crf_fgts . "</td>\r\n";
   }
   //----- pdf_crf_fgts
   function NM_export_pdf_crf_fgts()
   {
         $this->pdf_crf_fgts = html_entity_decode($this->pdf_crf_fgts, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_crf_fgts = strip_tags($this->pdf_crf_fgts);
         $this->pdf_crf_fgts = NM_charset_to_utf8($this->pdf_crf_fgts);
         $this->pdf_crf_fgts = str_replace('<', '&lt;', $this->pdf_crf_fgts);
         $this->pdf_crf_fgts = str_replace('>', '&gt;', $this->pdf_crf_fgts);
         $this->Texto_tag .= "<td>" . $this->pdf_crf_fgts . "</td>\r\n";
   }
   //----- doc_cndt
   function NM_export_doc_cndt()
   {
         $this->doc_cndt = html_entity_decode($this->doc_cndt, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_cndt = strip_tags($this->doc_cndt);
         $this->doc_cndt = NM_charset_to_utf8($this->doc_cndt);
         $this->doc_cndt = str_replace('<', '&lt;', $this->doc_cndt);
         $this->doc_cndt = str_replace('>', '&gt;', $this->doc_cndt);
         $this->Texto_tag .= "<td>" . $this->doc_cndt . "</td>\r\n";
   }
   //----- pdf_cndt
   function NM_export_pdf_cndt()
   {
         $this->pdf_cndt = html_entity_decode($this->pdf_cndt, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_cndt = strip_tags($this->pdf_cndt);
         $this->pdf_cndt = NM_charset_to_utf8($this->pdf_cndt);
         $this->pdf_cndt = str_replace('<', '&lt;', $this->pdf_cndt);
         $this->pdf_cndt = str_replace('>', '&gt;', $this->pdf_cndt);
         $this->Texto_tag .= "<td>" . $this->pdf_cndt . "</td>\r\n";
   }
   //----- doc_tributos_federais
   function NM_export_doc_tributos_federais()
   {
         $this->doc_tributos_federais = html_entity_decode($this->doc_tributos_federais, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_tributos_federais = strip_tags($this->doc_tributos_federais);
         $this->doc_tributos_federais = NM_charset_to_utf8($this->doc_tributos_federais);
         $this->doc_tributos_federais = str_replace('<', '&lt;', $this->doc_tributos_federais);
         $this->doc_tributos_federais = str_replace('>', '&gt;', $this->doc_tributos_federais);
         $this->Texto_tag .= "<td>" . $this->doc_tributos_federais . "</td>\r\n";
   }
   //----- pdf_tributos_federais
   function NM_export_pdf_tributos_federais()
   {
         $this->pdf_tributos_federais = html_entity_decode($this->pdf_tributos_federais, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_tributos_federais = strip_tags($this->pdf_tributos_federais);
         $this->pdf_tributos_federais = NM_charset_to_utf8($this->pdf_tributos_federais);
         $this->pdf_tributos_federais = str_replace('<', '&lt;', $this->pdf_tributos_federais);
         $this->pdf_tributos_federais = str_replace('>', '&gt;', $this->pdf_tributos_federais);
         $this->Texto_tag .= "<td>" . $this->pdf_tributos_federais . "</td>\r\n";
   }
   //----- doc_cadin
   function NM_export_doc_cadin()
   {
         $this->doc_cadin = html_entity_decode($this->doc_cadin, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_cadin = strip_tags($this->doc_cadin);
         $this->doc_cadin = NM_charset_to_utf8($this->doc_cadin);
         $this->doc_cadin = str_replace('<', '&lt;', $this->doc_cadin);
         $this->doc_cadin = str_replace('>', '&gt;', $this->doc_cadin);
         $this->Texto_tag .= "<td>" . $this->doc_cadin . "</td>\r\n";
   }
   //----- pdf_cadin
   function NM_export_pdf_cadin()
   {
         $this->pdf_cadin = html_entity_decode($this->pdf_cadin, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_cadin = strip_tags($this->pdf_cadin);
         $this->pdf_cadin = NM_charset_to_utf8($this->pdf_cadin);
         $this->pdf_cadin = str_replace('<', '&lt;', $this->pdf_cadin);
         $this->pdf_cadin = str_replace('>', '&gt;', $this->pdf_cadin);
         $this->Texto_tag .= "<td>" . $this->pdf_cadin . "</td>\r\n";
   }
   //----- doc_pgrs
   function NM_export_doc_pgrs()
   {
         $this->doc_pgrs = html_entity_decode($this->doc_pgrs, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_pgrs = strip_tags($this->doc_pgrs);
         $this->doc_pgrs = NM_charset_to_utf8($this->doc_pgrs);
         $this->doc_pgrs = str_replace('<', '&lt;', $this->doc_pgrs);
         $this->doc_pgrs = str_replace('>', '&gt;', $this->doc_pgrs);
         $this->Texto_tag .= "<td>" . $this->doc_pgrs . "</td>\r\n";
   }
   //----- pdf_pgrs
   function NM_export_pdf_pgrs()
   {
         $this->pdf_pgrs = html_entity_decode($this->pdf_pgrs, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pdf_pgrs = strip_tags($this->pdf_pgrs);
         $this->pdf_pgrs = NM_charset_to_utf8($this->pdf_pgrs);
         $this->pdf_pgrs = str_replace('<', '&lt;', $this->pdf_pgrs);
         $this->pdf_pgrs = str_replace('>', '&gt;', $this->pdf_pgrs);
         $this->Texto_tag .= "<td>" . $this->pdf_pgrs . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_documentos_empresa'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Documentos da Empresa :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_documentos_empresa_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_documentos_empresa"> 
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
}

?>
