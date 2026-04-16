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
 * Strings for component 'childcourse', language 'pt_br', version '4.5'.
 *
 * @package     childcourse
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['autoenrol'] = 'Autoinscrição ao acessar';
$string['autoenrol_help'] = 'Se ativado, o plugin inscreverá automaticamente o usuário no curso filho quando ele o abrir por meio desta atividade. As inscrições são criadas usando uma instância dedicada de Inscrição manual para que possam ser rastreadas e revertidas com segurança posteriormente (dependendo da política de remoção). Se desativado, o plugin não tentará inscrever usuários automaticamente.';
$string['childcourse'] = 'Curso filho';
$string['childcourse:addinstance'] = 'Adicionar uma nova atividade de curso filho';
$string['childcourse:manage'] = 'Gerenciar configurações do curso filho';
$string['childcourse:sync'] = 'Sincronizar nota e conclusão do curso filho';
$string['childcourse:view'] = 'Ver atividade do curso filho';
$string['childcourse_help'] = 'Selecione o curso que será vinculado a esta atividade. Essa escolha controla todas as configurações específicas de regras (grupos, regras de conclusão, seletores de atividade, sincronização de notas). Após a atividade ser salva, o curso filho torna-se imutável para manter os mapeamentos e o histórico de sincronização consistentes.';
$string['childcoursenotset'] = 'O curso filho não foi definido.';
$string['completionmissing'] = 'A conclusão do curso filho não está ativada.';
$string['completionrule'] = 'Regra de conclusão baseada no curso filho';
$string['completionrule_allactivities'] = 'Concluído quando 100% das atividades monitoradas forem concluídas';
$string['completionrule_coursecompleted'] = 'Concluir quando o curso filho for concluído';
$string['completionrule_help'] = 'Define como esta atividade é marcada automaticamente como concluída com base no progresso do usuário no curso filho.

- **Não fazer nada:** a conclusão desta atividade não tem relação com a conclusão do curso filho.
- **Quando o curso filho for concluído:** assim que o curso filho for concluído, esta atividade também será concluída.
- **Quando 100% das atividades rastreadas forem concluídas:** todas as atividades no curso filho com acompanhamento de conclusão ativado devem ser concluídas para que esta atividade seja concluída.';
$string['completionrule_none'] = 'Não fazer nada';
$string['enrolinstancename'] = 'Link do curso filho #{$a}';
$string['error_manualenrolnotavailable'] = 'O plugin de Inscrição manual não está disponível.';
$string['grade_approval'] = 'Enviar nota de';
$string['grade_approval_no'] = 'Não enviar nota';
$string['grade_approval_yes'] = 'Usar a nota do curso filho';
$string['gradebookmissing'] = 'O livro de notas do curso filho não está configurado (o total do curso está ausente).';
$string['hideinmycourses'] = 'Ocultar curso filho em Meus cursos';
$string['hideinmycourses_help'] = 'Se ativado, usuários inscritos por esta atividade terão o curso filho oculto no menu "Meus cursos". Isso ajuda a forçar a navegação por este curso. Esta configuração afeta apenas usuários inscritos por este plugin (rastreados pelo plugin).';
$string['inheritgroups'] = 'Herdar grupos do curso pai';
$string['inheritgroups_help'] = 'Se ativado, o plugin tentará replicar as associações de grupo do usuário do curso pai para o curso filho, correspondendo pelos nomes dos grupos. Se um nome de grupo não existir no curso filho, ele poderá ser criado. Isso é aplicado durante a autoinscrição. Não é uma sincronização contínua, a menos que você implemente posteriormente uma rotina dedicada de ressincronização.';
$string['keeprole'] = 'Manter papel (estudante/professor)';
$string['keeprole_help'] = 'Se ativado, o plugin tentará manter uma paridade simplificada de funções: usuários com capacidades de nível de professor no curso pai serão inscritos como professor (editingteacher/teacher quando disponíveis); caso contrário, como estudante. Isso não copia funções personalizadas nem atribuições de função complexas.';
$string['label_childcourse'] = 'Curso filho';
$string['label_lastsynccompletion'] = 'Última sincronização de conclusão';
$string['label_lastsyncgrade'] = 'Última sincronização de notas';
$string['lastsync'] = 'Última sincronização';
$string['lockedcoursewarning'] = 'O curso filho não pode ser alterado após salvar.';
$string['manage_header_actions'] = 'Ações';
$string['manage_header_name'] = 'Nome';
$string['missingcourse'] = 'Curso ausente';
$string['modulename'] = 'Curso filho';
$string['modulenameplural'] = 'Cursos filho';
$string['never'] = 'Nunca';
$string['nogroup'] = 'Sem grupo';
$string['openchildcourse'] = 'Abrir curso filho';
$string['opennewtab'] = 'Abrir em uma nova aba';
$string['opennewtab_help'] = 'Se ativado, o botão abrirá o curso filho em uma nova aba. Isso não altera o comportamento de inscrição ou de sincronização, apenas a forma como o curso é aberto para o usuário.';
$string['pluginadministration'] = 'Administração do curso filho';
$string['pluginname'] = 'Curso filho';
$string['privacy:metadata:childcourse_map'] = 'Armazena dados de mapeamento criados pela atividade de curso vinculada para permitir cancelamento de inscrição seguro e auditoria.';
$string['privacy:metadata:childcourse_map:childcourseid'] = 'O ID do curso filho que foi vinculado.';
$string['privacy:metadata:childcourse_map:childcourseinstanceid'] = 'O ID da instância da atividade de curso vinculada.';
$string['privacy:metadata:childcourse_map:groupidsjson'] = 'A lista de IDs de grupos do curso filho atribuídos pelo plugin (JSON).';
$string['privacy:metadata:childcourse_map:hiddenprefset'] = 'Indica se o plugin definiu a preferência para ocultar o curso filho em Meus cursos.';
$string['privacy:metadata:childcourse_map:manualenrolid'] = 'O ID da instância de inscrição usada pelo plugin para inscrever o usuário.';
$string['privacy:metadata:childcourse_map:parentcourseid'] = 'O ID do curso pai onde a atividade existe.';
$string['privacy:metadata:childcourse_map:roleid'] = 'O ID do papel atribuído pelo plugin no curso filho.';
$string['privacy:metadata:childcourse_map:timeenrolled'] = 'O horário em que o usuário foi inscrito por meio do link.';
$string['privacy:metadata:childcourse_map:timemodified'] = 'O horário da última modificação do registro de mapeamento.';
$string['privacy:metadata:childcourse_map:userid'] = 'O ID do usuário inscrito por meio do link.';
$string['privacy:metadata:childcourse_state'] = 'Armazena o estado em cache por usuário para dar suporte à sincronização incremental de notas e conclusão.';
$string['privacy:metadata:childcourse_state:childcourseinstanceid'] = 'O ID da instância da atividade de curso vinculada.';
$string['privacy:metadata:childcourse_state:coursecompleted'] = 'Indicador em cache de se a regra de conclusão foi satisfeita para o usuário.';
$string['privacy:metadata:childcourse_state:coursecompletiontimemodified'] = 'Carimbo de data/hora da última modificação dos dados de conclusão de origem para sincronização incremental.';
$string['privacy:metadata:childcourse_state:finalgrade'] = 'Nota em cache (percentual) sincronizada a partir do total do curso filho.';
$string['privacy:metadata:childcourse_state:grade_source'] = 'Identificador da origem da nota (ex.: course_total).';
$string['privacy:metadata:childcourse_state:gradeitemtimemodified'] = 'Carimbo de data/hora da última modificação do item de nota de origem para sincronização incremental.';
$string['privacy:metadata:childcourse_state:timemodified'] = 'O horário da última modificação da linha de estado em cache.';
$string['privacy:metadata:childcourse_state:userid'] = 'O ID do usuário.';
$string['privacy:metadata:userpreference:block_myoverview_hidden_course'] = 'Uma preferência do usuário usada para ocultar um curso filho em Meus cursos (nome padrão da preferência: block_myoverview_hidden_course_{courseid}).';
$string['settings_heading'] = 'Configurações do curso filho';
$string['syncdone'] = 'Sincronização concluída.';
$string['syncnow'] = 'Sincronizar agora';
$string['targetgroup'] = 'Inscrever em grupo';
$string['targetgroup_help'] = 'Se selecionado, o usuário será adicionado a este grupo específico no curso filho no momento da autoinscrição. O grupo deve existir no curso filho. Se "Herdar grupos do curso pai" também estiver ativado, ambos os comportamentos serão aplicados (o grupo selecionado e os grupos herdados).';
$string['unenrolaction'] = 'Quando o link for removido';
$string['unenrolaction_help'] = 'Controla o que acontece com as inscrições criadas por esta atividade quando a atividade vinculada é excluída. "Cancelar inscrição" removerá apenas as inscrições que foram criadas por esta atividade (rastreadas na tabela de mapeamento). "Manter inscrições" deixará os usuários inscritos no curso filho.';
$string['unenrolaction_keep'] = 'Manter inscrições';
$string['unenrolaction_unenrol'] = 'Cancelar a inscrição dos usuários inscritos por este link';
