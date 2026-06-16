$(document).ready(function(){

    if($('#gridProforma').length == 0) return;

    loadAngajatiEmitent();
    loadGridProforma();
    initArticolAutocomplete();
    initLeadSearch();

});


// =============================================
// ANGAJATI SELECT
// =============================================
function loadAngajatiEmitent(){
    $.ajax({
        type: "POST",
        url: req + 'getAngajatiProforma',
        dataType: "json",
        success: function(data){
            if(!data.err && data.data){
                var opts = '<option value="">- alege -</option>';
                $.each(data.data, function(i, a){
                    opts += '<option value="' + a.angajatid + '">' + a.nume + '</option>';
                });
                $('#angajat_emitent').html(opts);
            }
        }
    });
}


// =============================================
// DATATABLE - LISTA PROFORMA
// =============================================
function loadGridProforma(){

    var dataTable = $('#gridProforma').DataTable({
        "processing": true,
        "serverSide": true,
        "language": {"url": web_path + "web/assets/datatables/ro.txt"},
        "ajax": {
            url: req + 'loadGridProforma',
            type: "POST",
            data: function(d){
                d.filter_status_prof = $('#filter_status_prof').val();
            }
        },
        "scrollY": 220,
        "dom": "ZBfrtiS",
        "deferRender": true,
        "colReorder": true,
        "columns": [
            {title:"Id",         data:"proforma_id",  className:"dt-body-right"},
            {title:"Nr.",        data:"nr_proforma"},
            {title:"Lead",       data:"lead_nume"},
            {title:"Data",       data:"data_emisa",   bSearchable:false},
            {title:"Expirare",   data:"data_expirare",bSearchable:false},
            {title:"Status",     data:"status",       bSearchable:false},
            {title:"Valuta",     data:"valuta",       bSearchable:false, className:"dt-body-center"},
            {title:"Total",      data:"total",        bSearchable:false, className:"dt-body-right"},
            {title:"Emitent",    data:"angajat",      bSearchable:false},
        ],
        "columnDefs": [
            {"visible":false, "searchable":false, "targets":[0]},
            {"targets":[5], "render": function(data){
                var cls = {Schita:'default', Trimis:'info', Acceptat:'success', Refuzat:'danger', Expirat:'warning'};
                return '<span class="label label-' + (cls[data]||'default') + '">' + (data||'') + '</span>';
            }}
        ],
        "order": [[0,"desc"]],
        "buttons": [
            {extend:'excel', className:'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr:'Descarca Excel'},
            {text:'Reload', className:'btn default', action:function(e,dt){ dt.ajax.reload(); }}
        ]
    });

    $('#gridProforma tbody').on('click', 'tr', function(){
        if($(this).hasClass('selectat')){
            $(this).removeClass('selectat');
        } else {
            dataTable.$('tr.selectat').removeClass('selectat');
            $(this).addClass('selectat');
        }
        var data = dataTable.row(this).data();
        if(!data) return;
        incarcaProforma(data.proforma_id);
    });

    $('#filter_status_prof').on('change', function(){
        $('#gridProforma').DataTable().ajax.reload();
    });
}


// =============================================
// INCARCARE PROFORMA IN FORM
// =============================================
function incarcaProforma(id){
    $.ajax({
        type: "POST",
        url: req + 'getProforma',
        data: {proforma_id: id},
        success: function(responseText){
            var obj = typeof responseText === 'string' ? jQuery.parseJSON(responseText) : responseText;
            if(obj.header){
                var h = obj.header;
                $('#proforma_id').val(h.proforma_id);
                $('#nr_proforma').val(h.nr_proforma);
                $('#data_emisa').val(h.data_emisa);
                $('#data_expirare').val(h.data_expirare);
                $('#valuta').val(h.valuta);
                $('#curs_valutar').val(h.curs_valutar);
                $('#status_prof').val(h.status);
                $('#angajat_emitent').val(h.angajat_emitent);
                $('#referinta').val(h.referinta);
                $('#proiect').val(h.proiect);
                $('#reducere_procent').val(h.reducere_procent);
                $('#mesaj_client').val(h.mesaj_client);
                $('#prof_leadid').val(h.leadid);
                $('#tip_reducere').val(h.tip_reducere);
                $('#tip_reducere_chk').prop('checked', h.tip_reducere == 'per_total');
                $('#prof_lead_label').text(h.leadid ? 'Lead #' + h.leadid : '');

                afiseazaTotaluri(h);
            }
            incarcaLinii(obj.lines || []);
        }
    });
}

function afiseazaTotaluri(h){
    $('#tot_subtotal').text(parseFloat(h.subtotal||0).toFixed(2));
    $('#tot_reducere').text(parseFloat(h.total_reducere||0).toFixed(2));
    $('#tot_fara_tva').text(parseFloat(h.total_fara_tva||0).toFixed(2));
    $('#tot_tva').text(parseFloat(h.total_tva||0).toFixed(2));
    $('#tot_total').text(parseFloat(h.total||0).toFixed(2));
}

function incarcaLinii(lines){
    var html = '';
    $.each(lines, function(i, l){
        html += '<tr>';
        html += '<td>' + (i+1) + '</td>';
        html += '<td>' + l.titlu + (l.descriere ? '<br><small class="text-muted">' + l.descriere + '</small>' : '') + '</td>';
        html += '<td class="text-right">' + parseFloat(l.cantitate).toFixed(2) + '</td>';
        html += '<td class="text-right">' + parseFloat(l.pret_unitar).toFixed(2) + '</td>';
        html += '<td class="text-right">' + parseFloat(l.reducere_procent||0).toFixed(0) + '%</td>';
        html += '<td class="text-right">' + parseFloat(l.cota_tva).toFixed(0) + '%</td>';
        html += '<td class="text-right">' + parseFloat(l.valoare_total).toFixed(2) + '</td>';
        html += '<td><a href="#" class="btn-edit-linie text-primary" data-det=\'' + JSON.stringify(l) + '\'><i class="fa fa-pencil"></i></a> ';
        html += '<a href="#" class="btn-delete-linie text-danger" data-id="' + l.det_id + '" data-pid="' + l.proforma_id + '"><i class="fa fa-times"></i></a></td>';
        html += '</tr>';
    });
    $('#linii_proforma_tbody').html(html || '<tr><td colspan="8" class="text-muted text-center">Nicio linie adaugata.</td></tr>');
}


// =============================================
// ADAUGA PROFORMA NOUA
// =============================================
$('#ProformaForm_add').click(function(){
    resetareForm('ProformaForm');
    $('#proforma_id').val('');
    $('#prof_leadid').val('');
    $('#prof_lead_search').val('');
    $('#prof_lead_label').text('');
    $('#data_emisa').val(new Date().toISOString().substr(0,10));
    $('#valuta').val('RON');
    $('#status_prof').val('Schita');
    $('#linii_proforma_tbody').html('<tr><td colspan="8" class="text-muted text-center">Nicio linie adaugata.</td></tr>');
    $('#tot_subtotal, #tot_reducere, #tot_fara_tva, #tot_tva, #tot_total').text('0.00');
    $('#gridProforma').find('.selectat').removeClass('selectat');
});


// =============================================
// SALVARE PROFORMA
// =============================================
$('#ProformaForm_save').click(function(){
    $('#tip_reducere').val($('#tip_reducere_chk').is(':checked') ? 'per_total' : '');
    $.ajax({
        type: "POST",
        url: req + 'saveProforma',
        data: $('#ProformaForm').serialize(),
        success: function(responseText){
            var obj = typeof responseText === 'string' ? jQuery.parseJSON(responseText) : responseText;
            if(!obj.err){
                if(obj.proforma_id){
                    $('#proforma_id').val(obj.proforma_id);
                    $('#gridProforma').DataTable().ajax.reload();
                    incarcaProforma(obj.proforma_id);
                }
            }
        }
    });
});


// =============================================
// STERGERE PROFORMA
// =============================================
$('#ProformaForm_delete').click(function(){
    var id = $('#proforma_id').val();
    if(!id){ alert('Nu ati selectat nicio proforma'); return; }
    if(confirm('Stergeti proforma ' + $('#nr_proforma').val() + '?')){
        $.ajax({
            type: "POST",
            url: req + 'deleteProforma',
            dataType: "json",
            data: {proforma_id: id},
            success: function(data){
                if(!data.err){
                    resetareForm('ProformaForm');
                    $('#linii_proforma_tbody').html('<tr><td colspan="8" class="text-muted text-center">Nicio linie adaugata.</td></tr>');
                    $('#tot_subtotal, #tot_reducere, #tot_fara_tva, #tot_tva, #tot_total').text('0.00');
                    $('#gridProforma').DataTable().ajax.reload();
                }
            }
        });
    }
});


// =============================================
// LINII PROFORMA
// =============================================
$('#btn_add_linie').click(function(){
    var pid = $('#proforma_id').val();
    if(!pid){ alert('Salvati mai intai proforma inainte de a adauga linii.'); return; }
    $('#det_id').val('');
    $('#linie_proforma_id').val(pid);
    $('#art_search').val('');
    $('#articol_id').val('');
    $('#titlu_linie').val('');
    $('#descriere_linie').val('');
    $('#cantitate').val('1');
    $('#pret_unitar').val('0');
    $('#linie_reducere_procent').val('0');
    $('#cota_tva').val('19');
    $('#preview_total_linie').text('0.00');
    $('#modal_linie_proforma').modal('show');
});

$(document).on('click', '.btn-edit-linie', function(e){
    e.preventDefault();
    var l = $(this).data('det');
    $('#det_id').val(l.det_id);
    $('#linie_proforma_id').val(l.proforma_id);
    $('#articol_id').val(l.articol_id);
    $('#titlu_linie').val(l.titlu);
    $('#descriere_linie').val(l.descriere);
    $('#cantitate').val(l.cantitate);
    $('#pret_unitar').val(l.pret_unitar);
    $('#linie_reducere_procent').val(l.reducere_procent);
    $('#cota_tva').val(l.cota_tva);
    calcPreviewLinie();
    $('#modal_linie_proforma').modal('show');
});

$(document).on('click', '.btn-delete-linie', function(e){
    e.preventDefault();
    var detId = $(this).data('id');
    var pid   = $(this).data('pid');
    if(confirm('Stergeti aceasta linie?')){
        $.ajax({
            type: "POST",
            url: req + 'deleteLinieProforma',
            dataType: "json",
            data: {det_id: detId, proforma_id: pid},
            success: function(data){
                if(!data.err) incarcaProforma(pid);
            }
        });
    }
});

$('#btn_save_linie').click(function(){
    var pid = $('#linie_proforma_id').val();
    $.ajax({
        type: "POST",
        url: req + 'saveLinieProforma',
        dataType: "json",
        data: $('#LinieProformaForm').serialize(),
        success: function(data){
            if(!data.err){
                $('#modal_linie_proforma').modal('hide');
                incarcaProforma(pid);
            }
        }
    });
});

// preview total linie
function calcPreviewLinie(){
    var cant  = parseFloat($('#cantitate').val()) || 0;
    var pret  = parseFloat($('#pret_unitar').val()) || 0;
    var btn-danger   = parseFloat($('#linie_reducere_procent').val()) || 0;
    var tva   = parseFloat($('#cota_tva').val()) || 0;
    var net   = cant * pret * (1 - btn-danger/100);
    var total = net * (1 + tva/100);
    $('#preview_total_linie').text(net.toFixed(2) + ' + ' + (total - net).toFixed(2) + ' TVA = ' + total.toFixed(2));
}

$('#cantitate, #pret_unitar, #linie_reducere_procent, #cota_tva').on('input', function(){
    calcPreviewLinie();
});


// =============================================
// AUTOCOMPLETE ARTICOLE
// =============================================
function initArticolAutocomplete(){
    $('#art_search').autocomplete({
        minLength: 2,
        source: function(request, response){
            $.ajax({
                type: "POST",
                url: req + 'searchArticolProforma',
                dataType: "json",
                data: {q: request.term},
                success: function(data){
                    if(!data.err && data.data){
                        response($.map(data.data, function(a){
                            return {
                                label: a.denumire,
                                value: a.denumire,
                                articolid: a.articolid,
                                pret: a.pret_vanzare,
                                tva: a.cota_tva
                            };
                        }));
                    }
                }
            });
        },
        select: function(event, ui){
            $('#articol_id').val(ui.item.articolid);
            $('#titlu_linie').val(ui.item.value);
            $('#pret_unitar').val(ui.item.pret);
            $('#cota_tva').val(ui.item.tva || 19);
            calcPreviewLinie();
        }
    });
}


// =============================================
// LEAD SEARCH
// =============================================
function initLeadSearch(){
    $('#prof_lead_search').autocomplete({
        minLength: 2,
        source: function(request, response){
            $.ajax({
                type: "POST",
                url: req + 'searchLeadProforma',
                dataType: "json",
                data: {q: request.term},
                success: function(data){
                    if(!data.err && data.data){
                        response($.map(data.data, function(l){
                            return {label: l.label, value: l.label, leadid: l.leadid};
                        }));
                    }
                }
            });
        },
        select: function(event, ui){
            $('#prof_leadid').val(ui.item.leadid);
            $('#prof_lead_label').text('Lead #' + ui.item.leadid);
        }
    });
}
