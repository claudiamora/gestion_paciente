
const api = "../api/index.php";

document.getElementById("formPaciente").addEventListener("submit", async e => {
    e.preventDefault();
    const data = {
        tipo_documento_id: 1,
        numero_documento: Date.now(),
        nombre1: nombre1.value,
        apellido1: apellido1.value,
        genero_id: 1,
        departamento_id: 1,
        municipio_id: 1,
        correo: correo.value
    };
    await fetch(api, {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(data)
    });
    loadPacientes();
});

async function loadPacientes() {
    const res = await fetch(api);
    const pacientes = await res.json();
    lista.innerHTML = "";
    pacientes.forEach(p => {
        lista.innerHTML += `<tr>
            <td>${p.id}</td>
            <td>${p.nombre1}</td>
            <td>${p.apellido1}</td>
            <td>${p.correo}</td>
        </tr>`;
    });
}

loadPacientes();
