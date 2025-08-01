
function scJQGeneralAdd() {
  scLoadScInput('input:text.sc-js-input');
  scLoadScInput('input:password.sc-js-input');
  scLoadScInput('input:checkbox.sc-js-input');
  scLoadScInput('input:radio.sc-js-input');
  scLoadScInput('select.sc-js-input');
  scLoadScInput('textarea.sc-js-input');

} // scJQGeneralAdd

function scFocusField(sField) {
  var $oField = $('#id_sc_field_' + sField);

  if (0 == $oField.length) {
    $oField = $('input[name=' + sField + ']');
  }

  if (0 == $oField.length && document.F1.elements[sField]) {
    $oField = $(document.F1.elements[sField]);
  }

  if ($("#id_ac_" + sField).length > 0) {
    if ($oField.hasClass("select2-hidden-accessible")) {
      if (false == scSetFocusOnField($oField)) {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
    else {
      if (false == scSetFocusOnField($oField)) {
        if (false == scSetFocusOnField($("#id_ac_" + sField))) {
          setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
        }
      }
      else {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
  }
  else {
    setTimeout(function() { scSetFocusOnField($oField); }, 500);
  }
} // scFocusField

function scSetFocusOnField($oField) {
  if ($oField.length > 0 && $oField[0].offsetHeight > 0 && $oField[0].offsetWidth > 0 && !$oField[0].disabled) {
    $oField[0].focus();
    return true;
  }
  return false;
} // scSetFocusOnField

function scEventControl_init(iSeqRow) {
  scEventControl_data["doc_ficha_cadastral" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_ficha_cadastral" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_ficha_cadastral_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_solicitacao_mao_obra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_solicitacao" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_solicitacao_mao_obra_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_extrato_esocial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_extrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_extrato_esocial_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_estatuto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_estatuto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_estatuto_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cedula_identidade" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_identidade" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cedula_identidade_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cnpj" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_cnpj" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cnpj_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_endereco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_endereco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_endereco_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_ramo_atividade" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_ramo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_ramo_atividade_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_licenca_ambiental" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_licenca_ambiental" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_licenca_ambiental_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_falencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_falencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_falencia_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_crf_fgts" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_crf_fgts" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_crf_fgts_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cndt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_cndt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cndt_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_tributos_federais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_tributos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_tributos_federais_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cadin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_cadin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cadin_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_pgrs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pdf_pgrs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_pgrs_stat" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["doc_ficha_cadastral" + iSeqRow] && scEventControl_data["doc_ficha_cadastral" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_ficha_cadastral" + iSeqRow] && scEventControl_data["doc_ficha_cadastral" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_ficha_cadastral" + iSeqRow] && scEventControl_data["pdf_ficha_cadastral" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_ficha_cadastral" + iSeqRow] && scEventControl_data["pdf_ficha_cadastral" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_ficha_cadastral_stat" + iSeqRow] && scEventControl_data["doc_ficha_cadastral_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_ficha_cadastral_stat" + iSeqRow] && scEventControl_data["doc_ficha_cadastral_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_solicitacao_mao_obra" + iSeqRow] && scEventControl_data["doc_solicitacao_mao_obra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_solicitacao_mao_obra" + iSeqRow] && scEventControl_data["doc_solicitacao_mao_obra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_solicitacao" + iSeqRow] && scEventControl_data["pdf_solicitacao" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_solicitacao" + iSeqRow] && scEventControl_data["pdf_solicitacao" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_solicitacao_mao_obra_stat" + iSeqRow] && scEventControl_data["doc_solicitacao_mao_obra_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_solicitacao_mao_obra_stat" + iSeqRow] && scEventControl_data["doc_solicitacao_mao_obra_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_extrato_esocial" + iSeqRow] && scEventControl_data["doc_extrato_esocial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_extrato_esocial" + iSeqRow] && scEventControl_data["doc_extrato_esocial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_extrato" + iSeqRow] && scEventControl_data["pdf_extrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_extrato" + iSeqRow] && scEventControl_data["pdf_extrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_extrato_esocial_stat" + iSeqRow] && scEventControl_data["doc_extrato_esocial_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_extrato_esocial_stat" + iSeqRow] && scEventControl_data["doc_extrato_esocial_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_estatuto" + iSeqRow] && scEventControl_data["doc_estatuto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_estatuto" + iSeqRow] && scEventControl_data["doc_estatuto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_estatuto" + iSeqRow] && scEventControl_data["pdf_estatuto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_estatuto" + iSeqRow] && scEventControl_data["pdf_estatuto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_estatuto_stat" + iSeqRow] && scEventControl_data["doc_estatuto_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_estatuto_stat" + iSeqRow] && scEventControl_data["doc_estatuto_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_cedula_identidade" + iSeqRow] && scEventControl_data["doc_cedula_identidade" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_cedula_identidade" + iSeqRow] && scEventControl_data["doc_cedula_identidade" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_identidade" + iSeqRow] && scEventControl_data["pdf_identidade" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_identidade" + iSeqRow] && scEventControl_data["pdf_identidade" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_cedula_identidade_stat" + iSeqRow] && scEventControl_data["doc_cedula_identidade_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_cedula_identidade_stat" + iSeqRow] && scEventControl_data["doc_cedula_identidade_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_cnpj" + iSeqRow] && scEventControl_data["doc_cnpj" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_cnpj" + iSeqRow] && scEventControl_data["doc_cnpj" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_cnpj" + iSeqRow] && scEventControl_data["pdf_cnpj" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_cnpj" + iSeqRow] && scEventControl_data["pdf_cnpj" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_cnpj_stat" + iSeqRow] && scEventControl_data["doc_cnpj_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_cnpj_stat" + iSeqRow] && scEventControl_data["doc_cnpj_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_endereco" + iSeqRow] && scEventControl_data["doc_endereco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_endereco" + iSeqRow] && scEventControl_data["doc_endereco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_endereco" + iSeqRow] && scEventControl_data["pdf_endereco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_endereco" + iSeqRow] && scEventControl_data["pdf_endereco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_endereco_stat" + iSeqRow] && scEventControl_data["doc_endereco_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_endereco_stat" + iSeqRow] && scEventControl_data["doc_endereco_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_ramo_atividade" + iSeqRow] && scEventControl_data["doc_ramo_atividade" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_ramo_atividade" + iSeqRow] && scEventControl_data["doc_ramo_atividade" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_ramo" + iSeqRow] && scEventControl_data["pdf_ramo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_ramo" + iSeqRow] && scEventControl_data["pdf_ramo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_ramo_atividade_stat" + iSeqRow] && scEventControl_data["doc_ramo_atividade_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_ramo_atividade_stat" + iSeqRow] && scEventControl_data["doc_ramo_atividade_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_licenca_ambiental" + iSeqRow] && scEventControl_data["doc_licenca_ambiental" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_licenca_ambiental" + iSeqRow] && scEventControl_data["doc_licenca_ambiental" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_licenca_ambiental" + iSeqRow] && scEventControl_data["pdf_licenca_ambiental" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_licenca_ambiental" + iSeqRow] && scEventControl_data["pdf_licenca_ambiental" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_licenca_ambiental_stat" + iSeqRow] && scEventControl_data["doc_licenca_ambiental_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_licenca_ambiental_stat" + iSeqRow] && scEventControl_data["doc_licenca_ambiental_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_falencia" + iSeqRow] && scEventControl_data["doc_falencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_falencia" + iSeqRow] && scEventControl_data["doc_falencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_falencia" + iSeqRow] && scEventControl_data["pdf_falencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_falencia" + iSeqRow] && scEventControl_data["pdf_falencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_falencia_stat" + iSeqRow] && scEventControl_data["doc_falencia_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_falencia_stat" + iSeqRow] && scEventControl_data["doc_falencia_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_crf_fgts" + iSeqRow] && scEventControl_data["doc_crf_fgts" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_crf_fgts" + iSeqRow] && scEventControl_data["doc_crf_fgts" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_crf_fgts" + iSeqRow] && scEventControl_data["pdf_crf_fgts" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_crf_fgts" + iSeqRow] && scEventControl_data["pdf_crf_fgts" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_crf_fgts_stat" + iSeqRow] && scEventControl_data["doc_crf_fgts_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_crf_fgts_stat" + iSeqRow] && scEventControl_data["doc_crf_fgts_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_cndt" + iSeqRow] && scEventControl_data["doc_cndt" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_cndt" + iSeqRow] && scEventControl_data["doc_cndt" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_cndt" + iSeqRow] && scEventControl_data["pdf_cndt" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_cndt" + iSeqRow] && scEventControl_data["pdf_cndt" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_cndt_stat" + iSeqRow] && scEventControl_data["doc_cndt_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_cndt_stat" + iSeqRow] && scEventControl_data["doc_cndt_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_tributos_federais" + iSeqRow] && scEventControl_data["doc_tributos_federais" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_tributos_federais" + iSeqRow] && scEventControl_data["doc_tributos_federais" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_tributos" + iSeqRow] && scEventControl_data["pdf_tributos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_tributos" + iSeqRow] && scEventControl_data["pdf_tributos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_tributos_federais_stat" + iSeqRow] && scEventControl_data["doc_tributos_federais_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_tributos_federais_stat" + iSeqRow] && scEventControl_data["doc_tributos_federais_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_cadin" + iSeqRow] && scEventControl_data["doc_cadin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_cadin" + iSeqRow] && scEventControl_data["doc_cadin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_cadin" + iSeqRow] && scEventControl_data["pdf_cadin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_cadin" + iSeqRow] && scEventControl_data["pdf_cadin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_cadin_stat" + iSeqRow] && scEventControl_data["doc_cadin_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_cadin_stat" + iSeqRow] && scEventControl_data["doc_cadin_stat" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_pgrs" + iSeqRow] && scEventControl_data["doc_pgrs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_pgrs" + iSeqRow] && scEventControl_data["doc_pgrs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pdf_pgrs" + iSeqRow] && scEventControl_data["pdf_pgrs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pdf_pgrs" + iSeqRow] && scEventControl_data["pdf_pgrs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc_pgrs_stat" + iSeqRow] && scEventControl_data["doc_pgrs_stat" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc_pgrs_stat" + iSeqRow] && scEventControl_data["doc_pgrs_stat" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val() || scEventControl_data[sFieldName]["calculated"] == $("#id_sc_field_" + sFieldName).val()) {
          scEventControl_data[sFieldName]["change"] = false;
        }
  }
} // scEventControl_onBlur

function scEventControl_onChange(sFieldName) {
  scEventControl_data[sFieldName]["change"] = false;
} // scEventControl_onChange

function scEventControl_onAutocomp(sFieldName) {
  scEventControl_data[sFieldName]["autocomp"] = false;
} // scEventControl_onChange

var scEventControl_data = {};

function scJQEventsAdd(iSeqRow) {
  $('#id_sc_field_sol_id' + iSeqRow).bind('change', function() { sc_frm_doc_empresa_status_sol_id_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_ficha_cadastral' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_ficha_cadastral_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_frm_doc_empresa_status_doc_ficha_cadastral_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_frm_doc_empresa_status_doc_ficha_cadastral_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_ficha_cadastral_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_ficha_cadastral_stat_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_frm_doc_empresa_status_doc_ficha_cadastral_stat_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_frm_doc_empresa_status_doc_ficha_cadastral_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_solicitacao_mao_obra' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_solicitacao_mao_obra_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_stat_onblur(this, iSeqRow) })
                                                           .bind('change', function() { sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_stat_onchange(this, iSeqRow) })
                                                           .bind('focus', function() { sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_extrato_esocial' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_extrato_esocial_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_frm_doc_empresa_status_doc_extrato_esocial_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_frm_doc_empresa_status_doc_extrato_esocial_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_extrato_esocial_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_extrato_esocial_stat_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_frm_doc_empresa_status_doc_extrato_esocial_stat_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_frm_doc_empresa_status_doc_extrato_esocial_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_estatuto' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_estatuto_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_doc_estatuto_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_doc_estatuto_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_estatuto_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_estatuto_stat_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_frm_doc_empresa_status_doc_estatuto_stat_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_frm_doc_empresa_status_doc_estatuto_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cedula_identidade' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_cedula_identidade_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_frm_doc_empresa_status_doc_cedula_identidade_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_frm_doc_empresa_status_doc_cedula_identidade_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cedula_identidade_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_cedula_identidade_stat_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_frm_doc_empresa_status_doc_cedula_identidade_stat_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_frm_doc_empresa_status_doc_cedula_identidade_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cnpj' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_cnpj_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_frm_doc_empresa_status_doc_cnpj_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_frm_doc_empresa_status_doc_cnpj_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cnpj_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_cnpj_stat_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_frm_doc_empresa_status_doc_cnpj_stat_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_frm_doc_empresa_status_doc_cnpj_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_endereco' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_endereco_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_doc_endereco_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_doc_endereco_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_endereco_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_endereco_stat_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_frm_doc_empresa_status_doc_endereco_stat_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_frm_doc_empresa_status_doc_endereco_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_ramo_atividade' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_ramo_atividade_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_frm_doc_empresa_status_doc_ramo_atividade_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_frm_doc_empresa_status_doc_ramo_atividade_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_ramo_atividade_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_ramo_atividade_stat_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_frm_doc_empresa_status_doc_ramo_atividade_stat_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_frm_doc_empresa_status_doc_ramo_atividade_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_licenca_ambiental' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_licenca_ambiental_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_frm_doc_empresa_status_doc_licenca_ambiental_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_frm_doc_empresa_status_doc_licenca_ambiental_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_licenca_ambiental_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_licenca_ambiental_stat_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_frm_doc_empresa_status_doc_licenca_ambiental_stat_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_frm_doc_empresa_status_doc_licenca_ambiental_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_falencia' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_falencia_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_doc_falencia_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_doc_falencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_falencia_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_falencia_stat_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_frm_doc_empresa_status_doc_falencia_stat_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_frm_doc_empresa_status_doc_falencia_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_crf_fgts' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_crf_fgts_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_doc_crf_fgts_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_doc_crf_fgts_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_crf_fgts_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_crf_fgts_stat_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_frm_doc_empresa_status_doc_crf_fgts_stat_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_frm_doc_empresa_status_doc_crf_fgts_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cndt' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_cndt_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_frm_doc_empresa_status_doc_cndt_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_frm_doc_empresa_status_doc_cndt_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cndt_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_cndt_stat_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_frm_doc_empresa_status_doc_cndt_stat_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_frm_doc_empresa_status_doc_cndt_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_tributos_federais' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_tributos_federais_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_frm_doc_empresa_status_doc_tributos_federais_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_frm_doc_empresa_status_doc_tributos_federais_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_tributos_federais_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_tributos_federais_stat_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_frm_doc_empresa_status_doc_tributos_federais_stat_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_frm_doc_empresa_status_doc_tributos_federais_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cadin' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_cadin_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_frm_doc_empresa_status_doc_cadin_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_frm_doc_empresa_status_doc_cadin_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cadin_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_cadin_stat_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_frm_doc_empresa_status_doc_cadin_stat_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_frm_doc_empresa_status_doc_cadin_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_pgrs' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_pgrs_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_frm_doc_empresa_status_doc_pgrs_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_frm_doc_empresa_status_doc_pgrs_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_pgrs_stat' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_doc_pgrs_stat_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_frm_doc_empresa_status_doc_pgrs_stat_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_frm_doc_empresa_status_doc_pgrs_stat_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_cadin' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_cadin_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_frm_doc_empresa_status_pdf_cadin_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_frm_doc_empresa_status_pdf_cadin_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_cndt' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_cndt_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_frm_doc_empresa_status_pdf_cndt_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_frm_doc_empresa_status_pdf_cndt_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_cnpj' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_cnpj_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_frm_doc_empresa_status_pdf_cnpj_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_frm_doc_empresa_status_pdf_cnpj_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_crf_fgts' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_crf_fgts_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_pdf_crf_fgts_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_pdf_crf_fgts_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_endereco' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_endereco_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_pdf_endereco_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_pdf_endereco_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_estatuto' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_estatuto_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_pdf_estatuto_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_pdf_estatuto_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_extrato' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_extrato_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_frm_doc_empresa_status_pdf_extrato_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_frm_doc_empresa_status_pdf_extrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_falencia' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_falencia_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_pdf_falencia_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_pdf_falencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_ficha_cadastral' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_ficha_cadastral_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_frm_doc_empresa_status_pdf_ficha_cadastral_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_frm_doc_empresa_status_pdf_ficha_cadastral_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_identidade' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_identidade_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_frm_doc_empresa_status_pdf_identidade_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_frm_doc_empresa_status_pdf_identidade_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_licenca_ambiental' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_licenca_ambiental_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_frm_doc_empresa_status_pdf_licenca_ambiental_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_frm_doc_empresa_status_pdf_licenca_ambiental_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_pgrs' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_pgrs_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_frm_doc_empresa_status_pdf_pgrs_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_frm_doc_empresa_status_pdf_pgrs_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_ramo' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_ramo_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_frm_doc_empresa_status_pdf_ramo_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_frm_doc_empresa_status_pdf_ramo_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_solicitacao' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_solicitacao_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_frm_doc_empresa_status_pdf_solicitacao_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_frm_doc_empresa_status_pdf_solicitacao_onfocus(this, iSeqRow) });
  $('#id_sc_field_pdf_tributos' + iSeqRow).bind('blur', function() { sc_frm_doc_empresa_status_pdf_tributos_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_doc_empresa_status_pdf_tributos_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_doc_empresa_status_pdf_tributos_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-doc_ficha_cadastral_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_solicitacao_mao_obra_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_extrato_esocial_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_estatuto_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_cedula_identidade_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_cnpj_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_endereco_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_ramo_atividade_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_licenca_ambiental_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_falencia_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_crf_fgts_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_cndt_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_tributos_federais_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_cadin_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-doc_pgrs_stat' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_frm_doc_empresa_status_sol_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_ficha_cadastral_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_ficha_cadastral();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_ficha_cadastral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_ficha_cadastral_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_ficha_cadastral_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_ficha_cadastral_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_ficha_cadastral_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_recarga_form('bloco_0', 0);
}

function sc_frm_doc_empresa_status_doc_ficha_cadastral_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_solicitacao_mao_obra();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_solicitacao_mao_obra_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_solicitacao_mao_obra_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_extrato_esocial_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_extrato_esocial();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_extrato_esocial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_extrato_esocial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_extrato_esocial_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_extrato_esocial_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_extrato_esocial_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_extrato_esocial_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_estatuto_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_estatuto();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_estatuto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_estatuto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_estatuto_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_estatuto_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_estatuto_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_estatuto_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_cedula_identidade_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_cedula_identidade();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_cedula_identidade_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_cedula_identidade_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_cedula_identidade_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_cedula_identidade_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_cedula_identidade_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_cedula_identidade_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_cnpj_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_cnpj();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_cnpj_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_cnpj_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_cnpj_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_cnpj_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_cnpj_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_cnpj_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_endereco_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_endereco();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_endereco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_endereco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_endereco_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_endereco_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_endereco_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_endereco_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_ramo_atividade_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_ramo_atividade();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_ramo_atividade_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_ramo_atividade_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_ramo_atividade_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_ramo_atividade_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_ramo_atividade_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_ramo_atividade_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_licenca_ambiental_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_licenca_ambiental();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_licenca_ambiental_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_licenca_ambiental_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_licenca_ambiental_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_licenca_ambiental_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_licenca_ambiental_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_licenca_ambiental_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_falencia_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_falencia();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_falencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_falencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_falencia_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_falencia_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_falencia_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_falencia_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_crf_fgts_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_crf_fgts();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_crf_fgts_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_crf_fgts_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_crf_fgts_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_crf_fgts_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_crf_fgts_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_crf_fgts_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_cndt_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_cndt();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_cndt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_cndt_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_cndt_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_cndt_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_cndt_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_cndt_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_tributos_federais_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_tributos_federais();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_tributos_federais_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_tributos_federais_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_tributos_federais_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_tributos_federais_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_tributos_federais_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_tributos_federais_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_cadin_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_cadin();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_cadin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_cadin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_cadin_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_cadin_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_cadin_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_cadin_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_pgrs_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_pgrs();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_pgrs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_pgrs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_doc_pgrs_stat_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_doc_pgrs_stat();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_doc_pgrs_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_doc_pgrs_stat_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_cadin_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_cadin();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_cadin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_cadin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_cndt_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_cndt();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_cndt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_cndt_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_cnpj_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_cnpj();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_cnpj_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_cnpj_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_crf_fgts_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_crf_fgts();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_crf_fgts_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_crf_fgts_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_endereco_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_endereco();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_endereco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_endereco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_estatuto_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_estatuto();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_estatuto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_estatuto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_extrato_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_extrato();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_extrato_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_extrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_falencia_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_falencia();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_falencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_falencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_ficha_cadastral_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_ficha_cadastral();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_ficha_cadastral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_ficha_cadastral_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_identidade_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_identidade();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_identidade_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_identidade_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_licenca_ambiental_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_licenca_ambiental();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_licenca_ambiental_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_licenca_ambiental_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_pgrs_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_pgrs();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_pgrs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_pgrs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_ramo_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_ramo();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_ramo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_ramo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_solicitacao_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_solicitacao();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_solicitacao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_solicitacao_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_doc_empresa_status_pdf_tributos_onblur(oThis, iSeqRow) {
  do_ajax_frm_doc_empresa_status_validate_pdf_tributos();
  scCssBlur(oThis);
}

function sc_frm_doc_empresa_status_pdf_tributos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_doc_empresa_status_pdf_tributos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("doc_ficha_cadastral", "", status);
	displayChange_field("pdf_ficha_cadastral", "", status);
	displayChange_field("doc_ficha_cadastral_stat", "", status);
	displayChange_field("doc_solicitacao_mao_obra", "", status);
	displayChange_field("pdf_solicitacao", "", status);
	displayChange_field("doc_solicitacao_mao_obra_stat", "", status);
	displayChange_field("doc_extrato_esocial", "", status);
	displayChange_field("pdf_extrato", "", status);
	displayChange_field("doc_extrato_esocial_stat", "", status);
	displayChange_field("doc_estatuto", "", status);
	displayChange_field("pdf_estatuto", "", status);
	displayChange_field("doc_estatuto_stat", "", status);
	displayChange_field("doc_cedula_identidade", "", status);
	displayChange_field("pdf_identidade", "", status);
	displayChange_field("doc_cedula_identidade_stat", "", status);
	displayChange_field("doc_cnpj", "", status);
	displayChange_field("pdf_cnpj", "", status);
	displayChange_field("doc_cnpj_stat", "", status);
	displayChange_field("doc_endereco", "", status);
	displayChange_field("pdf_endereco", "", status);
	displayChange_field("doc_endereco_stat", "", status);
	displayChange_field("doc_ramo_atividade", "", status);
	displayChange_field("pdf_ramo", "", status);
	displayChange_field("doc_ramo_atividade_stat", "", status);
	displayChange_field("doc_licenca_ambiental", "", status);
	displayChange_field("pdf_licenca_ambiental", "", status);
	displayChange_field("doc_licenca_ambiental_stat", "", status);
	displayChange_field("doc_falencia", "", status);
	displayChange_field("pdf_falencia", "", status);
	displayChange_field("doc_falencia_stat", "", status);
	displayChange_field("doc_crf_fgts", "", status);
	displayChange_field("pdf_crf_fgts", "", status);
	displayChange_field("doc_crf_fgts_stat", "", status);
	displayChange_field("doc_cndt", "", status);
	displayChange_field("pdf_cndt", "", status);
	displayChange_field("doc_cndt_stat", "", status);
	displayChange_field("doc_tributos_federais", "", status);
	displayChange_field("pdf_tributos", "", status);
	displayChange_field("doc_tributos_federais_stat", "", status);
	displayChange_field("doc_cadin", "", status);
	displayChange_field("pdf_cadin", "", status);
	displayChange_field("doc_cadin_stat", "", status);
	displayChange_field("doc_pgrs", "", status);
	displayChange_field("pdf_pgrs", "", status);
	displayChange_field("doc_pgrs_stat", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_doc_ficha_cadastral(row, status);
	displayChange_field_pdf_ficha_cadastral(row, status);
	displayChange_field_doc_ficha_cadastral_stat(row, status);
	displayChange_field_doc_solicitacao_mao_obra(row, status);
	displayChange_field_pdf_solicitacao(row, status);
	displayChange_field_doc_solicitacao_mao_obra_stat(row, status);
	displayChange_field_doc_extrato_esocial(row, status);
	displayChange_field_pdf_extrato(row, status);
	displayChange_field_doc_extrato_esocial_stat(row, status);
	displayChange_field_doc_estatuto(row, status);
	displayChange_field_pdf_estatuto(row, status);
	displayChange_field_doc_estatuto_stat(row, status);
	displayChange_field_doc_cedula_identidade(row, status);
	displayChange_field_pdf_identidade(row, status);
	displayChange_field_doc_cedula_identidade_stat(row, status);
	displayChange_field_doc_cnpj(row, status);
	displayChange_field_pdf_cnpj(row, status);
	displayChange_field_doc_cnpj_stat(row, status);
	displayChange_field_doc_endereco(row, status);
	displayChange_field_pdf_endereco(row, status);
	displayChange_field_doc_endereco_stat(row, status);
	displayChange_field_doc_ramo_atividade(row, status);
	displayChange_field_pdf_ramo(row, status);
	displayChange_field_doc_ramo_atividade_stat(row, status);
	displayChange_field_doc_licenca_ambiental(row, status);
	displayChange_field_pdf_licenca_ambiental(row, status);
	displayChange_field_doc_licenca_ambiental_stat(row, status);
	displayChange_field_doc_falencia(row, status);
	displayChange_field_pdf_falencia(row, status);
	displayChange_field_doc_falencia_stat(row, status);
	displayChange_field_doc_crf_fgts(row, status);
	displayChange_field_pdf_crf_fgts(row, status);
	displayChange_field_doc_crf_fgts_stat(row, status);
	displayChange_field_doc_cndt(row, status);
	displayChange_field_pdf_cndt(row, status);
	displayChange_field_doc_cndt_stat(row, status);
	displayChange_field_doc_tributos_federais(row, status);
	displayChange_field_pdf_tributos(row, status);
	displayChange_field_doc_tributos_federais_stat(row, status);
	displayChange_field_doc_cadin(row, status);
	displayChange_field_pdf_cadin(row, status);
	displayChange_field_doc_cadin_stat(row, status);
	displayChange_field_doc_pgrs(row, status);
	displayChange_field_pdf_pgrs(row, status);
	displayChange_field_doc_pgrs_stat(row, status);
}

function displayChange_field(field, row, status) {
	if ("doc_ficha_cadastral" == field) {
		displayChange_field_doc_ficha_cadastral(row, status);
	}
	if ("pdf_ficha_cadastral" == field) {
		displayChange_field_pdf_ficha_cadastral(row, status);
	}
	if ("doc_ficha_cadastral_stat" == field) {
		displayChange_field_doc_ficha_cadastral_stat(row, status);
	}
	if ("doc_solicitacao_mao_obra" == field) {
		displayChange_field_doc_solicitacao_mao_obra(row, status);
	}
	if ("pdf_solicitacao" == field) {
		displayChange_field_pdf_solicitacao(row, status);
	}
	if ("doc_solicitacao_mao_obra_stat" == field) {
		displayChange_field_doc_solicitacao_mao_obra_stat(row, status);
	}
	if ("doc_extrato_esocial" == field) {
		displayChange_field_doc_extrato_esocial(row, status);
	}
	if ("pdf_extrato" == field) {
		displayChange_field_pdf_extrato(row, status);
	}
	if ("doc_extrato_esocial_stat" == field) {
		displayChange_field_doc_extrato_esocial_stat(row, status);
	}
	if ("doc_estatuto" == field) {
		displayChange_field_doc_estatuto(row, status);
	}
	if ("pdf_estatuto" == field) {
		displayChange_field_pdf_estatuto(row, status);
	}
	if ("doc_estatuto_stat" == field) {
		displayChange_field_doc_estatuto_stat(row, status);
	}
	if ("doc_cedula_identidade" == field) {
		displayChange_field_doc_cedula_identidade(row, status);
	}
	if ("pdf_identidade" == field) {
		displayChange_field_pdf_identidade(row, status);
	}
	if ("doc_cedula_identidade_stat" == field) {
		displayChange_field_doc_cedula_identidade_stat(row, status);
	}
	if ("doc_cnpj" == field) {
		displayChange_field_doc_cnpj(row, status);
	}
	if ("pdf_cnpj" == field) {
		displayChange_field_pdf_cnpj(row, status);
	}
	if ("doc_cnpj_stat" == field) {
		displayChange_field_doc_cnpj_stat(row, status);
	}
	if ("doc_endereco" == field) {
		displayChange_field_doc_endereco(row, status);
	}
	if ("pdf_endereco" == field) {
		displayChange_field_pdf_endereco(row, status);
	}
	if ("doc_endereco_stat" == field) {
		displayChange_field_doc_endereco_stat(row, status);
	}
	if ("doc_ramo_atividade" == field) {
		displayChange_field_doc_ramo_atividade(row, status);
	}
	if ("pdf_ramo" == field) {
		displayChange_field_pdf_ramo(row, status);
	}
	if ("doc_ramo_atividade_stat" == field) {
		displayChange_field_doc_ramo_atividade_stat(row, status);
	}
	if ("doc_licenca_ambiental" == field) {
		displayChange_field_doc_licenca_ambiental(row, status);
	}
	if ("pdf_licenca_ambiental" == field) {
		displayChange_field_pdf_licenca_ambiental(row, status);
	}
	if ("doc_licenca_ambiental_stat" == field) {
		displayChange_field_doc_licenca_ambiental_stat(row, status);
	}
	if ("doc_falencia" == field) {
		displayChange_field_doc_falencia(row, status);
	}
	if ("pdf_falencia" == field) {
		displayChange_field_pdf_falencia(row, status);
	}
	if ("doc_falencia_stat" == field) {
		displayChange_field_doc_falencia_stat(row, status);
	}
	if ("doc_crf_fgts" == field) {
		displayChange_field_doc_crf_fgts(row, status);
	}
	if ("pdf_crf_fgts" == field) {
		displayChange_field_pdf_crf_fgts(row, status);
	}
	if ("doc_crf_fgts_stat" == field) {
		displayChange_field_doc_crf_fgts_stat(row, status);
	}
	if ("doc_cndt" == field) {
		displayChange_field_doc_cndt(row, status);
	}
	if ("pdf_cndt" == field) {
		displayChange_field_pdf_cndt(row, status);
	}
	if ("doc_cndt_stat" == field) {
		displayChange_field_doc_cndt_stat(row, status);
	}
	if ("doc_tributos_federais" == field) {
		displayChange_field_doc_tributos_federais(row, status);
	}
	if ("pdf_tributos" == field) {
		displayChange_field_pdf_tributos(row, status);
	}
	if ("doc_tributos_federais_stat" == field) {
		displayChange_field_doc_tributos_federais_stat(row, status);
	}
	if ("doc_cadin" == field) {
		displayChange_field_doc_cadin(row, status);
	}
	if ("pdf_cadin" == field) {
		displayChange_field_pdf_cadin(row, status);
	}
	if ("doc_cadin_stat" == field) {
		displayChange_field_doc_cadin_stat(row, status);
	}
	if ("doc_pgrs" == field) {
		displayChange_field_doc_pgrs(row, status);
	}
	if ("pdf_pgrs" == field) {
		displayChange_field_pdf_pgrs(row, status);
	}
	if ("doc_pgrs_stat" == field) {
		displayChange_field_doc_pgrs_stat(row, status);
	}
}

function displayChange_field_doc_ficha_cadastral(row, status) {
    var fieldId;
}

function displayChange_field_pdf_ficha_cadastral(row, status) {
    var fieldId;
}

function displayChange_field_doc_ficha_cadastral_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_solicitacao_mao_obra(row, status) {
    var fieldId;
}

function displayChange_field_pdf_solicitacao(row, status) {
    var fieldId;
}

function displayChange_field_doc_solicitacao_mao_obra_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_extrato_esocial(row, status) {
    var fieldId;
}

function displayChange_field_pdf_extrato(row, status) {
    var fieldId;
}

function displayChange_field_doc_extrato_esocial_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_estatuto(row, status) {
    var fieldId;
}

function displayChange_field_pdf_estatuto(row, status) {
    var fieldId;
}

function displayChange_field_doc_estatuto_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_cedula_identidade(row, status) {
    var fieldId;
}

function displayChange_field_pdf_identidade(row, status) {
    var fieldId;
}

function displayChange_field_doc_cedula_identidade_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_cnpj(row, status) {
    var fieldId;
}

function displayChange_field_pdf_cnpj(row, status) {
    var fieldId;
}

function displayChange_field_doc_cnpj_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_endereco(row, status) {
    var fieldId;
}

function displayChange_field_pdf_endereco(row, status) {
    var fieldId;
}

function displayChange_field_doc_endereco_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_ramo_atividade(row, status) {
    var fieldId;
}

function displayChange_field_pdf_ramo(row, status) {
    var fieldId;
}

function displayChange_field_doc_ramo_atividade_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_licenca_ambiental(row, status) {
    var fieldId;
}

function displayChange_field_pdf_licenca_ambiental(row, status) {
    var fieldId;
}

function displayChange_field_doc_licenca_ambiental_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_falencia(row, status) {
    var fieldId;
}

function displayChange_field_pdf_falencia(row, status) {
    var fieldId;
}

function displayChange_field_doc_falencia_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_crf_fgts(row, status) {
    var fieldId;
}

function displayChange_field_pdf_crf_fgts(row, status) {
    var fieldId;
}

function displayChange_field_doc_crf_fgts_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_cndt(row, status) {
    var fieldId;
}

function displayChange_field_pdf_cndt(row, status) {
    var fieldId;
}

function displayChange_field_doc_cndt_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_tributos_federais(row, status) {
    var fieldId;
}

function displayChange_field_pdf_tributos(row, status) {
    var fieldId;
}

function displayChange_field_doc_tributos_federais_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_cadin(row, status) {
    var fieldId;
}

function displayChange_field_pdf_cadin(row, status) {
    var fieldId;
}

function displayChange_field_doc_cadin_stat(row, status) {
    var fieldId;
}

function displayChange_field_doc_pgrs(row, status) {
    var fieldId;
}

function displayChange_field_pdf_pgrs(row, status) {
    var fieldId;
}

function displayChange_field_doc_pgrs_stat(row, status) {
    var fieldId;
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_frm_doc_empresa_status_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

var api_cache_requests = [];
function ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, hasRun, img_before){
    setTimeout(function(){
        if(img_name == '') return;
        iSeqRow= iSeqRow !== undefined && iSeqRow !== null ? iSeqRow : '';
        var hasVar = p.indexOf('_@NM@_') > -1 || p_cache.indexOf('_@NM@_') > -1 ? true : false;

        p = p.split('_@NM@_');
        $.each(p, function(i,v){
            try{
                p[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p[i] = v;
            }
        });
        p = p.join('');

        p_cache = p_cache.split('_@NM@_');
        $.each(p_cache, function(i,v){
            try{
                p_cache[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p_cache[i] = v;
            }
        });
        p_cache = p_cache.join('');

        img_before = img_before !== undefined ? img_before : $(t).attr('src');
        var str_key_cache = '<?php echo $this->Ini->sc_page; ?>' + img_name+field+p+p_cache;
        if(api_cache_requests[ str_key_cache ] !== undefined && api_cache_requests[ str_key_cache ] !== null){
            if(api_cache_requests[ str_key_cache ] != false){
                do_ajax_check_file(api_cache_requests[ str_key_cache ], field  ,t, iSeqRow);
            }
            return;
        }
        //scAjaxProcOn();
        $(t).attr('src', '<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif');
        api_cache_requests[ str_key_cache ] = false;
        var rs =$.ajax({
                    type: "POST",
                    url: 'index.php?script_case_init=<?php echo $this->Ini->sc_page; ?>',
                    async: true,
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + encodeURI(img_name) +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
                    success: function (rs) {
                        if(rs.indexOf('</span>') != -1){
                            rs = rs.substr(rs.indexOf('</span>') + 7);
                        }
                        if(rs.indexOf('/') != -1 && rs.indexOf('/') != 0){
                            rs = rs.substr(rs.indexOf('/'));
                        }
                        rs = sc_trim(rs);

                        // if(rs == 0 && hasVar && hasRun === undefined){
                        //     delete window.api_cache_requests[ str_key_cache ];
                        //     ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, 1, img_before);
                        //     return;
                        // }
                        window.api_cache_requests[ str_key_cache ] = rs;
                        do_ajax_check_file(rs, field  ,t, iSeqRow)
                        if(rs == 0){
                            delete window.api_cache_requests[ str_key_cache ];

                           // $(t).attr('src',img_before);
                            do_ajax_check_file(img_before+'_@@NM@@_' + img_before, field  ,t, iSeqRow)

                        }


                    }
        });
    },100);
}

function do_ajax_check_file(rs, field  ,t, iSeqRow){
    if (rs != 0) {
        rs_split = rs.split('_@@NM@@_');
        rs_orig = rs_split[0];
        rs2 = rs_split[1];
        try{
            if(!$(t).is('img')){

                if($('#id_read_on_'+field+iSeqRow).length > 0 ){
                                    var usa_read_only = false;

                switch(field){

                }
                     if(usa_read_only && $('a',$('#id_read_on_'+field+iSeqRow)).length == 0){
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'frm_doc_empresa_status')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
                     }
                }
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href', target.join(','));
                }else{
                    var target = $(t).attr('href').split(',');
                     target[1] = "'"+rs2+"'";
                     $(t).attr('href', target.join(','));
                }
            }else{
                $(t).attr('src', rs2);
                $(t).css('display', '');
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $(t).attr('href', target.join(','));
                }else{
                     var t_link = $(t).parent('a');
                     var target = $(t_link).attr('href').split(',');
                     target[0] = "javascript:nm_mostra_img('"+rs_orig+"'";
                     $(t_link).attr('href', target.join(','));
                }

            }
            eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        } catch(err){
                        eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        }
    }
   /* hasFalseCacheRequest = false;
    $.each(api_cache_requests, function(i,v){
        if(v == false){
            hasFalseCacheRequest = true;
        }
    });
    if(hasFalseCacheRequest == false){
        scAjaxProcOff();
    }*/
}

$(document).ready(function(){
});

function scJQPasswordToggleAdd(seqRow) {
  $(".sc-ui-pwd-toggle-icon" + seqRow).on("click", function() {
    var fieldName = $(this).attr("id").substr(17), fieldObj = $("#id_sc_field_" + fieldName), fieldFA = $("#id_pwd_fa_" + fieldName);
    if ("text" == fieldObj.attr("type")) {
      fieldObj.attr("type", "password");
      fieldFA.attr("class", "fa fa-eye sc-ui-pwd-eye");
    } else {
      fieldObj.attr("type", "text");
      fieldFA.attr("class", "fa fa-eye-slash sc-ui-pwd-eye");
    }
  });
} // scJQPasswordToggleAdd

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQPasswordToggleAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

function scGetFileExtension(fileName)
{
    fileNameParts = fileName.split(".");

    if (1 === fileNameParts.length || (2 === fileNameParts.length && "" == fileNameParts[0])) {
        return "";
    }

    return fileNameParts.pop().toLowerCase();
}

function scFormatExtensionSizeErrorMsg(errorMsg)
{
    var msgInfo = errorMsg.split("||"), returnMsg = "";

    if ("err_size" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_size'] ?>. <?php echo $this->Ini->Nm_lang['lang_errm_file_size_extension'] ?>".replace("{SC_EXTENSION}", msgInfo[1]).replace("{SC_LIMIT}", msgInfo[2]);
    } else if ("err_extension" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_invl'] ?>";
    }

    return returnMsg;
}

