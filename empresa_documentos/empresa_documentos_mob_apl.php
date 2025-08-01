<?php
//
class empresa_documentos_mob_apl
{
   var $has_where_params = false;
   var $NM_is_redirected = false;
   var $NM_non_ajax_info = false;
   var $formatado = false;
   var $use_100perc_fields = false;
   var $classes_100perc_fields = array();
   var $close_modal_after_insert = false;
   var $NM_ajax_flag    = false;
   var $NM_ajax_opcao   = '';
   var $NM_ajax_retorno = '';
   var $NM_ajax_info    = array('result'            => '',
                                'param'             => array(),
                                'autoComp'          => '',
                                'rsSize'            => '',
                                'msgDisplay'        => '',
                                'errList'           => array(),
                                'fldList'           => array(),
                                'varList'           => array(),
                                'focus'             => '',
                                'navStatus'         => array(),
                                'navSummary'        => array(),
                                'navPage'           => array(),
                                'redir'             => array(),
                                'blockDisplay'      => array(),
                                'fieldDisplay'      => array(),
                                'fieldLabel'        => array(),
                                'readOnly'          => array(),
                                'btnVars'           => array(),
                                'ajaxAlert'         => array(),
                                'ajaxMessage'       => array(),
                                'ajaxJavascript'    => array(),
                                'buttonDisplay'     => array(),
                                'buttonDisplayVert' => array(),
                                'calendarReload'    => false,
                                'quickSearchRes'    => false,
                                'displayMsg'        => false,
                                'displayMsgTxt'     => '',
                                'dyn_search'        => array(),
                                'empty_filter'      => '',
                                'event_field'       => '',
                                'fieldsWithErrors'  => array(),
                               );
   var $NM_ajax_force_values = false;
   var $Nav_permite_ava     = true;
   var $Nav_permite_ret     = true;
   var $Apl_com_erro        = false;
   var $app_is_initializing = false;
   var $Ini;
   var $Erro;
   var $Db;
   var $sol_id;
   var $doc_ficha_cadastral;
   var $doc_ficha_cadastral_scfile_name;
   var $doc_ficha_cadastral_ul_name;
   var $doc_ficha_cadastral_ul_type;
   var $doc_ficha_cadastral_limpa;
   var $doc_ficha_cadastral_salva;
   var $doc_ficha_cadastral_stat;
   var $doc_solicitacao_mao_obra;
   var $doc_solicitacao_mao_obra_scfile_name;
   var $doc_solicitacao_mao_obra_ul_name;
   var $doc_solicitacao_mao_obra_ul_type;
   var $doc_solicitacao_mao_obra_limpa;
   var $doc_solicitacao_mao_obra_salva;
   var $doc_solicitacao_mao_obra_stat;
   var $doc_extrato_esocial;
   var $doc_extrato_esocial_scfile_name;
   var $doc_extrato_esocial_ul_name;
   var $doc_extrato_esocial_ul_type;
   var $doc_extrato_esocial_limpa;
   var $doc_extrato_esocial_salva;
   var $doc_extrato_esocial_stat;
   var $doc_estatuto;
   var $doc_estatuto_scfile_name;
   var $doc_estatuto_ul_name;
   var $doc_estatuto_ul_type;
   var $doc_estatuto_limpa;
   var $doc_estatuto_salva;
   var $doc_estatuto_stat;
   var $doc_cedula_identidade;
   var $doc_cedula_identidade_scfile_name;
   var $doc_cedula_identidade_ul_name;
   var $doc_cedula_identidade_ul_type;
   var $doc_cedula_identidade_limpa;
   var $doc_cedula_identidade_salva;
   var $doc_cedula_identidade_stat;
   var $doc_cnpj;
   var $doc_cnpj_scfile_name;
   var $doc_cnpj_ul_name;
   var $doc_cnpj_ul_type;
   var $doc_cnpj_limpa;
   var $doc_cnpj_salva;
   var $doc_cnpj_stat;
   var $doc_endereco;
   var $doc_endereco_scfile_name;
   var $doc_endereco_ul_name;
   var $doc_endereco_ul_type;
   var $doc_endereco_limpa;
   var $doc_endereco_salva;
   var $doc_endereco_stat;
   var $doc_ramo_atividade;
   var $doc_ramo_atividade_scfile_name;
   var $doc_ramo_atividade_ul_name;
   var $doc_ramo_atividade_ul_type;
   var $doc_ramo_atividade_limpa;
   var $doc_ramo_atividade_salva;
   var $doc_ramo_atividade_stat;
   var $doc_licenca_ambiental;
   var $doc_licenca_ambiental_scfile_name;
   var $doc_licenca_ambiental_ul_name;
   var $doc_licenca_ambiental_ul_type;
   var $doc_licenca_ambiental_limpa;
   var $doc_licenca_ambiental_salva;
   var $doc_licenca_ambiental_stat;
   var $doc_falencia;
   var $doc_falencia_scfile_name;
   var $doc_falencia_ul_name;
   var $doc_falencia_ul_type;
   var $doc_falencia_limpa;
   var $doc_falencia_salva;
   var $doc_falencia_stat;
   var $doc_crf_fgts;
   var $doc_crf_fgts_scfile_name;
   var $doc_crf_fgts_ul_name;
   var $doc_crf_fgts_ul_type;
   var $doc_crf_fgts_limpa;
   var $doc_crf_fgts_salva;
   var $doc_crf_fgts_stat;
   var $doc_cndt;
   var $doc_cndt_scfile_name;
   var $doc_cndt_ul_name;
   var $doc_cndt_ul_type;
   var $doc_cndt_limpa;
   var $doc_cndt_salva;
   var $doc_cndt_stat;
   var $doc_tributos_federais;
   var $doc_tributos_federais_scfile_name;
   var $doc_tributos_federais_ul_name;
   var $doc_tributos_federais_ul_type;
   var $doc_tributos_federais_limpa;
   var $doc_tributos_federais_salva;
   var $doc_tributos_federais_stat;
   var $doc_cadin;
   var $doc_cadin_scfile_name;
   var $doc_cadin_ul_name;
   var $doc_cadin_ul_type;
   var $doc_cadin_limpa;
   var $doc_cadin_salva;
   var $doc_cadin_stat;
   var $doc_pgrs;
   var $doc_pgrs_scfile_name;
   var $doc_pgrs_ul_name;
   var $doc_pgrs_ul_type;
   var $doc_pgrs_limpa;
   var $doc_pgrs_salva;
   var $doc_pgrs_stat;
   var $nm_data;
   var $nmgp_opcao;
   var $nmgp_opc_ant;
   var $sc_evento;
   var $sc_insert_on;
   var $nmgp_clone;
   var $nmgp_return_img = array();
   var $nmgp_dados_form = array();
   var $nmgp_dados_select = array();
   var $nm_location;
   var $nm_flag_iframe;
   var $nm_flag_saida_novo;
   var $nmgp_botoes = array();
   var $nmgp_url_saida;
   var $nmgp_form_show;
   var $nmgp_form_empty;
   var $nmgp_cmp_readonly = array();
   var $nmgp_cmp_hidden = array();
   var $form_paginacao = 'parcial';
   var $lig_edit_lookup      = false;
   var $lig_edit_lookup_call = false;
   var $lig_edit_lookup_cb   = '';
   var $lig_edit_lookup_row  = '';
   var $is_calendar_app = false;
   var $Embutida_call  = false;
   var $Embutida_ronly = false;
   var $Embutida_proc  = false;
   var $Embutida_form  = false;
   var $Grid_editavel  = false;
   var $url_webhelp = '';
   var $nm_todas_criticas;
   var $Campos_Mens_erro;
   var $nm_new_label = array();
   var $record_insert_ok = false;
   var $record_delete_ok = false;
//
//----- 
   function ini_controle()
   {
        global $nm_url_saida, $teste_validade, $script_case_init, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      if ($this->NM_ajax_flag)
      {
          if (isset($this->NM_ajax_info['param']['csrf_token']))
          {
              $this->csrf_token = $this->NM_ajax_info['param']['csrf_token'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cadin']))
          {
              $this->doc_cadin = $this->NM_ajax_info['param']['doc_cadin'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cadin_limpa']))
          {
              $this->doc_cadin_limpa = $this->NM_ajax_info['param']['doc_cadin_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cadin_salva']))
          {
              $this->doc_cadin_salva = $this->NM_ajax_info['param']['doc_cadin_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cadin_ul_name']))
          {
              $this->doc_cadin_ul_name = $this->NM_ajax_info['param']['doc_cadin_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cadin_ul_type']))
          {
              $this->doc_cadin_ul_type = $this->NM_ajax_info['param']['doc_cadin_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cedula_identidade']))
          {
              $this->doc_cedula_identidade = $this->NM_ajax_info['param']['doc_cedula_identidade'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cedula_identidade_limpa']))
          {
              $this->doc_cedula_identidade_limpa = $this->NM_ajax_info['param']['doc_cedula_identidade_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cedula_identidade_salva']))
          {
              $this->doc_cedula_identidade_salva = $this->NM_ajax_info['param']['doc_cedula_identidade_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cedula_identidade_ul_name']))
          {
              $this->doc_cedula_identidade_ul_name = $this->NM_ajax_info['param']['doc_cedula_identidade_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cedula_identidade_ul_type']))
          {
              $this->doc_cedula_identidade_ul_type = $this->NM_ajax_info['param']['doc_cedula_identidade_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cndt']))
          {
              $this->doc_cndt = $this->NM_ajax_info['param']['doc_cndt'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cndt_limpa']))
          {
              $this->doc_cndt_limpa = $this->NM_ajax_info['param']['doc_cndt_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cndt_salva']))
          {
              $this->doc_cndt_salva = $this->NM_ajax_info['param']['doc_cndt_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cndt_ul_name']))
          {
              $this->doc_cndt_ul_name = $this->NM_ajax_info['param']['doc_cndt_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cndt_ul_type']))
          {
              $this->doc_cndt_ul_type = $this->NM_ajax_info['param']['doc_cndt_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cnpj']))
          {
              $this->doc_cnpj = $this->NM_ajax_info['param']['doc_cnpj'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cnpj_limpa']))
          {
              $this->doc_cnpj_limpa = $this->NM_ajax_info['param']['doc_cnpj_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cnpj_salva']))
          {
              $this->doc_cnpj_salva = $this->NM_ajax_info['param']['doc_cnpj_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cnpj_ul_name']))
          {
              $this->doc_cnpj_ul_name = $this->NM_ajax_info['param']['doc_cnpj_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_cnpj_ul_type']))
          {
              $this->doc_cnpj_ul_type = $this->NM_ajax_info['param']['doc_cnpj_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_crf_fgts']))
          {
              $this->doc_crf_fgts = $this->NM_ajax_info['param']['doc_crf_fgts'];
          }
          if (isset($this->NM_ajax_info['param']['doc_crf_fgts_limpa']))
          {
              $this->doc_crf_fgts_limpa = $this->NM_ajax_info['param']['doc_crf_fgts_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_crf_fgts_salva']))
          {
              $this->doc_crf_fgts_salva = $this->NM_ajax_info['param']['doc_crf_fgts_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_crf_fgts_ul_name']))
          {
              $this->doc_crf_fgts_ul_name = $this->NM_ajax_info['param']['doc_crf_fgts_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_crf_fgts_ul_type']))
          {
              $this->doc_crf_fgts_ul_type = $this->NM_ajax_info['param']['doc_crf_fgts_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_endereco']))
          {
              $this->doc_endereco = $this->NM_ajax_info['param']['doc_endereco'];
          }
          if (isset($this->NM_ajax_info['param']['doc_endereco_limpa']))
          {
              $this->doc_endereco_limpa = $this->NM_ajax_info['param']['doc_endereco_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_endereco_salva']))
          {
              $this->doc_endereco_salva = $this->NM_ajax_info['param']['doc_endereco_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_endereco_ul_name']))
          {
              $this->doc_endereco_ul_name = $this->NM_ajax_info['param']['doc_endereco_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_endereco_ul_type']))
          {
              $this->doc_endereco_ul_type = $this->NM_ajax_info['param']['doc_endereco_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_estatuto']))
          {
              $this->doc_estatuto = $this->NM_ajax_info['param']['doc_estatuto'];
          }
          if (isset($this->NM_ajax_info['param']['doc_estatuto_limpa']))
          {
              $this->doc_estatuto_limpa = $this->NM_ajax_info['param']['doc_estatuto_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_estatuto_salva']))
          {
              $this->doc_estatuto_salva = $this->NM_ajax_info['param']['doc_estatuto_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_estatuto_ul_name']))
          {
              $this->doc_estatuto_ul_name = $this->NM_ajax_info['param']['doc_estatuto_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_estatuto_ul_type']))
          {
              $this->doc_estatuto_ul_type = $this->NM_ajax_info['param']['doc_estatuto_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_extrato_esocial']))
          {
              $this->doc_extrato_esocial = $this->NM_ajax_info['param']['doc_extrato_esocial'];
          }
          if (isset($this->NM_ajax_info['param']['doc_extrato_esocial_limpa']))
          {
              $this->doc_extrato_esocial_limpa = $this->NM_ajax_info['param']['doc_extrato_esocial_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_extrato_esocial_salva']))
          {
              $this->doc_extrato_esocial_salva = $this->NM_ajax_info['param']['doc_extrato_esocial_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_extrato_esocial_ul_name']))
          {
              $this->doc_extrato_esocial_ul_name = $this->NM_ajax_info['param']['doc_extrato_esocial_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_extrato_esocial_ul_type']))
          {
              $this->doc_extrato_esocial_ul_type = $this->NM_ajax_info['param']['doc_extrato_esocial_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_falencia']))
          {
              $this->doc_falencia = $this->NM_ajax_info['param']['doc_falencia'];
          }
          if (isset($this->NM_ajax_info['param']['doc_falencia_limpa']))
          {
              $this->doc_falencia_limpa = $this->NM_ajax_info['param']['doc_falencia_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_falencia_salva']))
          {
              $this->doc_falencia_salva = $this->NM_ajax_info['param']['doc_falencia_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_falencia_ul_name']))
          {
              $this->doc_falencia_ul_name = $this->NM_ajax_info['param']['doc_falencia_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_falencia_ul_type']))
          {
              $this->doc_falencia_ul_type = $this->NM_ajax_info['param']['doc_falencia_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ficha_cadastral']))
          {
              $this->doc_ficha_cadastral = $this->NM_ajax_info['param']['doc_ficha_cadastral'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ficha_cadastral_limpa']))
          {
              $this->doc_ficha_cadastral_limpa = $this->NM_ajax_info['param']['doc_ficha_cadastral_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ficha_cadastral_salva']))
          {
              $this->doc_ficha_cadastral_salva = $this->NM_ajax_info['param']['doc_ficha_cadastral_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ficha_cadastral_ul_name']))
          {
              $this->doc_ficha_cadastral_ul_name = $this->NM_ajax_info['param']['doc_ficha_cadastral_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ficha_cadastral_ul_type']))
          {
              $this->doc_ficha_cadastral_ul_type = $this->NM_ajax_info['param']['doc_ficha_cadastral_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_licenca_ambiental']))
          {
              $this->doc_licenca_ambiental = $this->NM_ajax_info['param']['doc_licenca_ambiental'];
          }
          if (isset($this->NM_ajax_info['param']['doc_licenca_ambiental_limpa']))
          {
              $this->doc_licenca_ambiental_limpa = $this->NM_ajax_info['param']['doc_licenca_ambiental_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_licenca_ambiental_salva']))
          {
              $this->doc_licenca_ambiental_salva = $this->NM_ajax_info['param']['doc_licenca_ambiental_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_licenca_ambiental_ul_name']))
          {
              $this->doc_licenca_ambiental_ul_name = $this->NM_ajax_info['param']['doc_licenca_ambiental_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_licenca_ambiental_ul_type']))
          {
              $this->doc_licenca_ambiental_ul_type = $this->NM_ajax_info['param']['doc_licenca_ambiental_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_pgrs']))
          {
              $this->doc_pgrs = $this->NM_ajax_info['param']['doc_pgrs'];
          }
          if (isset($this->NM_ajax_info['param']['doc_pgrs_limpa']))
          {
              $this->doc_pgrs_limpa = $this->NM_ajax_info['param']['doc_pgrs_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_pgrs_salva']))
          {
              $this->doc_pgrs_salva = $this->NM_ajax_info['param']['doc_pgrs_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_pgrs_ul_name']))
          {
              $this->doc_pgrs_ul_name = $this->NM_ajax_info['param']['doc_pgrs_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_pgrs_ul_type']))
          {
              $this->doc_pgrs_ul_type = $this->NM_ajax_info['param']['doc_pgrs_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ramo_atividade']))
          {
              $this->doc_ramo_atividade = $this->NM_ajax_info['param']['doc_ramo_atividade'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ramo_atividade_limpa']))
          {
              $this->doc_ramo_atividade_limpa = $this->NM_ajax_info['param']['doc_ramo_atividade_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ramo_atividade_salva']))
          {
              $this->doc_ramo_atividade_salva = $this->NM_ajax_info['param']['doc_ramo_atividade_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ramo_atividade_ul_name']))
          {
              $this->doc_ramo_atividade_ul_name = $this->NM_ajax_info['param']['doc_ramo_atividade_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_ramo_atividade_ul_type']))
          {
              $this->doc_ramo_atividade_ul_type = $this->NM_ajax_info['param']['doc_ramo_atividade_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_solicitacao_mao_obra']))
          {
              $this->doc_solicitacao_mao_obra = $this->NM_ajax_info['param']['doc_solicitacao_mao_obra'];
          }
          if (isset($this->NM_ajax_info['param']['doc_solicitacao_mao_obra_limpa']))
          {
              $this->doc_solicitacao_mao_obra_limpa = $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_solicitacao_mao_obra_salva']))
          {
              $this->doc_solicitacao_mao_obra_salva = $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_name']))
          {
              $this->doc_solicitacao_mao_obra_ul_name = $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_type']))
          {
              $this->doc_solicitacao_mao_obra_ul_type = $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['doc_tributos_federais']))
          {
              $this->doc_tributos_federais = $this->NM_ajax_info['param']['doc_tributos_federais'];
          }
          if (isset($this->NM_ajax_info['param']['doc_tributos_federais_limpa']))
          {
              $this->doc_tributos_federais_limpa = $this->NM_ajax_info['param']['doc_tributos_federais_limpa'];
          }
          if (isset($this->NM_ajax_info['param']['doc_tributos_federais_salva']))
          {
              $this->doc_tributos_federais_salva = $this->NM_ajax_info['param']['doc_tributos_federais_salva'];
          }
          if (isset($this->NM_ajax_info['param']['doc_tributos_federais_ul_name']))
          {
              $this->doc_tributos_federais_ul_name = $this->NM_ajax_info['param']['doc_tributos_federais_ul_name'];
          }
          if (isset($this->NM_ajax_info['param']['doc_tributos_federais_ul_type']))
          {
              $this->doc_tributos_federais_ul_type = $this->NM_ajax_info['param']['doc_tributos_federais_ul_type'];
          }
          if (isset($this->NM_ajax_info['param']['nm_form_submit']))
          {
              $this->nm_form_submit = $this->NM_ajax_info['param']['nm_form_submit'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_ancora']))
          {
              $this->nmgp_ancora = $this->NM_ajax_info['param']['nmgp_ancora'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_arg_dyn_search']))
          {
              $this->nmgp_arg_dyn_search = $this->NM_ajax_info['param']['nmgp_arg_dyn_search'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_num_form']))
          {
              $this->nmgp_num_form = $this->NM_ajax_info['param']['nmgp_num_form'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_opcao']))
          {
              $this->nmgp_opcao = $this->NM_ajax_info['param']['nmgp_opcao'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_ordem']))
          {
              $this->nmgp_ordem = $this->NM_ajax_info['param']['nmgp_ordem'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_parms']))
          {
              $this->nmgp_parms = $this->NM_ajax_info['param']['nmgp_parms'];
          }
          if (isset($this->NM_ajax_info['param']['nmgp_url_saida']))
          {
              $this->nmgp_url_saida = $this->NM_ajax_info['param']['nmgp_url_saida'];
          }
          if (isset($this->NM_ajax_info['param']['script_case_init']))
          {
              $this->script_case_init = $this->NM_ajax_info['param']['script_case_init'];
          }
          if (isset($this->NM_ajax_info['param']['sol_id']))
          {
              $this->sol_id = $this->NM_ajax_info['param']['sol_id'];
          }
          if (isset($this->nmgp_refresh_fields))
          {
              $this->nmgp_refresh_fields = explode('_#fld#_', $this->nmgp_refresh_fields);
              $this->nmgp_opcao          = 'recarga';
          }
          if (!isset($this->nmgp_refresh_row))
          {
              $this->nmgp_refresh_row = '';
          }
      }

      $this->scSajaxReservedWords = array('rs', 'rst', 'rsrnd', 'rsargs');
      $this->sc_conv_var = array();
      if (!empty($_FILES))
      {
          foreach ($_FILES as $nmgp_campo => $nmgp_valores)
          {
               if (!in_array(strtolower($nmgp_campo), $this->scSajaxReservedWords)) {
                   if (isset($this->sc_conv_var[$nmgp_campo]))
                   {
                       $nmgp_campo = $this->sc_conv_var[$nmgp_campo];
                   }
                   elseif (isset($this->sc_conv_var[strtolower($nmgp_campo)]))
                   {
                       $nmgp_campo = $this->sc_conv_var[strtolower($nmgp_campo)];
                   }
               }
               $tmp_scfile_name     = $nmgp_campo . "_scfile_name";
               $tmp_scfile_type     = $nmgp_campo . "_scfile_type";
               $this->$nmgp_campo = is_array($nmgp_valores['tmp_name']) ? $nmgp_valores['tmp_name'][0] : $nmgp_valores['tmp_name'];
               $this->$tmp_scfile_type   = is_array($nmgp_valores['type'])     ? $nmgp_valores['type'][0]     : $nmgp_valores['type'];
               $this->$tmp_scfile_name   = is_array($nmgp_valores['name'])     ? $nmgp_valores['name'][0]     : $nmgp_valores['name'];
          }
      }
      $Sc_lig_md5 = false;
      if (!empty($_POST))
      {
          foreach ($_POST as $nmgp_var => $nmgp_val)
          {
               if (substr($nmgp_var, 0, 11) == "SC_glo_par_")
               {
                   $nmgp_var = substr($nmgp_var, 11);
                   $nmgp_val = $_SESSION[$nmgp_val];
               }
              if ($nmgp_var == "nmgp_parms" && substr($nmgp_val, 0, 8) == "@SC_par@")
              {
                  $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
                  if (count($SC_Ind_Val) == 4 && isset($_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]]))
                  {
                      $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
                      $Sc_lig_md5 = true;
                  }
                  else
                  {
                      $_SESSION['sc_session']['SC_parm_violation'] = true;
                  }
              }
               if (!in_array(strtolower($nmgp_var), $this->scSajaxReservedWords)) {
                   if (isset($this->sc_conv_var[$nmgp_var]))
                   {
                       $nmgp_var = $this->sc_conv_var[$nmgp_var];
                   }
                   elseif (isset($this->sc_conv_var[strtolower($nmgp_var)]))
                   {
                       $nmgp_var = $this->sc_conv_var[strtolower($nmgp_var)];
                   }
               }
               $nmgp_val = NM_decode_input($nmgp_val);
               $this->$nmgp_var = $nmgp_val;
          }
      }
      if (!empty($_GET))
      {
          foreach ($_GET as $nmgp_var => $nmgp_val)
          {
               if (substr($nmgp_var, 0, 11) == "SC_glo_par_")
               {
                   $nmgp_var = substr($nmgp_var, 11);
                   $nmgp_val = $_SESSION[$nmgp_val];
               }
              if ($nmgp_var == "nmgp_parms" && substr($nmgp_val, 0, 8) == "@SC_par@")
              {
                  $SC_Ind_Val = explode("@SC_par@", $nmgp_val);
                  if (count($SC_Ind_Val) == 4 && isset($_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]]))
                  {
                      $nmgp_val = $_SESSION['sc_session'][$SC_Ind_Val[1]][$SC_Ind_Val[2]]['Lig_Md5'][$SC_Ind_Val[3]];
                      $Sc_lig_md5 = true;
                  }
                  else
                  {
                       $_SESSION['sc_session']['SC_parm_violation'] = true;
                  }
              }
               if (!in_array(strtolower($nmgp_var), $this->scSajaxReservedWords)) {
                   if (isset($this->sc_conv_var[$nmgp_var]))
                   {
                       $nmgp_var = $this->sc_conv_var[$nmgp_var];
                   }
                   elseif (isset($this->sc_conv_var[strtolower($nmgp_var)]))
                   {
                       $nmgp_var = $this->sc_conv_var[strtolower($nmgp_var)];
                   }
               }
               $nmgp_val = NM_decode_input($nmgp_val);
               $this->$nmgp_var = $nmgp_val;
          }
      }
      if (isset($SC_lig_apl_orig) && !$Sc_lig_md5 && (!isset($nmgp_parms) || ($nmgp_parms != "SC_null" && substr($nmgp_parms, 0, 8) != "OrScLink")))
      {
          $_SESSION['sc_session']['SC_parm_violation'] = true;
      }
      if (isset($nmgp_parms) && $nmgp_parms == "SC_null")
      {
          $nmgp_parms = "";
      }
      if (isset($this->SOLICITACAO) && isset($this->NM_contr_var_session) && $this->NM_contr_var_session == "Yes") 
      {
          $_SESSION['SOLICITACAO'] = $this->SOLICITACAO;
      }
      if (isset($_POST["SOLICITACAO"]) && isset($this->SOLICITACAO)) 
      {
          $_SESSION['SOLICITACAO'] = $this->SOLICITACAO;
      }
      if (!isset($_POST["SOLICITACAO"]) && isset($_POST["solicitacao"])) 
      {
          $_SESSION['SOLICITACAO'] = $_POST["solicitacao"];
      }
      if (isset($_GET["SOLICITACAO"]) && isset($this->SOLICITACAO)) 
      {
          $_SESSION['SOLICITACAO'] = $this->SOLICITACAO;
      }
      if (!isset($_GET["SOLICITACAO"]) && isset($_GET["solicitacao"])) 
      {
          $_SESSION['SOLICITACAO'] = $_GET["solicitacao"];
      }
      if (isset($this->nmgp_opcao) && $this->nmgp_opcao == "reload_novo") {
          $_POST['nmgp_opcao'] = "novo";
          $this->nmgp_opcao    = "novo";
          $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['opcao']   = "novo";
          $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['opc_ant'] = "inicio";
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['embutida_parms']))
      { 
          $this->nmgp_parms = $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['embutida_parms'];
          unset($_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['embutida_parms']);
      } 
      if (isset($this->nmgp_parms) && !empty($this->nmgp_parms)) 
      { 
          if (isset($_SESSION['nm_aba_bg_color'])) 
          { 
              unset($_SESSION['nm_aba_bg_color']);
          }   
          $nmgp_parms = str_replace("@aspass@", "'", $this->nmgp_parms);
          $nmgp_parms = str_replace("*scout", "?@?", $nmgp_parms);
          $nmgp_parms = str_replace("*scin", "?#?", $nmgp_parms);
          $todox = str_replace("?#?@?@?", "?#?@ ?@?", $nmgp_parms);
          $todo  = explode("?@?", $todox);
          $ix = 0;
          while (!empty($todo[$ix]))
          {
             $cadapar = explode("?#?", $todo[$ix]);
             if (1 < sizeof($cadapar))
             {
                if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                {
                    $cadapar[0] = substr($cadapar[0], 11);
                    $cadapar[1] = $_SESSION[$cadapar[1]];
                }
                 if (isset($this->sc_conv_var[$cadapar[0]]))
                 {
                     $cadapar[0] = $this->sc_conv_var[$cadapar[0]];
                 }
                 elseif (isset($this->sc_conv_var[strtolower($cadapar[0])]))
                 {
                     $cadapar[0] = $this->sc_conv_var[strtolower($cadapar[0])];
                 }
                 nm_limpa_str_empresa_documentos_mob($cadapar[1]);
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
             }
             $ix++;
          }
          if (!isset($this->SOLICITACAO) && isset($this->solicitacao)) 
          {
              $this->SOLICITACAO = $this->solicitacao;
          }
          if (isset($this->SOLICITACAO)) 
          {
              $_SESSION['SOLICITACAO'] = $this->SOLICITACAO;
          }
          if (isset($this->NM_where_filter_form))
          {
              $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['where_filter_form'] = $this->NM_where_filter_form;
              unset($_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['total']);
          }
          if (isset($this->sc_redir_atualiz))
          {
              $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['sc_redir_atualiz'] = $this->sc_redir_atualiz;
          }
          if (isset($this->sc_redir_insert))
          {
              $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['sc_redir_insert'] = $this->sc_redir_insert;
          }
          if (!isset($this->SOLICITACAO) && isset($this->solicitacao)) 
          {
              $this->SOLICITACAO = $this->solicitacao;
          }
          if (isset($this->SOLICITACAO)) 
          {
              $_SESSION['SOLICITACAO'] = $this->SOLICITACAO;
          }
      } 
      elseif (isset($script_case_init) && !empty($script_case_init) && isset($_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['parms']))
      {
          if ((!isset($this->nmgp_opcao) || ($this->nmgp_opcao != "incluir" && $this->nmgp_opcao != "alterar" && $this->nmgp_opcao != "excluir" && $this->nmgp_opcao != "novo" && $this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")) && (!isset($this->NM_ajax_opcao) || $this->NM_ajax_opcao == ""))
          {
              $todox = str_replace("?#?@?@?", "?#?@ ?@?", $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['parms']);
              $todo  = explode("?@?", $todox);
              $ix = 0;
              while (!empty($todo[$ix]))
              {
                 $cadapar = explode("?#?", $todo[$ix]);
                 if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                 {
                     $cadapar[0] = substr($cadapar[0], 11);
                     $cadapar[1] = $_SESSION[$cadapar[1]];
                 }
                 if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                 $Tmp_par = $cadapar[0];
                 $this->$Tmp_par = $cadapar[1];
                 $ix++;
              }
          }
      } 

      if (isset($this->nm_run_menu) && $this->nm_run_menu == 1)
      { 
          $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['nm_run_menu'] = 1;
      } 
      if (!$this->NM_ajax_flag && 'autocomp_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          $this->NM_ajax_flag = true;
      }

      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      if (isset($this->nm_evt_ret_edit) && '' != $this->nm_evt_ret_edit)
      {
          $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['lig_edit_lookup']     = true;
          $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['lig_edit_lookup_cb']  = $this->nm_evt_ret_edit;
          $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['lig_edit_lookup_row'] = isset($this->nm_evt_ret_row) ? $this->nm_evt_ret_row : '';
      }
      if (isset($_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['lig_edit_lookup']) && $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['lig_edit_lookup'])
      {
          $this->lig_edit_lookup     = true;
          $this->lig_edit_lookup_cb  = $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['lig_edit_lookup_cb'];
          $this->lig_edit_lookup_row = $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['lig_edit_lookup_row'];
      }
      if (!$this->Ini)
      { 
          $this->Ini = new empresa_documentos_mob_ini(); 
          $this->Ini->init();
          $this->nm_data = new nm_data("pt_br");
          $this->app_is_initializing = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['initialize'];
          if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos']))
          {
              foreach ($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos'] as $I_conf => $Conf_opt)
              {
                  $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob'][$I_conf]  = $Conf_opt;
              }
          }
      } 
      else 
      { 
         $this->nm_data = new nm_data("pt_br");
      } 
      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info'] = array();

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_ficha_cadastral'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N0',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_licenca_ambiental'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N8',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_solicitacao_mao_obra'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N1',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_falencia'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N9',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_extrato_esocial'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N2',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_crf_fgts'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N10',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_estatuto'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N3',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_cndt'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N11',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_cedula_identidade'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N4',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_tributos_federais'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N12',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_cnpj'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N5',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_cadin'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N13',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_endereco'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N6',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_pgrs'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N14',
      );

      $_SESSION['sc_session'][$script_case_init]['empresa_documentos_mob']['upload_field_info']['doc_ramo_atividade'] = array(
          'app_dir'            => $this->Ini->path_aplicacao,
          'app_name'           => 'empresa_documentos_mob',
          'upload_dir'         => $this->Ini->root . $this->Ini->path_imag_temp . '/',
          'upload_url'         => $this->Ini->path_imag_temp . '/',
          'upload_type'        => 'single',
          'upload_allowed_type'  => '/\.(pdf)$/i',
          'upload_max_size'  => null,
          'upload_file_height' => '',
          'upload_file_width'  => '',
          'upload_file_aspect' => '',
          'upload_file_type'   => 'N7',
      );

      unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['masterValue']);
      $this->Change_Menu = false;
      $run_iframe = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe']) && ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "R")) ? true : false;
      if (!$run_iframe && isset($_SESSION['scriptcase']['menu_atual']) && !$_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_call'] && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['sc_outra_jan']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['sc_outra_jan']))
      {
          $this->sc_init_menu = "x";
          if (isset($_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['empresa_documentos_mob']))
          {
              $this->sc_init_menu = $_SESSION['scriptcase'][$_SESSION['scriptcase']['menu_atual']]['sc_init']['empresa_documentos_mob'];
          }
          elseif (isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']]))
          {
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']] as $init => $resto)
              {
                  if ($this->Ini->sc_page == $init)
                  {
                      $this->sc_init_menu = $init;
                      break;
                  }
              }
          }
          if ($this->Ini->sc_page == $this->sc_init_menu && !isset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['empresa_documentos_mob']))
          {
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['empresa_documentos_mob']['link'] = $this->Ini->sc_protocolo . $this->Ini->server . $this->Ini->path_link . "" . SC_dir_app_name('empresa_documentos_mob') . "/";
               $_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu]['empresa_documentos_mob']['label'] = "Documentos Obrigatórios - Somente PDF";
               $this->Change_Menu = true;
          }
          elseif ($this->Ini->sc_page == $this->sc_init_menu)
          {
              $achou = false;
              foreach ($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu] as $apl => $parms)
              {
                  if ($apl == "empresa_documentos_mob")
                  {
                      $achou = true;
                  }
                  elseif ($achou)
                  {
                      unset($_SESSION['scriptcase']['menu_apls'][$_SESSION['scriptcase']['menu_atual']][$this->sc_init_menu][$apl]);
                      $this->Change_Menu = true;
                  }
              }
          }
      }
      if (!function_exists("nmButtonOutput"))
      {
          include_once($this->Ini->path_lib_php . "nm_gp_config_btn.php");
      }
      include("../_lib/css/" . $this->Ini->str_schema_all . "_form.php");
      $this->Ini->Str_btn_form    = trim($str_button);
      include($this->Ini->path_btn . $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form . $_SESSION['scriptcase']['reg_conf']['css_dir'] . '.php');
      $_SESSION['scriptcase']['css_form_help'] = '../_lib/css/' . $this->Ini->str_schema_all . "_form.css";
      $_SESSION['scriptcase']['css_form_help_dir'] = '../_lib/css/' . $this->Ini->str_schema_all . "_form" . $_SESSION['scriptcase']['reg_conf']['css_dir'] . ".css";
      $this->Db = $this->Ini->Db; 
      $this->Ini->str_google_fonts = isset($str_google_fonts)?$str_google_fonts:'';
      $this->Ini->Img_sep_form    = "/" . trim($str_toolbar_separator);
      $this->Ini->Color_bg_ajax   = !isset($str_ajax_bg)         || "" == trim($str_ajax_bg)         ? "#000" : $str_ajax_bg;
      $this->Ini->Border_c_ajax   = !isset($str_ajax_border_c)   || "" == trim($str_ajax_border_c)   ? ""     : $str_ajax_border_c;
      $this->Ini->Border_s_ajax   = !isset($str_ajax_border_s)   || "" == trim($str_ajax_border_s)   ? ""     : $str_ajax_border_s;
      $this->Ini->Border_w_ajax   = !isset($str_ajax_border_w)   || "" == trim($str_ajax_border_w)   ? ""     : $str_ajax_border_w;
      $this->Ini->Block_img_exp   = !isset($str_block_exp)       || "" == trim($str_block_exp)       ? ""     : $str_block_exp;
      $this->Ini->Block_img_col   = !isset($str_block_col)       || "" == trim($str_block_col)       ? ""     : $str_block_col;
      $this->Ini->Msg_ico_title   = !isset($str_msg_ico_title)   || "" == trim($str_msg_ico_title)   ? ""     : $str_msg_ico_title;
      $this->Ini->Msg_ico_body    = !isset($str_msg_ico_body)    || "" == trim($str_msg_ico_body)    ? ""     : $str_msg_ico_body;
      $this->Ini->Err_ico_title   = !isset($str_err_ico_title)   || "" == trim($str_err_ico_title)   ? ""     : $str_err_ico_title;
      $this->Ini->Err_ico_body    = !isset($str_err_ico_body)    || "" == trim($str_err_ico_body)    ? ""     : $str_err_ico_body;
      $this->Ini->Cal_ico_back    = !isset($str_cal_ico_back)    || "" == trim($str_cal_ico_back)    ? ""     : $str_cal_ico_back;
      $this->Ini->Cal_ico_for     = !isset($str_cal_ico_for)     || "" == trim($str_cal_ico_for)     ? ""     : $str_cal_ico_for;
      $this->Ini->Cal_ico_close   = !isset($str_cal_ico_close)   || "" == trim($str_cal_ico_close)   ? ""     : $str_cal_ico_close;
      $this->Ini->Tab_space       = !isset($str_tab_space)       || "" == trim($str_tab_space)       ? ""     : $str_tab_space;
      $this->Ini->Bubble_tail     = !isset($str_bubble_tail)     || "" == trim($str_bubble_tail)     ? ""     : $str_bubble_tail;
      $this->Ini->Label_sort_pos  = !isset($str_label_sort_pos)  || "" == trim($str_label_sort_pos)  ? ""     : $str_label_sort_pos;
      $this->Ini->Label_sort      = !isset($str_label_sort)      || "" == trim($str_label_sort)      ? ""     : $str_label_sort;
      $this->Ini->Label_sort_asc  = !isset($str_label_sort_asc)  || "" == trim($str_label_sort_asc)  ? ""     : $str_label_sort_asc;
      $this->Ini->Label_sort_desc = !isset($str_label_sort_desc) || "" == trim($str_label_sort_desc) ? ""     : $str_label_sort_desc;
      $this->Ini->Img_status_ok       = !isset($str_img_status_ok)  || "" == trim($str_img_status_ok)   ? ""     : $str_img_status_ok;
      $this->Ini->Img_status_err      = !isset($str_img_status_err) || "" == trim($str_img_status_err)  ? ""     : $str_img_status_err;
      $this->Ini->Css_status          = "scFormInputError";
      $this->Ini->Css_status_pwd_box  = "scFormInputErrorPwdBox";
      $this->Ini->Css_status_pwd_text = "scFormInputErrorPwdText";
      $this->Ini->Error_icon_span      = !isset($str_error_icon_span)  || "" == trim($str_error_icon_span)  ? false  : "message" == $str_error_icon_span;
      $this->Ini->Img_qs_search        = !isset($img_qs_search)        || "" == trim($img_qs_search)        ? "scriptcase__NM__qs_lupa.png"  : $img_qs_search;
      $this->Ini->Img_qs_clean         = !isset($img_qs_clean)         || "" == trim($img_qs_clean)         ? "scriptcase__NM__qs_close.png" : $img_qs_clean;
      $this->Ini->Str_qs_image_padding = !isset($str_qs_image_padding) || "" == trim($str_qs_image_padding) ? "0"                            : $str_qs_image_padding;
      $this->Ini->App_div_tree_img_col = trim($app_div_str_tree_col);
      $this->Ini->App_div_tree_img_exp = trim($app_div_str_tree_exp);
      $this->Ini->form_table_width     = isset($str_form_table_width) && '' != trim($str_form_table_width) ? $str_form_table_width : '';

        $this->classes_100perc_fields['table'] = '';
        $this->classes_100perc_fields['input'] = '';
        $this->classes_100perc_fields['span_input'] = '';
        $this->classes_100perc_fields['span_select'] = '';
        $this->classes_100perc_fields['style_category'] = '';
        $this->classes_100perc_fields['keep_field_size'] = true;



      $_SESSION['scriptcase']['error_icon']['empresa_documentos_mob']  = "<img src=\"" . $this->Ini->path_icones . "/scriptcase__NM__btn__NM__scriptcase9_Lemon__NM__nm_scriptcase9_Lemon_error.png\" style=\"border-width: 0px\" align=\"top\">&nbsp;";
      $_SESSION['scriptcase']['error_close']['empresa_documentos_mob'] = "<td>" . nmButtonOutput($this->arr_buttons, "berrm_clse", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "document.getElementById('id_error_display_fixed').style.display = 'none'; document.getElementById('id_error_message_fixed').innerHTML = ''; return false", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "") . "</td>";

      $this->Embutida_proc = isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_proc']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_proc'] : $this->Embutida_proc;
      $this->Embutida_form = isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_form']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_form'] : $this->Embutida_form;
      $this->Embutida_call = isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_call']) ? $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_call'] : $this->Embutida_call;

      $this->form_3versions_single = false;

       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['table_refresh'] = false;

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit'])
      {
          $this->Grid_editavel = ('on' == $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit']) ? true : false;
      }
      if (isset($this->Grid_editavel) && $this->Grid_editavel)
      {
          $this->Embutida_form  = true;
          $this->Embutida_ronly = true;
      }
      $this->Embutida_multi = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_multi']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_multi'])
      {
          $this->Grid_editavel  = false;
          $this->Embutida_form  = false;
          $this->Embutida_ronly = false;
          $this->Embutida_multi = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_tp_pag']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_tp_pag'])
      {
          $this->form_paginacao = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_tp_pag'];
      }

      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_form']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_form'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_form'] = $this->Embutida_form;
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit'] = $this->Grid_editavel ? 'on' : 'off';
      }
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit']) || '' == $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit'])
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_grid_edit'] = $this->Embutida_call;
      }

      $this->Ini->cor_grid_par = $this->Ini->cor_grid_impar;
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->nmgp_url_saida  = $nm_url_saida;
      $this->nmgp_form_show  = "on";
      $this->nmgp_form_empty = false;
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_valida.php", "C", "NM_Valida") ; 
      $teste_validade = new NM_Valida ;

      if (isset($this->NM_ajax_info['param']['doc_ficha_cadastral_ul_name']) && '' != $this->NM_ajax_info['param']['doc_ficha_cadastral_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_ficha_cadastral_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_ficha_cadastral_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_ficha_cadastral_ul_name];
          }
          $this->doc_ficha_cadastral = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_ficha_cadastral_ul_name'];
          $this->doc_ficha_cadastral_scfile_name = substr($this->NM_ajax_info['param']['doc_ficha_cadastral_ul_name'], 12);
          $this->doc_ficha_cadastral_scfile_type = $this->NM_ajax_info['param']['doc_ficha_cadastral_ul_type'];
          $this->doc_ficha_cadastral_ul_name = $this->NM_ajax_info['param']['doc_ficha_cadastral_ul_name'];
          $this->doc_ficha_cadastral_ul_type = $this->NM_ajax_info['param']['doc_ficha_cadastral_ul_type'];
      }
      elseif (isset($this->doc_ficha_cadastral_ul_name) && '' != $this->doc_ficha_cadastral_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_ficha_cadastral_ul_name]))
          {
              $this->doc_ficha_cadastral_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_ficha_cadastral_ul_name];
          }
          $this->doc_ficha_cadastral = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_ficha_cadastral_ul_name;
          $this->doc_ficha_cadastral_scfile_name = substr($this->doc_ficha_cadastral_ul_name, 12);
          $this->doc_ficha_cadastral_scfile_type = $this->doc_ficha_cadastral_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_name']) && '' != $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_solicitacao_mao_obra_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_solicitacao_mao_obra_ul_name];
          }
          $this->doc_solicitacao_mao_obra = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_name'];
          $this->doc_solicitacao_mao_obra_scfile_name = substr($this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_name'], 12);
          $this->doc_solicitacao_mao_obra_scfile_type = $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_type'];
          $this->doc_solicitacao_mao_obra_ul_name = $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_name'];
          $this->doc_solicitacao_mao_obra_ul_type = $this->NM_ajax_info['param']['doc_solicitacao_mao_obra_ul_type'];
      }
      elseif (isset($this->doc_solicitacao_mao_obra_ul_name) && '' != $this->doc_solicitacao_mao_obra_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_solicitacao_mao_obra_ul_name]))
          {
              $this->doc_solicitacao_mao_obra_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_solicitacao_mao_obra_ul_name];
          }
          $this->doc_solicitacao_mao_obra = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_solicitacao_mao_obra_ul_name;
          $this->doc_solicitacao_mao_obra_scfile_name = substr($this->doc_solicitacao_mao_obra_ul_name, 12);
          $this->doc_solicitacao_mao_obra_scfile_type = $this->doc_solicitacao_mao_obra_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_extrato_esocial_ul_name']) && '' != $this->NM_ajax_info['param']['doc_extrato_esocial_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_extrato_esocial_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_extrato_esocial_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_extrato_esocial_ul_name];
          }
          $this->doc_extrato_esocial = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_extrato_esocial_ul_name'];
          $this->doc_extrato_esocial_scfile_name = substr($this->NM_ajax_info['param']['doc_extrato_esocial_ul_name'], 12);
          $this->doc_extrato_esocial_scfile_type = $this->NM_ajax_info['param']['doc_extrato_esocial_ul_type'];
          $this->doc_extrato_esocial_ul_name = $this->NM_ajax_info['param']['doc_extrato_esocial_ul_name'];
          $this->doc_extrato_esocial_ul_type = $this->NM_ajax_info['param']['doc_extrato_esocial_ul_type'];
      }
      elseif (isset($this->doc_extrato_esocial_ul_name) && '' != $this->doc_extrato_esocial_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_extrato_esocial_ul_name]))
          {
              $this->doc_extrato_esocial_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_extrato_esocial_ul_name];
          }
          $this->doc_extrato_esocial = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_extrato_esocial_ul_name;
          $this->doc_extrato_esocial_scfile_name = substr($this->doc_extrato_esocial_ul_name, 12);
          $this->doc_extrato_esocial_scfile_type = $this->doc_extrato_esocial_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_estatuto_ul_name']) && '' != $this->NM_ajax_info['param']['doc_estatuto_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_estatuto_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_estatuto_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_estatuto_ul_name];
          }
          $this->doc_estatuto = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_estatuto_ul_name'];
          $this->doc_estatuto_scfile_name = substr($this->NM_ajax_info['param']['doc_estatuto_ul_name'], 12);
          $this->doc_estatuto_scfile_type = $this->NM_ajax_info['param']['doc_estatuto_ul_type'];
          $this->doc_estatuto_ul_name = $this->NM_ajax_info['param']['doc_estatuto_ul_name'];
          $this->doc_estatuto_ul_type = $this->NM_ajax_info['param']['doc_estatuto_ul_type'];
      }
      elseif (isset($this->doc_estatuto_ul_name) && '' != $this->doc_estatuto_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_estatuto_ul_name]))
          {
              $this->doc_estatuto_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_estatuto_ul_name];
          }
          $this->doc_estatuto = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_estatuto_ul_name;
          $this->doc_estatuto_scfile_name = substr($this->doc_estatuto_ul_name, 12);
          $this->doc_estatuto_scfile_type = $this->doc_estatuto_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_cedula_identidade_ul_name']) && '' != $this->NM_ajax_info['param']['doc_cedula_identidade_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cedula_identidade_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_cedula_identidade_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cedula_identidade_ul_name];
          }
          $this->doc_cedula_identidade = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_cedula_identidade_ul_name'];
          $this->doc_cedula_identidade_scfile_name = substr($this->NM_ajax_info['param']['doc_cedula_identidade_ul_name'], 12);
          $this->doc_cedula_identidade_scfile_type = $this->NM_ajax_info['param']['doc_cedula_identidade_ul_type'];
          $this->doc_cedula_identidade_ul_name = $this->NM_ajax_info['param']['doc_cedula_identidade_ul_name'];
          $this->doc_cedula_identidade_ul_type = $this->NM_ajax_info['param']['doc_cedula_identidade_ul_type'];
      }
      elseif (isset($this->doc_cedula_identidade_ul_name) && '' != $this->doc_cedula_identidade_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cedula_identidade_ul_name]))
          {
              $this->doc_cedula_identidade_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cedula_identidade_ul_name];
          }
          $this->doc_cedula_identidade = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_cedula_identidade_ul_name;
          $this->doc_cedula_identidade_scfile_name = substr($this->doc_cedula_identidade_ul_name, 12);
          $this->doc_cedula_identidade_scfile_type = $this->doc_cedula_identidade_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_cnpj_ul_name']) && '' != $this->NM_ajax_info['param']['doc_cnpj_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cnpj_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_cnpj_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cnpj_ul_name];
          }
          $this->doc_cnpj = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_cnpj_ul_name'];
          $this->doc_cnpj_scfile_name = substr($this->NM_ajax_info['param']['doc_cnpj_ul_name'], 12);
          $this->doc_cnpj_scfile_type = $this->NM_ajax_info['param']['doc_cnpj_ul_type'];
          $this->doc_cnpj_ul_name = $this->NM_ajax_info['param']['doc_cnpj_ul_name'];
          $this->doc_cnpj_ul_type = $this->NM_ajax_info['param']['doc_cnpj_ul_type'];
      }
      elseif (isset($this->doc_cnpj_ul_name) && '' != $this->doc_cnpj_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cnpj_ul_name]))
          {
              $this->doc_cnpj_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cnpj_ul_name];
          }
          $this->doc_cnpj = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_cnpj_ul_name;
          $this->doc_cnpj_scfile_name = substr($this->doc_cnpj_ul_name, 12);
          $this->doc_cnpj_scfile_type = $this->doc_cnpj_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_endereco_ul_name']) && '' != $this->NM_ajax_info['param']['doc_endereco_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_endereco_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_endereco_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_endereco_ul_name];
          }
          $this->doc_endereco = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_endereco_ul_name'];
          $this->doc_endereco_scfile_name = substr($this->NM_ajax_info['param']['doc_endereco_ul_name'], 12);
          $this->doc_endereco_scfile_type = $this->NM_ajax_info['param']['doc_endereco_ul_type'];
          $this->doc_endereco_ul_name = $this->NM_ajax_info['param']['doc_endereco_ul_name'];
          $this->doc_endereco_ul_type = $this->NM_ajax_info['param']['doc_endereco_ul_type'];
      }
      elseif (isset($this->doc_endereco_ul_name) && '' != $this->doc_endereco_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_endereco_ul_name]))
          {
              $this->doc_endereco_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_endereco_ul_name];
          }
          $this->doc_endereco = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_endereco_ul_name;
          $this->doc_endereco_scfile_name = substr($this->doc_endereco_ul_name, 12);
          $this->doc_endereco_scfile_type = $this->doc_endereco_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_ramo_atividade_ul_name']) && '' != $this->NM_ajax_info['param']['doc_ramo_atividade_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_ramo_atividade_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_ramo_atividade_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_ramo_atividade_ul_name];
          }
          $this->doc_ramo_atividade = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_ramo_atividade_ul_name'];
          $this->doc_ramo_atividade_scfile_name = substr($this->NM_ajax_info['param']['doc_ramo_atividade_ul_name'], 12);
          $this->doc_ramo_atividade_scfile_type = $this->NM_ajax_info['param']['doc_ramo_atividade_ul_type'];
          $this->doc_ramo_atividade_ul_name = $this->NM_ajax_info['param']['doc_ramo_atividade_ul_name'];
          $this->doc_ramo_atividade_ul_type = $this->NM_ajax_info['param']['doc_ramo_atividade_ul_type'];
      }
      elseif (isset($this->doc_ramo_atividade_ul_name) && '' != $this->doc_ramo_atividade_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_ramo_atividade_ul_name]))
          {
              $this->doc_ramo_atividade_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_ramo_atividade_ul_name];
          }
          $this->doc_ramo_atividade = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_ramo_atividade_ul_name;
          $this->doc_ramo_atividade_scfile_name = substr($this->doc_ramo_atividade_ul_name, 12);
          $this->doc_ramo_atividade_scfile_type = $this->doc_ramo_atividade_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_licenca_ambiental_ul_name']) && '' != $this->NM_ajax_info['param']['doc_licenca_ambiental_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_licenca_ambiental_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_licenca_ambiental_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_licenca_ambiental_ul_name];
          }
          $this->doc_licenca_ambiental = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_licenca_ambiental_ul_name'];
          $this->doc_licenca_ambiental_scfile_name = substr($this->NM_ajax_info['param']['doc_licenca_ambiental_ul_name'], 12);
          $this->doc_licenca_ambiental_scfile_type = $this->NM_ajax_info['param']['doc_licenca_ambiental_ul_type'];
          $this->doc_licenca_ambiental_ul_name = $this->NM_ajax_info['param']['doc_licenca_ambiental_ul_name'];
          $this->doc_licenca_ambiental_ul_type = $this->NM_ajax_info['param']['doc_licenca_ambiental_ul_type'];
      }
      elseif (isset($this->doc_licenca_ambiental_ul_name) && '' != $this->doc_licenca_ambiental_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_licenca_ambiental_ul_name]))
          {
              $this->doc_licenca_ambiental_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_licenca_ambiental_ul_name];
          }
          $this->doc_licenca_ambiental = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_licenca_ambiental_ul_name;
          $this->doc_licenca_ambiental_scfile_name = substr($this->doc_licenca_ambiental_ul_name, 12);
          $this->doc_licenca_ambiental_scfile_type = $this->doc_licenca_ambiental_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_falencia_ul_name']) && '' != $this->NM_ajax_info['param']['doc_falencia_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_falencia_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_falencia_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_falencia_ul_name];
          }
          $this->doc_falencia = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_falencia_ul_name'];
          $this->doc_falencia_scfile_name = substr($this->NM_ajax_info['param']['doc_falencia_ul_name'], 12);
          $this->doc_falencia_scfile_type = $this->NM_ajax_info['param']['doc_falencia_ul_type'];
          $this->doc_falencia_ul_name = $this->NM_ajax_info['param']['doc_falencia_ul_name'];
          $this->doc_falencia_ul_type = $this->NM_ajax_info['param']['doc_falencia_ul_type'];
      }
      elseif (isset($this->doc_falencia_ul_name) && '' != $this->doc_falencia_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_falencia_ul_name]))
          {
              $this->doc_falencia_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_falencia_ul_name];
          }
          $this->doc_falencia = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_falencia_ul_name;
          $this->doc_falencia_scfile_name = substr($this->doc_falencia_ul_name, 12);
          $this->doc_falencia_scfile_type = $this->doc_falencia_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_crf_fgts_ul_name']) && '' != $this->NM_ajax_info['param']['doc_crf_fgts_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_crf_fgts_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_crf_fgts_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_crf_fgts_ul_name];
          }
          $this->doc_crf_fgts = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_crf_fgts_ul_name'];
          $this->doc_crf_fgts_scfile_name = substr($this->NM_ajax_info['param']['doc_crf_fgts_ul_name'], 12);
          $this->doc_crf_fgts_scfile_type = $this->NM_ajax_info['param']['doc_crf_fgts_ul_type'];
          $this->doc_crf_fgts_ul_name = $this->NM_ajax_info['param']['doc_crf_fgts_ul_name'];
          $this->doc_crf_fgts_ul_type = $this->NM_ajax_info['param']['doc_crf_fgts_ul_type'];
      }
      elseif (isset($this->doc_crf_fgts_ul_name) && '' != $this->doc_crf_fgts_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_crf_fgts_ul_name]))
          {
              $this->doc_crf_fgts_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_crf_fgts_ul_name];
          }
          $this->doc_crf_fgts = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_crf_fgts_ul_name;
          $this->doc_crf_fgts_scfile_name = substr($this->doc_crf_fgts_ul_name, 12);
          $this->doc_crf_fgts_scfile_type = $this->doc_crf_fgts_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_cndt_ul_name']) && '' != $this->NM_ajax_info['param']['doc_cndt_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cndt_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_cndt_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cndt_ul_name];
          }
          $this->doc_cndt = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_cndt_ul_name'];
          $this->doc_cndt_scfile_name = substr($this->NM_ajax_info['param']['doc_cndt_ul_name'], 12);
          $this->doc_cndt_scfile_type = $this->NM_ajax_info['param']['doc_cndt_ul_type'];
          $this->doc_cndt_ul_name = $this->NM_ajax_info['param']['doc_cndt_ul_name'];
          $this->doc_cndt_ul_type = $this->NM_ajax_info['param']['doc_cndt_ul_type'];
      }
      elseif (isset($this->doc_cndt_ul_name) && '' != $this->doc_cndt_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cndt_ul_name]))
          {
              $this->doc_cndt_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cndt_ul_name];
          }
          $this->doc_cndt = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_cndt_ul_name;
          $this->doc_cndt_scfile_name = substr($this->doc_cndt_ul_name, 12);
          $this->doc_cndt_scfile_type = $this->doc_cndt_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_tributos_federais_ul_name']) && '' != $this->NM_ajax_info['param']['doc_tributos_federais_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_tributos_federais_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_tributos_federais_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_tributos_federais_ul_name];
          }
          $this->doc_tributos_federais = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_tributos_federais_ul_name'];
          $this->doc_tributos_federais_scfile_name = substr($this->NM_ajax_info['param']['doc_tributos_federais_ul_name'], 12);
          $this->doc_tributos_federais_scfile_type = $this->NM_ajax_info['param']['doc_tributos_federais_ul_type'];
          $this->doc_tributos_federais_ul_name = $this->NM_ajax_info['param']['doc_tributos_federais_ul_name'];
          $this->doc_tributos_federais_ul_type = $this->NM_ajax_info['param']['doc_tributos_federais_ul_type'];
      }
      elseif (isset($this->doc_tributos_federais_ul_name) && '' != $this->doc_tributos_federais_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_tributos_federais_ul_name]))
          {
              $this->doc_tributos_federais_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_tributos_federais_ul_name];
          }
          $this->doc_tributos_federais = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_tributos_federais_ul_name;
          $this->doc_tributos_federais_scfile_name = substr($this->doc_tributos_federais_ul_name, 12);
          $this->doc_tributos_federais_scfile_type = $this->doc_tributos_federais_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_cadin_ul_name']) && '' != $this->NM_ajax_info['param']['doc_cadin_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cadin_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_cadin_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cadin_ul_name];
          }
          $this->doc_cadin = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_cadin_ul_name'];
          $this->doc_cadin_scfile_name = substr($this->NM_ajax_info['param']['doc_cadin_ul_name'], 12);
          $this->doc_cadin_scfile_type = $this->NM_ajax_info['param']['doc_cadin_ul_type'];
          $this->doc_cadin_ul_name = $this->NM_ajax_info['param']['doc_cadin_ul_name'];
          $this->doc_cadin_ul_type = $this->NM_ajax_info['param']['doc_cadin_ul_type'];
      }
      elseif (isset($this->doc_cadin_ul_name) && '' != $this->doc_cadin_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cadin_ul_name]))
          {
              $this->doc_cadin_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_cadin_ul_name];
          }
          $this->doc_cadin = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_cadin_ul_name;
          $this->doc_cadin_scfile_name = substr($this->doc_cadin_ul_name, 12);
          $this->doc_cadin_scfile_type = $this->doc_cadin_ul_type;
      }
      if (isset($this->NM_ajax_info['param']['doc_pgrs_ul_name']) && '' != $this->NM_ajax_info['param']['doc_pgrs_ul_name'])
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_pgrs_ul_name]))
          {
              $this->NM_ajax_info['param']['doc_pgrs_ul_name'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_pgrs_ul_name];
          }
          $this->doc_pgrs = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->NM_ajax_info['param']['doc_pgrs_ul_name'];
          $this->doc_pgrs_scfile_name = substr($this->NM_ajax_info['param']['doc_pgrs_ul_name'], 12);
          $this->doc_pgrs_scfile_type = $this->NM_ajax_info['param']['doc_pgrs_ul_type'];
          $this->doc_pgrs_ul_name = $this->NM_ajax_info['param']['doc_pgrs_ul_name'];
          $this->doc_pgrs_ul_type = $this->NM_ajax_info['param']['doc_pgrs_ul_type'];
      }
      elseif (isset($this->doc_pgrs_ul_name) && '' != $this->doc_pgrs_ul_name)
      {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_pgrs_ul_name]))
          {
              $this->doc_pgrs_ul_name = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_field_ul_name'][$this->doc_pgrs_ul_name];
          }
          $this->doc_pgrs = $this->Ini->root . $this->Ini->path_imag_temp . '/' . $this->doc_pgrs_ul_name;
          $this->doc_pgrs_scfile_name = substr($this->doc_pgrs_ul_name, 12);
          $this->doc_pgrs_scfile_type = $this->doc_pgrs_ul_type;
      }

      $this->loadFieldConfig();

      if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['first_time'])
      {
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['insert']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['new']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['update']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['delete']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['first']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['back']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['forward']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['last']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['qsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['dynsearch']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['summary']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['navpage']);
          unset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['goto']);
      }
      $this->NM_cancel_return_new = (isset($this->NM_cancel_return_new) && $this->NM_cancel_return_new == 1) ? "1" : "";
      $this->NM_cancel_insert_new = ((isset($this->NM_cancel_insert_new) && $this->NM_cancel_insert_new == 1) || $this->NM_cancel_return_new == 1) ? "document.F5.action='" . $nm_url_saida . "';" : "";
      if (isset($this->NM_btn_insert) && '' != $this->NM_btn_insert && (!isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['insert']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['insert']))
      {
          if ('N' == $this->NM_btn_insert)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['insert'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['insert'] = 'on';
          }
      }
      if (isset($this->NM_btn_new) && 'N' == $this->NM_btn_new)
      {
          $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['new'] = 'off';
      }
      if (isset($this->NM_btn_update) && '' != $this->NM_btn_update && (!isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['update']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['update']))
      {
          if ('N' == $this->NM_btn_update)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['update'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['update'] = 'on';
          }
      }
      if (isset($this->NM_btn_delete) && '' != $this->NM_btn_delete && (!isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['delete']) || '' == $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['delete']))
      {
          if ('N' == $this->NM_btn_delete)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['delete'] = 'off';
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['delete'] = 'on';
          }
      }
      if (isset($this->NM_btn_navega) && '' != $this->NM_btn_navega)
      {
          if ('N' == $this->NM_btn_navega)
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['first']     = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['back']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['forward']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['last']      = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['qsearch']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['dynsearch'] = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['summary']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['navpage']   = 'off';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['goto']      = 'off';
              $this->Nav_permite_ava = false;
              $this->Nav_permite_ret = false;
          }
          else
          {
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['first']     = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['back']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['forward']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['last']      = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['qsearch']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['dynsearch'] = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['summary']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['navpage']   = 'on';
              $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['goto']      = 'on';
          }
      }

      $this->nmgp_botoes['cancel'] = "on";
      $this->nmgp_botoes['exit'] = "on";
      $this->nmgp_botoes['new'] = "on";
      $this->nmgp_botoes['insert'] = "on";
      $this->nmgp_botoes['copy'] = "off";
      $this->nmgp_botoes['update'] = "on";
      $this->nmgp_botoes['delete'] = "on";
      $this->nmgp_botoes['first'] = "on";
      $this->nmgp_botoes['back'] = "on";
      $this->nmgp_botoes['forward'] = "on";
      $this->nmgp_botoes['last'] = "on";
      $this->nmgp_botoes['summary'] = "on";
      $this->nmgp_botoes['navpage'] = "off";
      $this->nmgp_botoes['goto'] = "off";
      $this->nmgp_botoes['qtline'] = "off";
      $this->nmgp_botoes['reload'] = "on";
      if (isset($this->NM_btn_cancel) && 'N' == $this->NM_btn_cancel)
      {
          $this->nmgp_botoes['cancel'] = "off";
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_orig'] = " where (sol_id = " . $_SESSION['SOLICITACAO'] . ")";
      if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_pesq']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_pesq'] = " where (sol_id = " . $_SESSION['SOLICITACAO'] . ")";
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_pesq_filtro'] = "";
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_pesq_filtro'];
      if ($this->NM_ajax_flag && 'event_' == substr($this->NM_ajax_opcao, 0, 6)) {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['buttonStatus'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['iframe_filtro']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['iframe_filtro'] == "S")
      {
          $this->nmgp_botoes['exit'] = "off";
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['btn_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['btn_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['btn_display'] as $NM_cada_btn => $NM_cada_opc)
          {
              $this->nmgp_botoes[$NM_cada_btn] = $NM_cada_opc;
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['new']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['new'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['new'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['delete'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['first']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['first'] != '')
      {
          $this->nmgp_botoes['first'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['first'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['back']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['back'] != '')
      {
          $this->nmgp_botoes['back'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['back'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['forward']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['forward'] != '')
      {
          $this->nmgp_botoes['forward'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['forward'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['last']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['last'] != '')
      {
          $this->nmgp_botoes['last'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['last'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['qsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['qsearch'] != '')
      {
          $this->nmgp_botoes['qsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['qsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['dynsearch']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['dynsearch'] != '')
      {
          $this->nmgp_botoes['dynsearch'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['dynsearch'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['summary']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['summary'] != '')
      {
          $this->nmgp_botoes['summary'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['summary'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['navpage']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['navpage'] != '')
      {
          $this->nmgp_botoes['navpage'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['navpage'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['goto']) && $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['goto'] != '')
      {
          $this->nmgp_botoes['goto'] = $_SESSION['scriptcase']['sc_apl_conf_lig']['empresa_documentos_mob']['goto'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_insert']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_insert'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_update']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_update'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_delete']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_delete'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_btn_nav']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_btn_nav'] != '')
      {
          $this->nmgp_botoes['first']   = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['back']    = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['forward'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_btn_nav'];
          $this->nmgp_botoes['last']    = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_btn_nav'];
      }

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['under_dashboard'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['maximized']) {
          $tmpDashboardApp = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['dashboard_app'];
          if (isset($_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['empresa_documentos_mob'])) {
              $tmpDashboardButtons = $_SESSION['scriptcase']['dashboard_toolbar'][$tmpDashboardApp]['empresa_documentos_mob'];

              $this->nmgp_botoes['update']     = $tmpDashboardButtons['form_update']    ? 'on' : 'off';
              $this->nmgp_botoes['new']        = $tmpDashboardButtons['form_insert']    ? 'on' : 'off';
              $this->nmgp_botoes['insert']     = $tmpDashboardButtons['form_insert']    ? 'on' : 'off';
              $this->nmgp_botoes['delete']     = $tmpDashboardButtons['form_delete']    ? 'on' : 'off';
              $this->nmgp_botoes['copy']       = $tmpDashboardButtons['form_copy']      ? 'on' : 'off';
              $this->nmgp_botoes['first']      = $tmpDashboardButtons['form_navigate']  ? 'on' : 'off';
              $this->nmgp_botoes['back']       = $tmpDashboardButtons['form_navigate']  ? 'on' : 'off';
              $this->nmgp_botoes['last']       = $tmpDashboardButtons['form_navigate']  ? 'on' : 'off';
              $this->nmgp_botoes['forward']    = $tmpDashboardButtons['form_navigate']  ? 'on' : 'off';
              $this->nmgp_botoes['navpage']    = $tmpDashboardButtons['form_navpage']   ? 'on' : 'off';
              $this->nmgp_botoes['goto']       = $tmpDashboardButtons['form_goto']      ? 'on' : 'off';
              $this->nmgp_botoes['qtline']     = $tmpDashboardButtons['form_lineqty']   ? 'on' : 'off';
              $this->nmgp_botoes['summary']    = $tmpDashboardButtons['form_summary']   ? 'on' : 'off';
              $this->nmgp_botoes['qsearch']    = $tmpDashboardButtons['form_qsearch']   ? 'on' : 'off';
              $this->nmgp_botoes['dynsearch']  = $tmpDashboardButtons['form_dynsearch'] ? 'on' : 'off';
              $this->nmgp_botoes['reload']     = $tmpDashboardButtons['form_reload']    ? 'on' : 'off';
          }
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['insert']) && $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['insert'] != '')
      {
          $this->nmgp_botoes['new']    = $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['insert'];
          $this->nmgp_botoes['insert'] = $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['insert'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['update']) && $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['update'] != '')
      {
          $this->nmgp_botoes['update'] = $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['update'];
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['delete']) && $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['delete'] != '')
      {
          $this->nmgp_botoes['delete'] = $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['delete'];
      }

      if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
              $this->NM_ajax_info['fieldDisplay'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['field_readonly']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['field_readonly']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['field_readonly'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->nmgp_cmp_readonly[$NM_cada_field] = "on";
              $this->NM_ajax_info['readOnly'][$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['exit']) && $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['exit'] != '')
      {
          $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page]       = $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['exit'];
          $_SESSION['scriptcase']['sc_force_url_saida'][$this->Ini->sc_page] = true;
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_form']))
      {
          $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_form'];
          if (!isset($this->sol_id)){$this->sol_id = $this->nmgp_dados_form['sol_id'];} 
          if (!isset($this->doc_ficha_cadastral_stat)){$this->doc_ficha_cadastral_stat = $this->nmgp_dados_form['doc_ficha_cadastral_stat'];} 
          if (!isset($this->doc_solicitacao_mao_obra_stat)){$this->doc_solicitacao_mao_obra_stat = $this->nmgp_dados_form['doc_solicitacao_mao_obra_stat'];} 
          if (!isset($this->doc_extrato_esocial_stat)){$this->doc_extrato_esocial_stat = $this->nmgp_dados_form['doc_extrato_esocial_stat'];} 
          if (!isset($this->doc_estatuto_stat)){$this->doc_estatuto_stat = $this->nmgp_dados_form['doc_estatuto_stat'];} 
          if (!isset($this->doc_cedula_identidade_stat)){$this->doc_cedula_identidade_stat = $this->nmgp_dados_form['doc_cedula_identidade_stat'];} 
          if (!isset($this->doc_cnpj_stat)){$this->doc_cnpj_stat = $this->nmgp_dados_form['doc_cnpj_stat'];} 
          if (!isset($this->doc_endereco_stat)){$this->doc_endereco_stat = $this->nmgp_dados_form['doc_endereco_stat'];} 
          if (!isset($this->doc_ramo_atividade_stat)){$this->doc_ramo_atividade_stat = $this->nmgp_dados_form['doc_ramo_atividade_stat'];} 
          if (!isset($this->doc_licenca_ambiental_stat)){$this->doc_licenca_ambiental_stat = $this->nmgp_dados_form['doc_licenca_ambiental_stat'];} 
          if (!isset($this->doc_falencia_stat)){$this->doc_falencia_stat = $this->nmgp_dados_form['doc_falencia_stat'];} 
          if (!isset($this->doc_crf_fgts_stat)){$this->doc_crf_fgts_stat = $this->nmgp_dados_form['doc_crf_fgts_stat'];} 
          if (!isset($this->doc_cndt_stat)){$this->doc_cndt_stat = $this->nmgp_dados_form['doc_cndt_stat'];} 
          if (!isset($this->doc_tributos_federais_stat)){$this->doc_tributos_federais_stat = $this->nmgp_dados_form['doc_tributos_federais_stat'];} 
          if (!isset($this->doc_cadin_stat)){$this->doc_cadin_stat = $this->nmgp_dados_form['doc_cadin_stat'];} 
          if (!isset($this->doc_pgrs_stat)){$this->doc_pgrs_stat = $this->nmgp_dados_form['doc_pgrs_stat'];} 
      }
      $glo_senha_protect = (isset($_SESSION['scriptcase']['glo_senha_protect'])) ? $_SESSION['scriptcase']['glo_senha_protect'] : "S";
      $this->aba_iframe = false;
      if (isset($_SESSION['scriptcase']['sc_aba_iframe']))
      {
          foreach ($_SESSION['scriptcase']['sc_aba_iframe'] as $aba => $apls_aba)
          {
              if (in_array("empresa_documentos_mob", $apls_aba))
              {
                  $this->aba_iframe = true;
                  break;
              }
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['iframe_menu'] && (!isset($_SESSION['scriptcase']['menu_mobile']) || empty($_SESSION['scriptcase']['menu_mobile'])))
      {
          $this->aba_iframe = true;
      }
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_gp_limpa.php", "F", "nm_limpa_valor") ; 
      $this->Ini->sc_Include($this->Ini->path_libs . "/nm_gc.php", "F", "nm_gc") ; 
      $_SESSION['scriptcase']['sc_tab_meses']['int'] = array(
                                      $this->Ini->Nm_lang['lang_mnth_janu'],
                                      $this->Ini->Nm_lang['lang_mnth_febr'],
                                      $this->Ini->Nm_lang['lang_mnth_marc'],
                                      $this->Ini->Nm_lang['lang_mnth_apri'],
                                      $this->Ini->Nm_lang['lang_mnth_mayy'],
                                      $this->Ini->Nm_lang['lang_mnth_june'],
                                      $this->Ini->Nm_lang['lang_mnth_july'],
                                      $this->Ini->Nm_lang['lang_mnth_augu'],
                                      $this->Ini->Nm_lang['lang_mnth_sept'],
                                      $this->Ini->Nm_lang['lang_mnth_octo'],
                                      $this->Ini->Nm_lang['lang_mnth_nove'],
                                      $this->Ini->Nm_lang['lang_mnth_dece']);
      $_SESSION['scriptcase']['sc_tab_meses']['abr'] = array(
                                      $this->Ini->Nm_lang['lang_shrt_mnth_janu'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_febr'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_marc'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_apri'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_mayy'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_june'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_july'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_augu'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_sept'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_octo'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_nove'],
                                      $this->Ini->Nm_lang['lang_shrt_mnth_dece']);
      $_SESSION['scriptcase']['sc_tab_dias']['int'] = array(
                                      $this->Ini->Nm_lang['lang_days_sund'],
                                      $this->Ini->Nm_lang['lang_days_mond'],
                                      $this->Ini->Nm_lang['lang_days_tued'],
                                      $this->Ini->Nm_lang['lang_days_wend'],
                                      $this->Ini->Nm_lang['lang_days_thud'],
                                      $this->Ini->Nm_lang['lang_days_frid'],
                                      $this->Ini->Nm_lang['lang_days_satd']);
      $_SESSION['scriptcase']['sc_tab_dias']['abr'] = array(
                                      $this->Ini->Nm_lang['lang_shrt_days_sund'],
                                      $this->Ini->Nm_lang['lang_shrt_days_mond'],
                                      $this->Ini->Nm_lang['lang_shrt_days_tued'],
                                      $this->Ini->Nm_lang['lang_shrt_days_wend'],
                                      $this->Ini->Nm_lang['lang_shrt_days_thud'],
                                      $this->Ini->Nm_lang['lang_shrt_days_frid'],
                                      $this->Ini->Nm_lang['lang_shrt_days_satd']);
      nm_gc($this->Ini->path_libs);
      $this->Ini->Gd_missing  = true;
      if(function_exists("getProdVersion"))
      {
         $_SESSION['scriptcase']['sc_prod_Version'] = str_replace(".", "", getProdVersion($this->Ini->path_libs));
         if(function_exists("gd_info"))
         {
            $this->Ini->Gd_missing = false;
         }
      }
      $this->Ini->sc_Include($this->Ini->path_lib_php . "/nm_trata_img.php", "C", "nm_trata_img") ; 

      if (is_file($this->Ini->path_aplicacao . 'empresa_documentos_mob_help.txt'))
      {
          $arr_link_webhelp = file($this->Ini->path_aplicacao . 'empresa_documentos_mob_help.txt');
          if ($arr_link_webhelp)
          {
              foreach ($arr_link_webhelp as $str_link_webhelp)
              {
                  $str_link_webhelp = trim($str_link_webhelp);
                  if ('form:' == substr($str_link_webhelp, 0, 5))
                  {
                      $arr_link_parts = explode(':', $str_link_webhelp);
                      if ('' != $arr_link_parts[1] && is_file($this->Ini->root . $this->Ini->path_help . $arr_link_parts[1]))
                      {
                          $this->url_webhelp = $this->Ini->path_help . $arr_link_parts[1];
                      }
                  }
              }
          }
      }

      if (is_dir($this->Ini->path_aplicacao . 'img'))
      {
          $Res_dir_img = @opendir($this->Ini->path_aplicacao . 'img');
          if ($Res_dir_img)
          {
              while (FALSE !== ($Str_arquivo = @readdir($Res_dir_img))) 
              {
                 if (@is_file($this->Ini->path_aplicacao . 'img/' . $Str_arquivo) && '.' != $Str_arquivo && '..' != $this->Ini->path_aplicacao . 'img/' . $Str_arquivo)
                 {
                     @unlink($this->Ini->path_aplicacao . 'img/' . $Str_arquivo);
                 }
              }
          }
          @closedir($Res_dir_img);
          rmdir($this->Ini->path_aplicacao . 'img');
      }

      if ($this->Embutida_proc)
      { 
          require_once($this->Ini->path_embutida . 'empresa_documentos/empresa_documentos_mob_erro.class.php');
      }
      else
      { 
          require_once($this->Ini->path_aplicacao . "empresa_documentos_mob_erro.class.php"); 
      }
      $this->Erro      = new empresa_documentos_mob_erro();
      $this->Erro->Ini = $this->Ini;
      $this->proc_fast_search = false;
      if ((!isset($nm_opc_lookup) || $nm_opc_lookup != "lookup") && (!isset($nm_opc_php) || $nm_opc_php != "formphp"))
      { 
         if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opcao']))
         { 
             if ($this->sol_id != "")   
             { 
                 $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opcao'] = "igual" ;  
             }   
         }   
      } 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opcao']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opcao']) && empty($this->nmgp_refresh_fields))
      {
          $this->nmgp_opcao = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opcao'];  
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opcao'] = "" ;  
          if ($this->nmgp_opcao == "edit_novo")  
          {
             $this->nmgp_opcao = "novo";
             $this->nm_flag_saida_novo = "S";
          }
      } 
      $this->nm_Start_new = false;
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['start']) && $_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['start'] == 'new')
      {
          $this->nmgp_opcao = "novo";
          $this->nm_Start_new = true;
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opcao'] = "novo";
          unset($_SESSION['scriptcase']['sc_apl_conf']['empresa_documentos_mob']['start']);
      }
      if ($this->nmgp_opcao == "igual")  
      {
          $this->nmgp_opc_ant = $this->nmgp_opcao;
      } 
      else
      {
          $this->nmgp_opc_ant = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opc_ant'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opc_ant'] : "";
      } 
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "muda_form")  
      {
          $this->nmgp_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['botoes'];
          $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['inicio'];
          $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total'] != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['final'];
      }
      else
      {
      }
      $this->nm_flag_iframe = false;
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_form'])) 
      {
         $this->nmgp_dados_form = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_form'];
      }
      if ($this->nmgp_opcao == "edit_novo")  
      {
          $this->nmgp_opcao = "novo";
          $this->nm_flag_saida_novo = "S";
      }
//
      $this->NM_case_insensitive = false;
      $this->sc_evento = $this->nmgp_opcao;
      $this->sc_insert_on = false;
            if ('ajax_check_file' == $this->nmgp_opcao ){
                 ob_start(); 
                 include_once("../_lib/lib/php/nm_api.php"); 
            switch( $_POST['rsargs'] ){
               default:
                   echo 0;exit;
               break;
               }

            $out1_img_cache = $_SESSION['scriptcase']['empresa_documentos_mob']['glo_nm_path_imag_temp'] . $file_name;
            $orig_img = $_SESSION['scriptcase']['empresa_documentos_mob']['glo_nm_path_imag_temp']. '/sc_'.md5(date('YmdHis').basename($_POST['AjaxCheckImg'])).'.gif';
            copy($__file_download, $_SERVER['DOCUMENT_ROOT'].$orig_img);
            echo $orig_img . '_@@NM@@_';            copy($__file_download, $_SERVER['DOCUMENT_ROOT'].$out1_img_cache);
            $sc_obj_img = new nm_trata_img($_SERVER['DOCUMENT_ROOT'].$out1_img_cache, true);

            if(!empty($img_width) && !empty($img_height)){
                $sc_obj_img->setWidth($img_width);
                $sc_obj_img->setHeight($img_height);
            }
                $sc_obj_img->setManterAspecto(true);
            $sc_obj_img->createImg($_SERVER['DOCUMENT_ROOT'].$out1_img_cache);
            echo $out1_img_cache;
               exit;
            }
      $Campos_Crit       = "";
      $Campos_erro       = "";
      $Campos_Falta      = array();
      $Campos_Erros      = array();
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          =  substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opc_edit'] = true;  
     if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_select'])) 
     {
        $this->nmgp_dados_select = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_select'];
     }
   }

   function loadFieldConfig()
   {
      $this->field_config = array();
      //-- sol_id
      $this->field_config['sol_id']               = array();
      $this->field_config['sol_id']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['sol_id']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['sol_id']['symbol_dec'] = '';
      $this->field_config['sol_id']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['sol_id']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_ficha_cadastral_stat
      $this->field_config['doc_ficha_cadastral_stat']               = array();
      $this->field_config['doc_ficha_cadastral_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_ficha_cadastral_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_ficha_cadastral_stat']['symbol_dec'] = '';
      $this->field_config['doc_ficha_cadastral_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_ficha_cadastral_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_solicitacao_mao_obra_stat
      $this->field_config['doc_solicitacao_mao_obra_stat']               = array();
      $this->field_config['doc_solicitacao_mao_obra_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_solicitacao_mao_obra_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_solicitacao_mao_obra_stat']['symbol_dec'] = '';
      $this->field_config['doc_solicitacao_mao_obra_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_solicitacao_mao_obra_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_extrato_esocial_stat
      $this->field_config['doc_extrato_esocial_stat']               = array();
      $this->field_config['doc_extrato_esocial_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_extrato_esocial_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_extrato_esocial_stat']['symbol_dec'] = '';
      $this->field_config['doc_extrato_esocial_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_extrato_esocial_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_estatuto_stat
      $this->field_config['doc_estatuto_stat']               = array();
      $this->field_config['doc_estatuto_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_estatuto_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_estatuto_stat']['symbol_dec'] = '';
      $this->field_config['doc_estatuto_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_estatuto_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_cedula_identidade_stat
      $this->field_config['doc_cedula_identidade_stat']               = array();
      $this->field_config['doc_cedula_identidade_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_cedula_identidade_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_cedula_identidade_stat']['symbol_dec'] = '';
      $this->field_config['doc_cedula_identidade_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_cedula_identidade_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_cnpj_stat
      $this->field_config['doc_cnpj_stat']               = array();
      $this->field_config['doc_cnpj_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_cnpj_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_cnpj_stat']['symbol_dec'] = '';
      $this->field_config['doc_cnpj_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_cnpj_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_endereco_stat
      $this->field_config['doc_endereco_stat']               = array();
      $this->field_config['doc_endereco_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_endereco_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_endereco_stat']['symbol_dec'] = '';
      $this->field_config['doc_endereco_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_endereco_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_ramo_atividade_stat
      $this->field_config['doc_ramo_atividade_stat']               = array();
      $this->field_config['doc_ramo_atividade_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_ramo_atividade_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_ramo_atividade_stat']['symbol_dec'] = '';
      $this->field_config['doc_ramo_atividade_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_ramo_atividade_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_licenca_ambiental_stat
      $this->field_config['doc_licenca_ambiental_stat']               = array();
      $this->field_config['doc_licenca_ambiental_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_licenca_ambiental_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_licenca_ambiental_stat']['symbol_dec'] = '';
      $this->field_config['doc_licenca_ambiental_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_licenca_ambiental_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_falencia_stat
      $this->field_config['doc_falencia_stat']               = array();
      $this->field_config['doc_falencia_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_falencia_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_falencia_stat']['symbol_dec'] = '';
      $this->field_config['doc_falencia_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_falencia_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_crf_fgts_stat
      $this->field_config['doc_crf_fgts_stat']               = array();
      $this->field_config['doc_crf_fgts_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_crf_fgts_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_crf_fgts_stat']['symbol_dec'] = '';
      $this->field_config['doc_crf_fgts_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_crf_fgts_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_cndt_stat
      $this->field_config['doc_cndt_stat']               = array();
      $this->field_config['doc_cndt_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_cndt_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_cndt_stat']['symbol_dec'] = '';
      $this->field_config['doc_cndt_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_cndt_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_tributos_federais_stat
      $this->field_config['doc_tributos_federais_stat']               = array();
      $this->field_config['doc_tributos_federais_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_tributos_federais_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_tributos_federais_stat']['symbol_dec'] = '';
      $this->field_config['doc_tributos_federais_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_tributos_federais_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_cadin_stat
      $this->field_config['doc_cadin_stat']               = array();
      $this->field_config['doc_cadin_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_cadin_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_cadin_stat']['symbol_dec'] = '';
      $this->field_config['doc_cadin_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_cadin_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
      //-- doc_pgrs_stat
      $this->field_config['doc_pgrs_stat']               = array();
      $this->field_config['doc_pgrs_stat']['symbol_grp'] = $_SESSION['scriptcase']['reg_conf']['grup_num'];
      $this->field_config['doc_pgrs_stat']['symbol_fmt'] = $_SESSION['scriptcase']['reg_conf']['num_group_digit'];
      $this->field_config['doc_pgrs_stat']['symbol_dec'] = '';
      $this->field_config['doc_pgrs_stat']['symbol_neg'] = $_SESSION['scriptcase']['reg_conf']['simb_neg'];
      $this->field_config['doc_pgrs_stat']['format_neg'] = $_SESSION['scriptcase']['reg_conf']['neg_num'];
   }

   function controle()
   {
        global $nm_url_saida, $teste_validade, 
               $glo_senha_protect, $nm_apl_dependente, $nm_form_submit, $sc_check_excl, $nm_opc_form_php, $nm_call_php, $nm_opc_lookup;


      $this->ini_controle();

      if ('' != $_SESSION['scriptcase']['change_regional_old'])
      {
          $_SESSION['scriptcase']['str_conf_reg'] = $_SESSION['scriptcase']['change_regional_old'];
          $this->Ini->regionalDefault($_SESSION['scriptcase']['str_conf_reg']);
          $this->loadFieldConfig();
          $this->nm_tira_formatacao();

          $_SESSION['scriptcase']['str_conf_reg'] = $_SESSION['scriptcase']['change_regional_new'];
          $this->Ini->regionalDefault($_SESSION['scriptcase']['str_conf_reg']);
          $this->loadFieldConfig();
          $guarda_formatado = $this->formatado;
          $this->nm_formatar_campos();
          $this->formatado = $guarda_formatado;

          $_SESSION['scriptcase']['change_regional_old'] = '';
          $_SESSION['scriptcase']['change_regional_new'] = '';
      }

      if ($nm_form_submit == 1 && ($this->nmgp_opcao == 'inicio' || $this->nmgp_opcao == 'igual'))
      {
          $this->nm_tira_formatacao();
      }
      if (!$this->NM_ajax_flag || 'alterar' != $this->nmgp_opcao || 'submit_form' != $this->NM_ajax_opcao)
      {
      }
//
//-----> 
//
      if ($this->NM_ajax_flag && 'validate_' == substr($this->NM_ajax_opcao, 0, 9))
      {
          if ('validate_doc_ficha_cadastral' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_ficha_cadastral');
          }
          if ('validate_doc_licenca_ambiental' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_licenca_ambiental');
          }
          if ('validate_doc_solicitacao_mao_obra' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_solicitacao_mao_obra');
          }
          if ('validate_doc_falencia' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_falencia');
          }
          if ('validate_doc_extrato_esocial' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_extrato_esocial');
          }
          if ('validate_doc_crf_fgts' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_crf_fgts');
          }
          if ('validate_doc_estatuto' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_estatuto');
          }
          if ('validate_doc_cndt' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_cndt');
          }
          if ('validate_doc_cedula_identidade' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_cedula_identidade');
          }
          if ('validate_doc_tributos_federais' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_tributos_federais');
          }
          if ('validate_doc_cnpj' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_cnpj');
          }
          if ('validate_doc_cadin' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_cadin');
          }
          if ('validate_doc_endereco' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_endereco');
          }
          if ('validate_doc_pgrs' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_pgrs');
          }
          if ('validate_doc_ramo_atividade' == $this->NM_ajax_opcao)
          {
              $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros, 'doc_ramo_atividade');
          }
          empresa_documentos_mob_pack_ajax_response();
          exit;
      }
      if (isset($this->sc_inline_call) && 'Y' == $this->sc_inline_call)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['inline_form_seq'] = $this->sc_seq_row;
          $this->nm_tira_formatacao();
      }
      if ($this->nmgp_opcao == "recarga" || $this->nmgp_opcao == "recarga_mobile" || $this->nmgp_opcao == "muda_form") 
      {
          $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $this->nm_tira_formatacao();
          $nm_sc_sv_opcao = $this->nmgp_opcao; 
          $this->nmgp_opcao = "nada"; 
          $this->nm_acessa_banco();
          if ($this->NM_ajax_flag)
          {
              $this->ajax_return_values();
              empresa_documentos_mob_pack_ajax_response();
              exit;
          }
          $this->nm_formatar_campos();
          $this->nmgp_opcao = $nm_sc_sv_opcao; 
          $this->nm_gera_html();
          $this->NM_close_db(); 
          $this->nmgp_opcao = ""; 
          exit; 
      }
      if ($this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "excluir") 
      {
          $this->Valida_campos($Campos_Crit, $Campos_Falta, $Campos_Erros) ; 
          $_SESSION['scriptcase']['empresa_documentos_mob']['contr_erro'] = 'off';
          if ($Campos_Crit != "") 
          {
              $Campos_Crit = $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . $Campos_Crit ; 
          }
          if ($Campos_Crit != "" || !empty($Campos_Falta) || $this->Campos_Mens_erro != "")
          {
              if ($this->NM_ajax_flag)
              {
                  empresa_documentos_mob_pack_ajax_response();
                  exit;
              }
              $campos_erro = $this->Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros, 4);
              $this->Campos_Mens_erro = ""; 
              $this->Erro->mensagem(__FILE__, __LINE__, "critica", $campos_erro, '', true, true); 
              $this->nmgp_opc_ant = $this->nmgp_opcao ; 
              if ($this->nmgp_opcao == "incluir" && $nm_apl_dependente == 1) 
              { 
                  $this->nm_flag_saida_novo = "S";; 
              }
              if ($this->nmgp_opcao == "incluir") 
              { 
                  $GLOBALS["erro_incl"] = 1; 
              }
              $this->nmgp_opcao = "nada" ; 
          }
      }
      elseif (isset($nm_form_submit) && 1 == $nm_form_submit && $this->nmgp_opcao != "menu_link" && $this->nmgp_opcao != "recarga_mobile")
      {
      }
//
      if ($this->nmgp_opcao != "nada")
      {
          $this->nm_acessa_banco();
      }
      else
      {
           if ($this->nmgp_opc_ant == "incluir") 
           { 
               $this->nm_proc_onload(false);
           }
           else
           { 
              $this->nm_guardar_campos();
           }
      }
      if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form" && !$this->Apl_com_erro)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['recarga'] = $this->nmgp_opcao;
      }
      if ($this->NM_ajax_flag && 'navigate_form' == $this->NM_ajax_opcao)
      {
          $this->ajax_return_values();
          $this->ajax_add_parameters();
          empresa_documentos_mob_pack_ajax_response();
          exit;
      }
      $this->nm_formatar_campos();
      if ($this->NM_ajax_flag)
      {
          $this->NM_ajax_info['result'] = 'OK';
          if ('alterar' == $this->NM_ajax_info['param']['nmgp_opcao'])
          {
              $this->NM_ajax_info['msgDisplay'] = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_ajax_frmu']);
          }
          empresa_documentos_mob_pack_ajax_response();
          exit;
      }
      $this->nm_gera_html();
      $this->NM_close_db(); 
      $this->nmgp_opcao = ""; 
      if ($this->Change_Menu)
      {
          $apl_menu  = $_SESSION['scriptcase']['menu_atual'];
          $Arr_rastro = array();
          if (isset($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu]) && count($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu]) > 1)
          {
              foreach ($_SESSION['scriptcase']['menu_apls'][$apl_menu][$this->sc_init_menu] as $menu => $apls)
              {
                 $Arr_rastro[] = "'<a href=\"" . $apls['link'] . "?script_case_init=" . $this->sc_init_menu . "\" target=\"#NMIframe#\">" . $apls['label'] . "</a>'";
              }
              $ult_apl = count($Arr_rastro) - 1;
              unset($Arr_rastro[$ult_apl]);
              $rastro = implode(",", $Arr_rastro);
?>
  <script type="text/javascript">
     link_atual = new Array (<?php echo $rastro ?>);
     parent.writeFastMenu(link_atual);
  </script>
<?php
          }
          else
          {
?>
  <script type="text/javascript">
     parent.clearFastMenu();
  </script>
<?php
          }
      }
   }
  function html_export_print($nm_arquivo_html, $nmgp_password)
  {
      $Html_password = "";
          $Arq_base  = $this->Ini->root . $this->Ini->path_imag_temp . $nm_arquivo_html;
          $Parm_pass = ($Html_password != "") ? " -p" : "";
          $Zip_name = "sc_prt_" . date("YmdHis") . "_" . rand(0, 1000) . "empresa_documentos_mob.zip";
          $Arq_htm = $this->Ini->path_imag_temp . "/" . $Zip_name;
          $Arq_zip = $this->Ini->root . $Arq_htm;
          $Zip_f     = (FALSE !== strpos($Arq_zip, ' ')) ? " \"" . $Arq_zip . "\"" :  $Arq_zip;
          $Arq_input = (FALSE !== strpos($Arq_base, ' ')) ? " \"" . $Arq_base . "\"" :  $Arq_base;
           if (is_file($Arq_zip)) {
               unlink($Arq_zip);
           }
           $str_zip = "";
           if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
           {
               chdir($this->Ini->path_third . "/zip/windows");
               $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $Html_password . " " . $Zip_f . " " . $Arq_input;
           }
           elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
           {
                if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                {
                    chdir($this->Ini->path_third . "/zip/linux-i386/bin");
                }
                else
                {
                    chdir($this->Ini->path_third . "/zip/linux-amd64/bin");
                }
               $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $Arq_input;
           }
           elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
           {
               chdir($this->Ini->path_third . "/zip/mac/bin");
               $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $Arq_input;
           }
           if (!empty($str_zip)) {
               exec($str_zip);
           }
           // ----- ZIP log
           $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'w');
           if ($fp)
           {
               @fwrite($fp, $str_zip . "\r\n\r\n");
               @fclose($fp);
           }
           foreach ($this->Ini->Img_export_zip as $cada_img_zip)
           {
               $str_zip      = "";
              $cada_img_zip = '"' . $cada_img_zip . '"';
               if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
               {
                   $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $Html_password . " " . $Zip_f . " " . $cada_img_zip;
               }
               elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
               {
                   $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $cada_img_zip;
               }
               elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
               {
                   $str_zip = "./7za " . $Parm_pass . $Html_password . " a " . $Zip_f . " " . $cada_img_zip;
               }
               if (!empty($str_zip)) {
                   exec($str_zip);
               }
               // ----- ZIP log
               $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
               if ($fp)
               {
                   @fwrite($fp, $str_zip . "\r\n\r\n");
                   @fclose($fp);
               }
           }
           if (is_file($Arq_zip)) {
               unlink($Arq_base);
           } 
          $path_doc_md5 = md5($Arq_htm);
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob'][$path_doc_md5][0] = $Arq_htm;
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob'][$path_doc_md5][1] = $Zip_name;
?>
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo strip_tags("Documentos Obrigatórios - Somente PDF") ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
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
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" /> 
  <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_prod; ?>/third/font-awesome/css/all.min.css" /> 
  <link rel="shortcut icon" href="../_lib/img/usr__NM__menu_img__NM__favico.ico">
</HEAD>
<BODY class="scExportPage">
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: top">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">PRINT</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
   <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "absmiddle", "", "0", $this->Ini->path_botoes, "", "", "", "", "");?>

   <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "absmiddle", "", "0", $this->Ini->path_botoes, "", "", "", "", "");?>

   <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "absmiddle", "", "0", $this->Ini->path_botoes, "", "", "", "", "");?>

    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo  $this->form_encode_input($Arq_htm) ?>" target="_self" style="display: none"> 
</form>
<form name="Fdown" method="get" action="empresa_documentos_mob_download.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="empresa_documentos_mob"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<form name="F0" method=post action="empresa_documentos_mob.php" target="_self" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nmgp_opcao" value="<?php echo $this->nmgp_opcao ?>"> 
</form> 
         </BODY>
         </HTML>
<?php
          exit;
  }
//
//--------------------------------------------------------------------------------------
   function NM_has_trans()
   {
       return !in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access);
   }
//
//--------------------------------------------------------------------------------------
   function NM_commit_db()
   {
       if ($this->Ini->sc_tem_trans_banco && !$this->Embutida_proc)
       { 
           $this->Db->CommitTrans(); 
           $this->Ini->sc_tem_trans_banco = false;
       } 
   }
//
//--------------------------------------------------------------------------------------
   function NM_rollback_db()
   {
       if ($this->Ini->sc_tem_trans_banco && !$this->Embutida_proc)
       { 
           $this->Db->RollbackTrans(); 
           $this->Ini->sc_tem_trans_banco = false;
       } 
   }
//
//--------------------------------------------------------------------------------------
   function NM_close_db()
   {
       if ($this->Db && !$this->Embutida_proc)
       { 
           $this->Db->Close(); 
       } 
   }
//
//--------------------------------------------------------------------------------------
   function Formata_Erros($Campos_Crit, $Campos_Falta, $Campos_Erros, $mode = 3) 
   {
       switch ($mode)
       {
           case 1:
               $campos_erro = array();
               if (!empty($Campos_Crit))
               {
                   $campos_erro[] = $Campos_Crit;
               }
               if (!empty($Campos_Falta))
               {
                   $campos_erro[] = $this->Formata_Campos_Falta($Campos_Falta);
               }
               if (!empty($this->Campos_Mens_erro))
               {
                   $campos_erro[] = $this->Campos_Mens_erro;
               }
               return implode('<br />', $campos_erro);
               break;

           case 2:
               $campos_erro = array();
               if (!empty($Campos_Crit))
               {
                   $campos_erro[] = $Campos_Crit;
               }
               if (!empty($Campos_Falta))
               {
                   $campos_erro[] = $this->Formata_Campos_Falta($Campos_Falta, true);
               }
               if (!empty($this->Campos_Mens_erro))
               {
                   $campos_erro[] = $this->Campos_Mens_erro;
               }
               return implode('<br />', $campos_erro);
               break;

           case 3:
               $campos_erro = array();
               if (!empty($Campos_Erros))
               {
                   $campos_erro[] = $this->Formata_Campos_Erros($Campos_Erros);
               }
               if (!empty($this->Campos_Mens_erro))
               {
                   $campos_mens_erro = str_replace(array('<br />', '<br>', '<BR />'), array('<BR>', '<BR>', '<BR>'), $this->Campos_Mens_erro);
                   $campos_mens_erro = explode('<BR>', $campos_mens_erro);
                   foreach ($campos_mens_erro as $msg_erro)
                   {
                       if ('' != $msg_erro && !in_array($msg_erro, $campos_erro))
                       {
                           $campos_erro[] = $msg_erro;
                       }
                   }
               }
               return implode('<br />', $campos_erro);
               break;

           case 4:
               $campos_erro = array();
               if (!empty($Campos_Erros))
               {
                   $campos_erro[] = $this->Formata_Campos_Erros_SweetAlert($Campos_Erros);
               }
               if (!empty($this->Campos_Mens_erro))
               {
                   $campos_mens_erro = str_replace(array('<br />', '<br>', '<BR />'), array('<BR>', '<BR>', '<BR>'), $this->Campos_Mens_erro);
                   $campos_mens_erro = explode('<BR>', $campos_mens_erro);
                   foreach ($campos_mens_erro as $msg_erro)
                   {
                       if ('' != $msg_erro && !in_array($msg_erro, $campos_erro))
                       {
                           $campos_erro[] = $msg_erro;
                       }
                   }
               }
               return implode('<br />', $campos_erro);
               break;
       }
   }

   function Formata_Campos_Falta($Campos_Falta, $table = false) 
   {
       $Campos_Falta = array_unique($Campos_Falta);

       if (!$table)
       {
           return $this->Ini->Nm_lang['lang_errm_reqd'] . ' ' . implode('; ', $Campos_Falta);
       }

       $aCols  = array();
       $iTotal = sizeof($Campos_Falta);
       $iCols  = 6 > $iTotal ? 1 : (11 > $iTotal ? 2 : (16 > $iTotal ? 3 : 4));
       $iItems = ceil($iTotal / $iCols);
       $iNowC  = 0;
       $iNowI  = 0;

       foreach ($Campos_Falta as $campo)
       {
           $aCols[$iNowC][] = $campo;
           if ($iItems == ++$iNowI)
           {
               $iNowC++;
               $iNowI = 0;
           }
       }

       $sError  = '<table style="border-collapse: collapse; border-width: 0px">';
       $sError .= '<tr>';
       $sError .= '<td class="scFormErrorMessageFont" style="padding: 0; vertical-align: top; white-space: nowrap">' . $this->Ini->Nm_lang['lang_errm_reqd'] . '</td>';
       foreach ($aCols as $aCol)
       {
           $sError .= '<td class="scFormErrorMessageFont" style="padding: 0 6px; vertical-align: top; white-space: nowrap">' . implode('<br />', $aCol) . '</td>';
       }
       $sError .= '</tr>';
       $sError .= '</table>';

       return $sError;
   }

   function Formata_Campos_Crit($Campos_Crit, $table = false) 
   {
       $Campos_Crit = array_unique($Campos_Crit);

       if (!$table)
       {
           return $this->Ini->Nm_lang['lang_errm_flds'] . ' ' . implode('; ', $Campos_Crit);
       }

       $aCols  = array();
       $iTotal = sizeof($Campos_Crit);
       $iCols  = 6 > $iTotal ? 1 : (11 > $iTotal ? 2 : (16 > $iTotal ? 3 : 4));
       $iItems = ceil($iTotal / $iCols);
       $iNowC  = 0;
       $iNowI  = 0;

       foreach ($Campos_Crit as $campo)
       {
           $aCols[$iNowC][] = $campo;
           if ($iItems == ++$iNowI)
           {
               $iNowC++;
               $iNowI = 0;
           }
       }

       $sError  = '<table style="border-collapse: collapse; border-width: 0px">';
       $sError .= '<tr>';
       $sError .= '<td class="scFormErrorMessageFont" style="padding: 0; vertical-align: top; white-space: nowrap">' . $this->Ini->Nm_lang['lang_errm_flds'] . '</td>';
       foreach ($aCols as $aCol)
       {
           $sError .= '<td class="scFormErrorMessageFont" style="padding: 0 6px; vertical-align: top; white-space: nowrap">' . implode('<br />', $aCol) . '</td>';
       }
       $sError .= '</tr>';
       $sError .= '</table>';

       return $sError;
   }

   function Formata_Campos_Erros($Campos_Erros) 
   {
       $sError  = '<table style="border-collapse: collapse; border-width: 0px">';

       foreach ($Campos_Erros as $campo => $erros)
       {
           $sError .= '<tr>';
           $sError .= '<td class="scFormErrorMessageFont" style="padding: 0; vertical-align: top; white-space: nowrap">' . $this->Recupera_Nome_Campo($campo) . ':</td>';
           $sError .= '<td class="scFormErrorMessageFont" style="padding: 0 6px; vertical-align: top; white-space: nowrap">' . implode('<br />', array_unique($erros)) . '</td>';
           $sError .= '</tr>';
       }

       $sError .= '</table>';

       return $sError;
   }

   function Formata_Campos_Erros_SweetAlert($Campos_Erros) 
   {
       $sError  = '';

       foreach ($Campos_Erros as $campo => $erros)
       {
           $sError .= $this->Recupera_Nome_Campo($campo) . ': ' . implode('<br />', array_unique($erros)) . '<br />';
       }

       return $sError;
   }

   function Recupera_Nome_Campo($campo) 
   {
       switch($campo)
       {
           case 'doc_ficha_cadastral':
               return "<b>1.</b> Ficha Cadastral";
               break;
           case 'doc_licenca_ambiental':
               return "<b>9.</b> Licença ambiental expedida pela Companhia Ambiental do Estado de São Paulo – CETESB e/ou pela Prefeitura Municipal onde os serviços serão executados. VIA RÁPIDA EMPRESA, ou Declaração de isenção de licença ambiental (DAIL). Link para acesso https://portalambiental.cetesb.sp.gov.br  -  (apenas para contratos do semiaberto interno ou fechado).";
               break;
           case 'doc_solicitacao_mao_obra':
               return "<b>2.</b> Formulário de solicitação de mão de obra carcerária.";
               break;
           case 'doc_falencia':
               return "<b>10.</b> Certidão negativa de falência, recuperação judicial ou extrajudicial, expedida pelo distribuidor da sede da pessoa jurídica ou do domicílio do empresário individual (expedida pelo TJ-SP).";
               break;
           case 'doc_extrato_esocial':
               return "<b>3.</b> Relatório Analítico GFIP – FGTS ou Extrato da Certidão CAGED, ou Extrato do RAIS ou Extrato do e-social ou (Período atual).";
               break;
           case 'doc_crf_fgts':
               return "<b>11.</b> Certificado de Regularidade do Fundo de Garantia por Tempo de Serviço (CRF – FGTS).";
               break;
           case 'doc_estatuto':
               return "<b>4.</b> Documento contendo o ato constitutivo, estatuto ou contrato social atualizado e registrado na Junta Comercial ou repartição equivalente.";
               break;
           case 'doc_cndt':
               return "<b>12.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Trabalhistas (CNDT).";
               break;
           case 'doc_cedula_identidade':
               return "<b>5.</b> Cópia da Cédula de Identidade (RG) e CPF ou CNH do representante legal da empresa, ou Procuração com os respectivos documentos do Procurador.";
               break;
           case 'doc_tributos_federais':
               return "<b>13.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Relativos a Créditos Tributários Federais e da Dívida Ativa da União (caso não consiga impresso, solicitar ao contador da empresa que elabore uma Declaração informando que a empresa está em tratativas com a União).";
               break;
           case 'doc_cnpj':
               return "<b>6.</b> Prova de inscrição no Cadastro Nacional de Pessoas Jurídicas, do Ministério da Fazenda (CNPJ).";
               break;
           case 'doc_cadin':
               return "<b>14.</b> Resultado negativo de pendências junto ao Cadastro Informativo dos Créditos não Quitados de Órgãos e Entidades Estaduais (CADIN Estadual).";
               break;
           case 'doc_endereco':
               return "<b>7.</b> Comprovante de endereço emitido por concessionária de serviços públicos (água, luz, telefone) há, no máximo, 2 (meses); conforme consta no contrato social da empresa.";
               break;
           case 'doc_pgrs':
               return "<b>15.</b> Certificado PGRS (Projeto de Gerenciamento de Resíduos Sólidos). Observar os artigos 13 e 20 da Lei Federal Nº 12.305, de 2 de agosto de 2010.";
               break;
           case 'doc_ramo_atividade':
               return "<b>8.</b> Prova de inscrição no cadastro de contribuintes estadual e/ou municipal, relativo à sede ou domicílio da empresa, pertinente ao seu ramo de atividade e compatível com o objeto do contrato; (ICMS - CADESP - SINTEGRA).";
               break;
           case 'sol_id':
               return "Solicitação";
               break;
           case 'doc_ficha_cadastral_stat':
               return "Doc Ficha Cadastral Stat";
               break;
           case 'doc_solicitacao_mao_obra_stat':
               return "Doc Solicitacao Mao Obra Stat";
               break;
           case 'doc_extrato_esocial_stat':
               return "Doc Extrato Esocial Stat";
               break;
           case 'doc_estatuto_stat':
               return "Doc Estatuto Stat";
               break;
           case 'doc_cedula_identidade_stat':
               return "Doc Cedula Identidade Stat";
               break;
           case 'doc_cnpj_stat':
               return "Doc Cnpj Stat";
               break;
           case 'doc_endereco_stat':
               return "Doc Endereco Stat";
               break;
           case 'doc_ramo_atividade_stat':
               return "Doc Ramo Atividade Stat";
               break;
           case 'doc_licenca_ambiental_stat':
               return "Doc Licenca Ambiental Stat";
               break;
           case 'doc_falencia_stat':
               return "Doc Falencia Stat";
               break;
           case 'doc_crf_fgts_stat':
               return "Doc Crf Fgts Stat";
               break;
           case 'doc_cndt_stat':
               return "Doc Cndt Stat";
               break;
           case 'doc_tributos_federais_stat':
               return "Doc Tributos Federais Stat";
               break;
           case 'doc_cadin_stat':
               return "Doc Cadin Stat";
               break;
           case 'doc_pgrs_stat':
               return "Doc Pgrs Stat";
               break;
       }

       return $campo;
   }

   function dateDefaultFormat()
   {
       if (isset($this->Ini->Nm_conf_reg[$this->Ini->str_conf_reg]['data_format']))
       {
           $sDate = str_replace('yyyy', 'Y', $this->Ini->Nm_conf_reg[$this->Ini->str_conf_reg]['data_format']);
           $sDate = str_replace('mm',   'm', $sDate);
           $sDate = str_replace('dd',   'd', $sDate);
           return substr(chunk_split($sDate, 1, $this->Ini->Nm_conf_reg[$this->Ini->str_conf_reg]['data_sep']), 0, -1);
       }
       elseif ('en_us' == $this->Ini->str_lang)
       {
           return 'm/d/Y';
       }
       else
       {
           return 'd/m/Y';
       }
   } // dateDefaultFormat

//
//--------------------------------------------------------------------------------------
   function Valida_campos(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros, $filtro = '') 
   {
     global $nm_browser, $teste_validade;
     if (is_array($filtro) && empty($filtro)) {
         $filtro = '';
     }
//---------------------------------------------------------
     $this->sc_force_zero = array();

     if (!is_array($filtro) && '' == $filtro && isset($this->nm_form_submit) && '1' == $this->nm_form_submit && $this->scCsrfGetToken() != $this->csrf_token)
     {
          $this->Campos_Mens_erro .= (empty($this->Campos_Mens_erro)) ? "" : "<br />";
          $this->Campos_Mens_erro .= "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          if ($this->NM_ajax_flag)
          {
              if (!isset($this->NM_ajax_info['errList']['geral_empresa_documentos_mob']) || !is_array($this->NM_ajax_info['errList']['geral_empresa_documentos_mob']))
              {
                  $this->NM_ajax_info['errList']['geral_empresa_documentos_mob'] = array();
              }
              $this->NM_ajax_info['errList']['geral_empresa_documentos_mob'][] = "CSRF: " . $this->Ini->Nm_lang['lang_errm_ajax_csrf'];
          }
     }
      if ((!is_array($filtro) && ('' == $filtro || 'doc_ficha_cadastral' == $filtro)) || (is_array($filtro) && in_array('doc_ficha_cadastral', $filtro)))
        $this->ValidateField_doc_ficha_cadastral($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_licenca_ambiental' == $filtro)) || (is_array($filtro) && in_array('doc_licenca_ambiental', $filtro)))
        $this->ValidateField_doc_licenca_ambiental($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_solicitacao_mao_obra' == $filtro)) || (is_array($filtro) && in_array('doc_solicitacao_mao_obra', $filtro)))
        $this->ValidateField_doc_solicitacao_mao_obra($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_falencia' == $filtro)) || (is_array($filtro) && in_array('doc_falencia', $filtro)))
        $this->ValidateField_doc_falencia($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_extrato_esocial' == $filtro)) || (is_array($filtro) && in_array('doc_extrato_esocial', $filtro)))
        $this->ValidateField_doc_extrato_esocial($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_crf_fgts' == $filtro)) || (is_array($filtro) && in_array('doc_crf_fgts', $filtro)))
        $this->ValidateField_doc_crf_fgts($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_estatuto' == $filtro)) || (is_array($filtro) && in_array('doc_estatuto', $filtro)))
        $this->ValidateField_doc_estatuto($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_cndt' == $filtro)) || (is_array($filtro) && in_array('doc_cndt', $filtro)))
        $this->ValidateField_doc_cndt($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_cedula_identidade' == $filtro)) || (is_array($filtro) && in_array('doc_cedula_identidade', $filtro)))
        $this->ValidateField_doc_cedula_identidade($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_tributos_federais' == $filtro)) || (is_array($filtro) && in_array('doc_tributos_federais', $filtro)))
        $this->ValidateField_doc_tributos_federais($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_cnpj' == $filtro)) || (is_array($filtro) && in_array('doc_cnpj', $filtro)))
        $this->ValidateField_doc_cnpj($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_cadin' == $filtro)) || (is_array($filtro) && in_array('doc_cadin', $filtro)))
        $this->ValidateField_doc_cadin($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_endereco' == $filtro)) || (is_array($filtro) && in_array('doc_endereco', $filtro)))
        $this->ValidateField_doc_endereco($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_pgrs' == $filtro)) || (is_array($filtro) && in_array('doc_pgrs', $filtro)))
        $this->ValidateField_doc_pgrs($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if ((!is_array($filtro) && ('' == $filtro || 'doc_ramo_atividade' == $filtro)) || (is_array($filtro) && in_array('doc_ramo_atividade', $filtro)))
        $this->ValidateField_doc_ramo_atividade($Campos_Crit, $Campos_Falta, $Campos_Erros);
      $this->upload_img_doc($Campos_Crit, $Campos_Falta, $Campos_Erros);
      if (!empty($Campos_Crit) || !empty($Campos_Falta) || !empty($this->Campos_Mens_erro))
      {
          if (!empty($this->sc_force_zero))
          {
              foreach ($this->sc_force_zero as $i_force_zero => $sc_force_zero_field)
              {
                  eval('$this->' . $sc_force_zero_field . ' = "";');
                  unset($this->sc_force_zero[$i_force_zero]);
              }
          }
      }
   }

    function ValidateField_doc_ficha_cadastral(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_ficha_cadastral;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_ficha_cadastral = sc_upload_unprotect_chars($this->doc_ficha_cadastral, true);
            $this->doc_ficha_cadastral_scfile_name = sc_upload_unprotect_chars($this->doc_ficha_cadastral_scfile_name, true);
            if ("" != $this->doc_ficha_cadastral && "S" != $this->doc_ficha_cadastral_limpa && !$teste_validade->ArqExtensao($this->doc_ficha_cadastral, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>1.</b> Ficha Cadastral: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_ficha_cadastral']))
                {
                    $Campos_Erros['doc_ficha_cadastral'] = array();
                }
                $Campos_Erros['doc_ficha_cadastral'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_ficha_cadastral']) || !is_array($this->NM_ajax_info['errList']['doc_ficha_cadastral']))
                {
                    $this->NM_ajax_info['errList']['doc_ficha_cadastral'] = array();
                }
                $this->NM_ajax_info['errList']['doc_ficha_cadastral'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_ficha_cadastral && "S" != $this->doc_ficha_cadastral_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>1.</b> Ficha Cadastral: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_ficha_cadastral']))
                    {
                        $Campos_Erros['doc_ficha_cadastral'] = array();
                    }
                    $Campos_Erros['doc_ficha_cadastral'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_ficha_cadastral']) || !is_array($this->NM_ajax_info['errList']['doc_ficha_cadastral']))
                    {
                        $this->NM_ajax_info['errList']['doc_ficha_cadastral'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_ficha_cadastral'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_ficha_cadastral';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_ficha_cadastral

    function ValidateField_doc_licenca_ambiental(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_licenca_ambiental;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_licenca_ambiental = sc_upload_unprotect_chars($this->doc_licenca_ambiental, true);
            $this->doc_licenca_ambiental_scfile_name = sc_upload_unprotect_chars($this->doc_licenca_ambiental_scfile_name, true);
            if ("" != $this->doc_licenca_ambiental && "S" != $this->doc_licenca_ambiental_limpa && !$teste_validade->ArqExtensao($this->doc_licenca_ambiental, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>9.</b> Licença ambiental expedida pela Companhia Ambiental do Estado de São Paulo – CETESB e/ou pela Prefeitura Municipal onde os serviços serão executados. VIA RÁPIDA EMPRESA, ou Declaração de isenção de licença ambiental (DAIL). Link para acesso https://portalambiental.cetesb.sp.gov.br  -  (apenas para contratos do semiaberto interno ou fechado).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_licenca_ambiental']))
                {
                    $Campos_Erros['doc_licenca_ambiental'] = array();
                }
                $Campos_Erros['doc_licenca_ambiental'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_licenca_ambiental']) || !is_array($this->NM_ajax_info['errList']['doc_licenca_ambiental']))
                {
                    $this->NM_ajax_info['errList']['doc_licenca_ambiental'] = array();
                }
                $this->NM_ajax_info['errList']['doc_licenca_ambiental'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_licenca_ambiental && "S" != $this->doc_licenca_ambiental_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>9.</b> Licença ambiental expedida pela Companhia Ambiental do Estado de São Paulo – CETESB e/ou pela Prefeitura Municipal onde os serviços serão executados. VIA RÁPIDA EMPRESA, ou Declaração de isenção de licença ambiental (DAIL). Link para acesso https://portalambiental.cetesb.sp.gov.br  -  (apenas para contratos do semiaberto interno ou fechado).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_licenca_ambiental']))
                    {
                        $Campos_Erros['doc_licenca_ambiental'] = array();
                    }
                    $Campos_Erros['doc_licenca_ambiental'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_licenca_ambiental']) || !is_array($this->NM_ajax_info['errList']['doc_licenca_ambiental']))
                    {
                        $this->NM_ajax_info['errList']['doc_licenca_ambiental'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_licenca_ambiental'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_licenca_ambiental';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_licenca_ambiental

    function ValidateField_doc_solicitacao_mao_obra(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_solicitacao_mao_obra;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_solicitacao_mao_obra = sc_upload_unprotect_chars($this->doc_solicitacao_mao_obra, true);
            $this->doc_solicitacao_mao_obra_scfile_name = sc_upload_unprotect_chars($this->doc_solicitacao_mao_obra_scfile_name, true);
            if ("" != $this->doc_solicitacao_mao_obra && "S" != $this->doc_solicitacao_mao_obra_limpa && !$teste_validade->ArqExtensao($this->doc_solicitacao_mao_obra, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>2.</b> Formulário de solicitação de mão de obra carcerária.: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_solicitacao_mao_obra']))
                {
                    $Campos_Erros['doc_solicitacao_mao_obra'] = array();
                }
                $Campos_Erros['doc_solicitacao_mao_obra'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_solicitacao_mao_obra']) || !is_array($this->NM_ajax_info['errList']['doc_solicitacao_mao_obra']))
                {
                    $this->NM_ajax_info['errList']['doc_solicitacao_mao_obra'] = array();
                }
                $this->NM_ajax_info['errList']['doc_solicitacao_mao_obra'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_solicitacao_mao_obra && "S" != $this->doc_solicitacao_mao_obra_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>2.</b> Formulário de solicitação de mão de obra carcerária.: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_solicitacao_mao_obra']))
                    {
                        $Campos_Erros['doc_solicitacao_mao_obra'] = array();
                    }
                    $Campos_Erros['doc_solicitacao_mao_obra'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_solicitacao_mao_obra']) || !is_array($this->NM_ajax_info['errList']['doc_solicitacao_mao_obra']))
                    {
                        $this->NM_ajax_info['errList']['doc_solicitacao_mao_obra'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_solicitacao_mao_obra'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_solicitacao_mao_obra';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_solicitacao_mao_obra

    function ValidateField_doc_falencia(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_falencia;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_falencia = sc_upload_unprotect_chars($this->doc_falencia, true);
            $this->doc_falencia_scfile_name = sc_upload_unprotect_chars($this->doc_falencia_scfile_name, true);
            if ("" != $this->doc_falencia && "S" != $this->doc_falencia_limpa && !$teste_validade->ArqExtensao($this->doc_falencia, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>10.</b> Certidão negativa de falência, recuperação judicial ou extrajudicial, expedida pelo distribuidor da sede da pessoa jurídica ou do domicílio do empresário individual (expedida pelo TJ-SP).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_falencia']))
                {
                    $Campos_Erros['doc_falencia'] = array();
                }
                $Campos_Erros['doc_falencia'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_falencia']) || !is_array($this->NM_ajax_info['errList']['doc_falencia']))
                {
                    $this->NM_ajax_info['errList']['doc_falencia'] = array();
                }
                $this->NM_ajax_info['errList']['doc_falencia'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_falencia && "S" != $this->doc_falencia_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>10.</b> Certidão negativa de falência, recuperação judicial ou extrajudicial, expedida pelo distribuidor da sede da pessoa jurídica ou do domicílio do empresário individual (expedida pelo TJ-SP).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_falencia']))
                    {
                        $Campos_Erros['doc_falencia'] = array();
                    }
                    $Campos_Erros['doc_falencia'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_falencia']) || !is_array($this->NM_ajax_info['errList']['doc_falencia']))
                    {
                        $this->NM_ajax_info['errList']['doc_falencia'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_falencia'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_falencia';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_falencia

    function ValidateField_doc_extrato_esocial(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_extrato_esocial;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_extrato_esocial = sc_upload_unprotect_chars($this->doc_extrato_esocial, true);
            $this->doc_extrato_esocial_scfile_name = sc_upload_unprotect_chars($this->doc_extrato_esocial_scfile_name, true);
            if ("" != $this->doc_extrato_esocial && "S" != $this->doc_extrato_esocial_limpa && !$teste_validade->ArqExtensao($this->doc_extrato_esocial, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>3.</b> Relatório Analítico GFIP – FGTS ou Extrato da Certidão CAGED, ou Extrato do RAIS ou Extrato do e-social ou (Período atual).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_extrato_esocial']))
                {
                    $Campos_Erros['doc_extrato_esocial'] = array();
                }
                $Campos_Erros['doc_extrato_esocial'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_extrato_esocial']) || !is_array($this->NM_ajax_info['errList']['doc_extrato_esocial']))
                {
                    $this->NM_ajax_info['errList']['doc_extrato_esocial'] = array();
                }
                $this->NM_ajax_info['errList']['doc_extrato_esocial'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_extrato_esocial && "S" != $this->doc_extrato_esocial_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>3.</b> Relatório Analítico GFIP – FGTS ou Extrato da Certidão CAGED, ou Extrato do RAIS ou Extrato do e-social ou (Período atual).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_extrato_esocial']))
                    {
                        $Campos_Erros['doc_extrato_esocial'] = array();
                    }
                    $Campos_Erros['doc_extrato_esocial'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_extrato_esocial']) || !is_array($this->NM_ajax_info['errList']['doc_extrato_esocial']))
                    {
                        $this->NM_ajax_info['errList']['doc_extrato_esocial'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_extrato_esocial'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_extrato_esocial';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_extrato_esocial

    function ValidateField_doc_crf_fgts(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_crf_fgts;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_crf_fgts = sc_upload_unprotect_chars($this->doc_crf_fgts, true);
            $this->doc_crf_fgts_scfile_name = sc_upload_unprotect_chars($this->doc_crf_fgts_scfile_name, true);
            if ("" != $this->doc_crf_fgts && "S" != $this->doc_crf_fgts_limpa && !$teste_validade->ArqExtensao($this->doc_crf_fgts, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>11.</b> Certificado de Regularidade do Fundo de Garantia por Tempo de Serviço (CRF – FGTS).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_crf_fgts']))
                {
                    $Campos_Erros['doc_crf_fgts'] = array();
                }
                $Campos_Erros['doc_crf_fgts'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_crf_fgts']) || !is_array($this->NM_ajax_info['errList']['doc_crf_fgts']))
                {
                    $this->NM_ajax_info['errList']['doc_crf_fgts'] = array();
                }
                $this->NM_ajax_info['errList']['doc_crf_fgts'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_crf_fgts && "S" != $this->doc_crf_fgts_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>11.</b> Certificado de Regularidade do Fundo de Garantia por Tempo de Serviço (CRF – FGTS).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_crf_fgts']))
                    {
                        $Campos_Erros['doc_crf_fgts'] = array();
                    }
                    $Campos_Erros['doc_crf_fgts'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_crf_fgts']) || !is_array($this->NM_ajax_info['errList']['doc_crf_fgts']))
                    {
                        $this->NM_ajax_info['errList']['doc_crf_fgts'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_crf_fgts'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_crf_fgts';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_crf_fgts

    function ValidateField_doc_estatuto(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_estatuto;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_estatuto = sc_upload_unprotect_chars($this->doc_estatuto, true);
            $this->doc_estatuto_scfile_name = sc_upload_unprotect_chars($this->doc_estatuto_scfile_name, true);
            if ("" != $this->doc_estatuto && "S" != $this->doc_estatuto_limpa && !$teste_validade->ArqExtensao($this->doc_estatuto, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>4.</b> Documento contendo o ato constitutivo, estatuto ou contrato social atualizado e registrado na Junta Comercial ou repartição equivalente.: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_estatuto']))
                {
                    $Campos_Erros['doc_estatuto'] = array();
                }
                $Campos_Erros['doc_estatuto'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_estatuto']) || !is_array($this->NM_ajax_info['errList']['doc_estatuto']))
                {
                    $this->NM_ajax_info['errList']['doc_estatuto'] = array();
                }
                $this->NM_ajax_info['errList']['doc_estatuto'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_estatuto && "S" != $this->doc_estatuto_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>4.</b> Documento contendo o ato constitutivo, estatuto ou contrato social atualizado e registrado na Junta Comercial ou repartição equivalente.: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_estatuto']))
                    {
                        $Campos_Erros['doc_estatuto'] = array();
                    }
                    $Campos_Erros['doc_estatuto'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_estatuto']) || !is_array($this->NM_ajax_info['errList']['doc_estatuto']))
                    {
                        $this->NM_ajax_info['errList']['doc_estatuto'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_estatuto'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_estatuto';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_estatuto

    function ValidateField_doc_cndt(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_cndt;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_cndt = sc_upload_unprotect_chars($this->doc_cndt, true);
            $this->doc_cndt_scfile_name = sc_upload_unprotect_chars($this->doc_cndt_scfile_name, true);
            if ("" != $this->doc_cndt && "S" != $this->doc_cndt_limpa && !$teste_validade->ArqExtensao($this->doc_cndt, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>12.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Trabalhistas (CNDT).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_cndt']))
                {
                    $Campos_Erros['doc_cndt'] = array();
                }
                $Campos_Erros['doc_cndt'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_cndt']) || !is_array($this->NM_ajax_info['errList']['doc_cndt']))
                {
                    $this->NM_ajax_info['errList']['doc_cndt'] = array();
                }
                $this->NM_ajax_info['errList']['doc_cndt'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_cndt && "S" != $this->doc_cndt_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>12.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Trabalhistas (CNDT).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_cndt']))
                    {
                        $Campos_Erros['doc_cndt'] = array();
                    }
                    $Campos_Erros['doc_cndt'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_cndt']) || !is_array($this->NM_ajax_info['errList']['doc_cndt']))
                    {
                        $this->NM_ajax_info['errList']['doc_cndt'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_cndt'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_cndt';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_cndt

    function ValidateField_doc_cedula_identidade(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_cedula_identidade;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_cedula_identidade = sc_upload_unprotect_chars($this->doc_cedula_identidade, true);
            $this->doc_cedula_identidade_scfile_name = sc_upload_unprotect_chars($this->doc_cedula_identidade_scfile_name, true);
            if ("" != $this->doc_cedula_identidade && "S" != $this->doc_cedula_identidade_limpa && !$teste_validade->ArqExtensao($this->doc_cedula_identidade, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>5.</b> Cópia da Cédula de Identidade (RG) e CPF ou CNH do representante legal da empresa, ou Procuração com os respectivos documentos do Procurador.: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_cedula_identidade']))
                {
                    $Campos_Erros['doc_cedula_identidade'] = array();
                }
                $Campos_Erros['doc_cedula_identidade'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_cedula_identidade']) || !is_array($this->NM_ajax_info['errList']['doc_cedula_identidade']))
                {
                    $this->NM_ajax_info['errList']['doc_cedula_identidade'] = array();
                }
                $this->NM_ajax_info['errList']['doc_cedula_identidade'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_cedula_identidade && "S" != $this->doc_cedula_identidade_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>5.</b> Cópia da Cédula de Identidade (RG) e CPF ou CNH do representante legal da empresa, ou Procuração com os respectivos documentos do Procurador.: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_cedula_identidade']))
                    {
                        $Campos_Erros['doc_cedula_identidade'] = array();
                    }
                    $Campos_Erros['doc_cedula_identidade'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_cedula_identidade']) || !is_array($this->NM_ajax_info['errList']['doc_cedula_identidade']))
                    {
                        $this->NM_ajax_info['errList']['doc_cedula_identidade'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_cedula_identidade'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_cedula_identidade';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_cedula_identidade

    function ValidateField_doc_tributos_federais(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_tributos_federais;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_tributos_federais = sc_upload_unprotect_chars($this->doc_tributos_federais, true);
            $this->doc_tributos_federais_scfile_name = sc_upload_unprotect_chars($this->doc_tributos_federais_scfile_name, true);
            if ("" != $this->doc_tributos_federais && "S" != $this->doc_tributos_federais_limpa && !$teste_validade->ArqExtensao($this->doc_tributos_federais, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>13.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Relativos a Créditos Tributários Federais e da Dívida Ativa da União (caso não consiga impresso, solicitar ao contador da empresa que elabore uma Declaração informando que a empresa está em tratativas com a União).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_tributos_federais']))
                {
                    $Campos_Erros['doc_tributos_federais'] = array();
                }
                $Campos_Erros['doc_tributos_federais'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_tributos_federais']) || !is_array($this->NM_ajax_info['errList']['doc_tributos_federais']))
                {
                    $this->NM_ajax_info['errList']['doc_tributos_federais'] = array();
                }
                $this->NM_ajax_info['errList']['doc_tributos_federais'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_tributos_federais && "S" != $this->doc_tributos_federais_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>13.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Relativos a Créditos Tributários Federais e da Dívida Ativa da União (caso não consiga impresso, solicitar ao contador da empresa que elabore uma Declaração informando que a empresa está em tratativas com a União).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_tributos_federais']))
                    {
                        $Campos_Erros['doc_tributos_federais'] = array();
                    }
                    $Campos_Erros['doc_tributos_federais'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_tributos_federais']) || !is_array($this->NM_ajax_info['errList']['doc_tributos_federais']))
                    {
                        $this->NM_ajax_info['errList']['doc_tributos_federais'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_tributos_federais'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_tributos_federais';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_tributos_federais

    function ValidateField_doc_cnpj(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_cnpj;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_cnpj = sc_upload_unprotect_chars($this->doc_cnpj, true);
            $this->doc_cnpj_scfile_name = sc_upload_unprotect_chars($this->doc_cnpj_scfile_name, true);
            if ("" != $this->doc_cnpj && "S" != $this->doc_cnpj_limpa && !$teste_validade->ArqExtensao($this->doc_cnpj, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>6.</b> Prova de inscrição no Cadastro Nacional de Pessoas Jurídicas, do Ministério da Fazenda (CNPJ).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_cnpj']))
                {
                    $Campos_Erros['doc_cnpj'] = array();
                }
                $Campos_Erros['doc_cnpj'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_cnpj']) || !is_array($this->NM_ajax_info['errList']['doc_cnpj']))
                {
                    $this->NM_ajax_info['errList']['doc_cnpj'] = array();
                }
                $this->NM_ajax_info['errList']['doc_cnpj'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_cnpj && "S" != $this->doc_cnpj_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>6.</b> Prova de inscrição no Cadastro Nacional de Pessoas Jurídicas, do Ministério da Fazenda (CNPJ).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_cnpj']))
                    {
                        $Campos_Erros['doc_cnpj'] = array();
                    }
                    $Campos_Erros['doc_cnpj'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_cnpj']) || !is_array($this->NM_ajax_info['errList']['doc_cnpj']))
                    {
                        $this->NM_ajax_info['errList']['doc_cnpj'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_cnpj'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_cnpj';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_cnpj

    function ValidateField_doc_cadin(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_cadin;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_cadin = sc_upload_unprotect_chars($this->doc_cadin, true);
            $this->doc_cadin_scfile_name = sc_upload_unprotect_chars($this->doc_cadin_scfile_name, true);
            if ("" != $this->doc_cadin && "S" != $this->doc_cadin_limpa && !$teste_validade->ArqExtensao($this->doc_cadin, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>14.</b> Resultado negativo de pendências junto ao Cadastro Informativo dos Créditos não Quitados de Órgãos e Entidades Estaduais (CADIN Estadual).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_cadin']))
                {
                    $Campos_Erros['doc_cadin'] = array();
                }
                $Campos_Erros['doc_cadin'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_cadin']) || !is_array($this->NM_ajax_info['errList']['doc_cadin']))
                {
                    $this->NM_ajax_info['errList']['doc_cadin'] = array();
                }
                $this->NM_ajax_info['errList']['doc_cadin'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_cadin && "S" != $this->doc_cadin_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>14.</b> Resultado negativo de pendências junto ao Cadastro Informativo dos Créditos não Quitados de Órgãos e Entidades Estaduais (CADIN Estadual).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_cadin']))
                    {
                        $Campos_Erros['doc_cadin'] = array();
                    }
                    $Campos_Erros['doc_cadin'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_cadin']) || !is_array($this->NM_ajax_info['errList']['doc_cadin']))
                    {
                        $this->NM_ajax_info['errList']['doc_cadin'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_cadin'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_cadin';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_cadin

    function ValidateField_doc_endereco(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_endereco;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_endereco = sc_upload_unprotect_chars($this->doc_endereco, true);
            $this->doc_endereco_scfile_name = sc_upload_unprotect_chars($this->doc_endereco_scfile_name, true);
            if ("" != $this->doc_endereco && "S" != $this->doc_endereco_limpa && !$teste_validade->ArqExtensao($this->doc_endereco, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>7.</b> Comprovante de endereço emitido por concessionária de serviços públicos (água, luz, telefone) há, no máximo, 2 (meses); conforme consta no contrato social da empresa.: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_endereco']))
                {
                    $Campos_Erros['doc_endereco'] = array();
                }
                $Campos_Erros['doc_endereco'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_endereco']) || !is_array($this->NM_ajax_info['errList']['doc_endereco']))
                {
                    $this->NM_ajax_info['errList']['doc_endereco'] = array();
                }
                $this->NM_ajax_info['errList']['doc_endereco'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_endereco && "S" != $this->doc_endereco_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>7.</b> Comprovante de endereço emitido por concessionária de serviços públicos (água, luz, telefone) há, no máximo, 2 (meses); conforme consta no contrato social da empresa.: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_endereco']))
                    {
                        $Campos_Erros['doc_endereco'] = array();
                    }
                    $Campos_Erros['doc_endereco'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_endereco']) || !is_array($this->NM_ajax_info['errList']['doc_endereco']))
                    {
                        $this->NM_ajax_info['errList']['doc_endereco'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_endereco'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_endereco';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_endereco

    function ValidateField_doc_pgrs(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_pgrs;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_pgrs = sc_upload_unprotect_chars($this->doc_pgrs, true);
            $this->doc_pgrs_scfile_name = sc_upload_unprotect_chars($this->doc_pgrs_scfile_name, true);
            if ("" != $this->doc_pgrs && "S" != $this->doc_pgrs_limpa && !$teste_validade->ArqExtensao($this->doc_pgrs, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>15.</b> Certificado PGRS (Projeto de Gerenciamento de Resíduos Sólidos). Observar os artigos 13 e 20 da Lei Federal Nº 12.305, de 2 de agosto de 2010.: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_pgrs']))
                {
                    $Campos_Erros['doc_pgrs'] = array();
                }
                $Campos_Erros['doc_pgrs'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_pgrs']) || !is_array($this->NM_ajax_info['errList']['doc_pgrs']))
                {
                    $this->NM_ajax_info['errList']['doc_pgrs'] = array();
                }
                $this->NM_ajax_info['errList']['doc_pgrs'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_pgrs && "S" != $this->doc_pgrs_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>15.</b> Certificado PGRS (Projeto de Gerenciamento de Resíduos Sólidos). Observar os artigos 13 e 20 da Lei Federal Nº 12.305, de 2 de agosto de 2010.: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_pgrs']))
                    {
                        $Campos_Erros['doc_pgrs'] = array();
                    }
                    $Campos_Erros['doc_pgrs'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_pgrs']) || !is_array($this->NM_ajax_info['errList']['doc_pgrs']))
                    {
                        $this->NM_ajax_info['errList']['doc_pgrs'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_pgrs'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_pgrs';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_pgrs

    function ValidateField_doc_ramo_atividade(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros)
    {
        global $teste_validade;
        $hasError = false;
        if ($this->nmgp_opcao != "excluir")
        {
            $sTestFile = $this->doc_ramo_atividade;
            if (!function_exists('sc_upload_unprotect_chars'))
            {
                include_once 'empresa_documentos_mob_doc_name.php';
            }
            $this->doc_ramo_atividade = sc_upload_unprotect_chars($this->doc_ramo_atividade, true);
            $this->doc_ramo_atividade_scfile_name = sc_upload_unprotect_chars($this->doc_ramo_atividade_scfile_name, true);
            if ("" != $this->doc_ramo_atividade && "S" != $this->doc_ramo_atividade_limpa && !$teste_validade->ArqExtensao($this->doc_ramo_atividade, array('pdf')))
            {
                $hasError = true;
                $Campos_Crit .= "<b>8.</b> Prova de inscrição no cadastro de contribuintes estadual e/ou municipal, relativo à sede ou domicílio da empresa, pertinente ao seu ramo de atividade e compatível com o objeto do contrato; (ICMS - CADESP - SINTEGRA).: " . $this->Ini->Nm_lang['lang_errm_file_invl']; 
                if (!isset($Campos_Erros['doc_ramo_atividade']))
                {
                    $Campos_Erros['doc_ramo_atividade'] = array();
                }
                $Campos_Erros['doc_ramo_atividade'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
                if (!isset($this->NM_ajax_info['errList']['doc_ramo_atividade']) || !is_array($this->NM_ajax_info['errList']['doc_ramo_atividade']))
                {
                    $this->NM_ajax_info['errList']['doc_ramo_atividade'] = array();
                }
                $this->NM_ajax_info['errList']['doc_ramo_atividade'][] = $this->Ini->Nm_lang['lang_errm_file_invl'];
            }
            if (!$hasError && "" != $this->doc_ramo_atividade && "S" != $this->doc_ramo_atividade_limpa) {
                if (!function_exists('sc_upload_unprotect_chars')) {
                    include_once 'empresa_documentos_mob_doc_name.php';
                }
                $pathParts = pathinfo(sc_upload_unprotect_chars($sTestFile));
                $fileSize = filesize(sc_upload_unprotect_chars($sTestFile));
                $sizeErrorSuffix = '';
                if ('pdf' == strtolower($pathParts['extension']) && 10485760 < $fileSize) {
                    $sizeErrorSuffix = ' (PDF < 10 MB)';
                    $hasError = true;
                }
                if ($hasError) {
                    $Campos_Crit .= "<b>8.</b> Prova de inscrição no cadastro de contribuintes estadual e/ou municipal, relativo à sede ou domicílio da empresa, pertinente ao seu ramo de atividade e compatível com o objeto do contrato; (ICMS - CADESP - SINTEGRA).: " . $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($Campos_Erros['doc_ramo_atividade']))
                    {
                        $Campos_Erros['doc_ramo_atividade'] = array();
                    }
                    $Campos_Erros['doc_ramo_atividade'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                    if (!isset($this->NM_ajax_info['errList']['doc_ramo_atividade']) || !is_array($this->NM_ajax_info['errList']['doc_ramo_atividade']))
                    {
                        $this->NM_ajax_info['errList']['doc_ramo_atividade'] = array();
                    }
                    $this->NM_ajax_info['errList']['doc_ramo_atividade'][] = $this->Ini->Nm_lang['lang_errm_file_size'] . $sizeErrorSuffix;
                }
            }
        }
        if ($hasError) {
            global $sc_seq_vert;
            $fieldName = 'doc_ramo_atividade';
            if (isset($sc_seq_vert) && '' != $sc_seq_vert) {
                $fieldName .= $sc_seq_vert;
            }
            $this->NM_ajax_info['fieldsWithErrors'][] = $fieldName;
        }
    } // ValidateField_doc_ramo_atividade
//
//--------------------------------------------------------------------------------------
   function upload_img_doc(&$Campos_Crit, &$Campos_Falta, &$Campos_Erros, $filtro = '') 
   {
     global $nm_browser;
     if (!empty($Campos_Crit) || !empty($Campos_Falta))
     {
          return;
     }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_ficha_cadastral == "none") 
          { 
              $this->doc_ficha_cadastral = ""; 
          } 
          if ($this->doc_ficha_cadastral != "") 
          { 
              if (!is_file($this->doc_ficha_cadastral) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_ficha_cadastral, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_ficha_cadastral = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_ficha_cadastral))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_ficha_cadastral = $this->doc_ficha_cadastral;
                  } 
                  else 
                  { 
                      $arq_doc_ficha_cadastral = fopen($this->doc_ficha_cadastral, "r") ; 
                      $reg_doc_ficha_cadastral = fread($arq_doc_ficha_cadastral, filesize($this->doc_ficha_cadastral)) ; 
                      fclose($arq_doc_ficha_cadastral) ;  
                  } 
                  $this->NM_size_docs[$this->doc_ficha_cadastral_scfile_name] = $this->sc_file_size($this->doc_ficha_cadastral);
                  $this->doc_ficha_cadastral =  trim($this->doc_ficha_cadastral_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_ficha_cadastral_scfile_name, $dir_doc, "doc_ficha_cadastral");
                      if (trim($this->doc_ficha_cadastral_scfile_name) != $_test_file)
                      {
                          $this->doc_ficha_cadastral_scfile_name = $_test_file;
                          $this->doc_ficha_cadastral = $_test_file;
                      }
                      $arq_doc_ficha_cadastral = fopen($dir_doc . trim($this->doc_ficha_cadastral_scfile_name), "w") ; 
                      fwrite($arq_doc_ficha_cadastral, $reg_doc_ficha_cadastral) ;  
                      fclose($arq_doc_ficha_cadastral) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>1.</b> Ficha Cadastral: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_ficha_cadastral']))
                      {
                          $Campos_Erros['doc_ficha_cadastral'] = array();
                      }
                      $Campos_Erros['doc_ficha_cadastral'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_ficha_cadastral']) || !is_array($this->NM_ajax_info['errList']['doc_ficha_cadastral']))
                      {
                          $this->NM_ajax_info['errList']['doc_ficha_cadastral'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_ficha_cadastral'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>1.</b> Ficha Cadastral " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_ficha_cadastral = "";
                  if (!isset($Campos_Erros['doc_ficha_cadastral']))
                  {
                      $Campos_Erros['doc_ficha_cadastral'] = array();
                  }
                  $Campos_Erros['doc_ficha_cadastral'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_ficha_cadastral']) || !is_array($this->NM_ajax_info['errList']['doc_ficha_cadastral']))
                  {
                      $this->NM_ajax_info['errList']['doc_ficha_cadastral'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_ficha_cadastral'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_ficha_cadastral_salva) && $this->doc_ficha_cadastral_limpa != "S")
          {
              $this->doc_ficha_cadastral = $this->doc_ficha_cadastral_salva;
          }
      } 
      elseif (!empty($this->doc_ficha_cadastral_salva) && $this->doc_ficha_cadastral_limpa != "S")
      {
          $this->doc_ficha_cadastral = $this->doc_ficha_cadastral_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_licenca_ambiental == "none") 
          { 
              $this->doc_licenca_ambiental = ""; 
          } 
          if ($this->doc_licenca_ambiental != "") 
          { 
              if (!is_file($this->doc_licenca_ambiental) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_licenca_ambiental, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_licenca_ambiental = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_licenca_ambiental))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_licenca_ambiental = $this->doc_licenca_ambiental;
                  } 
                  else 
                  { 
                      $arq_doc_licenca_ambiental = fopen($this->doc_licenca_ambiental, "r") ; 
                      $reg_doc_licenca_ambiental = fread($arq_doc_licenca_ambiental, filesize($this->doc_licenca_ambiental)) ; 
                      fclose($arq_doc_licenca_ambiental) ;  
                  } 
                  $this->NM_size_docs[$this->doc_licenca_ambiental_scfile_name] = $this->sc_file_size($this->doc_licenca_ambiental);
                  $this->doc_licenca_ambiental =  trim($this->doc_licenca_ambiental_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_licenca_ambiental_scfile_name, $dir_doc, "doc_licenca_ambiental");
                      if (trim($this->doc_licenca_ambiental_scfile_name) != $_test_file)
                      {
                          $this->doc_licenca_ambiental_scfile_name = $_test_file;
                          $this->doc_licenca_ambiental = $_test_file;
                      }
                      $arq_doc_licenca_ambiental = fopen($dir_doc . trim($this->doc_licenca_ambiental_scfile_name), "w") ; 
                      fwrite($arq_doc_licenca_ambiental, $reg_doc_licenca_ambiental) ;  
                      fclose($arq_doc_licenca_ambiental) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>9.</b> Licença ambiental expedida pela Companhia Ambiental do Estado de São Paulo – CETESB e/ou pela Prefeitura Municipal onde os serviços serão executados. VIA RÁPIDA EMPRESA, ou Declaração de isenção de licença ambiental (DAIL). Link para acesso https://portalambiental.cetesb.sp.gov.br  -  (apenas para contratos do semiaberto interno ou fechado).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_licenca_ambiental']))
                      {
                          $Campos_Erros['doc_licenca_ambiental'] = array();
                      }
                      $Campos_Erros['doc_licenca_ambiental'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_licenca_ambiental']) || !is_array($this->NM_ajax_info['errList']['doc_licenca_ambiental']))
                      {
                          $this->NM_ajax_info['errList']['doc_licenca_ambiental'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_licenca_ambiental'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>9.</b> Licença ambiental expedida pela Companhia Ambiental do Estado de São Paulo – CETESB e/ou pela Prefeitura Municipal onde os serviços serão executados. VIA RÁPIDA EMPRESA, ou Declaração de isenção de licença ambiental (DAIL). Link para acesso https://portalambiental.cetesb.sp.gov.br  -  (apenas para contratos do semiaberto interno ou fechado). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_licenca_ambiental = "";
                  if (!isset($Campos_Erros['doc_licenca_ambiental']))
                  {
                      $Campos_Erros['doc_licenca_ambiental'] = array();
                  }
                  $Campos_Erros['doc_licenca_ambiental'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_licenca_ambiental']) || !is_array($this->NM_ajax_info['errList']['doc_licenca_ambiental']))
                  {
                      $this->NM_ajax_info['errList']['doc_licenca_ambiental'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_licenca_ambiental'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_licenca_ambiental_salva) && $this->doc_licenca_ambiental_limpa != "S")
          {
              $this->doc_licenca_ambiental = $this->doc_licenca_ambiental_salva;
          }
      } 
      elseif (!empty($this->doc_licenca_ambiental_salva) && $this->doc_licenca_ambiental_limpa != "S")
      {
          $this->doc_licenca_ambiental = $this->doc_licenca_ambiental_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_solicitacao_mao_obra == "none") 
          { 
              $this->doc_solicitacao_mao_obra = ""; 
          } 
          if ($this->doc_solicitacao_mao_obra != "") 
          { 
              if (!is_file($this->doc_solicitacao_mao_obra) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_solicitacao_mao_obra, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_solicitacao_mao_obra = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_solicitacao_mao_obra))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_solicitacao_mao_obra = $this->doc_solicitacao_mao_obra;
                  } 
                  else 
                  { 
                      $arq_doc_solicitacao_mao_obra = fopen($this->doc_solicitacao_mao_obra, "r") ; 
                      $reg_doc_solicitacao_mao_obra = fread($arq_doc_solicitacao_mao_obra, filesize($this->doc_solicitacao_mao_obra)) ; 
                      fclose($arq_doc_solicitacao_mao_obra) ;  
                  } 
                  $this->NM_size_docs[$this->doc_solicitacao_mao_obra_scfile_name] = $this->sc_file_size($this->doc_solicitacao_mao_obra);
                  $this->doc_solicitacao_mao_obra =  trim($this->doc_solicitacao_mao_obra_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_solicitacao_mao_obra_scfile_name, $dir_doc, "doc_solicitacao_mao_obra");
                      if (trim($this->doc_solicitacao_mao_obra_scfile_name) != $_test_file)
                      {
                          $this->doc_solicitacao_mao_obra_scfile_name = $_test_file;
                          $this->doc_solicitacao_mao_obra = $_test_file;
                      }
                      $arq_doc_solicitacao_mao_obra = fopen($dir_doc . trim($this->doc_solicitacao_mao_obra_scfile_name), "w") ; 
                      fwrite($arq_doc_solicitacao_mao_obra, $reg_doc_solicitacao_mao_obra) ;  
                      fclose($arq_doc_solicitacao_mao_obra) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>2.</b> Formulário de solicitação de mão de obra carcerária.: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_solicitacao_mao_obra']))
                      {
                          $Campos_Erros['doc_solicitacao_mao_obra'] = array();
                      }
                      $Campos_Erros['doc_solicitacao_mao_obra'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_solicitacao_mao_obra']) || !is_array($this->NM_ajax_info['errList']['doc_solicitacao_mao_obra']))
                      {
                          $this->NM_ajax_info['errList']['doc_solicitacao_mao_obra'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_solicitacao_mao_obra'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>2.</b> Formulário de solicitação de mão de obra carcerária. " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_solicitacao_mao_obra = "";
                  if (!isset($Campos_Erros['doc_solicitacao_mao_obra']))
                  {
                      $Campos_Erros['doc_solicitacao_mao_obra'] = array();
                  }
                  $Campos_Erros['doc_solicitacao_mao_obra'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_solicitacao_mao_obra']) || !is_array($this->NM_ajax_info['errList']['doc_solicitacao_mao_obra']))
                  {
                      $this->NM_ajax_info['errList']['doc_solicitacao_mao_obra'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_solicitacao_mao_obra'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_solicitacao_mao_obra_salva) && $this->doc_solicitacao_mao_obra_limpa != "S")
          {
              $this->doc_solicitacao_mao_obra = $this->doc_solicitacao_mao_obra_salva;
          }
      } 
      elseif (!empty($this->doc_solicitacao_mao_obra_salva) && $this->doc_solicitacao_mao_obra_limpa != "S")
      {
          $this->doc_solicitacao_mao_obra = $this->doc_solicitacao_mao_obra_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_falencia == "none") 
          { 
              $this->doc_falencia = ""; 
          } 
          if ($this->doc_falencia != "") 
          { 
              if (!is_file($this->doc_falencia) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_falencia, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_falencia = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_falencia))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_falencia = $this->doc_falencia;
                  } 
                  else 
                  { 
                      $arq_doc_falencia = fopen($this->doc_falencia, "r") ; 
                      $reg_doc_falencia = fread($arq_doc_falencia, filesize($this->doc_falencia)) ; 
                      fclose($arq_doc_falencia) ;  
                  } 
                  $this->NM_size_docs[$this->doc_falencia_scfile_name] = $this->sc_file_size($this->doc_falencia);
                  $this->doc_falencia =  trim($this->doc_falencia_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_falencia_scfile_name, $dir_doc, "doc_falencia");
                      if (trim($this->doc_falencia_scfile_name) != $_test_file)
                      {
                          $this->doc_falencia_scfile_name = $_test_file;
                          $this->doc_falencia = $_test_file;
                      }
                      $arq_doc_falencia = fopen($dir_doc . trim($this->doc_falencia_scfile_name), "w") ; 
                      fwrite($arq_doc_falencia, $reg_doc_falencia) ;  
                      fclose($arq_doc_falencia) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>10.</b> Certidão negativa de falência, recuperação judicial ou extrajudicial, expedida pelo distribuidor da sede da pessoa jurídica ou do domicílio do empresário individual (expedida pelo TJ-SP).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_falencia']))
                      {
                          $Campos_Erros['doc_falencia'] = array();
                      }
                      $Campos_Erros['doc_falencia'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_falencia']) || !is_array($this->NM_ajax_info['errList']['doc_falencia']))
                      {
                          $this->NM_ajax_info['errList']['doc_falencia'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_falencia'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>10.</b> Certidão negativa de falência, recuperação judicial ou extrajudicial, expedida pelo distribuidor da sede da pessoa jurídica ou do domicílio do empresário individual (expedida pelo TJ-SP). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_falencia = "";
                  if (!isset($Campos_Erros['doc_falencia']))
                  {
                      $Campos_Erros['doc_falencia'] = array();
                  }
                  $Campos_Erros['doc_falencia'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_falencia']) || !is_array($this->NM_ajax_info['errList']['doc_falencia']))
                  {
                      $this->NM_ajax_info['errList']['doc_falencia'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_falencia'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_falencia_salva) && $this->doc_falencia_limpa != "S")
          {
              $this->doc_falencia = $this->doc_falencia_salva;
          }
      } 
      elseif (!empty($this->doc_falencia_salva) && $this->doc_falencia_limpa != "S")
      {
          $this->doc_falencia = $this->doc_falencia_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_extrato_esocial == "none") 
          { 
              $this->doc_extrato_esocial = ""; 
          } 
          if ($this->doc_extrato_esocial != "") 
          { 
              if (!is_file($this->doc_extrato_esocial) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_extrato_esocial, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_extrato_esocial = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_extrato_esocial))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_extrato_esocial = $this->doc_extrato_esocial;
                  } 
                  else 
                  { 
                      $arq_doc_extrato_esocial = fopen($this->doc_extrato_esocial, "r") ; 
                      $reg_doc_extrato_esocial = fread($arq_doc_extrato_esocial, filesize($this->doc_extrato_esocial)) ; 
                      fclose($arq_doc_extrato_esocial) ;  
                  } 
                  $this->NM_size_docs[$this->doc_extrato_esocial_scfile_name] = $this->sc_file_size($this->doc_extrato_esocial);
                  $this->doc_extrato_esocial =  trim($this->doc_extrato_esocial_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_extrato_esocial_scfile_name, $dir_doc, "doc_extrato_esocial");
                      if (trim($this->doc_extrato_esocial_scfile_name) != $_test_file)
                      {
                          $this->doc_extrato_esocial_scfile_name = $_test_file;
                          $this->doc_extrato_esocial = $_test_file;
                      }
                      $arq_doc_extrato_esocial = fopen($dir_doc . trim($this->doc_extrato_esocial_scfile_name), "w") ; 
                      fwrite($arq_doc_extrato_esocial, $reg_doc_extrato_esocial) ;  
                      fclose($arq_doc_extrato_esocial) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>3.</b> Relatório Analítico GFIP – FGTS ou Extrato da Certidão CAGED, ou Extrato do RAIS ou Extrato do e-social ou (Período atual).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_extrato_esocial']))
                      {
                          $Campos_Erros['doc_extrato_esocial'] = array();
                      }
                      $Campos_Erros['doc_extrato_esocial'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_extrato_esocial']) || !is_array($this->NM_ajax_info['errList']['doc_extrato_esocial']))
                      {
                          $this->NM_ajax_info['errList']['doc_extrato_esocial'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_extrato_esocial'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>3.</b> Relatório Analítico GFIP – FGTS ou Extrato da Certidão CAGED, ou Extrato do RAIS ou Extrato do e-social ou (Período atual). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_extrato_esocial = "";
                  if (!isset($Campos_Erros['doc_extrato_esocial']))
                  {
                      $Campos_Erros['doc_extrato_esocial'] = array();
                  }
                  $Campos_Erros['doc_extrato_esocial'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_extrato_esocial']) || !is_array($this->NM_ajax_info['errList']['doc_extrato_esocial']))
                  {
                      $this->NM_ajax_info['errList']['doc_extrato_esocial'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_extrato_esocial'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_extrato_esocial_salva) && $this->doc_extrato_esocial_limpa != "S")
          {
              $this->doc_extrato_esocial = $this->doc_extrato_esocial_salva;
          }
      } 
      elseif (!empty($this->doc_extrato_esocial_salva) && $this->doc_extrato_esocial_limpa != "S")
      {
          $this->doc_extrato_esocial = $this->doc_extrato_esocial_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_crf_fgts == "none") 
          { 
              $this->doc_crf_fgts = ""; 
          } 
          if ($this->doc_crf_fgts != "") 
          { 
              if (!is_file($this->doc_crf_fgts) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_crf_fgts, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_crf_fgts = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_crf_fgts))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_crf_fgts = $this->doc_crf_fgts;
                  } 
                  else 
                  { 
                      $arq_doc_crf_fgts = fopen($this->doc_crf_fgts, "r") ; 
                      $reg_doc_crf_fgts = fread($arq_doc_crf_fgts, filesize($this->doc_crf_fgts)) ; 
                      fclose($arq_doc_crf_fgts) ;  
                  } 
                  $this->NM_size_docs[$this->doc_crf_fgts_scfile_name] = $this->sc_file_size($this->doc_crf_fgts);
                  $this->doc_crf_fgts =  trim($this->doc_crf_fgts_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_crf_fgts_scfile_name, $dir_doc, "doc_crf_fgts");
                      if (trim($this->doc_crf_fgts_scfile_name) != $_test_file)
                      {
                          $this->doc_crf_fgts_scfile_name = $_test_file;
                          $this->doc_crf_fgts = $_test_file;
                      }
                      $arq_doc_crf_fgts = fopen($dir_doc . trim($this->doc_crf_fgts_scfile_name), "w") ; 
                      fwrite($arq_doc_crf_fgts, $reg_doc_crf_fgts) ;  
                      fclose($arq_doc_crf_fgts) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>11.</b> Certificado de Regularidade do Fundo de Garantia por Tempo de Serviço (CRF – FGTS).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_crf_fgts']))
                      {
                          $Campos_Erros['doc_crf_fgts'] = array();
                      }
                      $Campos_Erros['doc_crf_fgts'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_crf_fgts']) || !is_array($this->NM_ajax_info['errList']['doc_crf_fgts']))
                      {
                          $this->NM_ajax_info['errList']['doc_crf_fgts'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_crf_fgts'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>11.</b> Certificado de Regularidade do Fundo de Garantia por Tempo de Serviço (CRF – FGTS). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_crf_fgts = "";
                  if (!isset($Campos_Erros['doc_crf_fgts']))
                  {
                      $Campos_Erros['doc_crf_fgts'] = array();
                  }
                  $Campos_Erros['doc_crf_fgts'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_crf_fgts']) || !is_array($this->NM_ajax_info['errList']['doc_crf_fgts']))
                  {
                      $this->NM_ajax_info['errList']['doc_crf_fgts'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_crf_fgts'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_crf_fgts_salva) && $this->doc_crf_fgts_limpa != "S")
          {
              $this->doc_crf_fgts = $this->doc_crf_fgts_salva;
          }
      } 
      elseif (!empty($this->doc_crf_fgts_salva) && $this->doc_crf_fgts_limpa != "S")
      {
          $this->doc_crf_fgts = $this->doc_crf_fgts_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_estatuto == "none") 
          { 
              $this->doc_estatuto = ""; 
          } 
          if ($this->doc_estatuto != "") 
          { 
              if (!is_file($this->doc_estatuto) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_estatuto, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_estatuto = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_estatuto))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_estatuto = $this->doc_estatuto;
                  } 
                  else 
                  { 
                      $arq_doc_estatuto = fopen($this->doc_estatuto, "r") ; 
                      $reg_doc_estatuto = fread($arq_doc_estatuto, filesize($this->doc_estatuto)) ; 
                      fclose($arq_doc_estatuto) ;  
                  } 
                  $this->NM_size_docs[$this->doc_estatuto_scfile_name] = $this->sc_file_size($this->doc_estatuto);
                  $this->doc_estatuto =  trim($this->doc_estatuto_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_estatuto_scfile_name, $dir_doc, "doc_estatuto");
                      if (trim($this->doc_estatuto_scfile_name) != $_test_file)
                      {
                          $this->doc_estatuto_scfile_name = $_test_file;
                          $this->doc_estatuto = $_test_file;
                      }
                      $arq_doc_estatuto = fopen($dir_doc . trim($this->doc_estatuto_scfile_name), "w") ; 
                      fwrite($arq_doc_estatuto, $reg_doc_estatuto) ;  
                      fclose($arq_doc_estatuto) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>4.</b> Documento contendo o ato constitutivo, estatuto ou contrato social atualizado e registrado na Junta Comercial ou repartição equivalente.: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_estatuto']))
                      {
                          $Campos_Erros['doc_estatuto'] = array();
                      }
                      $Campos_Erros['doc_estatuto'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_estatuto']) || !is_array($this->NM_ajax_info['errList']['doc_estatuto']))
                      {
                          $this->NM_ajax_info['errList']['doc_estatuto'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_estatuto'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>4.</b> Documento contendo o ato constitutivo, estatuto ou contrato social atualizado e registrado na Junta Comercial ou repartição equivalente. " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_estatuto = "";
                  if (!isset($Campos_Erros['doc_estatuto']))
                  {
                      $Campos_Erros['doc_estatuto'] = array();
                  }
                  $Campos_Erros['doc_estatuto'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_estatuto']) || !is_array($this->NM_ajax_info['errList']['doc_estatuto']))
                  {
                      $this->NM_ajax_info['errList']['doc_estatuto'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_estatuto'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_estatuto_salva) && $this->doc_estatuto_limpa != "S")
          {
              $this->doc_estatuto = $this->doc_estatuto_salva;
          }
      } 
      elseif (!empty($this->doc_estatuto_salva) && $this->doc_estatuto_limpa != "S")
      {
          $this->doc_estatuto = $this->doc_estatuto_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_cndt == "none") 
          { 
              $this->doc_cndt = ""; 
          } 
          if ($this->doc_cndt != "") 
          { 
              if (!is_file($this->doc_cndt) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_cndt, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_cndt = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_cndt))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_cndt = $this->doc_cndt;
                  } 
                  else 
                  { 
                      $arq_doc_cndt = fopen($this->doc_cndt, "r") ; 
                      $reg_doc_cndt = fread($arq_doc_cndt, filesize($this->doc_cndt)) ; 
                      fclose($arq_doc_cndt) ;  
                  } 
                  $this->NM_size_docs[$this->doc_cndt_scfile_name] = $this->sc_file_size($this->doc_cndt);
                  $this->doc_cndt =  trim($this->doc_cndt_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_cndt_scfile_name, $dir_doc, "doc_cndt");
                      if (trim($this->doc_cndt_scfile_name) != $_test_file)
                      {
                          $this->doc_cndt_scfile_name = $_test_file;
                          $this->doc_cndt = $_test_file;
                      }
                      $arq_doc_cndt = fopen($dir_doc . trim($this->doc_cndt_scfile_name), "w") ; 
                      fwrite($arq_doc_cndt, $reg_doc_cndt) ;  
                      fclose($arq_doc_cndt) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>12.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Trabalhistas (CNDT).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_cndt']))
                      {
                          $Campos_Erros['doc_cndt'] = array();
                      }
                      $Campos_Erros['doc_cndt'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_cndt']) || !is_array($this->NM_ajax_info['errList']['doc_cndt']))
                      {
                          $this->NM_ajax_info['errList']['doc_cndt'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_cndt'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>12.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Trabalhistas (CNDT). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_cndt = "";
                  if (!isset($Campos_Erros['doc_cndt']))
                  {
                      $Campos_Erros['doc_cndt'] = array();
                  }
                  $Campos_Erros['doc_cndt'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_cndt']) || !is_array($this->NM_ajax_info['errList']['doc_cndt']))
                  {
                      $this->NM_ajax_info['errList']['doc_cndt'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_cndt'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_cndt_salva) && $this->doc_cndt_limpa != "S")
          {
              $this->doc_cndt = $this->doc_cndt_salva;
          }
      } 
      elseif (!empty($this->doc_cndt_salva) && $this->doc_cndt_limpa != "S")
      {
          $this->doc_cndt = $this->doc_cndt_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_cedula_identidade == "none") 
          { 
              $this->doc_cedula_identidade = ""; 
          } 
          if ($this->doc_cedula_identidade != "") 
          { 
              if (!is_file($this->doc_cedula_identidade) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_cedula_identidade, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_cedula_identidade = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_cedula_identidade))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_cedula_identidade = $this->doc_cedula_identidade;
                  } 
                  else 
                  { 
                      $arq_doc_cedula_identidade = fopen($this->doc_cedula_identidade, "r") ; 
                      $reg_doc_cedula_identidade = fread($arq_doc_cedula_identidade, filesize($this->doc_cedula_identidade)) ; 
                      fclose($arq_doc_cedula_identidade) ;  
                  } 
                  $this->NM_size_docs[$this->doc_cedula_identidade_scfile_name] = $this->sc_file_size($this->doc_cedula_identidade);
                  $this->doc_cedula_identidade =  trim($this->doc_cedula_identidade_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_cedula_identidade_scfile_name, $dir_doc, "doc_cedula_identidade");
                      if (trim($this->doc_cedula_identidade_scfile_name) != $_test_file)
                      {
                          $this->doc_cedula_identidade_scfile_name = $_test_file;
                          $this->doc_cedula_identidade = $_test_file;
                      }
                      $arq_doc_cedula_identidade = fopen($dir_doc . trim($this->doc_cedula_identidade_scfile_name), "w") ; 
                      fwrite($arq_doc_cedula_identidade, $reg_doc_cedula_identidade) ;  
                      fclose($arq_doc_cedula_identidade) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>5.</b> Cópia da Cédula de Identidade (RG) e CPF ou CNH do representante legal da empresa, ou Procuração com os respectivos documentos do Procurador.: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_cedula_identidade']))
                      {
                          $Campos_Erros['doc_cedula_identidade'] = array();
                      }
                      $Campos_Erros['doc_cedula_identidade'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_cedula_identidade']) || !is_array($this->NM_ajax_info['errList']['doc_cedula_identidade']))
                      {
                          $this->NM_ajax_info['errList']['doc_cedula_identidade'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_cedula_identidade'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>5.</b> Cópia da Cédula de Identidade (RG) e CPF ou CNH do representante legal da empresa, ou Procuração com os respectivos documentos do Procurador. " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_cedula_identidade = "";
                  if (!isset($Campos_Erros['doc_cedula_identidade']))
                  {
                      $Campos_Erros['doc_cedula_identidade'] = array();
                  }
                  $Campos_Erros['doc_cedula_identidade'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_cedula_identidade']) || !is_array($this->NM_ajax_info['errList']['doc_cedula_identidade']))
                  {
                      $this->NM_ajax_info['errList']['doc_cedula_identidade'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_cedula_identidade'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_cedula_identidade_salva) && $this->doc_cedula_identidade_limpa != "S")
          {
              $this->doc_cedula_identidade = $this->doc_cedula_identidade_salva;
          }
      } 
      elseif (!empty($this->doc_cedula_identidade_salva) && $this->doc_cedula_identidade_limpa != "S")
      {
          $this->doc_cedula_identidade = $this->doc_cedula_identidade_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_tributos_federais == "none") 
          { 
              $this->doc_tributos_federais = ""; 
          } 
          if ($this->doc_tributos_federais != "") 
          { 
              if (!is_file($this->doc_tributos_federais) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_tributos_federais, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_tributos_federais = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_tributos_federais))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_tributos_federais = $this->doc_tributos_federais;
                  } 
                  else 
                  { 
                      $arq_doc_tributos_federais = fopen($this->doc_tributos_federais, "r") ; 
                      $reg_doc_tributos_federais = fread($arq_doc_tributos_federais, filesize($this->doc_tributos_federais)) ; 
                      fclose($arq_doc_tributos_federais) ;  
                  } 
                  $this->NM_size_docs[$this->doc_tributos_federais_scfile_name] = $this->sc_file_size($this->doc_tributos_federais);
                  $this->doc_tributos_federais =  trim($this->doc_tributos_federais_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_tributos_federais_scfile_name, $dir_doc, "doc_tributos_federais");
                      if (trim($this->doc_tributos_federais_scfile_name) != $_test_file)
                      {
                          $this->doc_tributos_federais_scfile_name = $_test_file;
                          $this->doc_tributos_federais = $_test_file;
                      }
                      $arq_doc_tributos_federais = fopen($dir_doc . trim($this->doc_tributos_federais_scfile_name), "w") ; 
                      fwrite($arq_doc_tributos_federais, $reg_doc_tributos_federais) ;  
                      fclose($arq_doc_tributos_federais) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>13.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Relativos a Créditos Tributários Federais e da Dívida Ativa da União (caso não consiga impresso, solicitar ao contador da empresa que elabore uma Declaração informando que a empresa está em tratativas com a União).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_tributos_federais']))
                      {
                          $Campos_Erros['doc_tributos_federais'] = array();
                      }
                      $Campos_Erros['doc_tributos_federais'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_tributos_federais']) || !is_array($this->NM_ajax_info['errList']['doc_tributos_federais']))
                      {
                          $this->NM_ajax_info['errList']['doc_tributos_federais'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_tributos_federais'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>13.</b> Certidão Negativa, ou Positiva com Efeitos de Negativa, de Débitos Relativos a Créditos Tributários Federais e da Dívida Ativa da União (caso não consiga impresso, solicitar ao contador da empresa que elabore uma Declaração informando que a empresa está em tratativas com a União). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_tributos_federais = "";
                  if (!isset($Campos_Erros['doc_tributos_federais']))
                  {
                      $Campos_Erros['doc_tributos_federais'] = array();
                  }
                  $Campos_Erros['doc_tributos_federais'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_tributos_federais']) || !is_array($this->NM_ajax_info['errList']['doc_tributos_federais']))
                  {
                      $this->NM_ajax_info['errList']['doc_tributos_federais'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_tributos_federais'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_tributos_federais_salva) && $this->doc_tributos_federais_limpa != "S")
          {
              $this->doc_tributos_federais = $this->doc_tributos_federais_salva;
          }
      } 
      elseif (!empty($this->doc_tributos_federais_salva) && $this->doc_tributos_federais_limpa != "S")
      {
          $this->doc_tributos_federais = $this->doc_tributos_federais_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_cnpj == "none") 
          { 
              $this->doc_cnpj = ""; 
          } 
          if ($this->doc_cnpj != "") 
          { 
              if (!is_file($this->doc_cnpj) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_cnpj, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_cnpj = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_cnpj))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_cnpj = $this->doc_cnpj;
                  } 
                  else 
                  { 
                      $arq_doc_cnpj = fopen($this->doc_cnpj, "r") ; 
                      $reg_doc_cnpj = fread($arq_doc_cnpj, filesize($this->doc_cnpj)) ; 
                      fclose($arq_doc_cnpj) ;  
                  } 
                  $this->NM_size_docs[$this->doc_cnpj_scfile_name] = $this->sc_file_size($this->doc_cnpj);
                  $this->doc_cnpj =  trim($this->doc_cnpj_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_cnpj_scfile_name, $dir_doc, "doc_cnpj");
                      if (trim($this->doc_cnpj_scfile_name) != $_test_file)
                      {
                          $this->doc_cnpj_scfile_name = $_test_file;
                          $this->doc_cnpj = $_test_file;
                      }
                      $arq_doc_cnpj = fopen($dir_doc . trim($this->doc_cnpj_scfile_name), "w") ; 
                      fwrite($arq_doc_cnpj, $reg_doc_cnpj) ;  
                      fclose($arq_doc_cnpj) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>6.</b> Prova de inscrição no Cadastro Nacional de Pessoas Jurídicas, do Ministério da Fazenda (CNPJ).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_cnpj']))
                      {
                          $Campos_Erros['doc_cnpj'] = array();
                      }
                      $Campos_Erros['doc_cnpj'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_cnpj']) || !is_array($this->NM_ajax_info['errList']['doc_cnpj']))
                      {
                          $this->NM_ajax_info['errList']['doc_cnpj'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_cnpj'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>6.</b> Prova de inscrição no Cadastro Nacional de Pessoas Jurídicas, do Ministério da Fazenda (CNPJ). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_cnpj = "";
                  if (!isset($Campos_Erros['doc_cnpj']))
                  {
                      $Campos_Erros['doc_cnpj'] = array();
                  }
                  $Campos_Erros['doc_cnpj'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_cnpj']) || !is_array($this->NM_ajax_info['errList']['doc_cnpj']))
                  {
                      $this->NM_ajax_info['errList']['doc_cnpj'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_cnpj'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_cnpj_salva) && $this->doc_cnpj_limpa != "S")
          {
              $this->doc_cnpj = $this->doc_cnpj_salva;
          }
      } 
      elseif (!empty($this->doc_cnpj_salva) && $this->doc_cnpj_limpa != "S")
      {
          $this->doc_cnpj = $this->doc_cnpj_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_cadin == "none") 
          { 
              $this->doc_cadin = ""; 
          } 
          if ($this->doc_cadin != "") 
          { 
              if (!is_file($this->doc_cadin) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_cadin, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_cadin = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_cadin))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_cadin = $this->doc_cadin;
                  } 
                  else 
                  { 
                      $arq_doc_cadin = fopen($this->doc_cadin, "r") ; 
                      $reg_doc_cadin = fread($arq_doc_cadin, filesize($this->doc_cadin)) ; 
                      fclose($arq_doc_cadin) ;  
                  } 
                  $this->NM_size_docs[$this->doc_cadin_scfile_name] = $this->sc_file_size($this->doc_cadin);
                  $this->doc_cadin =  trim($this->doc_cadin_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_cadin_scfile_name, $dir_doc, "doc_cadin");
                      if (trim($this->doc_cadin_scfile_name) != $_test_file)
                      {
                          $this->doc_cadin_scfile_name = $_test_file;
                          $this->doc_cadin = $_test_file;
                      }
                      $arq_doc_cadin = fopen($dir_doc . trim($this->doc_cadin_scfile_name), "w") ; 
                      fwrite($arq_doc_cadin, $reg_doc_cadin) ;  
                      fclose($arq_doc_cadin) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>14.</b> Resultado negativo de pendências junto ao Cadastro Informativo dos Créditos não Quitados de Órgãos e Entidades Estaduais (CADIN Estadual).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_cadin']))
                      {
                          $Campos_Erros['doc_cadin'] = array();
                      }
                      $Campos_Erros['doc_cadin'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_cadin']) || !is_array($this->NM_ajax_info['errList']['doc_cadin']))
                      {
                          $this->NM_ajax_info['errList']['doc_cadin'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_cadin'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>14.</b> Resultado negativo de pendências junto ao Cadastro Informativo dos Créditos não Quitados de Órgãos e Entidades Estaduais (CADIN Estadual). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_cadin = "";
                  if (!isset($Campos_Erros['doc_cadin']))
                  {
                      $Campos_Erros['doc_cadin'] = array();
                  }
                  $Campos_Erros['doc_cadin'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_cadin']) || !is_array($this->NM_ajax_info['errList']['doc_cadin']))
                  {
                      $this->NM_ajax_info['errList']['doc_cadin'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_cadin'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_cadin_salva) && $this->doc_cadin_limpa != "S")
          {
              $this->doc_cadin = $this->doc_cadin_salva;
          }
      } 
      elseif (!empty($this->doc_cadin_salva) && $this->doc_cadin_limpa != "S")
      {
          $this->doc_cadin = $this->doc_cadin_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_endereco == "none") 
          { 
              $this->doc_endereco = ""; 
          } 
          if ($this->doc_endereco != "") 
          { 
              if (!is_file($this->doc_endereco) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_endereco, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_endereco = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_endereco))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_endereco = $this->doc_endereco;
                  } 
                  else 
                  { 
                      $arq_doc_endereco = fopen($this->doc_endereco, "r") ; 
                      $reg_doc_endereco = fread($arq_doc_endereco, filesize($this->doc_endereco)) ; 
                      fclose($arq_doc_endereco) ;  
                  } 
                  $this->NM_size_docs[$this->doc_endereco_scfile_name] = $this->sc_file_size($this->doc_endereco);
                  $this->doc_endereco =  trim($this->doc_endereco_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_endereco_scfile_name, $dir_doc, "doc_endereco");
                      if (trim($this->doc_endereco_scfile_name) != $_test_file)
                      {
                          $this->doc_endereco_scfile_name = $_test_file;
                          $this->doc_endereco = $_test_file;
                      }
                      $arq_doc_endereco = fopen($dir_doc . trim($this->doc_endereco_scfile_name), "w") ; 
                      fwrite($arq_doc_endereco, $reg_doc_endereco) ;  
                      fclose($arq_doc_endereco) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>7.</b> Comprovante de endereço emitido por concessionária de serviços públicos (água, luz, telefone) há, no máximo, 2 (meses); conforme consta no contrato social da empresa.: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_endereco']))
                      {
                          $Campos_Erros['doc_endereco'] = array();
                      }
                      $Campos_Erros['doc_endereco'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_endereco']) || !is_array($this->NM_ajax_info['errList']['doc_endereco']))
                      {
                          $this->NM_ajax_info['errList']['doc_endereco'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_endereco'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>7.</b> Comprovante de endereço emitido por concessionária de serviços públicos (água, luz, telefone) há, no máximo, 2 (meses); conforme consta no contrato social da empresa. " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_endereco = "";
                  if (!isset($Campos_Erros['doc_endereco']))
                  {
                      $Campos_Erros['doc_endereco'] = array();
                  }
                  $Campos_Erros['doc_endereco'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_endereco']) || !is_array($this->NM_ajax_info['errList']['doc_endereco']))
                  {
                      $this->NM_ajax_info['errList']['doc_endereco'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_endereco'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_endereco_salva) && $this->doc_endereco_limpa != "S")
          {
              $this->doc_endereco = $this->doc_endereco_salva;
          }
      } 
      elseif (!empty($this->doc_endereco_salva) && $this->doc_endereco_limpa != "S")
      {
          $this->doc_endereco = $this->doc_endereco_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_pgrs == "none") 
          { 
              $this->doc_pgrs = ""; 
          } 
          if ($this->doc_pgrs != "") 
          { 
              if (!is_file($this->doc_pgrs) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_pgrs, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_pgrs = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_pgrs))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_pgrs = $this->doc_pgrs;
                  } 
                  else 
                  { 
                      $arq_doc_pgrs = fopen($this->doc_pgrs, "r") ; 
                      $reg_doc_pgrs = fread($arq_doc_pgrs, filesize($this->doc_pgrs)) ; 
                      fclose($arq_doc_pgrs) ;  
                  } 
                  $this->NM_size_docs[$this->doc_pgrs_scfile_name] = $this->sc_file_size($this->doc_pgrs);
                  $this->doc_pgrs =  trim($this->doc_pgrs_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_pgrs_scfile_name, $dir_doc, "doc_pgrs");
                      if (trim($this->doc_pgrs_scfile_name) != $_test_file)
                      {
                          $this->doc_pgrs_scfile_name = $_test_file;
                          $this->doc_pgrs = $_test_file;
                      }
                      $arq_doc_pgrs = fopen($dir_doc . trim($this->doc_pgrs_scfile_name), "w") ; 
                      fwrite($arq_doc_pgrs, $reg_doc_pgrs) ;  
                      fclose($arq_doc_pgrs) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>15.</b> Certificado PGRS (Projeto de Gerenciamento de Resíduos Sólidos). Observar os artigos 13 e 20 da Lei Federal Nº 12.305, de 2 de agosto de 2010.: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_pgrs']))
                      {
                          $Campos_Erros['doc_pgrs'] = array();
                      }
                      $Campos_Erros['doc_pgrs'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_pgrs']) || !is_array($this->NM_ajax_info['errList']['doc_pgrs']))
                      {
                          $this->NM_ajax_info['errList']['doc_pgrs'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_pgrs'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>15.</b> Certificado PGRS (Projeto de Gerenciamento de Resíduos Sólidos). Observar os artigos 13 e 20 da Lei Federal Nº 12.305, de 2 de agosto de 2010. " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_pgrs = "";
                  if (!isset($Campos_Erros['doc_pgrs']))
                  {
                      $Campos_Erros['doc_pgrs'] = array();
                  }
                  $Campos_Erros['doc_pgrs'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_pgrs']) || !is_array($this->NM_ajax_info['errList']['doc_pgrs']))
                  {
                      $this->NM_ajax_info['errList']['doc_pgrs'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_pgrs'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_pgrs_salva) && $this->doc_pgrs_limpa != "S")
          {
              $this->doc_pgrs = $this->doc_pgrs_salva;
          }
      } 
      elseif (!empty($this->doc_pgrs_salva) && $this->doc_pgrs_limpa != "S")
      {
          $this->doc_pgrs = $this->doc_pgrs_salva;
      }
      if ($this->nmgp_opcao != "excluir") 
      { 
          if ($this->doc_ramo_atividade == "none") 
          { 
              $this->doc_ramo_atividade = ""; 
          } 
          if ($this->doc_ramo_atividade != "") 
          { 
              if (!is_file($this->doc_ramo_atividade) && isset($_SESSION['scriptcase']['charset']) && $_SESSION['scriptcase']['charset'] != 'UTF-8') {
                  $mbConvertFileName = mb_convert_encoding($this->doc_ramo_atividade, $_SESSION['scriptcase']['charset'], 'UTF-8');
                  if (is_file($mbConvertFileName)) {
                      $this->doc_ramo_atividade = $mbConvertFileName;
                  }
              }
              if (is_file($this->doc_ramo_atividade))  
              { 
                  if ($this->nmgp_opcao == "incluir")
                  { 
                      $this->SC_DOC_doc_ramo_atividade = $this->doc_ramo_atividade;
                  } 
                  else 
                  { 
                      $arq_doc_ramo_atividade = fopen($this->doc_ramo_atividade, "r") ; 
                      $reg_doc_ramo_atividade = fread($arq_doc_ramo_atividade, filesize($this->doc_ramo_atividade)) ; 
                      fclose($arq_doc_ramo_atividade) ;  
                  } 
                  $this->NM_size_docs[$this->doc_ramo_atividade_scfile_name] = $this->sc_file_size($this->doc_ramo_atividade);
                  $this->doc_ramo_atividade =  trim($this->doc_ramo_atividade_scfile_name) ;  
                  $dir_doc = $this->Ini->path_doc . "" . "/"; 
                 if ($this->nmgp_opcao != "incluir")
                 { 
                  if (is_dir($dir_doc))  
                  { 
                      $_test_file = $this->fetchUniqueUploadName($this->doc_ramo_atividade_scfile_name, $dir_doc, "doc_ramo_atividade");
                      if (trim($this->doc_ramo_atividade_scfile_name) != $_test_file)
                      {
                          $this->doc_ramo_atividade_scfile_name = $_test_file;
                          $this->doc_ramo_atividade = $_test_file;
                      }
                      $arq_doc_ramo_atividade = fopen($dir_doc . trim($this->doc_ramo_atividade_scfile_name), "w") ; 
                      fwrite($arq_doc_ramo_atividade, $reg_doc_ramo_atividade) ;  
                      fclose($arq_doc_ramo_atividade) ;  
                  } 
                  else 
                  { 
                      $Campos_Crit .= "<b>8.</b> Prova de inscrição no cadastro de contribuintes estadual e/ou municipal, relativo à sede ou domicílio da empresa, pertinente ao seu ramo de atividade e compatível com o objeto do contrato; (ICMS - CADESP - SINTEGRA).: " . $this->Ini->Nm_lang['lang_errm_nfdr']; 
                      if (!isset($Campos_Erros['doc_ramo_atividade']))
                      {
                          $Campos_Erros['doc_ramo_atividade'] = array();
                      }
                      $Campos_Erros['doc_ramo_atividade'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                      if (!isset($this->NM_ajax_info['errList']['doc_ramo_atividade']) || !is_array($this->NM_ajax_info['errList']['doc_ramo_atividade']))
                      {
                          $this->NM_ajax_info['errList']['doc_ramo_atividade'] = array();
                      }
                      $this->NM_ajax_info['errList']['doc_ramo_atividade'][] = $this->Ini->Nm_lang['lang_errm_nfdr'];
                  } 
                 } 
              } 
              else 
              { 
                  $Campos_Crit .= "<b>8.</b> Prova de inscrição no cadastro de contribuintes estadual e/ou municipal, relativo à sede ou domicílio da empresa, pertinente ao seu ramo de atividade e compatível com o objeto do contrato; (ICMS - CADESP - SINTEGRA). " . $this->Ini->Nm_lang['lang_errm_upld']; 
                  $this->doc_ramo_atividade = "";
                  if (!isset($Campos_Erros['doc_ramo_atividade']))
                  {
                      $Campos_Erros['doc_ramo_atividade'] = array();
                  }
                  $Campos_Erros['doc_ramo_atividade'][] = $this->Ini->Nm_lang['lang_errm_upld'];
                  if (!isset($this->NM_ajax_info['errList']['doc_ramo_atividade']) || !is_array($this->NM_ajax_info['errList']['doc_ramo_atividade']))
                  {
                      $this->NM_ajax_info['errList']['doc_ramo_atividade'] = array();
                  }
                  $this->NM_ajax_info['errList']['doc_ramo_atividade'][] = $this->Ini->Nm_lang['lang_errm_upld'];
              } 
          } 
          elseif (!empty($this->doc_ramo_atividade_salva) && $this->doc_ramo_atividade_limpa != "S")
          {
              $this->doc_ramo_atividade = $this->doc_ramo_atividade_salva;
          }
      } 
      elseif (!empty($this->doc_ramo_atividade_salva) && $this->doc_ramo_atividade_limpa != "S")
      {
          $this->doc_ramo_atividade = $this->doc_ramo_atividade_salva;
      }
   }

    function removeDuplicateDttmError($aErrDate, &$aErrTime)
    {
        if (empty($aErrDate) || empty($aErrTime))
        {
            return;
        }

        foreach ($aErrDate as $sErrDate)
        {
            foreach ($aErrTime as $iErrTime => $sErrTime)
            {
                if ($sErrDate == $sErrTime)
                {
                    unset($aErrTime[$iErrTime]);
                }
            }
        }
    } // removeDuplicateDttmError

   function nm_guardar_campos()
   {
    global
           $sc_seq_vert;
    if (empty($this->doc_ficha_cadastral))
    {
        $this->doc_ficha_cadastral = $this->nmgp_dados_form['doc_ficha_cadastral'];
    }
    $this->nmgp_dados_form['doc_ficha_cadastral'] = $this->doc_ficha_cadastral;
    $this->nmgp_dados_form['doc_ficha_cadastral_limpa'] = $this->doc_ficha_cadastral_limpa;
    if (empty($this->doc_licenca_ambiental))
    {
        $this->doc_licenca_ambiental = $this->nmgp_dados_form['doc_licenca_ambiental'];
    }
    $this->nmgp_dados_form['doc_licenca_ambiental'] = $this->doc_licenca_ambiental;
    $this->nmgp_dados_form['doc_licenca_ambiental_limpa'] = $this->doc_licenca_ambiental_limpa;
    if (empty($this->doc_solicitacao_mao_obra))
    {
        $this->doc_solicitacao_mao_obra = $this->nmgp_dados_form['doc_solicitacao_mao_obra'];
    }
    $this->nmgp_dados_form['doc_solicitacao_mao_obra'] = $this->doc_solicitacao_mao_obra;
    $this->nmgp_dados_form['doc_solicitacao_mao_obra_limpa'] = $this->doc_solicitacao_mao_obra_limpa;
    if (empty($this->doc_falencia))
    {
        $this->doc_falencia = $this->nmgp_dados_form['doc_falencia'];
    }
    $this->nmgp_dados_form['doc_falencia'] = $this->doc_falencia;
    $this->nmgp_dados_form['doc_falencia_limpa'] = $this->doc_falencia_limpa;
    if (empty($this->doc_extrato_esocial))
    {
        $this->doc_extrato_esocial = $this->nmgp_dados_form['doc_extrato_esocial'];
    }
    $this->nmgp_dados_form['doc_extrato_esocial'] = $this->doc_extrato_esocial;
    $this->nmgp_dados_form['doc_extrato_esocial_limpa'] = $this->doc_extrato_esocial_limpa;
    if (empty($this->doc_crf_fgts))
    {
        $this->doc_crf_fgts = $this->nmgp_dados_form['doc_crf_fgts'];
    }
    $this->nmgp_dados_form['doc_crf_fgts'] = $this->doc_crf_fgts;
    $this->nmgp_dados_form['doc_crf_fgts_limpa'] = $this->doc_crf_fgts_limpa;
    if (empty($this->doc_estatuto))
    {
        $this->doc_estatuto = $this->nmgp_dados_form['doc_estatuto'];
    }
    $this->nmgp_dados_form['doc_estatuto'] = $this->doc_estatuto;
    $this->nmgp_dados_form['doc_estatuto_limpa'] = $this->doc_estatuto_limpa;
    if (empty($this->doc_cndt))
    {
        $this->doc_cndt = $this->nmgp_dados_form['doc_cndt'];
    }
    $this->nmgp_dados_form['doc_cndt'] = $this->doc_cndt;
    $this->nmgp_dados_form['doc_cndt_limpa'] = $this->doc_cndt_limpa;
    if (empty($this->doc_cedula_identidade))
    {
        $this->doc_cedula_identidade = $this->nmgp_dados_form['doc_cedula_identidade'];
    }
    $this->nmgp_dados_form['doc_cedula_identidade'] = $this->doc_cedula_identidade;
    $this->nmgp_dados_form['doc_cedula_identidade_limpa'] = $this->doc_cedula_identidade_limpa;
    if (empty($this->doc_tributos_federais))
    {
        $this->doc_tributos_federais = $this->nmgp_dados_form['doc_tributos_federais'];
    }
    $this->nmgp_dados_form['doc_tributos_federais'] = $this->doc_tributos_federais;
    $this->nmgp_dados_form['doc_tributos_federais_limpa'] = $this->doc_tributos_federais_limpa;
    if (empty($this->doc_cnpj))
    {
        $this->doc_cnpj = $this->nmgp_dados_form['doc_cnpj'];
    }
    $this->nmgp_dados_form['doc_cnpj'] = $this->doc_cnpj;
    $this->nmgp_dados_form['doc_cnpj_limpa'] = $this->doc_cnpj_limpa;
    if (empty($this->doc_cadin))
    {
        $this->doc_cadin = $this->nmgp_dados_form['doc_cadin'];
    }
    $this->nmgp_dados_form['doc_cadin'] = $this->doc_cadin;
    $this->nmgp_dados_form['doc_cadin_limpa'] = $this->doc_cadin_limpa;
    if (empty($this->doc_endereco))
    {
        $this->doc_endereco = $this->nmgp_dados_form['doc_endereco'];
    }
    $this->nmgp_dados_form['doc_endereco'] = $this->doc_endereco;
    $this->nmgp_dados_form['doc_endereco_limpa'] = $this->doc_endereco_limpa;
    if (empty($this->doc_pgrs))
    {
        $this->doc_pgrs = $this->nmgp_dados_form['doc_pgrs'];
    }
    $this->nmgp_dados_form['doc_pgrs'] = $this->doc_pgrs;
    $this->nmgp_dados_form['doc_pgrs_limpa'] = $this->doc_pgrs_limpa;
    if (empty($this->doc_ramo_atividade))
    {
        $this->doc_ramo_atividade = $this->nmgp_dados_form['doc_ramo_atividade'];
    }
    $this->nmgp_dados_form['doc_ramo_atividade'] = $this->doc_ramo_atividade;
    $this->nmgp_dados_form['doc_ramo_atividade_limpa'] = $this->doc_ramo_atividade_limpa;
    $this->nmgp_dados_form['sol_id'] = $this->sol_id;
    $this->nmgp_dados_form['doc_ficha_cadastral_stat'] = $this->doc_ficha_cadastral_stat;
    $this->nmgp_dados_form['doc_solicitacao_mao_obra_stat'] = $this->doc_solicitacao_mao_obra_stat;
    $this->nmgp_dados_form['doc_extrato_esocial_stat'] = $this->doc_extrato_esocial_stat;
    $this->nmgp_dados_form['doc_estatuto_stat'] = $this->doc_estatuto_stat;
    $this->nmgp_dados_form['doc_cedula_identidade_stat'] = $this->doc_cedula_identidade_stat;
    $this->nmgp_dados_form['doc_cnpj_stat'] = $this->doc_cnpj_stat;
    $this->nmgp_dados_form['doc_endereco_stat'] = $this->doc_endereco_stat;
    $this->nmgp_dados_form['doc_ramo_atividade_stat'] = $this->doc_ramo_atividade_stat;
    $this->nmgp_dados_form['doc_licenca_ambiental_stat'] = $this->doc_licenca_ambiental_stat;
    $this->nmgp_dados_form['doc_falencia_stat'] = $this->doc_falencia_stat;
    $this->nmgp_dados_form['doc_crf_fgts_stat'] = $this->doc_crf_fgts_stat;
    $this->nmgp_dados_form['doc_cndt_stat'] = $this->doc_cndt_stat;
    $this->nmgp_dados_form['doc_tributos_federais_stat'] = $this->doc_tributos_federais_stat;
    $this->nmgp_dados_form['doc_cadin_stat'] = $this->doc_cadin_stat;
    $this->nmgp_dados_form['doc_pgrs_stat'] = $this->doc_pgrs_stat;
    $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_form'] = $this->nmgp_dados_form;
   }
   function nm_tira_formatacao()
   {
      global $nm_form_submit;
         $this->Before_unformat = array();
         $this->formatado = false;
      $this->Before_unformat['sol_id'] = $this->sol_id;
      nm_limpa_numero($this->sol_id, $this->field_config['sol_id']['symbol_grp']) ; 
      $this->Before_unformat['doc_ficha_cadastral_stat'] = $this->doc_ficha_cadastral_stat;
      nm_limpa_numero($this->doc_ficha_cadastral_stat, $this->field_config['doc_ficha_cadastral_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_solicitacao_mao_obra_stat'] = $this->doc_solicitacao_mao_obra_stat;
      nm_limpa_numero($this->doc_solicitacao_mao_obra_stat, $this->field_config['doc_solicitacao_mao_obra_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_extrato_esocial_stat'] = $this->doc_extrato_esocial_stat;
      nm_limpa_numero($this->doc_extrato_esocial_stat, $this->field_config['doc_extrato_esocial_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_estatuto_stat'] = $this->doc_estatuto_stat;
      nm_limpa_numero($this->doc_estatuto_stat, $this->field_config['doc_estatuto_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_cedula_identidade_stat'] = $this->doc_cedula_identidade_stat;
      nm_limpa_numero($this->doc_cedula_identidade_stat, $this->field_config['doc_cedula_identidade_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_cnpj_stat'] = $this->doc_cnpj_stat;
      nm_limpa_numero($this->doc_cnpj_stat, $this->field_config['doc_cnpj_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_endereco_stat'] = $this->doc_endereco_stat;
      nm_limpa_numero($this->doc_endereco_stat, $this->field_config['doc_endereco_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_ramo_atividade_stat'] = $this->doc_ramo_atividade_stat;
      nm_limpa_numero($this->doc_ramo_atividade_stat, $this->field_config['doc_ramo_atividade_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_licenca_ambiental_stat'] = $this->doc_licenca_ambiental_stat;
      nm_limpa_numero($this->doc_licenca_ambiental_stat, $this->field_config['doc_licenca_ambiental_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_falencia_stat'] = $this->doc_falencia_stat;
      nm_limpa_numero($this->doc_falencia_stat, $this->field_config['doc_falencia_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_crf_fgts_stat'] = $this->doc_crf_fgts_stat;
      nm_limpa_numero($this->doc_crf_fgts_stat, $this->field_config['doc_crf_fgts_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_cndt_stat'] = $this->doc_cndt_stat;
      nm_limpa_numero($this->doc_cndt_stat, $this->field_config['doc_cndt_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_tributos_federais_stat'] = $this->doc_tributos_federais_stat;
      nm_limpa_numero($this->doc_tributos_federais_stat, $this->field_config['doc_tributos_federais_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_cadin_stat'] = $this->doc_cadin_stat;
      nm_limpa_numero($this->doc_cadin_stat, $this->field_config['doc_cadin_stat']['symbol_grp']) ; 
      $this->Before_unformat['doc_pgrs_stat'] = $this->doc_pgrs_stat;
      nm_limpa_numero($this->doc_pgrs_stat, $this->field_config['doc_pgrs_stat']['symbol_grp']) ; 
   }
   function sc_add_currency(&$value, $symbol, $pos)
   {
       if ('' == $value)
       {
           return;
       }
       $value = (1 == $pos || 3 == $pos) ? $symbol . ' ' . $value : $value . ' ' . $symbol;
   }
   function sc_remove_currency(&$value, $symbol_dec, $symbol_tho, $symbol_mon)
   {
       $value = preg_replace('~&#x0*([0-9a-f]+);~i', '', $value);
       $sNew  = str_replace($symbol_mon, '', $value);
       if ($sNew != $value)
       {
           $value = str_replace(' ', '', $sNew);
           return;
       }
       $aTest = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '-', $symbol_dec, $symbol_tho);
       $sNew  = '';
       for ($i = 0; $i < strlen($value); $i++)
       {
           if ($this->sc_test_currency_char($value[$i], $aTest))
           {
               $sNew .= $value[$i];
           }
       }
       $value = $sNew;
   }
   function sc_test_currency_char($char, $test)
   {
       $found = false;
       foreach ($test as $test_char)
       {
           if ($char === $test_char)
           {
               $found = true;
           }
       }
       return $found;
   }
   function nm_clear_val($Nome_Campo)
   {
      if ($Nome_Campo == "sol_id")
      {
          nm_limpa_numero($this->sol_id, $this->field_config['sol_id']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_ficha_cadastral_stat")
      {
          nm_limpa_numero($this->doc_ficha_cadastral_stat, $this->field_config['doc_ficha_cadastral_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_solicitacao_mao_obra_stat")
      {
          nm_limpa_numero($this->doc_solicitacao_mao_obra_stat, $this->field_config['doc_solicitacao_mao_obra_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_extrato_esocial_stat")
      {
          nm_limpa_numero($this->doc_extrato_esocial_stat, $this->field_config['doc_extrato_esocial_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_estatuto_stat")
      {
          nm_limpa_numero($this->doc_estatuto_stat, $this->field_config['doc_estatuto_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_cedula_identidade_stat")
      {
          nm_limpa_numero($this->doc_cedula_identidade_stat, $this->field_config['doc_cedula_identidade_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_cnpj_stat")
      {
          nm_limpa_numero($this->doc_cnpj_stat, $this->field_config['doc_cnpj_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_endereco_stat")
      {
          nm_limpa_numero($this->doc_endereco_stat, $this->field_config['doc_endereco_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_ramo_atividade_stat")
      {
          nm_limpa_numero($this->doc_ramo_atividade_stat, $this->field_config['doc_ramo_atividade_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_licenca_ambiental_stat")
      {
          nm_limpa_numero($this->doc_licenca_ambiental_stat, $this->field_config['doc_licenca_ambiental_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_falencia_stat")
      {
          nm_limpa_numero($this->doc_falencia_stat, $this->field_config['doc_falencia_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_crf_fgts_stat")
      {
          nm_limpa_numero($this->doc_crf_fgts_stat, $this->field_config['doc_crf_fgts_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_cndt_stat")
      {
          nm_limpa_numero($this->doc_cndt_stat, $this->field_config['doc_cndt_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_tributos_federais_stat")
      {
          nm_limpa_numero($this->doc_tributos_federais_stat, $this->field_config['doc_tributos_federais_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_cadin_stat")
      {
          nm_limpa_numero($this->doc_cadin_stat, $this->field_config['doc_cadin_stat']['symbol_grp']) ; 
      }
      if ($Nome_Campo == "doc_pgrs_stat")
      {
          nm_limpa_numero($this->doc_pgrs_stat, $this->field_config['doc_pgrs_stat']['symbol_grp']) ; 
      }
   }
   function nm_formatar_campos($format_fields = array())
   {
      global $nm_form_submit;
     if (isset($this->formatado) && $this->formatado)
     {
         return;
     }
     $this->formatado = true;
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";

      if (false !== strpos($nm_mask, '9') || false !== strpos($nm_mask, 'a') || false !== strpos($nm_mask, '*'))
      {
          $new_campo = '';
          $a_mask_ord  = array();
          $i_mask_size = -1;

          foreach (explode(';', $nm_mask) as $str_mask)
          {
              $a_mask_ord[ $this->nm_conta_mask_chars($str_mask) ] = $str_mask;
          }
          ksort($a_mask_ord);

          foreach ($a_mask_ord as $i_size => $s_mask)
          {
              if (-1 == $i_mask_size)
              {
                  $i_mask_size = $i_size;
              }
              elseif (strlen($nm_campo) >= $i_size && strlen($nm_campo) > $i_mask_size)
              {
                  $i_mask_size = $i_size;
              }
          }
          $nm_mask = $a_mask_ord[$i_mask_size];

          for ($i = 0; $i < strlen($nm_mask); $i++)
          {
              $test_mask = substr($nm_mask, $i, 1);
              
              if ('9' == $test_mask || 'a' == $test_mask || '*' == $test_mask)
              {
                  $new_campo .= substr($nm_campo, 0, 1);
                  $nm_campo   = substr($nm_campo, 1);
              }
              else
              {
                  $new_campo .= $test_mask;
              }
          }

                  $nm_campo = $new_campo;

          return;
      }

      $mask_num = false;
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
              if ($cont1 < $cont2 && $tam_campo <= $cont2 && $tam_campo > $cont1)
              {
                  $trab_mask = $ver_duas[1];
              }
              elseif ($cont1 > $cont2 && $tam_campo <= $cont2)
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
          $nm_campo = $trab_saida;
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
      $nm_campo = $trab_saida;
   } 
   function nm_conta_mask_chars($sMask)
   {
       $iLength = 0;

       for ($i = 0; $i < strlen($sMask); $i++)
       {
           if (in_array($sMask[$i], array('9', 'a', '*')))
           {
               $iLength++;
           }
       }

       return $iLength;
   }
   function nm_tira_mask(&$nm_campo, $nm_mask, $nm_chars = '')
   { 
      $mask_dados = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $tam_mask   = strlen($nm_mask);
      $trab_saida = "";

      if (false !== strpos($nm_mask, '9') || false !== strpos($nm_mask, 'a') || false !== strpos($nm_mask, '*'))
      {
          $raw_campo = $this->sc_clear_mask($nm_campo, $nm_chars);
          $raw_mask  = $this->sc_clear_mask($nm_mask, $nm_chars);
          $new_campo = '';

          $test_mask = substr($raw_mask, 0, 1);
          $raw_mask  = substr($raw_mask, 1);

          while ('' != $raw_campo)
          {
              $test_val  = substr($raw_campo, 0, 1);
              $raw_campo = substr($raw_campo, 1);
              $ord       = ord($test_val);
              $found     = false;

              switch ($test_mask)
              {
                  case '9':
                      if (48 <= $ord && 57 >= $ord)
                      {
                          $new_campo .= $test_val;
                          $found      = true;
                      }
                      break;

                  case 'a':
                      if ((65 <= $ord && 90 >= $ord) || (97 <= $ord && 122 >= $ord))
                      {
                          $new_campo .= $test_val;
                          $found      = true;
                      }
                      break;

                  case '*':
                      if ((48 <= $ord && 57 >= $ord) || (65 <= $ord && 90 >= $ord) || (97 <= $ord && 122 >= $ord))
                      {
                          $new_campo .= $test_val;
                          $found      = true;
                      }
                      break;
              }

              if ($found)
              {
                  $test_mask = substr($raw_mask, 0, 1);
                  $raw_mask  = substr($raw_mask, 1);
              }
          }

          $nm_campo = $new_campo;

          return;
      }

      $mask_num = false;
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
          for ($x=0; $x < strlen($mask_dados); $x++)
          {
              if (is_numeric(substr($mask_dados, $x, 1)))
              {
                  $trab_saida .= substr($mask_dados, $x, 1);
              }
          }
          $nm_campo = $trab_saida;
          return;
      }
      if ($tam_mask > $tam_campo)
      {
         $mask_desfaz = "";
         for ($mask_ind = 0; $tam_mask > $tam_campo; $mask_ind++)
         {
              $mask_char = substr($trab_mask, $mask_ind, 1);
              if ($mask_char == "z")
              {
                  $tam_mask--;
              }
              else
              {
                  $mask_desfaz .= $mask_char;
              }
              if ($mask_ind == $tam_campo)
              {
                  $tam_mask = $tam_campo;
              }
         }
         $trab_mask = $mask_desfaz . substr($trab_mask, $mask_ind);
      }
      $mask_saida = "";
      for ($mask_ind = strlen($trab_mask); $mask_ind > 0; $mask_ind--)
      {
          $mask_char = substr($trab_mask, $mask_ind - 1, 1);
          if ($mask_char == "x" || $mask_char == "z")
          {
              if ($tam_campo > 0)
              {
                  $mask_saida = substr($mask_dados, $tam_campo - 1, 1) . $mask_saida;
              }
          }
          else
          {
              if ($mask_char != substr($mask_dados, $tam_campo - 1, 1) && $tam_campo > 0)
              {
                  $mask_saida = substr($mask_dados, $tam_campo - 1, 1) . $mask_saida;
                  $mask_ind--;
              }
          }
          $tam_campo--;
      }
      if ($tam_campo > 0)
      {
         $mask_saida = substr($mask_dados, 0, $tam_campo) . $mask_saida;
      }
      $nm_campo = $mask_saida;
   }

   function sc_clear_mask($value, $chars)
   {
       $new = '';

       for ($i = 0; $i < strlen($value); $i++)
       {
           if (false === strpos($chars, $value[$i]))
           {
               $new .= $value[$i];
           }
       }

       return $new;
   }
//
   function nm_limpa_alfa(&$str)
   {
   }
   function nm_conv_data_db($dt_in, $form_in, $form_out, $replaces = array())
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
           nm_conv_form_data($dt_out, $form_in, $form_out, $replaces);
           return $dt_out;
       }
   }

   function returnWhere($aCond, $sOp = 'AND')
   {
       $aWhere = array();
       foreach ($aCond as $sCond)
       {
           $this->handleWhereCond($sCond);
           if ('' != $sCond)
           {
               $aWhere[] = $sCond;
           }
       }
       if (empty($aWhere))
       {
           return '';
       }
       else
       {
           return ' WHERE (' . implode(') ' . $sOp . ' (', $aWhere) . ')';
       }
   } // returnWhere

   function handleWhereCond(&$sCond)
   {
       $sCond = trim($sCond);
       if ('where' == strtolower(substr($sCond, 0, 5)))
       {
           $sCond = trim(substr($sCond, 5));
       }
   } // handleWhereCond

   function ajax_return_values()
   {
          $this->ajax_return_values_doc_ficha_cadastral();
          $this->ajax_return_values_doc_licenca_ambiental();
          $this->ajax_return_values_doc_solicitacao_mao_obra();
          $this->ajax_return_values_doc_falencia();
          $this->ajax_return_values_doc_extrato_esocial();
          $this->ajax_return_values_doc_crf_fgts();
          $this->ajax_return_values_doc_estatuto();
          $this->ajax_return_values_doc_cndt();
          $this->ajax_return_values_doc_cedula_identidade();
          $this->ajax_return_values_doc_tributos_federais();
          $this->ajax_return_values_doc_cnpj();
          $this->ajax_return_values_doc_cadin();
          $this->ajax_return_values_doc_endereco();
          $this->ajax_return_values_doc_pgrs();
          $this->ajax_return_values_doc_ramo_atividade();
          $this->ajax_return_values_sol_id();
          if ('navigate_form' == $this->NM_ajax_opcao)
          {
              $this->NM_ajax_info['clearUpload']      = 'S';
              $this->NM_ajax_info['navStatus']['ret'] = $this->Nav_permite_ret ? 'S' : 'N';
              $this->NM_ajax_info['navStatus']['ava'] = $this->Nav_permite_ava ? 'S' : 'N';
              $this->NM_ajax_info['fldList']['sol_id']['keyVal'] = empresa_documentos_mob_pack_protect_string($this->nmgp_dados_form['sol_id']);
          }
   } // ajax_return_values

          //----- doc_ficha_cadastral
   function ajax_return_values_doc_ficha_cadastral($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_ficha_cadastral", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_ficha_cadastral);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_ficha_cadastral, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_ficha_cadastral_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_ficha_cadastral;
              $tmp_file_doc_ficha_cadastral = trim(NM_charset_to_utf8($this->doc_ficha_cadastral));
              $tmp_icon_doc_ficha_cadastral = '';
              if ('' != $tmp_file_doc_ficha_cadastral)
              {
                  $tmp_icon_doc_ficha_cadastral = $this->gera_icone($tmp_file_doc_ficha_cadastral);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_ficha_cadastral'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('0', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_ficha_cadastral . "</a>",
               'docIcon' => $tmp_icon_doc_ficha_cadastral,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_ficha_cadastral_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_licenca_ambiental
   function ajax_return_values_doc_licenca_ambiental($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_licenca_ambiental", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_licenca_ambiental);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_licenca_ambiental, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_licenca_ambiental_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_licenca_ambiental;
              $tmp_file_doc_licenca_ambiental = trim(NM_charset_to_utf8($this->doc_licenca_ambiental));
              $tmp_icon_doc_licenca_ambiental = '';
              if ('' != $tmp_file_doc_licenca_ambiental)
              {
                  $tmp_icon_doc_licenca_ambiental = $this->gera_icone($tmp_file_doc_licenca_ambiental);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_licenca_ambiental'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('8', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_licenca_ambiental . "</a>",
               'docIcon' => $tmp_icon_doc_licenca_ambiental,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_licenca_ambiental_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_solicitacao_mao_obra
   function ajax_return_values_doc_solicitacao_mao_obra($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_solicitacao_mao_obra", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_solicitacao_mao_obra);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_solicitacao_mao_obra, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_solicitacao_mao_obra_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_solicitacao_mao_obra;
              $tmp_file_doc_solicitacao_mao_obra = trim(NM_charset_to_utf8($this->doc_solicitacao_mao_obra));
              $tmp_icon_doc_solicitacao_mao_obra = '';
              if ('' != $tmp_file_doc_solicitacao_mao_obra)
              {
                  $tmp_icon_doc_solicitacao_mao_obra = $this->gera_icone($tmp_file_doc_solicitacao_mao_obra);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_solicitacao_mao_obra'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('1', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_solicitacao_mao_obra . "</a>",
               'docIcon' => $tmp_icon_doc_solicitacao_mao_obra,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_solicitacao_mao_obra_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_falencia
   function ajax_return_values_doc_falencia($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_falencia", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_falencia);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_falencia, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_falencia_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_falencia;
              $tmp_file_doc_falencia = trim(NM_charset_to_utf8($this->doc_falencia));
              $tmp_icon_doc_falencia = '';
              if ('' != $tmp_file_doc_falencia)
              {
                  $tmp_icon_doc_falencia = $this->gera_icone($tmp_file_doc_falencia);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_falencia'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('9', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_falencia . "</a>",
               'docIcon' => $tmp_icon_doc_falencia,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_falencia_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_extrato_esocial
   function ajax_return_values_doc_extrato_esocial($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_extrato_esocial", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_extrato_esocial);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_extrato_esocial, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_extrato_esocial_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_extrato_esocial;
              $tmp_file_doc_extrato_esocial = trim(NM_charset_to_utf8($this->doc_extrato_esocial));
              $tmp_icon_doc_extrato_esocial = '';
              if ('' != $tmp_file_doc_extrato_esocial)
              {
                  $tmp_icon_doc_extrato_esocial = $this->gera_icone($tmp_file_doc_extrato_esocial);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_extrato_esocial'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('2', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_extrato_esocial . "</a>",
               'docIcon' => $tmp_icon_doc_extrato_esocial,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_extrato_esocial_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_crf_fgts
   function ajax_return_values_doc_crf_fgts($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_crf_fgts", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_crf_fgts);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_crf_fgts, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_crf_fgts_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_crf_fgts;
              $tmp_file_doc_crf_fgts = trim(NM_charset_to_utf8($this->doc_crf_fgts));
              $tmp_icon_doc_crf_fgts = '';
              if ('' != $tmp_file_doc_crf_fgts)
              {
                  $tmp_icon_doc_crf_fgts = $this->gera_icone($tmp_file_doc_crf_fgts);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_crf_fgts'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('10', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_crf_fgts . "</a>",
               'docIcon' => $tmp_icon_doc_crf_fgts,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_crf_fgts_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_estatuto
   function ajax_return_values_doc_estatuto($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_estatuto", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_estatuto);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_estatuto, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_estatuto_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_estatuto;
              $tmp_file_doc_estatuto = trim(NM_charset_to_utf8($this->doc_estatuto));
              $tmp_icon_doc_estatuto = '';
              if ('' != $tmp_file_doc_estatuto)
              {
                  $tmp_icon_doc_estatuto = $this->gera_icone($tmp_file_doc_estatuto);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_estatuto'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('3', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_estatuto . "</a>",
               'docIcon' => $tmp_icon_doc_estatuto,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_estatuto_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_cndt
   function ajax_return_values_doc_cndt($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_cndt", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_cndt);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_cndt, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_cndt_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_cndt;
              $tmp_file_doc_cndt = trim(NM_charset_to_utf8($this->doc_cndt));
              $tmp_icon_doc_cndt = '';
              if ('' != $tmp_file_doc_cndt)
              {
                  $tmp_icon_doc_cndt = $this->gera_icone($tmp_file_doc_cndt);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_cndt'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('11', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_cndt . "</a>",
               'docIcon' => $tmp_icon_doc_cndt,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_cndt_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_cedula_identidade
   function ajax_return_values_doc_cedula_identidade($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_cedula_identidade", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_cedula_identidade);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_cedula_identidade, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_cedula_identidade_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_cedula_identidade;
              $tmp_file_doc_cedula_identidade = trim(NM_charset_to_utf8($this->doc_cedula_identidade));
              $tmp_icon_doc_cedula_identidade = '';
              if ('' != $tmp_file_doc_cedula_identidade)
              {
                  $tmp_icon_doc_cedula_identidade = $this->gera_icone($tmp_file_doc_cedula_identidade);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_cedula_identidade'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('4', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_cedula_identidade . "</a>",
               'docIcon' => $tmp_icon_doc_cedula_identidade,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_cedula_identidade_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_tributos_federais
   function ajax_return_values_doc_tributos_federais($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_tributos_federais", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_tributos_federais);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_tributos_federais, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_tributos_federais_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_tributos_federais;
              $tmp_file_doc_tributos_federais = trim(NM_charset_to_utf8($this->doc_tributos_federais));
              $tmp_icon_doc_tributos_federais = '';
              if ('' != $tmp_file_doc_tributos_federais)
              {
                  $tmp_icon_doc_tributos_federais = $this->gera_icone($tmp_file_doc_tributos_federais);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_tributos_federais'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('12', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_tributos_federais . "</a>",
               'docIcon' => $tmp_icon_doc_tributos_federais,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_tributos_federais_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_cnpj
   function ajax_return_values_doc_cnpj($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_cnpj", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_cnpj);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_cnpj, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_cnpj_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_cnpj;
              $tmp_file_doc_cnpj = trim(NM_charset_to_utf8($this->doc_cnpj));
              $tmp_icon_doc_cnpj = '';
              if ('' != $tmp_file_doc_cnpj)
              {
                  $tmp_icon_doc_cnpj = $this->gera_icone($tmp_file_doc_cnpj);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_cnpj'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('5', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_cnpj . "</a>",
               'docIcon' => $tmp_icon_doc_cnpj,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_cnpj_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_cadin
   function ajax_return_values_doc_cadin($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_cadin", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_cadin);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_cadin, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_cadin_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_cadin;
              $tmp_file_doc_cadin = trim(NM_charset_to_utf8($this->doc_cadin));
              $tmp_icon_doc_cadin = '';
              if ('' != $tmp_file_doc_cadin)
              {
                  $tmp_icon_doc_cadin = $this->gera_icone($tmp_file_doc_cadin);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_cadin'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('13', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_cadin . "</a>",
               'docIcon' => $tmp_icon_doc_cadin,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_cadin_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_endereco
   function ajax_return_values_doc_endereco($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_endereco", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_endereco);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_endereco, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_endereco_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_endereco;
              $tmp_file_doc_endereco = trim(NM_charset_to_utf8($this->doc_endereco));
              $tmp_icon_doc_endereco = '';
              if ('' != $tmp_file_doc_endereco)
              {
                  $tmp_icon_doc_endereco = $this->gera_icone($tmp_file_doc_endereco);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_endereco'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('6', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_endereco . "</a>",
               'docIcon' => $tmp_icon_doc_endereco,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_endereco_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_pgrs
   function ajax_return_values_doc_pgrs($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_pgrs", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_pgrs);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_pgrs, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_pgrs_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_pgrs;
              $tmp_file_doc_pgrs = trim(NM_charset_to_utf8($this->doc_pgrs));
              $tmp_icon_doc_pgrs = '';
              if ('' != $tmp_file_doc_pgrs)
              {
                  $tmp_icon_doc_pgrs = $this->gera_icone($tmp_file_doc_pgrs);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_pgrs'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('14', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_pgrs . "</a>",
               'docIcon' => $tmp_icon_doc_pgrs,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_pgrs_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- doc_ramo_atividade
   function ajax_return_values_doc_ramo_atividade($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("doc_ramo_atividade", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->doc_ramo_atividade);
              $aLookup = array();
              $sTmpExtension = pathinfo($this->doc_ramo_atividade, PATHINFO_EXTENSION);
              $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
              $sTmpFile      = 'sc_doc_ramo_atividade_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
              if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
              }
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile] = $this->doc_ramo_atividade;
              $tmp_file_doc_ramo_atividade = trim(NM_charset_to_utf8($this->doc_ramo_atividade));
              $tmp_icon_doc_ramo_atividade = '';
              if ('' != $tmp_file_doc_ramo_atividade)
              {
                  $tmp_icon_doc_ramo_atividade = $this->gera_icone($tmp_file_doc_ramo_atividade);
              }
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['doc_ramo_atividade'] = array(
                       'row'    => '',
               'type'    => 'documento',
               'valList' => array($sTmpValue),
               'docLink' => "<a href=\"javascript:nm_mostra_doc('7', '" . $sTmpFile . "', 'empresa_documentos')\">" . $tmp_file_doc_ramo_atividade . "</a>",
               'docIcon' => $tmp_icon_doc_ramo_atividade,
               'docReadonly' => "N",
              );
              if ('navigate_form' == $this->NM_ajax_opcao)
              {
                  $this->NM_ajax_info['fldList']['doc_ramo_atividade_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
          }
   }

          //----- sol_id
   function ajax_return_values_sol_id($bForce = false)
   {
          if ('navigate_form' == $this->NM_ajax_opcao || 'backup_line' == $this->NM_ajax_opcao || (isset($this->nmgp_refresh_fields) && in_array("sol_id", $this->nmgp_refresh_fields)) || $bForce)
          {
              $sTmpValue = NM_charset_to_utf8($this->sol_id);
              $aLookup = array();
          $aLookupOrig = $aLookup;
          $this->NM_ajax_info['fldList']['sol_id'] = array(
                       'row'    => '',
               'type'    => 'label',
               'valList' => array($sTmpValue),
               'labList' => array($this->form_format_readonly("sol_id", $this->form_encode_input($sTmpValue))),
              );
          }
   }

    function fetchUniqueUploadName($originalName, $uploadDir, $fieldName)
    {
        $originalName = trim($originalName);
        if ('' == $originalName)
        {
            return $originalName;
        }
        if (!@is_dir($uploadDir))
        {
            return $originalName;
        }
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_dir'][$fieldName] = array();
            $resDir = @opendir($uploadDir);
            if (!$resDir)
            {
                return $originalName;
            }
            while (false !== ($fileName = @readdir($resDir)))
            {
                if (@is_file($uploadDir . $fileName))
                {
                    $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_dir'][$fieldName][] = $fileName;
                }
            }
            @closedir($resDir);
        }
        if (!in_array($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_dir'][$fieldName]))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_dir'][$fieldName][] = $originalName;
            return $originalName;
        }
        else
        {
            $newName = $this->fetchFileNextName($originalName, $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_dir'][$fieldName]);
            $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['upload_dir'][$fieldName][] = $newName;
            return $newName;
        }
    } // fetchUniqueUploadName

    function fetchFileNextName($uniqueName, $uniqueList)
    {
        $aPathinfo     = pathinfo($uniqueName);
        $fileExtension = $aPathinfo['extension'];
        $fileName      = $aPathinfo['filename'];
        $foundName     = false;
        $nameIt        = 1;
        if ('' != $fileExtension)
        {
            $fileExtension = '.' . $fileExtension;
        }
        while (!$foundName)
        {
            $testName = $fileName . '(' . $nameIt . ')' . $fileExtension;
            if (in_array($testName, $uniqueList))
            {
                $nameIt++;
            }
            else
            {
                $foundName = true;
                return $testName;
            }
        }
    } // fetchFileNextName

   function ajax_add_parameters()
   {
   } // ajax_add_parameters
  function nm_proc_onload($bFormat = true)
  {
      $this->nm_guardar_campos();
      if ($bFormat) $this->nm_formatar_campos();
  }
//
//----------------------------------------------------
//-----> 
//----------------------------------------------------
//----------- 


   function temRegistros($sWhere)
   {
       if ('' == $sWhere)
       {
           return false;
       }
       $nmgp_sel_count = 'SELECT COUNT(*) AS countTest FROM ' . $this->Ini->nm_tabela . ' WHERE ' . $sWhere;
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count; 
       $rsc = $this->Db->Execute($nmgp_sel_count); 
       if ($rsc === false && !$rsc->EOF)
       {
           $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg());
           exit; 
       }
       $iTotal = $rsc->fields[0];
       $rsc->Close();
       return 0 < $iTotal;
   } // temRegistros

   function deletaRegistros($sWhere)
   {
       if ('' == $sWhere)
       {
           return false;
       }
       $nmgp_sel_count = 'DELETE FROM ' . $this->Ini->nm_tabela . ' WHERE ' . $sWhere;
       $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_sel_count; 
       $rsc = $this->Db->Execute($nmgp_sel_count); 
       $bResult = $rsc;
       $rsc->Close();
       return $bResult == true;
   } // deletaRegistros
    function handleDbErrorMessage(&$dbErrorMessage, $dbErrorCode)
    {
        if (1267 == $dbErrorCode) {
            $dbErrorMessage = $this->Ini->Nm_lang['lang_errm_db_invalid_collation'];
        }
    }


   function nm_acessa_banco() 
   { 
      global  $nm_form_submit, $teste_validade, $sc_where;
 
      $NM_val_null = array();
      $NM_val_form = array();
      $this->sc_erro_insert = "";
      $this->sc_erro_update = "";
      $this->sc_erro_delete = "";
      if (!empty($this->sc_force_zero))
      {
          foreach ($this->sc_force_zero as $i_force_zero => $sc_force_zero_field)
          {
              eval('if ($this->' . $sc_force_zero_field . ' == 0) {$this->' . $sc_force_zero_field . ' = "";}');
          }
      }
      $this->sc_force_zero = array();
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $salva_opcao = $this->nmgp_opcao; 
      if ($this->sc_evento != "novo" && $this->sc_evento != "incluir") 
      { 
          $this->sc_evento = ""; 
      } 
      if ((!isset($this->Ini->nm_bases_access) || !in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) && !$this->Ini->sc_tem_trans_banco && in_array($this->nmgp_opcao, array('excluir', 'incluir', 'alterar')))
      { 
          $this->Ini->sc_tem_trans_banco = $this->Db->BeginTrans(); 
      } 
      $NM_val_form['doc_ficha_cadastral'] = $this->doc_ficha_cadastral;
      $NM_val_form['doc_licenca_ambiental'] = $this->doc_licenca_ambiental;
      $NM_val_form['doc_solicitacao_mao_obra'] = $this->doc_solicitacao_mao_obra;
      $NM_val_form['doc_falencia'] = $this->doc_falencia;
      $NM_val_form['doc_extrato_esocial'] = $this->doc_extrato_esocial;
      $NM_val_form['doc_crf_fgts'] = $this->doc_crf_fgts;
      $NM_val_form['doc_estatuto'] = $this->doc_estatuto;
      $NM_val_form['doc_cndt'] = $this->doc_cndt;
      $NM_val_form['doc_cedula_identidade'] = $this->doc_cedula_identidade;
      $NM_val_form['doc_tributos_federais'] = $this->doc_tributos_federais;
      $NM_val_form['doc_cnpj'] = $this->doc_cnpj;
      $NM_val_form['doc_cadin'] = $this->doc_cadin;
      $NM_val_form['doc_endereco'] = $this->doc_endereco;
      $NM_val_form['doc_pgrs'] = $this->doc_pgrs;
      $NM_val_form['doc_ramo_atividade'] = $this->doc_ramo_atividade;
      $NM_val_form['sol_id'] = $this->sol_id;
      $NM_val_form['doc_ficha_cadastral_stat'] = $this->doc_ficha_cadastral_stat;
      $NM_val_form['doc_solicitacao_mao_obra_stat'] = $this->doc_solicitacao_mao_obra_stat;
      $NM_val_form['doc_extrato_esocial_stat'] = $this->doc_extrato_esocial_stat;
      $NM_val_form['doc_estatuto_stat'] = $this->doc_estatuto_stat;
      $NM_val_form['doc_cedula_identidade_stat'] = $this->doc_cedula_identidade_stat;
      $NM_val_form['doc_cnpj_stat'] = $this->doc_cnpj_stat;
      $NM_val_form['doc_endereco_stat'] = $this->doc_endereco_stat;
      $NM_val_form['doc_ramo_atividade_stat'] = $this->doc_ramo_atividade_stat;
      $NM_val_form['doc_licenca_ambiental_stat'] = $this->doc_licenca_ambiental_stat;
      $NM_val_form['doc_falencia_stat'] = $this->doc_falencia_stat;
      $NM_val_form['doc_crf_fgts_stat'] = $this->doc_crf_fgts_stat;
      $NM_val_form['doc_cndt_stat'] = $this->doc_cndt_stat;
      $NM_val_form['doc_tributos_federais_stat'] = $this->doc_tributos_federais_stat;
      $NM_val_form['doc_cadin_stat'] = $this->doc_cadin_stat;
      $NM_val_form['doc_pgrs_stat'] = $this->doc_pgrs_stat;
      if ($this->sol_id === "" || is_null($this->sol_id))  
      { 
          $this->sol_id = 0;
      } 
      if ($this->doc_ficha_cadastral_stat === "" || is_null($this->doc_ficha_cadastral_stat))  
      { 
          $this->doc_ficha_cadastral_stat = 0;
          $this->sc_force_zero[] = 'doc_ficha_cadastral_stat';
      } 
      if ($this->doc_solicitacao_mao_obra_stat === "" || is_null($this->doc_solicitacao_mao_obra_stat))  
      { 
          $this->doc_solicitacao_mao_obra_stat = 0;
          $this->sc_force_zero[] = 'doc_solicitacao_mao_obra_stat';
      } 
      if ($this->doc_extrato_esocial_stat === "" || is_null($this->doc_extrato_esocial_stat))  
      { 
          $this->doc_extrato_esocial_stat = 0;
          $this->sc_force_zero[] = 'doc_extrato_esocial_stat';
      } 
      if ($this->doc_estatuto_stat === "" || is_null($this->doc_estatuto_stat))  
      { 
          $this->doc_estatuto_stat = 0;
          $this->sc_force_zero[] = 'doc_estatuto_stat';
      } 
      if ($this->doc_cedula_identidade_stat === "" || is_null($this->doc_cedula_identidade_stat))  
      { 
          $this->doc_cedula_identidade_stat = 0;
          $this->sc_force_zero[] = 'doc_cedula_identidade_stat';
      } 
      if ($this->doc_cnpj_stat === "" || is_null($this->doc_cnpj_stat))  
      { 
          $this->doc_cnpj_stat = 0;
          $this->sc_force_zero[] = 'doc_cnpj_stat';
      } 
      if ($this->doc_endereco_stat === "" || is_null($this->doc_endereco_stat))  
      { 
          $this->doc_endereco_stat = 0;
          $this->sc_force_zero[] = 'doc_endereco_stat';
      } 
      if ($this->doc_ramo_atividade_stat === "" || is_null($this->doc_ramo_atividade_stat))  
      { 
          $this->doc_ramo_atividade_stat = 0;
          $this->sc_force_zero[] = 'doc_ramo_atividade_stat';
      } 
      if ($this->doc_licenca_ambiental_stat === "" || is_null($this->doc_licenca_ambiental_stat))  
      { 
          $this->doc_licenca_ambiental_stat = 0;
          $this->sc_force_zero[] = 'doc_licenca_ambiental_stat';
      } 
      if ($this->doc_falencia_stat === "" || is_null($this->doc_falencia_stat))  
      { 
          $this->doc_falencia_stat = 0;
          $this->sc_force_zero[] = 'doc_falencia_stat';
      } 
      if ($this->doc_crf_fgts_stat === "" || is_null($this->doc_crf_fgts_stat))  
      { 
          $this->doc_crf_fgts_stat = 0;
          $this->sc_force_zero[] = 'doc_crf_fgts_stat';
      } 
      if ($this->doc_cndt_stat === "" || is_null($this->doc_cndt_stat))  
      { 
          $this->doc_cndt_stat = 0;
          $this->sc_force_zero[] = 'doc_cndt_stat';
      } 
      if ($this->doc_tributos_federais_stat === "" || is_null($this->doc_tributos_federais_stat))  
      { 
          $this->doc_tributos_federais_stat = 0;
          $this->sc_force_zero[] = 'doc_tributos_federais_stat';
      } 
      if ($this->doc_cadin_stat === "" || is_null($this->doc_cadin_stat))  
      { 
          $this->doc_cadin_stat = 0;
          $this->sc_force_zero[] = 'doc_cadin_stat';
      } 
      if ($this->doc_pgrs_stat === "" || is_null($this->doc_pgrs_stat))  
      { 
          $this->doc_pgrs_stat = 0;
          $this->sc_force_zero[] = 'doc_pgrs_stat';
      } 
      $nm_bases_lob_geral = array_merge($this->Ini->nm_bases_oracle, $this->Ini->nm_bases_ibase, $this->Ini->nm_bases_informix, $this->Ini->nm_bases_mysql, $this->Ini->nm_bases_access, $this->Ini->nm_bases_sqlite, array('pdo_ibm'), array('pdo_sqlsrv'));
      if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir") 
      {
          $this->doc_ficha_cadastral_original_filename = $this->doc_ficha_cadastral; 
          $this->doc_ficha_cadastral_before_qstr = $this->doc_ficha_cadastral;
          $this->doc_ficha_cadastral = substr($this->Db->qstr($this->doc_ficha_cadastral), 1, -1); 
          if ($this->doc_ficha_cadastral == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_ficha_cadastral = "null"; 
              $NM_val_null[] = "doc_ficha_cadastral";
          } 
          $this->doc_solicitacao_mao_obra_original_filename = $this->doc_solicitacao_mao_obra; 
          $this->doc_solicitacao_mao_obra_before_qstr = $this->doc_solicitacao_mao_obra;
          $this->doc_solicitacao_mao_obra = substr($this->Db->qstr($this->doc_solicitacao_mao_obra), 1, -1); 
          if ($this->doc_solicitacao_mao_obra == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_solicitacao_mao_obra = "null"; 
              $NM_val_null[] = "doc_solicitacao_mao_obra";
          } 
          $this->doc_extrato_esocial_original_filename = $this->doc_extrato_esocial; 
          $this->doc_extrato_esocial_before_qstr = $this->doc_extrato_esocial;
          $this->doc_extrato_esocial = substr($this->Db->qstr($this->doc_extrato_esocial), 1, -1); 
          if ($this->doc_extrato_esocial == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_extrato_esocial = "null"; 
              $NM_val_null[] = "doc_extrato_esocial";
          } 
          $this->doc_estatuto_original_filename = $this->doc_estatuto; 
          $this->doc_estatuto_before_qstr = $this->doc_estatuto;
          $this->doc_estatuto = substr($this->Db->qstr($this->doc_estatuto), 1, -1); 
          if ($this->doc_estatuto == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_estatuto = "null"; 
              $NM_val_null[] = "doc_estatuto";
          } 
          $this->doc_cedula_identidade_original_filename = $this->doc_cedula_identidade; 
          $this->doc_cedula_identidade_before_qstr = $this->doc_cedula_identidade;
          $this->doc_cedula_identidade = substr($this->Db->qstr($this->doc_cedula_identidade), 1, -1); 
          if ($this->doc_cedula_identidade == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_cedula_identidade = "null"; 
              $NM_val_null[] = "doc_cedula_identidade";
          } 
          $this->doc_cnpj_original_filename = $this->doc_cnpj; 
          $this->doc_cnpj_before_qstr = $this->doc_cnpj;
          $this->doc_cnpj = substr($this->Db->qstr($this->doc_cnpj), 1, -1); 
          if ($this->doc_cnpj == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_cnpj = "null"; 
              $NM_val_null[] = "doc_cnpj";
          } 
          $this->doc_endereco_original_filename = $this->doc_endereco; 
          $this->doc_endereco_before_qstr = $this->doc_endereco;
          $this->doc_endereco = substr($this->Db->qstr($this->doc_endereco), 1, -1); 
          if ($this->doc_endereco == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_endereco = "null"; 
              $NM_val_null[] = "doc_endereco";
          } 
          $this->doc_ramo_atividade_original_filename = $this->doc_ramo_atividade; 
          $this->doc_ramo_atividade_before_qstr = $this->doc_ramo_atividade;
          $this->doc_ramo_atividade = substr($this->Db->qstr($this->doc_ramo_atividade), 1, -1); 
          if ($this->doc_ramo_atividade == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_ramo_atividade = "null"; 
              $NM_val_null[] = "doc_ramo_atividade";
          } 
          $this->doc_licenca_ambiental_original_filename = $this->doc_licenca_ambiental; 
          $this->doc_licenca_ambiental_before_qstr = $this->doc_licenca_ambiental;
          $this->doc_licenca_ambiental = substr($this->Db->qstr($this->doc_licenca_ambiental), 1, -1); 
          if ($this->doc_licenca_ambiental == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_licenca_ambiental = "null"; 
              $NM_val_null[] = "doc_licenca_ambiental";
          } 
          $this->doc_falencia_original_filename = $this->doc_falencia; 
          $this->doc_falencia_before_qstr = $this->doc_falencia;
          $this->doc_falencia = substr($this->Db->qstr($this->doc_falencia), 1, -1); 
          if ($this->doc_falencia == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_falencia = "null"; 
              $NM_val_null[] = "doc_falencia";
          } 
          $this->doc_crf_fgts_original_filename = $this->doc_crf_fgts; 
          $this->doc_crf_fgts_before_qstr = $this->doc_crf_fgts;
          $this->doc_crf_fgts = substr($this->Db->qstr($this->doc_crf_fgts), 1, -1); 
          if ($this->doc_crf_fgts == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_crf_fgts = "null"; 
              $NM_val_null[] = "doc_crf_fgts";
          } 
          $this->doc_cndt_original_filename = $this->doc_cndt; 
          $this->doc_cndt_before_qstr = $this->doc_cndt;
          $this->doc_cndt = substr($this->Db->qstr($this->doc_cndt), 1, -1); 
          if ($this->doc_cndt == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_cndt = "null"; 
              $NM_val_null[] = "doc_cndt";
          } 
          $this->doc_tributos_federais_original_filename = $this->doc_tributos_federais; 
          $this->doc_tributos_federais_before_qstr = $this->doc_tributos_federais;
          $this->doc_tributos_federais = substr($this->Db->qstr($this->doc_tributos_federais), 1, -1); 
          if ($this->doc_tributos_federais == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_tributos_federais = "null"; 
              $NM_val_null[] = "doc_tributos_federais";
          } 
          $this->doc_cadin_original_filename = $this->doc_cadin; 
          $this->doc_cadin_before_qstr = $this->doc_cadin;
          $this->doc_cadin = substr($this->Db->qstr($this->doc_cadin), 1, -1); 
          if ($this->doc_cadin == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_cadin = "null"; 
              $NM_val_null[] = "doc_cadin";
          } 
          $this->doc_pgrs_original_filename = $this->doc_pgrs; 
          $this->doc_pgrs_before_qstr = $this->doc_pgrs;
          $this->doc_pgrs = substr($this->Db->qstr($this->doc_pgrs), 1, -1); 
          if ($this->doc_pgrs == "" && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))  
          { 
              $this->doc_pgrs = "null"; 
              $NM_val_null[] = "doc_pgrs";
          } 
      }
      if ($this->nmgp_opcao == "alterar") 
      {
          $SC_fields_update = array(); 
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id ";
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              if ($this->NM_ajax_flag)
              {
                 empresa_documentos_mob_pack_ajax_response();
              }
              exit; 
          }  
          $bUpdateOk = true;
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_nfnd']); 
              $this->nmgp_opcao = "nada"; 
              $bUpdateOk = false;
              $this->sc_evento = 'update';
          } 
          $aUpdateOk = array();
          $bUpdateOk = $bUpdateOk && empty($aUpdateOk);
          if ($bUpdateOk)
          { 
              $rs1->Close(); 
              $aDoNotUpdate = array();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              else 
              { 
                  $comando = "UPDATE " . $this->Ini->nm_tabela . " SET ";  
              } 
              if (isset($NM_val_form['doc_ficha_cadastral_stat']) && $NM_val_form['doc_ficha_cadastral_stat'] != $this->nmgp_dados_select['doc_ficha_cadastral_stat']) 
              { 
                  $SC_fields_update[] = "doc_ficha_cadastral_stat = $this->doc_ficha_cadastral_stat"; 
              } 
              if (isset($NM_val_form['doc_solicitacao_mao_obra_stat']) && $NM_val_form['doc_solicitacao_mao_obra_stat'] != $this->nmgp_dados_select['doc_solicitacao_mao_obra_stat']) 
              { 
                  $SC_fields_update[] = "doc_solicitacao_mao_obra_stat = $this->doc_solicitacao_mao_obra_stat"; 
              } 
              if (isset($NM_val_form['doc_extrato_esocial_stat']) && $NM_val_form['doc_extrato_esocial_stat'] != $this->nmgp_dados_select['doc_extrato_esocial_stat']) 
              { 
                  $SC_fields_update[] = "doc_extrato_esocial_stat = $this->doc_extrato_esocial_stat"; 
              } 
              if (isset($NM_val_form['doc_estatuto_stat']) && $NM_val_form['doc_estatuto_stat'] != $this->nmgp_dados_select['doc_estatuto_stat']) 
              { 
                  $SC_fields_update[] = "doc_estatuto_stat = $this->doc_estatuto_stat"; 
              } 
              if (isset($NM_val_form['doc_cedula_identidade_stat']) && $NM_val_form['doc_cedula_identidade_stat'] != $this->nmgp_dados_select['doc_cedula_identidade_stat']) 
              { 
                  $SC_fields_update[] = "doc_cedula_identidade_stat = $this->doc_cedula_identidade_stat"; 
              } 
              if (isset($NM_val_form['doc_cnpj_stat']) && $NM_val_form['doc_cnpj_stat'] != $this->nmgp_dados_select['doc_cnpj_stat']) 
              { 
                  $SC_fields_update[] = "doc_cnpj_stat = $this->doc_cnpj_stat"; 
              } 
              if (isset($NM_val_form['doc_endereco_stat']) && $NM_val_form['doc_endereco_stat'] != $this->nmgp_dados_select['doc_endereco_stat']) 
              { 
                  $SC_fields_update[] = "doc_endereco_stat = $this->doc_endereco_stat"; 
              } 
              if (isset($NM_val_form['doc_ramo_atividade_stat']) && $NM_val_form['doc_ramo_atividade_stat'] != $this->nmgp_dados_select['doc_ramo_atividade_stat']) 
              { 
                  $SC_fields_update[] = "doc_ramo_atividade_stat = $this->doc_ramo_atividade_stat"; 
              } 
              if (isset($NM_val_form['doc_licenca_ambiental_stat']) && $NM_val_form['doc_licenca_ambiental_stat'] != $this->nmgp_dados_select['doc_licenca_ambiental_stat']) 
              { 
                  $SC_fields_update[] = "doc_licenca_ambiental_stat = $this->doc_licenca_ambiental_stat"; 
              } 
              if (isset($NM_val_form['doc_falencia_stat']) && $NM_val_form['doc_falencia_stat'] != $this->nmgp_dados_select['doc_falencia_stat']) 
              { 
                  $SC_fields_update[] = "doc_falencia_stat = $this->doc_falencia_stat"; 
              } 
              if (isset($NM_val_form['doc_crf_fgts_stat']) && $NM_val_form['doc_crf_fgts_stat'] != $this->nmgp_dados_select['doc_crf_fgts_stat']) 
              { 
                  $SC_fields_update[] = "doc_crf_fgts_stat = $this->doc_crf_fgts_stat"; 
              } 
              if (isset($NM_val_form['doc_cndt_stat']) && $NM_val_form['doc_cndt_stat'] != $this->nmgp_dados_select['doc_cndt_stat']) 
              { 
                  $SC_fields_update[] = "doc_cndt_stat = $this->doc_cndt_stat"; 
              } 
              if (isset($NM_val_form['doc_tributos_federais_stat']) && $NM_val_form['doc_tributos_federais_stat'] != $this->nmgp_dados_select['doc_tributos_federais_stat']) 
              { 
                  $SC_fields_update[] = "doc_tributos_federais_stat = $this->doc_tributos_federais_stat"; 
              } 
              if (isset($NM_val_form['doc_cadin_stat']) && $NM_val_form['doc_cadin_stat'] != $this->nmgp_dados_select['doc_cadin_stat']) 
              { 
                  $SC_fields_update[] = "doc_cadin_stat = $this->doc_cadin_stat"; 
              } 
              if (isset($NM_val_form['doc_pgrs_stat']) && $NM_val_form['doc_pgrs_stat'] != $this->nmgp_dados_select['doc_pgrs_stat']) 
              { 
                  $SC_fields_update[] = "doc_pgrs_stat = $this->doc_pgrs_stat"; 
              } 
              $temp_cmd_sql = "";
              if ($this->doc_ficha_cadastral_limpa == "S")
              {
                  if ($this->doc_ficha_cadastral != "null")
                  {
                      $this->doc_ficha_cadastral = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_ficha_cadastral = '" . $this->doc_ficha_cadastral . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_ficha_cadastral = '" . $this->doc_ficha_cadastral . "'";
                  }
                  $this->doc_ficha_cadastral = "";
              }
              else
              {
                  if ($this->doc_ficha_cadastral != "none" && $this->doc_ficha_cadastral != "")
                  {
                      $NM_conteudo =  $this->doc_ficha_cadastral;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_ficha_cadastral = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_ficha_cadastral = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_ficha_cadastral";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_solicitacao_mao_obra_limpa == "S")
              {
                  if ($this->doc_solicitacao_mao_obra != "null")
                  {
                      $this->doc_solicitacao_mao_obra = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_solicitacao_mao_obra = '" . $this->doc_solicitacao_mao_obra . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_solicitacao_mao_obra = '" . $this->doc_solicitacao_mao_obra . "'";
                  }
                  $this->doc_solicitacao_mao_obra = "";
              }
              else
              {
                  if ($this->doc_solicitacao_mao_obra != "none" && $this->doc_solicitacao_mao_obra != "")
                  {
                      $NM_conteudo =  $this->doc_solicitacao_mao_obra;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_solicitacao_mao_obra = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_solicitacao_mao_obra = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_solicitacao_mao_obra";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_extrato_esocial_limpa == "S")
              {
                  if ($this->doc_extrato_esocial != "null")
                  {
                      $this->doc_extrato_esocial = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_extrato_esocial = '" . $this->doc_extrato_esocial . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_extrato_esocial = '" . $this->doc_extrato_esocial . "'";
                  }
                  $this->doc_extrato_esocial = "";
              }
              else
              {
                  if ($this->doc_extrato_esocial != "none" && $this->doc_extrato_esocial != "")
                  {
                      $NM_conteudo =  $this->doc_extrato_esocial;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_extrato_esocial = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_extrato_esocial = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_extrato_esocial";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_estatuto_limpa == "S")
              {
                  if ($this->doc_estatuto != "null")
                  {
                      $this->doc_estatuto = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_estatuto = '" . $this->doc_estatuto . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_estatuto = '" . $this->doc_estatuto . "'";
                  }
                  $this->doc_estatuto = "";
              }
              else
              {
                  if ($this->doc_estatuto != "none" && $this->doc_estatuto != "")
                  {
                      $NM_conteudo =  $this->doc_estatuto;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_estatuto = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_estatuto = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_estatuto";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_cedula_identidade_limpa == "S")
              {
                  if ($this->doc_cedula_identidade != "null")
                  {
                      $this->doc_cedula_identidade = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_cedula_identidade = '" . $this->doc_cedula_identidade . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_cedula_identidade = '" . $this->doc_cedula_identidade . "'";
                  }
                  $this->doc_cedula_identidade = "";
              }
              else
              {
                  if ($this->doc_cedula_identidade != "none" && $this->doc_cedula_identidade != "")
                  {
                      $NM_conteudo =  $this->doc_cedula_identidade;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_cedula_identidade = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_cedula_identidade = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_cedula_identidade";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_cnpj_limpa == "S")
              {
                  if ($this->doc_cnpj != "null")
                  {
                      $this->doc_cnpj = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_cnpj = '" . $this->doc_cnpj . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_cnpj = '" . $this->doc_cnpj . "'";
                  }
                  $this->doc_cnpj = "";
              }
              else
              {
                  if ($this->doc_cnpj != "none" && $this->doc_cnpj != "")
                  {
                      $NM_conteudo =  $this->doc_cnpj;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_cnpj = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_cnpj = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_cnpj";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_endereco_limpa == "S")
              {
                  if ($this->doc_endereco != "null")
                  {
                      $this->doc_endereco = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_endereco = '" . $this->doc_endereco . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_endereco = '" . $this->doc_endereco . "'";
                  }
                  $this->doc_endereco = "";
              }
              else
              {
                  if ($this->doc_endereco != "none" && $this->doc_endereco != "")
                  {
                      $NM_conteudo =  $this->doc_endereco;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_endereco = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_endereco = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_endereco";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_ramo_atividade_limpa == "S")
              {
                  if ($this->doc_ramo_atividade != "null")
                  {
                      $this->doc_ramo_atividade = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_ramo_atividade = '" . $this->doc_ramo_atividade . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_ramo_atividade = '" . $this->doc_ramo_atividade . "'";
                  }
                  $this->doc_ramo_atividade = "";
              }
              else
              {
                  if ($this->doc_ramo_atividade != "none" && $this->doc_ramo_atividade != "")
                  {
                      $NM_conteudo =  $this->doc_ramo_atividade;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_ramo_atividade = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_ramo_atividade = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_ramo_atividade";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_licenca_ambiental_limpa == "S")
              {
                  if ($this->doc_licenca_ambiental != "null")
                  {
                      $this->doc_licenca_ambiental = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_licenca_ambiental = '" . $this->doc_licenca_ambiental . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_licenca_ambiental = '" . $this->doc_licenca_ambiental . "'";
                  }
                  $this->doc_licenca_ambiental = "";
              }
              else
              {
                  if ($this->doc_licenca_ambiental != "none" && $this->doc_licenca_ambiental != "")
                  {
                      $NM_conteudo =  $this->doc_licenca_ambiental;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_licenca_ambiental = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_licenca_ambiental = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_licenca_ambiental";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_falencia_limpa == "S")
              {
                  if ($this->doc_falencia != "null")
                  {
                      $this->doc_falencia = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_falencia = '" . $this->doc_falencia . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_falencia = '" . $this->doc_falencia . "'";
                  }
                  $this->doc_falencia = "";
              }
              else
              {
                  if ($this->doc_falencia != "none" && $this->doc_falencia != "")
                  {
                      $NM_conteudo =  $this->doc_falencia;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_falencia = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_falencia = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_falencia";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_crf_fgts_limpa == "S")
              {
                  if ($this->doc_crf_fgts != "null")
                  {
                      $this->doc_crf_fgts = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_crf_fgts = '" . $this->doc_crf_fgts . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_crf_fgts = '" . $this->doc_crf_fgts . "'";
                  }
                  $this->doc_crf_fgts = "";
              }
              else
              {
                  if ($this->doc_crf_fgts != "none" && $this->doc_crf_fgts != "")
                  {
                      $NM_conteudo =  $this->doc_crf_fgts;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_crf_fgts = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_crf_fgts = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_crf_fgts";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_cndt_limpa == "S")
              {
                  if ($this->doc_cndt != "null")
                  {
                      $this->doc_cndt = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_cndt = '" . $this->doc_cndt . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_cndt = '" . $this->doc_cndt . "'";
                  }
                  $this->doc_cndt = "";
              }
              else
              {
                  if ($this->doc_cndt != "none" && $this->doc_cndt != "")
                  {
                      $NM_conteudo =  $this->doc_cndt;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_cndt = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_cndt = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_cndt";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_tributos_federais_limpa == "S")
              {
                  if ($this->doc_tributos_federais != "null")
                  {
                      $this->doc_tributos_federais = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_tributos_federais = '" . $this->doc_tributos_federais . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_tributos_federais = '" . $this->doc_tributos_federais . "'";
                  }
                  $this->doc_tributos_federais = "";
              }
              else
              {
                  if ($this->doc_tributos_federais != "none" && $this->doc_tributos_federais != "")
                  {
                      $NM_conteudo =  $this->doc_tributos_federais;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_tributos_federais = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_tributos_federais = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_tributos_federais";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_cadin_limpa == "S")
              {
                  if ($this->doc_cadin != "null")
                  {
                      $this->doc_cadin = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_cadin = '" . $this->doc_cadin . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_cadin = '" . $this->doc_cadin . "'";
                  }
                  $this->doc_cadin = "";
              }
              else
              {
                  if ($this->doc_cadin != "none" && $this->doc_cadin != "")
                  {
                      $NM_conteudo =  $this->doc_cadin;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_cadin = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_cadin = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_cadin";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $temp_cmd_sql = "";
              if ($this->doc_pgrs_limpa == "S")
              {
                  if ($this->doc_pgrs != "null")
                  {
                      $this->doc_pgrs = '';
                  }
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                  {
                      $temp_cmd_sql = "doc_pgrs = '" . $this->doc_pgrs . "'";
                  }
                  else
                  {
                      $temp_cmd_sql = "doc_pgrs = '" . $this->doc_pgrs . "'";
                  }
                  $this->doc_pgrs = "";
              }
              else
              {
                  if ($this->doc_pgrs != "none" && $this->doc_pgrs != "")
                  {
                      $NM_conteudo =  $this->doc_pgrs;
                      if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
                      {
                      $temp_cmd_sql .= " doc_pgrs = '$NM_conteudo'";
                      }
                      else
                      {
                          $temp_cmd_sql .= " doc_pgrs = '$NM_conteudo'";
                      }
                  }
                  else
                  {
                      $aDoNotUpdate[] = "doc_pgrs";
                  }
              }
              if (!empty($temp_cmd_sql))
              {
                  $SC_fields_update[] = $temp_cmd_sql;
              }
              $comando .= implode(",", $SC_fields_update);  
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $comando .= " WHERE sol_id = $this->sol_id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $comando .= " WHERE sol_id = $this->sol_id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando .= " WHERE sol_id = $this->sol_id ";  
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando .= " WHERE sol_id = $this->sol_id ";  
              }  
              else  
              {
                  $comando .= " WHERE sol_id = $this->sol_id ";  
              }  
              $comando = str_replace("N'null'", "null", $comando) ; 
              $comando = str_replace("'null'", "null", $comando) ; 
              $comando = str_replace("#null#", "null", $comando) ; 
              $comando = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $comando) ; 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                $comando = str_replace("EXTEND('', YEAR TO FRACTION)", "null", $comando) ; 
                $comando = str_replace("EXTEND(null, YEAR TO FRACTION)", "null", $comando) ; 
                $comando = str_replace("EXTEND('', YEAR TO DAY)", "null", $comando) ; 
                $comando = str_replace("EXTEND(null, YEAR TO DAY)", "null", $comando) ; 
              }  
              $useUpdateProcedure = false;
              if (!empty($SC_fields_update) || $useUpdateProcedure)
              { 
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
                  $rs = $this->Db->Execute($comando);  
                  if ($rs === false) 
                  { 
                      if (FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "MAIL SENT") && FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "WARNING"))
                      {
                          $dbErrorMessage = $this->Db->ErrorMsg();
                          $dbErrorCode = $this->Db->ErrorNo();
                          $this->handleDbErrorMessage($dbErrorMessage, $dbErrorCode);
                          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_updt'], $dbErrorMessage, true);
                          if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler']) 
                          { 
                              $this->sc_erro_update = $dbErrorMessage;
                              $this->NM_rollback_db(); 
                              if ($this->NM_ajax_flag)
                              {
                                  empresa_documentos_mob_pack_ajax_response();
                              }
                              exit;  
                          }   
                      }   
                  }   
              }   
              $this->doc_ficha_cadastral = $this->doc_ficha_cadastral_before_qstr;
              $this->doc_solicitacao_mao_obra = $this->doc_solicitacao_mao_obra_before_qstr;
              $this->doc_extrato_esocial = $this->doc_extrato_esocial_before_qstr;
              $this->doc_estatuto = $this->doc_estatuto_before_qstr;
              $this->doc_cedula_identidade = $this->doc_cedula_identidade_before_qstr;
              $this->doc_cnpj = $this->doc_cnpj_before_qstr;
              $this->doc_endereco = $this->doc_endereco_before_qstr;
              $this->doc_ramo_atividade = $this->doc_ramo_atividade_before_qstr;
              $this->doc_licenca_ambiental = $this->doc_licenca_ambiental_before_qstr;
              $this->doc_falencia = $this->doc_falencia_before_qstr;
              $this->doc_crf_fgts = $this->doc_crf_fgts_before_qstr;
              $this->doc_cndt = $this->doc_cndt_before_qstr;
              $this->doc_tributos_federais = $this->doc_tributos_federais_before_qstr;
              $this->doc_cadin = $this->doc_cadin_before_qstr;
              $this->doc_pgrs = $this->doc_pgrs_before_qstr;
              if (in_array(strtolower($this->Ini->nm_tpbanco), $nm_bases_lob_geral))
              { 
              }   
              if ($this->doc_ficha_cadastral_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_ficha_cadastral_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_solicitacao_mao_obra_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_solicitacao_mao_obra_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_extrato_esocial_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_extrato_esocial_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_estatuto_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_estatuto_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_cedula_identidade_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_cedula_identidade_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_cnpj_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_cnpj_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_endereco_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_endereco_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_ramo_atividade_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_ramo_atividade_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_licenca_ambiental_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_licenca_ambiental_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_falencia_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_falencia_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_crf_fgts_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_crf_fgts_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_cndt_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_cndt_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_tributos_federais_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_tributos_federais_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_cadin_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_cadin_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              if ($this->doc_pgrs_limpa == "S")
              {
                  $this->NM_ajax_info['fldList']['doc_pgrs_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }
              $this->sc_evento = "update"; 
              $this->nmgp_opcao = "igual"; 
              $this->nm_flag_iframe = true;
              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['db_changed'] = true;
              if ($this->NM_ajax_flag) {
                  $this->NM_ajax_info['clearUpload'] = 'S';
                  $this->NM_ajax_info['fldList']['doc_ficha_cadastral_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_solicitacao_mao_obra_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_extrato_esocial_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_estatuto_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_cedula_identidade_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_cnpj_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_endereco_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_ramo_atividade_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_licenca_ambiental_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_falencia_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_crf_fgts_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_cndt_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_tributos_federais_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_cadin_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
                  $this->NM_ajax_info['fldList']['doc_pgrs_salva'] = array(
                      'row'     => '',
                      'type'    => 'text',
                      'valList' => array(''),
                  );
              }


              if     (isset($NM_val_form) && isset($NM_val_form['sol_id'])) { $this->sol_id = $NM_val_form['sol_id']; }
              elseif (isset($this->sol_id)) { $this->nm_limpa_alfa($this->sol_id); }

              $this->nm_formatar_campos();
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
              }

              $bChange_doc_ficha_cadastral = false;
              if (isset($this->doc_ficha_cadastral_original_filename) && '' != $this->doc_ficha_cadastral_original_filename && $this->doc_ficha_cadastral_original_filename != $this->doc_ficha_cadastral)
              {
                  $sTmpOrig_doc_ficha_cadastral = $this->doc_ficha_cadastral;
                  $this->doc_ficha_cadastral    = $this->doc_ficha_cadastral_original_filename;
                  $bChange_doc_ficha_cadastral  = true;
              }

              $bChange_doc_licenca_ambiental = false;
              if (isset($this->doc_licenca_ambiental_original_filename) && '' != $this->doc_licenca_ambiental_original_filename && $this->doc_licenca_ambiental_original_filename != $this->doc_licenca_ambiental)
              {
                  $sTmpOrig_doc_licenca_ambiental = $this->doc_licenca_ambiental;
                  $this->doc_licenca_ambiental    = $this->doc_licenca_ambiental_original_filename;
                  $bChange_doc_licenca_ambiental  = true;
              }

              $bChange_doc_solicitacao_mao_obra = false;
              if (isset($this->doc_solicitacao_mao_obra_original_filename) && '' != $this->doc_solicitacao_mao_obra_original_filename && $this->doc_solicitacao_mao_obra_original_filename != $this->doc_solicitacao_mao_obra)
              {
                  $sTmpOrig_doc_solicitacao_mao_obra = $this->doc_solicitacao_mao_obra;
                  $this->doc_solicitacao_mao_obra    = $this->doc_solicitacao_mao_obra_original_filename;
                  $bChange_doc_solicitacao_mao_obra  = true;
              }

              $bChange_doc_falencia = false;
              if (isset($this->doc_falencia_original_filename) && '' != $this->doc_falencia_original_filename && $this->doc_falencia_original_filename != $this->doc_falencia)
              {
                  $sTmpOrig_doc_falencia = $this->doc_falencia;
                  $this->doc_falencia    = $this->doc_falencia_original_filename;
                  $bChange_doc_falencia  = true;
              }

              $bChange_doc_extrato_esocial = false;
              if (isset($this->doc_extrato_esocial_original_filename) && '' != $this->doc_extrato_esocial_original_filename && $this->doc_extrato_esocial_original_filename != $this->doc_extrato_esocial)
              {
                  $sTmpOrig_doc_extrato_esocial = $this->doc_extrato_esocial;
                  $this->doc_extrato_esocial    = $this->doc_extrato_esocial_original_filename;
                  $bChange_doc_extrato_esocial  = true;
              }

              $bChange_doc_crf_fgts = false;
              if (isset($this->doc_crf_fgts_original_filename) && '' != $this->doc_crf_fgts_original_filename && $this->doc_crf_fgts_original_filename != $this->doc_crf_fgts)
              {
                  $sTmpOrig_doc_crf_fgts = $this->doc_crf_fgts;
                  $this->doc_crf_fgts    = $this->doc_crf_fgts_original_filename;
                  $bChange_doc_crf_fgts  = true;
              }

              $bChange_doc_estatuto = false;
              if (isset($this->doc_estatuto_original_filename) && '' != $this->doc_estatuto_original_filename && $this->doc_estatuto_original_filename != $this->doc_estatuto)
              {
                  $sTmpOrig_doc_estatuto = $this->doc_estatuto;
                  $this->doc_estatuto    = $this->doc_estatuto_original_filename;
                  $bChange_doc_estatuto  = true;
              }

              $bChange_doc_cndt = false;
              if (isset($this->doc_cndt_original_filename) && '' != $this->doc_cndt_original_filename && $this->doc_cndt_original_filename != $this->doc_cndt)
              {
                  $sTmpOrig_doc_cndt = $this->doc_cndt;
                  $this->doc_cndt    = $this->doc_cndt_original_filename;
                  $bChange_doc_cndt  = true;
              }

              $bChange_doc_cedula_identidade = false;
              if (isset($this->doc_cedula_identidade_original_filename) && '' != $this->doc_cedula_identidade_original_filename && $this->doc_cedula_identidade_original_filename != $this->doc_cedula_identidade)
              {
                  $sTmpOrig_doc_cedula_identidade = $this->doc_cedula_identidade;
                  $this->doc_cedula_identidade    = $this->doc_cedula_identidade_original_filename;
                  $bChange_doc_cedula_identidade  = true;
              }

              $bChange_doc_tributos_federais = false;
              if (isset($this->doc_tributos_federais_original_filename) && '' != $this->doc_tributos_federais_original_filename && $this->doc_tributos_federais_original_filename != $this->doc_tributos_federais)
              {
                  $sTmpOrig_doc_tributos_federais = $this->doc_tributos_federais;
                  $this->doc_tributos_federais    = $this->doc_tributos_federais_original_filename;
                  $bChange_doc_tributos_federais  = true;
              }

              $bChange_doc_cnpj = false;
              if (isset($this->doc_cnpj_original_filename) && '' != $this->doc_cnpj_original_filename && $this->doc_cnpj_original_filename != $this->doc_cnpj)
              {
                  $sTmpOrig_doc_cnpj = $this->doc_cnpj;
                  $this->doc_cnpj    = $this->doc_cnpj_original_filename;
                  $bChange_doc_cnpj  = true;
              }

              $bChange_doc_cadin = false;
              if (isset($this->doc_cadin_original_filename) && '' != $this->doc_cadin_original_filename && $this->doc_cadin_original_filename != $this->doc_cadin)
              {
                  $sTmpOrig_doc_cadin = $this->doc_cadin;
                  $this->doc_cadin    = $this->doc_cadin_original_filename;
                  $bChange_doc_cadin  = true;
              }

              $bChange_doc_endereco = false;
              if (isset($this->doc_endereco_original_filename) && '' != $this->doc_endereco_original_filename && $this->doc_endereco_original_filename != $this->doc_endereco)
              {
                  $sTmpOrig_doc_endereco = $this->doc_endereco;
                  $this->doc_endereco    = $this->doc_endereco_original_filename;
                  $bChange_doc_endereco  = true;
              }

              $bChange_doc_pgrs = false;
              if (isset($this->doc_pgrs_original_filename) && '' != $this->doc_pgrs_original_filename && $this->doc_pgrs_original_filename != $this->doc_pgrs)
              {
                  $sTmpOrig_doc_pgrs = $this->doc_pgrs;
                  $this->doc_pgrs    = $this->doc_pgrs_original_filename;
                  $bChange_doc_pgrs  = true;
              }

              $bChange_doc_ramo_atividade = false;
              if (isset($this->doc_ramo_atividade_original_filename) && '' != $this->doc_ramo_atividade_original_filename && $this->doc_ramo_atividade_original_filename != $this->doc_ramo_atividade)
              {
                  $sTmpOrig_doc_ramo_atividade = $this->doc_ramo_atividade;
                  $this->doc_ramo_atividade    = $this->doc_ramo_atividade_original_filename;
                  $bChange_doc_ramo_atividade  = true;
              }

              $aOldRefresh               = $this->nmgp_refresh_fields;
              $this->nmgp_refresh_fields = array_diff(array('doc_ficha_cadastral', 'doc_licenca_ambiental', 'doc_solicitacao_mao_obra', 'doc_falencia', 'doc_extrato_esocial', 'doc_crf_fgts', 'doc_estatuto', 'doc_cndt', 'doc_cedula_identidade', 'doc_tributos_federais', 'doc_cnpj', 'doc_cadin', 'doc_endereco', 'doc_pgrs', 'doc_ramo_atividade'), $aDoNotUpdate);
              $this->ajax_return_values();
              $this->nmgp_refresh_fields = $aOldRefresh;

              if ($bChange_doc_ficha_cadastral)
              {
                  $this->doc_ficha_cadastral                   = $sTmpOrig_doc_ficha_cadastral;
                  $this->doc_ficha_cadastral_original_filename = '';
              }

              if ($bChange_doc_licenca_ambiental)
              {
                  $this->doc_licenca_ambiental                   = $sTmpOrig_doc_licenca_ambiental;
                  $this->doc_licenca_ambiental_original_filename = '';
              }

              if ($bChange_doc_solicitacao_mao_obra)
              {
                  $this->doc_solicitacao_mao_obra                   = $sTmpOrig_doc_solicitacao_mao_obra;
                  $this->doc_solicitacao_mao_obra_original_filename = '';
              }

              if ($bChange_doc_falencia)
              {
                  $this->doc_falencia                   = $sTmpOrig_doc_falencia;
                  $this->doc_falencia_original_filename = '';
              }

              if ($bChange_doc_extrato_esocial)
              {
                  $this->doc_extrato_esocial                   = $sTmpOrig_doc_extrato_esocial;
                  $this->doc_extrato_esocial_original_filename = '';
              }

              if ($bChange_doc_crf_fgts)
              {
                  $this->doc_crf_fgts                   = $sTmpOrig_doc_crf_fgts;
                  $this->doc_crf_fgts_original_filename = '';
              }

              if ($bChange_doc_estatuto)
              {
                  $this->doc_estatuto                   = $sTmpOrig_doc_estatuto;
                  $this->doc_estatuto_original_filename = '';
              }

              if ($bChange_doc_cndt)
              {
                  $this->doc_cndt                   = $sTmpOrig_doc_cndt;
                  $this->doc_cndt_original_filename = '';
              }

              if ($bChange_doc_cedula_identidade)
              {
                  $this->doc_cedula_identidade                   = $sTmpOrig_doc_cedula_identidade;
                  $this->doc_cedula_identidade_original_filename = '';
              }

              if ($bChange_doc_tributos_federais)
              {
                  $this->doc_tributos_federais                   = $sTmpOrig_doc_tributos_federais;
                  $this->doc_tributos_federais_original_filename = '';
              }

              if ($bChange_doc_cnpj)
              {
                  $this->doc_cnpj                   = $sTmpOrig_doc_cnpj;
                  $this->doc_cnpj_original_filename = '';
              }

              if ($bChange_doc_cadin)
              {
                  $this->doc_cadin                   = $sTmpOrig_doc_cadin;
                  $this->doc_cadin_original_filename = '';
              }

              if ($bChange_doc_endereco)
              {
                  $this->doc_endereco                   = $sTmpOrig_doc_endereco;
                  $this->doc_endereco_original_filename = '';
              }

              if ($bChange_doc_pgrs)
              {
                  $this->doc_pgrs                   = $sTmpOrig_doc_pgrs;
                  $this->doc_pgrs_original_filename = '';
              }

              if ($bChange_doc_ramo_atividade)
              {
                  $this->doc_ramo_atividade                   = $sTmpOrig_doc_ramo_atividade;
                  $this->doc_ramo_atividade_original_filename = '';
              }

              $this->nm_tira_formatacao();
          }  
      }  
      if ($this->nmgp_opcao == "incluir") 
      { 
          $NM_cmp_auto = "";
          $NM_seq_auto = "";
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
          $bInsertOk = true;
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              exit; 
          }  
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 0) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_pkey']); 
              $this->nmgp_opcao = "nada"; 
              $GLOBALS["erro_incl"] = 1; 
              $bInsertOk = false;
              $this->sc_evento = 'insert';
          } 
          $rs1->Close(); 
          $aInsertOk = array(); 
          $bInsertOk = $bInsertOk && empty($aInsertOk);
          if (!isset($_POST['nmgp_ins_valid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['insert_validation'] != $_POST['nmgp_ins_valid'])
          {
              $bInsertOk = false;
              $this->Erro->mensagem(__FILE__, __LINE__, 'security', $this->Ini->Nm_lang['lang_errm_inst_vald']);
              if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
              {
                  $this->nmgp_opcao = 'refresh_insert';
                  if ($this->NM_ajax_flag)
                  {
                      empresa_documentos_mob_pack_ajax_response();
                      exit;
                  }
              }
          }
          if ($bInsertOk)
          { 
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_ficha_cadastral_scfile_name, $dir_file, "doc_ficha_cadastral");
              if (trim($this->doc_ficha_cadastral_scfile_name) != $_test_file)
              {
                  $this->doc_ficha_cadastral_scfile_name = $_test_file;
                  $this->doc_ficha_cadastral = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_licenca_ambiental_scfile_name, $dir_file, "doc_licenca_ambiental");
              if (trim($this->doc_licenca_ambiental_scfile_name) != $_test_file)
              {
                  $this->doc_licenca_ambiental_scfile_name = $_test_file;
                  $this->doc_licenca_ambiental = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_solicitacao_mao_obra_scfile_name, $dir_file, "doc_solicitacao_mao_obra");
              if (trim($this->doc_solicitacao_mao_obra_scfile_name) != $_test_file)
              {
                  $this->doc_solicitacao_mao_obra_scfile_name = $_test_file;
                  $this->doc_solicitacao_mao_obra = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_falencia_scfile_name, $dir_file, "doc_falencia");
              if (trim($this->doc_falencia_scfile_name) != $_test_file)
              {
                  $this->doc_falencia_scfile_name = $_test_file;
                  $this->doc_falencia = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_extrato_esocial_scfile_name, $dir_file, "doc_extrato_esocial");
              if (trim($this->doc_extrato_esocial_scfile_name) != $_test_file)
              {
                  $this->doc_extrato_esocial_scfile_name = $_test_file;
                  $this->doc_extrato_esocial = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_crf_fgts_scfile_name, $dir_file, "doc_crf_fgts");
              if (trim($this->doc_crf_fgts_scfile_name) != $_test_file)
              {
                  $this->doc_crf_fgts_scfile_name = $_test_file;
                  $this->doc_crf_fgts = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_estatuto_scfile_name, $dir_file, "doc_estatuto");
              if (trim($this->doc_estatuto_scfile_name) != $_test_file)
              {
                  $this->doc_estatuto_scfile_name = $_test_file;
                  $this->doc_estatuto = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_cndt_scfile_name, $dir_file, "doc_cndt");
              if (trim($this->doc_cndt_scfile_name) != $_test_file)
              {
                  $this->doc_cndt_scfile_name = $_test_file;
                  $this->doc_cndt = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_cedula_identidade_scfile_name, $dir_file, "doc_cedula_identidade");
              if (trim($this->doc_cedula_identidade_scfile_name) != $_test_file)
              {
                  $this->doc_cedula_identidade_scfile_name = $_test_file;
                  $this->doc_cedula_identidade = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_tributos_federais_scfile_name, $dir_file, "doc_tributos_federais");
              if (trim($this->doc_tributos_federais_scfile_name) != $_test_file)
              {
                  $this->doc_tributos_federais_scfile_name = $_test_file;
                  $this->doc_tributos_federais = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_cnpj_scfile_name, $dir_file, "doc_cnpj");
              if (trim($this->doc_cnpj_scfile_name) != $_test_file)
              {
                  $this->doc_cnpj_scfile_name = $_test_file;
                  $this->doc_cnpj = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_cadin_scfile_name, $dir_file, "doc_cadin");
              if (trim($this->doc_cadin_scfile_name) != $_test_file)
              {
                  $this->doc_cadin_scfile_name = $_test_file;
                  $this->doc_cadin = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_endereco_scfile_name, $dir_file, "doc_endereco");
              if (trim($this->doc_endereco_scfile_name) != $_test_file)
              {
                  $this->doc_endereco_scfile_name = $_test_file;
                  $this->doc_endereco = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_pgrs_scfile_name, $dir_file, "doc_pgrs");
              if (trim($this->doc_pgrs_scfile_name) != $_test_file)
              {
                  $this->doc_pgrs_scfile_name = $_test_file;
                  $this->doc_pgrs = $_test_file;
              }
              $dir_file = $this->Ini->path_doc . "" . "/"; 
              $_test_file = $this->fetchUniqueUploadName($this->doc_ramo_atividade_scfile_name, $dir_file, "doc_ramo_atividade");
              if (trim($this->doc_ramo_atividade_scfile_name) != $_test_file)
              {
                  $this->doc_ramo_atividade_scfile_name = $_test_file;
                  $this->doc_ramo_atividade = $_test_file;
              }
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES ($this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES (" . $NM_seq_auto . "$this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
              { 
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES (" . $NM_seq_auto . "$this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES (" . $NM_seq_auto . "$this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES (" . $NM_seq_auto . "$this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES (" . $NM_seq_auto . "$this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sqlite))
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES (" . $NM_seq_auto . "$this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              elseif ($this->Ini->nm_tpbanco == 'pdo_ibm')
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES (" . $NM_seq_auto . "$this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              else
              {
                  $comando = "INSERT INTO " . $this->Ini->nm_tabela . " (" . $NM_cmp_auto . "sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat) VALUES (" . $NM_seq_auto . "$this->sol_id, '$this->doc_ficha_cadastral', $this->doc_ficha_cadastral_stat, '$this->doc_solicitacao_mao_obra', $this->doc_solicitacao_mao_obra_stat, '$this->doc_extrato_esocial', $this->doc_extrato_esocial_stat, '$this->doc_estatuto', $this->doc_estatuto_stat, '$this->doc_cedula_identidade', $this->doc_cedula_identidade_stat, '$this->doc_cnpj', $this->doc_cnpj_stat, '$this->doc_endereco', $this->doc_endereco_stat, '$this->doc_ramo_atividade', $this->doc_ramo_atividade_stat, '$this->doc_licenca_ambiental', $this->doc_licenca_ambiental_stat, '$this->doc_falencia', $this->doc_falencia_stat, '$this->doc_crf_fgts', $this->doc_crf_fgts_stat, '$this->doc_cndt', $this->doc_cndt_stat, '$this->doc_tributos_federais', $this->doc_tributos_federais_stat, '$this->doc_cadin', $this->doc_cadin_stat, '$this->doc_pgrs', $this->doc_pgrs_stat)"; 
              }
              $comando = str_replace("N'null'", "null", $comando) ; 
              $comando = str_replace("'null'", "null", $comando) ; 
              $comando = str_replace("#null#", "null", $comando) ; 
              $comando = str_replace($this->Ini->date_delim . "null" . $this->Ini->date_delim1, "null", $comando) ; 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                $comando = str_replace("EXTEND('', YEAR TO FRACTION)", "null", $comando) ; 
                $comando = str_replace("EXTEND(null, YEAR TO FRACTION)", "null", $comando) ; 
                $comando = str_replace("EXTEND('', YEAR TO DAY)", "null", $comando) ; 
                $comando = str_replace("EXTEND(null, YEAR TO DAY)", "null", $comando) ; 
              }  
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $comando; 
              $rs = $this->Db->Execute($comando); 
              if ($rs === false)  
              { 
                  if (FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "MAIL SENT") && FALSE === strpos(strtoupper($this->Db->ErrorMsg()), "WARNING"))
                  {
                      $dbErrorMessage = $this->Db->ErrorMsg();
                      $dbErrorCode = $this->Db->ErrorNo();
                      $this->handleDbErrorMessage($dbErrorMessage, $dbErrorCode);
                      $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_inst'], $dbErrorMessage, true);
                      if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler'])
                      { 
                          $this->sc_erro_insert = $dbErrorMessage;
                          $this->nmgp_opcao     = 'refresh_insert';
                          $this->NM_rollback_db(); 
                          if ($this->NM_ajax_flag)
                          {
                              empresa_documentos_mob_pack_ajax_response();
                              exit; 
                          }
                      }  
                  }  
              }  
              if ('refresh_insert' != $this->nmgp_opcao)
              {
              $this->doc_ficha_cadastral = $this->doc_ficha_cadastral_before_qstr;
              $this->doc_solicitacao_mao_obra = $this->doc_solicitacao_mao_obra_before_qstr;
              $this->doc_extrato_esocial = $this->doc_extrato_esocial_before_qstr;
              $this->doc_estatuto = $this->doc_estatuto_before_qstr;
              $this->doc_cedula_identidade = $this->doc_cedula_identidade_before_qstr;
              $this->doc_cnpj = $this->doc_cnpj_before_qstr;
              $this->doc_endereco = $this->doc_endereco_before_qstr;
              $this->doc_ramo_atividade = $this->doc_ramo_atividade_before_qstr;
              $this->doc_licenca_ambiental = $this->doc_licenca_ambiental_before_qstr;
              $this->doc_falencia = $this->doc_falencia_before_qstr;
              $this->doc_crf_fgts = $this->doc_crf_fgts_before_qstr;
              $this->doc_cndt = $this->doc_cndt_before_qstr;
              $this->doc_tributos_federais = $this->doc_tributos_federais_before_qstr;
              $this->doc_cadin = $this->doc_cadin_before_qstr;
              $this->doc_pgrs = $this->doc_pgrs_before_qstr;
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total']);
              }

              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_ficha_cadastral = ""; 
              if (is_file($this->SC_DOC_doc_ficha_cadastral)) { 
                  $arq_doc_ficha_cadastral = fopen($this->SC_DOC_doc_ficha_cadastral, "r") ; 
                  $reg_doc_ficha_cadastral = fread($arq_doc_ficha_cadastral, filesize($this->SC_DOC_doc_ficha_cadastral)) ; 
                  fclose($arq_doc_ficha_cadastral) ;  
                  $arq_doc_ficha_cadastral = fopen($dir_doc . trim($this->doc_ficha_cadastral_scfile_name), "w") ; 
                  fwrite($arq_doc_ficha_cadastral, $reg_doc_ficha_cadastral) ;  
                  fclose($arq_doc_ficha_cadastral) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_licenca_ambiental = ""; 
              if (is_file($this->SC_DOC_doc_licenca_ambiental)) { 
                  $arq_doc_licenca_ambiental = fopen($this->SC_DOC_doc_licenca_ambiental, "r") ; 
                  $reg_doc_licenca_ambiental = fread($arq_doc_licenca_ambiental, filesize($this->SC_DOC_doc_licenca_ambiental)) ; 
                  fclose($arq_doc_licenca_ambiental) ;  
                  $arq_doc_licenca_ambiental = fopen($dir_doc . trim($this->doc_licenca_ambiental_scfile_name), "w") ; 
                  fwrite($arq_doc_licenca_ambiental, $reg_doc_licenca_ambiental) ;  
                  fclose($arq_doc_licenca_ambiental) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_solicitacao_mao_obra = ""; 
              if (is_file($this->SC_DOC_doc_solicitacao_mao_obra)) { 
                  $arq_doc_solicitacao_mao_obra = fopen($this->SC_DOC_doc_solicitacao_mao_obra, "r") ; 
                  $reg_doc_solicitacao_mao_obra = fread($arq_doc_solicitacao_mao_obra, filesize($this->SC_DOC_doc_solicitacao_mao_obra)) ; 
                  fclose($arq_doc_solicitacao_mao_obra) ;  
                  $arq_doc_solicitacao_mao_obra = fopen($dir_doc . trim($this->doc_solicitacao_mao_obra_scfile_name), "w") ; 
                  fwrite($arq_doc_solicitacao_mao_obra, $reg_doc_solicitacao_mao_obra) ;  
                  fclose($arq_doc_solicitacao_mao_obra) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_falencia = ""; 
              if (is_file($this->SC_DOC_doc_falencia)) { 
                  $arq_doc_falencia = fopen($this->SC_DOC_doc_falencia, "r") ; 
                  $reg_doc_falencia = fread($arq_doc_falencia, filesize($this->SC_DOC_doc_falencia)) ; 
                  fclose($arq_doc_falencia) ;  
                  $arq_doc_falencia = fopen($dir_doc . trim($this->doc_falencia_scfile_name), "w") ; 
                  fwrite($arq_doc_falencia, $reg_doc_falencia) ;  
                  fclose($arq_doc_falencia) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_extrato_esocial = ""; 
              if (is_file($this->SC_DOC_doc_extrato_esocial)) { 
                  $arq_doc_extrato_esocial = fopen($this->SC_DOC_doc_extrato_esocial, "r") ; 
                  $reg_doc_extrato_esocial = fread($arq_doc_extrato_esocial, filesize($this->SC_DOC_doc_extrato_esocial)) ; 
                  fclose($arq_doc_extrato_esocial) ;  
                  $arq_doc_extrato_esocial = fopen($dir_doc . trim($this->doc_extrato_esocial_scfile_name), "w") ; 
                  fwrite($arq_doc_extrato_esocial, $reg_doc_extrato_esocial) ;  
                  fclose($arq_doc_extrato_esocial) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_crf_fgts = ""; 
              if (is_file($this->SC_DOC_doc_crf_fgts)) { 
                  $arq_doc_crf_fgts = fopen($this->SC_DOC_doc_crf_fgts, "r") ; 
                  $reg_doc_crf_fgts = fread($arq_doc_crf_fgts, filesize($this->SC_DOC_doc_crf_fgts)) ; 
                  fclose($arq_doc_crf_fgts) ;  
                  $arq_doc_crf_fgts = fopen($dir_doc . trim($this->doc_crf_fgts_scfile_name), "w") ; 
                  fwrite($arq_doc_crf_fgts, $reg_doc_crf_fgts) ;  
                  fclose($arq_doc_crf_fgts) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_estatuto = ""; 
              if (is_file($this->SC_DOC_doc_estatuto)) { 
                  $arq_doc_estatuto = fopen($this->SC_DOC_doc_estatuto, "r") ; 
                  $reg_doc_estatuto = fread($arq_doc_estatuto, filesize($this->SC_DOC_doc_estatuto)) ; 
                  fclose($arq_doc_estatuto) ;  
                  $arq_doc_estatuto = fopen($dir_doc . trim($this->doc_estatuto_scfile_name), "w") ; 
                  fwrite($arq_doc_estatuto, $reg_doc_estatuto) ;  
                  fclose($arq_doc_estatuto) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_cndt = ""; 
              if (is_file($this->SC_DOC_doc_cndt)) { 
                  $arq_doc_cndt = fopen($this->SC_DOC_doc_cndt, "r") ; 
                  $reg_doc_cndt = fread($arq_doc_cndt, filesize($this->SC_DOC_doc_cndt)) ; 
                  fclose($arq_doc_cndt) ;  
                  $arq_doc_cndt = fopen($dir_doc . trim($this->doc_cndt_scfile_name), "w") ; 
                  fwrite($arq_doc_cndt, $reg_doc_cndt) ;  
                  fclose($arq_doc_cndt) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_cedula_identidade = ""; 
              if (is_file($this->SC_DOC_doc_cedula_identidade)) { 
                  $arq_doc_cedula_identidade = fopen($this->SC_DOC_doc_cedula_identidade, "r") ; 
                  $reg_doc_cedula_identidade = fread($arq_doc_cedula_identidade, filesize($this->SC_DOC_doc_cedula_identidade)) ; 
                  fclose($arq_doc_cedula_identidade) ;  
                  $arq_doc_cedula_identidade = fopen($dir_doc . trim($this->doc_cedula_identidade_scfile_name), "w") ; 
                  fwrite($arq_doc_cedula_identidade, $reg_doc_cedula_identidade) ;  
                  fclose($arq_doc_cedula_identidade) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_tributos_federais = ""; 
              if (is_file($this->SC_DOC_doc_tributos_federais)) { 
                  $arq_doc_tributos_federais = fopen($this->SC_DOC_doc_tributos_federais, "r") ; 
                  $reg_doc_tributos_federais = fread($arq_doc_tributos_federais, filesize($this->SC_DOC_doc_tributos_federais)) ; 
                  fclose($arq_doc_tributos_federais) ;  
                  $arq_doc_tributos_federais = fopen($dir_doc . trim($this->doc_tributos_federais_scfile_name), "w") ; 
                  fwrite($arq_doc_tributos_federais, $reg_doc_tributos_federais) ;  
                  fclose($arq_doc_tributos_federais) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_cnpj = ""; 
              if (is_file($this->SC_DOC_doc_cnpj)) { 
                  $arq_doc_cnpj = fopen($this->SC_DOC_doc_cnpj, "r") ; 
                  $reg_doc_cnpj = fread($arq_doc_cnpj, filesize($this->SC_DOC_doc_cnpj)) ; 
                  fclose($arq_doc_cnpj) ;  
                  $arq_doc_cnpj = fopen($dir_doc . trim($this->doc_cnpj_scfile_name), "w") ; 
                  fwrite($arq_doc_cnpj, $reg_doc_cnpj) ;  
                  fclose($arq_doc_cnpj) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_cadin = ""; 
              if (is_file($this->SC_DOC_doc_cadin)) { 
                  $arq_doc_cadin = fopen($this->SC_DOC_doc_cadin, "r") ; 
                  $reg_doc_cadin = fread($arq_doc_cadin, filesize($this->SC_DOC_doc_cadin)) ; 
                  fclose($arq_doc_cadin) ;  
                  $arq_doc_cadin = fopen($dir_doc . trim($this->doc_cadin_scfile_name), "w") ; 
                  fwrite($arq_doc_cadin, $reg_doc_cadin) ;  
                  fclose($arq_doc_cadin) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_endereco = ""; 
              if (is_file($this->SC_DOC_doc_endereco)) { 
                  $arq_doc_endereco = fopen($this->SC_DOC_doc_endereco, "r") ; 
                  $reg_doc_endereco = fread($arq_doc_endereco, filesize($this->SC_DOC_doc_endereco)) ; 
                  fclose($arq_doc_endereco) ;  
                  $arq_doc_endereco = fopen($dir_doc . trim($this->doc_endereco_scfile_name), "w") ; 
                  fwrite($arq_doc_endereco, $reg_doc_endereco) ;  
                  fclose($arq_doc_endereco) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_pgrs = ""; 
              if (is_file($this->SC_DOC_doc_pgrs)) { 
                  $arq_doc_pgrs = fopen($this->SC_DOC_doc_pgrs, "r") ; 
                  $reg_doc_pgrs = fread($arq_doc_pgrs, filesize($this->SC_DOC_doc_pgrs)) ; 
                  fclose($arq_doc_pgrs) ;  
                  $arq_doc_pgrs = fopen($dir_doc . trim($this->doc_pgrs_scfile_name), "w") ; 
                  fwrite($arq_doc_pgrs, $reg_doc_pgrs) ;  
                  fclose($arq_doc_pgrs) ;  
              }
              $dir_doc = $this->Ini->path_doc . "" . "/"; 
              $reg_doc_ramo_atividade = ""; 
              if (is_file($this->SC_DOC_doc_ramo_atividade)) { 
                  $arq_doc_ramo_atividade = fopen($this->SC_DOC_doc_ramo_atividade, "r") ; 
                  $reg_doc_ramo_atividade = fread($arq_doc_ramo_atividade, filesize($this->SC_DOC_doc_ramo_atividade)) ; 
                  fclose($arq_doc_ramo_atividade) ;  
                  $arq_doc_ramo_atividade = fopen($dir_doc . trim($this->doc_ramo_atividade_scfile_name), "w") ; 
                  fwrite($arq_doc_ramo_atividade, $reg_doc_ramo_atividade) ;  
                  fclose($arq_doc_ramo_atividade) ;  
              }
              $this->sc_evento = "insert"; 
              $this->doc_ficha_cadastral = $this->doc_ficha_cadastral_before_qstr;
              $this->doc_solicitacao_mao_obra = $this->doc_solicitacao_mao_obra_before_qstr;
              $this->doc_extrato_esocial = $this->doc_extrato_esocial_before_qstr;
              $this->doc_estatuto = $this->doc_estatuto_before_qstr;
              $this->doc_cedula_identidade = $this->doc_cedula_identidade_before_qstr;
              $this->doc_cnpj = $this->doc_cnpj_before_qstr;
              $this->doc_endereco = $this->doc_endereco_before_qstr;
              $this->doc_ramo_atividade = $this->doc_ramo_atividade_before_qstr;
              $this->doc_licenca_ambiental = $this->doc_licenca_ambiental_before_qstr;
              $this->doc_falencia = $this->doc_falencia_before_qstr;
              $this->doc_crf_fgts = $this->doc_crf_fgts_before_qstr;
              $this->doc_cndt = $this->doc_cndt_before_qstr;
              $this->doc_tributos_federais = $this->doc_tributos_federais_before_qstr;
              $this->doc_cadin = $this->doc_cadin_before_qstr;
              $this->doc_pgrs = $this->doc_pgrs_before_qstr;
              $this->sc_insert_on = true; 
              if (empty($this->sc_erro_insert)) {
                  $this->record_insert_ok = true;
              } 
              if ('refresh_insert' != $this->nmgp_opcao && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['sc_redir_insert']) || $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['sc_redir_insert'] != "S"))
              {
              $this->nmgp_opcao = "novo"; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "R")
              { 
                   $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['return_edit'] = "new";
              } 
              }
              $this->nm_flag_iframe = true;
          } 
          if ($this->lig_edit_lookup)
          {
              $this->lig_edit_lookup_call = true;
          }
      } 
      if ($this->nmgp_opcao == "excluir") 
      { 
          $this->sol_id = substr($this->Db->qstr($this->sol_id), 1, -1); 

          $bDelecaoOk = true;
          $sMsgErro   = '';

          if ($bDelecaoOk)
          {

          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          else  
          {
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id"; 
              $rs1 = $this->Db->Execute("select count(*) AS countTest from " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              exit; 
          }  
          if ($rs1 === false)  
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dbas'], $this->Db->ErrorMsg()); 
              exit; 
          }  
          $tmp_result = (int) $rs1->fields[0]; 
          if ($tmp_result != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_dele_nfnd']); 
              $this->nmgp_opcao = "nada"; 
              $this->sc_evento = 'delete';
          } 
          else 
          { 
              $rs1->Close(); 
              if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
              }  
              elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
              }  
              else  
              {
                  $_SESSION['scriptcase']['sc_sql_ult_comando'] = "DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "; 
                  $rs = $this->Db->Execute("DELETE FROM " . $this->Ini->nm_tabela . " where sol_id = $this->sol_id "); 
              }  
              if ($rs === false) 
              { 
                  $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dele'], $this->Db->ErrorMsg(), true); 
                  if (isset($_SESSION['scriptcase']['erro_handler']) && $_SESSION['scriptcase']['erro_handler']) 
                  { 
                      $this->sc_erro_delete = $this->Db->ErrorMsg();  
                      $this->NM_rollback_db(); 
                      if ($this->NM_ajax_flag)
                      {
                          empresa_documentos_mob_pack_ajax_response();
                          exit; 
                      }
                  } 
              } 
              $this->sc_evento = "delete"; 
              if (empty($this->sc_erro_delete)) {
                  $this->record_delete_ok = true;
              }
              $this->nmgp_opcao = "avanca"; 
              $this->nm_flag_iframe = true;
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start']--; 
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start'] < 0)
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start'] = 0; 
              }

              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['db_changed'] = true;

              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total']))
              {
                  unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total']);
              }

              if ($this->lig_edit_lookup)
              {
                  $this->lig_edit_lookup_call = true;
              }
          }

          }
          else
          {
              $this->sc_evento = "delete"; 
              $this->nmgp_opcao = "igual"; 
              $this->Erro->mensagem(__FILE__, __LINE__, "critica", $sMsgErro); 
          }

      }  
      if (!empty($this->sc_force_zero))
      {
          foreach ($this->sc_force_zero as $i_force_zero => $sc_force_zero_field)
          {
              eval('if ($this->' . $sc_force_zero_field . ' == 0) {$this->' . $sc_force_zero_field . ' = "";}');
          }
      }
      $this->sc_force_zero = array();
      if (!empty($NM_val_null))
      {
          foreach ($NM_val_null as $i_val_null => $sc_val_null_field)
          {
              eval('$this->' . $sc_val_null_field . ' = "";');
          }
      }
    if ("update" == $this->sc_evento && $this->nmgp_opcao != "nada") {
        $_SESSION['scriptcase']['empresa_documentos_mob']['contr_erro'] = 'on';
 
$params = array(
'title' => '',
'type' => 'success',
'timer' => '',
'showConfirmButton' => true, 
'position' => 'center',
'toast' => false
);


$this->nm_mens_alert[] = "Sua documentação será conferida e encaminhada à Assistência Técnica de Contratos, juntamente com a documentação do cliente, para análise e assinatura digital do contrato."; $this->nm_params_alert[] = $params; if ($this->NM_ajax_flag) { $this->sc_ajax_alert("Sua documentação será conferida e encaminhada à Assistência Técnica de Contratos, juntamente com a documentação do cliente, para análise e assinatura digital do contrato.", $params); }
$_SESSION['scriptcase']['empresa_documentos_mob']['contr_erro'] = 'off'; 
    }
      if (!empty($this->Campos_Mens_erro)) 
      {
          $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
          $this->Campos_Mens_erro = ""; 
          $this->nmgp_opc_ant = $salva_opcao ; 
          if ($salva_opcao == "incluir") 
          { 
              $GLOBALS["erro_incl"] = 1; 
          }
          if ($this->nmgp_opcao == "alterar" || $this->nmgp_opcao == "incluir" || $this->nmgp_opcao == "excluir") 
          {
              $this->nmgp_opcao = "nada"; 
          } 
          $this->sc_evento = ""; 
          $this->NM_rollback_db(); 
          return; 
      }
      if ($salva_opcao == "incluir" && $GLOBALS["erro_incl"] != 1) 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['parms'] = "sol_id?#?$this->sol_id?@?"; 
      }
      $this->nmgp_dados_form['doc_ficha_cadastral'] = ""; 
      $this->doc_ficha_cadastral_limpa = ""; 
      $this->doc_ficha_cadastral_salva = ""; 
      $this->nmgp_dados_form['doc_solicitacao_mao_obra'] = ""; 
      $this->doc_solicitacao_mao_obra_limpa = ""; 
      $this->doc_solicitacao_mao_obra_salva = ""; 
      $this->nmgp_dados_form['doc_extrato_esocial'] = ""; 
      $this->doc_extrato_esocial_limpa = ""; 
      $this->doc_extrato_esocial_salva = ""; 
      $this->nmgp_dados_form['doc_estatuto'] = ""; 
      $this->doc_estatuto_limpa = ""; 
      $this->doc_estatuto_salva = ""; 
      $this->nmgp_dados_form['doc_cedula_identidade'] = ""; 
      $this->doc_cedula_identidade_limpa = ""; 
      $this->doc_cedula_identidade_salva = ""; 
      $this->nmgp_dados_form['doc_cnpj'] = ""; 
      $this->doc_cnpj_limpa = ""; 
      $this->doc_cnpj_salva = ""; 
      $this->nmgp_dados_form['doc_endereco'] = ""; 
      $this->doc_endereco_limpa = ""; 
      $this->doc_endereco_salva = ""; 
      $this->nmgp_dados_form['doc_ramo_atividade'] = ""; 
      $this->doc_ramo_atividade_limpa = ""; 
      $this->doc_ramo_atividade_salva = ""; 
      $this->nmgp_dados_form['doc_licenca_ambiental'] = ""; 
      $this->doc_licenca_ambiental_limpa = ""; 
      $this->doc_licenca_ambiental_salva = ""; 
      $this->nmgp_dados_form['doc_falencia'] = ""; 
      $this->doc_falencia_limpa = ""; 
      $this->doc_falencia_salva = ""; 
      $this->nmgp_dados_form['doc_crf_fgts'] = ""; 
      $this->doc_crf_fgts_limpa = ""; 
      $this->doc_crf_fgts_salva = ""; 
      $this->nmgp_dados_form['doc_cndt'] = ""; 
      $this->doc_cndt_limpa = ""; 
      $this->doc_cndt_salva = ""; 
      $this->nmgp_dados_form['doc_tributos_federais'] = ""; 
      $this->doc_tributos_federais_limpa = ""; 
      $this->doc_tributos_federais_salva = ""; 
      $this->nmgp_dados_form['doc_cadin'] = ""; 
      $this->doc_cadin_limpa = ""; 
      $this->doc_cadin_salva = ""; 
      $this->nmgp_dados_form['doc_pgrs'] = ""; 
      $this->doc_pgrs_limpa = ""; 
      $this->doc_pgrs_salva = ""; 
      $this->NM_commit_db(); 
      if ($this->sc_evento != "insert" && $this->sc_evento != "update" && $this->sc_evento != "delete")
      { 
          $this->sol_id = null === $this->sol_id ? null : substr($this->Db->qstr($this->sol_id), 1, -1); 
      } 
      if (isset($this->NM_where_filter))
      {
          $this->NM_where_filter = str_replace("@percent@", "%", $this->NM_where_filter);
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter'] = trim($this->NM_where_filter);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total']))
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total']);
          }
      }
      $sc_where_filter = '';
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter_form'])
      {
          $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter_form'];
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter'] && $sc_where_filter != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter'])
      {
          if (empty($sc_where_filter))
          {
              $sc_where_filter = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter'];
          }
          else
          {
              $sc_where_filter .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter'] . ")";
          }
      }
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "inicio")
      { 
          $this->nmgp_opcao = "igual"; 
      } 
      $GLOBALS["NM_ERRO_IBASE"] = 0;  
//---------- 
      if ($this->nmgp_opcao != "novo" && $this->nmgp_opcao != "nada" && $this->nmgp_opcao != "refresh_insert") 
      { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['parms'] = ""; 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 1;  
          } 
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
          { 
              $nmgp_select = "SELECT sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $nmgp_select = "SELECT sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
          { 
              $nmgp_select = "SELECT sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat from " . $this->Ini->nm_tabela ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $nmgp_select = "SELECT sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat from " . $this->Ini->nm_tabela ; 
          } 
          else 
          { 
              $nmgp_select = "SELECT sol_id, doc_ficha_cadastral, doc_ficha_cadastral_stat, doc_solicitacao_mao_obra, doc_solicitacao_mao_obra_stat, doc_extrato_esocial, doc_extrato_esocial_stat, doc_estatuto, doc_estatuto_stat, doc_cedula_identidade, doc_cedula_identidade_stat, doc_cnpj, doc_cnpj_stat, doc_endereco, doc_endereco_stat, doc_ramo_atividade, doc_ramo_atividade_stat, doc_licenca_ambiental, doc_licenca_ambiental_stat, doc_falencia, doc_falencia_stat, doc_crf_fgts, doc_crf_fgts_stat, doc_cndt, doc_cndt_stat, doc_tributos_federais, doc_tributos_federais_stat, doc_cadin, doc_cadin_stat, doc_pgrs, doc_pgrs_stat from " . $this->Ini->nm_tabela ; 
          } 
          $aWhere = array();
          $aWhere[] = "(sol_id = " . $_SESSION['SOLICITACAO'] . ")";
          $aWhere[] = $sc_where_filter;
          if ($this->nmgp_opcao == "igual" || (($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "R") && ($this->sc_evento == "insert" || $this->sc_evento == "update")) )
          { 
              if (!empty($sc_where))
              {
                  if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
                  {
                     $aWhere[] = "sol_id = $this->sol_id"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
                  {
                     $aWhere[] = "sol_id = $this->sol_id"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
                  {
                     $aWhere[] = "sol_id = $this->sol_id"; 
                  }  
                  elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
                  {
                     $aWhere[] = "sol_id = $this->sol_id"; 
                  }  
                  else  
                  {
                     $aWhere[] = "sol_id = $this->sol_id"; 
                  }
              } 
          } 
          $nmgp_select .= $this->returnWhere($aWhere) . ' ';
          $sc_order_by = "";
          $sc_order_by = "sol_id";
          $sc_order_by = str_replace("order by ", "", $sc_order_by);
          $sc_order_by = str_replace("ORDER BY ", "", trim($sc_order_by));
          if (!empty($sc_order_by))
          {
              $nmgp_select .= " order by $sc_order_by "; 
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "R")
          {
              if ($this->sc_evento == "update")
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['select'] = $nmgp_select;
                  $this->nm_gera_html();
              } 
              elseif (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['select']))
              { 
                  $nmgp_select = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['select'];
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['select'] = ""; 
              } 
          } 
          if ($this->nmgp_opcao == "igual") 
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase) || in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start']) ; 
          } 
          elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = "SelectLimit($nmgp_select, 1, " . $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start'] . ")" ; 
              $rs = $this->Db->SelectLimit($nmgp_select, 1, $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start']) ; 
          } 
          else  
          { 
              $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
              $rs = $this->Db->Execute($nmgp_select) ; 
              if (!$rs === false && !$rs->EOF) 
              { 
                  $rs->Move($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start']) ;  
              } 
          } 
          if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
          { 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          if ($rs === false && $GLOBALS["NM_ERRO_IBASE"] == 1) 
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_nfnd_extr'], $this->Db->ErrorMsg()); 
              exit ; 
          }  
          if ($rs->EOF) 
          { 
              if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter']))
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['update']  = $this->nmgp_botoes['update']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['delete']  = $this->nmgp_botoes['delete']  = "off";
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['insert']  = "off";
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['empty_filter'] = true;
                  return; 
              }
              if ($this->nmgp_botoes['insert'] != "on")
              {
                  $this->nmgp_form_empty        = true;
                  $this->NM_ajax_info['buttonDisplay']['first']   = $this->nmgp_botoes['first']   = "off";
                  $this->NM_ajax_info['buttonDisplay']['back']    = $this->nmgp_botoes['back']    = "off";
                  $this->NM_ajax_info['buttonDisplay']['forward'] = $this->nmgp_botoes['forward'] = "off";
                  $this->NM_ajax_info['buttonDisplay']['last']    = $this->nmgp_botoes['last']    = "off";
              }
              $this->nmgp_opcao = "novo"; 
              $this->nm_flag_saida_novo = "S"; 
              $rs->Close(); 
              if ($this->aba_iframe)
              {
                  $this->NM_ajax_info['buttonDisplay']['exit'] = $this->nmgp_botoes['exit'] = 'off';
              }
          } 
          if ($rs === false && $GLOBALS["NM_ERRO_IBASE"] == 1) 
          { 
              $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->Erro->mensagem (__FILE__, __LINE__, "critica", $this->Ini->Nm_lang['lang_errm_nfnd_extr']); 
              $this->nmgp_opcao = "novo"; 
          }  
          if ($this->nmgp_opcao != "novo") 
          { 
              $this->sol_id = $rs->fields[0] ; 
              $this->nmgp_dados_select['sol_id'] = $this->sol_id;
              $this->doc_ficha_cadastral = $rs->fields[1] ; 
              $this->nmgp_dados_select['doc_ficha_cadastral'] = $this->doc_ficha_cadastral;
              $this->doc_ficha_cadastral_stat = $rs->fields[2] ; 
              $this->nmgp_dados_select['doc_ficha_cadastral_stat'] = $this->doc_ficha_cadastral_stat;
              $this->doc_solicitacao_mao_obra = $rs->fields[3] ; 
              $this->nmgp_dados_select['doc_solicitacao_mao_obra'] = $this->doc_solicitacao_mao_obra;
              $this->doc_solicitacao_mao_obra_stat = $rs->fields[4] ; 
              $this->nmgp_dados_select['doc_solicitacao_mao_obra_stat'] = $this->doc_solicitacao_mao_obra_stat;
              $this->doc_extrato_esocial = $rs->fields[5] ; 
              $this->nmgp_dados_select['doc_extrato_esocial'] = $this->doc_extrato_esocial;
              $this->doc_extrato_esocial_stat = $rs->fields[6] ; 
              $this->nmgp_dados_select['doc_extrato_esocial_stat'] = $this->doc_extrato_esocial_stat;
              $this->doc_estatuto = $rs->fields[7] ; 
              $this->nmgp_dados_select['doc_estatuto'] = $this->doc_estatuto;
              $this->doc_estatuto_stat = $rs->fields[8] ; 
              $this->nmgp_dados_select['doc_estatuto_stat'] = $this->doc_estatuto_stat;
              $this->doc_cedula_identidade = $rs->fields[9] ; 
              $this->nmgp_dados_select['doc_cedula_identidade'] = $this->doc_cedula_identidade;
              $this->doc_cedula_identidade_stat = $rs->fields[10] ; 
              $this->nmgp_dados_select['doc_cedula_identidade_stat'] = $this->doc_cedula_identidade_stat;
              $this->doc_cnpj = $rs->fields[11] ; 
              $this->nmgp_dados_select['doc_cnpj'] = $this->doc_cnpj;
              $this->doc_cnpj_stat = $rs->fields[12] ; 
              $this->nmgp_dados_select['doc_cnpj_stat'] = $this->doc_cnpj_stat;
              $this->doc_endereco = $rs->fields[13] ; 
              $this->nmgp_dados_select['doc_endereco'] = $this->doc_endereco;
              $this->doc_endereco_stat = $rs->fields[14] ; 
              $this->nmgp_dados_select['doc_endereco_stat'] = $this->doc_endereco_stat;
              $this->doc_ramo_atividade = $rs->fields[15] ; 
              $this->nmgp_dados_select['doc_ramo_atividade'] = $this->doc_ramo_atividade;
              $this->doc_ramo_atividade_stat = $rs->fields[16] ; 
              $this->nmgp_dados_select['doc_ramo_atividade_stat'] = $this->doc_ramo_atividade_stat;
              $this->doc_licenca_ambiental = $rs->fields[17] ; 
              $this->nmgp_dados_select['doc_licenca_ambiental'] = $this->doc_licenca_ambiental;
              $this->doc_licenca_ambiental_stat = $rs->fields[18] ; 
              $this->nmgp_dados_select['doc_licenca_ambiental_stat'] = $this->doc_licenca_ambiental_stat;
              $this->doc_falencia = $rs->fields[19] ; 
              $this->nmgp_dados_select['doc_falencia'] = $this->doc_falencia;
              $this->doc_falencia_stat = $rs->fields[20] ; 
              $this->nmgp_dados_select['doc_falencia_stat'] = $this->doc_falencia_stat;
              $this->doc_crf_fgts = $rs->fields[21] ; 
              $this->nmgp_dados_select['doc_crf_fgts'] = $this->doc_crf_fgts;
              $this->doc_crf_fgts_stat = $rs->fields[22] ; 
              $this->nmgp_dados_select['doc_crf_fgts_stat'] = $this->doc_crf_fgts_stat;
              $this->doc_cndt = $rs->fields[23] ; 
              $this->nmgp_dados_select['doc_cndt'] = $this->doc_cndt;
              $this->doc_cndt_stat = $rs->fields[24] ; 
              $this->nmgp_dados_select['doc_cndt_stat'] = $this->doc_cndt_stat;
              $this->doc_tributos_federais = $rs->fields[25] ; 
              $this->nmgp_dados_select['doc_tributos_federais'] = $this->doc_tributos_federais;
              $this->doc_tributos_federais_stat = $rs->fields[26] ; 
              $this->nmgp_dados_select['doc_tributos_federais_stat'] = $this->doc_tributos_federais_stat;
              $this->doc_cadin = $rs->fields[27] ; 
              $this->nmgp_dados_select['doc_cadin'] = $this->doc_cadin;
              $this->doc_cadin_stat = $rs->fields[28] ; 
              $this->nmgp_dados_select['doc_cadin_stat'] = $this->doc_cadin_stat;
              $this->doc_pgrs = $rs->fields[29] ; 
              $this->nmgp_dados_select['doc_pgrs'] = $this->doc_pgrs;
              $this->doc_pgrs_stat = $rs->fields[30] ; 
              $this->nmgp_dados_select['doc_pgrs_stat'] = $this->doc_pgrs_stat;
          $GLOBALS["NM_ERRO_IBASE"] = 0; 
              $this->sol_id = (string)$this->sol_id; 
              $this->doc_ficha_cadastral_stat = (string)$this->doc_ficha_cadastral_stat; 
              $this->doc_solicitacao_mao_obra_stat = (string)$this->doc_solicitacao_mao_obra_stat; 
              $this->doc_extrato_esocial_stat = (string)$this->doc_extrato_esocial_stat; 
              $this->doc_estatuto_stat = (string)$this->doc_estatuto_stat; 
              $this->doc_cedula_identidade_stat = (string)$this->doc_cedula_identidade_stat; 
              $this->doc_cnpj_stat = (string)$this->doc_cnpj_stat; 
              $this->doc_endereco_stat = (string)$this->doc_endereco_stat; 
              $this->doc_ramo_atividade_stat = (string)$this->doc_ramo_atividade_stat; 
              $this->doc_licenca_ambiental_stat = (string)$this->doc_licenca_ambiental_stat; 
              $this->doc_falencia_stat = (string)$this->doc_falencia_stat; 
              $this->doc_crf_fgts_stat = (string)$this->doc_crf_fgts_stat; 
              $this->doc_cndt_stat = (string)$this->doc_cndt_stat; 
              $this->doc_tributos_federais_stat = (string)$this->doc_tributos_federais_stat; 
              $this->doc_cadin_stat = (string)$this->doc_cadin_stat; 
              $this->doc_pgrs_stat = (string)$this->doc_pgrs_stat; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['parms'] = "sol_id?#?$this->sol_id?@?";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][0]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][1]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][2]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][3]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][4]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][5]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][6]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][7]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][8]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][9]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][10]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][11]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][12]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][13]  = "";
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['sub_dir'][14]  = "";
          } 
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_select'] = $this->nmgp_dados_select;
          if (!$this->NM_ajax_flag || 'backup_line' != $this->NM_ajax_opcao)
          {
              $this->Nav_permite_ret = 0 != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start'];
              $this->Nav_permite_ava = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['reg_start'] < $qt_geral_reg_empresa_documentos_mob;
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opcao']   = '';
          }
      } 
      if ($this->nmgp_opcao == "novo" || $this->nmgp_opcao == "refresh_insert") 
      { 
          $this->sc_evento_old = $this->sc_evento;
          $this->sc_evento = "novo";
          if ('refresh_insert' == $this->nmgp_opcao)
          {
              $this->nmgp_opcao = 'novo';
          }
          else
          {
              $this->nm_formatar_campos();
              $this->sol_id = "";  
              $this->nmgp_dados_form["sol_id"] = $this->sol_id;
              $this->doc_ficha_cadastral = "";  
              $this->doc_ficha_cadastral_ul_name = "" ;  
              $this->doc_ficha_cadastral_ul_type = "" ;  
              $this->nmgp_dados_form["doc_ficha_cadastral"] = $this->doc_ficha_cadastral;
              $this->doc_ficha_cadastral_stat = "";  
              $this->nmgp_dados_form["doc_ficha_cadastral_stat"] = $this->doc_ficha_cadastral_stat;
              $this->doc_solicitacao_mao_obra = "";  
              $this->doc_solicitacao_mao_obra_ul_name = "" ;  
              $this->doc_solicitacao_mao_obra_ul_type = "" ;  
              $this->nmgp_dados_form["doc_solicitacao_mao_obra"] = $this->doc_solicitacao_mao_obra;
              $this->doc_solicitacao_mao_obra_stat = "";  
              $this->nmgp_dados_form["doc_solicitacao_mao_obra_stat"] = $this->doc_solicitacao_mao_obra_stat;
              $this->doc_extrato_esocial = "";  
              $this->doc_extrato_esocial_ul_name = "" ;  
              $this->doc_extrato_esocial_ul_type = "" ;  
              $this->nmgp_dados_form["doc_extrato_esocial"] = $this->doc_extrato_esocial;
              $this->doc_extrato_esocial_stat = "";  
              $this->nmgp_dados_form["doc_extrato_esocial_stat"] = $this->doc_extrato_esocial_stat;
              $this->doc_estatuto = "";  
              $this->doc_estatuto_ul_name = "" ;  
              $this->doc_estatuto_ul_type = "" ;  
              $this->nmgp_dados_form["doc_estatuto"] = $this->doc_estatuto;
              $this->doc_estatuto_stat = "";  
              $this->nmgp_dados_form["doc_estatuto_stat"] = $this->doc_estatuto_stat;
              $this->doc_cedula_identidade = "";  
              $this->doc_cedula_identidade_ul_name = "" ;  
              $this->doc_cedula_identidade_ul_type = "" ;  
              $this->nmgp_dados_form["doc_cedula_identidade"] = $this->doc_cedula_identidade;
              $this->doc_cedula_identidade_stat = "";  
              $this->nmgp_dados_form["doc_cedula_identidade_stat"] = $this->doc_cedula_identidade_stat;
              $this->doc_cnpj = "";  
              $this->doc_cnpj_ul_name = "" ;  
              $this->doc_cnpj_ul_type = "" ;  
              $this->nmgp_dados_form["doc_cnpj"] = $this->doc_cnpj;
              $this->doc_cnpj_stat = "";  
              $this->nmgp_dados_form["doc_cnpj_stat"] = $this->doc_cnpj_stat;
              $this->doc_endereco = "";  
              $this->doc_endereco_ul_name = "" ;  
              $this->doc_endereco_ul_type = "" ;  
              $this->nmgp_dados_form["doc_endereco"] = $this->doc_endereco;
              $this->doc_endereco_stat = "";  
              $this->nmgp_dados_form["doc_endereco_stat"] = $this->doc_endereco_stat;
              $this->doc_ramo_atividade = "";  
              $this->doc_ramo_atividade_ul_name = "" ;  
              $this->doc_ramo_atividade_ul_type = "" ;  
              $this->nmgp_dados_form["doc_ramo_atividade"] = $this->doc_ramo_atividade;
              $this->doc_ramo_atividade_stat = "";  
              $this->nmgp_dados_form["doc_ramo_atividade_stat"] = $this->doc_ramo_atividade_stat;
              $this->doc_licenca_ambiental = "";  
              $this->doc_licenca_ambiental_ul_name = "" ;  
              $this->doc_licenca_ambiental_ul_type = "" ;  
              $this->nmgp_dados_form["doc_licenca_ambiental"] = $this->doc_licenca_ambiental;
              $this->doc_licenca_ambiental_stat = "";  
              $this->nmgp_dados_form["doc_licenca_ambiental_stat"] = $this->doc_licenca_ambiental_stat;
              $this->doc_falencia = "";  
              $this->doc_falencia_ul_name = "" ;  
              $this->doc_falencia_ul_type = "" ;  
              $this->nmgp_dados_form["doc_falencia"] = $this->doc_falencia;
              $this->doc_falencia_stat = "";  
              $this->nmgp_dados_form["doc_falencia_stat"] = $this->doc_falencia_stat;
              $this->doc_crf_fgts = "";  
              $this->doc_crf_fgts_ul_name = "" ;  
              $this->doc_crf_fgts_ul_type = "" ;  
              $this->nmgp_dados_form["doc_crf_fgts"] = $this->doc_crf_fgts;
              $this->doc_crf_fgts_stat = "";  
              $this->nmgp_dados_form["doc_crf_fgts_stat"] = $this->doc_crf_fgts_stat;
              $this->doc_cndt = "";  
              $this->doc_cndt_ul_name = "" ;  
              $this->doc_cndt_ul_type = "" ;  
              $this->nmgp_dados_form["doc_cndt"] = $this->doc_cndt;
              $this->doc_cndt_stat = "";  
              $this->nmgp_dados_form["doc_cndt_stat"] = $this->doc_cndt_stat;
              $this->doc_tributos_federais = "";  
              $this->doc_tributos_federais_ul_name = "" ;  
              $this->doc_tributos_federais_ul_type = "" ;  
              $this->nmgp_dados_form["doc_tributos_federais"] = $this->doc_tributos_federais;
              $this->doc_tributos_federais_stat = "";  
              $this->nmgp_dados_form["doc_tributos_federais_stat"] = $this->doc_tributos_federais_stat;
              $this->doc_cadin = "";  
              $this->doc_cadin_ul_name = "" ;  
              $this->doc_cadin_ul_type = "" ;  
              $this->nmgp_dados_form["doc_cadin"] = $this->doc_cadin;
              $this->doc_cadin_stat = "";  
              $this->nmgp_dados_form["doc_cadin_stat"] = $this->doc_cadin_stat;
              $this->doc_pgrs = "";  
              $this->doc_pgrs_ul_name = "" ;  
              $this->doc_pgrs_ul_type = "" ;  
              $this->nmgp_dados_form["doc_pgrs"] = $this->doc_pgrs;
              $this->doc_pgrs_stat = "";  
              $this->nmgp_dados_form["doc_pgrs_stat"] = $this->doc_pgrs_stat;
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dados_form'] = $this->nmgp_dados_form;
              $this->formatado = false;
          }
          if (($this->Embutida_form || $this->Embutida_multi) && isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key']))
          {
              foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['foreign_key'] as $sFKName => $sFKValue)
              {
                   if (isset($this->sc_conv_var[$sFKName]))
                   {
                       $sFKName = $this->sc_conv_var[$sFKName];
                   }
                  eval("\$this->" . $sFKName . " = \"" . $sFKValue . "\";");
              }
          }
      }  
//
//
//-- 
      if ($this->nmgp_opcao != "novo") 
      {
      }
      if (!isset($this->nmgp_refresh_fields)) 
      { 
          $this->nm_proc_onload();
      }
  }
        function initializeRecordState() {
                $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'] = array();
        }

        function storeRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'])) {
                        $this->initializeRecordState();
                }
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'][$sc_seq_vert])) {
                        $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'][$sc_seq_vert] = array();
                }

                $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'][$sc_seq_vert]['buttons'] = array(
                        'delete' => $this->nmgp_botoes['delete'],
                        'update' => $this->nmgp_botoes['update']
                );
        }

        function loadRecordState($sc_seq_vert = 0) {
                if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state']) || !isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'][$sc_seq_vert])) {
                        return;
                }

                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'][$sc_seq_vert]['buttons']['delete'])) {
                        $this->nmgp_botoes['delete'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'][$sc_seq_vert]['buttons']['delete'];
                }
                if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'][$sc_seq_vert]['buttons']['update'])) {
                        $this->nmgp_botoes['update'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['record_state'][$sc_seq_vert]['buttons']['update'];
                }
        }

// 
 function gera_icone($doc) 
 {
    $cam_icone = "";
    $path =  $this->Ini->root . $this->Ini->path_icones . "/";
    if (is_dir($path))
    {
        $nm_icones = nm_list_icon($path); 
        $nm_tipo = strtolower(substr($doc, strrpos($doc, ".") + 1));
        $nm_tipo = str_replace(array('docx', 'xlsx'), array('doc', 'xls'), $nm_tipo);
        if (isset($nm_icones[$nm_tipo]) && !empty($nm_icones[$nm_tipo]))
        {
            $cam_icone = $this->Ini->path_icones . "/" . $nm_icones[$nm_tipo];
        }
        else
        {
            $cam_icone = $this->Ini->path_icones . "/" . $nm_icones["default"];
        }
    }
    return $cam_icone;
 } 
//
 function nm_gera_html()
 {
    global
           $nm_url_saida, $nmgp_url_saida, $nm_saida_global, $nm_apl_dependente, $glo_subst, $sc_check_excl, $sc_check_incl, $nmgp_num_form, $NM_run_iframe;
     if ($this->Embutida_proc)
     {
         return;
     }
     if ($this->nmgp_form_show == 'off')
     {
         exit;
     }
      if (isset($NM_run_iframe) && $NM_run_iframe == 1)
      {
          $this->nmgp_botoes['exit'] = "off";
      }
     $HTTP_REFERER = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : ""; 
     $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
     $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['botoes'] = $this->nmgp_botoes;
     if ($this->nmgp_opcao != "recarga" && $this->nmgp_opcao != "muda_form")
     {
         $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opc_ant'] = $this->nmgp_opcao;
     }
     else
     {
         $this->nmgp_opcao = $this->nmgp_opc_ant;
     }
     if (!empty($this->Campos_Mens_erro)) 
     {
         $this->Erro->mensagem(__FILE__, __LINE__, "critica", $this->Campos_Mens_erro); 
         $this->Campos_Mens_erro = "";
     }
     if (($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "R") && $this->nm_flag_iframe && empty($this->nm_todas_criticas))
     {
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe_ajax']))
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['retorno_edit'] = array("edit", "");
          }
          else
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['retorno_edit'] .= "&nmgp_opcao=edit";
          }
          if ($this->sc_evento == "insert" && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "F")
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe_ajax']))
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['retorno_edit'] = array("edit", "fim");
              }
              else
              {
                  $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['retorno_edit'] .= "&rec=fim";
              }
          }
          $this->NM_close_db(); 
          $sJsParent = '';
          if ($this->NM_ajax_flag && isset($this->NM_ajax_info['param']['buffer_output']) && $this->NM_ajax_info['param']['buffer_output'])
          {
              if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe_ajax']))
              {
                  $this->NM_ajax_info['ajaxJavascript'][] = array("parent.ajax_navigate", $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['retorno_edit']);
              }
              else
              {
                  $sJsParent .= 'parent';
                  $this->NM_ajax_info['redir']['metodo'] = 'location';
                  $this->NM_ajax_info['redir']['action'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['retorno_edit'];
                  $this->NM_ajax_info['redir']['target'] = $sJsParent;
              }
              empresa_documentos_mob_pack_ajax_response();
              exit;
          }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

         <html><body>
         <script type="text/javascript">
<?php
    
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe_ajax']))
    {
        $opc = ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] == "F" && $this->sc_evento == "insert") ? "fim" : "";
        echo "parent.ajax_navigate('edit', '" .$opc . "');";
    }
    else
    {
        echo $sJsParent . "parent.location = '" . $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['retorno_edit'] . "';";
    }
?>
         </script>
         </body></html>
<?php
         exit;
     }
//-- 
   if ($this->doc_ficha_cadastral != "" && $this->doc_ficha_cadastral != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_ficha_cadastral, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_ficha_cadastral = 'sc_doc_ficha_cadastral_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_ficha_cadastral] = $this->doc_ficha_cadastral;
   } 
   if ($this->doc_licenca_ambiental != "" && $this->doc_licenca_ambiental != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_licenca_ambiental, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_licenca_ambiental = 'sc_doc_licenca_ambiental_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_licenca_ambiental] = $this->doc_licenca_ambiental;
   } 
   if ($this->doc_solicitacao_mao_obra != "" && $this->doc_solicitacao_mao_obra != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_solicitacao_mao_obra, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_solicitacao_mao_obra = 'sc_doc_solicitacao_mao_obra_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_solicitacao_mao_obra] = $this->doc_solicitacao_mao_obra;
   } 
   if ($this->doc_falencia != "" && $this->doc_falencia != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_falencia, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_falencia = 'sc_doc_falencia_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_falencia] = $this->doc_falencia;
   } 
   if ($this->doc_extrato_esocial != "" && $this->doc_extrato_esocial != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_extrato_esocial, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_extrato_esocial = 'sc_doc_extrato_esocial_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_extrato_esocial] = $this->doc_extrato_esocial;
   } 
   if ($this->doc_crf_fgts != "" && $this->doc_crf_fgts != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_crf_fgts, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_crf_fgts = 'sc_doc_crf_fgts_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_crf_fgts] = $this->doc_crf_fgts;
   } 
   if ($this->doc_estatuto != "" && $this->doc_estatuto != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_estatuto, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_estatuto = 'sc_doc_estatuto_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_estatuto] = $this->doc_estatuto;
   } 
   if ($this->doc_cndt != "" && $this->doc_cndt != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_cndt, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_cndt = 'sc_doc_cndt_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_cndt] = $this->doc_cndt;
   } 
   if ($this->doc_cedula_identidade != "" && $this->doc_cedula_identidade != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_cedula_identidade, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_cedula_identidade = 'sc_doc_cedula_identidade_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_cedula_identidade] = $this->doc_cedula_identidade;
   } 
   if ($this->doc_tributos_federais != "" && $this->doc_tributos_federais != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_tributos_federais, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_tributos_federais = 'sc_doc_tributos_federais_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_tributos_federais] = $this->doc_tributos_federais;
   } 
   if ($this->doc_cnpj != "" && $this->doc_cnpj != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_cnpj, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_cnpj = 'sc_doc_cnpj_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_cnpj] = $this->doc_cnpj;
   } 
   if ($this->doc_cadin != "" && $this->doc_cadin != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_cadin, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_cadin = 'sc_doc_cadin_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_cadin] = $this->doc_cadin;
   } 
   if ($this->doc_endereco != "" && $this->doc_endereco != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_endereco, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_endereco = 'sc_doc_endereco_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_endereco] = $this->doc_endereco;
   } 
   if ($this->doc_pgrs != "" && $this->doc_pgrs != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_pgrs, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_pgrs = 'sc_doc_pgrs_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_pgrs] = $this->doc_pgrs;
   } 
   if ($this->doc_ramo_atividade != "" && $this->doc_ramo_atividade != "none")   
   { 
       $sTmpExtension = pathinfo($this->doc_ramo_atividade, PATHINFO_EXTENSION);
       $sTmpExtension = null == $sTmpExtension ? '' : '.' . $sTmpExtension;
       $sTmpFile_doc_ramo_atividade = 'sc_doc_ramo_atividade_' . md5(mt_rand(1, 1000) . microtime() . session_id()) . $sTmpExtension;
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'] = array();
       }
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['download_filenames'][$sTmpFile_doc_ramo_atividade] = $this->doc_ramo_atividade;
   } 
        $this->initFormPages();
    include_once("empresa_documentos_mob_form0.php");
        $this->hideFormPages();
 }

        function initFormPages() {
        } // initFormPages

        function hideFormPages() {
        } // hideFormPages

    function form_format_readonly($field, $value)
    {
        $result = $value;

        $this->form_highlight_search($result, $field, $value);

        return $result;
    }

    function form_highlight_search(&$result, $field, $value)
    {
        if ($this->proc_fast_search) {
            $this->form_highlight_search_quicksearch($result, $field, $value);
        }
    }

    function form_highlight_search_quicksearch(&$result, $field, $value)
    {
        $searchOk = false;
        if ('SC_all_Cmp' == $this->nmgp_fast_search && in_array($field, array("doc_ficha_cadastral", "doc_licenca_ambiental", "doc_solicitacao_mao_obra", "doc_falencia", "doc_extrato_esocial", "doc_crf_fgts", "doc_estatuto", "doc_cndt", "doc_cedula_identidade", "doc_tributos_federais", "doc_cnpj", "doc_cadin", "doc_endereco", "doc_pgrs", "doc_ramo_atividade"))) {
            $searchOk = true;
        }
        elseif ($field == $this->nmgp_fast_search && in_array($field, array("doc_ficha_cadastral", "doc_licenca_ambiental", "doc_solicitacao_mao_obra", "doc_falencia", "doc_extrato_esocial", "doc_crf_fgts", "doc_estatuto", "doc_cndt", "doc_cedula_identidade", "doc_tributos_federais", "doc_cnpj", "doc_cadin", "doc_endereco", "doc_pgrs", "doc_ramo_atividade"))) {
            $searchOk = true;
        }

        if (!$searchOk || '' == $this->nmgp_arg_fast_search) {
            return;
        }

        $htmlIni = '<div class="highlight" style="background-color: #fafaca; display: inline-block">';
        $htmlFim = '</div>';

        if ('qp' == $this->nmgp_cond_fast_search) {
            $keywords = preg_quote($this->nmgp_arg_fast_search, '/');
            $result = preg_replace('/'. $keywords .'/i', $htmlIni . '$0' . $htmlFim, $result);
        } elseif ('eq' == $this->nmgp_cond_fast_search) {
            if (strcasecmp($this->nmgp_arg_fast_search, $value) == 0) {
                $result = $htmlIni. $result .$htmlFim;
            }
        }
    }


    function form_encode_input($string)
    {
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['table_refresh']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['table_refresh'])
        {
            return NM_encode_input(NM_encode_input($string));
        }
        else
        {
            return NM_encode_input($string);
        }
    } // form_encode_input


    function scCsrfGetToken()
    {
        if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['csrf_token']))
        {
            $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['csrf_token'] = $this->scCsrfGenerateToken();
        }

        return $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['csrf_token'];
    }

    function scCsrfGenerateToken()
    {
        $aSources = array(
            'abcdefghijklmnopqrstuvwxyz',
            'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
            '1234567890',
            '!@$*()-_[]{},.;:'
        );

        $sRandom = '';

        $aSourcesSizes = array();
        $iSourceSize   = sizeof($aSources) - 1;
        for ($i = 0; $i <= $iSourceSize; $i++)
        {
            $aSourcesSizes[$i] = strlen($aSources[$i]) - 1;
        }

        for ($i = 0; $i < 64; $i++)
        {
            $iSource = $this->scCsrfRandom(0, $iSourceSize);
            $sRandom .= substr($aSources[$iSource], $this->scCsrfRandom(0, $aSourcesSizes[$iSource]), 1);
        }

        return $sRandom;
    }

    function scCsrfRandom($iMin, $iMax)
    {
        return mt_rand($iMin, $iMax);
    }

        function addUrlParam($url, $param, $value) {
                $urlParts  = explode('?', $url);
                $urlParams = isset($urlParts[1]) ? explode('&', $urlParts[1]) : array();
                $objParams = array();
                foreach ($urlParams as $paramInfo) {
                        $paramParts = explode('=', $paramInfo);
                        $objParams[ $paramParts[0] ] = isset($paramParts[1]) ? $paramParts[1] : '';
                }
                $objParams[$param] = $value;
                $urlParams = array();
                foreach ($objParams as $paramName => $paramValue) {
                        $urlParams[] = $paramName . '=' . $paramValue;
                }
                return $urlParts[0] . '?' . implode('&', $urlParams);
        }
 function allowedCharsCharset($charlist)
 {
     if ($_SESSION['scriptcase']['charset'] != 'UTF-8')
     {
         $charlist = NM_conv_charset($charlist, $_SESSION['scriptcase']['charset'], 'UTF-8');
     }
     return str_replace("'", "\'", $charlist);
 }

function sc_file_size($file, $format = false)
{
    if ('' == $file) {
        return '';
    }
    if (!@is_file($file)) {
        return '';
    }
    $fileSize = @filesize($file);
    if ($format) {
        $suffix = '';
        if (1024 >= $fileSize) {
            $fileSize /= 1024;
            $suffix    = ' KB';
        }
        if (1024 >= $fileSize) {
            $fileSize /= 1024;
            $suffix    = ' MB';
        }
        if (1024 >= $fileSize) {
            $fileSize /= 1024;
            $suffix    = ' GB';
        }
        $fileSize = $fileSize . $suffix;
    }
    return $fileSize;
}


 function new_date_format($type, $field)
 {
     $new_date_format_out = '';

     if ('DT' == $type)
     {
         $date_format  = $this->field_config[$field]['date_format'];
         $date_sep     = $this->field_config[$field]['date_sep'];
         $date_display = $this->field_config[$field]['date_display'];
         $time_format  = '';
         $time_sep     = '';
         $time_display = '';
     }
     elseif ('DH' == $type)
     {
         $date_format  = false !== strpos($this->field_config[$field]['date_format'] , ';') ? substr($this->field_config[$field]['date_format'] , 0, strpos($this->field_config[$field]['date_format'] , ';')) : $this->field_config[$field]['date_format'];
         $date_sep     = $this->field_config[$field]['date_sep'];
         $date_display = false !== strpos($this->field_config[$field]['date_display'], ';') ? substr($this->field_config[$field]['date_display'], 0, strpos($this->field_config[$field]['date_display'], ';')) : $this->field_config[$field]['date_display'];
         $time_format  = false !== strpos($this->field_config[$field]['date_format'] , ';') ? substr($this->field_config[$field]['date_format'] , strpos($this->field_config[$field]['date_format'] , ';') + 1) : '';
         $time_sep     = $this->field_config[$field]['time_sep'];
         $time_display = false !== strpos($this->field_config[$field]['date_display'], ';') ? substr($this->field_config[$field]['date_display'], strpos($this->field_config[$field]['date_display'], ';') + 1) : '';
     }
     elseif ('HH' == $type)
     {
         $date_format  = '';
         $date_sep     = '';
         $date_display = '';
         $time_format  = $this->field_config[$field]['date_format'];
         $time_sep     = $this->field_config[$field]['time_sep'];
         $time_display = $this->field_config[$field]['date_display'];
     }

     if ('DT' == $type || 'DH' == $type)
     {
         $date_array = array();
         $date_index = 0;
         $date_ult   = '';
         for ($i = 0; $i < strlen($date_format); $i++)
         {
             $char = strtolower(substr($date_format, $i, 1));
             if (in_array($char, array('d', 'm', 'y', 'a')))
             {
                 if ('a' == $char)
                 {
                     $char = 'y';
                 }
                 if ($char == $date_ult)
                 {
                     $date_array[$date_index] .= $char;
                 }
                 else
                 {
                     if ('' != $date_ult)
                     {
                         $date_index++;
                     }
                     $date_array[$date_index] = $char;
                 }
             }
             $date_ult = $char;
         }

         $disp_array = array();
         $date_index = 0;
         $date_ult   = '';
         for ($i = 0; $i < strlen($date_display); $i++)
         {
             $char = strtolower(substr($date_display, $i, 1));
             if (in_array($char, array('d', 'm', 'y', 'a')))
             {
                 if ('a' == $char)
                 {
                     $char = 'y';
                 }
                 if ($char == $date_ult)
                 {
                     $disp_array[$date_index] .= $char;
                 }
                 else
                 {
                     if ('' != $date_ult)
                     {
                         $date_index++;
                     }
                     $disp_array[$date_index] = $char;
                 }
             }
             $date_ult = $char;
         }

         $date_final = array();
         foreach ($date_array as $date_part)
         {
             if (in_array($date_part, $disp_array))
             {
                 $date_final[] = $date_part;
             }
         }

         $date_format = implode($date_sep, $date_final);
     }
     if ('HH' == $type || 'DH' == $type)
     {
         $time_array = array();
         $time_index = 0;
         $time_ult   = '';
         for ($i = 0; $i < strlen($time_format); $i++)
         {
             $char = strtolower(substr($time_format, $i, 1));
             if (in_array($char, array('h', 'i', 's')))
             {
                 if ($char == $time_ult)
                 {
                     $time_array[$time_index] .= $char;
                 }
                 else
                 {
                     if ('' != $time_ult)
                     {
                         $time_index++;
                     }
                     $time_array[$time_index] = $char;
                 }
             }
             $time_ult = $char;
         }

         $disp_array = array();
         $time_index = 0;
         $time_ult   = '';
         for ($i = 0; $i < strlen($time_display); $i++)
         {
             $char = strtolower(substr($time_display, $i, 1));
             if (in_array($char, array('h', 'i', 's')))
             {
                 if ($char == $time_ult)
                 {
                     $disp_array[$time_index] .= $char;
                 }
                 else
                 {
                     if ('' != $time_ult)
                     {
                         $time_index++;
                     }
                     $disp_array[$time_index] = $char;
                 }
             }
             $time_ult = $char;
         }

         $time_final = array();
         foreach ($time_array as $time_part)
         {
             if (in_array($time_part, $disp_array))
             {
                 $time_final[] = $time_part;
             }
         }

         $time_format = implode($time_sep, $time_final);
     }

     if ('DT' == $type)
     {
         $old_date_format = $date_format;
     }
     elseif ('DH' == $type)
     {
         $old_date_format = $date_format . ';' . $time_format;
     }
     elseif ('HH' == $type)
     {
         $old_date_format = $time_format;
     }

     for ($i = 0; $i < strlen($old_date_format); $i++)
     {
         $char = substr($old_date_format, $i, 1);
         if ('/' == $char)
         {
             $new_date_format_out .= $date_sep;
         }
         elseif (':' == $char)
         {
             $new_date_format_out .= $time_sep;
         }
         else
         {
             $new_date_format_out .= $char;
         }
     }

     $this->field_config[$field]['date_format'] = $new_date_format_out;
     if ('DH' == $type)
     {
         $new_date_format_out                                  = explode(';', $new_date_format_out);
         $this->field_config[$field]['date_format_js']        = $new_date_format_out[0];
         $this->field_config[$field . '_hora']['date_format'] = $new_date_format_out[1];
         $this->field_config[$field . '_hora']['time_sep']    = $this->field_config[$field]['time_sep'];
     }
 } // new_date_format

   function SC_fast_search($in_fields, $arg_search, $data_search)
   {
      $fields = (strpos($in_fields, "SC_all_Cmp") !== false) ? array("SC_all_Cmp") : explode(";", $in_fields);
      $this->NM_case_insensitive = false;
      if (empty($data_search)) 
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total']);
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['fast_search']);
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_detal'])) 
          {
              $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter'] = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_detal'];
          }
          if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['empty_filter'])
          {
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['empty_filter']);
              $this->NM_ajax_info['empty_filter'] = 'ok';
              empresa_documentos_mob_pack_ajax_response();
              exit;
          }
          return;
      }
      $comando = "";
      if ($_SESSION['scriptcase']['charset'] != "UTF-8" && NM_is_utf8($data_search))
      {
          $data_search = NM_conv_charset($data_search, $_SESSION['scriptcase']['charset'], "UTF-8");
      }
      $sv_data = $data_search;
      foreach ($fields as $field) {
          if ($field == "SC_all_Cmp" || $field == "doc_ficha_cadastral") 
          {
              $this->SC_monta_condicao($comando, "doc_ficha_cadastral", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_licenca_ambiental") 
          {
              $this->SC_monta_condicao($comando, "doc_licenca_ambiental", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_solicitacao_mao_obra") 
          {
              $this->SC_monta_condicao($comando, "doc_solicitacao_mao_obra", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_falencia") 
          {
              $this->SC_monta_condicao($comando, "doc_falencia", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_extrato_esocial") 
          {
              $this->SC_monta_condicao($comando, "doc_extrato_esocial", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_crf_fgts") 
          {
              $this->SC_monta_condicao($comando, "doc_crf_fgts", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_estatuto") 
          {
              $this->SC_monta_condicao($comando, "doc_estatuto", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_cndt") 
          {
              $this->SC_monta_condicao($comando, "doc_cndt", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_cedula_identidade") 
          {
              $this->SC_monta_condicao($comando, "doc_cedula_identidade", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_tributos_federais") 
          {
              $this->SC_monta_condicao($comando, "doc_tributos_federais", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_cnpj") 
          {
              $this->SC_monta_condicao($comando, "doc_cnpj", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_cadin") 
          {
              $this->SC_monta_condicao($comando, "doc_cadin", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_endereco") 
          {
              $this->SC_monta_condicao($comando, "doc_endereco", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_pgrs") 
          {
              $this->SC_monta_condicao($comando, "doc_pgrs", $arg_search, $data_search, "VARCHAR", false);
          }
          if ($field == "SC_all_Cmp" || $field == "doc_ramo_atividade") 
          {
              $this->SC_monta_condicao($comando, "doc_ramo_atividade", $arg_search, $data_search, "VARCHAR", false);
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_detal']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_detal']) && !empty($comando)) 
      {
          $comando = $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_detal'] . " and (" .  $comando . ")";
      }
      if (empty($comando)) 
      {
          $comando = " 1 <> 1 "; 
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter_form']) && '' != $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter_form'])
      {
          $sc_where = " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter_form'] . " and ((sol_id = " . $_SESSION['SOLICITACAO'] . ")) and (" . $comando . ")";
      }
      else
      {
          $sc_where = " where (sol_id = " . $_SESSION['SOLICITACAO'] . ") and (" . $comando . ")";
      }
      $nmgp_select = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela . $sc_where; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $rt = $this->Db->Execute($nmgp_select) ; 
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
          $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
          exit ; 
      }  
      $qt_geral_reg_empresa_documentos_mob = isset($rt->fields[0]) ? $rt->fields[0] - 1 : 0; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['total'] = $qt_geral_reg_empresa_documentos_mob;
      $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['where_filter'] = $comando;
      $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['fast_search'][0] = $field;
      $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['fast_search'][1] = $arg_search;
      $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['fast_search'][2] = $sv_data;
      $rt->Close(); 
      if (isset($rt->fields[0]) && $rt->fields[0] > 0 &&  isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['empty_filter']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['empty_filter'])
      {
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['empty_filter']);
          $this->NM_ajax_info['empty_filter'] = 'ok';
          empresa_documentos_mob_pack_ajax_response();
          exit;
      }
      elseif (!isset($rt->fields[0]) || $rt->fields[0] == 0)
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['empty_filter'] = true;
          $this->NM_ajax_info['empty_filter'] = 'ok';
          empresa_documentos_mob_pack_ajax_response();
          exit;
      }
   }
   function SC_monta_condicao(&$comando, $nome, $condicao, $campo, $tp_campo="", $tp_unaccent=false)
   {
      $nm_aspas   = "'";
      $nm_aspas1  = "'";
      $nm_numeric = array();
      $Nm_datas   = array();
      $nm_esp_postgres = array();
      $campo_join = strtolower(str_replace(".", "_", $nome));
      $nm_ini_lower = "";
      $nm_fim_lower = "";
      $Nm_accent = $this->Ini->Nm_accent_no;
      if ($tp_unaccent) {
          $Nm_accent = $this->Ini->Nm_accent_yes;
      }
      $nm_numeric[] = "sol_id";$nm_numeric[] = "doc_ficha_cadastral_stat";$nm_numeric[] = "doc_solicitacao_mao_obra_stat";$nm_numeric[] = "doc_extrato_esocial_stat";$nm_numeric[] = "doc_estatuto_stat";$nm_numeric[] = "doc_cedula_identidade_stat";$nm_numeric[] = "doc_cnpj_stat";$nm_numeric[] = "doc_endereco_stat";$nm_numeric[] = "doc_ramo_atividade_stat";$nm_numeric[] = "doc_licenca_ambiental_stat";$nm_numeric[] = "doc_falencia_stat";$nm_numeric[] = "doc_crf_fgts_stat";$nm_numeric[] = "doc_cndt_stat";$nm_numeric[] = "doc_tributos_federais_stat";$nm_numeric[] = "doc_cadin_stat";$nm_numeric[] = "doc_pgrs_stat";
      if (in_array($campo_join, $nm_numeric))
      {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['decimal_db'] == ".")
         {
             $nm_aspas  = "";
             $nm_aspas1 = "";
         }
         if (is_array($campo))
         {
             foreach ($campo as $Ind => $Cmp)
             {
                if (!is_numeric($Cmp))
                {
                    return;
                }
                if ($Cmp == "")
                {
                    $campo[$Ind] = 0;
                }
             }
         }
         else
         {
             if (!is_numeric($campo))
             {
                 return;
             }
             if ($campo == "")
             {
                $campo = 0;
             }
         }
      }
         if (in_array($campo_join, $nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP"))
         {
             $nome      = "CAST ($nome AS TEXT)";
             $nm_aspas  = "'";
             $nm_aspas1 = "'";
         }
         if (in_array($campo_join, $nm_esp_postgres) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
         {
             $nome      = "CAST ($nome AS TEXT)";
             $nm_aspas  = "'";
             $nm_aspas1 = "'";
         }
         if (in_array($campo_join, $nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP"))
         {
             $nome      = "CAST ($nome AS VARCHAR)";
             $nm_aspas  = "'";
             $nm_aspas1 = "'";
         }
         if (in_array($campo_join, $nm_numeric) && in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_progress) && (strtoupper($condicao) == "II" || strtoupper($condicao) == "QP" || strtoupper($condicao) == "NP"))
         {
             $nome      = "CAST ($nome AS VARCHAR(255))";
             $nm_aspas  = "'";
             $nm_aspas1 = "'";
         }
         $comando .= (!empty($comando) ? " or " : "");
         if (is_array($campo))
         {
             $prep = "";
             foreach ($campo as $Ind => $Cmp)
             {
                 $prep .= (!empty($prep)) ? "," : "";
                 $Cmp   = substr($this->Db->qstr($Cmp), 1, -1);
                 $prep .= $nm_ini_lower . $nm_aspas . $Cmp . $nm_aspas1 . $nm_fim_lower;
             }
             $prep .= (empty($prep)) ? $nm_aspas . $nm_aspas1 : "";
             $comando .= $nm_ini_lower . $nome . $nm_fim_lower . " in (" . $prep . ")";
             return;
         }
         $campo  = substr($this->Db->qstr($campo), 1, -1);
         $cond_tst = strtoupper($condicao);
         if ($cond_tst == "II" || $cond_tst == "QP" || $cond_tst == "NP")
         {
             if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && $this->NM_case_insensitive)
             {
                 $op_like      = " ilike ";
                 $nm_ini_lower = "";
                 $nm_fim_lower = "";
             }
             else
             {
                 $op_like = " like ";
             }
         }
         switch ($cond_tst)
         {
            case "EQ":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " = " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "II":     // 
               $comando        .= $nm_ini_lower . $Nm_accent['cmp_i'] . $nome . $Nm_accent['cmp_f'] . $nm_fim_lower . $Nm_accent['cmp_apos'] . $op_like . $nm_ini_lower . "'" . $Nm_accent['arg_i'] . $campo . $Nm_accent['arg_f'] . "%'" . $nm_fim_lower . $Nm_accent['arg_apos'];
            break;
            case "QP":     // 
               $comando        .= $nm_ini_lower . $Nm_accent['cmp_i'] . $nome . $Nm_accent['cmp_f'] . $nm_fim_lower . $Nm_accent['cmp_apos'] . $op_like . $nm_ini_lower . "'%" . $Nm_accent['arg_i'] . $campo . $Nm_accent['arg_f'] . "%'" . $nm_fim_lower . $Nm_accent['arg_apos'];
            break;
            case "NP":     // 
               $comando        .= $nm_ini_lower . $Nm_accent['cmp_i'] . $nome . $Nm_accent['cmp_f'] . $nm_fim_lower . $Nm_accent['cmp_apos'] . " not" . $op_like . $nm_ini_lower . "'%" . $Nm_accent['arg_i'] . $campo . $Nm_accent['arg_f'] . "%'" . $nm_fim_lower . $Nm_accent['arg_apos'];
            break;
            case "DF":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <> " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "GT":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " > " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "GE":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " >= " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "LT":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " < " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
            case "LE":     // 
               $comando        .= $nm_ini_lower . $nome . $nm_fim_lower . " <= " . $nm_ini_lower . $nm_aspas . $campo . $nm_aspas1 . $nm_fim_lower;
            break;
         }
   }
function nmgp_redireciona($tipo=0)
{
   global $nm_apl_dependente;
   if (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $_SESSION['scriptcase']['sc_tp_saida'] != "D" && $nm_apl_dependente != 1) 
   {
       $nmgp_saida_form = $_SESSION['scriptcase']['nm_sc_retorno'];
   }
   else
   {
       $nmgp_saida_form = $_SESSION['scriptcase']['sc_url_saida'][$this->Ini->sc_page];
   }
   if ($tipo == 2)
   {
       $nmgp_saida_form = "empresa_documentos_mob_fim.php";
   }
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['redir']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['redir'] == 'redir')
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']);
   }
   unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['opc_ant']);
   if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['nm_run_menu']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['nm_run_menu'] == 1)
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['nm_run_menu'] = 2;
       $nmgp_saida_form = "empresa_documentos_mob_fim.php";
   }
   $diretorio = explode("/", $nmgp_saida_form);
   $cont = count($diretorio);
   $apl = $diretorio[$cont - 1];
   $apl = str_replace(".php", "", $apl);
   $pos = strpos($apl, "?");
   if ($pos !== false)
   {
       $apl = substr($apl, 0, $pos);
   }
   if ($tipo != 1 && $tipo != 2)
   {
       unset($_SESSION['sc_session'][$this->Ini->sc_page][$apl]['where_orig']);
   }
   if ($this->NM_ajax_flag)
   {
       $sTarget = '_self';
       $this->NM_ajax_info['redir']['metodo']              = 'post';
       $this->NM_ajax_info['redir']['action']              = $nmgp_saida_form;
       $this->NM_ajax_info['redir']['target']              = $sTarget;
       $this->NM_ajax_info['redir']['script_case_init']    = $this->Ini->sc_page;
       if (0 == $tipo)
       {
           $this->NM_ajax_info['redir']['nmgp_url_saida'] = $this->nm_location;
       }
       empresa_documentos_mob_pack_ajax_response();
       exit;
   }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

   <HTML>
   <HEAD>
    <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php

   if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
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
   </HEAD>
   <BODY>
   <FORM name="form_ok" method="POST" action="<?php echo $this->form_encode_input($nmgp_saida_form); ?>" target="_self">
<?php
   if ($tipo == 0)
   {
?>
     <INPUT type="hidden" name="nmgp_url_saida" value="<?php echo $this->form_encode_input($this->nm_location); ?>"> 
<?php
   }
?>
     <INPUT type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
   </FORM>
   <SCRIPT type="text/javascript">
      bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
      function scLigEditLookupCall()
      {
<?php
   if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['sc_modal'])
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
if ($tipo == 2 && isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['masterValue']);
?>
}
<?php
    }
}
?>
      document.form_ok.submit();
   </SCRIPT>
   </BODY>
   </HTML>
<?php
  exit;
}
    function sc_ajax_alert($sMessage, $params = array())
    {
        if ($this->NM_ajax_flag)
        {
            $this->NM_ajax_info['ajaxAlert']['message'] = NM_charset_to_utf8($sMessage);
            $this->NM_ajax_info['ajaxAlert']['params']  = $this->sc_ajax_alert_params($params);
        }
    } // sc_ajax_alert

    function sc_ajax_alert_params($params)
    {
        $paramList = array();
        foreach ($params as $paramName => $paramValue)
        {
            if (in_array($paramName, array('title', 'timer', 'confirmButtonText', 'confirmButtonFA', 'confirmButtonFAPos', 'cancelButtonText', 'cancelButtonFA', 'cancelButtonFAPos', 'footer', 'width', 'padding', 'position')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif (in_array($paramName, array('showConfirmButton', 'showCancelButton', 'toast')) && in_array($paramValue, array(true, false)))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('position' == $paramName && in_array($paramValue, array('top', 'top-start', 'top-end', 'center', 'center-start', 'center-end', 'bottom', 'bottom-start', 'bottom-end')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('type' == $paramName && in_array($paramValue, array('warning', 'error', 'success', 'info', 'question')))
            {
                $paramList[$paramName] = NM_charset_to_utf8($paramValue);
            }
            elseif ('background' == $paramName)
            {
                $paramList[$paramName] = $this->sc_ajax_alert_image(NM_charset_to_utf8($paramValue));
            }
        }
        return $paramList;
    } // sc_ajax_alert_params

    function sc_ajax_alert_image($background)
    {
        $image_param = $background;
        preg_match_all('/url\(([\s])?(["|\'])?(.*?)(["|\'])?([\s])?\)/i', $background, $matches, PREG_PATTERN_ORDER);
        if (isset($matches[3])) {
            foreach ($matches[3] as $match) {
                if ('http:' != substr($match, 0, 5) && 'https:' != substr($match, 0, 6) && '/' != substr($match, 0, 1)) {
                    $image_param = str_replace($match, "{$this->Ini->path_img_global}/{$match}", $image_param);
                }
            }
        }
        return $image_param;
    } // sc_ajax_alert_image
    function getButtonIds($buttonName) {
        switch ($buttonName) {
            case "help":
                return array("sc_b_hlp_t");
                break;
            case "exit":
                return array("sc_b_sai_t.sc-unique-btn-1", "sc_b_sai_t.sc-unique-btn-3", "sc_b_sai_t.sc-unique-btn-11", "sc_b_sai_t.sc-unique-btn-13", "sc_b_sai_t.sc-unique-btn-2", "sc_b_sai_t.sc-unique-btn-12");
                break;
            case "update":
                return array("sc_b_upd_t.sc-unique-btn-4", "sc_b_upd_b.sc-unique-btn-5", "sc_b_upd_t.sc-unique-btn-8");
                break;
            case "new":
                return array("sc_b_new_t.sc-unique-btn-6");
                break;
            case "insert":
                return array("sc_b_ins_t.sc-unique-btn-7");
                break;
            case "delete":
                return array("sc_b_del_t.sc-unique-btn-9");
                break;
            case "breload":
                return array("sc_b_reload_t.sc-unique-btn-10");
                break;
            case "first":
                return array("sc_b_ini_b.sc-unique-btn-14");
                break;
            case "back":
                return array("sc_b_ret_b.sc-unique-btn-15");
                break;
            case "forward":
                return array("sc_b_avc_b.sc-unique-btn-16");
                break;
            case "last":
                return array("sc_b_fim_b.sc-unique-btn-17");
                break;
        }

        return array($buttonName);
    } // getButtonIds

    function displayAppHeader()
    {
        if ($this->Embutida_call) {
            return;
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['mostra_cab']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos']['mostra_cab'] == "N") {
            return;
        }
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['under_dashboard'] && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['compact_mode'] && !$_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['dashboard_info']['maximized']) {
            return;
        }
        if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['link_info']['compact_mode']) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['link_info']['compact_mode']) {
            return;
        }
?>
    <tr><td class="sc-app-header">
<style>
    .scMenuTHeaderFont img, .scGridHeaderFont img , .scFormHeaderFont img , .scTabHeaderFont img , .scContainerHeaderFont img , .scFilterHeaderFont img { height:23px;}
</style>
<div class="scFormHeader" style="height: 54px; padding: 17px 15px; box-sizing: border-box;margin: -1px 0px 0px 0px;width: 100%;">
    <div class="scFormHeaderFont" style="float: left; text-transform: uppercase;"><?php if ($this->nmgp_opcao == "novo") { echo "Documentos Obrigatórios - Somente PDF"; } else { echo "Documentos Obrigatórios - Somente PDF"; } ?></div>
    <div class="scFormHeaderFont" style="float: right;"></div>
</div>
    </td></tr>
<?php
    }

    function displayAppFooter()
    {
    }

    function displayAppToolbars()
    {
        if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['run_iframe'] != "R") {
        } else {
            return false;
        }
        return true;
    } // displayAppToolbars

    function displayTopToolbar()
    {
        if (!$this->displayAppToolbars()) {
            return;
        }
    } // displayTopToolbar

    function displayBottomToolbar()
    {
        if (!$this->displayAppToolbars()) {
            return;
        }
    } // displayBottomToolbar

    function scGetColumnOrderRule($fieldName, &$orderColName, &$orderColOrient, &$orderColRule)
    {
        $sortRule = 'nosort';
        if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['ordem_cmp'] == $fieldName) {
            $orderColName = $fieldName;
            if ($_SESSION['sc_session'][$this->Ini->sc_page]['empresa_documentos_mob']['ordem_ord'] == " desc") {
                $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
                $orderColRule = $sortRule = 'desc';
            } else {
                $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
                $orderColRule = $sortRule = 'asc';
            }
        }
        return $sortRule;
    }

    function scGetColumnOrderIcon($fieldName, $sortRule)
    {        if ('desc' == $sortRule) {
            return "<img src=\"" . $this->Ini->path_img_global . "/" . $this->Ini->Label_sort_desc . "\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-" . $fieldName . "\" />";
        } elseif ('asc' == $sortRule) {
            return "<img src=\"" . $this->Ini->path_img_global . "/" . $this->Ini->Label_sort_asc . "\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-" . $fieldName . "\" />";
        } elseif ('' != $this->Ini->Label_sort) {
            return "<img src=\"" . $this->Ini->path_img_global . "/" . $this->Ini->Label_sort . "\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-" . $fieldName . "\" />";
        } else {
            return '';
        }
    }

    function scIsFieldNumeric($fieldName)
    {
        switch ($fieldName) {
            case "sol_id":
                return true;
            case "doc_ficha_cadastral_stat":
                return true;
            case "doc_solicitacao_mao_obra_stat":
                return true;
            case "doc_extrato_esocial_stat":
                return true;
            case "doc_estatuto_stat":
                return true;
            case "doc_cedula_identidade_stat":
                return true;
            case "doc_cnpj_stat":
                return true;
            case "doc_endereco_stat":
                return true;
            case "doc_ramo_atividade_stat":
                return true;
            case "doc_licenca_ambiental_stat":
                return true;
            case "doc_falencia_stat":
                return true;
            case "doc_crf_fgts_stat":
                return true;
            case "doc_cndt_stat":
                return true;
            case "doc_tributos_federais_stat":
                return true;
            case "doc_cadin_stat":
                return true;
            case "doc_pgrs_stat":
                return true;
            default:
                return false;
        }
        return false;
    }

    function scGetDefaultFieldOrder($fieldName)
    {
        switch ($fieldName) {
            case "sol_id":
                return 'desc';
            case "doc_ficha_cadastral_stat":
                return 'desc';
            case "doc_solicitacao_mao_obra_stat":
                return 'desc';
            case "doc_extrato_esocial_stat":
                return 'desc';
            case "doc_estatuto_stat":
                return 'desc';
            case "doc_cedula_identidade_stat":
                return 'desc';
            case "doc_cnpj_stat":
                return 'desc';
            case "doc_endereco_stat":
                return 'desc';
            case "doc_ramo_atividade_stat":
                return 'desc';
            case "doc_licenca_ambiental_stat":
                return 'desc';
            case "doc_falencia_stat":
                return 'desc';
            case "doc_crf_fgts_stat":
                return 'desc';
            case "doc_cndt_stat":
                return 'desc';
            case "doc_tributos_federais_stat":
                return 'desc';
            case "doc_cadin_stat":
                return 'desc';
            case "doc_pgrs_stat":
                return 'desc';
            default:
                return 'asc';
        }
        return 'asc';
    }
}
?>
