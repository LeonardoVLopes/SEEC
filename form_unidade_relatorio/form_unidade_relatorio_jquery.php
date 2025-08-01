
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
  scEventControl_data["rel_segmento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_epi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_local_trabalho" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_area" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_local_identificacao" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_supervisores" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_jornada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["info_jor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_hr_entra_sai" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_hr_almoco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_seguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_fechamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_transporte" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["info_tra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rel_alimentacao" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["rel_segmento" + iSeqRow] && scEventControl_data["rel_segmento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_segmento" + iSeqRow] && scEventControl_data["rel_segmento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_epi" + iSeqRow] && scEventControl_data["rel_epi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_epi" + iSeqRow] && scEventControl_data["rel_epi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_local_trabalho" + iSeqRow] && scEventControl_data["rel_local_trabalho" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_local_trabalho" + iSeqRow] && scEventControl_data["rel_local_trabalho" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_area" + iSeqRow] && scEventControl_data["rel_area" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_area" + iSeqRow] && scEventControl_data["rel_area" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_local_identificacao" + iSeqRow] && scEventControl_data["rel_local_identificacao" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_local_identificacao" + iSeqRow] && scEventControl_data["rel_local_identificacao" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_supervisores" + iSeqRow] && scEventControl_data["rel_supervisores" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_supervisores" + iSeqRow] && scEventControl_data["rel_supervisores" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_jornada" + iSeqRow] && scEventControl_data["rel_jornada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_jornada" + iSeqRow] && scEventControl_data["rel_jornada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["info_jor" + iSeqRow] && scEventControl_data["info_jor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["info_jor" + iSeqRow] && scEventControl_data["info_jor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_hr_entra_sai" + iSeqRow] && scEventControl_data["rel_hr_entra_sai" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_hr_entra_sai" + iSeqRow] && scEventControl_data["rel_hr_entra_sai" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_hr_almoco" + iSeqRow] && scEventControl_data["rel_hr_almoco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_hr_almoco" + iSeqRow] && scEventControl_data["rel_hr_almoco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_seguro" + iSeqRow] && scEventControl_data["rel_seguro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_seguro" + iSeqRow] && scEventControl_data["rel_seguro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_fechamento" + iSeqRow] && scEventControl_data["rel_fechamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_fechamento" + iSeqRow] && scEventControl_data["rel_fechamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_transporte" + iSeqRow] && scEventControl_data["rel_transporte" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_transporte" + iSeqRow] && scEventControl_data["rel_transporte" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["info_tra" + iSeqRow] && scEventControl_data["info_tra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["info_tra" + iSeqRow] && scEventControl_data["info_tra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rel_alimentacao" + iSeqRow] && scEventControl_data["rel_alimentacao" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rel_alimentacao" + iSeqRow] && scEventControl_data["rel_alimentacao" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("sol_id" + iSeq == fieldName) {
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
  $('#id_sc_field_rel_id' + iSeqRow).bind('change', function() { sc_form_unidade_relatorio_rel_id_onchange(this, iSeqRow) });
  $('#id_sc_field_sol_id' + iSeqRow).bind('change', function() { sc_form_unidade_relatorio_sol_id_onchange(this, iSeqRow) });
  $('#id_sc_field_rel_segmento' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_segmento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_unidade_relatorio_rel_segmento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_unidade_relatorio_rel_segmento_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_epi' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_epi_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_unidade_relatorio_rel_epi_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_unidade_relatorio_rel_epi_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_area' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_area_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_unidade_relatorio_rel_area_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_unidade_relatorio_rel_area_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_local_trabalho' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_local_trabalho_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_unidade_relatorio_rel_local_trabalho_onchange(this, iSeqRow) })
                                                .bind('click', function() { sc_form_unidade_relatorio_rel_local_trabalho_onclick(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_unidade_relatorio_rel_local_trabalho_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_local_identificacao' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_local_identificacao_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_unidade_relatorio_rel_local_identificacao_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_unidade_relatorio_rel_local_identificacao_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_supervisores' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_supervisores_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_unidade_relatorio_rel_supervisores_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_unidade_relatorio_rel_supervisores_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_jornada' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_jornada_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_unidade_relatorio_rel_jornada_onchange(this, iSeqRow) })
                                         .bind('click', function() { sc_form_unidade_relatorio_rel_jornada_onclick(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_unidade_relatorio_rel_jornada_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_hr_entra_sai' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_hr_entra_sai_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_unidade_relatorio_rel_hr_entra_sai_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_unidade_relatorio_rel_hr_entra_sai_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_hr_almoco' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_hr_almoco_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_unidade_relatorio_rel_hr_almoco_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_unidade_relatorio_rel_hr_almoco_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_seguro' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_seguro_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_unidade_relatorio_rel_seguro_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_unidade_relatorio_rel_seguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_fechamento' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_fechamento_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_unidade_relatorio_rel_fechamento_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_unidade_relatorio_rel_fechamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_transporte' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_transporte_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_unidade_relatorio_rel_transporte_onchange(this, iSeqRow) })
                                            .bind('click', function() { sc_form_unidade_relatorio_rel_transporte_onclick(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_unidade_relatorio_rel_transporte_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_alimentacao' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_rel_alimentacao_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_unidade_relatorio_rel_alimentacao_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_unidade_relatorio_rel_alimentacao_onfocus(this, iSeqRow) });
  $('#id_sc_field_rel_data' + iSeqRow).bind('change', function() { sc_form_unidade_relatorio_rel_data_onchange(this, iSeqRow) });
  $('#id_sc_field_info_jor' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_info_jor_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_unidade_relatorio_info_jor_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_unidade_relatorio_info_jor_onfocus(this, iSeqRow) });
  $('#id_sc_field_info_tra' + iSeqRow).bind('blur', function() { sc_form_unidade_relatorio_info_tra_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_unidade_relatorio_info_tra_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_unidade_relatorio_info_tra_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-rel_local_trabalho' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-rel_supervisores' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-rel_jornada' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-rel_seguro' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-rel_fechamento' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-rel_transporte' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-rel_alimentacao' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_unidade_relatorio_rel_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_sol_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_segmento_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_segmento();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_segmento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_segmento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_epi_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_epi();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_epi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_epi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_area_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_area();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_area_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_area_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_local_trabalho_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_local_trabalho();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_local_trabalho_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_local_trabalho_onclick(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_event_rel_local_trabalho_onclick();
}

function sc_form_unidade_relatorio_rel_local_trabalho_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_local_identificacao_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_local_identificacao();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_local_identificacao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_local_identificacao_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_supervisores_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_supervisores();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_supervisores_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_supervisores_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_jornada_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_jornada();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_jornada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_jornada_onclick(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_event_rel_jornada_onclick();
}

function sc_form_unidade_relatorio_rel_jornada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_hr_entra_sai_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_hr_entra_sai();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_hr_entra_sai_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_hr_entra_sai_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_hr_almoco_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_hr_almoco();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_hr_almoco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_hr_almoco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_seguro_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_seguro();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_seguro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_seguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_fechamento_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_fechamento();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_fechamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_fechamento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_transporte_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_transporte();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_transporte_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_transporte_onclick(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_event_rel_transporte_onclick();
}

function sc_form_unidade_relatorio_rel_transporte_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_alimentacao_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_rel_alimentacao();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_rel_alimentacao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_rel_alimentacao_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_rel_data_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_info_jor_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_info_jor();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_info_jor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_info_jor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidade_relatorio_info_tra_onblur(oThis, iSeqRow) {
  do_ajax_form_unidade_relatorio_validate_info_tra();
  scCssBlur(oThis);
}

function sc_form_unidade_relatorio_info_tra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidade_relatorio_info_tra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("rel_segmento", "", status);
	displayChange_field("rel_epi", "", status);
	displayChange_field("rel_local_trabalho", "", status);
	displayChange_field("rel_area", "", status);
	displayChange_field("rel_local_identificacao", "", status);
	displayChange_field("rel_supervisores", "", status);
	displayChange_field("rel_jornada", "", status);
	displayChange_field("info_jor", "", status);
	displayChange_field("rel_hr_entra_sai", "", status);
	displayChange_field("rel_hr_almoco", "", status);
	displayChange_field("rel_seguro", "", status);
	displayChange_field("rel_fechamento", "", status);
	displayChange_field("rel_transporte", "", status);
	displayChange_field("info_tra", "", status);
	displayChange_field("rel_alimentacao", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_rel_segmento(row, status);
	displayChange_field_rel_epi(row, status);
	displayChange_field_rel_local_trabalho(row, status);
	displayChange_field_rel_area(row, status);
	displayChange_field_rel_local_identificacao(row, status);
	displayChange_field_rel_supervisores(row, status);
	displayChange_field_rel_jornada(row, status);
	displayChange_field_info_jor(row, status);
	displayChange_field_rel_hr_entra_sai(row, status);
	displayChange_field_rel_hr_almoco(row, status);
	displayChange_field_rel_seguro(row, status);
	displayChange_field_rel_fechamento(row, status);
	displayChange_field_rel_transporte(row, status);
	displayChange_field_info_tra(row, status);
	displayChange_field_rel_alimentacao(row, status);
}

function displayChange_field(field, row, status) {
	if ("rel_segmento" == field) {
		displayChange_field_rel_segmento(row, status);
	}
	if ("rel_epi" == field) {
		displayChange_field_rel_epi(row, status);
	}
	if ("rel_local_trabalho" == field) {
		displayChange_field_rel_local_trabalho(row, status);
	}
	if ("rel_area" == field) {
		displayChange_field_rel_area(row, status);
	}
	if ("rel_local_identificacao" == field) {
		displayChange_field_rel_local_identificacao(row, status);
	}
	if ("rel_supervisores" == field) {
		displayChange_field_rel_supervisores(row, status);
	}
	if ("rel_jornada" == field) {
		displayChange_field_rel_jornada(row, status);
	}
	if ("info_jor" == field) {
		displayChange_field_info_jor(row, status);
	}
	if ("rel_hr_entra_sai" == field) {
		displayChange_field_rel_hr_entra_sai(row, status);
	}
	if ("rel_hr_almoco" == field) {
		displayChange_field_rel_hr_almoco(row, status);
	}
	if ("rel_seguro" == field) {
		displayChange_field_rel_seguro(row, status);
	}
	if ("rel_fechamento" == field) {
		displayChange_field_rel_fechamento(row, status);
	}
	if ("rel_transporte" == field) {
		displayChange_field_rel_transporte(row, status);
	}
	if ("info_tra" == field) {
		displayChange_field_info_tra(row, status);
	}
	if ("rel_alimentacao" == field) {
		displayChange_field_rel_alimentacao(row, status);
	}
}

function displayChange_field_rel_segmento(row, status) {
    var fieldId;
}

function displayChange_field_rel_epi(row, status) {
    var fieldId;
}

function displayChange_field_rel_local_trabalho(row, status) {
    var fieldId;
}

function displayChange_field_rel_area(row, status) {
    var fieldId;
}

function displayChange_field_rel_local_identificacao(row, status) {
    var fieldId;
}

function displayChange_field_rel_supervisores(row, status) {
    var fieldId;
}

function displayChange_field_rel_jornada(row, status) {
    var fieldId;
}

function displayChange_field_info_jor(row, status) {
    var fieldId;
}

function displayChange_field_rel_hr_entra_sai(row, status) {
    var fieldId;
}

function displayChange_field_rel_hr_almoco(row, status) {
    var fieldId;
}

function displayChange_field_rel_seguro(row, status) {
    var fieldId;
}

function displayChange_field_rel_fechamento(row, status) {
    var fieldId;
}

function displayChange_field_rel_transporte(row, status) {
    var fieldId;
}

function displayChange_field_info_tra(row, status) {
    var fieldId;
}

function displayChange_field_rel_alimentacao(row, status) {
    var fieldId;
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_unidade_relatorio_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_rel_data" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_rel_data" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_unidade_relatorio_validate_rel_data(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['rel_data']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_unidade_relatorio')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "sol_id" == specificField) {
    scJQSelect2Add_sol_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_sol_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_sol_id_obj" : "#id_sc_field_sol_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_sol_id_obj',
      dropdownCssClass: 'css_sol_id_obj',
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
  scJQUploadAdd(iLine);
  scJQPasswordToggleAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_sol_id) { displayChange_field_sol_id(iLine, "on"); } }, 150);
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

