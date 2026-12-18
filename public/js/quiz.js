(() => {
  const perguntas = window.TECHJOVEM_PERGUNTAS || [];
  const respostas = Array(perguntas.length).fill(null);
  let atual = 0;

  const perguntaEl = document.getElementById('quiz-pergunta');
  const opcoesEl = document.getElementById('quiz-opcoes');
  const contadorEl = document.getElementById('quiz-contador');
  const pathEl = document.getElementById('trilha-path');
  const anteriorBtn = document.getElementById('btn-anterior');
  const proximoBtn = document.getElementById('btn-proximo');
  const form = document.getElementById('quiz-form');

  function renderPath() {
    pathEl.innerHTML = perguntas.map((_, i) => {
      const no = `<div class="no ${i < atual ? 'feito' : ''} ${i === atual ? 'atual' : ''}"></div>`;
      const linha = i < perguntas.length - 1 ? `<div class="linha ${i < atual ? 'feito' : ''}"></div>` : '';
      return no + linha;
    }).join('');
  }

  function render() {
    const p = perguntas[atual];
    contadorEl.textContent = `Pergunta ${atual + 1} de ${perguntas.length}`;
    perguntaEl.textContent = p.pergunta;
    opcoesEl.innerHTML = '';

    p.opcoes.forEach((opcao, indice) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = `opcao ${respostas[atual] === indice ? 'selecionada' : ''}`;
      btn.textContent = opcao.texto;
      btn.addEventListener('click', () => {
        respostas[atual] = indice;
        render();
      });
      opcoesEl.appendChild(btn);
    });

    anteriorBtn.style.visibility = atual === 0 ? 'hidden' : 'visible';
    proximoBtn.disabled = respostas[atual] === null;
    proximoBtn.textContent = atual === perguntas.length - 1 ? 'Ver resultado' : 'Próxima';
    renderPath();
  }

  function submitQuiz() {
    form.querySelectorAll('input[data-resposta]').forEach(el => el.remove());
    respostas.forEach((resposta, indice) => {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = `respostas[${indice}]`;
      input.value = resposta;
      input.dataset.resposta = '1';
      form.appendChild(input);
    });
    form.submit();
  }

  proximoBtn.addEventListener('click', () => {
    if (atual < perguntas.length - 1) {
      atual++;
      render();
    } else {
      submitQuiz();
    }
  });

  anteriorBtn.addEventListener('click', () => {
    if (atual > 0) {
      atual--;
      render();
    }
  });

  render();
})();
