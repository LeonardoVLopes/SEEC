<?php

class grid_unidades_detalhes_rtf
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
                   nm_limpa_str_grid_unidades_detalhes($cadapar[1]);
                   nm_protect_num_grid_unidades_detalhes($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_unidades_detalhes']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (!isset($ID_UNIDADE) && isset($id_unidade)) 
      {
         $ID_UNIDADE = $id_unidade;
      }
      if (isset($ID_UNIDADE)) 
      {
          $_SESSION['ID_UNIDADE'] = $ID_UNIDADE;
          nm_limpa_str_grid_unidades_detalhes($_SESSION["ID_UNIDADE"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_unidades_detalhes_total.class.php"); 
      $this->Tot      = new grid_unidades_detalhes_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_unidades_detalhes']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_unidades_detalhes";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_unidades_detalhes.rtf";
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
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->uni_id = (isset($Busca_temp['uni_id'])) ? $Busca_temp['uni_id'] : ""; 
          $tmp_pos = (is_string($this->uni_id)) ? strpos($this->uni_id, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->uni_id))
          {
              $this->uni_id = substr($this->uni_id, 0, $tmp_pos);
          }
          $this->uni_apelido = (isset($Busca_temp['uni_apelido'])) ? $Busca_temp['uni_apelido'] : ""; 
          $tmp_pos = (is_string($this->uni_apelido)) ? strpos($this->uni_apelido, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->uni_apelido))
          {
              $this->uni_apelido = substr($this->uni_apelido, 0, $tmp_pos);
          }
          $this->uni_nome = (isset($Busca_temp['uni_nome'])) ? $Busca_temp['uni_nome'] : ""; 
          $tmp_pos = (is_string($this->uni_nome)) ? strpos($this->uni_nome, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->uni_nome))
          {
              $this->uni_nome = substr($this->uni_nome, 0, $tmp_pos);
          }
          $this->uni_cnpj = (isset($Busca_temp['uni_cnpj'])) ? $Busca_temp['uni_cnpj'] : ""; 
          $tmp_pos = (is_string($this->uni_cnpj)) ? strpos($this->uni_cnpj, "##@@") : false;
          if ($tmp_pos !== false && !is_array($this->uni_cnpj))
          {
              $this->uni_cnpj = substr($this->uni_cnpj, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_unidades_detalhes']['contr_erro'] = 'on';
if (!isset($_SESSION['ID_UNIDADE'])) {$_SESSION['ID_UNIDADE'] = "";}
if (!isset($this->sc_temp_ID_UNIDADE)) {$this->sc_temp_ID_UNIDADE = (isset($_SESSION['ID_UNIDADE'])) ? $_SESSION['ID_UNIDADE'] : "";}
 print("
<style>
	.scGridPage{
		background-color: #d3d3d3;
	}
</style>
");

$this->nm_where_dinamico = " AND uni_id = $this->sc_temp_ID_UNIDADE";
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_dinamico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_dinamico'] != $this->nm_where_dinamico) {
    $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_dinamico'] = $this->nm_where_dinamico;
    unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['inicio']);
}

if (isset($this->sc_temp_ID_UNIDADE)) {$_SESSION['ID_UNIDADE'] = $this->sc_temp_ID_UNIDADE;}
$_SESSION['scriptcase']['grid_unidades_detalhes']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['uni_id'])) ? $this->New_label['uni_id'] : "Código"; 
          if ($Cada_col == "uni_id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_apelido'])) ? $this->New_label['uni_apelido'] : "Unidade Prisional"; 
          if ($Cada_col == "uni_apelido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_nome'])) ? $this->New_label['uni_nome'] : "Nome Completo"; 
          if ($Cada_col == "uni_nome" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_cnpj'])) ? $this->New_label['uni_cnpj'] : "CNPJ"; 
          if ($Cada_col == "uni_cnpj" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_endereco'])) ? $this->New_label['uni_endereco'] : "Endereço"; 
          if ($Cada_col == "uni_endereco" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_municipio'])) ? $this->New_label['uni_municipio'] : "Cidade"; 
          if ($Cada_col == "uni_municipio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_cep'])) ? $this->New_label['uni_cep'] : "CEP"; 
          if ($Cada_col == "uni_cep" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['unid_telefone'])) ? $this->New_label['unid_telefone'] : "Telefone"; 
          if ($Cada_col == "unid_telefone" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_agencia'])) ? $this->New_label['uni_agencia'] : "Agencia"; 
          if ($Cada_col == "uni_agencia" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_conta'])) ? $this->New_label['uni_conta'] : "Conta"; 
          if ($Cada_col == "uni_conta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_geral'])) ? $this->New_label['uni_dire_geral'] : "Diretor Geral"; 
          if ($Cada_col == "uni_dire_geral" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_geral_rg'])) ? $this->New_label['uni_dire_geral_rg'] : "RG"; 
          if ($Cada_col == "uni_dire_geral_rg" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_geral_orgao'])) ? $this->New_label['uni_dire_geral_orgao'] : "Órgão Emissor "; 
          if ($Cada_col == "uni_dire_geral_orgao" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_geral_cpf'])) ? $this->New_label['uni_dire_geral_cpf'] : "CPF"; 
          if ($Cada_col == "uni_dire_geral_cpf" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_geral_email'])) ? $this->New_label['uni_dire_geral_email'] : "E-mail"; 
          if ($Cada_col == "uni_dire_geral_email" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_geral_tel'])) ? $this->New_label['uni_dire_geral_tel'] : "Telefone"; 
          if ($Cada_col == "uni_dire_geral_tel" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_prod'])) ? $this->New_label['uni_dire_prod'] : "Diretor de Produção"; 
          if ($Cada_col == "uni_dire_prod" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_prod_tel'])) ? $this->New_label['uni_dire_prod_tel'] : "Telefone"; 
          if ($Cada_col == "uni_dire_prod_tel" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['uni_dire_prod_email'])) ? $this->New_label['uni_dire_prod_email'] : "E-mail"; 
          if ($Cada_col == "uni_dire_prod_email" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $nmgp_select = "SELECT uni_id, uni_apelido, uni_nome, uni_cnpj, uni_endereco, uni_municipio, uni_cep, unid_telefone, uni_agencia, uni_conta, uni_dire_geral, uni_dire_geral_rg, uni_dire_geral_orgao, uni_dire_geral_cpf, uni_dire_geral_email, uni_dire_geral_tel, uni_dire_prod, uni_dire_prod_tel, uni_dire_prod_email from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT uni_id, uni_apelido, uni_nome, uni_cnpj, uni_endereco, uni_municipio, uni_cep, unid_telefone, uni_agencia, uni_conta, uni_dire_geral, uni_dire_geral_rg, uni_dire_geral_orgao, uni_dire_geral_cpf, uni_dire_geral_email, uni_dire_geral_tel, uni_dire_prod, uni_dire_prod_tel, uni_dire_prod_email from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT uni_id, uni_apelido, uni_nome, uni_cnpj, uni_endereco, uni_municipio, uni_cep, unid_telefone, uni_agencia, uni_conta, uni_dire_geral, uni_dire_geral_rg, uni_dire_geral_orgao, uni_dire_geral_cpf, uni_dire_geral_email, uni_dire_geral_tel, uni_dire_prod, uni_dire_prod_tel, uni_dire_prod_email from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT uni_id, uni_apelido, uni_nome, uni_cnpj, uni_endereco, uni_municipio, uni_cep, unid_telefone, uni_agencia, uni_conta, uni_dire_geral, uni_dire_geral_rg, uni_dire_geral_orgao, uni_dire_geral_cpf, uni_dire_geral_email, uni_dire_geral_tel, uni_dire_prod, uni_dire_prod_tel, uni_dire_prod_email from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT uni_id, uni_apelido, uni_nome, uni_cnpj, uni_endereco, uni_municipio, uni_cep, unid_telefone, uni_agencia, uni_conta, uni_dire_geral, uni_dire_geral_rg, uni_dire_geral_orgao, uni_dire_geral_cpf, uni_dire_geral_email, uni_dire_geral_tel, uni_dire_prod, uni_dire_prod_tel, uni_dire_prod_email from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT uni_id, uni_apelido, uni_nome, uni_cnpj, uni_endereco, uni_municipio, uni_cep, unid_telefone, uni_agencia, uni_conta, uni_dire_geral, uni_dire_geral_rg, uni_dire_geral_orgao, uni_dire_geral_cpf, uni_dire_geral_email, uni_dire_geral_tel, uni_dire_prod, uni_dire_prod_tel, uni_dire_prod_email from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['order_grid'];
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
         $this->uni_id = $rs->fields[0] ;  
         $this->uni_id = (string)$this->uni_id;
         $this->uni_apelido = $rs->fields[1] ;  
         $this->uni_nome = $rs->fields[2] ;  
         $this->uni_cnpj = $rs->fields[3] ;  
         $this->uni_endereco = $rs->fields[4] ;  
         $this->uni_municipio = $rs->fields[5] ;  
         $this->uni_cep = $rs->fields[6] ;  
         $this->unid_telefone = $rs->fields[7] ;  
         $this->uni_agencia = $rs->fields[8] ;  
         $this->uni_conta = $rs->fields[9] ;  
         $this->uni_dire_geral = $rs->fields[10] ;  
         $this->uni_dire_geral_rg = $rs->fields[11] ;  
         $this->uni_dire_geral_orgao = $rs->fields[12] ;  
         $this->uni_dire_geral_cpf = $rs->fields[13] ;  
         $this->uni_dire_geral_email = $rs->fields[14] ;  
         $this->uni_dire_geral_tel = $rs->fields[15] ;  
         $this->uni_dire_prod = $rs->fields[16] ;  
         $this->uni_dire_prod_tel = $rs->fields[17] ;  
         $this->uni_dire_prod_email = $rs->fields[18] ;  
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- uni_id
   function NM_export_uni_id()
   {
             nmgp_Form_Num_Val($this->uni_id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->uni_id = NM_charset_to_utf8($this->uni_id);
         $this->uni_id = str_replace('<', '&lt;', $this->uni_id);
         $this->uni_id = str_replace('>', '&gt;', $this->uni_id);
         $this->Texto_tag .= "<td>" . $this->uni_id . "</td>\r\n";
   }
   //----- uni_apelido
   function NM_export_uni_apelido()
   {
         $this->uni_apelido = html_entity_decode($this->uni_apelido, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_apelido = strip_tags($this->uni_apelido);
         $this->uni_apelido = NM_charset_to_utf8($this->uni_apelido);
         $this->uni_apelido = str_replace('<', '&lt;', $this->uni_apelido);
         $this->uni_apelido = str_replace('>', '&gt;', $this->uni_apelido);
         $this->Texto_tag .= "<td>" . $this->uni_apelido . "</td>\r\n";
   }
   //----- uni_nome
   function NM_export_uni_nome()
   {
         $this->uni_nome = html_entity_decode($this->uni_nome, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_nome = strip_tags($this->uni_nome);
         $this->uni_nome = NM_charset_to_utf8($this->uni_nome);
         $this->uni_nome = str_replace('<', '&lt;', $this->uni_nome);
         $this->uni_nome = str_replace('>', '&gt;', $this->uni_nome);
         $this->Texto_tag .= "<td>" . $this->uni_nome . "</td>\r\n";
   }
   //----- uni_cnpj
   function NM_export_uni_cnpj()
   {
         $this->uni_cnpj = html_entity_decode($this->uni_cnpj, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_cnpj = strip_tags($this->uni_cnpj);
         $this->uni_cnpj = NM_charset_to_utf8($this->uni_cnpj);
         $this->uni_cnpj = str_replace('<', '&lt;', $this->uni_cnpj);
         $this->uni_cnpj = str_replace('>', '&gt;', $this->uni_cnpj);
         $this->Texto_tag .= "<td>" . $this->uni_cnpj . "</td>\r\n";
   }
   //----- uni_endereco
   function NM_export_uni_endereco()
   {
         $this->uni_endereco = html_entity_decode($this->uni_endereco, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_endereco = strip_tags($this->uni_endereco);
         $this->uni_endereco = NM_charset_to_utf8($this->uni_endereco);
         $this->uni_endereco = str_replace('<', '&lt;', $this->uni_endereco);
         $this->uni_endereco = str_replace('>', '&gt;', $this->uni_endereco);
         $this->Texto_tag .= "<td>" . $this->uni_endereco . "</td>\r\n";
   }
   //----- uni_municipio
   function NM_export_uni_municipio()
   {
         $this->uni_municipio = html_entity_decode($this->uni_municipio, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_municipio = strip_tags($this->uni_municipio);
         $this->uni_municipio = NM_charset_to_utf8($this->uni_municipio);
         $this->uni_municipio = str_replace('<', '&lt;', $this->uni_municipio);
         $this->uni_municipio = str_replace('>', '&gt;', $this->uni_municipio);
         $this->Texto_tag .= "<td>" . $this->uni_municipio . "</td>\r\n";
   }
   //----- uni_cep
   function NM_export_uni_cep()
   {
         $this->uni_cep = html_entity_decode($this->uni_cep, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_cep = strip_tags($this->uni_cep);
         $this->uni_cep = NM_charset_to_utf8($this->uni_cep);
         $this->uni_cep = str_replace('<', '&lt;', $this->uni_cep);
         $this->uni_cep = str_replace('>', '&gt;', $this->uni_cep);
         $this->Texto_tag .= "<td>" . $this->uni_cep . "</td>\r\n";
   }
   //----- unid_telefone
   function NM_export_unid_telefone()
   {
         $this->unid_telefone = html_entity_decode($this->unid_telefone, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->unid_telefone = strip_tags($this->unid_telefone);
         $this->unid_telefone = NM_charset_to_utf8($this->unid_telefone);
         $this->unid_telefone = str_replace('<', '&lt;', $this->unid_telefone);
         $this->unid_telefone = str_replace('>', '&gt;', $this->unid_telefone);
         $this->Texto_tag .= "<td>" . $this->unid_telefone . "</td>\r\n";
   }
   //----- uni_agencia
   function NM_export_uni_agencia()
   {
         $this->uni_agencia = html_entity_decode($this->uni_agencia, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_agencia = strip_tags($this->uni_agencia);
         $this->uni_agencia = NM_charset_to_utf8($this->uni_agencia);
         $this->uni_agencia = str_replace('<', '&lt;', $this->uni_agencia);
         $this->uni_agencia = str_replace('>', '&gt;', $this->uni_agencia);
         $this->Texto_tag .= "<td>" . $this->uni_agencia . "</td>\r\n";
   }
   //----- uni_conta
   function NM_export_uni_conta()
   {
         $this->uni_conta = html_entity_decode($this->uni_conta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_conta = strip_tags($this->uni_conta);
         $this->uni_conta = NM_charset_to_utf8($this->uni_conta);
         $this->uni_conta = str_replace('<', '&lt;', $this->uni_conta);
         $this->uni_conta = str_replace('>', '&gt;', $this->uni_conta);
         $this->Texto_tag .= "<td>" . $this->uni_conta . "</td>\r\n";
   }
   //----- uni_dire_geral
   function NM_export_uni_dire_geral()
   {
         $this->uni_dire_geral = html_entity_decode($this->uni_dire_geral, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_geral = strip_tags($this->uni_dire_geral);
         $this->uni_dire_geral = NM_charset_to_utf8($this->uni_dire_geral);
         $this->uni_dire_geral = str_replace('<', '&lt;', $this->uni_dire_geral);
         $this->uni_dire_geral = str_replace('>', '&gt;', $this->uni_dire_geral);
         $this->Texto_tag .= "<td>" . $this->uni_dire_geral . "</td>\r\n";
   }
   //----- uni_dire_geral_rg
   function NM_export_uni_dire_geral_rg()
   {
         $this->uni_dire_geral_rg = html_entity_decode($this->uni_dire_geral_rg, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_geral_rg = strip_tags($this->uni_dire_geral_rg);
         $this->uni_dire_geral_rg = NM_charset_to_utf8($this->uni_dire_geral_rg);
         $this->uni_dire_geral_rg = str_replace('<', '&lt;', $this->uni_dire_geral_rg);
         $this->uni_dire_geral_rg = str_replace('>', '&gt;', $this->uni_dire_geral_rg);
         $this->Texto_tag .= "<td>" . $this->uni_dire_geral_rg . "</td>\r\n";
   }
   //----- uni_dire_geral_orgao
   function NM_export_uni_dire_geral_orgao()
   {
         $this->uni_dire_geral_orgao = html_entity_decode($this->uni_dire_geral_orgao, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_geral_orgao = strip_tags($this->uni_dire_geral_orgao);
         $this->uni_dire_geral_orgao = NM_charset_to_utf8($this->uni_dire_geral_orgao);
         $this->uni_dire_geral_orgao = str_replace('<', '&lt;', $this->uni_dire_geral_orgao);
         $this->uni_dire_geral_orgao = str_replace('>', '&gt;', $this->uni_dire_geral_orgao);
         $this->Texto_tag .= "<td>" . $this->uni_dire_geral_orgao . "</td>\r\n";
   }
   //----- uni_dire_geral_cpf
   function NM_export_uni_dire_geral_cpf()
   {
         $this->uni_dire_geral_cpf = html_entity_decode($this->uni_dire_geral_cpf, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_geral_cpf = strip_tags($this->uni_dire_geral_cpf);
         $this->uni_dire_geral_cpf = NM_charset_to_utf8($this->uni_dire_geral_cpf);
         $this->uni_dire_geral_cpf = str_replace('<', '&lt;', $this->uni_dire_geral_cpf);
         $this->uni_dire_geral_cpf = str_replace('>', '&gt;', $this->uni_dire_geral_cpf);
         $this->Texto_tag .= "<td>" . $this->uni_dire_geral_cpf . "</td>\r\n";
   }
   //----- uni_dire_geral_email
   function NM_export_uni_dire_geral_email()
   {
         $this->uni_dire_geral_email = html_entity_decode($this->uni_dire_geral_email, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_geral_email = strip_tags($this->uni_dire_geral_email);
         $this->uni_dire_geral_email = NM_charset_to_utf8($this->uni_dire_geral_email);
         $this->uni_dire_geral_email = str_replace('<', '&lt;', $this->uni_dire_geral_email);
         $this->uni_dire_geral_email = str_replace('>', '&gt;', $this->uni_dire_geral_email);
         $this->Texto_tag .= "<td>" . $this->uni_dire_geral_email . "</td>\r\n";
   }
   //----- uni_dire_geral_tel
   function NM_export_uni_dire_geral_tel()
   {
         $this->uni_dire_geral_tel = html_entity_decode($this->uni_dire_geral_tel, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_geral_tel = strip_tags($this->uni_dire_geral_tel);
         $this->uni_dire_geral_tel = NM_charset_to_utf8($this->uni_dire_geral_tel);
         $this->uni_dire_geral_tel = str_replace('<', '&lt;', $this->uni_dire_geral_tel);
         $this->uni_dire_geral_tel = str_replace('>', '&gt;', $this->uni_dire_geral_tel);
         $this->Texto_tag .= "<td>" . $this->uni_dire_geral_tel . "</td>\r\n";
   }
   //----- uni_dire_prod
   function NM_export_uni_dire_prod()
   {
         $this->uni_dire_prod = html_entity_decode($this->uni_dire_prod, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_prod = strip_tags($this->uni_dire_prod);
         $this->uni_dire_prod = NM_charset_to_utf8($this->uni_dire_prod);
         $this->uni_dire_prod = str_replace('<', '&lt;', $this->uni_dire_prod);
         $this->uni_dire_prod = str_replace('>', '&gt;', $this->uni_dire_prod);
         $this->Texto_tag .= "<td>" . $this->uni_dire_prod . "</td>\r\n";
   }
   //----- uni_dire_prod_tel
   function NM_export_uni_dire_prod_tel()
   {
         $this->uni_dire_prod_tel = html_entity_decode($this->uni_dire_prod_tel, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_prod_tel = strip_tags($this->uni_dire_prod_tel);
         $this->uni_dire_prod_tel = NM_charset_to_utf8($this->uni_dire_prod_tel);
         $this->uni_dire_prod_tel = str_replace('<', '&lt;', $this->uni_dire_prod_tel);
         $this->uni_dire_prod_tel = str_replace('>', '&gt;', $this->uni_dire_prod_tel);
         $this->Texto_tag .= "<td>" . $this->uni_dire_prod_tel . "</td>\r\n";
   }
   //----- uni_dire_prod_email
   function NM_export_uni_dire_prod_email()
   {
         $this->uni_dire_prod_email = html_entity_decode($this->uni_dire_prod_email, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->uni_dire_prod_email = strip_tags($this->uni_dire_prod_email);
         $this->uni_dire_prod_email = NM_charset_to_utf8($this->uni_dire_prod_email);
         $this->uni_dire_prod_email = str_replace('<', '&lt;', $this->uni_dire_prod_email);
         $this->uni_dire_prod_email = str_replace('>', '&gt;', $this->uni_dire_prod_email);
         $this->Texto_tag .= "<td>" . $this->uni_dire_prod_email . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_unidades_detalhes'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Detalhes da Unidade Prisional :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_unidades_detalhes_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_unidades_detalhes"> 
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
