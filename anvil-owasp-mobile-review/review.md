# Método de revisão mobile

## Escopo e inventário

Registrar commit e hash do APK/AAB/IPA disponível, build, OS, dispositivo, assinatura e configuração de produção.
Inventariar SDKs Expo/nativos, permissões, entitlements, deep links, WebViews, dados locais e serviços externos.
Identificar onde estão credenciais, quem autoriza operações e como o app lida com revogação e troca de conta.
Fixar MASVS por release e MASTG por revisão/data, com IDs reais; os documentos evoluem de formas diferentes.
Construir matriz de controles aplicáveis conforme ameaça e funcionalidade, sem alegar nível integral por amostra.

## Evidência

Revisão de fonte local pode avançar sem dispositivo; apontar exatamente quais conclusões dependem de artefato ou
runtime.
Comparar configuração declarada e configuração empacotada; plugin de build pode alterar permissões e endpoints.
Testar com contas e conteúdo sintéticos; registrar pré-condições, ambiente e diferença entre resultado esperado e
observado.
Não copiar tokens ou bancos reais para o relatório; provar exposição com marcador sintético ou evidência redigida.
Instrumentação, interceptação e testes contra backend respeitam alvos e efeitos autorizados, sem ampliação automática.
Uma política de proteção ao dispositivo só é avaliada contra ameaças escolhidas; root detection não prova segurança do
app.

## Ferramentas

MobSF local para inspeção estática/dinâmica conforme suporte e ambiente; triagem manual continua obrigatória.
Usar ferramentas Android/iOS compatíveis para inspecionar pacote, manifest/entitlements e comportamento no dispositivo.
SAST/SCA e secret scanning do código/lockfile complementam inspeção dos SDKs nativos e do artefato empacotado.
Proxy e instrumentação em laboratório autorizado ajudam a verificar hipóteses; ausência dessas ferramentas limita
evidência.
Não enviar APK/IPA ou código privado a scanner público sem autorização; preferir processamento local.
Registrar versões das ferramentas, configurações, cobertura e comandos realmente executados.

## Resultado

Agrupar por risco real ao dado/operação, distinguindo fragilidade do cliente e falha confirmada do servidor.
Cada achado tem controle MASVS, procedimento MASTG quando aplicável e teste de regressão recomendado.
Risco de arquitetura, escolhas de proteção e exceções de remediação ficam em ADR com responsável e prazo.
Sem achados confirmados não implica certificação, ausência de vulnerabilidades ou conformidade integral.

## Fontes

- [MASVS](https://mas.owasp.org/MASVS/).
- [Uso do MASVS](https://mas.owasp.org/MASVS/03-Using_the_MASVS/).
- [MASTG](https://mas.owasp.org/MASTG/).
- [MobSF](https://github.com/MobSF/Mobile-Security-Framework-MobSF).
