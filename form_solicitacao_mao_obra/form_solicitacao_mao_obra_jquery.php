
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
  scEventControl_data["sol_repre_nome" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_regime" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_remuneracao" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_local_atividade" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_local_atividade_desc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_vagas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_funcao" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_dla" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_dail" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sol_pgrs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["conf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["sol_repre_nome" + iSeqRow] && scEventControl_data["sol_repre_nome" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_repre_nome" + iSeqRow] && scEventControl_data["sol_repre_nome" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_id" + iSeqRow] && scEventControl_data["uni_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_id" + iSeqRow] && scEventControl_data["uni_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_regime" + iSeqRow] && scEventControl_data["sol_regime" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_regime" + iSeqRow] && scEventControl_data["sol_regime" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_remuneracao" + iSeqRow] && scEventControl_data["sol_remuneracao" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_remuneracao" + iSeqRow] && scEventControl_data["sol_remuneracao" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_local_atividade" + iSeqRow] && scEventControl_data["sol_local_atividade" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_local_atividade" + iSeqRow] && scEventControl_data["sol_local_atividade" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_local_atividade_desc" + iSeqRow] && scEventControl_data["sol_local_atividade_desc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_local_atividade_desc" + iSeqRow] && scEventControl_data["sol_local_atividade_desc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_vagas" + iSeqRow] && scEventControl_data["sol_vagas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_vagas" + iSeqRow] && scEventControl_data["sol_vagas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_funcao" + iSeqRow] && scEventControl_data["sol_funcao" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_funcao" + iSeqRow] && scEventControl_data["sol_funcao" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_dla" + iSeqRow] && scEventControl_data["sol_dla" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_dla" + iSeqRow] && scEventControl_data["sol_dla" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_dail" + iSeqRow] && scEventControl_data["sol_dail" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_dail" + iSeqRow] && scEventControl_data["sol_dail" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sol_pgrs" + iSeqRow] && scEventControl_data["sol_pgrs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sol_pgrs" + iSeqRow] && scEventControl_data["sol_pgrs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["conf" + iSeqRow] && scEventControl_data["conf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["conf" + iSeqRow] && scEventControl_data["conf" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("sol_repre_nome" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("uni_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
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
  $('#id_sc_field_sol_id' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_id_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_repre_nome' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_repre_nome_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_solicitacao_mao_obra_sol_repre_nome_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_repre_nome_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_repre_rg' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_repre_rg_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_repre_cpf' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_repre_cpf_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_emp' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_emp_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_emp_endereco' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_emp_endereco_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_vagas' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_vagas_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_solicitacao_mao_obra_sol_vagas_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_vagas_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_unidade' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_unidade_onchange(this, iSeqRow) });
  $('#id_sc_field_uni_id' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_uni_id_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_solicitacao_mao_obra_uni_id_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_solicitacao_mao_obra_uni_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_funcao' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_funcao_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_solicitacao_mao_obra_sol_funcao_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_funcao_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_periodo' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_periodo_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_remuneracao' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_remuneracao_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_solicitacao_mao_obra_sol_remuneracao_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_remuneracao_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_regime' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_regime_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_solicitacao_mao_obra_sol_regime_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_regime_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_local_atividade' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_local_atividade_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_solicitacao_mao_obra_sol_local_atividade_onchange(this, iSeqRow) })
                                                 .bind('click', function() { sc_form_solicitacao_mao_obra_sol_local_atividade_onclick(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_local_atividade_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_dla' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_dla_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_solicitacao_mao_obra_sol_dla_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_dla_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_dail' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_dail_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_solicitacao_mao_obra_sol_dail_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_dail_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_pgrs' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_pgrs_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_solicitacao_mao_obra_sol_pgrs_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_pgrs_onfocus(this, iSeqRow) });
  $('#id_sc_field_sol_municipio' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_municipio_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_status' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_status_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_data_geracao' + iSeqRow).bind('change', function() { sc_form_solicitacao_mao_obra_sol_data_geracao_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_local_atividade_desc' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_sol_local_atividade_desc_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_form_solicitacao_mao_obra_sol_local_atividade_desc_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_form_solicitacao_mao_obra_sol_local_atividade_desc_onfocus(this, iSeqRow) });
  $('#id_sc_field_conf' + iSeqRow).bind('blur', function() { sc_form_solicitacao_mao_obra_conf_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_solicitacao_mao_obra_conf_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_solicitacao_mao_obra_conf_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-sol_regime' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sol_remuneracao' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sol_local_atividade' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sol_dla' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sol_dail' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sol_pgrs' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-conf' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_solicitacao_mao_obra_sol_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_repre_nome_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_repre_nome();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_repre_nome_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_repre_nome_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_repre_rg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_repre_cpf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_emp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_emp_endereco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_vagas_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_vagas();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_vagas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_vagas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_unidade_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_uni_id_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_uni_id();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_uni_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_uni_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_funcao_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_funcao();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_funcao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_funcao_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_periodo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_remuneracao_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_remuneracao();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_remuneracao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_remuneracao_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_regime_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_regime();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_regime_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_regime_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_local_atividade_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_local_atividade();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_local_atividade_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_local_atividade_onclick(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_event_sol_local_atividade_onclick();
}

function sc_form_solicitacao_mao_obra_sol_local_atividade_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_dla_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_dla();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_dla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_dla_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_dail_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_dail();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_dail_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_dail_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_pgrs_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_pgrs();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_pgrs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_pgrs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_sol_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_status_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_data_geracao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_local_atividade_desc_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_sol_local_atividade_desc();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_sol_local_atividade_desc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_sol_local_atividade_desc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_solicitacao_mao_obra_conf_onblur(oThis, iSeqRow) {
  do_ajax_form_solicitacao_mao_obra_validate_conf();
  scCssBlur(oThis);
}

function sc_form_solicitacao_mao_obra_conf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_solicitacao_mao_obra_conf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("sol_repre_nome", "", status);
	displayChange_field("uni_id", "", status);
	displayChange_field("sol_regime", "", status);
	displayChange_field("sol_remuneracao", "", status);
	displayChange_field("sol_local_atividade", "", status);
	displayChange_field("sol_local_atividade_desc", "", status);
	displayChange_field("sol_vagas", "", status);
	displayChange_field("sol_funcao", "", status);
	displayChange_field("sol_dla", "", status);
	displayChange_field("sol_dail", "", status);
	displayChange_field("sol_pgrs", "", status);
	displayChange_field("conf", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_sol_repre_nome(row, status);
	displayChange_field_uni_id(row, status);
	displayChange_field_sol_regime(row, status);
	displayChange_field_sol_remuneracao(row, status);
	displayChange_field_sol_local_atividade(row, status);
	displayChange_field_sol_local_atividade_desc(row, status);
	displayChange_field_sol_vagas(row, status);
	displayChange_field_sol_funcao(row, status);
	displayChange_field_sol_dla(row, status);
	displayChange_field_sol_dail(row, status);
	displayChange_field_sol_pgrs(row, status);
	displayChange_field_conf(row, status);
}

function displayChange_field(field, row, status) {
	if ("sol_repre_nome" == field) {
		displayChange_field_sol_repre_nome(row, status);
	}
	if ("uni_id" == field) {
		displayChange_field_uni_id(row, status);
	}
	if ("sol_regime" == field) {
		displayChange_field_sol_regime(row, status);
	}
	if ("sol_remuneracao" == field) {
		displayChange_field_sol_remuneracao(row, status);
	}
	if ("sol_local_atividade" == field) {
		displayChange_field_sol_local_atividade(row, status);
	}
	if ("sol_local_atividade_desc" == field) {
		displayChange_field_sol_local_atividade_desc(row, status);
	}
	if ("sol_vagas" == field) {
		displayChange_field_sol_vagas(row, status);
	}
	if ("sol_funcao" == field) {
		displayChange_field_sol_funcao(row, status);
	}
	if ("sol_dla" == field) {
		displayChange_field_sol_dla(row, status);
	}
	if ("sol_dail" == field) {
		displayChange_field_sol_dail(row, status);
	}
	if ("sol_pgrs" == field) {
		displayChange_field_sol_pgrs(row, status);
	}
	if ("conf" == field) {
		displayChange_field_conf(row, status);
	}
}

function displayChange_field_sol_repre_nome(row, status) {
    var fieldId;
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_sol_repre_nome__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_sol_repre_nome" + row).select2("destroy");
		}
		scJQSelect2Add(row, "sol_repre_nome");
	}
}

function displayChange_field_uni_id(row, status) {
    var fieldId;
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_uni_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_uni_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "uni_id");
	}
}

function displayChange_field_sol_regime(row, status) {
    var fieldId;
}

function displayChange_field_sol_remuneracao(row, status) {
    var fieldId;
}

function displayChange_field_sol_local_atividade(row, status) {
    var fieldId;
}

function displayChange_field_sol_local_atividade_desc(row, status) {
    var fieldId;
}

function displayChange_field_sol_vagas(row, status) {
    var fieldId;
}

function displayChange_field_sol_funcao(row, status) {
    var fieldId;
}

function displayChange_field_sol_dla(row, status) {
    var fieldId;
}

function displayChange_field_sol_dail(row, status) {
    var fieldId;
}

function displayChange_field_sol_pgrs(row, status) {
    var fieldId;
}

function displayChange_field_conf(row, status) {
    var fieldId;
}

function scRecreateSelect2() {
	displayChange_field_sol_repre_nome("all", "on");
	displayChange_field_uni_id("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_solicitacao_mao_obra_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_sol_data_geracao" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_sol_data_geracao" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_solicitacao_mao_obra_validate_sol_data_geracao(iSeqRow);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['sol_data_geracao']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
} // scJQCalendarAdd

function scJQSpinAdd(iSeqRow) {
  $("#id_sc_field_sol_vagas" + iSeqRow).spinner({
    max: 9999999999,
    min: 0,
    step: 1,
    page: 5,
    change: function(event, ui) {
      $(this).trigger("change");
    },
    stop: function(event, ui) {
      $(this).trigger("change");
    }
  });
} // scJQSpinAdd

function scJQPopupAdd(iSeqRow) {
  $('.scFormPopupBubble' + iSeqRow).each(function() {
    var distance = 10;
    var time = 250;
    var hideDelay = 500;
    var hideDelayTimer = null;
    var beingShown = false;
    var shown = false;
    var trigger = $('.scFormPopupTrigger', this);
    var info = $('.scFormPopup', this).css('opacity', 0);
    $([trigger.get(0), info.get(0)]).mouseover(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      if (beingShown || shown) {
        // don't trigger the animation again
        return;
      } else {
        // reset position of info box
        beingShown = true;
        info.css({
          top: trigger.offset().top - (info.height() - trigger.height()),
          left: trigger.offset().left - ((info.width() - trigger.width()) / 2),
          display: 'block'
        }).animate({
          top: '-=' + distance + 'px',
          opacity: 1
        }, time, 'swing', function() {
          beingShown = false;
          shown = true;
        });
      }
      return false;
      }).mouseout(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      hideDelayTimer = setTimeout(function() {
        hideDelayTimer = null;
        info.animate({
          top: '-=' + distance + 'px',
          opacity: 0
        }, time, 'swing', function() {
          shown = false;
          info.css('display', 'none');
        });
      }, hideDelay);
      return false;
    });
  });
} // scJQPopupAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_solicitacao_mao_obra')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "sol_repre_nome" == specificField) {
    scJQSelect2Add_sol_repre_nome(seqRow);
  }
  if (null == specificField || "uni_id" == specificField) {
    scJQSelect2Add_uni_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_sol_repre_nome(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_sol_repre_nome_obj" : "#id_sc_field_sol_repre_nome" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_sol_repre_nome_obj',
      dropdownCssClass: 'css_sol_repre_nome_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_uni_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_uni_id_obj" : "#id_sc_field_uni_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_uni_id_obj',
      dropdownCssClass: 'css_uni_id_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQSpinAdd(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQPasswordToggleAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_sol_repre_nome) { displayChange_field_sol_repre_nome(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_uni_id) { displayChange_field_uni_id(iLine, "on"); } }, 150);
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

