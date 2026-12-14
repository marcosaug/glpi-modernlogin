# Modern Login Designer (`mod`) for GLPI 11

[Português](#-português) | [English](#-english)

---

## 🇧🇷 Português

Plugin de personalização visual e branding da tela de login e identidade do **GLPI 11**, baseado no *UI Branding / GLPI Modifications* e totalmente adaptado para a arquitetura moderna do GLPI 11.x.

### ✨ Recursos Principais

* **Identidade Visual:** Alteração do título da aplicação na aba do navegador, favicon e logotipos (`logo_s`, `logo_m`, `logo_l`).
* **Layouts Modernos de Login:**
  * *Default Layout* (Padrão do GLPI)
  * *Centered Card* (Cartão centralizado limpo)
  * *Split Screen* (Tela dividida com formulário à esquerda ou à direita)
* **Temas e Efeitos:** Suporte a *Glassmorphism*, *Dark Elegant*, *Gradient Modern* e *Neon Cyber*, além de cores primária/secundária customizáveis e fundo em imagem (`.jpg`) ou vídeo (`.mp4`).
* **Painel Lateral Informativo:** Exibição de título, mensagem de boas-vindas, imagem personalizada, avisos/notificações, próximos eventos e contagem regressiva (*countdown*).

### 📋 Requisitos

* **GLPI:** `11.0` ou superior (`< 12.0`)
* **PHP:** `8.2` ou superior (com extensão `fileinfo` e `gd` habilitadas)

### 🚀 Instalação no GLPI 11

1. Baixe este repositório (ou clone-o) e certifique-se de que a pasta se chame exatamente **`mod`**.
2. Mova a pasta para o diretório de plugins do seu GLPI:
   ```bash
   sudo mv mod /var/www/glpi/plugins/mod
   ```
3. Ajuste as permissões para o usuário do servidor web (`www-data` no Debian/Ubuntu):
   ```bash
   sudo chown -R www-data:www-data /var/www/glpi/plugins/mod
   ```
4. No painel administrativo do GLPI, acesse **Configurar > Plugins**.
5. Localize **Modern Login Designer**, clique em **Instalar** e depois em **Habilitar**.
6. Clique no ícone de configuração (chave inglesa) para personalizar suas logos, layout e painel informativo.

> **Nota sobre atualizações do GLPI:** Como o plugin substitui temporariamente os arquivos de logotipo em `public/pics/`, após atualizar o core do GLPI basta clicar em **Desabilitar** e **Habilitar** no plugin para reaplicar suas imagens automaticamente.

---

## 🇺🇸 English

Visual branding and login screen customization plugin for **GLPI 11**, based on *UI Branding / GLPI Modifications* and fully adapted for GLPI 11.x architecture.

### ✨ Key Features

* **Brand Identity:** Customize the browser tab title, favicon, and GLPI logos (`logo_s`, `logo_m`, `logo_l`).
* **Modern Login Layouts:**
  * *Default Layout*
  * *Centered Card (Clean)*
  * *Split Screen* (Form on Left or Right)
* **Themes & Effects:** Built-in support for *Glassmorphism*, *Dark Elegant*, *Gradient Modern*, and *Neon Cyber* themes, custom primary/secondary colors, and image (`.jpg`) or video (`.mp4`) backgrounds.
* **Interactive Side Panel:** Display custom titles, welcome messages, side background images, notifications, upcoming events, and a live countdown timer.

### 📋 Requirements

* **GLPI:** `11.0` or higher (`< 12.0`)
* **PHP:** `8.2` or higher (`fileinfo` and `gd` extensions enabled)

### 🚀 Installation on GLPI 11

1. Download or clone this repository and make sure the directory is named **`mod`**.
2. Move the folder into your GLPI `plugins` directory:
   ```bash
   sudo mv mod /var/www/glpi/plugins/mod
   ```
3. Set the proper ownership for your web server user (`www-data` on Debian/Ubuntu):
   ```bash
   sudo chown -R www-data:www-data /var/www/glpi/plugins/mod
   ```
4. In GLPI, go to **Setup > Plugins**.
5. Find **Modern Login Designer**, click **Install**, and then **Enable**.
6. Click the configuration icon (wrench) to customize your logos, layout, and side panel.

> **Note on GLPI upgrades:** Because the plugin temporarily overrides logo assets inside `public/pics/`, simply **Disable** and **Enable** the plugin after upgrading GLPI core to reapply your custom images.

