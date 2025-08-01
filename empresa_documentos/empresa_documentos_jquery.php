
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
  scEventControl_data["doc_licenca_ambiental" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_solicitacao_mao_obra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_falencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_extrato_esocial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_crf_fgts" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_estatuto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cndt" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cedula_identidade" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_tributos_federais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cnpj" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_cadin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_endereco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_pgrs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc_ramo_atividade" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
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
  $('#id_sc_field_sol_id' + iSeqRow).bind('change', function() { sc_empresa_documentos_sol_id_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_ficha_cadastral' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_ficha_cadastral_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_empresa_documentos_doc_ficha_cadastral_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_empresa_documentos_doc_ficha_cadastral_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_ficha_cadastral_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_ficha_cadastral_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_solicitacao_mao_obra' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_solicitacao_mao_obra_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_empresa_documentos_doc_solicitacao_mao_obra_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_empresa_documentos_doc_solicitacao_mao_obra_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_solicitacao_mao_obra_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_solicitacao_mao_obra_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_extrato_esocial' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_extrato_esocial_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_empresa_documentos_doc_extrato_esocial_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_empresa_documentos_doc_extrato_esocial_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_extrato_esocial_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_extrato_esocial_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_estatuto' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_estatuto_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_empresa_documentos_doc_estatuto_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_empresa_documentos_doc_estatuto_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_estatuto_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_estatuto_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_cedula_identidade' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_cedula_identidade_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_empresa_documentos_doc_cedula_identidade_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_empresa_documentos_doc_cedula_identidade_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cedula_identidade_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_cedula_identidade_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_cnpj' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_cnpj_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_empresa_documentos_doc_cnpj_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_empresa_documentos_doc_cnpj_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cnpj_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_cnpj_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_endereco' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_endereco_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_empresa_documentos_doc_endereco_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_empresa_documentos_doc_endereco_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_endereco_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_endereco_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_ramo_atividade' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_ramo_atividade_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_empresa_documentos_doc_ramo_atividade_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_empresa_documentos_doc_ramo_atividade_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_ramo_atividade_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_ramo_atividade_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_licenca_ambiental' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_licenca_ambiental_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_empresa_documentos_doc_licenca_ambiental_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_empresa_documentos_doc_licenca_ambiental_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_licenca_ambiental_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_licenca_ambiental_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_falencia' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_falencia_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_empresa_documentos_doc_falencia_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_empresa_documentos_doc_falencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_falencia_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_falencia_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_crf_fgts' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_crf_fgts_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_empresa_documentos_doc_crf_fgts_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_empresa_documentos_doc_crf_fgts_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_crf_fgts_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_crf_fgts_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_cndt' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_cndt_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_empresa_documentos_doc_cndt_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_empresa_documentos_doc_cndt_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cndt_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_cndt_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_tributos_federais' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_tributos_federais_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_empresa_documentos_doc_tributos_federais_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_empresa_documentos_doc_tributos_federais_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_tributos_federais_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_tributos_federais_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_cadin' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_cadin_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_empresa_documentos_doc_cadin_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_empresa_documentos_doc_cadin_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_cadin_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_cadin_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_doc_pgrs' + iSeqRow).bind('blur', function() { sc_empresa_documentos_doc_pgrs_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_empresa_documentos_doc_pgrs_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_empresa_documentos_doc_pgrs_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc_pgrs_stat' + iSeqRow).bind('change', function() { sc_empresa_documentos_doc_pgrs_stat_onchange(this, iSeqRow) });
} // scJQEventsAdd

function sc_empresa_documentos_sol_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_ficha_cadastral_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_ficha_cadastral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_ficha_cadastral_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_ficha_cadastral_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_solicitacao_mao_obra_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_solicitacao_mao_obra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_solicitacao_mao_obra_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_solicitacao_mao_obra_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_extrato_esocial_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_extrato_esocial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_extrato_esocial_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_extrato_esocial_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_estatuto_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_estatuto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_estatuto_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_estatuto_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_cedula_identidade_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_cedula_identidade_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_cedula_identidade_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_cedula_identidade_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_cnpj_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_cnpj_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_cnpj_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_cnpj_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_endereco_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_endereco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_endereco_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_endereco_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_ramo_atividade_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_ramo_atividade_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_ramo_atividade_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_ramo_atividade_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_licenca_ambiental_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_licenca_ambiental_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_licenca_ambiental_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_licenca_ambiental_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_falencia_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_falencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_falencia_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_falencia_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_crf_fgts_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_crf_fgts_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_crf_fgts_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_crf_fgts_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_cndt_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_cndt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_cndt_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_cndt_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_tributos_federais_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_tributos_federais_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_tributos_federais_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_tributos_federais_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_cadin_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_cadin_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_cadin_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_cadin_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_pgrs_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_empresa_documentos_doc_pgrs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_empresa_documentos_doc_pgrs_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_empresa_documentos_doc_pgrs_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("doc_ficha_cadastral", "", status);
	displayChange_field("doc_licenca_ambiental", "", status);
	displayChange_field("doc_solicitacao_mao_obra", "", status);
	displayChange_field("doc_falencia", "", status);
	displayChange_field("doc_extrato_esocial", "", status);
	displayChange_field("doc_crf_fgts", "", status);
	displayChange_field("doc_estatuto", "", status);
	displayChange_field("doc_cndt", "", status);
	displayChange_field("doc_cedula_identidade", "", status);
	displayChange_field("doc_tributos_federais", "", status);
	displayChange_field("doc_cnpj", "", status);
	displayChange_field("doc_cadin", "", status);
	displayChange_field("doc_endereco", "", status);
	displayChange_field("doc_pgrs", "", status);
	displayChange_field("doc_ramo_atividade", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_doc_ficha_cadastral(row, status);
	displayChange_field_doc_licenca_ambiental(row, status);
	displayChange_field_doc_solicitacao_mao_obra(row, status);
	displayChange_field_doc_falencia(row, status);
	displayChange_field_doc_extrato_esocial(row, status);
	displayChange_field_doc_crf_fgts(row, status);
	displayChange_field_doc_estatuto(row, status);
	displayChange_field_doc_cndt(row, status);
	displayChange_field_doc_cedula_identidade(row, status);
	displayChange_field_doc_tributos_federais(row, status);
	displayChange_field_doc_cnpj(row, status);
	displayChange_field_doc_cadin(row, status);
	displayChange_field_doc_endereco(row, status);
	displayChange_field_doc_pgrs(row, status);
	displayChange_field_doc_ramo_atividade(row, status);
}

function displayChange_field(field, row, status) {
	if ("doc_ficha_cadastral" == field) {
		displayChange_field_doc_ficha_cadastral(row, status);
	}
	if ("doc_licenca_ambiental" == field) {
		displayChange_field_doc_licenca_ambiental(row, status);
	}
	if ("doc_solicitacao_mao_obra" == field) {
		displayChange_field_doc_solicitacao_mao_obra(row, status);
	}
	if ("doc_falencia" == field) {
		displayChange_field_doc_falencia(row, status);
	}
	if ("doc_extrato_esocial" == field) {
		displayChange_field_doc_extrato_esocial(row, status);
	}
	if ("doc_crf_fgts" == field) {
		displayChange_field_doc_crf_fgts(row, status);
	}
	if ("doc_estatuto" == field) {
		displayChange_field_doc_estatuto(row, status);
	}
	if ("doc_cndt" == field) {
		displayChange_field_doc_cndt(row, status);
	}
	if ("doc_cedula_identidade" == field) {
		displayChange_field_doc_cedula_identidade(row, status);
	}
	if ("doc_tributos_federais" == field) {
		displayChange_field_doc_tributos_federais(row, status);
	}
	if ("doc_cnpj" == field) {
		displayChange_field_doc_cnpj(row, status);
	}
	if ("doc_cadin" == field) {
		displayChange_field_doc_cadin(row, status);
	}
	if ("doc_endereco" == field) {
		displayChange_field_doc_endereco(row, status);
	}
	if ("doc_pgrs" == field) {
		displayChange_field_doc_pgrs(row, status);
	}
	if ("doc_ramo_atividade" == field) {
		displayChange_field_doc_ramo_atividade(row, status);
	}
}

function displayChange_field_doc_ficha_cadastral(row, status) {
    var fieldId;
}

function displayChange_field_doc_licenca_ambiental(row, status) {
    var fieldId;
}

function displayChange_field_doc_solicitacao_mao_obra(row, status) {
    var fieldId;
}

function displayChange_field_doc_falencia(row, status) {
    var fieldId;
}

function displayChange_field_doc_extrato_esocial(row, status) {
    var fieldId;
}

function displayChange_field_doc_crf_fgts(row, status) {
    var fieldId;
}

function displayChange_field_doc_estatuto(row, status) {
    var fieldId;
}

function displayChange_field_doc_cndt(row, status) {
    var fieldId;
}

function displayChange_field_doc_cedula_identidade(row, status) {
    var fieldId;
}

function displayChange_field_doc_tributos_federais(row, status) {
    var fieldId;
}

function displayChange_field_doc_cnpj(row, status) {
    var fieldId;
}

function displayChange_field_doc_cadin(row, status) {
    var fieldId;
}

function displayChange_field_doc_endereco(row, status) {
    var fieldId;
}

function displayChange_field_doc_pgrs(row, status) {
    var fieldId;
}

function displayChange_field_doc_ramo_atividade(row, status) {
    var fieldId;
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_empresa_documentos_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_doc_ficha_cadastral" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_ficha_cadastral" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_ficha_cadastral'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_ficha_cadastral" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_ficha_cadastral" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_ficha_cadastral" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_ficha_cadastral(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_ficha_cadastral(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_ficha_cadastral" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_ficha_cadastral" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_ficha_cadastral" + iSeqRow).val("");
      $("#id_sc_field_doc_ficha_cadastral_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_ficha_cadastral_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_ficha_cadastral" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_ficha_cadastral" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_ficha_cadastral" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_ficha_cadastral" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_licenca_ambiental" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_licenca_ambiental" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_licenca_ambiental'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_licenca_ambiental" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_licenca_ambiental" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_licenca_ambiental" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_licenca_ambiental(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_licenca_ambiental(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_licenca_ambiental" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_licenca_ambiental" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_licenca_ambiental" + iSeqRow).val("");
      $("#id_sc_field_doc_licenca_ambiental_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_licenca_ambiental_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_licenca_ambiental" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_licenca_ambiental" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_licenca_ambiental" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_licenca_ambiental" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_solicitacao_mao_obra" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_solicitacao_mao_obra" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_solicitacao_mao_obra'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_solicitacao_mao_obra" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_solicitacao_mao_obra" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_solicitacao_mao_obra" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_solicitacao_mao_obra(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_solicitacao_mao_obra(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_solicitacao_mao_obra" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_solicitacao_mao_obra" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_solicitacao_mao_obra" + iSeqRow).val("");
      $("#id_sc_field_doc_solicitacao_mao_obra_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_solicitacao_mao_obra_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_solicitacao_mao_obra" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_solicitacao_mao_obra" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_solicitacao_mao_obra" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_solicitacao_mao_obra" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_falencia" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_falencia" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_falencia'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_falencia" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_falencia" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_falencia" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_falencia(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_falencia(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_falencia" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_falencia" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_falencia" + iSeqRow).val("");
      $("#id_sc_field_doc_falencia_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_falencia_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_falencia" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_falencia" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_falencia" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_falencia" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_extrato_esocial" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_extrato_esocial" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_extrato_esocial'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_extrato_esocial" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_extrato_esocial" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_extrato_esocial" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_extrato_esocial(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_extrato_esocial(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_extrato_esocial" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_extrato_esocial" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_extrato_esocial" + iSeqRow).val("");
      $("#id_sc_field_doc_extrato_esocial_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_extrato_esocial_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_extrato_esocial" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_extrato_esocial" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_extrato_esocial" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_extrato_esocial" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_crf_fgts" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_crf_fgts" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_crf_fgts'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_crf_fgts" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_crf_fgts" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_crf_fgts" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_crf_fgts(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_crf_fgts(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_crf_fgts" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_crf_fgts" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_crf_fgts" + iSeqRow).val("");
      $("#id_sc_field_doc_crf_fgts_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_crf_fgts_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_crf_fgts" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_crf_fgts" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_crf_fgts" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_crf_fgts" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_estatuto" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_estatuto" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_estatuto'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_estatuto" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_estatuto" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_estatuto" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_estatuto(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_estatuto(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_estatuto" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_estatuto" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_estatuto" + iSeqRow).val("");
      $("#id_sc_field_doc_estatuto_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_estatuto_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_estatuto" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_estatuto" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_estatuto" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_estatuto" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_cndt" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_cndt" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_cndt'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_cndt" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_cndt" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_cndt" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_cndt(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_cndt(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_cndt" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_cndt" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_cndt" + iSeqRow).val("");
      $("#id_sc_field_doc_cndt_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_cndt_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_cndt" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_cndt" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_cndt" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_cndt" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_cedula_identidade" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_cedula_identidade" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_cedula_identidade'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_cedula_identidade" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_cedula_identidade" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_cedula_identidade" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_cedula_identidade(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_cedula_identidade(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_cedula_identidade" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_cedula_identidade" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_cedula_identidade" + iSeqRow).val("");
      $("#id_sc_field_doc_cedula_identidade_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_cedula_identidade_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_cedula_identidade" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_cedula_identidade" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_cedula_identidade" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_cedula_identidade" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_tributos_federais" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_tributos_federais" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_tributos_federais'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_tributos_federais" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_tributos_federais" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_tributos_federais" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_tributos_federais(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_tributos_federais(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_tributos_federais" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_tributos_federais" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_tributos_federais" + iSeqRow).val("");
      $("#id_sc_field_doc_tributos_federais_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_tributos_federais_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_tributos_federais" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_tributos_federais" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_tributos_federais" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_tributos_federais" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_cnpj" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_cnpj" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_cnpj'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_cnpj" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_cnpj" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_cnpj" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_cnpj(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_cnpj(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_cnpj" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_cnpj" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_cnpj" + iSeqRow).val("");
      $("#id_sc_field_doc_cnpj_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_cnpj_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_cnpj" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_cnpj" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_cnpj" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_cnpj" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_cadin" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_cadin" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_cadin'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_cadin" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_cadin" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_cadin" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_cadin(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_cadin(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_cadin" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_cadin" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_cadin" + iSeqRow).val("");
      $("#id_sc_field_doc_cadin_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_cadin_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_cadin" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_cadin" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_cadin" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_cadin" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_endereco" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_endereco" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_endereco'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_endereco" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_endereco" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_endereco" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_endereco(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_endereco(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_endereco" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_endereco" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_endereco" + iSeqRow).val("");
      $("#id_sc_field_doc_endereco_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_endereco_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_endereco" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_endereco" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_endereco" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_endereco" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_pgrs" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_pgrs" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_pgrs'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_pgrs" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_pgrs" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_pgrs" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_pgrs(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_pgrs(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_pgrs" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_pgrs" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_pgrs" + iSeqRow).val("");
      $("#id_sc_field_doc_pgrs_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_pgrs_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_pgrs" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_pgrs" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_pgrs" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_pgrs" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_doc_ramo_atividade" + iSeqRow).fileupload({
    datatype: "json",
    url: "empresa_documentos_ul_save.php",
    dropZone: $("#hidden_field_data_doc_ramo_atividade" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc_ramo_atividade'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc_ramo_atividade" + iSeqRow);
        loaderContent = $("#id_img_loader_doc_ramo_atividade" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc_ramo_atividade" + iSeqRow);
        loader.show();
      }
    },
    change: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_ramo_atividade(data);
      if ('ok' != checkUploadSize) {
        e.preventDefault();
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    drop: function(e, data) {
      var checkUploadSize = scCheckUploadExtensionSize_doc_ramo_atividade(data);
      if ('ok' != checkUploadSize) {
        scJs_alert(scFormatExtensionSizeErrorMsg(checkUploadSize), function() {}, {'type': 'error'});
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $("#id_img_loader_doc_ramo_atividade" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_doc_ramo_atividade" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_doc_ramo_atividade" + iSeqRow).val("");
      $("#id_sc_field_doc_ramo_atividade_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_doc_ramo_atividade_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_doc_ramo_atividade" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_doc_ramo_atividade" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_doc_ramo_atividade" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_doc_ramo_atividade" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'empresa_documentos')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

function scCheckUploadExtensionSize_doc_ficha_cadastral(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_licenca_ambiental(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_solicitacao_mao_obra(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_falencia(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_extrato_esocial(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_crf_fgts(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_estatuto(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_cndt(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_cedula_identidade(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_tributos_federais(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_cnpj(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_cadin(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_endereco(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_pgrs(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

function scCheckUploadExtensionSize_doc_ramo_atividade(thisField)
{
    if ("files" in thisField && thisField.files.length > 0) {
        thisFileExtension = scGetFileExtension(thisField.files[0].name);

        if ("pdf" == thisFileExtension && 10485760 < thisField.files[0].size) {
            return 'err_size||PDF||10 MB';
        }

        if (!["pdf"].includes(thisFileExtension)) {
            return 'err_extension||' + thisFileExtension.toUpperCase();
        }
    }

    return 'ok';
}

