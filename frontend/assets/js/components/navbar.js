
/**
 * DG93Navbar — navbar da área pública.
 * Uso: DG93Navbar.render('inicio');
 * 'inicio' | 'servicos' | 'sobre' | ''
 */

const DG93Navbar = (() => {
  async function render(active = '') {
    const mount = document.getElementById('dg93-navbar');
    if (!mount) return;

    // Verifica a sessão real no backend
    let usuario = null;

    try {
      if (typeof DG93Auth !== 'undefined') {
        const sessao = await DG93Auth.getUsuarioLogado();

        if (sessao && sessao.sucesso) {
          usuario = sessao;
        }
      }
    } catch (erro) {
      console.error('Erro ao verificar sessão:', erro);
    }

    const isAreaInterna =
      location.pathname.includes('/cliente/') ||
      location.pathname.includes('/admin/');

    const prefixo = isAreaInterna ? '../' : '';

    const areaHref =
      usuario?.perfil === 'admin'
        ? 'admin/dashboard.html'
        : 'cliente/dashboard.html';

    const link = (href, key, label) =>
      `<a href="${href}" ${active === key ? 'aria-current="page"' : ''}>${label}</a>`;

    mount.innerHTML = `
      <div class="container navbar__inner">
        <a href="${prefixo}index.html" class="navbar__brand">
          <img
            src="${prefixo}assets/img/logo-dg93.png"
            alt="Estética DG93"
            style="height: 50px; width: auto; display: block;"
          >
        </a>

        <button
          class="navbar__toggle"
          id="dg93-navbar-toggle"
          aria-label="Abrir menu"
          aria-expanded="false"
        >☰</button>

        <nav class="navbar__links" id="dg93-navbar-links">
          ${link(`${prefixo}index.html`, 'inicio', 'Início')}
          ${link(`${prefixo}servicos.html`, 'servicos', 'Serviços')}
          ${link(`${prefixo}sobre.html`, 'sobre', 'Sobre')}

          <div class="navbar__actions" style="margin-top: 8px;">
            ${
              usuario
                ? `<a href="${prefixo}${areaHref}" class="btn btn-primary btn-sm">Minha área</a>`
                : `
                  <a
                    href="${prefixo}login.html"
                    class="btn btn-outline btn-sm"
                    style="color:#fff;border-color:#5c5c5c;"
                  >Entrar</a>

                  <a
                    href="${prefixo}cadastro.html"
                    class="btn btn-primary btn-sm"
                  >Agendar</a>
                `
            }
          </div>
        </nav>
      </div>
    `;

    const toggle = document.getElementById('dg93-navbar-toggle');
    const links = document.getElementById('dg93-navbar-links');

    toggle.addEventListener('click', () => {
      const isOpen = links.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(isOpen));
    });
  }

  return { render };
})();
