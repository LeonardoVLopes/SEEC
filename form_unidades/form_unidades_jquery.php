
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
  scEventControl_data["aviso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_nome" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_cnpj" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_endereco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_cep" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["unid_telefone" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_agencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_conta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_geral" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_geral_email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_geral_rg" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_geral_cpf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_geral_tel" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_geral_cargo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_prod" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_prod_tel" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_prod_email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_geral_rg_doc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["uni_dire_geral_publi_doc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["aviso" + iSeqRow] && scEventControl_data["aviso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aviso" + iSeqRow] && scEventControl_data["aviso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_nome" + iSeqRow] && scEventControl_data["uni_nome" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_nome" + iSeqRow] && scEventControl_data["uni_nome" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_cnpj" + iSeqRow] && scEventControl_data["uni_cnpj" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_cnpj" + iSeqRow] && scEventControl_data["uni_cnpj" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_endereco" + iSeqRow] && scEventControl_data["uni_endereco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_endereco" + iSeqRow] && scEventControl_data["uni_endereco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_municipio" + iSeqRow] && scEventControl_data["uni_municipio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_municipio" + iSeqRow] && scEventControl_data["uni_municipio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_cep" + iSeqRow] && scEventControl_data["uni_cep" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_cep" + iSeqRow] && scEventControl_data["uni_cep" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["unid_telefone" + iSeqRow] && scEventControl_data["unid_telefone" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["unid_telefone" + iSeqRow] && scEventControl_data["unid_telefone" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_agencia" + iSeqRow] && scEventControl_data["uni_agencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_agencia" + iSeqRow] && scEventControl_data["uni_agencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_conta" + iSeqRow] && scEventControl_data["uni_conta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_conta" + iSeqRow] && scEventControl_data["uni_conta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral" + iSeqRow] && scEventControl_data["uni_dire_geral" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral" + iSeqRow] && scEventControl_data["uni_dire_geral" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_email" + iSeqRow] && scEventControl_data["uni_dire_geral_email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_email" + iSeqRow] && scEventControl_data["uni_dire_geral_email" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_rg" + iSeqRow] && scEventControl_data["uni_dire_geral_rg" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_rg" + iSeqRow] && scEventControl_data["uni_dire_geral_rg" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_cpf" + iSeqRow] && scEventControl_data["uni_dire_geral_cpf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_cpf" + iSeqRow] && scEventControl_data["uni_dire_geral_cpf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_tel" + iSeqRow] && scEventControl_data["uni_dire_geral_tel" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_tel" + iSeqRow] && scEventControl_data["uni_dire_geral_tel" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_cargo" + iSeqRow] && scEventControl_data["uni_dire_geral_cargo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_geral_cargo" + iSeqRow] && scEventControl_data["uni_dire_geral_cargo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_prod" + iSeqRow] && scEventControl_data["uni_dire_prod" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_prod" + iSeqRow] && scEventControl_data["uni_dire_prod" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_prod_tel" + iSeqRow] && scEventControl_data["uni_dire_prod_tel" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_prod_tel" + iSeqRow] && scEventControl_data["uni_dire_prod_tel" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_prod_email" + iSeqRow] && scEventControl_data["uni_dire_prod_email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_dire_prod_email" + iSeqRow] && scEventControl_data["uni_dire_prod_email" + iSeqRow]["change"]) {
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
  $('#id_sc_field_uni_id' + iSeqRow).bind('change', function() { sc_form_unidades_uni_id_onchange(this, iSeqRow) });
  $('#id_sc_field_uni_apelido' + iSeqRow).bind('change', function() { sc_form_unidades_uni_apelido_onchange(this, iSeqRow) });
  $('#id_sc_field_uni_nome' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_nome_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_unidades_uni_nome_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_unidades_uni_nome_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_cnpj' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_cnpj_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_unidades_uni_cnpj_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_unidades_uni_cnpj_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_endereco' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_endereco_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_unidades_uni_endereco_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_unidades_uni_endereco_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_municipio' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_municipio_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_unidades_uni_municipio_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_unidades_uni_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_cep' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_cep_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_unidades_uni_cep_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_unidades_uni_cep_onfocus(this, iSeqRow) });
  $('#id_sc_field_unid_telefone' + iSeqRow).bind('blur', function() { sc_form_unidades_unid_telefone_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_unidades_unid_telefone_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_unidades_unid_telefone_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_agencia' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_agencia_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_unidades_uni_agencia_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_unidades_uni_agencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_conta' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_conta_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_unidades_uni_conta_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_unidades_uni_conta_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_geral_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_unidades_uni_dire_geral_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_unidades_uni_dire_geral_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_rg' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_geral_rg_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_unidades_uni_dire_geral_rg_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_unidades_uni_dire_geral_rg_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_cpf' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_geral_cpf_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_unidades_uni_dire_geral_cpf_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_unidades_uni_dire_geral_cpf_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_email' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_geral_email_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_unidades_uni_dire_geral_email_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_unidades_uni_dire_geral_email_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_tel' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_geral_tel_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_unidades_uni_dire_geral_tel_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_unidades_uni_dire_geral_tel_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_prod' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_prod_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_unidades_uni_dire_prod_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_unidades_uni_dire_prod_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_prod_tel' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_prod_tel_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_unidades_uni_dire_prod_tel_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_unidades_uni_dire_prod_tel_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_prod_email' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_prod_email_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_unidades_uni_dire_prod_email_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_unidades_uni_dire_prod_email_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_orgao' + iSeqRow).bind('change', function() { sc_form_unidades_uni_dire_geral_orgao_onchange(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_rg_doc' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_geral_rg_doc_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_unidades_uni_dire_geral_rg_doc_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_unidades_uni_dire_geral_rg_doc_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_rg_doc_stat' + iSeqRow).bind('change', function() { sc_form_unidades_uni_dire_geral_rg_doc_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_publi_doc' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_geral_publi_doc_onblur(this, iSeqRow) })
                                                      .bind('change', function() { sc_form_unidades_uni_dire_geral_publi_doc_onchange(this, iSeqRow) })
                                                      .bind('focus', function() { sc_form_unidades_uni_dire_geral_publi_doc_onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_publi_doc_stat' + iSeqRow).bind('change', function() { sc_form_unidades_uni_dire_geral_publi_doc_stat_onchange(this, iSeqRow) });
  $('#id_sc_field_uni_dire_geral_cargo' + iSeqRow).bind('blur', function() { sc_form_unidades_uni_dire_geral_cargo_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_unidades_uni_dire_geral_cargo_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_unidades_uni_dire_geral_cargo_onfocus(this, iSeqRow) });
  $('#id_sc_field_aviso' + iSeqRow).bind('blur', function() { sc_form_unidades_aviso_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_unidades_aviso_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_unidades_aviso_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_unidades_uni_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_apelido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_nome_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_nome();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_nome_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_nome_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_cnpj_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_cnpj();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_cnpj_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_cnpj_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_endereco_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_endereco();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_endereco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_endereco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_municipio();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_municipio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_cep_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_cep();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_cep_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_cep_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_unid_telefone_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_unid_telefone();
  scCssBlur(oThis);
}

function sc_form_unidades_unid_telefone_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_unid_telefone_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_agencia_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_agencia();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_agencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_agencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_conta_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_conta();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_conta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_conta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_geral_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_geral();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_geral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_geral_rg_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_geral_rg();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_geral_rg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_rg_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_geral_cpf_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_geral_cpf();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_geral_cpf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_cpf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_geral_email_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_geral_email();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_geral_email_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_geral_tel_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_geral_tel();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_geral_tel_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_tel_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_prod_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_prod();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_prod_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_prod_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_prod_tel_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_prod_tel();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_prod_tel_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_prod_tel_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_prod_email_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_prod_email();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_prod_email_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_prod_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_geral_orgao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_rg_doc_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_geral_rg_doc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_rg_doc_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_geral_rg_doc_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_publi_doc_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_geral_publi_doc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_publi_doc_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_unidades_uni_dire_geral_publi_doc_stat_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_cargo_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_uni_dire_geral_cargo();
  scCssBlur(oThis);
}

function sc_form_unidades_uni_dire_geral_cargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_uni_dire_geral_cargo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_unidades_aviso_onblur(oThis, iSeqRow) {
  do_ajax_form_unidades_validate_aviso();
  scCssBlur(oThis);
}

function sc_form_unidades_aviso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_unidades_aviso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
	if ("2" == block) {
		displayChange_block_2(status);
	}
	if ("3" == block) {
		displayChange_block_3(status);
	}
	if ("4" == block) {
		displayChange_block_4(status);
	}
	if ("5" == block) {
		displayChange_block_5(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("aviso", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("uni_nome", "", status);
	displayChange_field("uni_cnpj", "", status);
	displayChange_field("uni_endereco", "", status);
	displayChange_field("uni_municipio", "", status);
	displayChange_field("uni_cep", "", status);
	displayChange_field("unid_telefone", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("uni_agencia", "", status);
	displayChange_field("uni_conta", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("uni_dire_geral", "", status);
	displayChange_field("uni_dire_geral_email", "", status);
	displayChange_field("uni_dire_geral_rg", "", status);
	displayChange_field("uni_dire_geral_cpf", "", status);
	displayChange_field("uni_dire_geral_tel", "", status);
	displayChange_field("uni_dire_geral_cargo", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("uni_dire_prod", "", status);
	displayChange_field("uni_dire_prod_tel", "", status);
	displayChange_field("uni_dire_prod_email", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("uni_dire_geral_rg_doc", "", status);
	displayChange_field("uni_dire_geral_publi_doc", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_aviso(row, status);
	displayChange_field_uni_nome(row, status);
	displayChange_field_uni_cnpj(row, status);
	displayChange_field_uni_endereco(row, status);
	displayChange_field_uni_municipio(row, status);
	displayChange_field_uni_cep(row, status);
	displayChange_field_unid_telefone(row, status);
	displayChange_field_uni_agencia(row, status);
	displayChange_field_uni_conta(row, status);
	displayChange_field_uni_dire_geral(row, status);
	displayChange_field_uni_dire_geral_email(row, status);
	displayChange_field_uni_dire_geral_rg(row, status);
	displayChange_field_uni_dire_geral_cpf(row, status);
	displayChange_field_uni_dire_geral_tel(row, status);
	displayChange_field_uni_dire_geral_cargo(row, status);
	displayChange_field_uni_dire_prod(row, status);
	displayChange_field_uni_dire_prod_tel(row, status);
	displayChange_field_uni_dire_prod_email(row, status);
	displayChange_field_uni_dire_geral_rg_doc(row, status);
	displayChange_field_uni_dire_geral_publi_doc(row, status);
}

function displayChange_field(field, row, status) {
	if ("aviso" == field) {
		displayChange_field_aviso(row, status);
	}
	if ("uni_nome" == field) {
		displayChange_field_uni_nome(row, status);
	}
	if ("uni_cnpj" == field) {
		displayChange_field_uni_cnpj(row, status);
	}
	if ("uni_endereco" == field) {
		displayChange_field_uni_endereco(row, status);
	}
	if ("uni_municipio" == field) {
		displayChange_field_uni_municipio(row, status);
	}
	if ("uni_cep" == field) {
		displayChange_field_uni_cep(row, status);
	}
	if ("unid_telefone" == field) {
		displayChange_field_unid_telefone(row, status);
	}
	if ("uni_agencia" == field) {
		displayChange_field_uni_agencia(row, status);
	}
	if ("uni_conta" == field) {
		displayChange_field_uni_conta(row, status);
	}
	if ("uni_dire_geral" == field) {
		displayChange_field_uni_dire_geral(row, status);
	}
	if ("uni_dire_geral_email" == field) {
		displayChange_field_uni_dire_geral_email(row, status);
	}
	if ("uni_dire_geral_rg" == field) {
		displayChange_field_uni_dire_geral_rg(row, status);
	}
	if ("uni_dire_geral_cpf" == field) {
		displayChange_field_uni_dire_geral_cpf(row, status);
	}
	if ("uni_dire_geral_tel" == field) {
		displayChange_field_uni_dire_geral_tel(row, status);
	}
	if ("uni_dire_geral_cargo" == field) {
		displayChange_field_uni_dire_geral_cargo(row, status);
	}
	if ("uni_dire_prod" == field) {
		displayChange_field_uni_dire_prod(row, status);
	}
	if ("uni_dire_prod_tel" == field) {
		displayChange_field_uni_dire_prod_tel(row, status);
	}
	if ("uni_dire_prod_email" == field) {
		displayChange_field_uni_dire_prod_email(row, status);
	}
	if ("uni_dire_geral_rg_doc" == field) {
		displayChange_field_uni_dire_geral_rg_doc(row, status);
	}
	if ("uni_dire_geral_publi_doc" == field) {
		displayChange_field_uni_dire_geral_publi_doc(row, status);
	}
}

function displayChange_field_aviso(row, status) {
    var fieldId;
}

function displayChange_field_uni_nome(row, status) {
    var fieldId;
}

function displayChange_field_uni_cnpj(row, status) {
    var fieldId;
}

function displayChange_field_uni_endereco(row, status) {
    var fieldId;
}

function displayChange_field_uni_municipio(row, status) {
    var fieldId;
}

function displayChange_field_uni_cep(row, status) {
    var fieldId;
}

function displayChange_field_unid_telefone(row, status) {
    var fieldId;
}

function displayChange_field_uni_agencia(row, status) {
    var fieldId;
}

function displayChange_field_uni_conta(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_geral(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_geral_email(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_geral_rg(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_geral_cpf(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_geral_tel(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_geral_cargo(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_prod(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_prod_tel(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_prod_email(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_geral_rg_doc(row, status) {
    var fieldId;
}

function displayChange_field_uni_dire_geral_publi_doc(row, status) {
    var fieldId;
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_unidades_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(21);
		}
	}
}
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
  $("#id_sc_field_uni_dire_geral_rg_doc" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_unidades_ul_save.php",
    dropZone: $("#hidden_field_data_uni_dire_geral_rg_doc" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'uni_dire_geral_rg_doc'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_uni_dire_geral_rg_doc" + iSeqRow);
        loaderContent = $("#id_img_loader_uni_dire_geral_rg_doc" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_uni_dire_geral_rg_doc" + iSeqRow);
        loader.show();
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
        $("#id_img_loader_uni_dire_geral_rg_doc" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_uni_dire_geral_rg_doc" + iSeqRow).hide();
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
      $("#id_sc_field_uni_dire_geral_rg_doc" + iSeqRow).val("");
      $("#id_sc_field_uni_dire_geral_rg_doc_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_uni_dire_geral_rg_doc_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_uni_dire_geral_rg_doc" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_uni_dire_geral_rg_doc" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_uni_dire_geral_rg_doc" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_uni_dire_geral_rg_doc" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

  $("#id_sc_field_uni_dire_geral_publi_doc" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_unidades_ul_save.php",
    dropZone: $("#hidden_field_data_uni_dire_geral_publi_doc" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'uni_dire_geral_publi_doc'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_uni_dire_geral_publi_doc" + iSeqRow);
        loaderContent = $("#id_img_loader_uni_dire_geral_publi_doc" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_uni_dire_geral_publi_doc" + iSeqRow);
        loader.show();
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
        $("#id_img_loader_uni_dire_geral_publi_doc" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_uni_dire_geral_publi_doc" + iSeqRow).hide();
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
      $("#id_sc_field_uni_dire_geral_publi_doc" + iSeqRow).val("");
      $("#id_sc_field_uni_dire_geral_publi_doc_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_uni_dire_geral_publi_doc_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_uni_dire_geral_publi_doc" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_uni_dire_geral_publi_doc" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_uni_dire_geral_publi_doc" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_uni_dire_geral_publi_doc" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_unidades')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  scJQPopupAdd(iLine);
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

