window.trocaInput = function (id, action, csrfToken) {
    const elemento = document.getElementById("serie-" + id);

    if (elemento.dataset.editing === "true") {
        elemento.innerHTML = elemento.dataset.name;
        elemento.dataset.editing = "false";
        return;
    }

    const nomeAtual = elemento.dataset.name;

    elemento.innerHTML = `
        <form action="${action}" method="post">
            <input type="hidden" name="_token" value="${csrfToken}">
            <input type="hidden" name="_method" value="PUT">
            <input type="text" name="name" value="${nomeAtual}">
            <button type="submit">Salvar</button>
        </form>
    `;

    elemento.dataset.editing = "true";
}
