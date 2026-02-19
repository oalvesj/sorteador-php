<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sorteador Pro</title>
    <style>
        body { background: #004a99; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; color: white; margin: 0; }
        .card { background: rgba(255,255,255,0.1); padding: 2rem; border-radius: 15px; text-align: center; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); width: 320px; }
        input { width: 80%; padding: 10px; margin: 5px; border-radius: 5px; border: none; }
        button { background: #00d4ff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        #resultado { font-size: 3rem; color: #00d4ff; margin: 20px 0; font-weight: bold; }
        .historico-section { margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px; font-size: 0.9rem; }
        ul { list-style: none; padding: 0; display: flex; justify-content: center; gap: 10px; }
        li { background: rgba(0,0,0,0.2); padding: 5px 10px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Sorteador PHP</h2>
    <form id="formSorteio">
        <input type="number" name="min" value="1">
        <input type="number" name="max" value="100">
        <button type="submit">Sortear Agora</button>
    </form>

    <div id="resultado">?</div>

    <div class="historico-section">
        <span>Anteriores:</span>
        <ul id="listaHistorico"></ul>
    </div>
</div>

<script>
document.getElementById('formSorteio').addEventListener('submit', function(e) {
    e.preventDefault();
    const resDiv = document.getElementById('resultado');
    const histUl = document.getElementById('listaHistorico');

    fetch('sortear.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.json()) // AGORA ESPERAMOS JSON
    .then(data => {
        // Efeito visual rápido
        resDiv.innerText = data.numero;
        
        // Atualiza o histórico na tela
        histUl.innerHTML = data.historico.map(n => `<li>${n}</li>`).join('');
    })
    .catch(err => {
        console.error("Erro no PHP. Verifique se o arquivo sortear.php existe.");
    });
});
</script>
</body>
</html>