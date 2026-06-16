var leadFormSnapshot = null;

$(document).ready(function(){

    if($('#gridLeads').length == 0) return;

    loadStatusOptions();
    loadGridLeads();

});


    // =============================================
    // INCARCARE STATUSURI IN SELECTURI
    // =============================================
    function loadStatusOptions(){
        $.ajax({
            type: "POST",
            url: req + 'getLeadStatusList',
            dataType: "json",
            success: function(data){
                if(!data.err && data.data){
                    var opts = '<option value="">- status -</option>';
                    var optsForm = '';
                    $.each(data.data, function(i, s){
                        opts     += '<option value="' + s.status_id + '">' + s.nume + '</option>';
                        optsForm += '<option value="' + s.status_id + '">' + s.nume + '</option>';
                    });
                    $('#filter_status_lead').html(opts);
                    $('#lead_status_id').html(optsForm);
                }
            }
        });
    }


    // =============================================
    // DATATABLE - LISTA LEADS
    // =============================================
    function loadGridLeads(){

        var dataTable = $('#gridLeads').DataTable({
            "processing": true,
            "serverSide": true,
            "language": {"url": web_path + "web/assets/datatables/ro.txt"},
            "ajax":{
                url : req + 'loadGridLeads',
                type: "POST",
                data: function(d) {
                    d.filter_status    = $("#filter_status_lead").val();
                    d.filter_prioritate = $("#filter_prioritate").val();
                }
            },
            "scrollY": 250,
            "dom": "ZBfrtiS",
            "deferRender": true,
            "colReorder": true,
            "columns": [
                {title:"Id",         data: "leadid",      className: "dt-body-right"},
                {title:"Tip",        data: "tip_client",  className: "dt-body-center", bSearchable: false},
                {title:"Nume",       data: "nume"},
                {title:"Companie",   data: "companie"},
                {title:"Telefon",    data: "telefon"},
                {title:"Email",      data: "email"},
                {title:"Oras",       data: "oras"},
                {title:"Status",     data: "status_nume", bSearchable: false},
                {title:"Prioritate", data: "prioritate",  className: "dt-body-center", bSearchable: false},
                {title:"Responsabil",data: "angajat",     bSearchable: false},
                {title:"Data creat", data: "data_creat",  bSearchable: false},
            ],
            "columnDefs": [
                {"visible": false, "searchable": false, "targets": [0]},
                {"targets": [7], "render": function(data, type, row){
                    return '<span class="label" style="background-color:' + row.status_culoare + ';color:#fff;">' + (data || '') + '</span>';
                }}
            ],
            "order": [[0, "desc"]],
            "buttons": [
                { extend: 'print',
                  customize: function(win){ $(win.document.body).find('table').addClass('compact'); $(win.document.body).addClass('print'); },
                  className: 'btn btn-outline-dark', text:'<i class="fa fa-print fa-lg"></i>', titleAttr: 'Tipareste'
                },
                { extend: 'excel', className: 'btn btn-outline-secondary-secondary', text:'<i class="fa fa-file-excel-o fa-lg"></i>', titleAttr: 'Descarca Excel'},
                { extend: 'colvis', className: 'btn btn-outline-dark', text: 'Columns'},
                { text: 'Reload', className: 'btn default',
                    action: function(e, dt, node, config){ dt.ajax.reload(); }
                }
            ],
        });

        $('#gridLeads tbody').on('click', 'tr', function(){
            if($(this).hasClass('selectat')){
                $(this).removeClass('selectat');
            } else {
                dataTable.$('tr.selectat').removeClass('selectat');
                $(this).addClass('selectat');
            }
            var data = dataTable.row(this).data();
            if(!data) return;
            resetareForm('LeadForm');
            $('#leadid').val(data['leadid']);
            detaliiLead(data['leadid']);
        });

        // search custom
        $('#gridLeads_search').bind('keyup', function(e){
            if(e.keyCode == 13){
                $('#gridLeads').DataTable().search(this.value).draw();
            }
        });

        // filtru status
        $('#filter_status_lead, #filter_prioritate').on('change', function(){
            $('#gridLeads').DataTable().ajax.reload();
        });
    }


    // =============================================
    // DETALII LEAD (populate form)
    // =============================================
    function detaliiLead(id){
        $.ajax({
            type: "POST",
            url: req + 'getLead',
            data: 'leadid=' + id,
            success: function(responseText){
                var obj = jQuery.parseJSON(responseText);
                if(obj.rows){
                    var r = obj.rows;
                    $('#leadid').val(r.leadid);
                    $('#lead_nume').val(r.nume);
                    $('#lead_prenume').val(r.prenume);
                    $('#lead_companie').val(r.companie);
                    $('#lead_telefon').val(r.telefon);
                    $('#lead_email').val(r.email);
                    $('#lead_oras').val(r.oras);
                    $('#lead_judet').val(r.judet);
                    $('#lead_cui').val(r.cui);
                    $('#lead_observatii').val(r.observatii);
                    $('#tip_client').val(r.tip_client);
                    $('#prioritate').val(r.prioritate);
                    $('#lead_sursa').val(r.sursa);
                    $('#lead_status_id').val(r.status_id);

                    setTimeout(function(){ leadFormSnapshot = $('#LeadForm').serialize(); }, 150);

                    // info panel
                    $('#info_lead_status').text(r.status_nume).css('background-color', '');
                    $('#info_lead_prioritate').text(r.prioritate);
                    $('#info_ultimul_contact').text(r.data_ultimul_contact || '-');
                    $('#info_angajat').text(r.angajat_nume || '-');
                    $('#crm_lead_name').text(r.companie ? r.companie : (r.nume + ' ' + (r.prenume||'')));
                    $('#lead_info_panel').show();
                }

                // incarca taburi
                loadNote(id);
                loadSarcini(id);
                loadInteractiuni(id);
                loadMemento(id);
                loadIstoric(id);
            }
        });
    }


    // =============================================
    // ADAUGA (RESET)
    // =============================================
    $('#LeadForm_add').click(function(){
        leadFormSnapshot = null;
        resetareForm('LeadForm');
        $('#leadid').val('');
        $('#crm_lead_name').text('');
        $('#lead_info_panel').hide();
        $('#lista_note').html('');
        $('#sarcini_tbody').html('');
        $('#interactiuni_tbody').html('');
        $('#memento_tbody').html('');
        $('#istoric_tbody').html('');
        $('#gridLeads').find('.selectat').removeClass('selectat');
    });


    // =============================================
    // SALVARE LEAD
    // =============================================
    $('#LeadForm_save').click(function(){
        var Form = $("#LeadForm");
        var currentSerial = Form.serialize();
        if( leadFormSnapshot !== null && currentSerial === leadFormSnapshot ){
            return;
        }
        $.ajax({
            type: "POST",
            url: req + 'saveLead',
            data: currentSerial,
            context: this,
            success: function(responseText){
                var obj = jQuery.parseJSON(responseText);
                if(obj.err != true){
                    leadFormSnapshot = currentSerial;
                    $('#gridLeads').DataTable().ajax.reload();
                    if(obj.leadid) $('#leadid').val(obj.leadid);
                }
            }
        });
    });


    // =============================================
    // STERGE LEAD
    // =============================================
    $('#LeadForm_delete').click(function(){
        if($('#leadid').val()){
            if(confirm('Doriti stergerea acestui lead?')){
                $.ajax({
                    type: "POST",
                    url: req + 'deleteLead',
                    dataType: "json",
                    data: "leadid=" + $('#leadid').val(),
                    success: function(responseText){
                        if(responseText.err != true){
                            resetareForm('LeadForm');
                            $('#lead_info_panel').hide();
                            $('#gridLeads').DataTable().ajax.reload();
                        }
                    }
                });
            }
        } else {
            alert('Nu ati selectat nici un lead pentru stergere');
        }
    });


    // =============================================
    // NOTE
    // =============================================
    function loadNote(leadid){
        $.ajax({
            type: "POST",
            url: req + 'loadGridNote',
            dataType: "json",
            data: { leadid: leadid },
            success: function(data){
                if(!data.err){
                    var html = '';
                    $.each(data.data, function(i, n){
                        html += '<div class="well well-sm" style="margin-bottom:8px;">';
                        html += '<small class="text-muted"><i class="fa fa-user-o"></i> ' + (n.angajat||'') + ' &nbsp; <i class="fa fa-clock-o"></i> ' + (n.data_creat||'') + '</small>';
                        html += ' <a href="#" class="btn-delete-nota float-end text-danger" data-id="' + n.nota_id + '" title="Sterge"><i class="fa fa-times"></i></a>';
                        html += '<p style="margin-top:5px;margin-bottom:0;">' + n.continut + '</p>';
                        html += '</div>';
                    });
                    $('#lista_note').html(html || '<p class="text-muted">Nicio notita adaugata.</p>');
                }
            }
        });
    }

    $('#btn_save_nota').click(function(){
        var leadid = $('#leadid').val();
        var continut = $('#nota_continut').val();
        if(!leadid){ alert('Selectati un lead mai intai'); return; }
        if(!continut){ return; }
        $.ajax({
            type: "POST",
            url: req + 'saveNota',
            dataType: "json",
            data: { leadid: leadid, continut: continut },
            success: function(data){
                if(!data.err){
                    $('#nota_continut').val('');
                    loadNote(leadid);
                }
            }
        });
    });

    $(document).on('click', '.btn-delete-nota', function(e){
        e.preventDefault();
        var notaId = $(this).data('id');
        var leadid = $('#leadid').val();
        if(confirm('Stergeti aceasta notita?')){
            $.ajax({
                type: "POST",
                url: req + 'deleteNota',
                dataType: "json",
                data: { nota_id: notaId },
                success: function(data){ if(!data.err) loadNote(leadid); }
            });
        }
    });


    // =============================================
    // SARCINI
    // =============================================
    function loadSarcini(leadid){
        $.ajax({
            type: "POST",
            url: req + 'loadGridSarcini',
            dataType: "json",
            data: { leadid: leadid },
            success: function(data){
                if(!data.err){
                    var html = '';
                    $.each(data.data, function(i, s){
                        var statusClass = s.status == 'finalizat' ? 'success' : (s.status == 'anulat' ? 'muted' : '');
                        html += '<tr class="' + statusClass + '">';
                        html += '<td>' + s.titlu + '</td>';
                        html += '<td>' + (s.termen||'-') + '</td>';
                        html += '<td>' + s.prioritate + '</td>';
                        html += '<td>' + s.status + '</td>';
                        html += '<td>' + (s.angajat||'') + '</td>';
                        html += '<td><a href="#" class="btn-delete-sarcina text-danger" data-id="' + s.sarcina_id + '"><i class="fa fa-times"></i></a></td>';
                        html += '</tr>';
                    });
                    $('#sarcini_tbody').html(html || '<tr><td colspan="6" class="text-muted text-center">Nicio sarcina.</td></tr>');
                }
            }
        });
    }

    $('#btn_add_sarcina').click(function(){
        var leadid = $('#leadid').val();
        if(!leadid){ alert('Selectati un lead mai intai'); return; }
        $('#sarcina_id').val('');
        $('#sarcina_titlu').val('');
        $('#sarcina_termen').val('');
        $('#sarcina_descriere').val('');
        $('#sarcina_prioritate').val('Medie');
        $('#sarcina_status').val('deschis');
        $('#sarcina_leadid').val(leadid);
        $('#modal_sarcina').modal('show');
    });

    $('#btn_save_sarcina').click(function(){
        var leadid = $('#sarcina_leadid').val();
        $.ajax({
            type: "POST",
            url: req + 'saveSarcina',
            dataType: "json",
            data: $('#SarcinaForm').serialize(),
            success: function(data){
                if(!data.err){
                    $('#modal_sarcina').modal('hide');
                    loadSarcini(leadid);
                }
            }
        });
    });

    $(document).on('click', '.btn-delete-sarcina', function(e){
        e.preventDefault();
        var sarcinaId = $(this).data('id');
        var leadid = $('#leadid').val();
        if(confirm('Stergeti aceasta sarcina?')){
            $.ajax({
                type: "POST",
                url: req + 'deleteSarcina',
                dataType: "json",
                data: { sarcina_id: sarcinaId },
                success: function(data){ if(!data.err) loadSarcini(leadid); }
            });
        }
    });


    // =============================================
    // INTERACTIUNI
    // =============================================
    function loadInteractiuni(leadid){
        $.ajax({
            type: "POST",
            url: req + 'loadGridInteractiuni',
            dataType: "json",
            data: { leadid: leadid },
            success: function(data){
                if(!data.err){
                    var html = '';
                    $.each(data.data, function(i, r){
                        html += '<tr>';
                        html += '<td>' + r.tip + '</td>';
                        html += '<td>' + (r.directie||'-') + '</td>';
                        html += '<td>' + (r.descriere||'') + '</td>';
                        html += '<td>' + (r.data_interactiune||'') + '</td>';
                        html += '<td>' + (r.angajat||'') + '</td>';
                        html += '<td><a href="#" class="btn-delete-interactiune text-danger" data-id="' + r.interactiune_id + '"><i class="fa fa-times"></i></a></td>';
                        html += '</tr>';
                    });
                    $('#interactiuni_tbody').html(html || '<tr><td colspan="6" class="text-muted text-center">Nicio interactiune.</td></tr>');
                }
            }
        });
    }

    $('#btn_add_interactiune').click(function(){
        var leadid = $('#leadid').val();
        if(!leadid){ alert('Selectati un lead mai intai'); return; }
        $('#interactiune_id').val('');
        $('#interactiune_leadid').val(leadid);
        $('#tip_interactiune').val('apel');
        $('#directie').val('');
        $('#data_interactiune').val('');
        $('#durata_sec').val('');
        $('#descriere_interactiune').val('');
        $('#modal_interactiune').modal('show');
    });

    $('#btn_save_interactiune').click(function(){
        var leadid = $('#interactiune_leadid').val();
        $.ajax({
            type: "POST",
            url: req + 'saveInteractiune',
            dataType: "json",
            data: $('#InteractiuneForm').serialize(),
            success: function(data){
                if(!data.err){
                    $('#modal_interactiune').modal('hide');
                    loadInteractiuni(leadid);
                }
            }
        });
    });

    $(document).on('click', '.btn-delete-interactiune', function(e){
        e.preventDefault();
        var id = $(this).data('id');
        var leadid = $('#leadid').val();
        if(confirm('Stergeti aceasta interactiune?')){
            $.ajax({
                type: "POST",
                url: req + 'deleteInteractiune',
                dataType: "json",
                data: { interactiune_id: id },
                success: function(data){ if(!data.err) loadInteractiuni(leadid); }
            });
        }
    });


    // =============================================
    // MEMENTO
    // =============================================
    function loadMemento(leadid){
        $.ajax({
            type: "POST",
            url: req + 'loadGridMemento',
            dataType: "json",
            data: { leadid: leadid },
            success: function(data){
                if(!data.err){
                    var html = '';
                    $.each(data.data, function(i, m){
                        var statusBadge = m.notificat == 1 ?
                            '<span class="label label-success">Trimis</span>' :
                            '<span class="label label-warning">Asteptare</span>';
                        html += '<tr>';
                        html += '<td>' + m.titlu + '</td>';
                        html += '<td>' + (m.data_memento||'') + '</td>';
                        html += '<td>' + m.canal + '</td>';
                        html += '<td>' + statusBadge + '</td>';
                        html += '<td><a href="#" class="btn-delete-memento text-danger" data-id="' + m.memento_id + '"><i class="fa fa-times"></i></a></td>';
                        html += '</tr>';
                    });
                    $('#memento_tbody').html(html || '<tr><td colspan="5" class="text-muted text-center">Niciun memento.</td></tr>');
                }
            }
        });
    }

    $('#btn_add_memento').click(function(){
        var leadid = $('#leadid').val();
        if(!leadid){ alert('Selectati un lead mai intai'); return; }
        $('#memento_id').val('');
        $('#memento_leadid').val(leadid);
        $('#titlu_memento').val('');
        $('#data_memento').val('');
        $('#canal').val('sistem');
        $('#modal_memento').modal('show');
    });

    $('#btn_save_memento').click(function(){
        var leadid = $('#memento_leadid').val();
        $.ajax({
            type: "POST",
            url: req + 'saveMemento',
            dataType: "json",
            data: $('#MementoForm').serialize(),
            success: function(data){
                if(!data.err){
                    $('#modal_memento').modal('hide');
                    loadMemento(leadid);
                }
            }
        });
    });

    $(document).on('click', '.btn-delete-memento', function(e){
        e.preventDefault();
        var id = $(this).data('id');
        var leadid = $('#leadid').val();
        if(confirm('Stergeti acest memento?')){
            $.ajax({
                type: "POST",
                url: req + 'deleteMemento',
                dataType: "json",
                data: { memento_id: id },
                success: function(data){ if(!data.err) loadMemento(leadid); }
            });
        }
    });


    // =============================================
    // ISTORIC
    // =============================================
    function esc(s){ return $('<div>').text(s || '').html(); }

    function loadIstoric(leadid){
        var fieldLabels = {
            'tip_client':     'Tip client',
            'nume':           'Nume',
            'prenume':        'Prenume',
            'functie':        'Functie',
            'telefon':        'Telefon',
            'telefon_prefix': 'Prefix telefon',
            'email':          'Email',
            'website':        'Website',
            'companie':       'Companie',
            'cui':            'CUI / Serie CI',
            'regcom':         'Reg. Com.',
            'adresa':         'Adresa',
            'oras':           'Oras',
            'judet':          'Judet',
            'tara':           'Tara',
            'status_id':      'Status',
            'prioritate':     'Prioritate',
            'sursa':          'Sursa',
            'angajat_id':     'Responsabil',
            'public':         'Public',
            'etichete':       'Etichete',
            'observatii':     'Observatii'
        };
        $.ajax({
            type: "POST",
            url: req + 'getLeadIstoric',
            dataType: "json",
            data: { leadid: leadid },
            success: function(data){
                if(!data.err){
                    var html = '';
                    if(data.data && data.data.length > 0){
                        $.each(data.data, function(i, row){
                            var label = fieldLabels[row.Field] || row.Field;
                            html += '<tr>';
                            html += '<td>' + esc(row.DateCreated) + '</td>';
                            html += '<td>' + esc(label) + '</td>';
                            html += '<td class="text-muted">' + esc(row.OldValue) + '</td>';
                            html += '<td>' + esc(row.NewValue) + '</td>';
                            html += '<td>' + esc(row.operator) + '</td>';
                            html += '</tr>';
                        });
                    } else {
                        html = '<tr><td colspan="5" class="text-center text-muted">Nicio modificare inregistrata.</td></tr>';
                    }
                    $('#istoric_tbody').html(html);
                }
            }
        });
    }
