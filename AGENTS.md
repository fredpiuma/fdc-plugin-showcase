# FDC Plugin Showcase

Plugin WordPress que cria a vitrine dos plugins publicados em github.com/fredpiuma: post type "Plugin", campos SCF, botão de download do .zip, comando WP-CLI e schema SoftwareApplication. Arquivo principal: `fdc-plugin-showcase.php`.

## Versões e releases

Toda melhoria ou correção entregue vira uma versão nova publicada no GitHub. Não termine a tarefa sem o release.

1. Escolha a versão (SemVer): correção → `X.Y.Z+1`; recurso novo ou melhoria → `X.Y+1.0`; quebra de compatibilidade → `X+1.0.0`.
2. Atualize a versão em todos estes lugares: cabeçalho `Version:` e constante `FDCPS_VERSION` de `fdc-plugin-showcase.php`.
3. Acrescente a entrada `## [X.Y.Z] - AAAA-MM-DD` no topo do `CHANGELOG.md`, em português, dizendo o que mudou para quem usa o plugin.
4. Confira `php -l` nos arquivos PHP alterados.
5. Commit, push da `main`, e crie o release com as notas tiradas do CHANGELOG:
   `gh release create vX.Y.Z --title "FDC Plugin Showcase X.Y.Z" --notes-file <notas.md> --latest`
   (não anexe arquivos: o workflow `.github/workflows/release.yml` gera e anexa `fdc-plugin-showcase.zip` e `fdc-plugin-showcase-X.Y.Z.zip`).
6. Acompanhe o workflow: `gh run list --workflow release.yml -L 1` e `gh run watch <id> --exit-status`.
7. Confirme: `gh release view vX.Y.Z --json assets -q '.assets[].name'` lista os dois zips. Com o repositório público, `curl -sIL -o /dev/null -w "%{http_code}" https://github.com/fredpiuma/fdc-plugin-showcase/releases/latest/download/fdc-plugin-showcase.zip` responde `200` (em repositório privado exige login).
8. Se o workflow falhar por erro no próprio workflow: corrija na `main` e recrie release e tag
   (`gh release delete vX.Y.Z --yes --cleanup-tag` + `gh release create`), porque o workflow usa o código da tag.
