$(function() {
    $('#role_id').on('change', onchangeSelectEmpresas);
});

function onchangeSelectEmpresas() {
    var id_role = $(this).val();
    const select = document.querySelector("#id_empresa");
    const url = '/api/empresas_rol/' + id_role + '';

    fetch(url, {
            method: 'GET',
        })
        .then(res => res.json())
        .then(empresas => {

            for (let empresa of empresas) {
                let nuevaOpcion = document.createElement("option");
                nuevaOpcion.value = empresa.id;
                nuevaOpcion.text = empresa.nombre;
                select.add(nuevaOpcion);
            }
            muestraMensaje();
        })
        .catch(function(error) {
            console.error("¡Error!", error);
        })
}

function onchangeSelect() {
    var id_role = $(this).val();
    //document.getElementById("id_empresa").style.visibility = "hidden";
    //document.getElementById("idlabel_empresa").style.visibility = "hidden";
    //document.getElementById("id_empresaA").style.visibility = "visible";
    //document.getElementById("idlabel_empresaA").style.visibility = "visible";

    $.get('/api/empresas_rol/' + id_role + '', function(data) {
        var html_select = '<option value="">Seleccione Empresa ACT</option>';
        for (var i = 0; i < data.length; ++i)
            html_select += '<option value="' + data[i].id + '">' + data[i].nombre + '</option>';
        $('#id_empresa').html(html_select);
    });
}

/*
function onchangeSelect() {
    var id_role = $(this).val();
    //document.getElementById("id_empresa").style.visibility = "hidden";
    //document.getElementById("idlabel_empresa").style.visibility = "hidden";
    //document.getElementById("id_empresaA").style.visibility = "visible";
    //document.getElementById("idlabel_empresaA").style.visibility = "visible";

    $.get('/api/empresas_rol/' + id_role + '', function(data) {
        var html_select = '<option value="">Seleccione Empresa ACT</option>';
        for (var i = 0; i < data.length; ++i)
            html_select += '<option value="' + data[i].id + '">' + data[i].nombre + '</option>';
        $('#id_empresa').html(html_select);
    });
}


function onchangeSelect() {
    alert('Radical!');
}

var selectempresa = document.getElementById("id_empresa");
var labelempresa = document.getElementById("idlabel_empresa");
var selectempresaA = document.getElementById("id_empresaA");
var labelempresaA = document.getElementById("idlabel_empresaA");
var selectempresaC = document.getElementById("id_empresaC");
var labelempresaC = document.getElementById("idlabel_empresaC");
var selectempresaT = document.getElementById("id_empresaT");
var labelempresaT = document.getElementById("idlabel_empresaT");

function mostrar() {
    var id_role = $(this).val();
    switch (id_role) {
        case 0:
            selectempresa.style.visibility = "visible";
            labelempresa.style.visibility = "visible";
            selectempresaC.style.visibility = "hidden";
            labelempresaC.style.visibility = "hidden";
            selectempresaT.style.visibility = "hidden";
            labelempresaT.style.visibility = "hidden";
            break;
        case 1:
            selectempresa.style.visibility = "visible";
            labelempresa.style.visibility = "visible";
            selectempresaC.style.visibility = "hidden";
            labelempresaC.style.visibility = "hidden";
            selectempresaT.style.visibility = "hidden";
            labelempresaT.style.visibility = "hidden";
            break;
        case 2:
            selectempresa.style.visibility = "hidden";
            labelempresa.style.visibility = "hidden";
            selectempresaC.style.visibility = "visible";
            labelempresaC.style.visibility = "visible";
            selectempresaT.style.visibility = "hidden";
            labelempresaT.style.visibility = "hidden";
            break;
        case 3:
            selectempresa.style.visibility = "hidden";
            labelempresa.style.visibility = "hidden";
            selectempresaC.style.visibility = "hidden";
            labelempresaC.style.visibility = "hidden";
            selectempresaT.style.visibility = "visible";
            labelempresaT.style.visibility = "visible";
            break;
    }
}

function onchangeSelectEmpresas() {
    var id_role = $(this).val();
    const select = document.querySelector("#id_empresa");
    const url = '/api/empresas_rol/' + id_role + '';

    fetch(url, {
            method: 'GET',
        })
        .then(res => res.json())
        .then(empresas => {

            for (let empresa of empresas) {
                let nuevaOpcion = document.createElement("option");
                nuevaOpcion.value = empresa.id;
                nuevaOpcion.text = empresa.nombre;
                select.add(nuevaOpcion);
            }
        })
        .catch(function(error) {
            console.error("¡Error!", error);
        })
}

*/