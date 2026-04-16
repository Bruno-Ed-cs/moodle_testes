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
 * Strings for component 'local_kopere_status', language 'pt_br', version '4.5'.
 *
 * @package     local_kopere_status
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['day'] = '1 dia';
$string['days'] = '{$a} dias';
$string['down'] = 'Indisponível';
$string['intervalminutes'] = 'Intervalo de verificação (minutos)';
$string['intervalminutes_desc'] = 'Tempo mínimo entre ciclos de verificação. A tarefa agendada será limitada por este valor.';
$string['lastcheck'] = 'Última verificação';
$string['minute'] = '1 minuto';
$string['minutes'] = '{$a} minutos';
$string['modules'] = 'Módulos';
$string['modules_desc'] = 'Insira um módulo por linha. Cada linha será replicada para os diferentes status. Por exemplo, se você inserir "Matrícula" e "Suporte" (um por linha), os status serão exibidos apenas para "Matrícula" e para "Suporte".';
$string['nodata'] = 'Ainda não há dados';
$string['overall_down'] = 'Sistema indisponível';
$string['overall_operational'] = 'Todos os sistemas operacionais';
$string['pluginname'] = 'Status do sistema';
$string['privacy:metadata'] = 'O plugin Kopere Status não armazena nenhum dado pessoal.';
$string['publiclink'] = 'Página pública de status';
$string['publictitle'] = 'Título público';
$string['publictitle_desc'] = 'Título exibido na página pública de status.';
$string['retentiondays'] = 'Retenção (dias)';
$string['retentiondays_desc'] = 'Exclua as linhas de consolidação por hora mais antigas do que este número de dias. Os logs brutos também são removidos após cada consolidação (mantenha apenas a hora atual para a próxima agregação).';
$string['statuspagedays'] = 'Dias da página de status';
$string['statuspagedays_desc'] = 'Número de dias a exibir na página de status (escolha de 1 a 7).';
$string['task_hourly_rollup'] = 'Consolidação horária e limpeza do StatusBoard';
$string['up'] = 'Disponível';
