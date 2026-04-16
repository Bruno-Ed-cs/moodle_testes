<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Strings for component 'block_openai_chat', language 'pt_br', version '4.5'.
 *
 * @package     block_openai_chat
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowinstancesettings'] = 'Configurações no nível da instância';
$string['allowinstancesettingsdesc'] = 'Essa configuração permitirá que professores, ou qualquer pessoa com a capacidade de adicionar um bloco em um contexto, ajustem as configurações em nível de bloco. Habilitar essa opção pode gerar custos adicionais, ao permitir que não administradores escolham modelos mais caros ou outras configurações.';
$string['askaquestion'] = 'Faça uma pergunta...';
$string['assistantname'] = 'Nome do assistente';
$string['assistantnamedesc'] = 'O nome que a IA usará para si mesma internamente. Ele também é utilizado nos títulos da interface do usuário na janela de chat.';
$string['blocktitle'] = 'Título do bloco';
$string['config_assistantname'] = 'Nome do assistente';
$string['config_assistantname_help'] = 'Este é o nome que a IA usará para o assistente. Se deixado em branco, o nome do assistente global do site será utilizado. Ele também é usado nos títulos da interface do usuário na janela de chat.';
$string['config_persistconvo'] = 'Persistir conversa';
$string['config_persistconvo_help'] = 'Se esta caixa estiver marcada, o assistente lembrará das conversas neste bloco entre as atualizações de página.';
$string['config_prompt'] = 'Prompt de conclusão';
$string['config_prompt_help'] = 'Este é o prompt que será dado à IA antes da transcrição da conversa. Você pode influenciar a personalidade da IA alterando esta descrição. Por padrão, o prompt é:

\\n\\n"Abaixo está uma conversa entre um usuário e um assistente de suporte de um site Moodle, onde os usuários acessam para aprender online."\\n\\n

Se deixado em branco, o prompt global do site será utilizado.';
$string['config_sourceoftruth'] = 'Fonte da verdade';
$string['config_sourceoftruth_help'] = 'Você pode adicionar informações aqui das quais a IA irá extrair ao responder perguntas. As informações devem estar no formato de perguntas e resposta exatamente como o seguinte:\\n\\nQ: Quando a seção 3 vence?<br />A: Quinta-feira, 16 de março.\\n\\nQ: Quais são os horários de atendimento?<br />A: Você pode encontrar a Professora Shown em seu escritório entre 14:00 e 16:00 nas terças e quintas-feiras.';
$string['config_username'] = 'Nome do usuário';
$string['config_username_help'] = 'Este é o nome que a IA usará para o usuário. Se deixado em branco, o nome global do usuário será utilizado. Ele também é usado nos títulos da interface do usuário na janela de chat.';
$string['defaultassistantname'] = 'Assistente';
$string['defaultprompt'] = 'Abaixo está uma conversa entre um usuário e um assistente de suporte de um site Moodle, onde os usuários acessam para aprender online:';
$string['defaultusername'] = 'Usuário';
$string['downloadfilename'] = 'block_openai_chat_logs';
$string['erroroccurred'] = 'Ocorreu um erro! Por favor, tente novamente mais tarde.';
$string['logging'] = 'Ativar registro de logs';
$string['loggingdesc'] = 'Se esta configuração estiver ativada, todas as mensagens dos usuários e respostas da IA serão registradas.';
$string['loggingenabled'] = 'O registro está ativado. Quaisquer mensagens que você enviar ou receber aqui serão registradas e podem ser visualizadas pelo administrador do site.';
$string['new_chat'] = 'Novo Chat';
$string['openai_chat'] = 'Chat OpenAI';
$string['openai_chat:addinstance'] = 'Adicionar um novo bloco de Chat OpenAI';
$string['openai_chat:myaddinstance'] = 'Adicionar um novo bloco de Chat OpenAI à página "Meu Moodle"';
$string['openai_chat:viewreport'] = 'Visualizar o relatório de logs do Chat OpenAI';
$string['openai_chat_logs'] = 'Logs do Chat OpenAI';
$string['persistconvo'] = 'Persistir conversas';
$string['persistconvodesc'] = 'Se esta caixa estiver marcada, o assistente lembrará da conversa entre as atualizações de página. No entanto, instâncias de blocos separadas manterão conversas separadas. Por exemplo, a conversa de um usuário será mantida entre as atualizações de página dentro do mesmo curso, mas conversar com um assistente em um curso diferente não continuará a mesma conversa.';
$string['pluginname'] = 'Bloco de Chat OpenAI';
$string['popout'] = 'Abrir janela de chat';
$string['privacy:chatmessagespath'] = 'Mensagens de chat enviadas pela IA';
$string['privacy:metadata:openai_chat_log'] = 'Mensagens de usuários registradas enviadas para a OpenAI. Isso inclui o ID do usuário que enviou a mensagem, o conteúdo da mensagem, a resposta da OpenAI e o horário em que a mensagem foi enviada.';
$string['privacy:metadata:openai_chat_log:airesponse'] = 'A resposta da OpenAI.';
$string['privacy:metadata:openai_chat_log:timecreated'] = 'O horário em que a mensagem foi enviada.';
$string['privacy:metadata:openai_chat_log:userid'] = 'O ID do usuário que enviou a mensagem.';
$string['privacy:metadata:openai_chat_log:usermessage'] = 'O conteúdo da mensagem';
$string['prompt'] = 'Prompt de conclusão';
$string['promptdesc'] = 'A mensagem que será dada à IA antes da transcrição da conversa';
$string['restrictusage'] = 'Restringir a utilização para apenas usuários logados no sistema';
$string['restrictusagedesc'] = 'Se marcado, apenas usuários logados podem utilizar o Chat';
$string['showlabels'] = 'Mostrar rótulos';
$string['sourceoftruth'] = 'Fonte da verdade';
$string['sourceoftruthdesc'] = 'Embora a IA seja muito capaz, se não souber a resposta a uma pergunta, é mais provável que dê informações incorretas com confiança do que se recuse a responder. Nesta caixa de texto, pode adicionar perguntas comuns e as respectivas respostas para que a IA as extraia. Coloque as perguntas e as respostas no seguinte formato: <pre>Q: Questão 1<br />A: Resposta 1<br /><br />Q: Questão 2<br />A: Resposta 2</pre>';
$string['sourceoftruthpreamble'] = 'Segue uma lista de perguntas e respectivas respostas. Esta informação deve ser utilizada como referência para quaisquer questões:';
$string['username'] = 'Nome do usuário';
$string['usernamedesc'] = 'O nome que a IA irá utilizar para o usuário. Também é utilizado para os títulos da interface na janela de chat.';
