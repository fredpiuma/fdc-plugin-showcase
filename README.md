# FDC Plugin Showcase

Vitrine dos plugins publicados em github.com/fredpiuma no fredericodecastro.com.br.

## Instalação

**[Baixar o plugin (zip da última versão)](https://github.com/fredpiuma/fdc-plugin-showcase/releases/latest/download/fdc-plugin-showcase.zip)**

Esse zip tem só os arquivos do plugin. Não use o "Source code (zip)" do GitHub para instalar: ele traz arquivos de desenvolvimento e a pasta fica com o nome errado.

### Pelo painel do WordPress

1. Baixe o zip pelo link acima.
2. Em **Plugins → Adicionar novo → Enviar plugin**, escolha o arquivo e clique em **Instalar agora**.
3. Ative o **FDC Plugin Showcase**.

Para atualizar, envie o zip da versão nova da mesma forma e confirme a substituição da versão instalada.

### Pelo WP-CLI

```bash
wp plugin install https://github.com/fredpiuma/fdc-plugin-showcase/releases/latest/download/fdc-plugin-showcase.zip --force --activate
```

O mesmo comando instala e atualiza: o `--force` substitui a versão instalada pela última, já que o plugin não tem atualização automática pelo painel.

Requer WordPress 6.3+ e PHP 7.4+.

## O que registra

- Post type `fdc_plugin` — URL `/plugins/{slug}/`, sem arquivo (a listagem é a página `/plugins-wordpress-woocommerce/` com Loop Grid).
- Taxonomia `fdc_plugin_tipo` — termos WooCommerce, WordPress, Sob medida (criados na ativação).
- Campos (post meta com REST + grupo SCF): `plugin_repo`, `plugin_slug`, `plugin_versao`, `plugin_req_wp`, `plugin_req_wc`, `plugin_req_php`, `plugin_compatibilidade`, `plugin_zip_url`.
- Resumo = excerpt do post. Descrição completa = conteúdo. Capa = imagem destacada.

## Link do .zip

`https://github.com/fredpiuma/{repo}/releases/latest/download/{slug}.zip`

`slug` = `plugin_slug` ou, vazio, o próprio `repo`. A versão e a data vêm do último release (API do GitHub, cache de 12h, renovado ao salvar o post).
Se o repositório não tiver release com `{slug}.zip`, o botão de download e o WP-CLI não aparecem.

## Shortcodes (todos aceitam `id="123"` para usar fora da single)

| Shortcode | Saída |
|---|---|
| `[fdc_plugin_zip label="Baixar .zip"]` | Botão laranja de download com a versão |
| `[fdc_plugin_github tema="escuro"]` | Link discreto "Código-fonte no GitHub" |
| `[fdc_plugin_cli]` | Comando WP-CLI com botão Copiar |
| `[fdc_plugin_meta tema="escuro"]` | Selos: versão, data, WP/WC/PHP mínimos |
| `[fdc_plugin_requisitos]` | Lista de requisitos e compatibilidade |
| `[fdc_plugin_instalacao]` | Os dois cards de instalação (painel + WP-CLI) |
| `[fdc_plugin_url tipo="zip\|github\|cli\|versao\|repo\|slug"]` | Valor puro, para a tag dinâmica "Shortcode" em links do Elementor |

`tema="escuro"` = cores para fundo navy.

## Eventos

Se houver `gtag` ou `dataLayer`: `plugin_download` e `plugin_cli_copy`, com o parâmetro `plugin`.

## Lançar uma versão

Veja a seção "Versões e releases" do `AGENTS.md`. O histórico está no [CHANGELOG.md](CHANGELOG.md).
